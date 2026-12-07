#!/usr/bin/env python3
"""
build_pages.py (PIL-67) — turn the recovered static landing pages into Hugo
content that renders through the faithful 2002 layout.

WHY: PIL-64 mirrored the period pages verbatim under static/. To make them render
"via the faithful layout" (shared chrome, working rollovers, one source of truth
for the skin) rather than as standalone copies, we lift each page's CONTENT CELL
out of its capture and hand it to Hugo as a content file; baseof.html then wraps
it in the exact toolbar/navbar/banner/footer. The verbatim content bytes are kept;
only the surrounding chrome becomes shared.

Each capture is a full period page: toolbar, navbar, banner, then the content cell
(<td valign="top" align="left">...</td>), then the Mac-Netscape 400px spacer cell
and the footer. We extract the content cell exactly and drop it into the content
file body unchanged.

To avoid Hugo publishing both a generated page and the static copy at the same
URL, the original capture is MOVED to tools/page_raw/ (provenance preserved, and
the script can re-run from there). Idempotent: re-running reads from page_raw if
the static copy is already gone.

Usage:
  python3 tools/build_pages.py
"""
import os
import re

HERE = os.path.dirname(os.path.abspath(__file__))
REPO = os.path.dirname(HERE)
STATIC = os.path.join(REPO, "static")
CONTENT = os.path.join(REPO, "content")
PAGE_RAW = os.path.join(HERE, "page_raw")

# (static landing path, output content file, section, raw-archive name)
# section drives navbar active-state + vsCurSection, matching the originals.
PAGES = [
    ("index.html", "_index.html", "home", "index.html"),
    ("about/index.html", "about.html", "about", "about.html"),
    ("help/index.html", "help.html", "help", "help.html"),
    ("dloads/index.html", "dloads.html", "downloads", "dloads.html"),
    ("sitemap/index.html", "sitemap.html", "sitemap", "sitemap.html"),
]

RE_TITLE = re.compile(r"<title>(.*?)</title>", re.I | re.S)
RE_SECTION = re.compile(r'vsCurSection\s*=\s*"([^"]*)"')


def extract_content(html):
    """Return the inner HTML of the page's content cell, verbatim."""
    nav = html.find("End Navbar Section")
    if nav < 0:
        nav = 0
    tag = html.find('valign="top" align="left"', nav)
    if tag < 0:
        raise ValueError("content cell open tag not found")
    cstart = html.find(">", tag) + 1
    spacer = html.find('height="400"', cstart)
    if spacer < 0:
        raise ValueError("400px spacer (content-cell end marker) not found")
    td400 = html.rfind("<td", cstart, spacer)
    cend = html.rfind("</td>", cstart, td400)
    if cend < 0:
        raise ValueError("content cell close tag not found")
    return html[cstart:cend].strip("\n")


def decode_capture(data):
    """Captures are Windows-1252 (EA's ™ is byte 0x99, © is 0xA9). Decoding them
    as UTF-8 with errors="replace" (PIL-67) turned those into U+FFFD in the Hugo
    content; decode as cp1252 unless the bytes are genuinely UTF-8 (PIL-1483)."""
    try:
        return data.decode("utf-8")
    except UnicodeDecodeError:
        return data.decode("cp1252", errors="replace")


def read_source(landing, raw_name):
    """Read a capture from static/ (preferred) or the page_raw archive."""
    sp = os.path.join(STATIC, landing)
    rp = os.path.join(PAGE_RAW, raw_name)
    if os.path.exists(sp):
        return decode_capture(open(sp, "rb").read()), sp
    if os.path.exists(rp):
        return decode_capture(open(rp, "rb").read()), None
    raise FileNotFoundError("no source for %s (looked in static/ and page_raw/)" % landing)


def main():
    os.makedirs(PAGE_RAW, exist_ok=True)
    os.makedirs(CONTENT, exist_ok=True)
    for landing, outname, section, raw_name in PAGES:
        html, static_path = read_source(landing, raw_name)
        title = RE_TITLE.search(html)
        title = title.group(1).strip() if title else "SimGolf"
        sec = RE_SECTION.search(html)
        sec = sec.group(1) if sec else section
        body = extract_content(html)

        fm = [
            "---",
            'title: %s' % _yaml(title),
            'sgtitle: %s' % _yaml(title),
            'sgsection: %s' % _yaml(sec),
            "---",
            "",
        ]
        out = os.path.join(CONTENT, outname)
        with open(out, "w", encoding="utf-8") as fh:
            fh.write("\n".join(fm) + body + "\n")

        # Move the capture out of static/ so it doesn't collide with the
        # generated page; keep the bytes for provenance / re-runs.
        if static_path:
            os.replace(static_path, os.path.join(PAGE_RAW, raw_name))
        print("page: %-22s -> content/%s  [section=%s, %d bytes content]" % (landing, outname, sec, len(body)))


def _yaml(s):
    import json
    return json.dumps(s, ensure_ascii=False)


if __name__ == "__main__":
    main()
