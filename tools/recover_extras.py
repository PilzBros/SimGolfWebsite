#!/usr/bin/env python3
"""
recover_extras.py — the parts of simgolf.ea.com the first-pass tools never
reached (PIL-1483 coverage audit).

WHY: A full, paged CDX audit found real content with HTTP-200 Wayback captures
that sat outside the scope of archive_download.py / recover_forum.py /
exchange_recover.py:

  profiles   BBS member profiles (/bbs/profile.php?bbs_user_id_profile=N).
             One page per member (the LATEST capture, so post counts / rank are
             final), saved verbatim at /bbs/profile/<N>.html, plus parsed fields
             in data/bbs/profiles.json for the thread template, plus a
             client-side shim at /bbs/profile.php so old profile URLs resolve.
  chatbbs    The Chat/BBS section landing page (/chatbbs/), the target of the
             "Chat/BBS" navbar button on every Exchange, profile and history page.
             recover_forum.py already stores every capture of it under
             tools/forum_raw/chat/; this publishes the one closest to 2002-06
             (the 2002 "launching point" page with Chat and BBS entries) at
             /chatbbs/index.html and /chatbbs/index.php. No network needed.
  search     The BBS "Search the BBS" form (/bbs/search.php). Every captured
             query variant is the same empty form, so ONE representative is
             kept at its original path (same policy as the Exchange search form).
  prelaunch  The 2001 pre-launch site (Firaxis/EA, before the retail site went
             live on 2002-02-12): Features, About Sid, News, Press release,
             Demo, Previews, Product info, Screenshots, and the Sid Meier chat
             transcript. Restored at their ORIGINAL root paths so old citations
             (simgolf.ea.com/features.html) still resolve; the 2001 home page
             goes to /index-2001.html because /index.html is the Hugo home page,
             and the 2001 pages' links to it are rewritten accordingly.
  history    Distinct historical versions of every static page. The mirror keeps
             one capture per URL (closest to 2002-06); this fetches every
             distinct capture (by CDX digest), compares the VISIBLE TEXT (ads,
             scripts, session ids, whitespace stripped), and keeps one capture
             per genuinely different text version under
             /history/<page>/<timestamp>.html, with an index at /history/.

Every saved file is fetched raw (`id_`), cruft-stripped, validated, and recorded
with origin URL + Wayback URL + timestamp + sha256 in extras_manifest.json.
Captures that turn out to be EA's login/registration wall are never saved.

Uses the cached domain CDX (tools/cdx/simgolf_domain_cdx.json — refresh it with
`archive_download.refresh_cdx()`), except `history`, which asks the CDX server
for per-URL content digests.

Stdlib only. Idempotent: anything already recorded in extras_manifest.json with
the file on disk is not re-fetched.

Usage:
  python3 tools/recover_extras.py                       # everything
  python3 tools/recover_extras.py --only profiles       # profiles|chatbbs|search|prelaunch|history
  python3 tools/recover_extras.py --workers 4
"""
import argparse
import hashlib
import html
import json
import os
import re
import sys
import threading
import time
import urllib.parse
from concurrent.futures import ThreadPoolExecutor

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, HERE)
import archive_download as ad  # noqa: E402  (shared fetch / strip / validate)

REPO = ad.REPO
STATIC = ad.STATIC
DATA_BBS = os.path.join(REPO, "data", "bbs")
EXTRAS_MANIFEST = os.path.join(REPO, "extras_manifest.json")
MISSING = ad.MISSING

CUTOVER = "20020212000000"   # first capture of the retail site (/index.php)
PRELAUNCH = {                # original path -> repo-relative destination
    "/index.html": "index-2001.html",
    "/features.html": "features.html",
    "/sid.html": "sid.html",
    "/news.html": "news.html",
    "/pressrelease.html": "pressrelease.html",
    "/demo.html": "demo.html",
    "/previews.html": "previews.html",
    "/prodinfo/": "prodinfo/index.html",
    "/screenshots/": "screenshots/index.html",
    "/chatlogs/": "chatlogs/index.html",
}
# Pages whose history we track beyond archive_download's page scope.
HISTORY_EXTRA = set(PRELAUNCH) | {"/", "/index.php"}

LOGIN_MARKERS = (b"log in to the site", b"<title>simgolf: login/registration")
EXTRAS_START = "<!-- extras-missing:start -->"
EXTRAS_END = "<!-- extras-missing:end -->"

lock = threading.Lock()


# --------------------------------------------------------------------------- #
# helpers
# --------------------------------------------------------------------------- #
def cdx_rows():
    return json.load(open(ad.CDX_PATH))[1:]


def split(original):
    p = urllib.parse.urlparse(original)
    return urllib.parse.unquote(p.path or "/"), p.query


def is_login_wall(data):
    low = data[:20000].lower()
    return any(m in low for m in LOGIN_MARKERS)


def visible_text(data):
    """Normalised visible text, used to decide whether two captures differ."""
    t = data.decode("latin-1")
    t = re.sub(r"(?is)<(script|style)\b.*?</\1>", " ", t)
    t = re.sub(r"(?s)<!--.*?-->", " ", t)
    t = re.sub(r"<[^>]+>", " ", t)
    t = html.unescape(t)
    t = re.sub(r"PHPSESSID=[0-9a-f]+", "", t)
    return re.sub(r"\s+", " ", t).strip()


def inject_base(data, href):
    """Add <base href> so a page saved away from its original directory still
    resolves its relative image / CSS / link references."""
    tag = b'<base href="' + href.encode() + b'">'
    if re.search(rb"(?i)<base\s", data[:4000]):
        return data
    m = re.search(rb"(?i)<head[^>]*>", data)
    if m:
        return data[:m.end()] + tag + data[m.end():]
    return tag + data


def load_manifest():
    if os.path.exists(EXTRAS_MANIFEST):
        return json.load(open(EXTRAS_MANIFEST))
    return {"site": ad.DOMAIN, "generator": "recover_extras.py", "files": {}}


def save_manifest(man):
    man["generated_utc"] = time.strftime("%Y-%m-%dT%H:%M:%SZ", time.gmtime())
    kinds = {}
    for f in man["files"].values():
        kinds[f["kind"]] = kinds.get(f["kind"], 0) + 1
    man["counts"] = dict(sorted(kinds.items()), total=len(man["files"]))
    man["files"] = dict(sorted(man["files"].items()))
    tmp = EXTRAS_MANIFEST + ".tmp"
    with open(tmp, "w") as f:
        json.dump(man, f, indent=2)
    os.replace(tmp, EXTRAS_MANIFEST)


def have(man, rel, ts):
    rec = man["files"].get(rel)
    return rec and rec["capture_timestamp"] == ts and os.path.exists(os.path.join(STATIC, rel))


def grab(ts, original):
    """Fetch raw bytes + strip cruft. Returns (wayback_url, data)."""
    wb, data = ad.fetch(ts, original)
    return wb, ad.strip_cruft(data)


def save(man, rel, kind, original, wb, ts, data, **extra):
    dest = os.path.join(STATIC, rel)
    os.makedirs(os.path.dirname(dest), exist_ok=True)
    with open(dest, "wb") as f:
        f.write(data)
    rec = {"local": rel, "kind": kind, "original_url": original, "wayback_url": wb,
           "capture_timestamp": ts, "bytes": len(data), "sha256": ad.sha256(data)}
    rec.update(extra)
    with lock:
        man["files"][rel] = rec


def run_parallel(fn, items, workers):
    out = []
    with ThreadPoolExecutor(max_workers=workers) as ex:
        for r in ex.map(fn, items):
            out.append(r)
    return out


# --------------------------------------------------------------------------- #
# profiles
# --------------------------------------------------------------------------- #
PROFILE_FIELDS = [("user", r"User:\s*(.*?)\s*Member since:"),
                  ("member_since", r"Member since:\s*(.*?)\s*(?:-\s*[\d,]+\s*day\(s\))?\s*Last login:"),
                  ("last_login", r"Last login:\s*(.*?)\s*Total posts:"),
                  ("total_posts", r"Total posts:\s*(\d+)"),
                  ("rank", r"Rank:\s*(.*?)\s*Quote:"),
                  ("quote", r"Quote:\s*(.*?)\s*(?:Start page|©)")]


def parse_profile(data):
    txt = visible_text(data)
    rec = {}
    for key, rx in PROFILE_FIELDS:
        m = re.search(rx, txt)
        rec[key] = m.group(1).strip() if m else None
    if rec.get("total_posts"):
        rec["total_posts"] = int(rec["total_posts"])
    if rec.get("quote") in ("None", ""):
        rec["quote"] = None
    return rec


def do_profiles(man, workers):
    caps = {}
    for o, ts, st, mime, ln in cdx_rows():
        path, q = split(o)
        if st != "200" or not path.endswith("/bbs/profile.php"):
            continue
        uid = dict(urllib.parse.parse_qsl(q)).get("bbs_user_id_profile")
        if uid and uid.isdigit():
            caps.setdefault(uid, []).append((ts, o))
    # newest first: the latest capture has the final post count / rank
    work = [(uid, sorted(v, reverse=True)) for uid, v in sorted(caps.items())]
    print("profiles: %d members, %d captures" % (len(work), sum(len(v) for _, v in work)))
    profiles, failed = {}, []

    def one(item):
        uid, ordered = item
        rel = "bbs/profile/%s.html" % uid
        for ts, original in ordered:
            if have(man, rel, ts):
                data = open(os.path.join(STATIC, rel), "rb").read()
            else:
                try:
                    wb, data = grab(ts, original)
                except Exception as e:  # try the next-newest capture
                    print("  profile %s @%s fetch failed: %s" % (uid, ts, e))
                    continue
                if is_login_wall(data) or b"Profile details" not in data:
                    continue
                data = inject_base(data, "/bbs/")
                save(man, rel, "bbs-profile", original, wb, ts, data,
                     captures_available=len(ordered))
            rec = parse_profile(data)
            rec.update({"id": uid, "capture_timestamp": ts, "captures_available": len(ordered)})
            with lock:
                profiles[uid] = rec
            return
        with lock:
            failed.append(uid)

    run_parallel(one, work, workers)
    os.makedirs(DATA_BBS, exist_ok=True)
    with open(os.path.join(DATA_BBS, "profiles.json"), "w") as f:
        json.dump(dict(sorted(profiles.items(), key=lambda kv: int(kv[0]))), f, indent=1)
    write_profile_shim(sorted(profiles))
    print("profiles: saved %d, unrecoverable %d" % (len(profiles), len(failed)))
    return {"profiles": len(profiles), "profile_captures": sum(len(v) for _, v in work),
            "profiles_failed": failed}


def write_profile_shim(uids):
    """Client-side redirect for old /bbs/profile.php?bbs_user_id_profile=N links
    (static hosts can't route on query strings — same pattern as PIL-68)."""
    shim = """<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Member profile — SimGolf Archive</title>
<meta name="robots" content="noindex">
<script>
(function () {
  var known = %s;
  var q = new URLSearchParams(location.search);
  var id = q.get('bbs_user_id_profile') || '';
  location.replace(known.indexOf(id) >= 0 ? '/bbs/profile/' + id + '.html' : '/bbs/');
})();
</script>
</head>
<body>
<p>Redirecting&hellip; <a href="/bbs/">SimGolf BBS</a></p>
</body>
</html>
""" % json.dumps(uids)
    with open(os.path.join(STATIC, "bbs", "profile.php"), "w") as f:
        f.write(shim)


# --------------------------------------------------------------------------- #
# search form
# --------------------------------------------------------------------------- #
def do_search(man, workers):
    caps = []
    for o, ts, st, mime, ln in cdx_rows():
        path, q = split(o)
        if st == "200" and path.endswith("/bbs/search.php"):
            caps.append((ad.ts_distance(ts), ts, o))
    caps.sort()
    rel = "bbs/search.php"
    texts, kept = set(), None
    for _, ts, original in caps:
        try:
            wb, data = grab(ts, original)
        except Exception as e:
            print("  search @%s fetch failed: %s" % (ts, e))
            continue
        if is_login_wall(data):
            continue
        # the form text differs only in the selected category; compare without it
        texts.add(re.sub(r"Start page.*?Search the Forum", "", visible_text(data))[:4000])
        if kept is None:
            kept = (ts, original, wb, data)
    if kept:
        ts, original, wb, data = kept
        save(man, rel, "bbs-search-form", original, wb, ts, data,
             note="representative: %d captured query variants of the same search form"
                  % len(caps))
    print("search: %d captures, kept 1 representative" % len(caps))
    return {"search_captures": len(caps), "search_distinct_texts": len(texts)}


# --------------------------------------------------------------------------- #
# Chat/BBS landing page
# --------------------------------------------------------------------------- #
def do_chatbbs(man, workers):
    fm = json.load(open(os.path.join(REPO, "forum_manifest.json")))["captures"]
    best = None
    for rec in fm.values():
        if rec.get("kind") != "chat":
            continue
        path = os.path.join(HERE, "forum_raw", rec["local"])
        if not os.path.exists(path):
            continue
        data = open(path, "rb").read()
        if is_login_wall(data) or b"Chat/BBS" not in data:
            continue
        key = ad.ts_distance(rec["capture_timestamp"])
        if best is None or key < best[0]:
            best = (key, rec, data)
    if not best:
        print("chatbbs: no usable landing capture")
        return {"chatbbs": None}
    _, rec, data = best
    for rel in ("chatbbs/index.html", "chatbbs/index.php"):
        save(man, rel, "chatbbs-landing", rec["original_url"], rec["wayback_url"],
             rec["capture_timestamp"], data)
    print("chatbbs: published capture %s" % rec["capture_timestamp"])
    return {"chatbbs": rec["capture_timestamp"]}


# --------------------------------------------------------------------------- #
# 2001 pre-launch site
# --------------------------------------------------------------------------- #
HOME_LINK = re.compile(rb'(?i)(href\s*=\s*["\']?)(?:index\.html|\.\./)(\?PHPSESSID=[0-9a-f]+)?(?=["\' >])')


def rewrite_prelaunch(data):
    """The 2001 pages link home as `index.html` / `../`; in the archive the 2001
    home lives at /index-2001.html (the Hugo home owns /index.html)."""
    return HOME_LINK.sub(rb"\1/index-2001.html", data)


def do_prelaunch(man, workers):
    best = {}
    for o, ts, st, mime, ln in cdx_rows():
        path, q = split(o)
        if st != "200" or q or path not in PRELAUNCH or ts >= CUTOVER:
            continue
        if path not in best or ts > best[path][0]:  # latest pre-launch state
            best[path] = (ts, o)
    out = {}

    def one(path):
        ts, original = best[path]
        rel = PRELAUNCH[path]
        if have(man, rel, ts):
            out[path] = ts
            return
        wb, data = grab(ts, original)
        ok, why = ad.valid("page", path, data)
        if not ok or is_login_wall(data):
            print("  prelaunch %s rejected (%s)" % (path, why))
            return
        save(man, rel, "prelaunch-2001", original, wb, ts, rewrite_prelaunch(data))
        with lock:
            out[path] = ts

    run_parallel(one, sorted(best), workers)
    print("prelaunch: %d/%d pages" % (len(out), len(PRELAUNCH)))
    return {"prelaunch": out, "prelaunch_missing": sorted(set(PRELAUNCH) - set(out))}


# --------------------------------------------------------------------------- #
# historical versions
# --------------------------------------------------------------------------- #
def history_slug(path):
    # dots -> "_" so /index.html can't collide with /history/index.html
    s = path.strip("/").replace("/", "-").replace(".", "_")
    return s or "home"


def base_dir(path):
    return path if path.endswith("/") else path.rsplit("/", 1)[0] + "/"


def history_pages():
    pages = set()
    for o, ts, st, mime, ln in cdx_rows():
        path, q = split(o)
        if st == "200" and mime == "text/html" and not q and \
                (ad.classify(path, mime) == "page" or path in HISTORY_EXTRA):
            pages.add(path)
    return sorted(pages)


def digests_for(path):
    """Every 200 capture of one URL with its content digest (all host variants:
    the CDX canonicaliser folds www./:80 into one urlkey)."""
    url = "http://web.archive.org/cdx/search/cdx?" + urllib.parse.urlencode(
        {"url": ad.DOMAIN + path, "fl": "original,timestamp,statuscode,mimetype,digest",
         "filter": "statuscode:200"})
    rows = []
    for line in ad._cdx_get(url).splitlines():
        r = line.split(" ")
        if len(r) == 5 and r[3] == "text/html":
            rows.append(r)
    return rows


def do_history(man, workers):
    pages = history_pages()
    print("history: %d candidate pages" % len(pages))
    per_page = {}
    for i, path in enumerate(pages):
        try:
            rows = digests_for(path)
        except Exception as e:
            print("  CDX digests failed for %s: %s" % (path, e))
            continue
        first = {}
        for o, ts, st, mime, dg in sorted(rows, key=lambda r: r[1]):
            first.setdefault(dg, (ts, o))
        all_ts = sorted(r[1] for r in rows)
        per_page[path] = (sorted(first.values()), all_ts)
        time.sleep(1)
    jobs = [(p, ts, o) for p, (caps, _) in per_page.items() for ts, o in caps]
    print("history: %d distinct-digest captures to compare" % len(jobs))

    cache_dir = os.path.join(HERE, ".history_cache")
    os.makedirs(cache_dir, exist_ok=True)
    texts = {}

    def one(job):
        path, ts, original = job
        key = hashlib.sha1(("%s %s" % (ts, original)).encode()).hexdigest()
        cpath = os.path.join(cache_dir, key)
        if os.path.exists(cpath):
            data = open(cpath, "rb").read()
            wb = "https://web.archive.org/web/%sid_/%s" % (ts, original)
        else:
            try:
                wb, data = grab(ts, original)
            except Exception as e:
                print("  history %s @%s fetch failed: %s" % (path, ts, e))
                return
            with open(cpath, "wb") as f:
                f.write(data)
        if is_login_wall(data) or not ad.valid("page", path, data)[0]:
            return
        txt = visible_text(data)
        if len(txt) < 200:   # redirect stubs / error shells, not a page version
            return
        with lock:
            texts[(path, ts)] = (original, wb, data, hashlib.sha1(txt.encode()).hexdigest())

    run_parallel(one, jobs, workers)

    index = []
    for path, (caps, all_ts) in sorted(per_page.items()):
        versions, seen = [], {}
        for ts, original in caps:
            got = texts.get((path, ts))
            if not got:
                continue
            original, wb, data, th = got
            if th in seen:
                continue
            seen[th] = ts
            versions.append((ts, original, wb, data))
        if len(versions) < 2:
            continue   # one text version only: the mirror already has it
        slug = history_slug(path)
        entries = []
        for n, (ts, original, wb, data) in enumerate(versions):
            # a version is "current" until the next distinct version appears
            until = versions[n + 1][0] if n + 1 < len(versions) else all_ts[-1]
            rel = "history/%s/%s.html" % (slug, ts)
            if not have(man, rel, ts):
                save(man, rel, "history", original, wb, ts, inject_base(data, base_dir(path)),
                     page=path)
            entries.append({"ts": ts, "until": until, "rel": rel, "wayback": wb})
        index.append({"path": path, "slug": slug, "versions": entries,
                      "captures": len(all_ts), "distinct_digests": len(caps)})
    write_history_index(index)
    n = sum(len(p["versions"]) for p in index)
    print("history: %d pages with >1 text version, %d versions saved" % (len(index), n))
    return {"history_pages": len(index), "history_versions": n,
            "history_candidates": len(pages), "history_compared": len(jobs)}


def fmt(ts):
    return "%s-%s-%s" % (ts[:4], ts[4:6], ts[6:8])


def write_history_index(index):
    rows = []
    for p in index:
        if p["path"] in PRELAUNCH:
            live = "/" + PRELAUNCH[p["path"]].replace("index.html", "")
        elif p["path"] == "/index.php":
            live = "/"   # the 2002 home page is the Hugo home
        else:
            live = p["path"]
        rows.append('<h2><code>%s</code></h2>\n<p class="meta">%d captures in the Wayback '
                    'Machine, %d distinct versions of the text. Current archive copy: '
                    '<a href="%s">%s</a></p>\n<ol>' % (html.escape(p["path"]), p["captures"],
                                                       len(p["versions"]), html.escape(live),
                                                       html.escape(live)))
        for v in p["versions"]:
            rows.append('<li><a href="/%s">%s</a> <span class="meta">(captured %s; text '
                        'unchanged through at least %s) &middot; <a href="%s">Wayback</a>'
                        '</span></li>' % (v["rel"], fmt(v["ts"]), fmt(v["ts"]),
                                          fmt(v["until"]), html.escape(v["wayback"])))
        rows.append("</ol>")
    page = """<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Page history — SimGolf Archive</title>
<style>
body { font-family: Arial, Helvetica, sans-serif; font-size: 13px; max-width: 820px;
       margin: 24px auto; padding: 0 16px; color: #222; background: #fff; }
h1 { font-size: 20px; } h2 { font-size: 15px; margin: 22px 0 4px; }
.meta { color: #666; font-size: 12px; } li { margin: 2px 0; }
</style>
</head>
<body>
<h1>simgolf.ea.com &mdash; page history</h1>
<p>The archive shows each page as it stood closest to mid-2002. The Wayback Machine
also holds other versions of many pages, from the 2001 pre-launch site through
EA's later updates. Below is every version whose <em>visible text</em> differs
(rotating ads, session ids and layout-only changes are ignored), each saved as the
raw capture with its date. Generated by <code>tools/recover_extras.py</code>
(PIL-1483). The <a href="/index-2001.html">2001 pre-launch home page</a> is preserved
separately.</p>
%s
</body>
</html>
""" % "\n".join(rows)
    os.makedirs(os.path.join(STATIC, "history"), exist_ok=True)
    with open(os.path.join(STATIC, "history", "index.html"), "w") as f:
        f.write(page)


# --------------------------------------------------------------------------- #
# MISSING.md
# --------------------------------------------------------------------------- #
def write_missing(stats):
    lines = [EXTRAS_START, "## Extras: profiles, search, 2001 site, page history (PIL-1483)", "",
             "_Generated by recover_extras.py_", ""]
    if "profiles" in stats:
        lines.append("- **BBS member profiles:** %d members recovered from %d captures "
                     "(latest capture per member kept)." % (stats["profiles"], stats["profile_captures"]))
        if stats["profiles_failed"]:
            lines.append("  - No usable capture (login wall / fetch failure) for member ids: %s"
                         % ", ".join("`%s`" % u for u in stats["profiles_failed"]))
    if stats.get("chatbbs"):
        lines.append("- **Chat/BBS landing page:** `/chatbbs/` restored from the %s capture "
                     "(the 2002 page). The chat room it links to (`/chat/index.php`) was "
                     "behind EA's login and was never archived." % stats["chatbbs"])
    if "search_captures" in stats:
        lines.append("- **BBS search form:** %d captures of `/bbs/search.php`, all the same "
                     "empty search form (differing only in the pre-selected category); one "
                     "representative kept. Search itself was a live "
                     "database feature and is inert." % stats["search_captures"])
    if "prelaunch" in stats:
        lines.append("- **2001 pre-launch site:** %d of %d pages restored."
                     % (len(stats["prelaunch"]), len(PRELAUNCH)))
        if stats["prelaunch_missing"]:
            lines.append("  - Not recoverable: %s" % ", ".join("`%s`" % p for p in stats["prelaunch_missing"]))
        lines.append("  - Many 2001 layout images (`images/template_r*`, `corner_*`, "
                     "`contentbox_*`, `box_*`, `aboutsid.gif`, `EIcon.jpg`, …) were never "
                     "archived: Wayback holds only 404s or soft-404 HTML for them, so the "
                     "2001 pages render with gaps in their frame.")
    if "history_pages" in stats:
        lines.append("- **Page history:** %d static pages checked, %d distinct captures "
                     "compared; %d pages had more than one text version, %d versions saved "
                     "under `/history/`." % (stats["history_candidates"], stats["history_compared"],
                                             stats["history_pages"], stats["history_versions"]))
    lines += ["- **Login walls:** captures that are EA's login/registration form (2002-era "
              "`/bbs/`, `/chat/`, `/edit_avatar/`, `/login/`) are never saved as content.", "",
              EXTRAS_END]
    block = "\n".join(lines) + "\n"
    existing = open(MISSING).read() if os.path.exists(MISSING) else ""
    if EXTRAS_START in existing:
        pre, rest = existing.split(EXTRAS_START, 1)
        post = rest.split(EXTRAS_END, 1)[1].lstrip("\n")
        new = pre + block + ("\n" + post if post else "")
    else:
        new = existing.rstrip("\n") + "\n\n" + block
    with open(MISSING, "w") as f:
        f.write(new)


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--only", choices=["profiles", "chatbbs", "search", "prelaunch", "history"])
    ap.add_argument("--workers", type=int, default=4)
    args = ap.parse_args()
    man = load_manifest()
    stats = man.get("stats", {})
    steps = [("profiles", do_profiles), ("chatbbs", do_chatbbs), ("search", do_search),
             ("prelaunch", do_prelaunch), ("history", do_history)]
    for name, fn in steps:
        if args.only and args.only != name:
            continue
        stats.update(fn(man, args.workers))
        man["stats"] = stats
        save_manifest(man)
    write_missing(stats)
    print("Done. %s" % EXTRAS_MANIFEST)


if __name__ == "__main__":
    main()
