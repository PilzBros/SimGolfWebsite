# SimGolf Archive

This repository is an unofficial copy of **simgolf.ea.com**, the website for *Sid Meier's SimGolf* (Maxis/EA, 2002). It was rebuilt from Internet Archive (Wayback Machine) captures.

The site is a static Hugo site. Cloudflare Pages hosts it at **[golf.pilzbros.com](https://golf.pilzbros.com)**.

> **Not an EA website.** Electronic Arts, Maxis and Firaxis Games do not host, operate or endorse this site. All pages show a disclaimer banner.

## Contents

| Area | Path | Source |
| --- | --- | --- |
| 2002 site (home, about, help, downloads, news) | `/` | Wayback captures |
| 2001 pre-launch site | `/index-2001.html`, `/features.html`, `/chatlogs/` | Wayback captures |
| Forum: 154 threads, 504 posts | `/bbs/` | `data/bbs/` |
| Forum member profiles: 109 | `/bbs/profile/<id>.html` | Wayback captures |
| Course Exchange: 512 courses, 272 stories | `/exchange/` | Wayback captures, `data/exchange/` |
| Old page versions: 145 (25 pages) | `/history/` and the PAGE HISTORY bar on each page | Wayback captures, `data/versions.json` |

`MISSING.md` lists all content that we could not recover, with the reason.

### Page versions

Each page shows its **latest** real capture. The Wayback Machine has more versions of 25 pages, from the 2001 pre-launch site to 2008. These pages have a **PAGE HISTORY** bar below the disclaimer banner. Use the **Older**, **Newer** and **Versions** controls to see the other captures. On an older version, the bar is red and has a link to the latest version.

- `data/versions.json` lists each version of each page, oldest first. The last version is the page.
- "Same text" in the list means that only the layout, ads or session codes changed.
- EA's 2011 "site is down for maintenance" page is not a version. Login walls and error pages are not versions.
- To update the versions, do `python3 tools/recover_extras.py --only history`.

## Requirements

- Hugo 0.131.0 or later
- Python 3.8 or later (the tools use only the standard library)

## Build

Do this command:

```bash
bash tools/build.sh
```

The output goes into `public/`. The script does these steps:

1. `hugo` makes the site.
2. `tools/normalize_charset.py` changes all pages to UTF-8. Some captures use Windows-1252, and Cloudflare sends all pages as UTF-8.
3. `tools/add_versions.py` puts the latest capture on each page in `data/versions.json` and adds the PAGE HISTORY bar.
4. `tools/gen_sitemap.py` makes `sitemap.xml` and `robots.txt`.
5. `tools/add_seo.py` adds the description, canonical URL, Open Graph and JSON-LD tags to each page.
6. `tools/add_banner.py` adds the disclaimer banner to each page.
7. `tools/linkcheck.py` checks all links. The build stops if a link is broken and `tools/known_missing.txt` does not list it.

> **WARNING:** Do not deploy the output of `hugo` alone. That output does not have the disclaimer banner or the PAGE HISTORY bar, and it shows the wrong versions of the pages.

The default site URL is `https://golf.pilzbros.com`. To use a different URL, set `SITE_URL`:

```bash
SITE_URL=https://example.com bash tools/build.sh
```

To see the templates during work, use `hugo server`. This preview does not show the banner, the PAGE HISTORY bar or the SEO tags. It also shows the 2002 versions of the Hugo pages, not the latest versions.

## Repository layout

| Path | Contents |
| --- | --- |
| `static/` | Recovered pages, images and files, at their original paths |
| `content/`, `layouts/` | Hugo pages and the 2002 page templates |
| `data/` | Structured forum, profile and Exchange data. `data/versions.json` lists the page versions. |
| `media/` | Files larger than 25 MiB (the demo). These files are not deployed. |
| `tools/` | Recovery and build scripts |
| `tools/cdx/` | Cached Wayback capture index (CDX) |
| `tools/forum_raw/`, `tools/page_raw/` | Raw captures used to make the forum and static pages |
| `manifest.json`, `forum_manifest.json`, `extras_manifest.json` | Source of each recovered file: original URL, capture time, SHA-256 |
| `MISSING.md`, `tools/known_missing.txt` | Content that we could not recover |

## Tools

| Tool | Function |
| --- | --- |
| `archive_download.py` | Downloads site pages, images and files. Refreshes the CDX cache (`--refresh-cdx`). |
| `recover_forum.py` | Downloads all forum thread and listing captures. Makes `data/bbs/`. |
| `exchange_recover.py` | Downloads Exchange and Teleport pages. Makes `data/exchange/`. |
| `exchange_normalize.py` | Repairs Exchange links. Writes the `results.php` shim pages. |
| `recover_extras.py` | Downloads forum profiles, the forum search form, the 2001 site and all page versions. Makes `data/versions.json`. |
| `build_bbs.py` | Makes the forum Hugo pages from `data/bbs/`. |
| `build_pages.py` | Makes the static Hugo pages from the raw captures. |
| `gen_redirects.py` | Makes `_redirects`, `_headers` and the forum and download shim pages. |
| `normalize_charset.py`, `add_versions.py`, `gen_sitemap.py`, `add_seo.py`, `add_banner.py`, `linkcheck.py` | Build steps (see [Build](#build)). |
