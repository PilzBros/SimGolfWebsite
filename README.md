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
| Old page versions: 67 | `/history/` | Wayback captures |

`MISSING.md` lists all content that we could not recover, with the reason.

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
2. `tools/gen_sitemap.py` makes `sitemap.xml` and `robots.txt`.
3. `tools/add_seo.py` adds the description, canonical URL, Open Graph and JSON-LD tags to each page.
4. `tools/add_banner.py` adds the disclaimer banner to each page.
5. `tools/linkcheck.py` checks all links. The build stops if a link is broken and `tools/known_missing.txt` does not list it.

> **WARNING:** Do not deploy the output of `hugo` alone. That output does not have the disclaimer banner.

The default site URL is `https://golf.pilzbros.com`. To use a different URL, set `SITE_URL`:

```bash
SITE_URL=https://example.com bash tools/build.sh
```

To see the templates during work, use `hugo server`. This preview does not show the banner or the SEO tags.

## Repository layout

| Path | Contents |
| --- | --- |
| `static/` | Recovered pages, images and files, at their original paths |
| `content/`, `layouts/` | Hugo pages and the 2002 page templates |
| `data/` | Structured forum, profile and Exchange data |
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
| `recover_extras.py` | Downloads forum profiles, the forum search form, the 2001 site and old page versions. |
| `build_bbs.py` | Makes the forum Hugo pages from `data/bbs/`. |
| `build_pages.py` | Makes the static Hugo pages from the raw captures. |
| `gen_redirects.py` | Makes `_redirects`, `_headers` and the forum and download shim pages. |
| `gen_sitemap.py`, `add_seo.py`, `add_banner.py`, `linkcheck.py` | Build steps (see [Build](#build)). |
