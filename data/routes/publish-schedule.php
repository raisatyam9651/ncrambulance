<?php
/**
 * Release schedule for the Delhi-to-destination district pages (data/routes/pages/{slug}.php).
 *
 * .github/workflows/daily-route-pages.yml runs tools/routes/publish-due.php three times a day (planned for
 * 07:37, 13:37 and 19:37 IST; GitHub often starts scheduled runs hours late). Pages listed under today's
 * date or an earlier one that are still drafts are switched to 'status' => 'published', in the order
 * below and never more than 'per_day' pages in one IST calendar day, so the later runs of a day usually
 * find nothing to do. The change is committed and pushed, and Hostinger deploys the push. A day with no
 * run at all is not caught up in one go: the rest of the queue simply moves a day later.
 *
 * To change the order or postpone a page, move its slug to another date before that date begins (IST).
 * A draft that is not listed here is never published automatically. Write each date only once: a second
 * entry for the same date would replace the first (the publisher refuses such a schedule).
 * To take a live page down, set its status back to 'draft' and leave its published_on line: the daily
 * job never republishes a page that has a published_on date (set 'published' by hand to bring it back).
 *   See the plan:                    php tools/routes/publish-due.php --plan
 *   Shift every unpublished page:    php tools/routes/publish-due.php --reschedule-from=YYYY-MM-DD
 */
return [
    'per_day' => 3,
    'dates'   => [
        '2026-12-22' => ['ambulance-service-delhi-to-patna', 'ambulance-service-delhi-to-muzaffarpur', 'ambulance-service-delhi-to-gaya'],
        '2026-12-23' => ['ambulance-service-delhi-to-darbhanga', 'ambulance-service-delhi-to-bhagalpur', 'ambulance-service-delhi-to-purnia'],
        '2026-12-24' => ['ambulance-service-delhi-to-motihari', 'ambulance-service-delhi-to-madhubani', 'ambulance-service-delhi-to-samastipur'],
        '2026-12-25' => ['ambulance-service-delhi-to-chhapra', 'ambulance-service-delhi-to-bettiah', 'ambulance-service-delhi-to-vaishali'],
        '2026-12-26' => ['ambulance-service-delhi-to-sitamarhi', 'ambulance-service-delhi-to-siwan', 'ambulance-service-delhi-to-katihar'],
        '2026-12-27' => ['ambulance-service-delhi-to-begusarai', 'ambulance-service-delhi-to-sasaram', 'ambulance-service-delhi-to-nalanda'],
        '2026-12-28' => ['ambulance-service-delhi-to-araria', 'ambulance-service-delhi-to-ara', 'ambulance-service-delhi-to-gopalganj'],
        '2026-12-29' => ['ambulance-service-delhi-to-aurangabad-bihar', 'ambulance-service-delhi-to-supaul', 'ambulance-service-delhi-to-nawada'],
        '2026-12-30' => ['ambulance-service-delhi-to-banka', 'ambulance-service-delhi-to-madhepura', 'ambulance-service-delhi-to-saharsa'],
        '2026-12-31' => ['ambulance-service-delhi-to-jamui', 'ambulance-service-delhi-to-buxar', 'ambulance-service-delhi-to-kishanganj'],
        '2027-01-01' => ['ambulance-service-delhi-to-khagaria', 'ambulance-service-delhi-to-kaimur', 'ambulance-service-delhi-to-munger'],
        '2027-01-02' => ['ambulance-service-delhi-to-jehanabad', 'ambulance-service-delhi-to-lakhisarai', 'ambulance-service-delhi-to-arwal'],
        '2027-01-03' => ['ambulance-service-delhi-to-sheohar', 'ambulance-service-delhi-to-sheikhpura'],
        // Uttar Pradesh: hub first, then the first 12 districts
        '2027-01-04' => ['ambulance-service-delhi-to-uttar-pradesh', 'ambulance-service-delhi-to-lucknow', 'ambulance-service-delhi-to-varanasi'],
        '2027-01-05' => ['ambulance-service-delhi-to-gorakhpur', 'ambulance-service-delhi-to-prayagraj', 'ambulance-service-delhi-to-azamgarh'],
        '2027-01-06' => ['ambulance-service-delhi-to-ballia', 'ambulance-service-delhi-to-deoria', 'ambulance-service-delhi-to-jaunpur'],
        '2027-01-07' => ['ambulance-service-delhi-to-kushinagar', 'ambulance-service-delhi-to-basti', 'ambulance-service-delhi-to-ghazipur'],
        '2027-01-08' => ['ambulance-service-delhi-to-mau'],
    ],
];
