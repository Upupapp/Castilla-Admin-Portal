<?php

// Static reference data for the Municipality of Esperanza, Masbate.
// Not a model/business logic — just shared config consumed by Blade views.

return [
    'municipality' => 'Esperanza',
    'province' => 'Masbate',
    'region' => 'Region V (Bicol Region)',

    'barangays' => [
        'Agoho',
        'Almero',
        'Baras',
        'Domorog',
        'Guadalupe',
        'Iligan',
        'Labangtaytay',
        'Labrador',
        'Libertad',
        'Magsaysay',
        'Masbaranon',
        'Poblacion',
        'Potingbato',
        'Rizal',
        'San Roque',
        'Santiago',
        'Sorosimbajan',
        'Tawad',
        'Tunga',
        'Villa',
    ],

    // ── Demo profile (read by the in-browser demo backend, resources/js/api/demo,
    // through scripts/demo-fixtures.php; no Blade view reads these keys). ──────
    // Sample values for demo mode, not official figures: the officials are
    // placeholder names, the population follows the "17,500+ residents" on the
    // sign-in screen, and each barangay's lat/lng is an APPROXIMATE point near
    // the town centre (resources/js/sakuna-map.js HOME) so the Sakuna map has
    // pins. Replace them with surveyed values before real use.
    'center' => ['lat' => 11.7369622, 'lng' => 124.041699],

    'officials' => [
        'mayor' => 'Hon. Antonio R. Bautista',
        'vice_mayor' => 'Hon. Lorna D. Espinosa',
        'term' => '2025–2028',
    ],

    'population' => [
        '2020' => 17550,
        '2024' => 17980,
    ],

    // Only the number Esperanza's own materials already publish; the demo adds
    // the national 911 itself.
    'hotlines' => [
        ['office' => 'Esperanza MDRRMO', 'number' => '(056) 333-1090'],
    ],

    'offices' => [
        'Office of the Municipal Mayor',
        'Office of the Municipal Vice Mayor / Sangguniang Bayan',
        'Municipal Disaster Risk Reduction and Management Office (MDRRMO)',
        'Municipal Social Welfare and Development Office (MSWDO)',
        'Rural Health Unit / Municipal Health Office',
        'Office of the Municipal Agriculturist',
        "Municipal Treasurer's Office",
        "Municipal Assessor's Office",
        'Municipal Accounting Office',
        'Municipal Budget Office',
        'Municipal Planning and Development Office (MPDO)',
        'Municipal Engineering Office',
        'Municipal Civil Registrar',
        'Human Resource Management Office (HRMO)',
        'General Services Office (GSO)',
        'Municipal Environment and Natural Resources Office (MENRO)',
        'Municipal Tourism Office',
        'Public Employment Service Office (PESO)',
        'Business Permits and Licensing Office (BPLO)',
    ],

    // population_2020 (sample, sums to 17,550) and an approximate point.
    'barangay_profiles' => [
        'Agoho' => ['poblacion' => false, 'population_2020' => 640, 'lat' => 11.7262, 'lng' => 124.0242],
        'Almero' => ['poblacion' => false, 'population_2020' => 690, 'lat' => 11.7580, 'lng' => 124.0225],
        'Baras' => ['poblacion' => false, 'population_2020' => 720, 'lat' => 11.7625, 'lng' => 124.0180],
        'Domorog' => ['poblacion' => false, 'population_2020' => 680, 'lat' => 11.7445, 'lng' => 124.0080],
        'Guadalupe' => ['poblacion' => false, 'population_2020' => 980, 'lat' => 11.7448, 'lng' => 124.0352],
        'Iligan' => ['poblacion' => false, 'population_2020' => 860, 'lat' => 11.7335, 'lng' => 124.0360],
        'Labangtaytay' => ['poblacion' => false, 'population_2020' => 1120, 'lat' => 11.7470, 'lng' => 124.0228],
        'Labrador' => ['poblacion' => false, 'population_2020' => 830, 'lat' => 11.7228, 'lng' => 124.0185],
        'Libertad' => ['poblacion' => false, 'population_2020' => 610, 'lat' => 11.7195, 'lng' => 124.0128],
        'Magsaysay' => ['poblacion' => false, 'population_2020' => 820, 'lat' => 11.7365, 'lng' => 124.0040],
        'Masbaranon' => ['poblacion' => false, 'population_2020' => 650, 'lat' => 11.7560, 'lng' => 124.0050],
        'Poblacion' => ['poblacion' => true, 'population_2020' => 2450, 'lat' => 11.7370, 'lng' => 124.0417],
        'Potingbato' => ['poblacion' => false, 'population_2020' => 780, 'lat' => 11.7395, 'lng' => 124.0190],
        'Rizal' => ['poblacion' => false, 'population_2020' => 890, 'lat' => 11.7300, 'lng' => 124.0300],
        'San Roque' => ['poblacion' => false, 'population_2020' => 1180, 'lat' => 11.7405, 'lng' => 124.0385],
        'Santiago' => ['poblacion' => false, 'population_2020' => 760, 'lat' => 11.7535, 'lng' => 124.0270],
        'Sorosimbajan' => ['poblacion' => false, 'population_2020' => 670, 'lat' => 11.7480, 'lng' => 123.9990],
        'Tawad' => ['poblacion' => false, 'population_2020' => 720, 'lat' => 11.7490, 'lng' => 124.0310],
        'Tunga' => ['poblacion' => false, 'population_2020' => 560, 'lat' => 11.7310, 'lng' => 124.0090],
        'Villa' => ['poblacion' => false, 'population_2020' => 940, 'lat' => 11.7530, 'lng' => 124.0150],
    ],
];
