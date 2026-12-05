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

function schema_offer_catalog($place = 'Delhi NCR & Outstation', array $items = []) {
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
        '@context' => 'https://schema.org',
        '@type'    => ['MedicalBusiness', 'EmergencyService'],
        '@id'      => SITE_URL . '/#organization',
        'name'     => BRAND,
        'url'      => SITE_URL . '/',
        'logo'     => [
            '@type' => 'ImageObject',
            'url'   => SITE_URL . '/assets/img/emergency-ambulance.webp',
        ],
        'image'       => SITE_URL . '/assets/img/emergency-ambulance.webp',
        'description' => '24/7 ambulance booking and dispatch helpline across Delhi NCR, Uttar Pradesh, Haryana, Bihar and Jharkhand — emergency, ICU, ventilator, cardiac, ALS, BLS, neonatal and air ambulances.',
        'telephone'   => PHONE_DISPLAY,
        'address'     => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => 'Ground Floor, SupremeWork Co-working Space, Plot No. 84, Institutional Area, Sector 32',
            'addressLocality' => 'Gurugram',
            'addressRegion'   => 'Haryana',
            'postalCode'      => '122001',
            'addressCountry'  => 'IN',
        ],
        'areaServed' => ['Delhi', 'Gurugram', 'Noida', 'Greater Noida', 'Ghaziabad', 'Faridabad', 'Uttar Pradesh', 'Haryana', 'Bihar', 'Jharkhand'],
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
        'hasOfferCatalog' => schema_offer_catalog(),
    ];
}

function schema_website() {
    return [
        '@context'   => 'https://schema.org',
        '@type'      => 'WebSite',
        '@id'        => SITE_URL . '/#website',
        'url'        => SITE_URL . '/',
        'name'       => BRAND,
        'inLanguage' => 'en-IN',
        'publisher'  => ['@id' => SITE_URL . '/#organization'],
    ];
}

function schema_webpage($path, $title, $desc, $type = 'WebPage', $imagePath = '/assets/img/emergency-ambulance.webp', array $extra = []) {
    $fullUrl = SITE_URL . $path;
    $page = [
        '@context'   => 'https://schema.org',
        '@type'      => $type,
        '@id'        => $fullUrl . '#webpage',
        'url'        => $fullUrl,
        'name'       => $title,
        'description' => $desc,
        'inLanguage' => 'en-IN',
        'isPartOf'   => ['@id' => SITE_URL . '/#website'],
        'about'      => ['@id' => SITE_URL . '/#organization'],
        'author'     => ['@id' => SITE_URL . '/#organization'],
        'publisher'  => ['@id' => SITE_URL . '/#organization'],
    ];
    if ($imagePath !== '') {
        $page['primaryImageOfPage'] = [
            '@type' => 'ImageObject',
            'url'   => SITE_URL . $imagePath,
        ];
    }
    return array_merge($page, $extra);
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
