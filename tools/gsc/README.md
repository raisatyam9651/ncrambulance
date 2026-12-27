# Google Search Console Direct Connector (`tools/gsc/`)

Connects your Google Search Console property directly for live inspection, sitemap management, and performance analysis without third-party SaaS quotas.

## Credentials (never committed to Git — `.gitignore` ignores `private/`)

Supports either:
1. **Service Account (Recommended):** Save downloaded key at `private/gsc-key.json` and add its `client_email` (`...@...gserviceaccount.com`) in Google Search Console -> **Settings -> Users and permissions** (`Full` for sitemap submission + URL inspection, or `Restricted` for read-only reports).
2. **OAuth Desktop Client:** If Service Account key creation is blocked in Google Cloud, save Desktop OAuth client JSON at `private/gsc-client.json` and run `node tools/gsc/gsc.mjs auth`.

## Commands
- `node tools/gsc/gsc.mjs check` — verify credentials & accessible GSC properties
- `node tools/gsc/gsc.mjs audit [--days=28] [--json]` — full site report (totals, sitemaps, top queries/pages, low-CTR opportunities, live URL inspections)
- `node tools/gsc/gsc.mjs queries --days=28 --limit=100` — top search queries JSON
- `node tools/gsc/gsc.mjs pages --days=28 --limit=100` — top ranking pages JSON
- `node tools/gsc/gsc.mjs sitemaps` — list sitemap status & errors
- `node tools/gsc/gsc.mjs submit-sitemap https://ncrambulance.in/rss.xml` — submit sitemap/RSS feed
- `node tools/gsc/gsc.mjs inspect /ambulance/bihar/` — run Google URL Inspection API
