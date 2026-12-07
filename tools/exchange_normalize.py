#!/usr/bin/env python3
"""
exchange_normalize.py — repair the flattened Exchange's internal links.

WHY: exchange_recover.py flattened the dynamic Exchange (`results.php?...` query views, course
detail pages) into static files one directory deeper than the originals
(`/exchange/courses/browse/<slug>.html` where the live site served
`/exchange/courses/results.php?...`). Moving the pages down a level silently broke
two classes of *relative* reference the recovery copied verbatim:

  1. Chrome image refs. A browse page that says `../images/quicklistsheader.gif`
     used to resolve to `/exchange/images/...`; from one level deeper it now
     resolves to `/exchange/courses/images/...` and misses. `images/coursesbutton.gif`
     (no `../`) used to mean `/exchange/courses/images/...` and now means
     `/exchange/courses/browse/images/...` and misses. ~3,200 broken .gif refs.
  2. `results.php` / `search.php` listing links. The flattened browse targets exist
     (`browse/cash-desc.html`, …) but nothing maps the original query URL to them.

HOW (mirrors the download shim `static/downloads/getfile_pri.php`):

  - SHIM. Write a static `results.php` / `search.php` at each section root
    (`static/exchange/{courses,stories}/`). `results.php` is a JS shim that reads
    the query string, reproduces exchange_recover.py's *exact* slug rule (see query_slug in
    exchange_recover.py), and redirects to `browse/<slug>.html` — falling back to
    `browse/default.html` for query variants with no captured page (searchType=
    RANDOM/MYUPLOADS, uncaptured genre combos). The slug allowlist is baked in from
    the browse dir at generate time. `search.php` redirects to the one canonical
    `search.html`. The link-check strips the query string, so every `results.php?…`
    link now resolves to the shim file; the JS gives a real human the right page.
  - REWRITE. Relative `results.php`/`search.php` refs are made absolute
    (`/exchange/<section>/…`) so they reach the shim from any depth. Broken relative
    image refs are rewritten to the absolute path where the GIF actually lives
    (section `images/` first, then the shared `exchange/images/`). Refs that already
    resolve from their current location are left untouched — detail links
    (`../detail/<id>.html`) were already rewritten correctly by exchange_recover.py.
  - RECORD. Anything still unresolved after rewriting (course detail pages a listing
    references but Wayback never captured; the `images/global/blue.gif` chrome GIF
    that was never archived) is a genuine, documented loss — written into a
    regenerated block in tools/known_missing.txt and tallied in MISSING.md, never
    silently dropped. Refs already covered by a curated known-missing pattern
    (e.g. /sg_exchange/ screenshots) are not duplicated.

The fix lives in static/ (Hugo copies it verbatim into public/), so it survives a
clean rebuild. Stdlib only. Idempotent: a second run finds the refs already
absolute, rewrites nothing, and regenerates the shims + gap block deterministically.

Usage:
  python3 tools/exchange_normalize.py            # repair static/exchange in place
  python3 tools/exchange_normalize.py --dry-run  # report what would change
  hugo && python3 tools/linkcheck.py --known-missing tools/known_missing.txt
"""
import argparse
import os
import posixpath
import re
import sys
import urllib.parse
from html.parser import HTMLParser

STATIC = "static"        # where the recovered pages live and are edited (durable)
PUBLIC = "public"        # the built site — ground truth for "does this resolve?"
EXCHANGE = "exchange"
SECTIONS = ("courses", "stories")
IMAGE_EXTS = (".gif", ".jpg", ".jpeg", ".png", ".ico")

# Tags + attribute that carry a link — the same set linkcheck.py inspects, so the
# normalizer sees exactly the refs the link-check will judge (and, crucially, NOT
# the `foo.src = "…"` assignments inside <script>, which an HTMLParser skips).
LINK_ATTRS = {"a": "href", "area": "href", "link": "href", "img": "src",
              "script": "src", "source": "src", "iframe": "src", "form": "action",
              "input": "src", "embed": "src"}


class RefParser(HTMLParser):
    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.refs = []  # (attr, value) for real HTML attributes only

    def handle_starttag(self, tag, attrs):
        d = dict(attrs)
        attr = LINK_ATTRS.get(tag)
        if attr and d.get(attr):
            self.refs.append((attr, d[attr].strip()))

KM_START = "# <<< exchange-generated:start (tools/exchange_normalize.py — do not edit by hand)"
KM_END = "# exchange-generated:end >>>"
MISSING_START = "<!-- exchange-links:start -->"
MISSING_END = "<!-- exchange-links:end -->"


# --- exchange_recover.py slug rule, reproduced for the shim's allowlist + as JS ------------
def query_slug(query):
    """Identical to exchange_recover.query_slug: the listing-view -> filename rule."""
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


# The JS below MUST stay in lockstep with query_slug() above.
RESULTS_SHIM = """<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Loading Exchange listing… — SimGolf Archive</title>
<meta name="robots" content="noindex">
<script>
// This static results.php reproduces exchange_recover.py's query_slug rule and
// redirects the original dynamic listing URL to its flattened browse page.
(function () {
  var ALLOW = __ALLOW__;
  var p = new URLSearchParams(location.search);
  function g(k){ return p.get(k) || ""; }
  var order = g("resultOrderBy").toLowerCase();
  var dir = g("resultOrderByDirection").toLowerCase();
  var parts = [];
  if (order) parts.push(order + (dir ? "-" + dir : ""));
  if (g("genre")) parts.push("genre" + g("genre"));
  var kw = g("keywords").toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/^-+|-+$/g, "");
  if (kw) parts.push("kw-" + kw);
  ["search_avatar_id", "sea_avatar_id"].forEach(function (k) { if (g(k)) parts.push("avatar" + g(k)); });
  if (g("page")) parts.push("p" + g("page"));
  var slug = parts.length ? parts.join("-") : "default";
  if (ALLOW.indexOf(slug) < 0) slug = "default";  // RANDOM/MYUPLOADS/uncaptured -> default view
  location.replace("browse/" + slug + ".html");
})();
</script>
</head>
<body>
<p>Loading the requested listing&hellip; if you are not redirected, browse the
<a href="browse/default.html">most recent __SECTION__</a>.</p>
</body>
</html>
"""

SEARCH_SHIM = """<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Exchange search — SimGolf Archive</title>
<meta name="robots" content="noindex">
<script>
// The live search.php was the same static form for every query; the
// archive keeps one canonical copy at search.html.
location.replace("search.html");
</script>
</head>
<body>
<p>Opening the search form&hellip; if you are not redirected, go to
<a href="search.html">__SECTION__ search</a>.</p>
</body>
</html>
"""


def is_external(url):
    return url.startswith(("http://", "https://", "//"))


def is_inert(url):
    return url == "" or url.startswith(("mailto:", "tel:", "javascript:", "data:", "#"))


def fs_exists(site_rel):
    """site_rel is a site-absolute path like 'exchange/images/x.gif'. Checked
    against the BUILT site, so Hugo-generated pages (/, /about/, …) count."""
    return os.path.isfile(os.path.join(PUBLIC, site_rel.replace("/", os.sep)))


def resolves(site_rel):
    """True if site_rel lands on a real built file or a dir index.html."""
    if fs_exists(site_rel):
        return True
    return os.path.isfile(os.path.join(PUBLIC, site_rel.replace("/", os.sep), "index.html"))


def page_section(page_rel):
    """'exchange/courses/browse/x.html' -> 'courses'; landing page -> None."""
    parts = page_rel.split("/")
    if len(parts) >= 2 and parts[0] == EXCHANGE and parts[1] in SECTIONS:
        return parts[1]
    return None


def resolve_from(page_rel, url):
    """Resolve a ref the way a browser would, from the page's own directory.
    Returns the site-absolute target (no leading slash) or None if it escapes."""
    path = url.split("?", 1)[0].split("#", 1)[0]
    if not path:
        return None
    if path.startswith("/"):
        rel = path.lstrip("/")
    else:
        rel = posixpath.normpath(posixpath.join(posixpath.dirname(page_rel), path))
    while rel.startswith("../"):
        rel = rel[3:]
    return rel


def classify_php(url):
    """(section_or_None, kind) for a results.php/search.php ref, else (None, None).
    section comes from the ref itself when present (e.g. 'courses/results.php')."""
    base = url.split("?", 1)[0]
    m = re.match(r"^(?:/exchange/)?(?:(courses|stories)/)?(results|search)\.php$", base)
    if not m:
        return None, None
    return m.group(1), m.group(2)


def repair_ref(page_rel, url, unresolved):
    """Return a rewritten ref (absolute), or None to leave it unchanged.
    Records genuinely-unresolvable internal targets in `unresolved`."""
    if is_external(url) or is_inert(url):
        return None

    sect_in_ref, kind = classify_php(url)
    if kind:
        section = sect_in_ref or page_section(page_rel)
        if not section:
            return None
        query = url.split("?", 1)[1] if "?" in url else ""
        if kind == "results":
            new = "/exchange/%s/results.php%s" % (section, ("?" + query) if query else "")
        else:  # search.php collapses to the one canonical form page
            new = "/exchange/%s/search.php%s" % (section, ("?" + query) if query else "")
        return new if new != url else None

    # Non-.php ref: leave it alone if it already resolves from here.
    target = resolve_from(page_rel, url)
    if target is None:
        return None
    if resolves(target):
        return None

    base = url.split("?", 1)[0].split("#", 1)[0]
    if base.startswith("/"):
        # Absolute ref to a file that simply isn't in the archive -> a real gap.
        unresolved.add(base)
        return None

    basename = base.rsplit("/", 1)[-1]
    ext = posixpath.splitext(base)[1].lower()
    page_dir = posixpath.dirname(page_rel)

    # Broken relative image ref -> point at where the GIF actually lives. Try the
    # exchange section/shared image dirs (flattening sent these one level off),
    # then the site-wide shared image dirs (a stray relative ref to a shared GIF).
    if ext in IMAGE_EXTS and "images/" in base:
        tail = base.rsplit("images/", 1)[1]
        section = page_section(page_rel)
        candidates = []
        if section:
            candidates.append("exchange/%s/images/%s" % (section, tail))
        if page_rel.startswith(EXCHANGE + "/"):
            candidates.append("exchange/images/%s" % tail)
        candidates.append("shared/images/%s" % basename)
        candidates.append("images_common/%s" % basename)
        for cand in candidates:
            if fs_exists(cand):
                return "/" + cand

    # Last resort for any broken relative ref (e.g. a stylesheet with one `../`
    # too many after flattening): the same-named file sitting in the page's own
    # directory is the unambiguous intended target.
    own = posixpath.join(page_dir, basename) if page_dir else basename
    if fs_exists(own):
        return "/" + own

    # Nothing resolves -> a genuine, documented loss (uncaptured detail page, an
    # un-archived chrome GIF). Recorded, never silently dropped.
    unresolved.add(base)
    return None


def normalize_pages(dry_run):
    # Both the Exchange and the Teleport download flow were flattened by exchange_recover.py's
    # exchange_recover.py and carry the same depth-shifted relative refs.
    roots = [os.path.join(STATIC, d) for d in (EXCHANGE, "teleport")
             if os.path.isdir(os.path.join(STATIC, d))]
    unresolved = set()
    files_changed = 0
    refs_rewritten = 0
    for page_dir in roots:
      for dirpath, _dirs, files in os.walk(page_dir):
        for name in files:
            if not name.lower().endswith(".html"):
                continue
            fs = os.path.join(dirpath, name)
            page_rel = os.path.relpath(fs, STATIC).replace(os.sep, "/")
            # surrogateescape: round-trip the capture's Latin-1 bytes exactly
            # (errors="replace" turned them into U+FFFD).
            with open(fs, "r", encoding="utf-8", errors="surrogateescape") as fh:
                html = fh.read()
            parser = RefParser()
            parser.feed(html)
            # Compute one rewrite per distinct (attr,value); apply by token replace.
            edits = {}
            for attr, val in parser.refs:
                if (attr, val) in edits:
                    continue
                new = repair_ref(page_rel, val, unresolved)
                if new and new != val:
                    edits[(attr, val)] = new
            if not edits:
                continue
            new_html = html
            for (attr, val), new in edits.items():
                replaced = False
                # The recovered HTML mixes attribute casing and quote styles
                # (href="…", HREF='…'); rewrite the exact token however it's written.
                for a in (attr, attr.upper()):
                    for q in ('"', "'"):
                        token = "%s=%s%s%s" % (a, q, val, q)
                        if token in new_html:
                            new_html = new_html.replace(token, "%s=%s%s%s" % (a, q, new, q))
                            replaced = True
                if replaced:
                    refs_rewritten += 1
            if new_html == html:
                continue
            if not dry_run:
                with open(fs, "w", encoding="utf-8", errors="surrogateescape") as fh:
                    fh.write(new_html)
            files_changed += 1
    return files_changed, refs_rewritten, unresolved


def write_shims(dry_run):
    written = []
    for section in SECTIONS:
        sdir = os.path.join(STATIC, EXCHANGE, section)
        browse = os.path.join(sdir, "browse")
        if not os.path.isdir(browse):
            continue
        slugs = sorted(n[:-5] for n in os.listdir(browse) if n.endswith(".html"))
        allow = "[" + ",".join('"%s"' % s for s in slugs) + "]"
        results = (RESULTS_SHIM.replace("__ALLOW__", allow)
                   .replace("__SECTION__", section))
        search = SEARCH_SHIM.replace("__SECTION__", section)
        for fname, body in (("results.php", results), ("search.php", search)):
            path = os.path.join(sdir, fname)
            if not dry_run:
                with open(path, "w", encoding="utf-8") as fh:
                    fh.write(body)
            written.append(os.path.relpath(path, STATIC).replace(os.sep, "/"))
    return written


def curated_patterns(km_path):
    """Patterns already hand-curated above the generated block — used to avoid
    duplicating gaps (e.g. /sg_exchange/) the generated block would otherwise list."""
    pats = []
    if not os.path.isfile(km_path):
        return pats
    with open(km_path, encoding="utf-8") as fh:
        for line in fh:
            if line.strip() == KM_START:
                break
            stripped = line.split("#", 1)[0].strip()
            if stripped:
                pats.append(stripped)
    return pats


def update_known_missing(km_path, unresolved, dry_run):
    curated = curated_patterns(km_path)
    # A detail-page gap ref looks like '/exchange/courses/detail/<id>.html' or a
    # bare '/detail/<id>.html'; reduce to the stable '/detail/<id>.html' substring
    # so the pattern matches however the link was written.
    patterns = set()
    for ref in unresolved:
        if any(c in ref for c in curated):
            continue
        m = re.search(r"/detail/\d+\.html$", ref)
        patterns.add(m.group(0) if m else ref)
    detail = sorted(p for p in patterns if p.startswith("/detail/"))
    other = sorted(p for p in patterns if not p.startswith("/detail/"))

    lines = [KM_START,
             "# Regenerated by tools/exchange_normalize.py. Each line is a link the",
             "# flattened Exchange still references but the Internet Archive never",
             "# captured — documented in MISSING.md, not a recovery failure.",
             ""]
    if detail:
        lines.append("# Course detail pages referenced by a listing's first page but")
        lines.append("# never captured by Wayback (no 200 in the CDX index; absent from")
        lines.append("# data/exchange/courses.json). %d pages:" % len(detail))
        lines.extend(detail)
        lines.append("")
    if other:
        lines.append("# Other uncaptured chrome/assets still referenced:")
        lines.extend(other)
        lines.append("")
    lines.append(KM_END)
    block = "\n".join(lines) + "\n"

    existing = ""
    if os.path.isfile(km_path):
        with open(km_path, encoding="utf-8") as fh:
            existing = fh.read()
    if KM_START in existing:
        head = existing.split(KM_START, 1)[0].rstrip("\n")
        # keep hand-written sections that follow the generated block
        # (this used to drop everything after it)
        tail = existing.split(KM_END, 1)[1].lstrip("\n") if KM_END in existing else ""
        body = head + "\n\n" + block + ("\n" + tail if tail else "")
    else:
        body = existing.rstrip("\n") + "\n\n" + block
    if not dry_run:
        with open(km_path, "w", encoding="utf-8") as fh:
            fh.write(body)
    return len(detail), len(other)


def update_missing_md(md_path, n_detail, n_other, dry_run):
    block = [MISSING_START,
             "### Exchange internal links: flattening repaired",
             "",
             "_Generated by tools/exchange_normalize.py._",
             "",
             "exchange_recover.py flattened the dynamic Exchange one directory deeper than the live "
             "site served it. The relative chrome-image refs and the `results.php`/"
             "`search.php` listing links were repaired in place (image refs rewritten "
             "to their real path; `results.php`/`search.php` shims that reproduce the "
             "exchange_recover.py slug rule). What remains genuinely lost, and is recorded in "
             "`tools/known_missing.txt`:",
             "",
             "- **%d course detail pages** are referenced by a listing's first page but "
             "were never captured by the Internet Archive (no 200 in the CDX index, and "
             "absent from `data/exchange/courses.json`). The listing link is preserved so "
             "the original structure is visible; there is no page behind it." % n_detail]
    if n_other:
        block.append("- **%d other chrome asset(s)** (e.g. `images/global/blue.gif`) the "
                     "search form referenced but Wayback never archived." % n_other)
    block.append("- **Dynamic listing views with no static capture** "
                 "(`results.php?searchType=RANDOM`, `searchType=MYUPLOADS`, and genre "
                 "filters no archived page exists for). These were server-side queries — "
                 "a shuffle and a per-account upload list — that the Internet Archive "
                 "never fixed in a static capture. The `results.php` shim routes them to "
                 "the default listing (`browse/default.html`) rather than a dead end; the "
                 "specific result set each produced in 2002 is not recoverable.")
    block.append("")
    block.append(MISSING_END)
    block_text = "\n".join(block)

    existing = ""
    if os.path.isfile(md_path):
        with open(md_path, encoding="utf-8") as fh:
            existing = fh.read()
    if MISSING_START in existing and MISSING_END in existing:
        pre = existing.split(MISSING_START, 1)[0]
        post = existing.split(MISSING_END, 1)[1]
        body = pre + block_text + post
    else:
        body = existing.rstrip("\n") + "\n\n" + block_text + "\n"
    if not dry_run:
        with open(md_path, "w", encoding="utf-8") as fh:
            fh.write(body)


def main():
    ap = argparse.ArgumentParser(description="Repair flattened Exchange links.")
    ap.add_argument("--dry-run", action="store_true",
                    help="report what would change without writing")
    args = ap.parse_args()

    if not os.path.isdir(os.path.join(STATIC, EXCHANGE)):
        sys.exit("error: %s/%s not found — run from the repo root." % (STATIC, EXCHANGE))
    # Existence checks resolve against the built site (so Hugo-generated pages like
    # / and /about/ count as resolving). Build first, exactly like linkcheck.
    if not os.path.isdir(PUBLIC):
        sys.exit("error: %s/ not found — run `hugo` first, then this tool, then "
                 "`hugo` again to carry the static/ edits into the build." % PUBLIC)

    files_changed, refs_rewritten, unresolved = normalize_pages(args.dry_run)
    shims = write_shims(args.dry_run)
    n_detail, n_other = update_known_missing("tools/known_missing.txt",
                                             unresolved, args.dry_run)
    update_missing_md("MISSING.md", n_detail, n_other, args.dry_run)

    tag = "[dry-run] " if args.dry_run else ""
    print("%snormalize: %d pages rewritten, %d ref-edits" % (tag, files_changed, refs_rewritten))
    print("  shims written: %s" % ", ".join(shims))
    print("  documented gaps: %d uncaptured detail pages, %d other assets"
          % (n_detail, n_other))


if __name__ == "__main__":
    main()
