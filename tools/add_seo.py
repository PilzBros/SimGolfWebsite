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

# The production origin used for canonical/OG URLs and the sitemap. This repo is
# not deployed (PIL-63 guardrail), so this is a placeholder: ``*.pages.dev`` is the
# default hostname Cloudflare Pages assigns. Override with --base-url once Austin
# picks a custom domain. It is deliberately NOT the dead original (simgolf.ea.com).
DEFAULT_BASE_URL = "https://simgolf-archive.pages.dev"
SITE_NAME = "SimGolf Archive"

START = "<!-- seo:start -->"
END = "<!-- seo:end -->"
# Match an existing injected block (across newlines) so re-runs replace it.
BLOCK_RE = re.compile(re.escape(START) + r".*?" + re.escape(END), re.DOTALL)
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
    verbatim captures as ``bar.html`` (served as ``/bar.html``). Mirror both so the
    canonical matches what the host actually serves.
    """
    rel = rel_path.replace(os.sep, "/")
    if rel.endswith("/index.html"):
        path = "/" + rel[: -len("index.html")]
    elif rel == "index.html":
        path = "/"
    else:
        path = "/" + rel
    return base_url.rstrip("/") + path


def section_of(rel_path):
    """The top-level section a page belongs to, for a tailored description."""
    parts = rel_path.replace(os.sep, "/").split("/")
    return parts[0] if len(parts) > 1 else ""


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


def build_block(url, title, description, base_url):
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
        "isBasedOn": "https://web.archive.org/web/*/simgolf.ea.com",
        "creditText": "Reconstructed from the Internet Archive (web.archive.org). "
        "Not affiliated with Electronic Arts or Maxis.",
    }
    ld_json = json.dumps(ld, ensure_ascii=False, indent=2)
    return "\n".join(
        [
            START,
            f'<meta name="description" content="{d}">',
            f'<link rel="canonical" href="{u}">',
            '<meta name="robots" content="index, follow">',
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


def visible_text(head_stripped_html):
    """Rough plain text of a page body, for fallback descriptions."""
    # Drop scripts/styles, then tags.
    no_script = re.sub(
        r"<(script|style)[^>]*>.*?</\1>", " ", head_stripped_html,
        flags=re.IGNORECASE | re.DOTALL,
    )
    return html.unescape(TAG_RE.sub(" ", no_script))


def process(path, rel_path, base_url, check):
    with open(path, "r", encoding="utf-8", errors="replace") as fh:
        original = fh.read()

    if not HEAD_CLOSE_RE.search(original):
        return "skipped-no-head"

    title_m = TITLE_RE.search(original)
    title = html.unescape(title_m.group(1)).strip() if title_m else SITE_NAME

    url = page_url(base_url, rel_path)
    description = describe(rel_path, title, visible_text(original))
    block = build_block(url, title, description, base_url)

    # Remove any prior injected block AND a native <meta name=description> the
    # 2002 page may already carry, so we don't end up with two descriptions.
    work = BLOCK_RE.sub("", original)
    # Only strip a pre-existing description meta if it sits in the head region.
    head_end = HEAD_CLOSE_RE.search(work).start()
    head, tail = work[:head_end], work[head_end:]
    head = META_DESC_RE.sub("", head)
    work = head + tail

    new = HEAD_CLOSE_RE.sub(block + "\n</head>", work, count=1)

    if new == original:
        return "unchanged"
    if not check:
        with open(path, "w", encoding="utf-8") as fh:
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
            if not name.lower().endswith(".html"):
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
