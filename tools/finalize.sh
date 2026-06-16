#!/bin/bash
# PIL-66 finalize: wait for the detached crawl daemon to finish, run one
# idempotent retry/regenerate pass with the CURRENT tool code (so the new
# screenshot-gap + listing-pagination notes land in MISSING.md), and make the
# final LOCAL commit. No push — "Local only" per the issue.
#
# Safe to invoke more than once (cron + watcher): an atomic mkdir lock means
# only the first caller runs; the rest exit immediately.
set -u
cd /opt/paperclip-data/instances/default/workspaces/d75f5bd8-2632-4387-b9f1-1c83d05763a0/simgolf-archive

LOCK=tools/.finalize.lock
DONE=tools/.finalize.done
if ! mkdir "$LOCK" 2>/dev/null; then
  echo "finalize: another finalizer holds the lock; exiting" >> tools/finalize.log
  exit 0
fi
trap 'rmdir "$LOCK" 2>/dev/null' EXIT

{
  echo "=== finalize start $(date) ==="
  # Wait for the crawl daemon to finish (pid may already be gone).
  while kill -0 55692 2>/dev/null; do sleep 15; done
  echo "crawl daemon finished; running idempotent retry + regenerate pass"
  # Full run: skips everything already on disk, retries transient failures,
  # re-ingests all on-disk courses, regenerates data/*.json + MISSING.md.
  python3 -u tools/exchange_recover.py --workers 2
  echo "=== counts after finalize ==="
  echo "details=$(ls static/exchange/courses/detail/*.html 2>/dev/null | wc -l)"
  echo "browse=$(ls static/exchange/courses/browse/*.html 2>/dev/null | wc -l)"
  echo "storybrowse=$(ls static/exchange/stories/browse/*.html 2>/dev/null | wc -l)"
  # Final local commit (only if there is something to commit).
  git add -A
  if ! git diff --cached --quiet; then
    git commit -q -m "PIL-66: complete Exchange/Teleport recovery (final crawl pass)

Final idempotent pass over the Wayback crawl: all reachable course detail
pages, browse listings, story listings, Teleport structural pages, and
/sg_exchange screenshots recovered and flattened to static paths; manifest,
data/exchange/*.json, and MISSING.md regenerated. Local only — not pushed.

Co-Authored-By: Paperclip <noreply@paperclip.ing>"
    echo "committed final pass"
  else
    echo "no changes to commit (already up to date)"
  fi
  echo "=== finalize done $(date) ==="
  touch "$DONE"
} >> tools/finalize.log 2>&1
