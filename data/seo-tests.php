<?php
/**
 * SEO split tests (A/B by URL, not by visitor). Each page is put in one bucket by a stable hash of
 * test id + URL, so Google always sees the same title on the same URL. Compare the buckets' CTR and
 * clicks in Search Console (export: php tools/location-pages/ab-buckets.php). Plan: docs/seo/ab-testing-plan.md.
 *
 * Only pages of the all-India roll-out take part (LEGACY_INDEXED_STATES are excluded, their titles never change).
 * Placeholders: {label} district label with HQ, {name} district name, {state} state name, {svc} service name, {phone}.
 * To end a test: set 'winner' => 'A' or 'B'; every page then uses the winning pattern.
 */
return [
    'district-title' => [
        'type'    => 'district',
        'start'   => '2026-12-16',
        'winner'  => null,
        'variants' => [
            'A' => 'Ambulance Service in {label} - {phone}',            // control: site-wide pattern
            'B' => '24/7 Ambulance Service in {label} | ICU & Oxygen',  // challenger: availability + care level
        ],
    ],
];
