#!/usr/bin/env python3
"""add_versions.py — show each page's LATEST capture and add the PAGE HISTORY picker.

WHY: the Wayback Machine holds many distinct captures of most static pages, from
the 2001 pre-launch site to EA's 2007–2008 updates. data/versions.json (written
by `tools/recover_extras.py --only history`) lists them per page, oldest first,
and static/history/<page>/<timestamp>.html holds each one verbatim.

This post-build pass, for every page in data/versions.json:
  1. publishes the newest version AS the page: it overwrites the page's built
     file(s) (e.g. /dloads/ and /dloads/index.php) with that capture, and drops
     its now-duplicate copy under /history/;
  2. puts the PAGE HISTORY bar on the page and on every older version. The bar
     says which capture is showing and has Older / Versions / Newer controls.
     On an older version it turns red and links back to the latest one.

The picker is plain HTML (<details> + links), so it works without JavaScript;
the small script only closes the menu on an outside click or Escape. Styles are
inline because the 2001 pages don't load mainstyle.css. It uses the 2002 skin's
colours, like the disclaimer banner (tools/add_banner.py), and sits right under
that banner.

Run after `hugo` and tools/normalize_charset.py, before add_seo.py and
add_banner.py (both are part of tools/build.sh). Stdlib only. Safe to re-run.

Usage:
    python3 tools/add_versions.py               # ./public
    python3 tools/add_versions.py --check       # report only
"""
import argparse
import html
import json
import os
import re
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
VERSIONS_JSON = os.path.join(HERE, "..", "data", "versions.json")

START = "<!-- version-picker:start -->"
END = "<!-- version-picker:end -->"
BANNER_END = "<!-- archive-banner:end -->"
BLOCK_RE = re.compile(re.escape(START) + r".*?" + re.escape(END) + r"\n?", re.DOTALL)
BODY_RE = re.compile(r"<body\b[^>]*>", re.IGNORECASE)
SHIM_RE = re.compile(r"location\.replace\(", re.IGNORECASE)
MONTHS = "Jan Feb Mar Apr May Jun Jul Aug Sep Oct Nov Dec".split()

CSS = """<style>
.vp{width:764px;border:1px solid #004d24;border-top:0;margin:-6px 0 8px 0;font-family:Arial,Helvetica,sans-serif;font-size:8pt;border-collapse:collapse}
.vp td{padding:0;vertical-align:middle;font-family:Arial,Helvetica,sans-serif;font-size:8pt}
.vp .vp-lab{background:#004d24;color:#fff;font-weight:bold;letter-spacing:1px;padding:5px 8px;white-space:nowrap;width:1%}
.vp.vp-old .vp-lab{background:#AB0200}
.vp .vp-msg{background:#FFFEE6;padding:4px 8px;color:#000;line-height:1.35}
.vp.vp-old .vp-msg{background:#FFF1C9}
.vp .vp-msg b{color:#004d24}.vp.vp-old .vp-msg b{color:#AB0200}
.vp a{color:#1E5201}
.vp .vp-ctl{background:#FFFEE6;padding:3px 6px;white-space:nowrap;width:1%;text-align:right}
.vp.vp-old .vp-ctl{background:#FFF1C9}
.vp-btn{display:inline-block;background:#004d24;color:#fff!important;text-decoration:none;font-weight:bold;padding:3px 7px;border:1px solid #003318;border-radius:9px;margin-left:3px}
.vp-btn:hover{background:#1E5201}
.vp-btn.vp-off{background:#c9c9b4;border-color:#b3b39c;color:#fff!important;pointer-events:none}
.vp details{display:inline-block;position:relative;margin-left:3px;text-align:left}
.vp summary{list-style:none;cursor:pointer;background:#fff;border:2px solid #004d24;border-radius:9px;padding:2px 8px;font-weight:bold;color:#004d24}
.vp summary::-webkit-details-marker{display:none}
.vp summary:after{content:" \\25BE"}
.vp details[open] summary{background:#004d24;color:#fff}
.vp-panel{white-space:normal;position:absolute;right:0;top:22px;z-index:1000;width:290px;border:1px solid #004d24;background:#FFFEE6;box-shadow:3px 3px 0 rgba(0,77,36,.25)}
.vp-panel .vp-ph{background:#004d24;color:#fff;font-weight:bold;letter-spacing:1px;padding:3px 7px}
.vp-panel .vp-list{max-height:330px;overflow-y:auto;padding:2px 0 4px}
.vp-panel .vp-yr{color:#AB0200;font-weight:bold;padding:5px 8px 1px;border-bottom:1px dotted #9fb89f;margin:0 4px}
.vp-panel a.vp-it{display:block;padding:2px 8px 2px 20px;color:#1E5201;text-decoration:none}
.vp-panel a.vp-it:hover{background:#e6efcf;text-decoration:underline}
.vp-panel a.vp-it.vp-cur{background:#004d24;color:#fff;font-weight:bold}
.vp-panel .vp-tag{color:#777;font-style:italic}
.vp-panel a.vp-cur .vp-tag{color:#d8e8c8}
.vp-panel .vp-new{color:#AB0200;font-weight:bold;font-style:normal}
.vp-panel a.vp-cur .vp-new{color:#FFD24A}
.vp-panel .vp-pf{border-top:1px solid #9fb89f;padding:4px 8px;color:#555;line-height:1.3}
</style>"""

JS = """<script>
document.addEventListener('click',function(e){var d=document.querySelector('.vp details[open]');if(d&&!d.contains(e.target))d.removeAttribute('open');});
document.addEventListener('keydown',function(e){if(e.key==='Escape'){var d=document.querySelector('.vp details[open]');if(d)d.removeAttribute('open');}});
</script>"""


def nice(ts):
    return "%d %s %s" % (int(ts[6:8]), MONTHS[int(ts[4:6]) - 1], ts[:4])


def wayback_view(url):
    return url.replace("id_/", "/", 1)   # the normal Wayback viewer, not raw bytes


def picker(page, cur):
    versions = page["versions"]
    n, i = len(versions), versions.index(cur)
    latest = versions[-1]

    def href(v):
        return page["page"] if v is latest else "/" + v["rel"]

    if cur is latest:
        cls, lab = "vp", "PAGE HISTORY"
        older = "1 older version goes" if n == 2 else "%d older versions go" % (n - 1)
        msg = ("Showing the <b>latest</b> capture of this page, from <b>%s</b>. "
               "%s back to %s." % (nice(cur["ts"]), older, nice(versions[0]["ts"])))
    else:
        cls, lab = "vp vp-old", "OLDER VERSION"
        msg = ('You are viewing version <b>%d of %d</b>, captured <b>%s</b>. '
               '<a href="%s">Return to the latest version (%s)</a>.'
               % (i + 1, n, nice(cur["ts"]), html.escape(href(latest)), nice(latest["ts"])))

    def btn(v, text, title):
        if v is None:
            return '<span class="vp-btn vp-off">%s</span>' % text
        return '<a class="vp-btn" href="%s" title="%s">%s</a>' % (html.escape(href(v)), title, text)

    items, year = [], None
    for k in range(n - 1, -1, -1):
        v = versions[k]
        if v["ts"][:4] != year:
            year = v["ts"][:4]
            items.append('<div class="vp-yr">%s</div>' % year)
        tags = []
        if v is latest:
            tags.append('<span class="vp-new">latest</span>')
        if k == 0:
            tags.append("earliest")
        elif not v["text_changed"]:
            tags.append("same text")
        tag = (' <span class="vp-tag">&middot; %s</span>' % " &middot; ".join(tags)) if tags else ""
        items.append('<a class="vp-it%s" href="%s"%s>%s%s</a>' % (
            " vp-cur" if v is cur else "", html.escape(href(v)),
            ' aria-current="page"' if v is cur else "", nice(v["ts"]), tag))

    older = versions[i - 1] if i > 0 else None
    newer = versions[i + 1] if i + 1 < n else None
    return "\n".join([
        START + CSS,
        '<table class="%s" role="navigation" aria-label="Page versions"><tr>' % cls,
        '<td class="vp-lab">%s</td>' % lab,
        '<td class="vp-msg">%s</td>' % msg,
        '<td class="vp-ctl">%s<details><summary>Versions (%d)</summary>' % (btn(older, "&#9664; Older", "Older version"), n),
        '<div class="vp-panel"><div class="vp-ph">VERSIONS OF THIS PAGE (%d)</div>' % n,
        '<div class="vp-list">%s</div>' % "\n".join(items),
        '<div class="vp-pf">Each entry is a distinct capture from the Internet Archive. '
        '&ldquo;Same text&rdquo; means only the layout, ads or session codes changed. '
        '<a href="%s">Open this capture in the Wayback Machine</a>.</div></div>' % html.escape(wayback_view(cur["wayback"])),
        '</details>%s</td>' % btn(newer, "Newer &#9654;", "Newer version"),
        "</tr></table>" + JS,
        END, ""])


def inject(text, block):
    text = BLOCK_RE.sub("", text)
    pos = text.find(BANNER_END)
    if pos >= 0:
        at = pos + len(BANNER_END)
    else:
        m = BODY_RE.search(text)
        if not m:
            return None
        at = m.end()
    return text[:at] + "\n" + block + text[at:].lstrip("\n")


def main_files(public, page):
    """Built files that ARE this page (redirect shims excluded)."""
    out = []
    for url in page["urls"]:
        rel = url.lstrip("/")
        if rel == "" or rel.endswith("/"):
            rel += "index.html"
        path = os.path.join(public, rel)
        if rel in out or not os.path.isfile(path):
            continue
        if SHIM_RE.search(open(path, encoding="utf-8", errors="replace").read()):
            continue
        out.append(rel)
    return out


def main():
    ap = argparse.ArgumentParser(description="Publish latest captures + PAGE HISTORY picker.")
    ap.add_argument("--public", default="public", help="build output dir")
    ap.add_argument("--versions", default=VERSIONS_JSON)
    ap.add_argument("--check", action="store_true", help="report only; write nothing")
    args = ap.parse_args()
    if not os.path.isdir(args.public):
        sys.exit("error: %s/ not found — run `hugo` first." % args.public)
    pages = json.load(open(args.versions))["pages"]
    errors, n_main, n_old = [], 0, 0

    def write(rel, text):
        if not args.check:
            with open(os.path.join(args.public, rel), "w", encoding="utf-8") as fh:
                fh.write(text)

    for page in pages:
        latest = page["versions"][-1]
        latest_path = os.path.join(args.public, latest["rel"])
        targets = main_files(args.public, page)
        if not targets:
            errors.append("%s: no built page file for %s" % (page["page"], page["urls"]))
            continue
        if os.path.isfile(latest_path):
            latest_text = open(latest_path, encoding="utf-8").read()
        else:
            # Re-run on an already processed public/: the page already holds the capture.
            first = open(os.path.join(args.public, targets[0]), encoding="utf-8").read()
            if START not in first:
                errors.append("%s: latest version %s not built" % (page["page"], latest["rel"]))
                continue
            latest_text = first
        main_text = inject(latest_text, picker(page, latest))
        if main_text is None:
            errors.append("%s: latest capture has no <body>" % page["page"])
            continue
        for rel in targets:
            write(rel, main_text)
            n_main += 1
        if not args.check and os.path.isfile(latest_path):
            os.remove(latest_path)   # the page itself is now this version
        for v in page["versions"][:-1]:
            path = os.path.join(args.public, v["rel"])
            if not os.path.isfile(path):
                errors.append("%s: version %s not built" % (page["page"], v["rel"]))
                continue
            text = inject(open(path, encoding="utf-8").read(), picker(page, v))
            if text is None:
                errors.append("%s: %s has no <body>" % (page["page"], v["rel"]))
                continue
            write(v["rel"], text)
            n_old += 1

    print("add_versions: %d pages, %d page files set to their latest capture, %d older "
          "versions given the picker%s" % (len(pages), n_main, n_old, " (check only)" if args.check else ""))
    if errors:
        print("\n".join("  ERROR " + e for e in errors))
        sys.exit(1)


if __name__ == "__main__":
    main()
