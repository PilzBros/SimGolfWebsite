#!/usr/bin/env python3
"""
exchange_recover.py — Recover SimGolf's Exchange + Teleport community archive.

WHY: After the forums, the user-built **course Exchange** and the **Teleport**
sharing flow were the second pillar of SimGolf's community — players uploaded
courses and short "stories", browsed them by genre and rating, and downloaded
them into the game. That content is the heaviest chunk of the Wayback capture
(~12k captures across /exchange + /teleport). This tool turns those raw captures
into a faithful, navigable static mirror plus structured data the Hugo templates
can render as a clean, paginated browse.

HOW: It reuses the validated archive_download.py primitives (raw `id_` fetch, cruft stripping,
type validation, sha256 provenance) from archive_download.py and adds the
Exchange-specific work:

  - FLATTEN dynamic, query-driven URLs to stable static paths:
      /exchange/courses/detail/index.php?sg_course_id=489  -> exchange/courses/detail/489.html
      /exchange/courses/results.php?resultOrderBy=CASH&...  -> exchange/courses/browse/<slug>.html
      /exchange/stories/results.php?genre=C&...             -> exchange/stories/browse/<slug>.html
      /exchange/courses/search.php  (form, identical for all queries) -> exchange/courses/search.html
  - PARSE each course detail page into a structured record (name, author, type,
    holes/par/yards, cash, fun & skill ratings, downloads, description, the
    /sg_exchange screenshot it references, the in-game download size).
  - PARSE the paginated listing pages for the story metadata (id, title, author),
    because stories have NO standalone detail page on the site — the listings are
    the only surviving source of their names.
  - SELF-HOST the /sg_exchange course screenshots (thumb + full JPEGs) in the repo.
  - EMIT data/exchange/courses.json and data/exchange/stories.json for Hugo.
  - RECORD honestly what cannot be recovered in MISSING.md (see below).

WHAT IS NOT RECOVERABLE (and why) — written to MISSING.md, never papered over:
  - The actual course `.cse` files and story files. The "Download this course"
    link points at /teleport/simgolf/dl_start.php, which is a **login wall**
    (EA/Maxis account required). Wayback only ever captured the login form, never
    the gated payload. The files were never public, so they are not in the archive.
  - /teleport/.../dl_start.php (839 unique) and detail/rate_course.php (435) are
    all the same login wall. We recover ONE representative of each to prove it,
    not 1,274 identical copies.
  - /exchange/{courses,stories}/search.php (294 unique) are the same static search
    FORM regardless of the query string; we keep one canonical copy of each.
  - /exchanimages/* (28 captures) are all 302 redirects — no 200 ever captured.

Stdlib only. Idempotent: a flattened file already on disk whose capture timestamp
matches the manifest is left alone, so re-runs only fetch what's missing.

Usage:
  python3 tools/exchange_recover.py                 # recover everything in scope
  python3 tools/exchange_recover.py --only details  # details | listings | shots | teleport
  python3 tools/exchange_recover.py --limit 20      # cap downloads (smoke test)
  python3 tools/exchange_recover.py --parse-only     # re-parse on-disk HTML -> data/*.json
"""
import argparse
import json
import os
import re
import sys
import time
import urllib.parse

# Reuse the archive_download.py primitives so recovery behaves identically: raw id_ fetch,
# AOL-ad cruft stripping, type validation, sha256, and the shared manifest.
import archive_download as ad

HERE = ad.HERE
REPO = ad.REPO
STATIC = ad.STATIC
MANIFEST = ad.MANIFEST
DATA = os.path.join(REPO, "data", "exchange")
MISSING = ad.MISSING
TARGET = int(ad.TARGET_TS)

# In-scope first path segments.
SCOPE_PREFIXES = ("/exchange", "/teleport", "/sg_exchange")

# The login-walled / form-only / duplicate URL families. We recover ONE
# representative of each (the closest-to-2002 capture) and list the rest as
# intentionally-not-fetched in MISSING.md, so the count is honest.
REPRESENTATIVE_ONLY = {
    "/exchange/courses/detail/rate_course.php": "login wall (rate-a-course popup; account required)",
    "/teleport/simgolf/dl_start.php": "login wall (course download; the .cse file is gated, never public)",
    "/teleport/simgolf/stories/dl_start.php": "login wall (story download; the story file is gated, never public)",
    "/exchange/courses/search.php": "static search form (identical for every query string)",
    "/exchange/stories/search.php": "static search form (identical for every query string)",
}


# ---------------------------------------------------------------------------
# Flattening: dynamic URL -> stable static path under static/
# ---------------------------------------------------------------------------

def query_slug(query):
    """Stable, human-readable slug for a listing query. Order-independent so the
    same view always lands at the same path. e.g. resultOrderBy=CASH&dir=desc
    -> 'cash-desc'; genre=C added as '_genreC'; empty query -> 'default'."""
    q = dict(urllib.parse.parse_qsl(query, keep_blank_values=False))
    order = (q.get("resultOrderBy") or "").lower()
    direction = (q.get("resultOrderByDirection") or "").lower()
    parts = []
    if order:
        parts.append(order + (("-" + direction) if direction else ""))
    if q.get("genre"):
        parts.append("genre" + q["genre"])
    if q.get("keywords"):
        kw = re.sub(r"[^a-z0-9]+", "-", q["keywords"].lower()).strip("-")
        if kw:
            parts.append("kw-" + kw)
    for idkey in ("search_avatar_id", "sea_avatar_id"):
        if q.get(idkey):
            parts.append("avatar" + q[idkey])
    if q.get("page"):
        parts.append("p" + q["page"])
    return "-".join(parts) if parts else "default"


def flatten(path):
    """Map a site path (may carry a query) to a stable repo-relative file under
    static/. Returns the relative path, or None if the URL is out of scope."""
    base, _, query = path.partition("?")
    base = urllib.parse.unquote(base)

    # Course detail: key by sg_course_id -> detail/<id>.html
    if base == "/exchange/courses/detail/index.php":
        cid = dict(urllib.parse.parse_qsl(query)).get("sg_course_id")
        if cid and cid.isdigit():
            return "exchange/courses/detail/%s.html" % cid
        return None

    # Listings: flatten the query to a readable slug, paginated by ?page.
    if base == "/exchange/courses/results.php":
        return "exchange/courses/browse/%s.html" % query_slug(query)
    if base == "/exchange/stories/results.php":
        return "exchange/stories/browse/%s.html" % query_slug(query)

    # Search forms collapse to one canonical copy each (query dropped).
    if base == "/exchange/courses/search.php":
        return "exchange/courses/search.html"
    if base == "/exchange/stories/search.php":
        return "exchange/stories/search.html"

    # Exchange / Teleport landing + structural pages, screenshots, assets:
    # keep their original path so relative links and citations survive.
    rel = base.lstrip("/")
    if base.endswith("/") or base == "":
        rel = (rel + "index.html") if rel else "index.html"
    return rel


# ---------------------------------------------------------------------------
# Parsing recovered HTML -> structured records
# ---------------------------------------------------------------------------

def _num(s):
    """'10,213,700' -> 10213700 ; '2,717.0' -> 2717.0 ; '' / 'N/A' -> None."""
    if s is None:
        return None
    t = s.replace(",", "").strip()
    if not re.match(r"^-?\d+(\.\d+)?$", t):
        return None
    return float(t) if "." in t else int(t)


def parse_course_detail(cid, html):
    """Pull the structured course record out of a recovered detail page. The page
    lays out stats as `<b>Label:</b> value<br>` in a left column, the course name
    in <span class="Name">, a free-text description before the Rate link, and a
    /sg_exchange screenshot in the right column."""
    rec = {"id": int(cid)}
    m = re.search(r'<span class="Name">(.*?)</span>', html, re.S)
    rec["name"] = re.sub(r"\s+", " ", m.group(1)).strip() if m else None

    pairs = {}
    for label, val in re.findall(r"<b>([^<]+?):</b>\s*(.*?)<br>", html, re.S):
        label = label.strip()
        val = re.sub(r"<[^>]+>", "", val)
        val = re.sub(r"\s+", " ", val).strip()
        if label not in pairs:  # 'Created By' appears twice; keep the first
            pairs[label] = val

    rec["author"] = pairs.get("Created By")
    rec["type"] = pairs.get("Type")
    rec["holes"] = _num(pairs.get("Holes"))
    rec["par"] = _num(pairs.get("Par"))
    rec["yards"] = _num(pairs.get("Yards"))
    rec["cash"] = _num(pairs.get("Cash"))
    rec["fun_rating"] = _num(pairs.get("Fun Rating"))
    rec["skill_rating"] = _num(pairs.get("Skill Rating"))
    rec["skill_length"] = _num(pairs.get("Skill (length)"))
    rec["skill_accuracy"] = _num(pairs.get("Skill (accuracy)"))
    rec["imagination"] = _num(pairs.get("Imagination"))
    rec["downloads"] = _num(pairs.get("Total Downloads"))

    # User rating renders as star GIFs (rating_full/half/empty.gif), not text — a
    # rated course shows e.g. 3x full + 1x half = 3.5 stars. Count them; fall back
    # to the literal text ("Not yet rated") when no stars were drawn.
    rseg = re.search(r"User Rating:</b>(.*?)<br>", html, re.S)
    seg = rseg.group(1) if rseg else ""
    stars = len(re.findall(r"rating_full\.gif", seg)) + 0.5 * len(re.findall(r"rating_half\.gif", seg))
    rtext = re.sub(r"<[^>]+>", "", seg)
    rtext = re.sub(r"\s+", " ", rtext).strip()
    rec["user_rating_stars"] = stars if stars else None
    rec["user_rating"] = rtext or ("%g / 5" % stars if stars else None)

    # Description: the free text after the stats block, before the "Rate this
    # course" link. Grab the chunk between the last stat <br> run and the Rate <a>.
    desc = None
    dm = re.search(r"Created By:</b>[^<]*<br>\s*<br>(.*?)<p>", html, re.S)
    if dm:
        desc = re.sub(r"<[^>]+>", "", dm.group(1))
        desc = re.sub(r"\s+", " ", desc).strip()
    rec["description"] = desc or None

    sm = re.search(r'(/sg_exchange/[^"\']+_full\.jpg)', html)
    rec["screenshot_full"] = sm.group(1) if sm else None
    if rec["screenshot_full"]:
        rec["screenshot_thumb"] = rec["screenshot_full"].replace("_full.jpg", "_thumb.jpg")
    else:
        tm = re.search(r'(/sg_exchange/[^"\']+_thumb\.jpg)', html)
        rec["screenshot_thumb"] = tm.group(1) if tm else None

    dm = re.search(r"Download this course \(([^)]+)\)", html)
    rec["download_size"] = dm.group(1).strip() if dm else None

    rec["detail_path"] = "/exchange/courses/detail/%s.html" % cid
    return rec


def parse_story_rows(html):
    """Stories have no detail page; the listing rows are the only record of their
    names. Each story block opens with the title in <span class="Name">, then
    `Created By: <a>author</a>`, and ends with one or more teleport download links
    carrying sg_story_id (the id appears twice per story — a thumbnail link and
    the download link). Anchor on the Name span (exactly one per story) and scope
    the author + id lookup to that story's block, so titles, authors, and ids stay
    aligned and ids are not double-counted."""
    rows = []
    names = list(re.finditer(r'<span class="Name">(.*?)</span>', html, re.S))
    for k, m in enumerate(names):
        title = re.sub(r"\s+", " ", m.group(1)).strip()
        end = names[k + 1].start() if k + 1 < len(names) else len(html)
        block = html[m.end():end]
        sid = re.search(r"sg_story_id=(\d+)", block)
        if not sid:
            continue
        # Author sits inside the Created By anchor (or as bare text if unlinked).
        au = re.search(r"Created By:</b>\s*(?:<a[^>]*>)?\s*([^<]+?)\s*(?:</a>)?\s*<",
                       block)
        author = au.group(1).strip() if au and au.group(1).strip() else None
        rows.append({"id": int(sid.group(1)), "title": title, "author": author})
    return rows


# ---------------------------------------------------------------------------
# Link rewriting so the flattened static mirror stays navigable
# ---------------------------------------------------------------------------

def rewrite_listing_links(html, depth_to_detail):
    """On listing pages, rewrite the dynamic course-detail links to the flattened
    static paths so clicking a course works in the static mirror. depth_to_detail
    is the relative hop from the listing file to exchange/courses/detail/."""
    def repl(m):
        return '%sdetail/%s.html' % (depth_to_detail, m.group(1))
    # matches href="detail/index.php?sg_course_id=489" and absolute variants
    html = re.sub(r'(?:\.\./)*(?:exchange/courses/)?detail/index\.php\?sg_course_id=(\d+)',
                  repl, html)
    return html


# ---------------------------------------------------------------------------
# Main recovery
# ---------------------------------------------------------------------------

def in_scope(path):
    base = path.split("?", 1)[0]
    return any(base.startswith(p) for p in SCOPE_PREFIXES)


def build_worklist():
    """From the cached CDX best-200 captures, produce the fetch list under the
    tiered policy, plus the 'representative-only' skip ledger for MISSING.md."""
    best = ad.best_captures()  # {norm_path: (ts, original, mime, length)}
    work = []
    rep_seen = {}        # base -> chosen representative norm_path
    rep_skipped = {}     # base -> count of additional URLs not fetched
    for path, (ts, original, mime, ln) in best.items():
        if not in_scope(path):
            continue
        base = path.split("?", 1)[0]
        if base in REPRESENTATIVE_ONLY:
            # keep the single closest-to-target capture; tally the rest
            if base not in rep_seen:
                rep_seen[base] = (path, ts, original, mime, ln)
            else:
                kept_ts = rep_seen[base][1]
                if ad.ts_distance(ts) < ad.ts_distance(kept_ts):
                    rep_seen[base] = (path, ts, original, mime, ln)
                rep_skipped[base] = rep_skipped.get(base, 0) + 1
            continue
        rel = flatten(path)
        if rel is None:
            continue
        work.append((path, ts, original, mime, ln, rel))
    for base, (path, ts, original, mime, ln) in rep_seen.items():
        rep_skipped.setdefault(base, 0)
        work.append((path, ts, original, mime, ln, flatten(path) or _rep_rel(base)))
    return work, rep_skipped


def _rep_rel(base):
    return base.lstrip("/") if not base.endswith("/") else base.lstrip("/") + "index.html"


def kind_of(rel, mime, base):
    if base.startswith("/sg_exchange") or rel.startswith("sg_exchange"):
        return "screenshot"
    if mime in ("image/gif", "image/jpeg", "image/png", "text/css",
                "application/x-javascript", "application/javascript"):
        return "asset"
    if base.endswith(".cab"):
        return "file"
    if "/courses/detail/" in rel and re.search(r"/\d+\.html$", rel):
        return "course"
    if "/browse/" in rel:
        return "listing"
    return "page"


def only_match(kind, only):
    if not only:
        return True
    return {"details": "course", "listings": "listing",
            "shots": "screenshot", "teleport": None}.get(only, only) == kind \
        or (only == "teleport" and kind in ("page", "asset", "file"))


def fetch_one(item):
    """Fetch + validate + (for listings) rewrite + write one item to disk. Pure
    per-item work, safe to run in a worker thread — it only touches its own dest
    file. Returns (rel, kind, record, parsed) on success; raises on failure."""
    path, ts, original, mime, ln, rel = item
    base = path.split("?", 1)[0]
    kind = kind_of(rel, mime, base)
    dest = os.path.join(STATIC, rel)
    wb, data = ad.fetch(ts, original)
    vkind = "page" if kind in ("course", "listing", "page") else \
            ("asset" if kind in ("asset", "screenshot") else "file")
    if vkind == "page":
        data = ad.strip_cruft(data)
    ok, why = ad.valid(vkind, rel, data)
    if not ok:
        raise ValueError("validation failed (%s, %d bytes)" % (why, len(data)))
    if kind == "listing":
        depth = "../" if "/browse/" in rel else ""
        data = rewrite_listing_links(data.decode("latin-1"), depth).encode("latin-1")
    os.makedirs(os.path.dirname(dest), exist_ok=True)
    with open(dest, "wb") as f:
        f.write(data)
    record = {
        "local": rel, "kind": kind, "storage": "repo",
        "original_url": original, "wayback_url": wb,
        "capture_timestamp": ts, "mimetype": mime,
        "bytes": len(data), "sha256": ad.sha256(data),
    }
    parsed = None
    if kind == "course":
        cid = re.search(r"/(\d+)\.html$", rel).group(1)
        parsed = ("course", parse_course_detail(cid, data.decode("latin-1")))
    elif kind == "listing":
        parsed = ("stories", parse_story_rows(data.decode("latin-1")))
    return rel, kind, record, parsed


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--only", choices=["details", "listings", "shots", "teleport"])
    ap.add_argument("--limit", type=int, default=0)
    ap.add_argument("--delay", type=float, default=0.4)
    ap.add_argument("--workers", type=int, default=6,
                    help="concurrent Wayback connections; overlaps throttle backoff")
    ap.add_argument("--parse-only", action="store_true",
                    help="skip downloading; re-parse on-disk HTML into data/*.json")
    ap.add_argument("--missing-only", action="store_true",
                    help="only fetch items with no file on disk yet; never replace an "
                         "existing file just because a closer capture was indexed later")
    args = ap.parse_args()

    os.makedirs(DATA, exist_ok=True)

    manifest = json.load(open(MANIFEST)) if os.path.exists(MANIFEST) else {"assets": []}
    by_local = {a["local"]: a for a in manifest.get("assets", [])}

    courses = {}
    stories = {}

    if not args.parse_only:
        work, rep_skipped = build_worklist()
        # Apply --only BEFORE --limit so a capped smoke test actually fetches the
        # requested kind, not whatever sorts first.
        if args.only:
            work = [w for w in work
                    if only_match(kind_of(w[5], w[3], w[0].split("?", 1)[0]), args.only)]
        work.sort(key=lambda w: w[5])
        if args.limit:
            work = work[:args.limit]
        from collections import Counter
        kc = Counter(kind_of(w[5], w[3], w[0].split("?", 1)[0]) for w in work)
        print("In scope to fetch: %d  (%s)" % (len(work), dict(kc)))

        # Idempotency pass: drop items already on disk with a matching capture,
        # ingesting their content so data/*.json stays complete on a resumed run.
        todo = []
        skip = 0
        for item in work:
            path, ts, original, mime, ln, rel = item
            kind = kind_of(rel, mime, path.split("?", 1)[0])
            dest = os.path.join(STATIC, rel)
            prev = by_local.get(rel)
            if prev and (prev.get("capture_timestamp") == ts or args.missing_only) \
                    and os.path.exists(dest) and os.path.getsize(dest) > 0:
                skip += 1
                if kind == "course":
                    _ingest_course(rel, dest, courses)
                elif kind == "listing":
                    _ingest_listing(rel, dest, stories)
                continue
            todo.append(item)
        print("Already recovered: %d  ->  to fetch now: %d" % (skip, len(todo)))

        import threading
        from concurrent.futures import ThreadPoolExecutor, as_completed
        lock = threading.Lock()
        got = fail = 0
        failures = []
        with ThreadPoolExecutor(max_workers=args.workers) as ex:
            futs = {ex.submit(fetch_one, it): it for it in todo}
            for fut in as_completed(futs):
                it = futs[fut]
                try:
                    rel, kind, record, parsed = fut.result()
                except Exception as e:
                    with lock:
                        fail += 1
                        failures.append((it[0], str(e)))
                    print("  FAIL %s -> %s" % (it[5], e))
                    continue
                with lock:
                    by_local[rel] = record
                    if parsed and parsed[0] == "course":
                        courses[parsed[1]["id"]] = parsed[1]
                    elif parsed and parsed[0] == "stories":
                        for r in parsed[1]:
                            stories[r["id"]] = r
                    got += 1
                    if got % 25 == 0:
                        _flush(manifest, by_local)
                        _write_data(courses, stories)
                        print("  ... %d/%d fetched (%d failed)" % (got, len(todo), fail))

        _flush(manifest, by_local)
        _write_missing(rep_skipped, failures, courses)
        print("\nFetch done. got=%d skipped=%d failed=%d" % (got, skip, fail))
    else:
        # parse-only: walk on-disk flattened HTML
        for root, _, files in os.walk(os.path.join(STATIC, "exchange", "courses", "detail")):
            for fn in files:
                if fn.endswith(".html"):
                    _ingest_course(os.path.relpath(os.path.join(root, fn), STATIC),
                                   os.path.join(root, fn), courses)
        for sub in ("courses", "stories"):
            d = os.path.join(STATIC, "exchange", sub, "browse")
            if os.path.isdir(d):
                for fn in os.listdir(d):
                    if fn.endswith(".html"):
                        _ingest_listing(os.path.join("exchange", sub, "browse", fn),
                                        os.path.join(d, fn), stories)

    _write_data(courses, stories)


def _ingest_course(rel, dest, courses):
    cid = re.search(r"/(\d+)\.html$", rel)
    if not cid:
        return
    html = open(dest, "rb").read().decode("latin-1")
    courses[int(cid.group(1))] = parse_course_detail(cid.group(1), html)


def _ingest_listing(rel, dest, stories):
    if "/stories/" not in rel:
        return
    html = open(dest, "rb").read().decode("latin-1")
    for r in parse_story_rows(html):
        stories[r["id"]] = r


def _flush(manifest, by_local):
    manifest["assets"] = sorted(by_local.values(), key=lambda a: a["local"])
    manifest["generated_utc"] = time.strftime("%Y-%m-%dT%H:%M:%SZ", time.gmtime())
    manifest["counts"] = {
        "total_in_manifest": len(manifest["assets"]),
        "repo": sum(1 for a in manifest["assets"] if a.get("storage") == "repo"),
        "repo_media": sum(1 for a in manifest["assets"] if a.get("storage") == "repo-media"),
    }
    tmp = MANIFEST + ".tmp"
    with open(tmp, "w") as f:
        json.dump(manifest, f, indent=2)
    os.replace(tmp, MANIFEST)


def _write_data(courses, stories):
    clist = sorted(courses.values(), key=lambda c: c["id"])
    slist = sorted(stories.values(), key=lambda s: s["id"])
    out_c = os.path.join(DATA, "courses.json")
    out_s = os.path.join(DATA, "stories.json")
    with open(out_c, "w") as f:
        json.dump({"generated_utc": time.strftime("%Y-%m-%dT%H:%M:%SZ", time.gmtime()),
                   "source": "simgolf.ea.com Exchange (Wayback Machine)",
                   "count": len(clist), "courses": clist}, f, indent=2)
    with open(out_s, "w") as f:
        json.dump({"generated_utc": time.strftime("%Y-%m-%dT%H:%M:%SZ", time.gmtime()),
                   "source": "simgolf.ea.com Exchange story listings (Wayback Machine)",
                   "note": "Stories have no standalone detail page; these rows are "
                           "parsed from the surviving listing pages.",
                   "count": len(slist), "stories": slist}, f, indent=2)
    print("Wrote %s (%d courses) and %s (%d stories)"
          % (out_c, len(clist), out_s, len(slist)))


MISS_START = "<!-- exchange-missing:start -->"
MISS_END = "<!-- exchange-missing:end -->"


def _screenshot_gap(courses):
    """Tally course screenshots that a detail page references but Wayback never
    captured, split by kind. Each detail page names a /sg_exchange/.../_thumb.jpg
    (listing thumbnail) and a /sg_exchange/.../_full.jpg (detail screenshot), but
    the Internet Archive stored these unevenly — thumbnails survived far more
    often than full images. Returns a dict of per-kind {referenced, present,
    missing} plus a sample of courses whose full image is uncaptured."""
    def on_disk(ref):
        return bool(ref) and os.path.exists(os.path.join(STATIC, ref.lstrip("/")))

    stat = {"thumb": {"ref": 0, "present": 0}, "full": {"ref": 0, "present": 0}}
    sample = []
    for c in sorted(courses.values(), key=lambda c: c["id"]):
        for kind in ("thumb", "full"):
            ref = c.get("screenshot_" + kind)
            if not ref:
                continue
            stat[kind]["ref"] += 1
            if on_disk(ref):
                stat[kind]["present"] += 1
        full = c.get("screenshot_full")
        if full and not on_disk(full) and len(sample) < 12:
            sample.append((c["id"], c.get("name", "?"), full))
    for kind in stat:
        stat[kind]["missing"] = stat[kind]["ref"] - stat[kind]["present"]
    return stat, sample


def _write_missing(rep_skipped, failures, courses=None):
    """Write the Exchange gap report between marker comments so re-runs replace the
    section instead of stacking duplicates (same idempotent-marker pattern recover_forum.py
    used for the forum gaps)."""
    L = [MISS_START, "\n## Exchange + Teleport: not recovered\n",
         "\n_Generated by exchange_recover.py — %s UTC_\n\n"
         % time.strftime("%Y-%m-%d %H:%M", time.gmtime())]
    L.append("The user-built course **Exchange** and the **Teleport** download flow "
             "were account-gated. Wayback captured the public listing and detail "
             "pages, but never the gated payloads. Recorded honestly below.\n\n")
    L.append("### Not recoverable — never public\n\n")
    L.append("- **Course `.cse` files and story files.** The \"Download this course\" "
             "link targets `/teleport/simgolf/dl_start.php`, a login wall. The actual "
             "file download required an EA/Maxis account, so no course or story file "
             "was ever captured. The Exchange preserves each course's *metadata and "
             "screenshot*, not its playable file.\n")
    L.append("- **`/exchanimages/*`** — 28 captures in the CDX index, all HTTP 302 "
             "redirects. No 200 response was ever stored, so nothing is recoverable.\n")
    L.append("- **Listing pages past the first.** The live site paginated each "
             "`results.php` browse view 25 rows at a time via a `startRow` query "
             "parameter, but of the 2,438 `results.php` captures in the CDX index "
             "none carry a `startRow` beyond the first page — Wayback only ever "
             "archived the opening screenful of each sort/filter. The deeper pages "
             "are referenced-but-uncaptured. This loses no course *data*: course "
             "records are recovered from the id-keyed detail pages "
             "(`detail/<id>.html`), not from listing pagination, so a course absent "
             "from an archived first page is still captured via its detail page.\n\n")
    if courses:
        stat, sample = _screenshot_gap(courses)
        if stat["thumb"]["ref"] or stat["full"]["ref"]:
            t, fu = stat["thumb"], stat["full"]
            L.append("### Course screenshots referenced but never captured\n\n")
            L.append("Each course detail page names a listing thumbnail "
                     "(`/sg_exchange/.../_thumb.jpg`) and a full detail screenshot "
                     "(`/sg_exchange/.../_full.jpg`), but the Internet Archive stored "
                     "these unevenly — thumbnails survived far more often than full "
                     "images. Across the parsed courses:\n\n")
            L.append("- **Thumbnails:** %d referenced, %d self-hosted, **%d never "
                     "captured**.\n" % (t["ref"], t["present"], t["missing"]))
            L.append("- **Full screenshots:** %d referenced, %d self-hosted, **%d "
                     "never captured**.\n\n" % (fu["ref"], fu["present"], fu["missing"]))
            L.append("The course metadata is preserved in "
                     "`data/exchange/courses.json` regardless; only the pixels of the "
                     "uncaptured images are gone (no 200 for them exists in the CDX "
                     "index).\n\n")
            if sample:
                L.append("Examples of courses whose full screenshot was never "
                         "captured (id — name — path):\n\n")
                for cid, name, path in sample:
                    L.append("- `%s` — %s — `%s`\n" % (cid, name, path))
                if fu["missing"] > len(sample):
                    L.append("- …and %d more.\n" % (fu["missing"] - len(sample)))
                L.append("\n")
    if rep_skipped:
        L.append("### Recovered as one representative, not in full (login walls / duplicate forms)\n\n")
        L.append("These URL families are byte-for-byte identical across every query/id, "
                 "so a single closest-to-2002 capture is kept and the duplicates are "
                 "intentionally not re-fetched:\n\n")
        for base in sorted(rep_skipped):
            why = REPRESENTATIVE_ONLY.get(base, "duplicate")
            L.append("- `%s` — %s (%d additional captures not fetched)\n"
                     % (base, why, rep_skipped[base]))
        L.append("\n")
    if failures:
        L.append("### In scope but failed to download/validate\n\n")
        for path, why in failures:
            L.append("- `%s` — %s\n" % (path, why))
        L.append("\n")
    L.append(MISS_END + "\n")
    section = "".join(L)

    existing = open(MISSING).read() if os.path.exists(MISSING) else ""
    if MISS_START in existing and MISS_END in existing:
        pre = existing[:existing.index(MISS_START)]
        post = existing[existing.index(MISS_END) + len(MISS_END):].lstrip("\n")
        new = pre.rstrip("\n") + "\n\n" + section + ("\n" + post if post else "")
    else:
        new = existing.rstrip("\n") + "\n\n" + section
    with open(MISSING, "w") as m:
        m.write(new)
    print("Wrote Exchange/Teleport gap section to %s" % MISSING)


if __name__ == "__main__":
    main()
