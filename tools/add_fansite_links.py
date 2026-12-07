#!/usr/bin/env python3
"""add_fansite_links.py — link the official fan-site list to the mirrored copies.

WHY: /news/fansites.php ("SimGolf Ships") links to eleven fan sites that are all
dead. tools/recover_fansites.py mirrors the ones the Wayback Machine kept under
/fansites/. This pass adds a small "[archived copy]" link after each fan-site
link that has a mirror, and leaves the original 2002 link as it was.

It is a post-build pass (not an edit to static/news/fansites.php) because
tools/add_versions.py replaces that page with its newest capture at build time.
It runs on the page and on every older version under /history/, after
add_versions.py and before add_seo.py / add_banner.py / linkcheck.py.

Each injected link is wrapped in <!-- fansite-link --> markers, so a re-run
replaces it. Mapping comes from fansites_manifest.json (committed), so the pass
needs no network and no raw captures. Stdlib only. Safe to re-run.

Usage:
    python3 tools/add_fansite_links.py              # ./public
    python3 tools/add_fansite_links.py --check      # report only
"""
import argparse
import html
import json
import os
import re
import sys
import urllib.parse

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, HERE)
from recover_fansites import SITES, url_key, norm_host  # noqa: E402

MANIFEST = os.path.join(HERE, "..", "fansites_manifest.json")
PAGES = ("news/fansites.php",)
HISTORY_DIR = "history/news-fansites_php"

MARK_RE = re.compile(r"<!-- fansite-link -->.*?<!-- /fansite-link -->", re.S)
A_RE = re.compile(r"""<a\b[^>]*\bhref\s*=\s*["']([^"']+)["'][^>]*>.*?</a>""", re.I | re.S)
STYLE = "font-size:8pt;color:#1E5201;font-weight:bold"


def load_map():
    files = json.load(open(MANIFEST))["files"]
    by_key = {}
    for rel, e in files.items():
        by_key.setdefault(url_key(e["origin"]), rel)
    return by_key


def target_for(href, by_key):
    """Local path for an original fan-site URL, or None."""
    sp = urllib.parse.urlsplit(href)
    if sp.scheme not in ("http", "https"):
        return None
    rel = by_key.get(url_key(href))
    if rel:
        return "/" + rel
    host = norm_host(sp.netloc)
    path = urllib.parse.unquote(sp.path or "/").lower()
    for site, cfg in SITES.items():
        if host in {norm_host(h) for h in cfg["hosts"]} and path.startswith(cfg["root"].lower()):
            return "/fansites/%s/%s" % (site, cfg["entry"])
    return None


def process(path, by_key, check, public):
    with open(path, "r", encoding="utf-8", errors="surrogateescape") as fh:
        original = fh.read()
    work = MARK_RE.sub("", original)
    added = [0]

    def sub(m):
        local = target_for(html.unescape(m.group(1)), by_key)
        if not local or not os.path.isfile(os.path.join(public, local.lstrip("/"))):
            return m.group(0)
        added[0] += 1
        return (m.group(0) + '<!-- fansite-link --> <a href="%s" style="%s" '
                'title="Copy rebuilt from the Wayback Machine">[archived copy]</a>'
                '<!-- /fansite-link -->' % (html.escape(local, quote=True), STYLE))

    new = A_RE.sub(sub, work)
    if new != original and not check:
        with open(path, "w", encoding="utf-8", errors="surrogateescape") as fh:
            fh.write(new)
    return added[0]


def main():
    ap = argparse.ArgumentParser(description="Link the fan-site list to /fansites/ mirrors.")
    ap.add_argument("--public", default="public")
    ap.add_argument("--check", action="store_true")
    args = ap.parse_args()
    if not os.path.isfile(MANIFEST):
        print("add_fansite_links: no fansites_manifest.json; nothing to do")
        return
    by_key = load_map()
    targets = [os.path.join(args.public, p) for p in PAGES]
    hdir = os.path.join(args.public, HISTORY_DIR)
    if os.path.isdir(hdir):
        targets += [os.path.join(hdir, n) for n in sorted(os.listdir(hdir)) if n.endswith(".html")]
    total = 0
    for t in targets:
        if os.path.isfile(t):
            n = process(t, by_key, args.check, args.public)
            total += n
            print("  %-50s %d links" % (os.path.relpath(t, args.public), n))
    print("add_fansite_links: %s %d archived-copy links" % ("would add" if args.check else "added", total))


if __name__ == "__main__":
    main()
