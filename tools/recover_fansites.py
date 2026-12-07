#!/usr/bin/env python3
"""
recover_fansites.py — mirror the SimGolf fan sites that simgolf.ea.com linked to.

WHY: /news/fansites.php ("SimGolf Ships") lists 12 independent fan sites across
its archived versions. Their
Wayback captures hold community content that the official site never had:
user-built courses (.cse), custom pros (.pro), mods, story packs, a large
independent forum (ezboard), course ratings and halls of fame. Six of the
sites have content worth keeping; the rest have nothing usable (see MISSING.md).

Sites mirrored (all under static/fansites/<key>/):

  backswing     Backswing - A SimGolf Fan Site   jztemple.tripod.com/backswing/
  simgolfer-uk  Sim Golf Unofficial UK Fansite    www.simgolfer.co.uk/
  simgolf-stuff SimGolf Stuff                     simgolf.stuff.co.za/
  ezboard       Sim Golf discussion board         pub31.ezboard.com/bsimgolf
  sg-zomi       SG.zomi.net (SimGolf section)     sg.zomi.net/simgolf/
  supercrazysim The Super Crazy Sim (SimGolf bits only)  proadam.b0x.com/

Pipeline (each stage is re-runnable):

  cdx      Pull every capture for each site's URL prefixes into
           tools/cdx/fansites/<key>.json (paged, so nothing is capped).
  fetch    For each URL keep the NEWEST HTTP-200 capture inside the site's
           active years (later captures are a different owner or a host's
           parking page). Fetch it raw (`id_`), validate it by type, and keep the
           bytes in tools/fansites_raw/<key>/ so publishing never needs the
           network again. If the newest capture fails validation, older ones are
           tried. Already-fetched captures are not re-fetched.
  publish  Write static/fansites/: binaries byte-for-byte, pages with their
           links rewritten. A link to a mirrored URL (on any fan site) becomes a
           local path; a link to a page or file on the same fan site that was
           never mirrored goes to the Wayback Machine; other links are left as
           written. Also writes /fansites/ (the landing page), the ezboard
           thread directory, fansites_manifest.json and the fansites block of
           MISSING.md.

Every published file is recorded in fansites_manifest.json with its original
URL, Wayback URL, capture timestamp and sha256 of the raw capture.

Stdlib only.

Usage:
  python3 tools/recover_fansites.py                 # cdx (if not cached) + fetch + publish
  python3 tools/recover_fansites.py --refresh-cdx   # re-pull the CDX first
  python3 tools/recover_fansites.py --only publish  # offline: rebuild static/fansites/
  python3 tools/recover_fansites.py --site ezboard --workers 3
"""
import argparse
import datetime
import hashlib
import html
import json
import os
import posixpath
import re
import shutil
import sys
import threading
import time
import urllib.error
import urllib.parse
import urllib.request
from concurrent.futures import ThreadPoolExecutor

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, HERE)
import archive_download as ad  # noqa: E402  (shared fetch / validate)

REPO = ad.REPO
STATIC = ad.STATIC
OUT_ROOT = os.path.join(STATIC, "fansites")
RAW_ROOT = os.path.join(HERE, "fansites_raw")
CDX_DIR = os.path.join(HERE, "cdx", "fansites")
MANIFEST = os.path.join(REPO, "fansites_manifest.json")
MISSING = ad.MISSING
MISS_START = "<!-- fansites-missing:start -->"
MISS_END = "<!-- fansites-missing:end -->"

WAYBACK = "https://web.archive.org/web/"
PAGE_EXTS = (".htm", ".html", ".shtml", ".asp", ".php", ".cgi")
BIN_EXTS = (".zip", ".exe", ".cse", ".pro", ".txt")
IMG_EXTS = (".gif", ".jpg", ".jpeg", ".png", ".bmp")
ASSET_EXTS = IMG_EXTS + (".css", ".js")


def _ezboard_keep(path, query):
    """ezboard: keep pages with forum content; drop the action screens
    (reply / subscribe / email-a-friend / next-prev redirects / stats)."""
    leaf = path.rsplit("/", 1)[-1].lower()
    if leaf in ("bsimgolf", "bsimgolf.html"):
        return True
    if re.fullmatch(r"fsimgolffrm\d+", leaf):
        return True
    if re.fullmatch(r"fsimgolffrm\d+\.(showmessage|showmessagerange)", leaf):
        return "topicid=" in query.lower()
    if leaf == "bsimgolf.showlocaluserpublicprofile":
        return "login=" in query.lower()
    return False


def _crazysim_keep(path, query):
    p = path.lower()
    return p in ("/about_simgolf.html", "/about_simgolf.htm") or \
        p.startswith("/downloads/simgolf/")


def _zomi_keep(path, query):
    """sg.zomi.net: only the SimGolf section (and the 2002 home page). From 2005
    the domain was taken over by an unrelated spam site."""
    return path == "/" or path.lower().startswith("/simgolf/")


# key -> config. `prefixes` are CDX prefix queries; `root` is the URL prefix that
# maps to static/fansites/<key>/; `last` is the last capture year we trust.
SITES = {
    "backswing": {
        "name": "Backswing - A SimGolf Fan Site",
        "listed": "http://jztemple.tripod.com/backswing/",
        "prefixes": ["jztemple.tripod.com/backswing/"],
        "hosts": {"jztemple.tripod.com"},
        "root": "/backswing/",
        "first": "2001", "last": "2021", "prefer_until": "2008",
        "entry": "index.html",
        "blurb": "John Temple's fan site (Tripod, 2002&ndash;2007): cheats, tips, "
                 "hints, and a download library of community courses, pros, "
                 "mods and story packs.",
    },
    "simgolfer-uk": {
        "name": "Sid Meier's Sim Golf Unofficial UK Fansite (SimGolfer UK)",
        "listed": "http://www.simgolfer.co.uk/",
        "prefixes": ["simgolfer.co.uk/"],
        "hosts": {"simgolfer.co.uk", "www.simgolfer.co.uk"},
        "root": "/",
        "first": "2001", "last": "2004",
        "entry": "index.html",
        "blurb": "The UK fan site (2002&ndash;2003): a course catalogue with "
                 "player ratings for several hundred community courses, player and "
                 "course halls of fame, and pro head graphics. The course files "
                 "themselves were not archived.",
    },
    "simgolf-stuff": {
        "name": "SimGolf Stuff",
        "listed": "http://simgolf.stuff.co.za/",
        "prefixes": ["simgolf.stuff.co.za/"],
        "hosts": {"simgolf.stuff.co.za"},
        "root": "/",
        "first": "2001", "last": "2003",
        "entry": "index.html",
        "blurb": "A South African fan site (2002): news, FAQ, a download "
                 "catalogue and six custom pro files.",
    },
    "ezboard": {
        "name": "Sid Meier's Sim Golf discussion board (ezboard)",
        "listed": "http://pub31.ezboard.com/bsimgolf",
        "prefixes": ["pub31.ezboard.com/bsimgolf", "pub31.ezboard.com/fsimgolf"],
        "hosts": {"pub31.ezboard.com"},
        "root": "/",
        "first": "2001", "last": "2004",
        "keep": _ezboard_keep,
        "entry": "threads.html",
        "blurb": "The largest independent SimGolf forum (2002&ndash;2004), hosted "
                 "on ezboard. Archived threads from its subforums, the forum "
                 "index pages and member profiles.",
    },
    "sg-zomi": {
        "name": "SG.zomi.net",
        "listed": "http://sg.zomi.net",
        "prefixes": ["sg.zomi.net/"],
        "hosts": {"sg.zomi.net"},
        "root": "/",
        "first": "2001", "last": "2004",
        "keep": _zomi_keep,
        "entry": "simgolf/index.html",
        "blurb": "A small fan site (2002&ndash;2004) with course lists, a "
                 "character guide and pro head pages. No downloads were captured. "
                 "The domain later passed to an unrelated site, which is not mirrored.",
    },
    "supercrazysim": {
        "name": "The Super Crazy Sim (SimGolf downloads)",
        "listed": "http://proadam.b0x.com/index.htm",
        "prefixes": ["proadam.b0x.com/"],
        "hosts": {"proadam.b0x.com"},
        "root": "/",
        "first": "2001", "last": "2003",
        "keep": _crazysim_keep,
        "entry": "about_simgolf.html",
        "blurb": "Mostly a site for <i>The Sims</i>. Only its SimGolf page and its "
                 "two SimGolf downloads are mirrored: the Firaxis theme pack and "
                 "a Phoenix Open course installer.",
    },
}
# Fan sites from the listing with nothing recoverable (documented in MISSING.md).
UNRECOVERED = [
    ("Lan Party Manager", "http://www.lanpartymanager.com/categories.php?op=newindex&catid=1",
     "A general LAN-party site. Only rating pages for the SimGolf 1.02/1.03 patches "
     "were captured; the patch files were not."),
    ("Korean SimGolf Fansite", "http://cafe40.daum.net/PlanetSimGolf",
     "One capture, not HTTP 200. Never archived."),
    ("Sid Meier's Sim Golf Shop", "http://www.24hrsimshop.com/simgolfshop/",
     "Six catalogue pages were captured (Feb 2002); none of the files they offer."),
    ("Sim Network Gaming", "http://sngaming.com/games/simgolf/",
     "One capture, not HTTP 200. Never archived."),
    ("The 19th Hole", "http://the19thhole.gamesite.at/",
     "The captured page is a frameset whose content host "
     "(cox-internet.com/candk/sgw/) returned 404 on its only capture."),
    ("SimGolf.7P.com", "http://www.simgolf.7p.com/",
     "A handful of pages and the free host's banners; no downloads."),
]

lock = threading.Lock()


# --------------------------------------------------------------------------- #
# URL identity and local paths
# --------------------------------------------------------------------------- #
def norm_host(host):
    host = (host or "").lower().split(":", 1)[0]
    return host[4:] if host.startswith("www.") else host


def url_key(url):
    """Identity of a URL: host (no www, no port) + path + query, lower-cased.
    Fan sites ran on case-insensitive servers (IIS, Tripod), and links often
    differ in case from the captured URL."""
    p = urllib.parse.urlsplit(url)
    path = urllib.parse.unquote(p.path or "/")
    key = norm_host(p.netloc) + path
    if p.query:
        key += "?" + urllib.parse.unquote(p.query)
    return key.lower()


SAFE_RE = re.compile(r"[^A-Za-z0-9._-]+")


def safe(part):
    return SAFE_RE.sub("_", part).strip("_") or "_"


def is_page(path, mime):
    base = path.rsplit("/", 1)[-1].lower()
    if path.endswith("/"):
        return True
    ext = posixpath.splitext(base)[1]
    if ext in PAGE_EXTS:
        return True
    if ext in BIN_EXTS + ASSET_EXTS:
        return False
    return mime == "text/html"


def local_rel(site, url, mime):
    """static/fansites/<site>/... path for a captured URL (POSIX, relative)."""
    cfg = SITES[site]
    p = urllib.parse.urlsplit(url)
    path = urllib.parse.unquote(p.path or "/")
    root = cfg["root"]
    rel = path[len(root):] if path.lower().startswith(root.lower()) else path.lstrip("/")
    segs = [safe(s) for s in rel.split("/")]
    page = is_page(path, mime)
    if page:
        if not rel or rel.endswith("/"):
            segs[-1] = "index"
        else:
            stem, ext = posixpath.splitext(segs[-1])
            if ext.lower() in PAGE_EXTS:
                segs[-1] = stem
        if p.query:
            segs[-1] += "_" + safe(urllib.parse.unquote(p.query).replace("=", "-"))
        segs[-1] += ".html"
    elif p.query:
        stem, ext = posixpath.splitext(segs[-1])
        segs[-1] = stem + "_" + safe(p.query) + ext
    return site + "/" + "/".join(segs)


# --------------------------------------------------------------------------- #
# CDX
# --------------------------------------------------------------------------- #
def cdx_path(site):
    return os.path.join(CDX_DIR, site + ".json")


def refresh_cdx(site):
    rows = {}
    for prefix in SITES[site]["prefixes"]:
        base = "http://web.archive.org/cdx/search/cdx?" + urllib.parse.urlencode(
            {"url": prefix, "matchType": "prefix"})
        pages = int(ad._cdx_get(base + "&showNumPages=true").strip() or 1)
        for page in range(pages):
            text = ad._cdx_get(
                base + "&fl=original,timestamp,statuscode,mimetype,length,digest&page=%d" % page)
            for line in text.splitlines():
                row = line.split(" ")
                if len(row) == 6:
                    rows[(row[0], row[1])] = row
            time.sleep(1)
    out = [["original", "timestamp", "statuscode", "mimetype", "length", "digest"]]
    out.extend(sorted(rows.values(), key=lambda r: (r[0], r[1])))
    os.makedirs(CDX_DIR, exist_ok=True)
    with open(cdx_path(site), "w") as f:
        f.write("[" + ",\n".join(json.dumps(r, separators=(",", ":")) for r in out) + "]\n")
    print("  cdx %-14s %6d captures" % (site, len(rows)))


def candidates(site):
    """{url_key: [rows newest-first]} — HTTP-200 captures in the site's years."""
    cfg = SITES[site]
    keep = cfg.get("keep")
    out = {}
    for o, ts, st, mime, ln, dig in json.load(open(cdx_path(site)))[1:]:
        if st != "200" or not (cfg["first"] <= ts[:4] <= cfg["last"]):
            continue
        p = urllib.parse.urlsplit(o)
        if norm_host(p.netloc) not in {norm_host(h) for h in cfg["hosts"]}:
            continue
        path = urllib.parse.unquote(p.path or "/")
        if keep and not keep(path, p.query):
            continue
        if path.lower().endswith("robots.txt") or "utm_" in p.query.lower():
            continue  # robots.txt; tracking-tagged duplicates of a page
        out.setdefault(url_key(o), []).append((ts, o, mime, dig))
    pref = cfg.get("prefer_until", cfg["last"])
    for key, rows in out.items():
        # Newest capture inside the preferred years first; captures after that
        # (oldest first) only as a fallback for URLs never captured earlier.
        early = sorted((r for r in rows if r[0][:4] <= pref), reverse=True)
        late = sorted(r for r in rows if r[0][:4] > pref)
        out[key] = early + late
    return out


# --------------------------------------------------------------------------- #
# fetch
# --------------------------------------------------------------------------- #
ERROR_MARKERS = (b"<title>404", b"page not found", b"file not found",
                 b"the page cannot be found", b"hosting by", b"this domain")


def validate(url, mime, data):
    path = urllib.parse.urlsplit(url).path
    if is_page(path, mime):
        ok, why = ad.valid("page", "x.html", data)
        if ok and len(data) < 400 and b"refresh" in data[:400].lower():
            return False, "meta-refresh stub"
        return ok, why
    low = path.lower()
    if low.endswith(".pro"):
        return (len(data) > 1000 and b"<html" not in data[:512].lower()), "pro-binary"
    if low.endswith(".txt"):
        return (b"<html" not in data[:512].lower()), "text-notstub"
    return ad.valid("file", low, data)


# One polite gate for all workers. The Wayback Machine answers bursts by refusing
# connections from the client IP for minutes at a time; per-request retries just
# burn through that window. So every request waits for MIN_GAP since the last
# one, and a refusal pauses ALL workers for BLOCK_PAUSE.
MIN_GAP = 4.0   # ~15 requests/minute, Wayback's documented polite rate
BLOCK_PAUSE = 180
_gate = {"next": 0.0}
_gate_lock = threading.Lock()


def _wait_turn():
    while True:
        with _gate_lock:
            now = time.time()
            if now >= _gate["next"]:
                _gate["next"] = now + MIN_GAP
                return
            delay = _gate["next"] - now
        time.sleep(min(delay, 5))


def polite_fetch(ts, original, tries=10):
    raw_url = "%s%sid_/%s" % (WAYBACK, ts, original)
    last = None
    for _ in range(tries):
        _wait_turn()
        req = urllib.request.Request(raw_url, headers={"User-Agent": ad.UA})
        try:
            with urllib.request.urlopen(req, timeout=90) as r:
                return r.read()
        except urllib.error.HTTPError as e:
            if e.code in (403, 404, 410):
                raise
            last = e
            pause = BLOCK_PAUSE if e.code == 429 else 20
        except Exception as e:  # noqa: BLE001  refused / reset / timeout
            last = e
            pause = BLOCK_PAUSE if "refused" in str(e).lower() else 20
        with _gate_lock:
            _gate["next"] = max(_gate["next"], time.time() + pause)
        print("    wayback: %s; pausing %ds" % (last, pause), flush=True)
    raise last


def raw_path(site, ts, url):
    h = hashlib.sha1(url.encode("utf-8", "replace")).hexdigest()[:16]
    return os.path.join(RAW_ROOT, site, "%s_%s" % (ts, h))


def truncated(url, mime, data):
    """A page capture cut off mid-document (no closing body/html tag). Wayback
    holds some of these; an older complete capture is better."""
    if not is_page(urllib.parse.urlsplit(url).path, mime):
        return False
    tail = data[-3000:].lower()
    return b"</html" not in tail and b"</body" not in tail


def fetch_one(site, key, rows, state, log):
    """Fetch the newest valid, complete capture of one URL (a truncated one
    only if nothing complete exists). Records it in state[site]."""
    fallback = None
    for ts, orig, mime, dig in rows[:6]:
        rp = raw_path(site, ts, orig)
        if os.path.exists(rp):
            data = open(rp, "rb").read()
        else:
            try:
                data = polite_fetch(ts, orig)
            except Exception as e:  # noqa: BLE001
                log.append("%s %s %s fetch-failed %s" % (site, ts, orig, e))
                continue
        ok, why = validate(orig, mime, data)
        if not ok:
            log.append("%s %s %s invalid %s" % (site, ts, orig, why))
            continue
        if not os.path.exists(rp):
            os.makedirs(os.path.dirname(rp), exist_ok=True)
            with open(rp, "wb") as f:
                f.write(data)
        entry = {"ts": ts, "url": orig, "mime": mime,
                 "raw": os.path.relpath(rp, REPO),
                 "sha256": hashlib.sha256(data).hexdigest()}
        if truncated(orig, mime, data):
            log.append("%s %s %s truncated" % (site, ts, orig))
            entry["truncated"] = True
            fallback = fallback or entry
            continue
        with lock:
            state[site][key] = entry
        return
    if fallback:
        with lock:
            state[site][key] = fallback
        return
    with lock:
        state.setdefault("_failed", {})[site + " " + key] = rows[0][1]


def fetch_all(sites, workers):
    state = load_state()
    for site in sites:
        state.setdefault(site, {})
        cands = candidates(site)
        for key in [k for k in state[site] if k not in cands]:
            del state[site][key]   # no longer in scope (e.g. a tightened filter)
        todo = []
        for key, rows in cands.items():
            have = state[site].get(key)
            if have and not have.get("truncated") and os.path.exists(os.path.join(REPO, have["raw"])) \
                    and not truncated(have["url"], have["mime"], open(os.path.join(REPO, have["raw"]), "rb").read()) \
                    and have["ts"] in {r[0] for r in rows[:6]}:
                continue
            todo.append((key, rows))
        print("  fetch %-14s %4d urls, %4d to fetch" % (site, len(cands), len(todo)))
        log = []
        done = [0]

        def work(item):
            fetch_one(site, item[0], item[1], state, log)
            with lock:
                done[0] += 1
                if done[0] % 20 == 0:
                    print("    %d/%d" % (done[0], len(todo)), flush=True)
                    save_state(state)

        with ThreadPoolExecutor(max_workers=workers) as ex:
            list(ex.map(work, todo))
        save_state(state)
        for line in log:
            print("    " + line)
    failed = state.get("_failed", {})
    # a URL that later succeeded is not a failure
    for k in list(failed):
        s, key = k.split(" ", 1)
        if key in state.get(s, {}):
            del failed[k]
    save_state(state)


STATE_PATH = os.path.join(RAW_ROOT, "state.json")


def load_state():
    if os.path.exists(STATE_PATH):
        return json.load(open(STATE_PATH))
    return {}


def save_state(state):
    os.makedirs(RAW_ROOT, exist_ok=True)
    tmp = STATE_PATH + ".tmp"
    with open(tmp, "w") as f:
        json.dump(state, f, indent=1, sort_keys=True)
    os.replace(tmp, STATE_PATH)


# --------------------------------------------------------------------------- #
# publish
# --------------------------------------------------------------------------- #
ATTR_RE = re.compile(
    r"""(?P<pre>\b(?P<attr>href|src|action|background)\s*=\s*)"""
    r"""(?:"(?P<dq>[^"]*)"|'(?P<sq>[^']*)'|(?P<uq>[^\s>"']+))""",
    re.IGNORECASE)
BASE_RE = re.compile(rb"<base\b[^>]*>", re.IGNORECASE)
# Tripod / free-host ad and tracking injections (served by the host, not the author).
# Tripod/Lycos 2010s injection: toolbar + ad scripts between <body> and the
# footer-ad iframe. The author's page starts after it.
TRIPOD_2010S = re.compile(
    rb"(<body\b[^>]*>)(?:\s*<!--[^>]*-->)?(?=.*?id=[\"']tb_container).*?id=[\"']FooterAd[\"'].*?</iframe>(?:\s*<!--.*?-->)*\s*</div>\s*</div>\s*</div>",
    re.I | re.S)
AD_HOSTS = rb"(?:lycos\.com|tripod\.com/adm|tripod\.lycos|matchmaker\.com|lubid|yieldmanager|owneriq|google-analytics|doubleclick|adserver|_gaq|quantserve|scorecardresearch|exelator|lycos_ad)"
HOST_CRUFT = [
    # Any script / noscript block that loads or references an ad or tracker host.
    re.compile(rb"<img\b[^>]*" + AD_HOSTS + rb"[^>]*>", re.I),
    re.compile(rb"<script\b(?:(?!</script>).)*?" + AD_HOSTS + rb"(?:(?!</script>).)*</script\s*>", re.I | re.S),
    # Tripod/Lycos 2006-2008 header injection: hb.js ... ad iframe in <noscript>.
    re.compile(rb"<script[^>]*hb\.lycos\.com/hb\.js[^>]*>\s*</script>.*?Tripod Fallthrough.*?</noscript>", re.I | re.S),
    re.compile(rb"<script[^>]*>\s*(?:<!--//--><!\[CDATA\[//><!--)?\s*var cm_role.*?</script>", re.I | re.S),
    re.compile(rb"<script[^>]*src=[\"'][^\"']*(?:lycos\.com|tripod\.com/adm|tripod\.lycos|yieldmanager|ln\.lycos)[^\"']*[\"'][^>]*>\s*</script>", re.I | re.S),
    re.compile(rb"<noscript>(?:(?!</noscript>).)*?(?:tripod\.com/adm|yieldmanager|lycos)(?:(?!</noscript>).)*</noscript>", re.I | re.S),
    re.compile(rb"<!--\s*START OF (?:Tripod|Lycos)[^>]*-->.*?<!--\s*END OF (?:Tripod|Lycos)[^>]*-->", re.I | re.S),
    re.compile(rb"<script[^>]*(?:ads\.tripod|ad\.tripod|lycos\.com/ad|adserver|tripod\.com/adm|ad\.doubleclick)[^>]*>.*?</script>", re.I | re.S),
    re.compile(rb"<noscript>\s*<a[^>]*(?:ads\.tripod|adserver|doubleclick)[^>]*>.*?</noscript>", re.I | re.S),
]
TAG_RE = re.compile(r"<[A-Za-z][^>]*>")
SKIP_RE = re.compile(r"<script\b.*?</script\s*>|<!--.*?-->", re.I | re.S)
INERT = ("mailto:", "javascript:", "#", "data:", "about:", "news:", "ftp:", "irc:", "aim:")


class Index:
    """Global map url_key -> (site, local rel, ts) across all mirrored sites."""

    def __init__(self, state):
        self.by_key = {}
        self.site_hosts = {}
        for site, entries in state.items():
            if site.startswith("_") or site not in SITES:
                continue
            for key, e in entries.items():
                rel = local_rel(site, e["url"], e["mime"])
                self.by_key[key] = (site, rel, e)
                # Directory aliases: /dir and /dir/index.htm also mean /dir/.
                if key.endswith("/"):
                    for alias in ("index.htm", "index.html", "index.asp", "default.asp", "default.htm"):
                        self.by_key.setdefault(key + alias, (site, rel, e))
                else:
                    self.by_key.setdefault(key + "/", (site, rel, e))
            for h in SITES[site]["hosts"]:
                self.site_hosts.setdefault(norm_host(h), []).append(site)

    def lookup(self, absurl):
        k = url_key(absurl)
        hit = self.by_key.get(k)
        if hit:
            return hit
        # /dir/ when we only have /dir/index.htm
        if k.endswith("/"):
            for alias in ("index.htm", "index.html", "index.asp", "default.asp"):
                if k + alias in self.by_key:
                    return self.by_key[k + alias]
        return None

    def in_scope(self, absurl):
        """Is this URL on a mirrored fan site (inside its root)?"""
        p = urllib.parse.urlsplit(absurl)
        for site in self.site_hosts.get(norm_host(p.netloc), []):
            if urllib.parse.unquote(p.path or "/").lower().startswith(SITES[site]["root"].lower()):
                return site
        return None


def rewrite_page(data, site, entry, index, refs):
    data = BASE_RE.sub(b"", data)
    data = TRIPOD_2010S.sub(rb"\1", data, count=1)
    for pat in ad.CRUFT_PATTERNS + HOST_CRUFT:
        data = pat.sub(b"", data)
    text = data.decode("latin-1")   # byte-transparent; charset fixed at build
    base = entry["url"]
    ts = entry["ts"]

    def sub(m):
        attr = m.group("attr").lower()
        val = m.group("dq") if m.group("dq") is not None else (
            m.group("sq") if m.group("sq") is not None else m.group("uq"))
        raw = html.unescape(val).strip()
        if not raw or raw.lower().startswith(INERT):
            return m.group(0)
        raw = raw.replace("\\", "/")
        try:
            absurl = urllib.parse.urljoin(base, raw)
        except ValueError:
            return m.group(0)
        sp = urllib.parse.urlsplit(absurl)
        if sp.scheme not in ("http", "https"):
            return m.group(0)
        frag = sp.fragment
        nofrag = urllib.parse.urlunsplit((sp.scheme, sp.netloc, sp.path, sp.query, ""))
        hit = index.lookup(nofrag)
        if hit:
            new = "/fansites/" + hit[1] + ("#" + frag if frag else "")
        else:
            scope = index.in_scope(nofrag)
            if scope:
                path = urllib.parse.unquote(sp.path).lower()
                kind = "im_" if attr in ("src", "background") else ""
                new = WAYBACK + ts + kind + "/" + nofrag + ("#" + frag if frag else "")
                if attr == "href" and path.endswith(BIN_EXTS):
                    refs.append((site, nofrag, base))
            else:
                new = absurl
        return m.group("pre") + '"' + html.escape(new, quote=True) + '"'

    def tag(m):
        return ATTR_RE.sub(sub, m.group(0))

    # Rewrite attributes only inside real tags, never inside script bodies,
    # comments or text (JS like `x.src = "..."` must stay as written).
    out = []
    pos = 0
    for m in SKIP_RE.finditer(text):
        out.append(TAG_RE.sub(tag, text[pos:m.start()]))
        if m.group(0)[:4] == "<!--":
            out.append(m.group(0))
        else:
            open_end = m.group(0).find(">") + 1
            out.append(TAG_RE.sub(tag, m.group(0)[:open_end]) + m.group(0)[open_end:])
        pos = m.end()
    out.append(TAG_RE.sub(tag, text[pos:]))
    return "".join(out).encode("latin-1")


def title_of(data):
    m = re.search(rb"<title[^>]*>(.*?)</title>", data, re.I | re.S)
    if not m:
        return ""
    return re.sub(r"\s+", " ", html.unescape(m.group(1).decode("latin-1"))).strip()


def nice_ts(ts):
    return datetime.date(int(ts[:4]), int(ts[4:6]), int(ts[6:8])).strftime("%d %b %Y").lstrip("0")


PAGE_HEAD = """<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html><head><meta charset="utf-8"><title>{title}</title>
<link rel="stylesheet" href="/mainstyle.css">
<style>
body{{background:#FFFFFF;margin:8px;font-family:Arial,Helvetica,sans-serif;font-size:10pt}}
.fs{{width:764px;border-collapse:collapse;border:1px solid #004d24}}
.fs th{{background:#004d24;color:#fff;text-align:left;padding:4px 6px;font-size:9pt}}
.fs td{{background:#FFFEE6;padding:4px 6px;vertical-align:top;font-size:9pt;border-top:1px solid #d8d4a8}}
.fs a{{color:#1E5201}} h1{{font-size:14pt;color:#004d24;margin:6px 0}} h2{{font-size:11pt;color:#004d24;margin:14px 0 4px}}
.note{{width:764px;font-size:9pt;line-height:1.4}}
</style></head><body>
"""


def write_landing(index_stats, missing_counts):
    rows = []
    for site, cfg in SITES.items():
        st = index_stats.get(site, {})
        rows.append(
            "<tr><td><a href=\"/fansites/{site}/{entry}\"><b>{name}</b></a><br>"
            "<span style=\"color:#555\">{listed}</span></td><td>{blurb}</td>"
            "<td style=\"white-space:nowrap\">{pages} pages<br>{files} files<br>{imgs} images</td></tr>".format(
                site=site, entry=cfg["entry"], name=html.escape(cfg["name"]),
                listed=html.escape(cfg["listed"]), blurb=cfg["blurb"],
                pages=st.get("page", 0), files=st.get("file", 0), imgs=st.get("asset", 0)))
    lost = "".join(
        "<tr><td><b>{n}</b><br><span style=\"color:#555\">{u}</span></td><td colspan=2>{r}</td></tr>".format(
            n=html.escape(n), u=html.escape(u), r=html.escape(r)) for n, u, r in UNRECOVERED)
    body = PAGE_HEAD.format(title="SimGolf Fan Sites | Sid Meier's SimGolf Archive") + """
<h1>SimGolf fan sites</h1>
<p class="note">The official site's <a href="/news/fansites.php">fan site page</a> listed twelve
independent SimGolf sites across its versions. None of them are online any more. These copies were rebuilt from the
Internet Archive's Wayback Machine. Each mirrored page is the newest capture from the site's
active years. Links to pages or files that were never captured go to the Wayback Machine.
The fan sites were made by players, not by EA, Maxis or Firaxis.</p>
<h2>Mirrored sites</h2>
<table class="fs"><tr><th>Site</th><th>What survives</th><th>Mirrored</th></tr>
""" + "\n".join(rows) + """
</table>
<p class="note">Downloads that the fan sites offered but the Wayback Machine never captured
are listed in <code>MISSING.md</code> ({miss} files). The source URL, capture time and SHA-256
of every mirrored file are in <code>fansites_manifest.json</code>.</p>
<h2>Not recoverable</h2>
<table class="fs"><tr><th>Site</th><th colspan=2>Why</th></tr>
""".format(miss=missing_counts) + lost + """
</table>
</body></html>
"""
    path = os.path.join(OUT_ROOT, "index.html")
    with open(path, "w", encoding="utf-8") as f:
        f.write(body)


EZ_DATE_RE = re.compile(r"\((\d{1,2})/(\d{1,2})/(\d{2,4}) \d{1,2}:\d{2}(?::\d{2})?\s*[ap]m\)", re.I)
# Breadcrumb "SimGolf > <a href=...fsimgolffrmN>Forum name</a> > Topic": the first
# link to the subforum carries its name.
EZ_FORUM_LINK_RE = re.compile(r"fsimgolf(frm\d+)[\"']?[^>]*>\s*([^<]{2,80}?)\s*</a>", re.I)


def write_ez_directory(state, index):
    """Thread directory for the ezboard mirror, grouped by subforum."""
    threads = {}
    for key, e in state.get("ezboard", {}).items():
        m = re.search(r"fsimgolf(frm\d+)\.showmessage(range)?\?.*?topicid=(\d+)\.topic", key)
        if not m:
            continue
        frm, topic = m.group(1), int(m.group(3))
        data = open(os.path.join(REPO, e["raw"]), "rb").read()
        text = data.decode("latin-1")
        t = title_of(data)
        t = re.sub(r"\s*-\s*www\.ezboard\.com\s*$", "", t, flags=re.I)
        forum = ""
        for f_frm, f_name in EZ_FORUM_LINK_RE.findall(text):
            name = html.unescape(f_name).strip()
            if f_frm == frm and not re.search(r"next topic|new topic|^reply$|>>|<<|subscribe|e-?mail|print|search", name, re.I):
                forum = name
                break
        dates = []
        for mm, dd, yy in EZ_DATE_RE.findall(text):
            y = int(yy) + (2000 if len(yy) == 2 else 0)
            try:
                dates.append(datetime.date(y, int(mm), int(dd)))
            except ValueError:
                pass
        rel = local_rel("ezboard", e["url"], e["mime"])
        th = threads.setdefault((frm, topic), {"title": t, "forum": forum, "pages": [], "dates": [], "posts": 0})
        th["posts"] += len(dates)
        th["pages"].append((key, rel))
        th["dates"].extend(dates)
        if not th["forum"] and forum:
            th["forum"] = forum
        if len(t) > len(th["title"]) and "ezboard" not in t.lower():
            th["title"] = t
    forums = {}
    for (frm, topic), th in threads.items():
        forums.setdefault(frm, []).append((topic, th))
    names = {}
    for frm, items in forums.items():
        c = {}
        for _, th in items:
            if th["forum"]:
                c[th["forum"]] = c.get(th["forum"], 0) + 1
        names[frm] = max(c, key=c.get) if c else frm
    parts = []
    total_pages = 0
    for frm in sorted(forums, key=lambda f: int(f[3:])):
        items = sorted(forums[frm], key=lambda x: x[0])
        idx_hit = index.lookup("http://pub31.ezboard.com/fsimgolf" + frm)
        head = html.escape(names[frm])
        if idx_hit:
            head = "<a href=\"/fansites/%s\" style=\"color:#fff\">%s</a>" % (idx_hit[1], head)
        parts.append("<h2>%s (%d threads)</h2>" % (head, len(items)))
        parts.append("<table class=\"fs\"><tr><th>Thread</th><th>Posts</th><th>Dated</th><th>Archived pages</th></tr>")
        for topic, th in items:
            pages = sorted(th["pages"], key=lambda p: (("range" in p[0]), p[0]))
            total_pages += len(pages)
            main = pages[0][1]
            links = " ".join("<a href=\"/fansites/%s\">%d</a>" % (rel, i + 1) for i, (_, rel) in enumerate(pages))
            d = sorted(th["dates"])
            span = ""
            if d:
                span = d[0].strftime("%b %Y") if d[0].strftime("%b %Y") == d[-1].strftime("%b %Y") \
                    else "%s &ndash; %s" % (d[0].strftime("%b %Y"), d[-1].strftime("%b %Y"))
            parts.append("<tr><td><a href=\"/fansites/%s\">%s</a></td><td>%s</td><td style=\"white-space:nowrap\">%s</td><td>%s</td></tr>"
                         % (main, html.escape(th["title"] or "Topic %d" % topic), th["posts"] or "", span, links))
        parts.append("</table>")
    board = index.lookup("http://pub31.ezboard.com/bsimgolf")
    body = PAGE_HEAD.format(title="Sim Golf discussion board (ezboard) | SimGolf Fan Sites") + """
<p class="note"><a href="/fansites/">SimGolf fan sites</a> &gt; ezboard</p>
<h1>Sid Meier's Sim Golf discussion board (ezboard)</h1>
<p class="note">An independent SimGolf forum on ezboard (<code>pub31.ezboard.com/bsimgolf</code>),
active 2002&ndash;2004. This directory lists every thread the Wayback Machine captured: {n} threads,
{p} archived pages. Each thread page is the newest capture from 2002&ndash;2004, so a thread can be
missing replies posted after its capture, and some threads have only some of their pages.
{board}</p>
""".format(n=len(threads), p=total_pages,
           board=("The forum's own front page is <a href=\"/fansites/%s\">here</a>." % board[1]) if board else "") + \
        "\n".join(parts) + "\n</body></html>\n"
    os.makedirs(os.path.join(OUT_ROOT, "ezboard"), exist_ok=True)
    with open(os.path.join(OUT_ROOT, "ezboard", "threads.html"), "w", encoding="utf-8") as f:
        f.write(body)
    return len(threads), total_pages, sum(th["posts"] for th in threads.values())


def write_missing(refs, index):
    """Downloads linked from mirrored pages that Wayback never captured."""
    seen = {}
    for site, url, src in refs:
        if index.lookup(url):
            continue
        seen.setdefault((site, url_key(url)), (site, url, src))
    by_site = {}
    for site, url, src in seen.values():
        by_site.setdefault(site, []).append((url, src))
    lines = [MISS_START, "## Fan sites: downloads linked but never captured", "",
             "_Generated by recover_fansites.py_", "",
             "These files are linked from mirrored fan-site pages (under `/fansites/`) but the "
             "Wayback Machine has no HTTP-200 capture of them. Their links on the mirrored pages "
             "go to the Wayback Machine.", ""]
    for site in SITES:
        items = sorted(by_site.get(site, []))
        if not items:
            continue
        lines.append("### %s (%d)" % (SITES[site]["name"], len(items)))
        lines.append("")
        for url, _src in items:
            lines.append("- `%s`" % url)
        lines.append("")
    lines.append("### Fan sites with nothing recoverable")
    lines.append("")
    for n, u, r in UNRECOVERED:
        lines.append("- **%s** (`%s`): %s" % (n, u, r))
    lines += ["", MISS_END]
    block = "\n".join(lines)
    text = open(MISSING).read() if os.path.exists(MISSING) else ""
    if MISS_START in text and MISS_END in text:
        a = text.index(MISS_START)
        b = text.index(MISS_END) + len(MISS_END)
        text = text[:a] + block + text[b:]
    else:
        text = text.rstrip("\n") + "\n\n" + block + "\n"
    with open(MISSING, "w") as f:
        f.write(text)
    return sum(len(v) for v in by_site.values())


def publish():
    state = load_state()
    index = Index(state)
    if os.path.isdir(OUT_ROOT):
        shutil.rmtree(OUT_ROOT)
    os.makedirs(OUT_ROOT)
    refs = []
    files = {}
    stats = {}
    written = {}
    for site in SITES:
        for key, e in sorted(state.get(site, {}).items()):
            rel = local_rel(site, e["url"], e["mime"])
            if rel in written and written[rel] >= e["ts"]:
                continue  # an alias of a page already written from a newer capture
            written[rel] = e["ts"]
            data = open(os.path.join(REPO, e["raw"]), "rb").read()
            path = urllib.parse.urlsplit(e["url"]).path
            kind = "page" if is_page(path, e["mime"]) else (
                "asset" if path.lower().endswith(ASSET_EXTS) else "file")
            if kind == "page":
                data = rewrite_page(data, site, e, index, refs)
            dest = os.path.join(OUT_ROOT, rel)
            os.makedirs(os.path.dirname(dest), exist_ok=True)
            with open(dest, "wb") as f:
                f.write(data)
            files["fansites/" + rel] = {
                "site": site, "kind": kind, "origin": e["url"], "timestamp": e["ts"],
                "wayback": "%s%sid_/%s" % (WAYBACK, e["ts"], e["url"]),
                "sha256": e["sha256"]}
    for f in files.values():   # from the final file list, so aliases count once
        stats.setdefault(f["site"], {}).setdefault(f["kind"], 0)
        stats[f["site"]][f["kind"]] += 1
    n_missing = write_missing(refs, index)
    n_threads, n_ez_pages, n_ez_posts = write_ez_directory(state, index)
    write_landing(stats, n_missing)
    manifest = {
        "generator": "tools/recover_fansites.py",
        "generated_utc": datetime.datetime.now(datetime.timezone.utc).strftime("%Y-%m-%dT%H:%M:%SZ"),
        "sites": {s: {"name": c["name"], "listed_url": c["listed"], "cdx_prefixes": c["prefixes"],
                      "years": "%s-%s" % (c["first"], c["last"])} for s, c in SITES.items()},
        "stats": stats,
        "ezboard_threads": n_threads,
        "ezboard_posts": n_ez_posts,
        "missing_downloads": n_missing,
        "files": dict(sorted(files.items())),
    }
    with open(MANIFEST, "w") as f:
        json.dump(manifest, f, indent=1)
        f.write("\n")
    print("  published %d files; ezboard %d threads / %d pages / %d posts; %d missing downloads"
          % (len(files), n_threads, n_ez_pages, n_ez_posts, n_missing))
    for s, st in stats.items():
        print("    %-14s %s" % (s, st))


def main():
    ap = argparse.ArgumentParser(description=__doc__.split("\n\n")[0])
    ap.add_argument("--only", choices=["cdx", "fetch", "publish"])
    ap.add_argument("--site", choices=list(SITES), action="append")
    ap.add_argument("--refresh-cdx", action="store_true")
    ap.add_argument("--workers", type=int, default=4)
    args = ap.parse_args()
    sites = args.site or list(SITES)
    if args.only in (None, "cdx"):
        for s in sites:
            if args.refresh_cdx or args.only == "cdx" or not os.path.exists(cdx_path(s)):
                refresh_cdx(s)
    if args.only in (None, "fetch"):
        fetch_all(sites, args.workers)
        failed = load_state().get("_failed", {})
        if failed:
            print("  %d URLs had no valid capture:" % len(failed))
            for k, u in sorted(failed.items()):
                print("    %s  %s" % (k.split(" ", 1)[0], u))
    if args.only in (None, "publish"):
        publish()


if __name__ == "__main__":
    main()
