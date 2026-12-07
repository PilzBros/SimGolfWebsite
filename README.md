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
| Fan sites: 6 sites, 1,088 pages, 44 downloads | `/fansites/` | Wayback captures of the fan sites, `fansites_manifest.json` |

`MISSING.md` lists all content that we could not recover, with the reason.

### Fan sites

The official site's [fan site page](https://golf.pilzbros.com/news/fansites.php) listed 12 independent SimGolf sites across its versions. `tools/recover_fansites.py` mirrors the six that the Wayback Machine kept, under `/fansites/<site>/`:

| Site | Path | Mirrored |
| --- | --- | --- |
| Backswing (`jztemple.tripod.com/backswing/`) | `/fansites/backswing/` | 11 pages, 34 downloads (courses, pros, mods, story packs), 14 images |
| SimGolfer UK (`www.simgolfer.co.uk`) | `/fansites/simgolfer-uk/` | 432 pages (course catalogue, ~400 course ratings, halls of fame), 50 images, 1 pro |
| SimGolf Stuff (`simgolf.stuff.co.za`) | `/fansites/simgolf-stuff/` | 31 pages, 6 custom pros (`.pro`), 1 guide, 13 images |
| Sim Golf discussion board (`pub31.ezboard.com/bsimgolf`) | `/fansites/ezboard/` | 591 pages: 421 threads (2,933 posts) in 8 subforums, forum indexes, member profiles |
| SG.zomi.net (`sg.zomi.net/simgolf/`) | `/fansites/sg-zomi/` | 22 pages, 5 images |
| The Super Crazy Sim (`proadam.b0x.com`) | `/fansites/supercrazysim/` | The SimGolf page, the Firaxis theme pack and a Phoenix Open course installer |

- Each mirrored URL is its newest HTTP-200 capture from the site's active years. Later captures are a new domain owner or a host's parking page.
- Links to mirrored URLs are local. Links to pages or files on the same fan site that were never captured go to the Wayback Machine. Other links are as written.
- `/fansites/` lists the sites. `/fansites/ezboard/threads.html` lists the forum threads by subforum.
- At build time, `tools/add_fansite_links.py` adds an **[archived copy]** link after each mirrored site on `/news/fansites.php` and its old versions.
- Fan-site pages get their own disclaimer banner. It says that the page is a copy of an independent fan site.
- `MISSING.md` lists the downloads that the fan sites linked but the Wayback Machine never captured, and the six sites with nothing to recover.
- To update the mirror, do `python3 tools/recover_fansites.py --refresh-cdx`. To make `static/fansites/` again from the saved captures, without the network, do `python3 tools/recover_fansites.py --only publish`.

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
4. `tools/add_fansite_links.py` adds the **[archived copy]** links to the fan site page.
5. `tools/gen_sitemap.py` makes `sitemap.xml` and `robots.txt`.
6. `tools/add_seo.py` adds the description, canonical URL, Open Graph and JSON-LD tags to each page.
7. `tools/add_banner.py` adds the disclaimer banner to each page.
8. `tools/linkcheck.py` checks all links. The build stops if a link is broken and `tools/known_missing.txt` does not list it.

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
| `tools/fansites_raw/`, `tools/cdx/fansites/` | Raw fan-site captures and their CDX index, used to make `static/fansites/` |
| `manifest.json`, `forum_manifest.json`, `extras_manifest.json`, `fansites_manifest.json` | Source of each recovered file: original URL, capture time, SHA-256 |
| `MISSING.md`, `tools/known_missing.txt` | Content that we could not recover |

## Tools

| Tool | Function |
| --- | --- |
| `archive_download.py` | Downloads site pages, images and files. Refreshes the CDX cache (`--refresh-cdx`). |
| `recover_forum.py` | Downloads all forum thread and listing captures. Makes `data/bbs/`. |
| `exchange_recover.py` | Downloads Exchange and Teleport pages. Makes `data/exchange/`. |
| `exchange_normalize.py` | Repairs Exchange links. Writes the `results.php` shim pages. |
| `recover_extras.py` | Downloads forum profiles, the forum search form, the 2001 site and all page versions. Makes `data/versions.json`. |
| `recover_fansites.py` | Downloads the fan sites and makes `static/fansites/`, `fansites_manifest.json` and the fan-site part of `MISSING.md`. |
| `build_bbs.py` | Makes the forum Hugo pages from `data/bbs/`. |
| `build_pages.py` | Makes the static Hugo pages from the raw captures. |
| `gen_redirects.py` | Makes `_redirects`, `_headers` and the forum and download shim pages. |
| `normalize_charset.py`, `add_versions.py`, `add_fansite_links.py`, `gen_sitemap.py`, `add_seo.py`, `add_banner.py`, `linkcheck.py` | Build steps (see [Build](#build)). |
