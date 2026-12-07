# SimGolf Archive

This repository is an unofficial copy of **simgolf.ea.com**. That was the website for *Sid Meier's SimGolf* (Maxis/EA, 2002). We rebuilt it from Internet Archive (Wayback Machine) captures.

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

## Deploy to Cloudflare Pages

1. In Cloudflare, go to **Workers & Pages > Create > Pages > Connect to Git**.
2. Select the repository `austinpilz/SimGolfWebsite`.
3. Enter these settings:

   | Setting | Value |
   | --- | --- |
   | Production branch | `master` |
   | Framework preset | `None` |
   | Build command | `bash tools/build.sh` |
   | Build output directory | `public` |
   | Root directory | (empty) |
   | Environment variable | `HUGO_VERSION` = `0.131.0` |
   | Environment variable | `SITE_URL` = `https://golf.pilzbros.com` |

4. Set the two environment variables for **Production** and **Preview**.
5. Save and deploy.
6. Open **Custom domains**. Add `golf.pilzbros.com`.
7. After the first deploy, submit `https://golf.pilzbros.com/sitemap.xml` to Google Search Console and Bing Webmaster Tools.

These files in `static/` control Cloudflare Pages:

- `_headers` sends `.php` pages as HTML.
- `_redirects` and the `.php` shim pages send old URLs to the new paths.
- `404.html` is the original Maxis "Page Not Found" page. Without it, Cloudflare sends the home page for each unknown URL.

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

## Recovery rules

- The tools download the original bytes with the Wayback `id_` URL. This URL does not add the Wayback toolbar.
- For each URL, the tools use the HTTP 200 capture nearest to 2002-06-01. The forum tool keeps all captures.
- The tools remove the AOL advertisement code from the pages.
- The tools check each file type before they save the file. A login page or error page cannot replace content.
- The manifests record the source of each file.
- Files larger than 25 MiB go into `media/`, not `static/`. Cloudflare Pages does not deploy files larger than 25 MiB. The 41 MB demo is at `media/dloads/SimGolfDemo.exe`. On the site, `_redirects` sends the demo link to the Wayback Machine copy.

## Update the archive

Do these steps to get new captures from the Wayback Machine:

1. Refresh the CDX cache:

   ```bash
   cd tools && python3 -c "import archive_download as ad; ad.refresh_cdx()" && cd ..
   ```

2. Download only the missing files:

   ```bash
   python3 tools/archive_download.py --missing-only
   python3 tools/exchange_recover.py --missing-only
   python3 tools/recover_forum.py
   python3 tools/recover_extras.py
   ```

3. Make the forum pages again:

   ```bash
   python3 tools/build_bbs.py
   ```

4. Repair the Exchange links:

   ```bash
   hugo && python3 tools/exchange_normalize.py
   ```

5. Build and check the site:

   ```bash
   bash tools/build.sh
   ```

6. Commit the changes.

> **NOTE:** The Wayback Machine often limits the request rate. The tools retry automatically. If a run stops, start it again. The tools do not download a file two times.
