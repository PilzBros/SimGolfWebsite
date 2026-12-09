#!/usr/bin/env python3
"""add_seo.py — inject SEO + structured data into the built archive.

WHY this runs over ``public/`` and not the Hugo templates: the reconstruction is
a *mix* of two kinds of pages. The home page, the static sections, and the BBS
are rendered through Hugo layouts (``layouts/partials/sg-head.html``), but the
Exchange and Teleport pages are the verbatim 2002 captures served straight out of
``static/`` — Hugo copies them byte-for-byte and never runs a template over them.
The only place that sees *every* page is the build output. So SEO is a post-build
pass over ``public/``: run ``hugo`` first, then this.

What it does to each ``*.html`` page, exactly once (idempotent):
  - leaves the original 2002 ``<title>`` untouched (faithfulness), and
  - injects a marker-guarded block before ``</head>`` with: a meta description,
    a canonical URL, Open Graph + Twitter Card tags, and a JSON-LD ``WebPage``
    node that declares the page is an archival reproduction.

The injected block is fenced by ``<!-- seo:start -->`` / ``<!-- seo:end -->`` so a
re-run replaces it in place rather than stacking duplicates — same marker pattern
as the Texas Towers / Chartiers Valley SEO tooling.

Stdlib only. Safe to re-run.

Usage:
    python3 tools/add_seo.py                       # inject into ./public
    python3 tools/add_seo.py --public public       # explicit output dir
    python3 tools/add_seo.py --base-url https://simgolf-archive.pages.dev
    python3 tools/add_seo.py --check               # report only, write nothing
"""

import argparse
import html
import json
import os
import re
import sys

# The production origin used for canonical/OG URLs and the sitemap: the Cloudflare
# Pages custom domain. Override with --base-url / SITE_URL. It is
# deliberately NOT the dead original (simgolf.ea.com).
DEFAULT_BASE_URL = "https://golf.pilzbros.com"
SITE_NAME = "SimGolf Archive"
# Appended to every <title> so search results name the game, not just the page
# ("SimGolf Home Page" alone is unfindable). The original title is kept in full.
TITLE_SUFFIX = " | Sid Meier's SimGolf Archive"
# Our own injected blocks (disclaimer banner, PAGE HISTORY picker) are not page text.
BANNER_RE = re.compile(r"<!-- (archive-banner|version-picker):start -->.*?<!-- \1:end -->", re.DOTALL)
NOINDEX_RE = re.compile(r'<meta[^>]+name=["\']robots["\'][^>]+noindex', re.IGNORECASE)
# The game itself, so search engines can tie every page to it.
GAME = {
    "@type": "VideoGame",
    "name": "Sid Meier's SimGolf",
    "gamePlatform": "PC",
    "datePublished": "2002-01",
    "author": {"@type": "Organization", "name": "Firaxis Games"},
    "publisher": {"@type": "Organization", "name": "Electronic Arts"},
}

START = "<!-- seo:start -->"
END = "<!-- seo:end -->"
# Match an existing injected block (across newlines) so re-runs replace it.
BLOCK_RE = re.compile(re.escape(START) + r".*?" + re.escape(END) + r"\n?", re.DOTALL)
TITLE_RE = re.compile(r"<title[^>]*>(.*?)</title>", re.IGNORECASE | re.DOTALL)
HEAD_CLOSE_RE = re.compile(r"</head>", re.IGNORECASE)
META_DESC_RE = re.compile(
    r'<meta[^>]+name=["\']description["\'][^>]*>', re.IGNORECASE
)
TAG_RE = re.compile(r"<[^>]+>")
WS_RE = re.compile(r"\s+")


def page_url(base_url, rel_path):
    """Map a public/ file path to its served URL.

    Hugo emits ``foo/index.html`` for clean URLs (served as ``/foo/``) and keeps
    verbatim captures as ``bar.html``. Cloudflare Pages serves ``bar.html`` at
    ``/bar`` (``/bar.html`` is a 308 redirect to it). Use those addresses so the
    canonical matches what the host serves with a 200. ``.htm`` and ``.php``
    names are served as they are.
    """
    rel = rel_path.replace(os.sep, "/")
    if rel.endswith("/index.html"):
        path = "/" + rel[: -len("index.html")]
    elif rel == "index.html":
        path = "/"
    elif rel.endswith(".html"):
        # Cloudflare Pages answers "/a/b.html" with a 308 redirect to "/a/b".
        path = "/" + rel[: -len(".html")]
    else:
        path = "/" + rel
    return base_url.rstrip("/") + path


def section_of(rel_path):
    """The top-level section a page belongs to, for a tailored description."""
    parts = rel_path.replace(os.sep, "/").split("/")
    return parts[0] if len(parts) > 1 else ""


FANSITE_NAMES = {
    "backswing": "Backswing",
    "simgolfer-uk": "SimGolfer UK",
    "simgolf-stuff": "SimGolf Stuff",
    "ezboard": "the Sim Golf discussion board on ezboard",
    "supercrazysim": "The Super Crazy Sim",
    "sg-zomi": "SG.zomi.net",
}


def describe(rel_path, title, body_text):
    """A scholarly, specific meta description for the page.

    Prefer a section-aware sentence that names what the page is; fall back to the
    page's own visible text. Specifics over filler — the description says what the
    page *is* and where it came from.
    """
    rel = rel_path.replace(os.sep, "/")
    section = section_of(rel)
    t = title.strip()
    base = {
        "bbs": f"Archived community forum page from Sid Meier's SimGolf "
        f"(simgolf.ea.com), recovered from the Internet Archive.",
        "exchange": "Archived page from the Sid Meier's SimGolf course Exchange, "
        "where players shared user-built courses, recovered from the Internet Archive.",
        "teleport": "Archived page from the Sid Meier's SimGolf Teleport course-"
        "sharing flow, recovered from the Internet Archive.",
        "about": "About Sid Meier's SimGolf (Maxis/EA, 2002), archived from "
        "simgolf.ea.com via the Internet Archive.",
        "help": "Help and support page from Sid Meier's SimGolf (simgolf.ea.com), "
        "archived from the Internet Archive.",
        "dloads": "Downloads from the Sid Meier's SimGolf website (simgolf.ea.com), "
        "archived from the Internet Archive.",
        "downloads": "Downloads from the Sid Meier's SimGolf website "
        "(simgolf.ea.com), archived from the Internet Archive.",
        "sitemap": "Site map of the archived Sid Meier's SimGolf website "
        "(simgolf.ea.com).",
    }.get(section)
    if rel.startswith("fansites/"):
        if rel == "fansites/index.html":
            return ("Archived copies of the independent Sid Meier's SimGolf fan sites "
                    "of 2002-2004, rebuilt from the Internet Archive.")
        site = FANSITE_NAMES.get(rel.split("/")[1], "a SimGolf fan site")
        return (f"Archived page from {site}, an independent Sid Meier's SimGolf fan "
                f"site, recovered from the Internet Archive." + (f" Page: {t}." if t else ""))
    if rel.startswith("bbs/profile/"):
        return ("Archived forum member profile from the Sid Meier's SimGolf BBS "
                "(simgolf.ea.com), recovered from the Internet Archive.")
    if rel.startswith("history/"):
        return ("An earlier version of a page from simgolf.ea.com, the Sid Meier's "
                "SimGolf website, as captured by the Internet Archive."
                if rel != "history/index.html" else
                "Every archived version of the Sid Meier's SimGolf website "
                "(simgolf.ea.com) pages, 2001–2008, from the Internet Archive.")
    if rel.startswith("chatlogs/"):
        return ("Transcript of Sid Meier's 2001 online chat about SimGolf, archived "
                "from simgolf.ea.com via the Internet Archive.")
    if section == "" and rel != "index.html" and rel.endswith(".html") or \
            rel.startswith(("prodinfo/", "screenshots/")):
        return (f"The 2001 pre-launch website for Sid Meier's SimGolf (Firaxis/EA), "
                f"archived from simgolf.ea.com. Page: {t}." if t else
                "The 2001 pre-launch website for Sid Meier's SimGolf, archived from "
                "simgolf.ea.com via the Internet Archive.")
    if rel in ("index.html", "/"):
        return (
            "A reconstruction of simgolf.ea.com, the website for Sid Meier's "
            "SimGolf (Maxis/EA, 2002), rebuilt from the Internet Archive."
        )
    if base and t:
        return f"{base} Page: {t}."
    if base:
        return base
    # Fall back to the page's own text, trimmed to a sentence-ish length.
    text = WS_RE.sub(" ", body_text).strip()
    if text:
        return (text[:200].rsplit(" ", 1)[0] + "…") if len(text) > 200 else text
    return (
        "Archived page from Sid Meier's SimGolf (simgolf.ea.com), recovered from "
        "the Internet Archive."
    )


def build_block(url, title, description, base_url, robots="index, follow",
                based_on="https://web.archive.org/web/*/simgolf.ea.com"):
    """The marker-guarded SEO block to inject before </head>."""
    t = html.escape(title.strip() or SITE_NAME, quote=True)
    d = html.escape(description.strip(), quote=True)
    u = html.escape(url, quote=True)
    # A neutral, self-hosted social image: the original SimGolf logo from the
    # navbar (committed in the repo), so the OG card never hot-links a third party.
    image = base_url.rstrip("/") + "/shared/images/navbar/simgolflogo.gif"
    ld = {
        "@context": "https://schema.org",
        "@type": "WebPage",
        "name": title.strip() or SITE_NAME,
        "description": description.strip(),
        "url": url,
        "inLanguage": "en",
        "isPartOf": {
            "@type": "WebSite",
            "name": SITE_NAME,
            "url": base_url.rstrip("/") + "/",
        },
        # Honest provenance: this is an archival reproduction, not the live site.
        "isBasedOn": based_on,
        "about": GAME,
        "creditText": "Reconstructed from the Internet Archive (web.archive.org). "
        "Not affiliated with Electronic Arts or Maxis.",
    }
    ld_json = json.dumps(ld, ensure_ascii=False, indent=2)
    return "\n".join(
        [
            START,
            f'<meta name="description" content="{d}">',
            f'<link rel="canonical" href="{u}">',
            f'<meta name="robots" content="{robots}">',
            f'<meta property="og:type" content="website">',
            f'<meta property="og:site_name" content="{html.escape(SITE_NAME)}">',
            f'<meta property="og:title" content="{t}">',
            f'<meta property="og:description" content="{d}">',
            f'<meta property="og:url" content="{u}">',
            f'<meta property="og:image" content="{html.escape(image, quote=True)}">',
            '<meta name="twitter:card" content="summary">',
            f'<meta name="twitter:title" content="{t}">',
            f'<meta name="twitter:description" content="{d}">',
            f'<meta name="twitter:image" content="{html.escape(image, quote=True)}">',
            f'<script type="application/ld+json">\n{ld_json}\n</script>',
            END,
        ]
    )


_FANSITE_MANIFEST = None


def based_on_for(rel):
    """Provenance URL for the JSON-LD block. Fan-site pages cite their own
    Wayback capture (from fansites_manifest.json), not simgolf.ea.com."""
    global _FANSITE_MANIFEST
    if not rel.startswith("fansites/"):
        return "https://web.archive.org/web/*/simgolf.ea.com"
    if _FANSITE_MANIFEST is None:
        path = os.path.join(os.path.dirname(os.path.abspath(__file__)), "..",
                            "fansites_manifest.json")
        try:
            with open(path) as fh:
                _FANSITE_MANIFEST = json.load(fh).get("files", {})
        except OSError:
            _FANSITE_MANIFEST = {}
    entry = _FANSITE_MANIFEST.get(rel)
    if entry:
        return "https://web.archive.org/web/%s/%s" % (entry["timestamp"], entry["origin"])
    return "https://web.archive.org/"


def visible_text(head_stripped_html):
    """Rough plain text of a page body, for fallback descriptions."""
    # Drop scripts/styles, then tags.
    no_script = re.sub(
        r"<(script|style)[^>]*>.*?</\1>", " ", BANNER_RE.sub(" ", head_stripped_html),
        flags=re.IGNORECASE | re.DOTALL,
    )
    return html.unescape(TAG_RE.sub(" ", no_script))


def process(path, rel_path, base_url, check):
    # surrogateescape round-trips the bytes exactly: most captures are Latin-1,
    # and errors="replace" silently turned every é/©/’ into U+FFFD.
    with open(path, "r", encoding="utf-8", errors="surrogateescape") as fh:
        original = fh.read()

    if not HEAD_CLOSE_RE.search(original):
        return "skipped-no-head"
    if NOINDEX_RE.search(BLOCK_RE.sub("", original)):
        return "skipped-noindex"   # our redirect shims: never index, never touch

    title_m = TITLE_RE.search(original)
    raw_title = title_m.group(1).strip() if title_m else ""
    if raw_title.endswith(TITLE_SUFFIX):
        raw_title = raw_title[: -len(TITLE_SUFFIX)].rstrip()
    title = html.unescape(raw_title).strip() or SITE_NAME

    url = page_url(base_url, rel_path)
    description = describe(rel_path, title, visible_text(original))
    rel = rel_path.replace(os.sep, "/")
    # Old page versions duplicate the live pages; keep them out of the index (but
    # let crawlers follow their links). Same for error pages.
    noindex = (rel.startswith("history/") and rel != "history/index.html") or \
        rel.endswith("404.html")
    block = build_block(url, title + TITLE_SUFFIX, description, base_url,
                        robots="noindex, follow" if noindex else "index, follow",
                        based_on=based_on_for(rel))

    # Remove any prior injected block AND a native <meta name=description> the
    # 2002 page may already carry, so we don't end up with two descriptions.
    work = BLOCK_RE.sub("", original)
    # Only strip a pre-existing description meta if it sits in the head region.
    head_end = HEAD_CLOSE_RE.search(work).start()
    head, tail = work[:head_end], work[head_end:]
    head = META_DESC_RE.sub("", head)
    work = head + tail

    new = HEAD_CLOSE_RE.sub(lambda _m: block + "\n</head>", work, count=1)
    # Suffix the visible <title> (idempotent: an existing suffix was stripped above).
    full = html.escape(title, quote=False) + TITLE_SUFFIX if title != SITE_NAME else SITE_NAME
    if TITLE_RE.search(new):
        new = TITLE_RE.sub(lambda _m: "<title>" + full + "</title>", new, count=1)
    else:
        new = HEAD_CLOSE_RE.sub(lambda _m: "<title>" + full + "</title>\n</head>", new, count=1)

    if new == original:
        return "unchanged"
    if not check:
        with open(path, "w", encoding="utf-8", errors="surrogateescape") as fh:
            fh.write(new)
    return "updated"


def main():
    ap = argparse.ArgumentParser(description="Inject SEO into the built archive.")
    ap.add_argument("--public", default="public", help="build output dir")
    ap.add_argument("--base-url", default=DEFAULT_BASE_URL)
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
            rel = os.path.relpath(path, args.public)
            result = process(path, rel, args.base_url, args.check)
            counts[result] = counts.get(result, 0) + 1

    verb = "would update" if args.check else "processed"
    total = sum(counts.values())
    print(f"add_seo: {verb} {total} HTML pages under {args.public}/")
    for k in sorted(counts):
        print(f"  {k}: {counts[k]}")


if __name__ == "__main__":
    main()
