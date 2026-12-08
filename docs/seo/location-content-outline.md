# Content outline: state hub and district location pages

Written for: whoever edits the location content (`data/states/*.php`, `data/local/*.php`).
Built with the seo-content-workflow process (outline first, then content). The owner's instruction to "complete and finalize everything" was taken as approval of this outline; the content in the data files was then written from it.

## Research inputs

- Competitor SERPs and page patterns: `docs/seo/competitor-analysis.md` (8 Dec 2026).
- Official district lists, new districts and renames: `reports/India districts and sector cities 2026.md`.
- Angle found: city SERPs are crowded by hospital chains (Apollo, Medanta, Manipal) in metros and by thin operator pages, Medium posts and air-ambulance pages in small districts. None explain what decides the ambulance choice **in that place** (terrain, distance to the referral hospital, road corridor, seasonal closures, nearest airport). That is our non-commodity angle.

## 1. State hub (`/ambulance/{state}/`)

| Field | Value |
|---|---|
| Meta title | `Ambulance Service in {State} - 7317564794` (site pattern) |
| Meta description | `24/7 Ambulance Service in {State} (all N districts). Call or WhatsApp ...` (150 to 160 chars) |
| H1 | Ambulance Service in {State} |
| Primary keyword | ambulance service in {state} |
| Secondary | ICU / ventilator / air ambulance {state}; {state} to {capital or Delhi} ambulance |
| Search intent | Navigational hub (pick your district), then transactional (call) |
| Schema | BreadcrumbList, Service (areaServed = districts), FAQPage |
| Authorship anchor | NCR Ambulance (booking helpline), never presented as fleet owner |

**Outline**

- **Choose your district**: every district, grouped by official division (or region where none exist).
- **What to know before booking an ambulance in {State}** (`article`, 250 to 380 words): where tertiary care is concentrated; distances and named road corridors; terrain and season risks; air-ambulance airports; the free government number; how this changes the ambulance type to book.
- **Ambulance services across {State}**: 8 service links.
- **Transfers to major hospitals**: referral hubs (`hubs`).
- **Ambulance types table** and **how to book**.
- **FAQs**: 4 standard + 2 to 3 state-specific questions (`faqs`, answers 20 to 35 words).

## 2. District page (`/ambulance/{state}/{district}/`)

| Field | Value |
|---|---|
| Meta title | Split test: `Ambulance Service in {District (HQ)} - 7317564794` vs `24/7 Ambulance Service in {District (HQ)} \| ICU & Oxygen` (`docs/seo/ab-testing-plan.md`) |
| H1 | Ambulance Service in {District (HQ)} |
| Primary keyword | ambulance service in {district} (and in {HQ town}) |
| Search intent | Transactional |
| Schema | BreadcrumbList, Service (areaServed = local areas), FAQPage |

**Outline**

- **Hero**: who we are (booking helpline), call/WhatsApp.
- **Services available in {District}**.
- **Local coverage**: division or region, referral centres, nearest airport, nearby districts.
- **Areas we cover in {District}** (`data/local`, priority districts first): two short paragraphs specific to the district, 10 to 14 real localities or tehsils, 2 to 4 hospitals listed as drop points (not partners).
- **Ambulance types**, **common inter-city trips**, **how to book**, **FAQs**.

## Rules applied to every piece

- No claims of owning ambulances, response times, prices, ratings, reviews or patient counts.
- Only verifiable hospitals and places; fewer names beat unverified ones.
- No em dashes in new prose; plain language for a worried family member.
- Near-duplicate guard: each state article and each district "about" text is written separately around local facts, not by swapping names.
- Districts without local content yet still differ by division, hubs, airport, routes and nearby districts; add `data/local` entries before their release batch where possible (see `docs/seo/release-schedule.md`).
