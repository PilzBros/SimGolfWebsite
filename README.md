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

The scaffold + asset mirror (PIL-64), the forum recovery (PIL-65), and the
Exchange/Teleport course archive (PIL-66) are in place. Hugo-native templating
(PIL-67), SEO, and redirects are tracked as separate work under the parent
reconstruction ([PIL-63](/PIL/issues/PIL-63)).

## Layout

```
simgolf-archive/
  hugo.toml              # site config (local baseURL; serves static/ verbatim)
  static/                # the recovered 2002 site — raw HTML + assets, at original paths
  tools/
    archive_download.py  # core Wayback downloader — site pages/assets/files (PIL-64)
    recover_forum.py     # forum (bbs) thread recovery (PIL-65)
    exchange_recover.py  # Exchange + Teleport course/story recovery (PIL-66)
    cdx/                  # cached CDX index from Wayback (provenance)
    *.log                 # last run's output per tool
    forum_raw/           # raw bbs HTML, every threadID×startRow×snapshot (PIL-65 source bytes)
  data/
    exchange/            # structured course + story records for the Hugo templates (PIL-67)
    bbs/                 # structured forum threads + index for the BBS template (PIL-65 -> PIL-67)
  manifest.json          # provenance for every recovered site file (origin + capture + sha256)
  forum_manifest.json    # provenance for every recovered bbs capture (origin + capture + sha256)
  MISSING.md             # anything in scope that had a capture but couldn't be recovered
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

## Exchange + Teleport recovery (PIL-66)

The user-built course **Exchange** and the **Teleport** sharing flow were the
second pillar of the community after the forums — players uploaded courses and
short "stories", browsed them by genre and rating, and downloaded them into the
game. `tools/exchange_recover.py` recovers that content on top of the PIL-64
primitives (same raw `id_` fetch, cruft stripping, validation, and sha256
provenance).

```bash
python3 tools/exchange_recover.py                 # recover everything in scope
python3 tools/exchange_recover.py --only details  # details | listings | shots | teleport
python3 tools/exchange_recover.py --limit 20      # cap downloads (smoke test)
python3 tools/exchange_recover.py --parse-only    # re-parse on-disk HTML -> data/exchange/*.json
```

**Dynamic URLs are flattened to stable static paths**, so the mirror has clean,
citable URLs instead of query strings:

| Original (dynamic)                                          | Flattened (static)                        |
| ----------------------------------------------------------- | ----------------------------------------- |
| `/exchange/courses/detail/index.php?sg_course_id=489`       | `exchange/courses/detail/489.html`        |
| `/exchange/courses/results.php?resultOrderBy=CASH&...=desc` | `exchange/courses/browse/cash-desc.html`  |
| `/exchange/stories/results.php?genre=C&...`                 | `exchange/stories/browse/genreC-...html`  |
| `/exchange/{courses,stories}/search.php`                    | `exchange/{courses,stories}/search.html`  |

Inside the recovered listing pages, the `detail/index.php?sg_course_id=N` links
are rewritten to the flattened `detail/N.html` paths so navigation works in the
static mirror. Screenshots and the Teleport structural pages keep their original
paths.

**Structured data for Hugo (PIL-67).** Each course detail page is parsed into a
record in `data/exchange/courses.json` — name, author, course type, holes/par/
yards, in-game cash, fun & skill ratings, imagination, downloads, star rating,
description, the `/sg_exchange` screenshot it references, and the in-game file
size. Stories have **no** standalone detail page on the site, so their names and
authors are parsed from the surviving listing rows into
`data/exchange/stories.json`. The Hugo templates consume these to render a clean,
paginated browse without touching the recovered HTML.

**Course screenshots** under `/sg_exchange/` (thumbnail + full JPEGs) are
self-hosted in the repo with provenance in `manifest.json`.

**What could not be recovered** is in `MISSING.md`: the actual course `.cse` and
story files were behind an EA/Maxis **login wall** (`/teleport/.../dl_start.php`),
so Wayback only ever captured the login form, never the gated payload. Those
login walls, the rate-a-course popups, and the search forms are byte-identical
across every id/query, so one representative of each is kept and the duplicates
(1,500+ captures) are intentionally not re-fetched — the count is recorded so the
omission is honest, not silent.

## Forum (BBS) recovery (PIL-65)

The BBS at `/bbs` was the community's own memory, and it's the part of a dead
site that rots first. `tools/recover_forum.py` recovers it at maximum depth on
top of the same PIL-64 primitives (raw `id_` fetch, cruft stripping, validation,
sha256 provenance).

```bash
python3 tools/recover_forum.py                 # full run: fetch + parse + emit
python3 tools/recover_forum.py --refresh-cdx   # re-pull /bbs + /chatbbs CDX (no collapse) first
python3 tools/recover_forum.py --only threads  # threads | listings | chat
python3 tools/recover_forum.py --no-fetch      # re-parse on-disk HTML -> data/bbs/*.json
python3 tools/recover_forum.py --limit 20      # cap fetches (smoke test)
```

The board is EA-custom phpBB-style: a thread lives at
`bbs/messages.php?threadID=<hex>&directoryID=<category>&startRow=<n>`, where
`startRow` paginates replies 25 at a time. The tool:

- **Enumerates every capture, every timestamp.** It reads the cached domain CDX
  (pulled with `matchType=domain` and *no* `collapse`, so it already holds every
  snapshot of every host variant — `simgolf.ea.com`, `www.`, and `:80`), and
  fetches the raw `id_` bytes for **every `(threadID, startRow, timestamp)`**.
- **Parses each capture into structured posts.** Every post is anchored by a
  stable 32-hex id; the tool extracts author (+ profile id), date, subject, and
  body HTML, and reads the thread tree for reply order.
- **Diffs across snapshots to recover deletions.** For each thread it takes the
  **union** of every post id ever seen. A post that appears on a `startRow` page
  in an earlier capture but is gone from a later capture of that same page is
  flagged `likely_deleted` with the date it vanished; a post whose body text
  changed between captures is flagged `edited` and **every** version is kept.
  Nothing is silently dropped.
- **Records what was referenced but never captured.** threadIDs linked from
  captured listing/thread pages that have no `messages.php` capture of their own
  are listed in `MISSING.md` (in an idempotent `<!-- forum-missing -->` block).

**Structured data for Hugo (PIL-67).** Each thread becomes
`data/bbs/threads/<threadID>.json` — category, title, every post (with
`likely_deleted` / `edited` flags, prior versions, and `first_seen` /
`last_seen` capture timestamps), and the source Wayback capture URL per post.
`data/bbs/index.json` is the category-grouped thread index with per-thread post /
deleted / edited counts. The BBS template consumes these without touching the
recovered HTML.

**`/chatbbs`** is the separate chat board. Wayback only ever captured its
landing/index pages (no `messages.php`), so there is no archived chat thread
content to recover — recorded honestly in `MISSING.md` rather than papered over.

**What the recovery produced.** 225 thread captures across 153 unique threadIDs
(4 categories — *SimGolf Clubhouse*, *Course Designers Corner*, *Story Room*,
*Help*) yielding **503 posts**, plus 143 listing and 82 chat-landing captures —
450 raw BBS pages in all, every one with sha256 provenance in
`forum_manifest.json`. The cross-snapshot diff ran over the 52 thread-pages that
Wayback captured at more than one timestamp and found **0 deleted posts and 3
edits** (each edit's prior version preserved in the thread JSON). That low number
is itself the finding, not a gap: nearly every thread capture dates from
2006–2007, by which point the board was **read-only** (the listing pages say so —
"User in read-only mode"), so the forum was frozen and almost nothing changed
between snapshots. **369** threadIDs are referenced by captured pages but were
never themselves captured by Wayback; they're listed in `MISSING.md` so the loss
is explicit.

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
