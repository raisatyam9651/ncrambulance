---
name: gsc-analytics
description: Inspect and analyze live Google Search Console performance, queries, pages, sitemaps, and URL indexing status for ncrambulance.in via tools/gsc/gsc.mjs.
---

# Direct Google Search Console Analysis

Use `tools/gsc/gsc.mjs` whenever the user asks to check or analyze Google Search Console, indexing, coverage, sitemaps (`sitemap.xml`, `rss.xml`), or search queries/impressions/CTR.

## Steps
1. Verify setup first: `node tools/gsc/gsc.mjs check`.
   - If `private/gsc-key.json` (and `private/gsc-client.json`) is missing, guide the user clearly to put their Google Cloud Service Account key at `private/gsc-key.json` and authorize its `client_email` in Google Search Console -> Settings -> Users & permissions.
2. Run a complete diagnostic when asked to analyze everything:
   - `node tools/gsc/gsc.mjs audit --days=28`
3. Inspect specific pages cleanly:
   - `node tools/gsc/gsc.mjs inspect <url_or_path>`
4. Cross-reference GSC findings (low-CTR queries, unindexed location/route/blog pages, sitemap warnings) against the live templates in `inc/locations.php`, `inc/noida.php`, `inc/routes.php`, `sitemap.php`, `rss.php`, and `blog/`.
