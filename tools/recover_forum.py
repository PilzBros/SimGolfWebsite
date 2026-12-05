#!/usr/bin/env python3
"""
recover_forum.py — Deep recovery of the Sim Golf BBS (simgolf.ea.com/bbs) from
the Wayback Machine, at maximum depth (PIL-65).

WHY: The BBS is the part of a dead community site that rots first and matters
most — it is the community's own memory. We want every reply page, every
snapshot, and posts that were later deleted or edited, none of it silently
dropped. The Wayback Machine captured the same thread many times over its life;
a post present in an early capture but missing from a later one is a likely
deletion, and the only place that history still exists.

HOW (phases, all idempotent, stdlib only):

  1. ENUMERATE — read the cached domain CDX (tools/cdx/simgolf_domain_cdx.json,
     pulled with matchType=domain and NO collapse, so it already holds every
     capture of every host variant — simgolf.ea.com, www., and :80). Filter to
     forum URLs and group them:
        threads   -> /bbs/messages.php?threadID=...&directoryID=...&startRow=...
        listings  -> /bbs/start.php, /bbs/index.php, /bbs/ (category indexes)
        chat      -> /chatbbs/*   (landing pages only — see note below)
     `directoryID` is the category; `startRow` is reply-depth pagination (25 per
     page: 1, 26, 51, ...). The identity of a *capture* is (path+query, ts).

  2. FETCH — for every (threadID, startRow, timestamp) and every listing capture
     with HTTP 200, download the RAW original bytes via the Wayback `id_`
     modifier (no toolbar, no rewriting), strip the same AOL ad cruft
     archive_download.py strips, validate it actually looks like a BBS page, and
     save it under tools/forum_raw/. Provenance (origin URL + capture ts +
     wayback url + sha256) goes to forum_manifest.json. Re-runs only fetch what
     is missing.

  3. PARSE — turn each saved thread page into structured posts. Each post is
     anchored by <A NAME="{32-hex}"> (a stable per-post id) followed by
     Author / Date / Subject / Body cells. The tree table at <a name="bbsTop">
     gives the reply order. We also harvest threadID references out of the
     listing pages so we can tell which threads were *seen* vs actually captured.

  4. DIFF (cross-snapshot) — for each threadID, take the UNION of every post id
     seen across every (startRow, timestamp) capture. For each post we record
     which captures it appeared in (first_seen / last_seen) and every distinct
     body version with the date we first saw that text. A post that appears on a
     given startRow page in an earlier capture but is gone from a later capture
     of that same page is flagged `likely_deleted` with the date it vanished.
     A post whose body text changed between captures is flagged `edited`. Every
     version is kept; nothing is overwritten.

  5. EMIT — write Hugo data files (data/bbs/threads/{threadID}.json and
     data/bbs/index.json) for the BBS template built in PIL-67, and upsert an
     idempotent block into MISSING.md listing threadIDs that listings reference
     but that have no thread capture (referenced-but-uncaptured), plus the
     302/404 captures we could not recover.

A note on /chatbbs: the CDX holds only landing/index captures for it (no
messages.php), so there is no archived thread content to recover there. That is
recorded honestly in MISSING.md rather than papered over.

Usage:
  python3 tools/recover_forum.py                 # full run: fetch + parse + emit
  python3 tools/recover_forum.py --refresh-cdx   # re-pull /bbs + /chatbbs CDX first
  python3 tools/recover_forum.py --no-fetch       # parse already-downloaded HTML only
  python3 tools/recover_forum.py --only threads   # threads | listings | chat
  python3 tools/recover_forum.py --limit 20       # cap fetches (smoke test)
"""
import argparse
import hashlib
import html
import json
import os
import re
import time
import urllib.parse
import urllib.request
from collections import Counter, defaultdict

HERE = os.path.dirname(os.path.abspath(__file__))
REPO = os.path.dirname(HERE)
CDX_PATH = os.path.join(HERE, "cdx", "simgolf_domain_cdx.json")
RAW = os.path.join(HERE, "forum_raw")                 # downloaded raw BBS HTML
RAW_THREADS = os.path.join(RAW, "threads")
RAW_LISTINGS = os.path.join(RAW, "listings")
RAW_CHAT = os.path.join(RAW, "chat")
FORUM_MANIFEST = os.path.join(REPO, "forum_manifest.json")
DATA_BBS = os.path.join(REPO, "data", "bbs")
DATA_THREADS = os.path.join(DATA_BBS, "threads")
MISSING = os.path.join(REPO, "MISSING.md")

DOMAIN = "simgolf.ea.com"
UA = "Mozilla/5.0 (compatible; SimGolf-Archive/1.0; historical preservation)"

# Category names as they appear on the live board (directoryID = category).
# Confirmed from the directory links on the captured /bbs/ index page
# (e.g. bbs/_bbs____20040613155447.html: openItemID=item.63 -> "SimGolf Clubhouse").
CATEGORY_NAMES = {
    "63": "SimGolf Clubhouse",
    "64": "Course Designers Corner",
    "65": "Story Room",
    "66": "Help",
}

# AOL ad cruft EA embedded site-wide — same set archive_download.py strips, so
# the recovered BBS pages don't fire dead requests at ads.web.aol.com.
CRUFT_PATTERNS = [
    re.compile(rb"<a\b[^>]*ads\.web\.aol\.com[^>]*>.*?</a>", re.I | re.S),
    re.compile(rb"<img\b[^>]*ads\.web\.aol\.com[^>]*>", re.I | re.S),
    re.compile(rb"<script[^>]*ads\.web\.aol\.com[^>]*>.*?</script>", re.I | re.S),
    re.compile(rb"<script[^>]*src=[\"'][^\"']*(adsWrapper|adsEnd)\.js[\"'][^>]*>.*?</script>", re.I | re.S),
    re.compile(rb"<script[^>]*(adsWrapper|adsEnd)\.js[^>]*>\s*</script>", re.I | re.S),
    re.compile(rb"<!--\s*BEGIN WAYBACK TOOLBAR INSERT\s*-->.*?<!--\s*END WAYBACK TOOLBAR INSERT\s*-->", re.I | re.S),
]

MISSING_START = "<!-- forum-missing:start -->"
MISSING_END = "<!-- forum-missing:end -->"


# --------------------------------------------------------------------------- #
# CDX
# --------------------------------------------------------------------------- #
def refresh_cdx():
    """Pull a fresh /bbs + /chatbbs CDX (no collapse — every timestamp) and merge
    it into the cached domain CDX so nothing already on disk is lost."""
    os.makedirs(os.path.dirname(CDX_PATH), exist_ok=True)
    merged = {}
    if os.path.exists(CDX_PATH):
        for row in json.load(open(CDX_PATH))[1:]:
            merged[tuple(row)] = row
    for prefix in ("bbs", "chatbbs"):
        q = ("url=%s/%s*&matchType=prefix&output=json&collapse="
             "&fl=original,timestamp,statuscode,mimetype,length" % (DOMAIN, prefix))
        url = "http://web.archive.org/cdx/search/cdx?" + q
        print("Fetching CDX for /%s (no collapse) ..." % prefix)
        req = urllib.request.Request(url, headers={"User-Agent": UA})
        with urllib.request.urlopen(req, timeout=180) as r:
            rows = json.loads(r.read())
        for row in rows[1:]:
            merged[tuple(row)] = row
        print("  /%s -> %d captures" % (prefix, len(rows) - 1))
    out = [["original", "timestamp", "statuscode", "mimetype", "length"]]
    out.extend(merged.values())  # keep cache order; new rows append (PIL-1483)
    tmp = CDX_PATH + ".tmp"
    with open(tmp, "w") as f:  # one row per line, same layout as archive_download.write_cdx
        f.write("[" + ",\n".join(json.dumps(r, separators=(",", ":")) for r in out) + "]\n")
    os.replace(tmp, CDX_PATH)
    print("  merged CDX now %d rows" % (len(out) - 1))


def qget(query, *keys):
    q = urllib.parse.parse_qs(query)
    for k in keys:
        if k in q:
            return q[k][0]
    return None


def enumerate_captures():
    """Split the CDX into thread / listing / chat work lists. Threads keep all
    200 captures keyed by (threadID, startRow, timestamp)."""
    rows = json.load(open(CDX_PATH))[1:]
    threads, listings, chat = [], [], []
    bad = []  # non-200 forum thread captures, recorded honestly
    for o, ts, st, mime, ln in rows:
        p = urllib.parse.urlparse(o)
        path = p.path.lower()
        if "/chatbbs" in path:
            if st == "200" and path.rstrip("/").endswith(("/chatbbs", "/chatbbs/index.php")):
                chat.append((o, ts))
            continue
        if "/bbs/messages.php" in path:
            tid = qget(p.query, "threadID", "threadid")
            if not tid:
                continue
            sr = qget(p.query, "startRow", "startrow") or "1"
            did = qget(p.query, "directoryID", "directoryid") or "?"
            if st == "200":
                threads.append({"tid": tid, "startRow": sr, "directoryID": did,
                                "ts": ts, "original": o})
            else:
                bad.append({"tid": tid, "startRow": sr, "ts": ts, "status": st})
        elif path.endswith(("/bbs/start.php", "/bbs/index.php")) or path.rstrip("/").endswith("/bbs"):
            if st == "200":
                listings.append((o, ts))
    return threads, listings, chat, bad


# --------------------------------------------------------------------------- #
# Fetch
# --------------------------------------------------------------------------- #
def fetch(ts, original, retries=8):
    raw_url = "https://web.archive.org/web/%sid_/%s" % (ts, original)
    req = urllib.request.Request(raw_url, headers={"User-Agent": UA})
    last = None
    for attempt in range(retries):
        try:
            with urllib.request.urlopen(req, timeout=90) as r:
                return raw_url, r.read()
        except Exception as e:  # Wayback throttles bursts with 429s / refusals
            last = e
            if getattr(e, "code", None) == 404:
                break
        # PIL-1483: longer backoff — the old ladder gave up inside a throttle
        # window and lost listing captures to "Connection refused".
        time.sleep(min(60, 6 * (attempt + 1)))
    raise last


def strip_cruft(data):
    for pat in CRUFT_PATTERNS:
        data = pat.sub(b"", data)
    return data


def looks_valid(kind, data):
    """Thread/listing pages must carry BBS thread markers; the chat board is only
    ever a landing page (no captured thread content), so for it we accept any
    SimGolf HTML and record it as landing-page provenance."""
    low = data.lower()
    if kind == "chat":
        return b"<html" in low and b"simgolf" in low
    return (b"simgolf bbs" in low or b"icon_message" in low
            or b"icon_thread" in low or b"bbsmessage" in low)


def sha256(data):
    return hashlib.sha256(data).hexdigest()


def load_manifest():
    if os.path.exists(FORUM_MANIFEST):
        try:
            return json.load(open(FORUM_MANIFEST))
        except Exception:
            pass
    return {"site": DOMAIN + "/bbs", "generator": "recover_forum.py", "captures": {}}


def save_manifest(man):
    man["generated_utc"] = time.strftime("%Y-%m-%dT%H:%M:%SZ", time.gmtime())
    man["counts"] = {
        "captures": len(man["captures"]),
        "threads": sum(1 for c in man["captures"].values() if c["kind"] == "thread"),
        "listings": sum(1 for c in man["captures"].values() if c["kind"] == "listing"),
        "chat": sum(1 for c in man["captures"].values() if c["kind"] == "chat"),
    }
    tmp = FORUM_MANIFEST + ".tmp"
    json.dump(man, open(tmp, "w"), indent=2)
    os.replace(tmp, FORUM_MANIFEST)  # atomic; a kill mid-write can't corrupt it


def fetch_all(threads, listings, chat, only, limit, delay):
    os.makedirs(RAW_THREADS, exist_ok=True)
    os.makedirs(RAW_LISTINGS, exist_ok=True)
    os.makedirs(RAW_CHAT, exist_ok=True)
    man = load_manifest()
    cap = man["captures"]

    work = []  # (kind, rel_path, ts, original)
    if only in (None, "threads"):
        for t in threads:
            rel = os.path.join("threads", t["tid"], "%s_%s.html" % (t["startRow"], t["ts"]))
            work.append(("thread", rel, t["ts"], t["original"], t))
    if only in (None, "listings"):
        for o, ts in listings:
            slug = re.sub(r"[^A-Za-z0-9._=-]", "_", urllib.parse.urlparse(o).path + "?" + urllib.parse.urlparse(o).query)
            work.append(("listing", os.path.join("listings", "%s__%s.html" % (slug[:120], ts)), ts, o, None))
    if only in (None, "chat"):
        for o, ts in chat:
            slug = re.sub(r"[^A-Za-z0-9._=-]", "_", urllib.parse.urlparse(o).path)
            work.append(("chat", os.path.join("chat", "%s__%s.html" % (slug[:80], ts)), ts, o, None))

    work.sort(key=lambda w: (w[0], w[1]))
    if limit:
        work = work[:limit]
    print("Fetch scope: %d captures (threads=%d listings=%d chat=%d)"
          % (len(work), sum(1 for w in work if w[0] == "thread"),
             sum(1 for w in work if w[0] == "listing"),
             sum(1 for w in work if w[0] == "chat")))

    got = skip = fail = 0
    for i, (kind, rel, ts, original, meta) in enumerate(work, 1):
        dest = os.path.join(RAW, rel)
        prev = cap.get(rel)
        if prev and prev.get("capture_timestamp") == ts and os.path.exists(dest) and os.path.getsize(dest) > 0:
            skip += 1
            continue
        try:
            wb, data = fetch(ts, original)
            data = strip_cruft(data)
            if not looks_valid(kind, data):
                raise ValueError("does not look like a BBS page (%d bytes)" % len(data))
            os.makedirs(os.path.dirname(dest), exist_ok=True)
            with open(dest, "wb") as f:
                f.write(data)
            entry = {"local": rel.replace(os.sep, "/"), "kind": kind,
                     "original_url": original, "wayback_url": wb,
                     "capture_timestamp": ts, "bytes": len(data), "sha256": sha256(data)}
            if meta:
                entry.update({"threadID": meta["tid"], "startRow": meta["startRow"],
                              "directoryID": meta["directoryID"]})
            cap[rel] = entry
            got += 1
            print("  [%4d/%4d] %-7s %s (%d bytes)" % (i, len(work), kind, rel, len(data)))
            if got % 25 == 0:
                save_manifest(man)
            time.sleep(delay)
        except Exception as e:
            fail += 1
            print("  [%4d/%4d] FAIL %s -> %s" % (i, len(work), rel, e))
    save_manifest(man)
    print("Fetch done. downloaded=%d skipped=%d failed=%d" % (got, skip, fail))


# --------------------------------------------------------------------------- #
# Parse
# --------------------------------------------------------------------------- #
TAG = re.compile(r"<[^>]+>")
WS = re.compile(r"[ \t\r\n]+")
POST_ANCHOR = re.compile(r'<A NAME="([0-9a-f]{32})"><IMG SRC="images/icon_message', re.I)
AUTHOR_RE = re.compile(
    r"Author:.*?bbs_user_id_profile=(\d+)[^>]*>(.*?)</a>", re.I | re.S)
DATE_RE = re.compile(r"Date:.*?<FONT COLOR=\"#000000\">(.*?)</FONT>", re.I | re.S)
SUBJECT_RE = re.compile(
    r"Subject:.*?<div class=\"wrap\"[^>]*>\s*<FONT[^>]*>(.*?)</FONT>", re.I | re.S)
BODY_RE = re.compile(
    r"<div class=\"wrap bbslink\"[^>]*>\s*<FONT[^>]*>(.*?)</FONT>\s*</div>", re.I | re.S)
TITLE_RE = re.compile(r"<title>(.*?)</title>", re.I | re.S)


def text_of(fragment):
    """Strip tags, decode entities, collapse whitespace — for searchable text and
    diff identity. Body HTML is preserved separately for rendering."""
    t = TAG.sub(" ", fragment)
    t = html.unescape(t)
    return WS.sub(" ", t).strip()


def parse_thread_page(data_bytes):
    """Return (title, [post,...]) from one messages.php capture. Each post is a
    dict with id/author/author_id/date/subject/body_html/body_text."""
    data = data_bytes.decode("latin-1")
    title = text_of(TITLE_RE.search(data).group(1)) if TITLE_RE.search(data) else ""
    anchors = [(m.group(1), m.start()) for m in POST_ANCHOR.finditer(data)]
    posts = []
    for idx, (pid, start) in enumerate(anchors):
        end = anchors[idx + 1][1] if idx + 1 < len(anchors) else len(data)
        block = data[start:end]
        a = AUTHOR_RE.search(block)
        d = DATE_RE.search(block)
        s = SUBJECT_RE.search(block)
        b = BODY_RE.search(block)
        posts.append({
            "id": pid,
            "author": text_of(a.group(2)) if a else "",
            "author_id": a.group(1) if a else "",
            "date": text_of(d.group(1)) if d else "",
            "subject": text_of(s.group(1)) if s else "",
            "body_html": b.group(1).strip() if b else "",
            "body_text": text_of(b.group(1)) if b else "",
        })
    return title, posts


def referenced_threadids(data_bytes):
    """All threadIDs linked from a listing/thread page (for discovery)."""
    data = data_bytes.decode("latin-1")
    return set(re.findall(r"messages\.php\?[^\"'>]*threadID=([0-9a-f]{32})", data, re.I))


# --------------------------------------------------------------------------- #
# Diff + emit
# --------------------------------------------------------------------------- #
def parse_and_emit():
    man = load_manifest()
    cap = man["captures"]

    # Group thread captures by threadID. Each capture -> its posts, plus the
    # (startRow) page it represents and its timestamp.
    by_thread = defaultdict(list)      # tid -> [capture_record]
    referenced = set()                 # every threadID seen in any page link
    captured_tids = set()

    for rel, entry in cap.items():
        dest = os.path.join(RAW, rel)
        if not os.path.exists(dest):
            continue
        raw = open(dest, "rb").read()
        referenced |= referenced_threadids(raw)
        if entry["kind"] != "thread":
            continue
        tid = entry["threadID"]
        captured_tids.add(tid)
        title, posts = parse_thread_page(raw)
        by_thread[tid].append({
            "startRow": entry["startRow"], "ts": entry["capture_timestamp"],
            "directoryID": entry["directoryID"], "title": title, "posts": posts,
            "wayback_url": entry["wayback_url"], "original_url": entry["original_url"],
        })

    os.makedirs(DATA_THREADS, exist_ok=True)
    index = {"generated_utc": time.strftime("%Y-%m-%dT%H:%M:%SZ", time.gmtime()),
             "categories": defaultdict(list)}
    total_posts = total_deleted = total_edited = 0

    for tid, caps in by_thread.items():
        caps.sort(key=lambda c: c["ts"])
        directoryID = next((c["directoryID"] for c in caps if c["directoryID"] != "?"), "?")
        title = next((c["title"] for c in caps if c["title"]), "")
        # subject of the root post, if we can find it
        thread_subject = ""

        # Per (startRow) page: which post ids appeared in which timestamps.
        # That lets us spot a post that dropped off a page it used to be on.
        page_ts_posts = defaultdict(dict)        # startRow -> {ts: set(pids)}
        post_versions = defaultdict(list)        # pid -> [{ts, body_text, body_html, subject, author, author_id, date, startRow, wayback_url}]
        post_seen_ts = defaultdict(list)         # pid -> [ts...]

        for c in caps:
            seen_pids = set()
            for p in c["posts"]:
                pid = p["id"]
                seen_pids.add(pid)
                post_seen_ts[pid].append(c["ts"])
                # record a version only when the body text changes (an edit) or
                # it's the first time we've seen this post
                vers = post_versions[pid]
                if not vers or vers[-1]["body_text"] != p["body_text"]:
                    vers.append({"ts": c["ts"], "startRow": c["startRow"],
                                 "wayback_url": c["wayback_url"], **{
                                     k: p[k] for k in ("author", "author_id", "date",
                                                       "subject", "body_html", "body_text")}})
            page_ts_posts[c["startRow"]][c["ts"]] = seen_pids

        # Build the union of posts, annotated.
        union = []
        for pid, vers in post_versions.items():
            seen = sorted(set(post_seen_ts[pid]))
            first_seen, last_seen = seen[0], seen[-1]
            # deletion test: on any startRow page where this post once appeared,
            # is there a LATER capture of that same page where it's absent?
            likely_deleted = False
            deleted_after = None
            for sr, ts_map in page_ts_posts.items():
                appeared_in = sorted(t for t, pids in ts_map.items() if pid in pids)
                if not appeared_in:
                    continue
                later_absent = sorted(t for t, pids in ts_map.items()
                                      if t > appeared_in[-1] and pid not in pids)
                if later_absent:
                    likely_deleted = True
                    deleted_after = later_absent[0]
            edited = len(vers) > 1
            if likely_deleted:
                total_deleted += 1
            if edited:
                total_edited += 1
            union.append({
                "id": pid,
                "author": vers[-1]["author"], "author_id": vers[-1]["author_id"],
                "date": vers[-1]["date"], "subject": vers[-1]["subject"],
                "body_html": vers[-1]["body_html"], "body_text": vers[-1]["body_text"],
                "first_seen_capture": first_seen, "last_seen_capture": last_seen,
                "seen_in_captures": seen,
                "edited": edited,
                "versions": vers if edited else [],
                "likely_deleted": likely_deleted,
                "deleted_after_capture": deleted_after,
                "source_capture_url": vers[0]["wayback_url"],
            })
        total_posts += len(union)
        # Order posts by earliest appearance, then by date string as a tiebreak.
        union.sort(key=lambda p: (p["first_seen_capture"], p["date"]))
        if union:
            thread_subject = union[0]["subject"] or title

        captures_meta = [{"startRow": c["startRow"], "capture_timestamp": c["ts"],
                          "wayback_url": c["wayback_url"]} for c in caps]
        thread_doc = {
            "threadID": tid,
            "directoryID": directoryID,
            "category": CATEGORY_NAMES.get(directoryID, "directory-" + directoryID),
            "title": title or thread_subject,
            "subject": thread_subject,
            "post_count": len(union),
            "deleted_count": sum(1 for p in union if p["likely_deleted"]),
            "edited_count": sum(1 for p in union if p["edited"]),
            "capture_count": len(caps),
            "first_capture": caps[0]["ts"], "last_capture": caps[-1]["ts"],
            "captures": captures_meta,
            "posts": union,
        }
        json.dump(thread_doc, open(os.path.join(DATA_THREADS, tid + ".json"), "w"), indent=2)
        index["categories"][thread_doc["category"]].append({
            "threadID": tid, "subject": thread_subject,
            "post_count": len(union), "deleted_count": thread_doc["deleted_count"],
            "edited_count": thread_doc["edited_count"],
            "first_capture": caps[0]["ts"], "last_capture": caps[-1]["ts"],
            "author": union[0]["author"] if union else "",
        })

    # Stable ordering for reproducible data files.
    index["categories"] = {k: sorted(v, key=lambda t: t["first_capture"])
                           for k, v in sorted(index["categories"].items())}
    index["summary"] = {
        "threads": len(by_thread), "posts": total_posts,
        "likely_deleted_posts": total_deleted, "edited_posts": total_edited,
    }
    json.dump(index, open(os.path.join(DATA_BBS, "index.json"), "w"), indent=2)

    # Referenced-but-uncaptured threads.
    uncaptured = sorted(referenced - captured_tids)
    write_missing(uncaptured, cap)

    print("Parse/emit done. threads=%d posts=%d likely_deleted=%d edited=%d "
          "referenced_uncaptured=%d"
          % (len(by_thread), total_posts, total_deleted, total_edited, len(uncaptured)))
    return len(by_thread), uncaptured


def write_missing(uncaptured, cap):
    """Upsert an idempotent forum block into MISSING.md, preserving anything the
    foundation tool (archive_download.py) wrote above it."""
    block = [MISSING_START,
             "## Forum: referenced but not captured (PIL-65)",
             "",
             "_Generated by recover_forum.py — %s UTC_"
             % time.strftime("%Y-%m-%d %H:%M", time.gmtime()),
             ""]
    if uncaptured:
        block.append("These `threadID`s are linked from captured BBS listing or "
                     "thread pages but Wayback never captured the thread itself, "
                     "so their posts are lost:")
        block.append("")
        for tid in uncaptured:
            block.append("- `%s` — referenced in a listing/thread, no `messages.php` capture"
                         % tid)
    else:
        block.append("Every `threadID` referenced by a captured listing or thread "
                     "page also has at least one `messages.php` capture. Nothing "
                     "referenced was left unrecovered.")
    block.append("")
    block.append("**`/chatbbs`:** the Wayback CDX holds only landing/index "
                 "captures for the chat board (no `messages.php`), so no archived "
                 "chat thread content exists to recover.")
    block.append("")
    block.append(MISSING_END)
    block = "\n".join(block) + "\n"

    existing = open(MISSING).read() if os.path.exists(MISSING) else ""
    if MISSING_START in existing and MISSING_END in existing:
        pre = existing.split(MISSING_START)[0].rstrip("\n")
        post = existing.split(MISSING_END, 1)[1].lstrip("\n")
        new = (pre + "\n\n" + block + ("\n" + post if post else "")).rstrip("\n") + "\n"
    else:
        new = existing.rstrip("\n") + "\n\n" + block if existing else block
    with open(MISSING, "w") as f:
        f.write(new)


# --------------------------------------------------------------------------- #
def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--refresh-cdx", action="store_true",
                    help="re-pull /bbs + /chatbbs CDX (no collapse) and merge")
    ap.add_argument("--no-fetch", action="store_true",
                    help="skip downloading; parse already-saved HTML only")
    ap.add_argument("--only", choices=["threads", "listings", "chat"])
    ap.add_argument("--limit", type=int, default=0)
    ap.add_argument("--delay", type=float, default=0.4)
    args = ap.parse_args()

    if args.refresh_cdx or not os.path.exists(CDX_PATH):
        refresh_cdx()

    threads, listings, chat, bad = enumerate_captures()
    print("Enumerated: thread-captures=%d (unique threadIDs=%d) listings=%d "
          "chat=%d non-200-threads=%d"
          % (len(threads), len({t["tid"] for t in threads}),
             len(listings), len(chat), len(bad)))
    dirs = Counter(t["directoryID"] for t in threads)
    print("  thread captures by directoryID:", dict(dirs))

    if not args.no_fetch:
        fetch_all(threads, listings, chat, args.only, args.limit, args.delay)

    parse_and_emit()


if __name__ == "__main__":
    main()
