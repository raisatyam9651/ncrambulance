#!/usr/bin/env node
/**
 * Direct Google Search Console (GSC) CLI connector & diagnostic analyzer.
 * Reads credentials strictly from gitignored private/ files:
 *   - private/gsc-key.json     (Service Account JSON)
 *   - private/gsc-client.json  (OAuth Desktop Client JSON + private/gsc-token.json)
 * Zero external dependencies — uses built-in Node crypto, http & fetch.
 */
import crypto from 'node:crypto';
import fs from 'node:fs';
import http from 'node:http';
import path from 'node:path';
import { execFile } from 'node:child_process';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', '..');
const PRIVATE_DIR = path.join(ROOT, 'private');
const SA_KEY_PATH = path.join(PRIVATE_DIR, 'gsc-key.json');
const OAUTH_CLIENT_PATH = path.join(PRIVATE_DIR, 'gsc-client.json');
const OAUTH_TOKEN_PATH = path.join(PRIVATE_DIR, 'gsc-token.json');

const SCOPE = 'https://www.googleapis.com/auth/webmasters';
const DEFAULT_DOMAIN = 'ncrambulance.in';
const DEFAULT_ORIGIN = 'https://ncrambulance.in';

const args = process.argv.slice(2);
const cmd = (args.find((a) => !a.startsWith('--')) || 'check').toLowerCase();
const posArgs = args.filter((a) => !a.startsWith('--')).slice(1);
const flag = (name, def = '') => {
  const hit = args.find((a) => a.startsWith(`--${name}=`));
  return hit ? hit.slice(name.length + 3) : def;
};
const hasFlag = (name) => args.includes(`--${name}`);

function b64url(input) {
  return Buffer.from(input)
    .toString('base64')
    .replace(/=/g, '')
    .replace(/\+/g, '-')
    .replace(/\//g, '_');
}

function readJson(file) {
  return JSON.parse(fs.readFileSync(file, 'utf8'));
}

function istDateShift(daysAgo = 0) {
  const now = new Date(Date.now() + 5.5 * 3600 * 1000 - daysAgo * 86400 * 1000);
  return now.toISOString().slice(0, 10);
}

async function getServiceAccountToken() {
  const key = readJson(SA_KEY_PATH);
  if (!key.client_email || !key.private_key) {
    throw new Error(`Invalid Service Account JSON in ${SA_KEY_PATH} (missing client_email or private_key).`);
  }
  const iat = Math.floor(Date.now() / 1000);
  const header = b64url(JSON.stringify({ alg: 'RS256', typ: 'JWT' }));
  const claim = b64url(JSON.stringify({
    iss: key.client_email,
    scope: SCOPE,
    aud: 'https://oauth2.googleapis.com/token',
    exp: iat + 3600,
    iat,
  }));
  const signer = crypto.createSign('RSA-SHA256');
  signer.update(`${header}.${claim}`);
  const sig = b64url(signer.sign(key.private_key));
  const jwt = `${header}.${claim}.${sig}`;

  const res = await fetch('https://oauth2.googleapis.com/token', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: new URLSearchParams({
      grant_type: 'urn:ietf:params:oauth:grant-type:jwt-bearer',
      assertion: jwt,
    }),
  });
  const data = await res.json();
  if (!res.ok || !data.access_token) {
    throw new Error(`Google OAuth token error: ${data.error_description || data.error || res.status}`);
  }
  return { token: data.access_token, mode: 'service_account', email: key.client_email };
}

function parseOAuthClient() {
  const raw = readJson(OAUTH_CLIENT_PATH);
  const cfg = raw.installed || raw.web;
  if (!cfg?.client_id || !cfg?.client_secret) {
    throw new Error(`Invalid OAuth client file in ${OAUTH_CLIENT_PATH}. Expected Desktop app credentials.`);
  }
  return cfg;
}

async function refreshOAuthToken(cfg, tok) {
  const res = await fetch('https://oauth2.googleapis.com/token', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: new URLSearchParams({
      client_id: cfg.client_id,
      client_secret: cfg.client_secret,
      refresh_token: tok.refresh_token,
      grant_type: 'refresh_token',
    }),
  });
  const data = await res.json();
  if (!res.ok || !data.access_token) {
    throw new Error(`OAuth refresh failed: ${data.error_description || data.error || res.status}`);
  }
  const merged = {
    ...tok,
    access_token: data.access_token,
    expiry_date: Date.now() + (data.expires_in || 3500) * 1000,
  };
  fs.writeFileSync(OAUTH_TOKEN_PATH, JSON.stringify(merged, null, 2));
  return merged;
}

function openBrowser(url) {
  if (process.platform === 'win32') {
    execFile('cmd.exe', ['/c', 'start', '', url], () => {});
  } else {
    execFile('xdg-open', [url], () => {});
  }
}

async function runOAuthLogin() {
  if (!fs.existsSync(OAUTH_CLIENT_PATH)) {
    throw new Error(`Missing OAuth client JSON at ${OAUTH_CLIENT_PATH}`);
  }
  const cfg = parseOAuthClient();
  const state = crypto.randomBytes(16).toString('hex');
  const verifier = b64url(crypto.randomBytes(32));
  const challenge = b64url(crypto.createHash('sha256').update(verifier).digest());

  const { server, port } = await new Promise((resolve) => {
    const srv = http.createServer();
    srv.listen(0, '127.0.0.1', () => resolve({ server: srv, port: srv.address().port }));
  });
  const redirectUri = `http://127.0.0.1:${port}/oauth2callback`;
  const authUrl = 'https://accounts.google.com/o/oauth2/v2/auth?' + new URLSearchParams({
    client_id: cfg.client_id,
    redirect_uri: redirectUri,
    response_type: 'code',
    scope: SCOPE,
    access_type: 'offline',
    prompt: 'consent',
    state,
    code_challenge: challenge,
    code_challenge_method: 'S256',
  });

  console.log('\nAuthorize Google Search Console in browser:\n' + authUrl + '\n');
  openBrowser(authUrl);

  const code = await new Promise((resolve, reject) => {
    const timer = setTimeout(() => { server.close(); reject(new Error('OAuth timed out after 180s')); }, 180000);
    server.on('request', (req, res) => {
      const u = new URL(req.url, `http://127.0.0.1:${port}`);
      if (u.pathname !== '/oauth2callback') { res.writeHead(404); res.end(); return; }
      clearTimeout(timer);
      const err = u.searchParams.get('error');
      const gotState = u.searchParams.get('state');
      const authCode = u.searchParams.get('code');
      res.writeHead(err ? 400 : 200, { 'Content-Type': 'text/html; charset=utf-8' });
      res.end(err
        ? `<h2>Authorization failed: ${err}</h2><p>Return to Antigravity.</p>`
        : '<h2>Google Search Console connected!</h2><p>You can close this tab and return to Antigravity.</p>');
      server.close();
      server.closeAllConnections?.();
      if (err) reject(new Error(`OAuth refused: ${err}`));
      else if (gotState !== state || !authCode) reject(new Error('Invalid OAuth callback state'));
      else resolve(authCode);
    });
  });

  const tokRes = await fetch('https://oauth2.googleapis.com/token', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: new URLSearchParams({
      client_id: cfg.client_id,
      client_secret: cfg.client_secret,
      code,
      code_verifier: verifier,
      redirect_uri: redirectUri,
      grant_type: 'authorization_code',
    }),
  });
  const tok = await tokRes.json();
  if (!tokRes.ok || !tok.access_token) {
    throw new Error(`Token exchange failed: ${tok.error_description || tok.error || tokRes.status}`);
  }
  tok.expiry_date = Date.now() + (tok.expires_in || 3500) * 1000;
  fs.writeFileSync(OAUTH_TOKEN_PATH, JSON.stringify(tok, null, 2));
  console.log(`Saved OAuth token cleanly to ${OAUTH_TOKEN_PATH}`);
  return tok;
}

async function getAccessToken() {
  if (fs.existsSync(SA_KEY_PATH)) return getServiceAccountToken();
  if (fs.existsSync(OAUTH_CLIENT_PATH)) {
    const cfg = parseOAuthClient();
    let tok = fs.existsSync(OAUTH_TOKEN_PATH) ? readJson(OAUTH_TOKEN_PATH) : null;
    if (!tok) throw new Error(`OAuth client found, but not signed in yet. Run: node tools/gsc/gsc.mjs auth`);
    if (!tok.access_token || Date.now() > (tok.expiry_date || 0) - 60000) {
      if (!tok.refresh_token) throw new Error(`Missing refresh_token. Re-run: node tools/gsc/gsc.mjs auth`);
      tok = await refreshOAuthToken(cfg, tok);
    }
    return { token: tok.access_token, mode: 'oauth', email: 'OAuth User' };
  }
  throw new Error('NO_CREDENTIALS');
}

async function gscFetch(url, token, method = 'GET', body = null) {
  const opts = { method, headers: { Authorization: `Bearer ${token}`, 'Content-Type': 'application/json' } };
  if (body !== null) opts.body = JSON.stringify(body);
  const res = await fetch(url, opts);
  const text = await res.text();
  let json = null;
  try { json = text ? JSON.parse(text) : {}; } catch { json = { raw: text }; }
  if (!res.ok) {
    const msg = json?.error?.message || text || `HTTP ${res.status}`;
    const err = new Error(`GSC API error (${res.status}): ${msg}`);
    err.status = res.status;
    throw err;
  }
  return json;
}

async function listSites(token) {
  const data = await gscFetch('https://www.googleapis.com/webmasters/v3/sites', token);
  return data.siteEntry || [];
}

async function resolveSite(token) {
  const explicit = flag('site');
  const entries = await listSites(token);
  if (explicit) return { siteUrl: explicit, entries };
  const match = entries.find((e) => e.siteUrl === `sc-domain:${DEFAULT_DOMAIN}`)
    || entries.find((e) => e.siteUrl === `${DEFAULT_ORIGIN}/`)
    || entries.find((e) => e.siteUrl.includes(DEFAULT_DOMAIN))
    || entries[0];
  if (!match) {
    throw new Error('NO_VERIFIED_SITES');
  }
  return { siteUrl: match.siteUrl, entries, permission: match.permissionLevel };
}

async function queryAnalytics(token, siteUrl, { startDate, endDate, dimensions = [], rowLimit = 25, filterDim, filterExpr }) {
  const body = { startDate, endDate, dimensions, rowLimit, dataState: 'all' };
  if (filterDim && filterExpr) {
    body.dimensionFilterGroups = [{ filters: [{ dimension: filterDim, operator: 'contains', expression: filterExpr }] }];
  }
  const url = `https://www.googleapis.com/webmasters/v3/sites/${encodeURIComponent(siteUrl)}/searchAnalytics/query`;
  return gscFetch(url, token, 'POST', body);
}

async function getSitemaps(token, siteUrl) {
  const url = `https://www.googleapis.com/webmasters/v3/sites/${encodeURIComponent(siteUrl)}/sitemaps`;
  const data = await gscFetch(url, token);
  return data.sitemap || [];
}

async function submitSitemap(token, siteUrl, feedUrl) {
  const url = `https://www.googleapis.com/webmasters/v3/sites/${encodeURIComponent(siteUrl)}/sitemaps/${encodeURIComponent(feedUrl)}`;
  return gscFetch(url, token, 'PUT');
}

async function inspectUrl(token, siteUrl, pathOrUrl) {
  const inspectionUrl = pathOrUrl.startsWith('http') ? pathOrUrl : `${DEFAULT_ORIGIN}${pathOrUrl.startsWith('/') ? '' : '/'}${pathOrUrl}`;
  const res = await gscFetch('https://searchconsole.googleapis.com/v1/urlInspection/index:inspect', token, 'POST', {
    inspectionUrl,
    siteUrl,
    languageCode: 'en-IN',
  });
  return { inspectionUrl, ...res.inspectionResult };
}

function fmtNum(n) { return Number(n || 0).toLocaleString('en-IN'); }
function fmtPct(n) { return (Number(n || 0) * 100).toFixed(2) + '%'; }
function fmtPos(n) { return Number(n || 0).toFixed(1); }

async function printCheck() {
  console.log('=== Google Search Console Connector Check ===');
  console.log(`Service Account key (private/gsc-key.json):   ${fs.existsSync(SA_KEY_PATH) ? 'FOUND' : 'MISSING'}`);
  console.log(`OAuth Client JSON (private/gsc-client.json):  ${fs.existsSync(OAUTH_CLIENT_PATH) ? 'FOUND' : 'MISSING'}`);
  console.log(`OAuth Token Cache (private/gsc-token.json):   ${fs.existsSync(OAUTH_TOKEN_PATH) ? 'FOUND' : 'MISSING'}`);
  if (fs.existsSync(SA_KEY_PATH)) {
    const k = readJson(SA_KEY_PATH);
    console.log(`Service Account Email: ${k.client_email || '(missing)'}`);
  }
  try {
    const auth = await getAccessToken();
    console.log(`Auth token check: OK (${auth.mode} / ${auth.email})`);
    const sites = await listSites(auth.token);
    if (!sites.length) {
      console.log('Verified GSC Properties: NONE YET -> Add the Service Account email in GSC Settings > Users & permissions.');
      process.exitCode = 2;
      return;
    }
    console.log('Verified GSC Properties:');
    for (const s of sites) console.log(`  - ${s.siteUrl} (${s.permissionLevel})`);
  } catch (err) {
    if (err.message === 'NO_CREDENTIALS') {
      console.log('\nStatus: Waiting for credentials in private/gsc-key.json (or private/gsc-client.json).');
      process.exitCode = 2;
    } else {
      console.error('\nError:', err.message);
      process.exitCode = 1;
    }
  }
}

async function runAudit(token, siteUrl) {
  const days = Math.max(1, parseInt(flag('days', '28'), 10) || 28);
  const startDate = istDateShift(days + 2);
  const endDate = istDateShift(1);

  const [totals, byDay, topQueries, topPages, sitemaps] = await Promise.all([
    queryAnalytics(token, siteUrl, { startDate, endDate, dimensions: [] }),
    queryAnalytics(token, siteUrl, { startDate, endDate, dimensions: ['date'], rowLimit: 40 }),
    queryAnalytics(token, siteUrl, { startDate, endDate, dimensions: ['query'], rowLimit: 50 }),
    queryAnalytics(token, siteUrl, { startDate, endDate, dimensions: ['page'], rowLimit: 50 }),
    getSitemaps(token, siteUrl).catch((e) => [{ error: e.message }]),
  ]);

  const sampleUrls = [
    '/',
    '/blog/',
    '/ambulance/',
    '/ambulance/delhi/',
    '/ambulance/bihar/',
    '/ambulance/maharashtra/',
    '/ambulance/noida/sector-15/',
  ];
  const inspections = [];
  if (!hasFlag('skip-inspect')) {
    for (const u of sampleUrls) {
      try {
        const ir = await inspectUrl(token, siteUrl, u);
        inspections.push({
          url: ir.inspectionUrl,
          verdict: ir.indexStatusResult?.verdict,
          coverageState: ir.indexStatusResult?.coverageState,
          indexingState: ir.indexStatusResult?.indexingState,
          robotsTxtState: ir.indexStatusResult?.robotsTxtState,
          lastCrawlTime: ir.indexStatusResult?.lastCrawlTime,
          googleCanonical: ir.indexStatusResult?.googleCanonical,
        });
      } catch (e) {
        inspections.push({ url: u, error: e.message });
      }
    }
  }

  const out = {
    siteUrl,
    window: { startDate, endDate, days },
    totals: totals.rows?.[0] || { clicks: 0, impressions: 0, ctr: 0, position: 0 },
    sitemaps,
    topQueries: topQueries.rows || [],
    topPages: topPages.rows || [],
    dailyTrend: byDay.rows || [],
    sampleInspections: inspections,
  };

  if (hasFlag('json')) {
    console.log(JSON.stringify(out, null, 2));
    return;
  }

  const t = out.totals;
  console.log(`\n=== GSC Full Audit: ${siteUrl} (${startDate} -> ${endDate}) ===`);
  console.log(`Clicks: ${fmtNum(t.clicks)} | Impressions: ${fmtNum(t.impressions)} | CTR: ${fmtPct(t.ctr)} | Avg Pos: ${fmtPos(t.position)}`);

  console.log('\n--- Sitemaps ---');
  if (!sitemaps.length) console.log('  None submitted yet.');
  for (const sm of sitemaps) {
    if (sm.error) { console.log(`  Error: ${sm.error}`); continue; }
    const sub = (sm.contents || []).map((c) => `${c.type}: submitted=${c.submitted}, indexed=${c.indexed}`).join('; ');
    console.log(`  ${sm.path} | lastDownloaded=${sm.lastDownloaded || 'never'} | errors=${sm.errors || 0} | warnings=${sm.warnings || 0}${sub ? ' | ' + sub : ''}`);
  }

  console.log('\n--- Top 20 Queries ---');
  for (const r of (topQueries.rows || []).slice(0, 20)) {
    console.log(`  [${fmtPos(r.position)}] ${r.keys[0]} — clicks=${fmtNum(r.clicks)}, impr=${fmtNum(r.impressions)}, CTR=${fmtPct(r.ctr)}`);
  }

  console.log('\n--- Top 20 Pages ---');
  for (const r of (topPages.rows || []).slice(0, 20)) {
    console.log(`  [${fmtPos(r.position)}] ${r.keys[0]} — clicks=${fmtNum(r.clicks)}, impr=${fmtNum(r.impressions)}, CTR=${fmtPct(r.ctr)}`);
  }

  const opportunities = (topQueries.rows || [])
    .filter((r) => r.impressions >= 50 && r.ctr < 0.03)
    .sort((a, b) => b.impressions - a.impressions)
    .slice(0, 15);
  if (opportunities.length) {
    console.log('\n--- High-Impression / Low-CTR Opportunities (>=50 impr, <3% CTR) ---');
    for (const r of opportunities) {
      console.log(`  pos=${fmtPos(r.position)} | impr=${fmtNum(r.impressions)} | clicks=${fmtNum(r.clicks)} | CTR=${fmtPct(r.ctr)} | ${r.keys[0]}`);
    }
  }

  if (inspections.length) {
    console.log('\n--- Live URL Inspections ---');
    for (const ir of inspections) {
      if (ir.error) console.log(`  ${ir.url} -> ERROR: ${ir.error}`);
      else console.log(`  ${ir.url} -> ${ir.verdict} | ${ir.coverageState} | robots=${ir.robotsTxtState} | crawled=${ir.lastCrawlTime || 'never'}`);
    }
  }
}

async function main() {
  if (cmd === 'check') return printCheck();
  if (cmd === 'auth') return runOAuthLogin();

  const auth = await getAccessToken();
  if (cmd === 'sites') {
    const sites = await listSites(auth.token);
    console.log(JSON.stringify(sites, null, 2));
    return;
  }

  const { siteUrl } = await resolveSite(auth.token);
  const days = Math.max(1, parseInt(flag('days', '28'), 10) || 28);
  const limit = Math.max(1, parseInt(flag('limit', '50'), 10) || 50);
  const startDate = istDateShift(days + 2);
  const endDate = istDateShift(1);

  if (cmd === 'sitemaps') {
    console.log(JSON.stringify(await getSitemaps(auth.token, siteUrl), null, 2));
  } else if (cmd === 'submit-sitemap') {
    const target = posArgs[0];
    if (!target) throw new Error('Pass sitemap URL, e.g. https://ncrambulance.in/sitemap.xml');
    await submitSitemap(auth.token, siteUrl, target);
    console.log(`Submitted sitemap: ${target} to ${siteUrl}`);
  } else if (cmd === 'inspect') {
    const target = posArgs[0] || '/';
    console.log(JSON.stringify(await inspectUrl(auth.token, siteUrl, target), null, 2));
  } else if (cmd === 'queries' || cmd === 'pages' || cmd === 'summary') {
    const dims = cmd === 'summary' ? [] : [cmd === 'queries' ? 'query' : 'page'];
    const data = await queryAnalytics(auth.token, siteUrl, { startDate, endDate, dimensions: dims, rowLimit: limit });
    console.log(JSON.stringify({ siteUrl, startDate, endDate, ...data }, null, 2));
  } else if (cmd === 'audit') {
    await runAudit(tokenSafe(auth), siteUrl);
  } else {
    console.error(`Unknown command: ${cmd}. Use: check | auth | sites | summary | queries | pages | sitemaps | submit-sitemap <url> | inspect <url> | audit`);
    process.exitCode = 1;
  }
}

function tokenSafe(auth) { return auth.token; }

main().catch((err) => {
  console.error(err.message);
  process.exit(1);
});
