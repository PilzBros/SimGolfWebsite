#!/usr/bin/env python3
"""add_banner.py — put the "unofficial archive" disclaimer on every page.

WHY a post-build pass (like add_seo.py): most of the archive is verbatim period
HTML served straight out of static/ (Exchange, Teleport, the 2001 pre-launch site,
BBS profiles, /history/ versions), which Hugo copies byte-for-byte and never
templates. The only place that sees every page is the build output, so the banner
is injected into public/ after `hugo`. It is part of tools/build.sh, which is the
Cloudflare Pages build command, so every deployed page carries it.

Design: it borrows the 2002 skin's own vocabulary so it reads as part of the site
rather than a modern overlay. That means the dark-green #004d24 ContentBoxHeader
bar, the cream #FFFEE6 content box, Arial 8pt FinePrint text, #1E5201 links, and a
764px table (the width of the 2002 page shell). Styles are inline, because the 2001
pages and some captures don't load mainstyle.css.

Each page gets exactly one block, fenced by <!-- archive-banner:start/end -->
and inserted right after <body>. A re-run replaces it in place. Client-side redirect
shims (the .php URL shims, which bounce instantly) are left alone.

Stdlib only. Safe to re-run.

Usage:
    python3 tools/add_banner.py                 # inject into ./public
    python3 tools/add_banner.py --check         # report only, write nothing
"""
import argparse
import os
import re
import sys

START = "<!-- archive-banner:start -->"
END = "<!-- archive-banner:end -->"
BLOCK_RE = re.compile(re.escape(START) + r".*?" + re.escape(END) + r"\n?", re.DOTALL)
BODY_RE = re.compile(r"<body\b[^>]*>", re.IGNORECASE)
SHIM_RE = re.compile(r"location\.replace\(", re.IGNORECASE)
NOINDEX_RE = re.compile(r'<meta[^>]+name=["\']robots["\'][^>]+noindex', re.IGNORECASE)

WAYBACK = "https://web.archive.org/web/2002*/simgolf.ea.com"

BANNER = """<!-- archive-banner:start -->
<table width="764" border="0" cellspacing="0" cellpadding="0" role="note" aria-label="Archive notice" style="border:1px solid #004d24;margin:0 0 6px 0;">
<tr><td bgcolor="#004d24" style="background:#004d24;padding:2px 6px;font-family:Arial,Helvetica,sans-serif;font-size:8pt;font-weight:bold;color:#FFFFFF;letter-spacing:1px;">UNOFFICIAL ARCHIVE &mdash; NOT AN ELECTRONIC ARTS WEBSITE</td></tr>
<tr><td bgcolor="#FFFEE6" style="background:#FFFEE6;padding:4px 6px;font-family:Arial,Helvetica,sans-serif;font-size:8pt;line-height:1.35;color:#000000;">This is a fan-made recreation of <b>simgolf.ea.com</b>, the official website for <i>Sid Meier's SimGolf</i>, as it appeared in the early 2000s. It was rebuilt from captures preserved by the <a href=\"""" + WAYBACK + """\" style="color:#1E5201;">Internet Archive's Wayback Machine</a>. It is not hosted by, affiliated with, or endorsed by Electronic Arts, Maxis or Firaxis Games. Accounts, downloads, uploads and search no longer work. <i>Sid Meier's SimGolf</i> and the original site content &copy; Electronic Arts Inc.</td></tr>
</table>
<!-- archive-banner:end -->
"""

# Pages under /fansites/ are copies of independent fan sites, not of simgolf.ea.com,
# so they get their own wording (same look). See tools/recover_fansites.py.
FANSITE_BANNER = """<!-- archive-banner:start -->
<table width="764" border="0" cellspacing="0" cellpadding="0" role="note" aria-label="Archive notice" style="border:1px solid #004d24;margin:0 0 6px 0;">
<tr><td bgcolor="#004d24" style="background:#004d24;padding:2px 6px;font-family:Arial,Helvetica,sans-serif;font-size:8pt;font-weight:bold;color:#FFFFFF;letter-spacing:1px;">ARCHIVED FAN SITE &mdash; UNOFFICIAL, NOT AN ELECTRONIC ARTS WEBSITE</td></tr>
<tr><td bgcolor="#FFFEE6" style="background:#FFFEE6;padding:4px 6px;font-family:Arial,Helvetica,sans-serif;font-size:8pt;line-height:1.35;color:#000000;">This is an archived copy of an independent <i>Sid Meier's SimGolf</i> fan site from the early 2000s, rebuilt from captures preserved by the Internet Archive's Wayback Machine. It is part of the <a href="/" style="color:#1E5201;">SimGolf Archive</a> (see <a href="/fansites/" style="color:#1E5201;">all fan sites</a>). It is not run by the original site owners, and not affiliated with Electronic Arts, Maxis or Firaxis Games. Forms, logins and posting no longer work. Content &copy; its original authors.</td></tr>
</table>
<!-- archive-banner:end -->
"""


def banner_for(rel):
    return FANSITE_BANNER if rel.replace(os.sep, "/").startswith("fansites/") else BANNER


def process(path, check, banner=BANNER):
    with open(path, "r", encoding="utf-8", errors="surrogateescape") as fh:
        original = fh.read()
    if SHIM_RE.search(original) and NOINDEX_RE.search(original):
        return "skipped-redirect-shim"
    work = BLOCK_RE.sub("", original)
    m = BODY_RE.search(work)
    if not m:
        return "skipped-no-body"
    new = work[:m.end()] + "\n" + banner + work[m.end():].lstrip("\n")
    if new == original:
        return "unchanged"
    if not check:
        with open(path, "w", encoding="utf-8", errors="surrogateescape") as fh:
            fh.write(new)
    return "updated"


def main():
    ap = argparse.ArgumentParser(description="Inject the archive disclaimer banner.")
    ap.add_argument("--public", default="public", help="build output dir")
    ap.add_argument("--check", action="store_true", help="report only; write nothing")
    args = ap.parse_args()
    if not os.path.isdir(args.public):
        sys.exit(f"error: {args.public}/ not found — run `hugo` first.")
    counts = {}
    for root, _dirs, files in os.walk(args.public):
        for name in files:
            if not name.lower().endswith((".html", ".htm", ".php")):
                continue
            path = os.path.join(root, name)
            result = process(path, args.check,
                             banner_for(os.path.relpath(path, args.public)))
            counts[result] = counts.get(result, 0) + 1
    verb = "would update" if args.check else "processed"
    print(f"add_banner: {verb} {sum(counts.values())} pages under {args.public}/")
    for k in sorted(counts):
        print(f"  {k}: {counts[k]}")


if __name__ == "__main__":
    main()
