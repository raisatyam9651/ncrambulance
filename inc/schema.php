<?php
/**
 * Structured data (JSON-LD) helpers shared across the entire website.
 * Generates consistent Schema.org graphs linked via @id so search engines can
 * connect the MedicalBusiness/EmergencyService organization, WebSite, Service,
 * WebPage, BreadcrumbList, FAQPage and BlogPosting entities across all URLs.
 */
require_once __DIR__ . '/../config.php';

function schema_hours_24x7() {
    return [
        '@type'     => 'OpeningHoursSpecification',
        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
        'opens'     => '00:00',
        'closes'    => '23:59',
    ];
}

function schema_offer_catalog($place = 'All India & Delhi NCR', array $items = []) {
    if (!$items) {
        $items = [
            'Emergency Ambulance',
            'ICU Ambulance',
            'Ventilator Ambulance',
            'ALS Ambulance',
            'BLS / Oxygen Ambulance',
            'Cardiac Ambulance',
            'Neonatal Ambulance',
            'Air Ambulance',
            'Patient Transfer Ambulance',
            'Dead Body Ambulance (Mortuary Van / Shav Vahan)',
        ];
    }
    return [
        '@type'           => 'OfferCatalog',
        'name'            => 'Ambulance Services in ' . $place,
        'itemListElement' => array_values(array_map(fn($name) => [
            '@type'       => 'Offer',
            'itemOffered' => ['@type' => 'Service', 'name' => $name],
        ], $items)),
    ];
}

function schema_organization() {
    return [
        '@context'      => 'https://schema.org',
        '@type'         => ['MedicalBusiness', 'EmergencyService'],
        '@id'           => SITE_URL . '/#organization',
        'name'          => BRAND,
        'alternateName' => 'NCR Ambulance India',
        'url'           => SITE_URL . '/',
        'logo'          => [
            '@type'  => 'ImageObject',
            'url'    => SITE_URL . '/assets/img/emergency-ambulance.webp',
            'width'  => 1200,
            'height' => 800,
        ],
        'image'             => SITE_URL . '/assets/img/emergency-ambulance.webp',
        'description'       => '24/7 private ambulance and dead body ambulance booking and dispatch helpline across all states and districts of India — emergency, ICU, ventilator, cardiac, ALS, BLS, neonatal, air ambulance and mortuary van (Shav Vahan).',
        'telephone'         => PHONE_DISPLAY,
        'priceRange'        => '₹₹',
        'currenciesAccepted' => 'INR',
        'paymentAccepted'   => 'Cash, UPI, Bank Transfer, Card',
        'address'           => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => 'Ground Floor, SupremeWork Co-working Space, Plot No. 84, Institutional Area, Sector 32',
            'addressLocality' => 'Gurugram',
            'addressRegion'   => 'Haryana',
            'postalCode'      => '122001',
            'addressCountry'  => 'IN',
        ],
        'geo' => [
            '@type'     => 'GeoCoordinates',
            'latitude'  => 28.4446,
            'longitude' => 77.0438,
        ],
        'areaServed' => [
            '@type' => 'Country',
            'name'  => 'India',
        ],
        'knowsAbout' => [
            'Emergency Ambulance Service',
            'ICU Ambulance',
            'Ventilator Ambulance',
            'Cardiac Ambulance',
            'ALS Ambulance',
            'BLS Ambulance',
            'Neonatal Ambulance',
            'Air Ambulance',
            'Patient Transfer Ambulance',
            'Dead Body Ambulance (Mortuary Van / Shav Vahan)',
        ],
        'openingHoursSpecification' => schema_hours_24x7(),
        'contactPoint' => [
            [
                '@type'             => 'ContactPoint',
                'telephone'         => PHONE_TEL,
                'contactType'       => 'emergency',
                'areaServed'        => 'IN',
                'availableLanguage' => ['English', 'Hindi'],
                'hoursAvailable'    => schema_hours_24x7(),
            ],
            [
                '@type'             => 'ContactPoint',
                'telephone'         => PHONE_TEL,
                'url'               => 'https://wa.me/' . WHATSAPP_DIGITS,
                'contactType'       => 'customer support',
                'areaServed'        => 'IN',
                'availableLanguage' => ['English', 'Hindi'],
                'hoursAvailable'    => schema_hours_24x7(),
            ],
        ],
        'potentialAction' => [
            '@type'  => 'ReserveAction',
            'name'   => 'Book 24/7 Ambulance or Dead Body Ambulance',
            'target' => [
                '@type'          => 'EntryPoint',
                'urlTemplate'    => 'tel:' . PHONE_TEL,
                'actionPlatform' => [
                    'http://schema.org/DesktopWebPlatform',
                    'http://schema.org/MobileWebPlatform',
                ],
            ],
        ],
        'hasOfferCatalog' => schema_offer_catalog(),
    ];
}

function schema_website() {
    return [
        '@context'    => 'https://schema.org',
        '@type'       => 'WebSite',
        '@id'         => SITE_URL . '/#website',
        'url'         => SITE_URL . '/',
        'name'        => BRAND,
        'description' => '24/7 Private Ambulance & Dead Body Ambulance Booking Helpline across India.',
        'inLanguage'  => 'en-IN',
        'publisher'   => ['@id' => SITE_URL . '/#organization'],
    ];
}

function schema_webpage($path, $title, $desc, $type = 'WebPage', $imagePath = '/assets/img/emergency-ambulance.webp', array $extra = []) {
    $fullUrl = SITE_URL . $path;
    $page = [
        '@context'    => 'https://schema.org',
        '@type'       => $type,
        '@id'         => $fullUrl . '#webpage',
        'url'         => $fullUrl,
        'name'        => $title,
        'description' => $desc,
        'inLanguage'  => 'en-IN',
        'isPartOf'    => ['@id' => SITE_URL . '/#website'],
        'about'       => ['@id' => SITE_URL . '/#organization'],
        'author'      => ['@id' => SITE_URL . '/#organization'],
        'publisher'   => ['@id' => SITE_URL . '/#organization'],
        'speakable'   => [
            '@type'       => 'SpeakableSpecification',
            'cssSelector' => ['h1', '.hp-lead', '.lp-lead', '.lp-faq'],
        ],
    ];
    if ($imagePath !== '') {
        $page['primaryImageOfPage'] = [
            '@type' => 'ImageObject',
            'url'   => SITE_URL . $imagePath,
        ];
    }
    return array_merge($page, $extra);
}

function schema_howto_booking($place, $serviceName = 'Ambulance', $url = '/', $isDeadBody = false) {
    $fullUrl = SITE_URL . $url;
    $steps = $isDeadBody ? [
        ['Call or WhatsApp', 'Call ' . PHONE_DISPLAY . ' or send a WhatsApp message. Our Dead Body Ambulance helpline is answered 24 hours a day.'],
        ['Share pickup & destination', 'Tell us the pickup location in ' . $place . ', whether a freezer box or AC mortuary van is needed, and the destination.'],
        ['Vehicle & fare confirmed', 'We confirm the nearest available Dead Body Ambulance, transparent fare and the driver\'s contact number before dispatch.'],
        ['Respectful transport', 'The vehicle arrives with trained staff to transport the mortal remains safely and respectfully to the destination.'],
    ] : [
        ['Call or WhatsApp', 'Call ' . PHONE_DISPLAY . ' or send a WhatsApp message. The helpline is answered 24 hours a day.'],
        ['Share location & condition', 'Tell us the pickup point in ' . $place . ', the patient\'s condition and the destination hospital.'],
        ['Ambulance confirmed', 'We confirm the nearest suitable ambulance, the fare and the driver\'s contact number before dispatch.'],
        ['Safe transfer', 'The crew takes the patient to the hospital. Our desk stays reachable until the trip is complete.'],
    ];
    $list = [];
    foreach ($steps as $i => [$name, $text]) {
        $list[] = [
            '@type'    => 'HowToStep',
            'position' => $i + 1,
            'name'     => $name,
            'text'     => $text,
            'url'      => $fullUrl . '#book-steps',
        ];
    }
    return [
        '@context'    => 'https://schema.org',
        '@type'       => 'HowTo',
        '@id'         => $fullUrl . '#howto',
        'name'        => "How to book $serviceName in $place",
        'description' => "Step-by-step guide to booking a 24/7 $serviceName in $place via " . BRAND . " (" . PHONE_DISPLAY . ").",
        'totalTime'   => 'PT5M',
        'step'        => $list,
    ];
}

function schema_faq_items(array $faqs) {
    $seen = [];
    $main = [];
    foreach ($faqs as [$q, $a]) {
        $q = trim((string)$q);
        $a = trim((string)$a);
        if ($q === '' || $a === '' || isset($seen[$q])) continue;
        $seen[$q] = true;
        $main[] = [
            '@type'          => 'Question',
            'name'           => $q,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a],
        ];
    }
    if (!$main) return null;
    return [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => $main,
    ];
}

/** Extract visible <details data-faq> questions and answers from a legacy static PHP file. */
function schema_extract_faqs_from_file($filePath) {
    if (!is_file($filePath)) return [];
    $src = (string)file_get_contents($filePath);
    if (!preg_match_all('/<details data-faq[^>]*>.*?<summary[^>]*>(.*?)<svg.*?<p[^>]*>(.*?)<\/p>/s', $src, $m, PREG_SET_ORDER)) {
        return [];
    }
    $out = [];
    foreach ($m as $row) {
        $q = html_entity_decode(trim(strip_tags($row[1])), ENT_QUOTES, 'UTF-8');
        $a = html_entity_decode(trim(strip_tags($row[2])), ENT_QUOTES, 'UTF-8');
        if ($q !== '' && $a !== '') $out[] = [$q, $a];
    }
    return $out;
}
