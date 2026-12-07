#!/usr/bin/env bash
#
# build.sh — one command to build the Sim Golf archive into public/.
#
# The MINIMAL deploy needs only `hugo`: the redirect/header files and the
# client-side .php shims are committed under static/, so Hugo copies them into
# public/ on its own. This script adds the passes that can't live in Hugo
# templates (UTF-8 normalising, latest-capture pages + PAGE HISTORY picker, SEO +
# sitemap + the "unofficial archive" disclaimer banner) — ~870 Exchange/Teleport pages are verbatim
# 2002 HTML served straight from static/, so Hugo never templates them and those
# concerns have to run as a pass over the built public/ — plus the QA link-check.
#
# Usage:
#   bash tools/build.sh                 # full build + SEO + sitemap + link-check
#   SITE_URL=https://your.domain bash tools/build.sh
#
# Cloudflare Pages: set the build command to `bash tools/build.sh`, output dir
# `public`, env `HUGO_VERSION=0.131.0` and `SITE_URL=https://golf.pilzbros.com`.
# Do NOT deploy a plain `hugo` build: the disclaimer banner, the PAGE HISTORY picker
# and the latest-capture pages are added by this script, so a bare `hugo`
# build would publish pages without them (and with the wrong page versions).
#
# NOTE: tools/gen_redirects.py is intentionally NOT run here. It regenerates the
# committed static/ redirect files and only needs re-running after a re-scrape
# changes Exchange slugs — not on every build.

set -euo pipefail
cd "$(dirname "$0")/.."

SITE_URL="${SITE_URL:-https://golf.pilzbros.com}"
echo "==> Building with SITE_URL=$SITE_URL"

hugo --gc --cleanDestinationDir
python3 tools/normalize_charset.py
python3 tools/add_versions.py
python3 tools/add_fansite_links.py
python3 tools/gen_sitemap.py --base-url "$SITE_URL"
python3 tools/add_seo.py     --base-url "$SITE_URL"
python3 tools/add_banner.py
python3 tools/linkcheck.py   --known-missing tools/known_missing.txt

echo "==> Build complete -> public/"
