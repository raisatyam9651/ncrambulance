<?php
/**
 * Date (Asia/Kolkata) on which each "{district} to Lucknow ambulance" page loses its noindex tag and joins the sitemaps.
 * Pages are reachable by visitors before that. A page missing here stays noindex. Batches are 8 days apart, like the
 * location pages (data/release-schedule.php). To hold a batch back, move its date; do not move a released batch.
 */
return [
    '2026-12-27' => ['gorakhpur', 'varanasi', 'prayagraj', 'ayodhya', 'basti', 'bahraich', 'gonda', 'sitapur', 'lakhimpur-kheri', 'azamgarh', 'sultanpur', 'raebareli', 'kanpur-nagar'],
    '2027-01-04' => ['hardoi', 'jaunpur', 'barabanki', 'shahjahanpur', 'balrampur', 'ambedkar-nagar', 'fatehpur', 'pratapgarh', 'siddharthnagar', 'bareilly', 'mau', 'deoria'],
    '2027-01-12' => ['unnao', 'amethi', 'shravasti', 'banda', 'sant-kabir-nagar', 'maharajganj', 'kannauj', 'farrukhabad', 'etawah', 'jalaun', 'mirzapur', 'pilibhit'],
    '2027-01-20' => ['auraiya', 'kanpur-dehat', 'kaushambi', 'chitrakoot', 'hamirpur', 'mahoba', 'mainpuri', 'bhadohi', 'jhansi', 'budaun', 'rampur', 'firozabad', 'chandauli'],
];
