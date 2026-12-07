#!/usr/bin/env python3
"""linkcheck.py — prove nothing in the built archive is broken.

Walks every ``*.html`` / ``*.php`` page under ``public/`` and checks three things the archive
controls and must get right:

  1. Internal links resolve — every ``href``/``src``/``action`` that points inside
     the site lands on a real file in ``public/`` (pages AND self-hosted assets:
     GIF/JPEG/CSS/JS/EXE/ZIP/.cse/.pro).
  2. Citation anchors jump — every ``#fragment`` on an internal link matches an
     ``id=``/``name=`` (or ``<A NAME>``) actually present on the target page. The
     BBS anchors posts by a 32-hex id; those are the citation anchors that must
     not rot.
  3. External links are inventoried — outbound links to other domains (EA, ESRB,
     the Internet Archive) are listed. They are the original 2002 outbound links
     we deliberately preserve; we don't control them, so by default they are
     reported, not failed. Pass --check-external to HEAD-probe them over the
     network.

Exit status is non-zero if any internal link or citation anchor is broken, so this
doubles as a CI gate. Stdlib only. Run after `hugo` (+ the SEO/sitemap/redirect
tools).

Usage:
    python3 tools/linkcheck.py
    python3 tools/linkcheck.py --check-external      # also probe outbound links
    python3 tools/linkcheck.py --max-show 50
"""

import argparse
import os
import posixpath
import sys
from html.parser import HTMLParser

# Attributes that carry a link, by tag.
LINK_ATTRS = {
    "a": "href",
    "area": "href",
    "link": "href",
    "img": "src",
    "script": "src",
    "source": "src",
    "iframe": "src",
    "form": "action",
    "input": "src",
    "embed": "src",
}
ASSET_SUFFIXES = {
    ".gif", ".jpg", ".jpeg", ".png", ".css", ".js", ".ico", ".exe", ".zip",
    ".cse", ".pro", ".pdf", ".xml", ".txt", ".swf", ".mp3", ".wav",
}
# file: links point at an author's own disk (some fan-site pages have them); they
# can never resolve on any host, so like javascript: they are not internal links.
INERT_PREFIXES = ("mailto:", "tel:", "javascript:", "data:", "file:", "#")


class PageParser(HTMLParser):
    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.refs = []          # (link string)
        self.anchors = set()    # id= and name= values present on this page
        self.base = None        # <base href> — relative refs resolve against it
        self.redirect_shim = False  # noindex robots meta + location.replace script
        self._noindex = self._replace = False

    def handle_starttag(self, tag, attrs):
        d = dict(attrs)
        if tag == "base" and d.get("href") and self.base is None:
            self.base = d["href"].strip()
        if tag == "meta" and (d.get("name") or "").lower() == "robots" \
                and "noindex" in (d.get("content") or "").lower():
            self._noindex = True
            self.redirect_shim = self._noindex and self._replace
        attr = LINK_ATTRS.get(tag)
        if attr and d.get(attr):
            self.refs.append(d[attr].strip())
        # Collect anchor targets: any id, plus <a>/<area> name=.
        if d.get("id"):
            self.anchors.add(d["id"])
        if tag in ("a", "area") and d.get("name"):
            self.anchors.add(d["name"])

    def handle_data(self, data):
        if "location.replace(" in data:
            self._replace = True
            self.redirect_shim = self._noindex and self._replace


def is_external(url):
    return url.startswith(("http://", "https://", "//"))


def is_inert(url):
    # URL schemes are case-insensitive ("Javascript:" works in every browser).
    return url == "" or url.lower().startswith(INERT_PREFIXES)


def is_known(patterns, src_rel, url):
    """A pattern is a URL substring, or `SOURCE_PREFIX -> URL_SUBSTRING` to scope
    it to source pages under one prefix, so a narrow, verified gap in
    one place can't hide a real break of the same URL elsewhere."""
    for pat in patterns:
        if " -> " in pat:
            src, sub = pat.split(" -> ", 1)
            if src_rel.startswith(src.strip()) and sub.strip() in url:
                return True
        elif pat in url:
            return True
    return False


def resolve_internal(public_root, src_rel, url):
    """Resolve an internal URL to a public/ file path (or None if it escapes).

    Returns (fs_path_or_None, target_rel_or_None). target_rel is the relpath used
    to look up anchors; fs_path is what we test for existence.
    """
    path = url.split("?", 1)[0].split("#", 1)[0]
    if not path:
        return None, None
    if path.startswith("/"):
        rel = path.lstrip("/")
    else:
        rel = posixpath.normpath(posixpath.join(posixpath.dirname(src_rel), path))
    # Browsers clamp leading ".." at the document root (you cannot navigate above
    # "/"), so mirror that instead of flagging an escape: "/" + "../dloads/x"
    # resolves to "/dloads/x", not an error.
    while rel.startswith("../"):
        rel = rel[3:]
    if rel == "..":
        rel = ""
    # Map the URL to a concrete file.
    candidates = []
    if path.endswith("/") or rel == "" or rel == ".":
        candidates.append(posixpath.join(rel, "index.html"))
    elif posixpath.splitext(rel)[1]:
        candidates.append(rel)            # has an extension -> the file itself
    else:
        candidates.append(rel)            # extensionless: try file,
        candidates.append(rel + ".html")  # then file.html,
        candidates.append(posixpath.join(rel, "index.html"))  # then dir/index.html
    for cand in candidates:
        fs = os.path.join(public_root, cand.replace("/", os.sep))
        if os.path.isfile(fs):
            return fs, cand
    return None, candidates[0]


def main():
    ap = argparse.ArgumentParser(description="Link-check the built archive.")
    ap.add_argument("--public", default="public")
    ap.add_argument("--check-external", action="store_true")
    ap.add_argument("--max-show", type=int, default=40)
    ap.add_argument("--exclude", action="append", default=[],
                    help="skip source pages whose path starts with this prefix "
                         "(repeatable), e.g. --exclude exchange/ --exclude teleport/")
    ap.add_argument("--summary", action="store_true",
                    help="group broken targets by extension + top-level dir")
    ap.add_argument("--known-missing", default=None,
                    help="file of URL substrings that are KNOWN gaps documented in "
                         "MISSING.md (uncaptured originals, R2-pending, inert dynamic "
                         "endpoints). Matches are reported separately and do NOT fail "
                         "the check. One pattern per line; '#' starts a comment.")
    args = ap.parse_args()

    known_patterns = []
    if args.known_missing:
        with open(args.known_missing, encoding="utf-8") as fh:
            for line in fh:
                # A line starting with '#' is a comment; " # " starts an inline
                # comment. A bare '#' elsewhere is part of the pattern (fragments).
                if line.lstrip().startswith("#"):
                    continue
                line = line.split(" # ", 1)[0].strip()
                if line:
                    known_patterns.append(line)

    root = args.public
    if not os.path.isdir(root):
        sys.exit(f"error: {root}/ not found — run `hugo` first.")

    # Pass 1: parse every page; record its anchors and its outbound refs.
    anchors = {}    # rel -> set of anchor names
    page_refs = {}  # rel -> list of link strings
    page_base = {}  # rel -> <base href> (absolute-path bases only)
    shim_pages = set()  # our client-side redirect shims (noindex + location.replace)
    pages = []
    for dirpath, _dirs, files in os.walk(root):
        for name in files:
            # The archived .php pages (help/*.php, exchange/index.php,
            # chatbbs/index.php, ...) are HTML too; they were never checked.
            if not name.lower().endswith((".html", ".htm", ".php")):
                continue
            fs = os.path.join(dirpath, name)
            rel = os.path.relpath(fs, root).replace(os.sep, "/")
            if any(rel.startswith(p) for p in args.exclude):
                continue
            pages.append(rel)
            try:
                with open(fs, "r", encoding="utf-8", errors="replace") as fh:
                    p = PageParser()
                    p.feed(fh.read())
            except Exception as exc:  # never let one bad page abort the sweep
                print(f"  warn: failed to parse {rel}: {exc}")
                continue
            anchors[rel] = p.anchors
            page_refs[rel] = p.refs
            if p.redirect_shim:
                shim_pages.add(rel)
            if p.base and p.base.startswith("/"):
                page_base[rel] = p.base

    broken_internal = []   # (src_rel, url, resolved_guess)
    known_missing = []     # (src_rel, url) — documented gaps, not failures
    broken_anchor = []     # (src_rel, url, target_rel, fragment)
    external = {}          # host -> count
    external_urls = set()
    n_links = n_inert = n_internal_ok = n_anchor_ok = 0

    for rel in pages:
        for url in page_refs.get(rel, []):
            n_links += 1
            if is_inert(url):
                # A bare "#name" fragment on the same page still must resolve.
                if url.startswith("#") and len(url) > 1:
                    frag = url[1:]
                    if frag in anchors.get(rel, set()):
                        n_anchor_ok += 1
                    elif is_known(known_patterns, rel, url):
                        known_missing.append((rel, url))
                    else:
                        broken_anchor.append((rel, url, rel, frag))
                else:
                    n_inert += 1
                continue
            if is_external(url):
                host = url.split("/")[2] if "//" in url else url
                external[host] = external.get(host, 0) + 1
                external_urls.add(url if url.startswith("http") else "https:" + url)
                continue
            # Pages saved away from their original directory (BBS
            # profiles, /history/ versions) carry <base href>, exactly as a
            # browser resolves them — so resolve relative refs against it.
            src = rel
            if rel in page_base:
                b = page_base[rel]
                src = b.lstrip("/") + ("_" if b.endswith("/") else "")
            fs, target_rel = resolve_internal(root, src, url)
            if fs == "ESCAPE" or fs is None:
                if is_known(known_patterns, rel, url):
                    known_missing.append((rel, url))
                else:
                    broken_internal.append((rel, url, target_rel))
                continue
            n_internal_ok += 1
            # Check fragment if present and the target is an HTML page.
            frag = url.split("#", 1)[1] if "#" in url else ""
            # A redirect shim forwards the browser (fragment included) before any
            # anchor applies, so its anchors cannot be checked statically.
            if frag and target_rel and target_rel.endswith((".html", ".htm", ".php")) \
                    and target_rel not in shim_pages:
                if frag in anchors.get(target_rel, set()):
                    n_anchor_ok += 1
                elif is_known(known_patterns, rel, url):
                    known_missing.append((rel, url))
                else:
                    broken_anchor.append((rel, url, target_rel, frag))

    print(f"linkcheck: {len(pages)} pages, {n_links} links")
    print(f"  internal OK:   {n_internal_ok}")
    print(f"  anchors OK:    {n_anchor_ok}")
    print(f"  inert/skipped: {n_inert}")
    print(f"  known gaps:    {len(known_missing)} "
          f"(documented in MISSING.md — not failures)")
    print(f"  external refs: {sum(external.values())} "
          f"across {len(external)} hosts")
    for host in sorted(external, key=lambda h: -external[h]):
        print(f"      {external[host]:5d}  {host}")

    if broken_internal:
        print(f"\nBROKEN INTERNAL LINKS: {len(broken_internal)}")
        for src, url, guess in broken_internal[: args.max_show]:
            print(f"  {src}  ->  {url}   (looked for {guess})")
        if len(broken_internal) > args.max_show:
            print(f"  … and {len(broken_internal) - args.max_show} more")

    if broken_anchor:
        print(f"\nBROKEN CITATION ANCHORS: {len(broken_anchor)}")
        for src, url, tgt, frag in broken_anchor[: args.max_show]:
            print(f"  {src}  ->  {url}   (#{frag} not in {tgt})")
        if len(broken_anchor) > args.max_show:
            print(f"  … and {len(broken_anchor) - args.max_show} more")

    if known_missing:
        per_pat = {}
        for _src, url in known_missing:
            pat = next((p for p in known_patterns if p in url), url)
            per_pat[pat] = per_pat.get(pat, 0) + 1
        print(f"\nKNOWN GAPS (documented in MISSING.md — references to originals "
              f"that were never archived, R2-pending media, or inert dynamic "
              f"endpoints): {len(known_missing)} refs")
        for pat in sorted(per_pat, key=lambda p: -per_pat[p]):
            print(f"  {per_pat[pat]:5d}  {pat}")

    if args.summary and broken_internal:
        by_ext, by_dir = {}, {}
        for _src, url, _guess in broken_internal:
            base = url.split("?", 1)[0].split("#", 1)[0]
            ext = posixpath.splitext(base)[1].lower() or "(none)"
            top = base.lstrip("/").split("/", 1)[0] or "(root)"
            by_ext[ext] = by_ext.get(ext, 0) + 1
            by_dir[top] = by_dir.get(top, 0) + 1
        print("\nBROKEN INTERNAL — by extension:")
        for k in sorted(by_ext, key=lambda x: -by_ext[x]):
            print(f"  {by_ext[k]:6d}  {k}")
        print("BROKEN INTERNAL — by top-level path:")
        for k in sorted(by_dir, key=lambda x: -by_dir[x]):
            print(f"  {by_dir[k]:6d}  {k}")

    if args.check_external and external_urls:
        import urllib.request
        print(f"\nProbing {len(external_urls)} external URLs (HEAD)…")
        dead = []
        for u in sorted(external_urls):
            try:
                req = urllib.request.Request(u, method="HEAD")
                req.add_header("User-Agent", "simgolf-archive-linkcheck/1.0")
                with urllib.request.urlopen(req, timeout=15) as resp:
                    if resp.status >= 400:
                        dead.append((u, resp.status))
            except Exception as exc:
                dead.append((u, str(exc)))
        if dead:
            print(f"  external links not reachable now: {len(dead)} "
                  f"(original 2002 outbound links — informational, not a failure)")
            for u, why in dead[: args.max_show]:
                print(f"    {u}  ({why})")

    ok = not broken_internal and not broken_anchor
    print("\nRESULT:", "PASS — no broken internal links or citation anchors"
          if ok else "FAIL — see broken links above")
    sys.exit(0 if ok else 1)


if __name__ == "__main__":
    main()
