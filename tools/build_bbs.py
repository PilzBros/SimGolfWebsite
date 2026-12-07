#!/usr/bin/env python3
"""
build_bbs.py — wire the recovered forum data into the Hugo BBS templates.

WHY: recover_forum.py recovered the SimGolf BBS into flat per-thread JSON (data/bbs), with
posts in reply order but WITHOUT the visual reply-tree depth the original
messages.php rendered. Hugo also needs one content page per category and per
thread to emit the flattened static URLs that replace the dynamic .php?query ones
(/bbs/{directoryID}/{threadID}/). This tool does both, idempotently, stdlib only:

  1. DEPTH — for each thread, parse the reply tree out of its raw Wayback
     capture(s) under tools/forum_raw/threads/{threadID}/. In that tree table each
     row indents a post by leading 20px cells; the post's depth is the index of
     the cell that holds its icon_message.gif link, and the post id is the 32-hex
     anchor in that cell. Depths are merged across every capture of the thread and
     written to data/bbs/depth/{threadID}.json as {post_id: depth}.

  2. CONTENT STUBS — (re)generate content/bbs/: the root _index (category index),
     content/bbs/{dir}/_index (one per category), and content/bbs/{dir}/{tid}.md
     (one per thread). Each stub carries only front matter; the bbsroot / bbsdir /
     bbsthread layouts render from the data files. content/bbs is wiped and rebuilt
     each run so deletions in the data are reflected.

Usage:
  python3 tools/build_bbs.py            # parse depth + regenerate content stubs
  python3 tools/build_bbs.py --no-depth # only regenerate stubs (reuse depth files)
"""
import argparse
import json
import os
import re
import shutil

HERE = os.path.dirname(os.path.abspath(__file__))
REPO = os.path.dirname(HERE)
RAW_THREADS = os.path.join(HERE, "forum_raw", "threads")
DATA_BBS = os.path.join(REPO, "data", "bbs")
DATA_THREADS = os.path.join(DATA_BBS, "threads")
DATA_DEPTH = os.path.join(DATA_BBS, "depth")
CONTENT_BBS = os.path.join(REPO, "content", "bbs")

CATEGORIES = {
    "63": ("SimGolf Clubhouse", "Basic discussion area for all things SimGolf."),
    "64": ("Course Designers Corner", "This is the place to go for everyone interested in designing courses."),
    "65": ("Story Room", "Interested in creating stories?  Post your questions here!"),
    "66": ("Help", "Need help or have a question?  Post them here."),
}

# A <TR> in the reply tree, and the <TD> cells inside it. We cut each cell at the
# next <TD or the closing </TR> so a cell's full content (icon + links) stays
# together. The post id is the 32-hex anchor the message link points at.
RE_TR = re.compile(r"<TR\b[^>]*>(.*?)</TR>", re.I | re.S)
RE_TD = re.compile(r"<TD\b.*?(?=<TD\b|</TR>|$)", re.I | re.S)
RE_HEX = re.compile(r"#([0-9a-fA-F]{32})")


def parse_depths_from_html(html):
    """Return {post_id: depth} parsed from the bbsTop reply tree in one capture."""
    out = {}
    i = html.find('name="bbsTop"')
    if i < 0:
        i = html.find("name=\"bbsTop\"")
    if i < 0:
        return out
    # The tree is the first <TABLE>...</TABLE> after the bbsTop anchor.
    tstart = html.find("<TABLE", i)
    if tstart < 0:
        tstart = html.find("<table", i)
    if tstart < 0:
        return out
    tend = html.find("</TABLE", tstart)
    if tend < 0:
        tend = html.find("</table", tstart)
    table = html[tstart: tend if tend > 0 else len(html)]
    for tr in RE_TR.findall(table):
        cells = RE_TD.findall(tr)
        for idx, cell in enumerate(cells):
            if "icon_message.gif" in cell:
                m = RE_HEX.search(cell)
                if m:
                    pid = m.group(1).lower()
                    # Keep the shallowest depth seen for a post across captures.
                    if pid not in out or idx < out[pid]:
                        out[pid] = idx
                break
    return out


def build_depth(tid):
    """Merge reply-tree depths across every raw capture of a thread."""
    tdir = os.path.join(RAW_THREADS, tid)
    merged = {}
    if not os.path.isdir(tdir):
        return merged
    for name in sorted(os.listdir(tdir)):
        if not name.endswith(".html"):
            continue
        with open(os.path.join(tdir, name), encoding="utf-8", errors="replace") as fh:
            d = parse_depths_from_html(fh.read())
        for pid, depth in d.items():
            if pid not in merged or depth < merged[pid]:
                merged[pid] = depth
    return merged


def yaml_str(s):
    """JSON-encode a string — valid YAML, safe for any subject/title text."""
    return json.dumps(s, ensure_ascii=False)


def write_stub(path, fields):
    lines = ["---"]
    for k, v in fields.items():
        lines.append("%s: %s" % (k, yaml_str(v) if isinstance(v, str) else v))
    lines.append("---")
    lines.append("")
    with open(path, "w", encoding="utf-8") as fh:
        fh.write("\n".join(lines))


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--no-depth", action="store_true", help="reuse existing depth files")
    args = ap.parse_args()

    thread_files = sorted(f for f in os.listdir(DATA_THREADS) if f.endswith(".json"))
    threads = {}
    for f in thread_files:
        with open(os.path.join(DATA_THREADS, f), encoding="utf-8") as fh:
            t = json.load(fh)
        threads[t["threadID"]] = t

    # 1. DEPTH
    if not args.no_depth:
        os.makedirs(DATA_DEPTH, exist_ok=True)
        n_with_depth = 0
        for tid in threads:
            depths = build_depth(tid)
            if depths:
                n_with_depth += 1
            with open(os.path.join(DATA_DEPTH, tid + ".json"), "w", encoding="utf-8") as fh:
                json.dump(depths, fh, indent=2)
        print("depth: parsed reply tree for %d/%d threads" % (n_with_depth, len(threads)))

    # 2. CONTENT STUBS — wipe and rebuild so data deletions propagate.
    if os.path.isdir(CONTENT_BBS):
        shutil.rmtree(CONTENT_BBS)
    os.makedirs(CONTENT_BBS, exist_ok=True)

    write_stub(os.path.join(CONTENT_BBS, "_index.md"), {
        "title": "SimGolf BBS",
        "type": "bbsroot",
        "sgsection": "chatbbs",
        "sgtitle": "SimGolf BBS - Start page",
    })

    n_threads = 0
    for dir_id, (name, desc) in CATEGORIES.items():
        ddir = os.path.join(CONTENT_BBS, dir_id)
        os.makedirs(ddir, exist_ok=True)
        write_stub(os.path.join(ddir, "_index.md"), {
            "title": name,
            "type": "bbsdir",
            "directoryid": dir_id,
            "sgsection": "chatbbs",
            "sgtitle": "SimGolf BBS - Start page",
        })

    for tid, t in threads.items():
        dir_id = str(t["directoryID"])
        if dir_id not in CATEGORIES:
            print("  WARN thread %s has unknown directoryID %s; placing under it anyway" % (tid, dir_id))
            os.makedirs(os.path.join(CONTENT_BBS, dir_id), exist_ok=True)
        path = os.path.join(CONTENT_BBS, dir_id, tid + ".md")
        write_stub(path, {
            "title": t.get("subject") or "(no subject)",
            "type": "bbsthread",
            "threadid": tid,
            "directoryid": dir_id,
            "sgsection": "chatbbs",
            "sgtitle": "SimGolf BBS - Messages",
        })
        n_threads += 1

    print("content: wrote BBS root + %d categories + %d thread stubs" % (len(CATEGORIES), n_threads))


if __name__ == "__main__":
    main()
