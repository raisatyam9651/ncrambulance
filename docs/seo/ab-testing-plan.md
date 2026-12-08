# SEO A/B testing plan: district page titles

Written for: the site owner and the person who reads Search Console each week.

## How the test works

This is an **SEO split test by URL**, not a visitor test. Each district page of the all-India roll-out is put in bucket A or B by a fixed hash of its URL (`loc_ab_bucket()` in `inc/locations.php`). Google always sees the same title on the same URL, so no cloaking is involved and nothing flickers.

| | Title pattern | Pages |
|---|---|---|
| **A (control)** | `Ambulance Service in {District (HQ)} - 7317564794` | 358 |
| **B (challenger)** | `24/7 Ambulance Service in {District (HQ)} \| ICU & Oxygen` | 335 |

- Only the `<title>` changes. H1, meta description and body are the same in both buckets.
- Uttar Pradesh and Haryana's existing pages are **excluded** (their titles never change).
- Config: `data/seo-tests.php`. Bucket list: `docs/seo/ab-district-title-buckets.csv` (regenerate with `php tools/location-pages/ab-buckets.php > docs/seo/ab-district-title-buckets.csv`).

## Hypothesis

Because the competitor review (`docs/seo/competitor-analysis.md`, 8 Dec 2026, 35 city titles) found that 60% of ranking titles lead with "24/7" while only 14% show a phone number and 9% name a care level, and the phone number in our control title does not tell a searcher what care level they will get, we believe a title that leads with **24/7** and names the care level (**ICU & Oxygen**) will raise **organic click-through rate** on district pages for families searching for an ambulance in their district. We will know this is true when bucket B's CTR beats bucket A's with a 95% confidence interval that excludes zero, without a worse average position.

The risk being tested: dropping the phone number from the title removes the "number" match for searches such as "ambulance number {city}", which could lower impressions. That is why impressions and position are guardrails.

## Metrics

| Role | Metric (Search Console, Pages report, filtered to the bucket's URLs) |
|---|---|
| **Primary** | CTR = sum(clicks) / sum(impressions) per bucket, web search, India |
| Secondary | Clicks per page; call and WhatsApp clicks per landing page (GA4 events `call_click` / `whatsapp_click` if tracked) |
| Guardrail 1 | Average position: B must not be worse than A by more than 1.0 position |
| Guardrail 2 | Indexed share: % of the bucket's URLs indexed (URL Inspection / Pages report) must not differ by more than 10 points |
| Guardrail 3 | Title rewrite rate: spot-check 20 SERPs per bucket; if Google rewrites more than half of B's titles, the test is measuring Google's rewrites, not our title. Record it and treat the result as inconclusive |

## Timeline (fixed horizon, decided now)

District pages leave noindex in batches: priority districts on **16 Dec 2026**, the rest on **24 Dec 2026** and **1 Jan 2027**.

| Step | Date |
|---|---|
| Test starts (first district pages indexable) | 16 Dec 2026 |
| Burn-in (indexing, ranking settles); do **not** read the A/B difference | 16 Dec 2026 to 31 Jan 2027 |
| **Measurement window** (28 days) | 1 Feb 2027 to 28 Feb 2027 |
| Read-out | 3 Mar 2027 (Search Console data lags 2 to 3 days) |

Pre-registered extension rule: if either bucket has fewer than **3,000 impressions** in the window (likely for a young domain), extend the window once to **56 days** (1 Feb to 28 Mar 2027, read-out 31 Mar). This rule depends on volume only, never on which bucket is ahead.

## Sample size and what the test can detect

There is no baseline yet: these pages are new. A rough guide (95% confidence, 80% power): at a 3% baseline CTR, detecting a 20% relative lift (3.0% to 3.6%) needs about 14,000 impressions per bucket; a 50% lift needs about 2,500. With ~350 pages per bucket on a new domain, expect to detect only **large** effects in the first window. If the read-out is inconclusive, report the effect interval and keep control: do not keep extending until it turns significant.

## Analysis (do it the same way every time)

1. Export Search Console Pages data for the window (country India, web search) and join it to the bucket CSV.
2. Compute CTR per bucket and the difference B minus A.
3. Get a 95% interval with a **page-level bootstrap** (resample pages within each release batch, 10,000 times; recompute sum(clicks)/sum(impressions) per bucket). Stratifying by batch keeps the comparison fair, because priority districts were released earlier.
4. Check the guardrails.

## Decision rule

| Outcome | Action |
|---|---|
| CTR interval for B minus A is above 0 and guardrails pass | Set `'winner' => 'B'` in `data/seo-tests.php` (all district pages switch to B) and log it in the playbook below |
| Interval below 0 | Set `'winner' => 'A'`; write down why B lost |
| Interval includes 0 | Keep A. Report the interval (it tells us how big an effect we could have missed). Move to the next test |
| A guardrail fails clearly (for example B loses 2+ positions) | Stop early, set winner A |

## During the test

- Do not change district titles, H1s or meta descriptions, and do not add local content to only one bucket. Local content added to priority districts before 16 Dec is fine: it is spread across both buckets by the random hash.
- Weekly (5 minutes): check for technical problems only (pages 200, robots correct, both buckets in the sitemap).
- Note outside events (Google core updates, festivals, monsoon season news) in the log below.

## Backlog of next SEO tests (ICE = Impact, Confidence, Ease, 1 to 10)

| # | Hypothesis | Pages | I | C | E | ICE |
|---|---|---|---|---|---|---|
| 1 | Meta description that leads with "Fare confirmed on call, ICU & ventilator" raises CTR on district × service pages | 5,500 | 6 | 5 | 9 | 6.7 |
| 2 | Adding the HQ town to H1 of district × service pages ("ICU Ambulance in Bhojpur (Arrah)") raises impressions for town-name searches | 5,500 | 6 | 6 | 8 | 6.7 |
| 3 | A "Nearest hospitals" block high on district pages raises call clicks (needs GA4 events per page) | 695 | 7 | 4 | 6 | 5.7 |
| 4 | State hub titles with district count ("... in Bihar: All 38 Districts") raise CTR | 34 | 4 | 5 | 9 | 6.0 |

## Log

| Date | Note |
|---|---|
| 2026-12-08 | Test configured; buckets frozen (A 358 / B 335 pages; Chandigarh and Lakshadweep have no district page). A third arm (`Private Ambulance Service in {label} \| WhatsApp`) from the competitor review was left out to keep power; run it as the next test after the read-out. |
