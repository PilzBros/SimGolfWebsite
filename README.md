# simgolf-archive

A private, local reconstruction of **simgolf.ea.com** — Maxis/EA's website for
*Sid Meier's SimGolf* (shipped January 2002) — rebuilt from the Wayback Machine
as a static Hugo site.

> **Local only.** This repo is not deployed and must not be pushed to GitHub.
> It is a historical reconstruction and is not affiliated with EA or Maxis.

_Updated 2026-06-16._

## What this is

The original site is dead. This repo rebuilds it from the **raw bytes** the 2002
visitor saw, pulled from the Internet Archive's Wayback Machine. The recovered
HTML and assets live under `static/`, which Hugo serves verbatim — so
`hugo server` renders the period site with its original layout, rollover GIFs,
and working internal navigation.

This is the scaffold + asset-mirror layer (issue PIL-64). Forum recovery,
the Exchange/Teleport course archives, Hugo-native templating, SEO, and
redirects are tracked as separate work under the parent reconstruction.

## Layout

```
simgolf-archive/
  hugo.toml              # site config (local baseURL; serves static/ verbatim)
  static/                # the recovered 2002 site — raw HTML + assets, at original paths
  tools/
    archive_download.py  # the re-runnable Wayback downloader (stdlib only)
    cdx/                  # cached CDX index from Wayback (provenance)
    download.log          # last run's output
  manifest.json          # provenance for every recovered file (origin + capture + sha256)
  MISSING.md             # anything in scope that had a capture but failed to recover
  _r2_staging/           # gitignored: large media bound for the files. R2 subdomain
```

## Running the downloader

```bash
python3 tools/archive_download.py                 # mirror everything in scope
python3 tools/archive_download.py --only pages     # just the HTML pages
python3 tools/archive_download.py --only assets    # just GIF/JPEG/CSS/JS
python3 tools/archive_download.py --only files     # just .zip/.exe/.cse/.pro
python3 tools/archive_download.py --refresh-cdx    # re-pull the CDX index first
python3 tools/archive_download.py --limit 10       # cap downloads (smoke test)
```

It is **idempotent**: a file already on disk whose capture timestamp matches the
manifest is left alone, so re-runs only fetch what's missing. Safe to Ctrl-C and
resume.

## How recovery works (and why it's done this way)

- **Raw bytes, not toolbar HTML.** Every file is fetched through the Wayback
  `id_` modifier (`/web/<timestamp>id_/<url>`), which returns the original
  response with no Internet Archive toolbar or link rewriting injected. That's
  what keeps relative links intact.
- **Closest-to-2002 capture.** SimGolf is a 2002 game, so for each URL the
  downloader picks the HTTP-200 capture nearest `2002-06-01`. A few assets only
  survive from later crawls; those are taken as-is.
- **Cruft stripped.** EA embedded AOL ad includes site-wide
  (`ads.web.aol.com/.../adsWrapper.js`, `adsEnd.js`). Those tags are removed from
  recovered HTML so the archived page doesn't fire dead ad requests.
- **Everything is validated.** Each saved file is checked by magic bytes (GIF /
  JPEG / PNG / ZIP / EXE) or content sniff (HTML / CSS / JS / course data) so a
  redirect stub or Wayback error page can't sneak in claiming to be content.
- **Provenance is recorded.** `manifest.json` records, per file, the original
  URL, the exact Wayback capture URL, the capture timestamp, mimetype, byte size,
  and sha256.

## Storage decision (repo vs R2)

Small/numerous assets are committed in the repo. The downloadable files under
`/dloads` and `/downloads` were size-checked against the CDX index:

| File(s)                                    | Size        | Storage         |
| ------------------------------------------ | ----------- | --------------- |
| 5 ZIPs (Fansite Kit, 3× SquidSlide, Sims Theme) | 230 KB – 1.4 MB | committed in repo |
| Course/profile files (`.cse`, `.pro`)      | 6 – 15 KB   | committed in repo |
| Patches v101/v102/v103 `.exe`, GolfStoryViewer `.exe` | 1.6 – 4.2 MB | committed in repo |
| **SimGolfDemo.exe**                        | **41 MB**   | **R2-pending** — recorded in manifest, staged in `_r2_staging/`, not committed |

The commit threshold is 8 MB (`COMMIT_MAX` in `archive_download.py`). Only the
41 MB demo crosses it; it is destined for a `files.` R2 subdomain via the
media-URL helper when the site is wired for hosting (later work). Its provenance
is in `manifest.json` regardless.

## FAQ

**Why Hugo if the pages are raw HTML?** The faithful 2002 skin (Option A of the
approved plan) means the recovered HTML *is* the look. Hugo serves `static/`
untouched today; the Hugo-native templating pass comes later without changing
the URLs people would cite.

**Why are some pages `.php`?** That's how EA served them in 2002. The filenames
are preserved exactly so internal links keep resolving. They're static HTML
snapshots now — the `.php` is historical, not executed.

**Where did the CDX index come from?** `tools/cdx/simgolf_domain_cdx.json` is the
full Wayback capture list for the domain (19,625 captures). Re-pull it with
`--refresh-cdx`.
