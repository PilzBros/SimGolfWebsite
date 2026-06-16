#!/usr/bin/env python3
"""
archive_download.py — Faithful 2002 mirror of simgolf.ea.com from the Wayback Machine.

WHY: simgolf.ea.com (Maxis/EA's site for Sid Meier's SimGolf, shipped Jan 2002)
is long dead. To rebuild it as a static archive we need the *original* bytes the
2002 visitor saw — not the Wayback toolbar-injected HTML, and not AOL's ad
includes that EA embedded site-wide. This tool pulls raw captures, strips that
cruft, validates every file actually decodes as its claimed type, and records
where each byte came from so the archive can never quietly lie about provenance.

HOW: It works off a cached CDX index (tools/cdx/simgolf_domain_cdx.json — every
capture Wayback has of the domain). For each in-scope URL it picks the HTTP-200
capture closest to the target date (default 2002-06-01) and downloads the RAW
original bytes via the Wayback `id_` modifier (no toolbar, no rewriting). HTML is
run through a cruft stripper (AOL ad scripts + any stray Wayback comment).
Relative links are left untouched so navigation survives. Every saved file is
validated by magic bytes / content sniff, and provenance (origin URL + capture
timestamp + Wayback URL + sha256) is written to manifest.json.

SCOPE (PIL-64):
  - Static pages: /, /home, /about, /help, /news, /dloads, /downloads,
    /sitemap, /registration, /errors  (HTML only, by path prefix)
  - Shared assets: every unique GIF / JPEG / CSS / JS capture site-wide
    (these are the layout assets; course data lives behind .php, not as images)
  - Download content: .zip / .exe / .cse / .pro files. Anything <= COMMIT_MAX
    is saved into the repo; anything larger is recorded as `r2-pending` in the
    manifest (provenance only, not committed) for later upload to a files.
    R2 subdomain.

Stdlib only. Idempotent: a file already on disk with a matching capture
timestamp in the manifest is left alone, so re-runs only fetch what's missing.

Usage:
  python3 tools/archive_download.py                 # mirror everything in scope
  python3 tools/archive_download.py --refresh-cdx   # re-pull the CDX index first
  python3 tools/archive_download.py --only pages    # pages | assets | files
  python3 tools/archive_download.py --limit 20      # cap downloads (smoke test)
"""
import argparse
import hashlib
import json
import os
import re
import sys
import time
import urllib.parse
import urllib.request

HERE = os.path.dirname(os.path.abspath(__file__))
REPO = os.path.dirname(HERE)
STATIC = os.path.join(REPO, "static")            # Hugo serves this verbatim
CDX_PATH = os.path.join(HERE, "cdx", "simgolf_domain_cdx.json")
MANIFEST = os.path.join(REPO, "manifest.json")
MISSING = os.path.join(REPO, "MISSING.md")
R2_STAGING = os.path.join(REPO, "_r2_staging")   # gitignored; large media bound for R2

DOMAIN = "simgolf.ea.com"
TARGET_TS = "20020601000000"                      # SimGolf shipped Jan 2002
UA = "Mozilla/5.0 (compatible; SimGolf-Archive/1.0; historical preservation)"
COMMIT_MAX = 8 * 1024 * 1024                      # >8MB -> R2, don't commit

PAGE_PREFIXES = ("/home", "/about", "/help", "/news", "/dloads",
                 "/downloads", "/sitemap", "/registration", "/errors")
ASSET_MIMES = {"image/gif", "image/jpeg", "image/png", "text/css",
               "application/x-javascript", "application/javascript"}
FILE_EXTS = (".zip", ".exe", ".cse", ".pro")

# AOL ad cruft EA embedded site-wide; we strip it so the archived page doesn't
# fire dead requests at ads.web.aol.com. In practice the 2002 captures use the
# banner form <a href="...ads.web.aol.com/link/...">​<img src=".../image/...">​</a>,
# not just the adsWrapper.js / adsEnd.js script includes named in the ticket — so
# we cover both, plus a bare ad <img>.
CRUFT_PATTERNS = [
    re.compile(rb"<a\b[^>]*ads\.web\.aol\.com[^>]*>.*?</a>", re.I | re.S),
    re.compile(rb"<img\b[^>]*ads\.web\.aol\.com[^>]*>", re.I | re.S),
    re.compile(rb"<script[^>]*ads\.web\.aol\.com[^>]*>.*?</script>", re.I | re.S),
    re.compile(rb"<script[^>]*src=[\"'][^\"']*(adsWrapper|adsEnd)\.js[\"'][^>]*>.*?</script>", re.I | re.S),
    re.compile(rb"<script[^>]*(adsWrapper|adsEnd)\.js[^>]*>\s*</script>", re.I | re.S),
    # defensive: any Wayback toolbar block (id_ should already be clean)
    re.compile(rb"<!--\s*BEGIN WAYBACK TOOLBAR INSERT\s*-->.*?<!--\s*END WAYBACK TOOLBAR INSERT\s*-->", re.I | re.S),
]


def cdx_url():
    q = ("url=%s&matchType=domain&output=json"
         "&fl=original,timestamp,statuscode,mimetype,length" % DOMAIN)
    return "http://web.archive.org/cdx/search/cdx?" + q


def refresh_cdx():
    os.makedirs(os.path.dirname(CDX_PATH), exist_ok=True)
    print("Fetching CDX index from Wayback ...")
    req = urllib.request.Request(cdx_url(), headers={"User-Agent": UA})
    with urllib.request.urlopen(req, timeout=180) as r:
        data = r.read()
    with open(CDX_PATH, "wb") as f:
        f.write(data)
    print("  wrote %s (%d bytes)" % (CDX_PATH, len(data)))


def norm_path(original):
    """Path + query, port and scheme stripped. This is our identity for a URL."""
    p = urllib.parse.urlparse(original)
    pa = p.path or "/"
    if p.query:
        pa += "?" + p.query
    return pa


def ts_distance(ts):
    return abs(int(ts) - int(TARGET_TS))


def best_captures():
    """Return {norm_path: (timestamp, original, mimetype, length)} keeping, per
    URL, the HTTP-200 capture closest to TARGET_TS."""
    rows = json.load(open(CDX_PATH))[1:]
    best = {}
    for o, ts, st, mime, ln in rows:
        if st != "200":
            continue
        key = norm_path(o)
        if key not in best or ts_distance(ts) < ts_distance(best[key][0]):
            best[key] = (ts, o, mime, ln)
    return best


def first_seg(path):
    base = path.split("?", 1)[0]
    parts = base.split("/")
    return "/" + (parts[1] if len(parts) > 1 else "")


def classify(path, mime):
    base = path.split("?", 1)[0].lower()
    if any(base.endswith(e) for e in FILE_EXTS):
        return "file"
    if mime in ASSET_MIMES:
        return "asset"
    if mime == "text/html":
        if path == "/" or first_seg(path) in PAGE_PREFIXES:
            return "page"
    return None


def local_rel(path):
    """Map a site path to a repo-relative file path under static/, keeping the
    original directory structure so relative links resolve. Directory URLs become
    index.html; query strings are folded into the filename so distinct dynamic
    pages don't collide."""
    base, _, query = path.partition("?")
    base = urllib.parse.unquote(base)
    if base.endswith("/") or base == "":
        base = base + "index.html"
    rel = base.lstrip("/")
    if query:
        safe = re.sub(r"[^A-Za-z0-9._=+-]", "_", urllib.parse.unquote(query))
        root, ext = os.path.splitext(rel)
        rel = "%s__%s%s" % (root, safe, ext)
    return rel


def fetch(ts, original, retries=5):
    raw_url = "https://web.archive.org/web/%sid_/%s" % (ts, original)
    req = urllib.request.Request(raw_url, headers={"User-Agent": UA})
    last = None
    for attempt in range(retries):
        try:
            with urllib.request.urlopen(req, timeout=90) as r:
                return raw_url, r.read()
        except Exception as e:  # Wayback throttles bursts with 429s / refusals
            last = e
            time.sleep(4 * (attempt + 1))
    raise last


def strip_cruft(data):
    for pat in CRUFT_PATTERNS:
        data = pat.sub(b"", data)
    return data


def valid(kind, path, data):
    """True if the bytes decode as the type we expect — guards against redirect
    stubs and Wayback error pages masquerading as content."""
    if not data:
        return False, "empty"
    head = data[:16]
    base = path.split("?", 1)[0].lower()
    if base.endswith(".gif"):
        return (head[:6] in (b"GIF87a", b"GIF89a")), "gif-magic"
    if base.endswith((".jpg", ".jpeg")):
        return head[:3] == b"\xff\xd8\xff", "jpeg-magic"
    if base.endswith(".png"):
        return head[:8] == b"\x89PNG\r\n\x1a\n", "png-magic"
    if base.endswith(".zip"):
        return head[:4] in (b"PK\x03\x04", b"PK\x05\x06"), "zip-magic"
    if base.endswith(".exe"):
        return head[:2] == b"MZ", "exe-magic"
    if base.endswith(".css"):
        return not data.lstrip()[:6].lower().startswith(b"<html"), "css-nothtml"
    if base.endswith(".js"):
        return not data.lstrip()[:6].lower().startswith(b"<html"), "js-nothtml"
    if base.endswith((".cse", ".pro")):  # course/profile data, plain text
        return b"<html" not in data[:512].lower(), "text-notstub"
    # html pages
    low = data.lower()
    return (b"<html" in low or b"<!doctype" in low or b"<body" in low), "html-sniff"


def sha256(data):
    return hashlib.sha256(data).hexdigest()


def restrip():
    """Re-run cruft stripping over every HTML/PHP file already on disk. Idempotent:
    only files that actually change are rewritten, and their manifest bytes/sha256
    are refreshed so provenance stays accurate."""
    manifest = json.load(open(MANIFEST)) if os.path.exists(MANIFEST) else {"assets": []}
    by_local = {a["local"]: a for a in manifest.get("assets", [])}
    changed = 0
    for root, _, files in os.walk(STATIC):
        for fn in files:
            if not fn.lower().endswith((".html", ".php", ".htm")):
                continue
            dest = os.path.join(root, fn)
            data = open(dest, "rb").read()
            stripped = strip_cruft(data)
            if stripped != data:
                with open(dest, "wb") as f:
                    f.write(stripped)
                rel = os.path.relpath(dest, STATIC)
                if rel in by_local:
                    by_local[rel]["bytes"] = len(stripped)
                    by_local[rel]["sha256"] = sha256(stripped)
                changed += 1
                print("  restripped %s (%d -> %d bytes)" % (rel, len(data), len(stripped)))
    manifest["assets"] = sorted(by_local.values(), key=lambda a: a["local"])
    manifest["generated_utc"] = time.strftime("%Y-%m-%dT%H:%M:%SZ", time.gmtime())
    tmp = MANIFEST + ".tmp"
    with open(tmp, "w") as f:
        json.dump(manifest, f, indent=2)
    os.replace(tmp, MANIFEST)
    print("Restrip done. files changed=%d" % changed)


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--refresh-cdx", action="store_true")
    ap.add_argument("--only", choices=["pages", "assets", "files"])
    ap.add_argument("--limit", type=int, default=0)
    ap.add_argument("--delay", type=float, default=0.4)
    ap.add_argument("--restrip", action="store_true",
                    help="re-apply cruft stripping to already-downloaded HTML, "
                         "rewrite changed files, and refresh their manifest hashes")
    args = ap.parse_args()

    if args.restrip:
        restrip()
        return

    if args.refresh_cdx or not os.path.exists(CDX_PATH):
        refresh_cdx()

    best = best_captures()
    work = []  # (kind, path, ts, original, mime, length)
    for path, (ts, original, mime, ln) in best.items():
        kind = classify(path, mime)
        if kind is None:
            continue
        if args.only == "pages" and kind != "page":
            continue
        if args.only == "assets" and kind != "asset":
            continue
        if args.only == "files" and kind != "file":
            continue
        work.append((kind, path, ts, original, mime, ln))

    work.sort(key=lambda w: (w[0], w[1]))
    if args.limit:
        work = work[:args.limit]

    from collections import Counter
    kinds = Counter(w[0] for w in work)
    print("In scope: %d items  (pages=%d assets=%d files=%d)"
          % (len(work), kinds["page"], kinds["asset"], kinds["file"]))

    # load existing manifest for idempotency
    manifest = {"site": DOMAIN, "generator": "archive_download.py",
                "target_capture": TARGET_TS[:8], "assets": []}
    if os.path.exists(MANIFEST):
        try:
            manifest = json.load(open(MANIFEST))
        except Exception:
            pass
    by_local = {a["local"]: a for a in manifest.get("assets", [])}

    def flush_manifest():
        manifest["assets"] = sorted(by_local.values(), key=lambda a: a["local"])
        manifest["generated_utc"] = time.strftime("%Y-%m-%dT%H:%M:%SZ", time.gmtime())
        manifest["counts"] = {
            "total_in_manifest": len(manifest["assets"]),
            "repo": sum(1 for a in manifest["assets"] if a.get("storage") == "repo"),
            "r2_pending": sum(1 for a in manifest["assets"] if a.get("storage") == "r2-pending"),
        }
        tmp = MANIFEST + ".tmp"
        with open(tmp, "w") as f:
            json.dump(manifest, f, indent=2)
        os.replace(tmp, MANIFEST)  # atomic; a kill mid-write can't corrupt the manifest

    got = skip = fail = deferred = 0
    failures = []
    for i, (kind, path, ts, original, mime, ln) in enumerate(work, 1):
        rel = local_rel(path)
        size_hint = int(ln) if str(ln).isdigit() else 0
        to_r2 = kind == "file" and size_hint > COMMIT_MAX
        dest_root = R2_STAGING if to_r2 else STATIC
        dest = os.path.join(dest_root, rel)

        prev = by_local.get(rel)
        if prev and prev.get("capture_timestamp") == ts and not to_r2 \
                and os.path.exists(dest) and os.path.getsize(dest) > 0:
            skip += 1
            continue

        # Adopt a file an interrupted run already wrote but didn't record: if it
        # is on disk and passes validation, record provenance and skip the fetch.
        if not to_r2 and os.path.exists(dest) and os.path.getsize(dest) > 0:
            disk = open(dest, "rb").read()
            ok, _ = valid(kind, path, disk)
            if ok:
                by_local[rel] = {
                    "local": rel, "kind": kind, "storage": "repo",
                    "original_url": original,
                    "wayback_url": "https://web.archive.org/web/%sid_/%s" % (ts, original),
                    "capture_timestamp": ts, "mimetype": mime,
                    "bytes": len(disk), "sha256": sha256(disk),
                }
                skip += 1
                continue

        if to_r2:
            # Provenance only — too large to commit. Recorded for files. R2 upload.
            by_local[rel] = {
                "local": rel, "kind": kind, "storage": "r2-pending",
                "original_url": original,
                "wayback_url": "https://web.archive.org/web/%sid_/%s" % (ts, original),
                "capture_timestamp": ts, "mimetype": mime,
                "bytes": size_hint, "sha256": None,
                "note": "exceeds %d-byte commit limit; upload to files.%s R2 subdomain"
                        % (COMMIT_MAX, DOMAIN),
            }
            deferred += 1
            print("  [%3d/%3d] R2-DEFER %s (%d bytes)" % (i, len(work), rel, size_hint))
            continue

        try:
            wb, data = fetch(ts, original)
            if kind == "page":
                data = strip_cruft(data)
            ok, why = valid(kind, path, data)
            if not ok:
                raise ValueError("validation failed (%s, %d bytes)" % (why, len(data)))
            os.makedirs(os.path.dirname(dest), exist_ok=True)
            with open(dest, "wb") as f:
                f.write(data)
            by_local[rel] = {
                "local": rel, "kind": kind, "storage": "repo",
                "original_url": original, "wayback_url": wb,
                "capture_timestamp": ts, "mimetype": mime,
                "bytes": len(data), "sha256": sha256(data),
            }
            got += 1
            print("  [%3d/%3d] %-5s %s (%d bytes)" % (i, len(work), kind, rel, len(data)))
            if got % 20 == 0:
                flush_manifest()  # durable progress so a throttle-kill keeps what we have
            time.sleep(args.delay)
        except Exception as e:
            fail += 1
            failures.append((path, original, str(e)))
            print("  [%3d/%3d] FAIL %s -> %s" % (i, len(work), rel, e))

    flush_manifest()

    if failures:
        with open(MISSING, "w") as m:
            m.write("# Could not recover — simgolf.ea.com mirror (PIL-64)\n\n")
            m.write("These in-scope URLs had a 200 capture in the CDX index but "
                    "failed to download or validate as their expected type.\n\n")
            m.write("_Generated by archive_download.py_\n\n")
            for path, original, why in failures:
                m.write("- `%s` — %s\n" % (path, why))

    print("\nDone. downloaded=%d skipped=%d deferred-to-R2=%d failed=%d"
          % (got, skip, deferred, fail))
    print("Manifest: %s" % MANIFEST)
    if failures:
        print("Failures logged: %s" % MISSING)


if __name__ == "__main__":
    main()
