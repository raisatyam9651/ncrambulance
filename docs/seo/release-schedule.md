# Staged indexing: release schedule for the all-India location pages

Written for: the site owner and whoever maintains ncrambulance.in.

## What happens

- Every new state, district and service page (6,549 pages across 36 states and UTs) is **live and linked** from its parent page today, but carries `<meta name="robots" content="noindex, follow">`.
- Every **8 days** the next batch loses its noindex tag and appears in `/sitemap.xml` (lastmod = release day). No deploy, cron or manual step is needed: the page reads today's date (India time) and compares it with its batch date.
- Pages that were already indexed (Uttar Pradesh, Haryana, the Delhi NCR city pages, the Bihar/Jharkhand to-Delhi route pages) are **not** affected and stay indexed.
- The home page and `/ambulance/` stay indexed.

## Where it is configured

| Item | File |
|---|---|
| Start date and interval (`RELEASE_START = 2026-12-08`, `RELEASE_EVERY_DAYS = 8`) | `config.php` |
| Which batch each page is in | `data/release-schedule.php` (generated) |
| Generator (stable: released pages never move) | `php tools/location-pages/schedule.php` (`--report` prints the table) |
| Robots logic | `location.php` → `loc_is_indexable()` in `inc/locations.php` |
| Sitemap filter | `sitemap.php` |

Batch 1 holds the strongest pages (all state hubs + the priority districts per state). Then state service pages, the remaining districts, and finally the district × service pages (8 per district, kept together).

To pause the roll-out, set `RELEASE_MAX_BATCH` in `config.php` to the last batch you want released (for example `3`); later batches stay noindex until you set it back to `null`. Do not move `RELEASE_START` after launch: that would put already released pages back to noindex. To add new districts later, add them to `data/india.php` and run the generator: they are appended to the next future batches.

Check any date locally: `LOC_TODAY=2027-01-09 php sitemap.php | grep -c "<loc>"`.

## Batch sizes and dates

```
batch  1  2026-12-16   209 pages  (cumulative 209)
batch  2  2026-12-24   400 pages  (cumulative 609)
batch  3  2027-01-01   396 pages  (cumulative 1005)
batch  4  2027-01-09   400 pages  (cumulative 1405)
batch  5  2027-01-17   400 pages  (cumulative 1805)
batch  6  2027-01-25   400 pages  (cumulative 2205)
batch  7  2027-02-02   400 pages  (cumulative 2605)
batch  8  2027-02-10   400 pages  (cumulative 3005)
batch  9  2027-02-18   400 pages  (cumulative 3405)
batch 10  2027-02-26   400 pages  (cumulative 3805)
batch 11  2027-03-06   400 pages  (cumulative 4205)
batch 12  2027-03-14   400 pages  (cumulative 4605)
batch 13  2027-03-22   400 pages  (cumulative 5005)
batch 14  2027-03-30   400 pages  (cumulative 5405)
batch 15  2027-04-07   400 pages  (cumulative 5805)
batch 16  2027-04-15   400 pages  (cumulative 6205)
batch 17  2027-04-23   344 pages  (cumulative 6549)
```

## What is released in each batch

### Batch 1: noindex removed on 2026-12-16

- Bihar: 8 district pages
- Jharkhand: 5 district pages
- Delhi: 13 district pages
- Uttarakhand: hub, 4 district pages
- Haryana: 1 district pages
- Rajasthan: hub, 8 district pages
- Madhya Pradesh: hub, 7 district pages
- Punjab: hub, 6 district pages
- Chandigarh: hub
- Himachal Pradesh: hub, 5 district pages
- Maharashtra: hub, 8 district pages
- Gujarat: hub, 7 district pages
- West Bengal: hub, 8 district pages
- Odisha: hub, 6 district pages
- Chhattisgarh: hub, 5 district pages
- Karnataka: hub, 8 district pages
- Tamil Nadu: hub, 8 district pages
- Telangana: hub, 8 district pages
- Andhra Pradesh: hub, 8 district pages
- Kerala: hub, 6 district pages
- Puducherry: hub, 2 district pages
- Assam: hub, 7 district pages
- Jammu and Kashmir: hub, 6 district pages
- Goa: hub, 2 district pages
- Tripura: hub, 3 district pages
- Meghalaya: hub, 4 district pages
- Manipur: hub, 4 district pages
- Arunachal Pradesh: hub, 5 district pages
- Nagaland: hub, 4 district pages
- Mizoram: hub, 4 district pages
- Sikkim: hub, 3 district pages
- Ladakh: hub, 2 district pages
- Dadra and Nagar Haveli and Daman and Diu: hub, 2 district pages
- Andaman and Nicobar Islands: hub, 1 district pages
- Lakshadweep: hub

### Batch 2: noindex removed on 2026-12-24

- Bihar: 8 state service pages, 30 district pages
- Jharkhand: 8 state service pages, 19 district pages
- Delhi: 8 state service pages
- Uttarakhand: 8 state service pages, 9 district pages
- Rajasthan: 8 state service pages, 33 district pages
- Madhya Pradesh: 8 state service pages, 37 district pages
- Punjab: 8 state service pages
- Chandigarh: 8 state service pages
- Himachal Pradesh: 8 state service pages
- Maharashtra: 8 state service pages
- Gujarat: 8 state service pages
- West Bengal: 8 state service pages
- Odisha: 8 state service pages
- Chhattisgarh: 8 state service pages
- Karnataka: 8 state service pages
- Tamil Nadu: 8 state service pages
- Telangana: 8 state service pages
- Andhra Pradesh: 8 state service pages
- Kerala: 8 state service pages
- Puducherry: 8 state service pages
- Assam: 8 state service pages
- Jammu and Kashmir: 8 state service pages
- Goa: 8 state service pages
- Tripura: 8 state service pages
- Meghalaya: 8 state service pages
- Manipur: 8 state service pages
- Arunachal Pradesh: 8 state service pages
- Nagaland: 8 state service pages
- Mizoram: 8 state service pages
- Sikkim: 8 state service pages
- Ladakh: 8 state service pages
- Dadra and Nagar Haveli and Daman and Diu: 8 state service pages
- Andaman and Nicobar Islands: 8 state service pages
- Lakshadweep: 8 state service pages

### Batch 3: noindex removed on 2027-01-01

- Bihar: services of 1 districts
- Madhya Pradesh: 11 district pages
- Punjab: 17 district pages
- Himachal Pradesh: 7 district pages
- Maharashtra: 28 district pages
- Gujarat: 27 district pages
- West Bengal: 15 district pages
- Odisha: 24 district pages
- Chhattisgarh: 28 district pages
- Karnataka: 23 district pages
- Tamil Nadu: 30 district pages
- Telangana: 25 district pages
- Andhra Pradesh: 20 district pages
- Kerala: 8 district pages
- Puducherry: 2 district pages
- Assam: 28 district pages
- Jammu and Kashmir: 14 district pages
- Goa: 1 district pages
- Tripura: 5 district pages
- Meghalaya: 8 district pages
- Manipur: 12 district pages
- Arunachal Pradesh: 23 district pages
- Nagaland: 13 district pages
- Mizoram: 7 district pages
- Sikkim: 3 district pages
- Ladakh: 6 district pages
- Dadra and Nagar Haveli and Daman and Diu: 1 district pages
- Andaman and Nicobar Islands: 2 district pages

### Batch 4: noindex removed on 2027-01-09

- Bihar: services of 7 districts
- Jharkhand: services of 5 districts
- Delhi: services of 13 districts
- Uttarakhand: services of 4 districts
- Haryana: services of 1 districts
- Rajasthan: services of 8 districts
- Madhya Pradesh: services of 7 districts
- Punjab: services of 5 districts

### Batch 5: noindex removed on 2027-01-17

- Punjab: services of 1 districts
- Himachal Pradesh: services of 5 districts
- Maharashtra: services of 8 districts
- Gujarat: services of 7 districts
- West Bengal: services of 8 districts
- Odisha: services of 6 districts
- Chhattisgarh: services of 5 districts
- Karnataka: services of 8 districts
- Tamil Nadu: services of 2 districts

### Batch 6: noindex removed on 2027-01-25

- Tamil Nadu: services of 6 districts
- Telangana: services of 8 districts
- Andhra Pradesh: services of 8 districts
- Kerala: services of 6 districts
- Puducherry: services of 2 districts
- Assam: services of 7 districts
- Jammu and Kashmir: services of 6 districts
- Goa: services of 2 districts
- Tripura: services of 3 districts
- Meghalaya: services of 2 districts

### Batch 7: noindex removed on 2027-02-02

- Bihar: services of 23 districts
- Meghalaya: services of 2 districts
- Manipur: services of 4 districts
- Arunachal Pradesh: services of 5 districts
- Nagaland: services of 4 districts
- Mizoram: services of 4 districts
- Sikkim: services of 3 districts
- Ladakh: services of 2 districts
- Dadra and Nagar Haveli and Daman and Diu: services of 2 districts
- Andaman and Nicobar Islands: services of 1 districts

### Batch 8: noindex removed on 2027-02-10

- Bihar: services of 7 districts
- Jharkhand: services of 19 districts
- Uttarakhand: services of 9 districts
- Rajasthan: services of 15 districts

### Batch 9: noindex removed on 2027-02-18

- Rajasthan: services of 18 districts
- Madhya Pradesh: services of 32 districts

### Batch 10: noindex removed on 2027-02-26

- Madhya Pradesh: services of 16 districts
- Punjab: services of 17 districts
- Himachal Pradesh: services of 7 districts
- Maharashtra: services of 10 districts

### Batch 11: noindex removed on 2027-03-06

- Maharashtra: services of 18 districts
- Gujarat: services of 27 districts
- West Bengal: services of 5 districts

### Batch 12: noindex removed on 2027-03-14

- West Bengal: services of 10 districts
- Odisha: services of 24 districts
- Chhattisgarh: services of 16 districts

### Batch 13: noindex removed on 2027-03-22

- Chhattisgarh: services of 12 districts
- Karnataka: services of 23 districts
- Tamil Nadu: services of 15 districts

### Batch 14: noindex removed on 2027-03-30

- Tamil Nadu: services of 15 districts
- Telangana: services of 25 districts
- Andhra Pradesh: services of 10 districts

### Batch 15: noindex removed on 2027-04-07

- Andhra Pradesh: services of 10 districts
- Kerala: services of 8 districts
- Puducherry: services of 2 districts
- Assam: services of 28 districts
- Jammu and Kashmir: services of 2 districts

### Batch 16: noindex removed on 2027-04-15

- Jammu and Kashmir: services of 12 districts
- Goa: services of 1 districts
- Tripura: services of 5 districts
- Meghalaya: services of 8 districts
- Manipur: services of 12 districts
- Arunachal Pradesh: services of 12 districts

### Batch 17: noindex removed on 2027-04-23

- Arunachal Pradesh: services of 11 districts
- Nagaland: services of 13 districts
- Mizoram: services of 7 districts
- Sikkim: services of 3 districts
- Ladakh: services of 6 districts
- Dadra and Nagar Haveli and Daman and Diu: services of 1 districts
- Andaman and Nicobar Islands: services of 2 districts

## After each release day (5 minutes)

1. Open `https://ncrambulance.in/sitemap.xml` and confirm the URL count grew by the batch size.
2. In Google Search Console, resubmit the sitemap and spot-check 3 URLs of the batch with URL Inspection (should show "indexing allowed").
3. Watch the Pages report for "Duplicate, Google chose different canonical" or "Crawled, currently not indexed" on earlier batches. If more than ~30% of a batch stays unindexed after 4 weeks, pause (move `RELEASE_START`) and enrich those pages before releasing more.
