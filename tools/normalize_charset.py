#!/usr/bin/env python3
"""normalize_charset.py — make every built page UTF-8 and say so.

WHY: the archived captures are a mix of UTF-8 and Windows-1252 (the 2002 site's
real encoding). Cloudflare Pages serves .html as `text/html; charset=utf-8`, and
static/_headers forces the same on .php, so a cp1252 byte such as 0x99 (™) or
0xA9 (©) is shown as U+FFFD. The reverse fails too: a UTF-8 page that declares
nothing is read as cp1252 by a server that sends no charset (the LAN preview),
which turns ™ into "â„¢".

This pass runs right after `hugo`, before any other pass adds text, so each file
is still in exactly one encoding:
  * bytes that are not valid UTF-8 are decoded as cp1252 (the five bytes cp1252
    leaves undefined fall back to Latin-1) and re-encoded as UTF-8;
  * every charset declaration (<meta charset> or http-equiv Content-Type) is
    removed and one <meta charset="utf-8"> is put right after <head>.

Stdlib only. Safe to re-run (a second run changes nothing).

Usage:
    python3 tools/normalize_charset.py            # rewrite ./public
    python3 tools/normalize_charset.py --check    # report only
"""
import argparse
import codecs
import os
import re
import sys

META_RE = re.compile(
    r"""<meta\b[^>]*?(?:\bcharset\s*=|http-equiv\s*=\s*["']?content-type)[^>]*>""",
    re.IGNORECASE)
HEAD_RE = re.compile(r"<head\b[^>]*>", re.IGNORECASE)
HTML_RE = re.compile(r"<html\b[^>]*>", re.IGNORECASE)
TAG = '<meta charset="utf-8">'


def _latin1_fallback(err):
    bad = err.object[err.start:err.end]
    return "".join(chr(b) for b in bad), err.end


codecs.register_error("latin1fallback", _latin1_fallback)


def decode(data):
    try:
        return data.decode("utf-8"), False
    except UnicodeDecodeError:
        return data.decode("cp1252", errors="latin1fallback"), True


def process(path, check):
    data = open(path, "rb").read()
    text, transcoded = decode(data)
    work = META_RE.sub("", text)
    m = HEAD_RE.search(work) or HTML_RE.search(work)
    if m:
        work = work[:m.end()] + TAG + work[m.end():]
    elif not transcoded and work == text:
        return "unchanged-no-head"
    new = work.encode("utf-8")
    if new == data:
        return "unchanged"
    if not check:
        with open(path, "wb") as fh:
            fh.write(new)
    return "transcoded" if transcoded else "declared"


def main():
    ap = argparse.ArgumentParser(description="Normalise built pages to declared UTF-8.")
    ap.add_argument("--public", default="public", help="build output dir")
    ap.add_argument("--check", action="store_true", help="report only; write nothing")
    args = ap.parse_args()
    if not os.path.isdir(args.public):
        sys.exit("error: %s/ not found — run `hugo` first." % args.public)
    counts = {}
    for root, _dirs, files in os.walk(args.public):
        for name in files:
            if name.lower().endswith((".html", ".htm", ".php")):
                r = process(os.path.join(root, name), args.check)
                counts[r] = counts.get(r, 0) + 1
    print("normalize_charset: %s %d pages under %s/"
          % ("checked" if args.check else "processed", sum(counts.values()), args.public))
    for k in sorted(counts):
        print("  %s: %d" % (k, counts[k]))


if __name__ == "__main__":
    main()
