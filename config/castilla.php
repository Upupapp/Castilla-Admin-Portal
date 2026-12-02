<?php

// Static reference data for the Municipality of Castilla, Sorsogon.
// Not a model/business logic — just shared config consumed by Blade views.

return [
    'municipality' => 'Castilla',
    'province' => 'Sorsogon',
    'region' => 'Region V (Bicol Region)',

    'barangays' => [
        'Amomonting',
        'Bagalayag',
        'Bagong Sirang',
        'Bonga',
        'Buenavista',
        'Burabod',
        'Caburacan',
        'Canjela',
        'Cogon',
        'Cumadcad',
        'Dangcalan',
        'Dinapa',
        'La Union',
        'Libtong',
        'Loreto',
        'Macalaya',
        'Maracabac',
        'Mayon',
        'Maypangi',
        'Milagrosa',
        'Miluya',
        'Monte Carmelo',
        'Oras',
        'Pandan',
        'Poblacion',
        'Quirapi',
        'Saclayan',
        'Salvacion',
        'San Isidro',
        'San Rafael',
        'San Roque',
        'San Vicente',
        'Sogoy',
        'Tomalaytay',
    ],

    // ── Demo profile (read by the in-browser demo backend, resources/js/api/demo,
    // through scripts/demo-fixtures.php; no Blade view reads these keys). ──────
    // Sample values for demo mode, not official figures: the officials are
    // placeholder names, the populations are sample figures, and each barangay's lat/lng is an APPROXIMATE point near
    // the town centre (resources/js/sakuna-map.js HOME) so the Sakuna map has
    // pins. Replace them with surveyed values before real use.
    'center' => ['lat' => 12.9556, 'lng' => 123.8767],

    'officials' => [
        'mayor' => 'Hon. Antonio R. Bautista',
        'vice_mayor' => 'Hon. Lorna D. Espinosa',
        'term' => '2025–2028',
    ],

    'population' => [
        '2020' => 65729,
        '2024' => 67306,
    ],

    // Only the number Castilla's own materials already publish; the demo adds
    // the national 911 itself.
    'hotlines' => [
        ['office' => 'Castilla MDRRMO', 'number' => '(056) 333-1090'],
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

    // population_2020 (sample, sums to 65,729) and an approximate point.
    'barangay_profiles' => [
        'Amomonting' => ['poblacion' => false, 'population_2020' => 900, 'lat' => 12.9537, 'lng' => 123.8649],
        'Bagalayag' => ['poblacion' => false, 'population_2020' => 1297, 'lat' => 12.9410, 'lng' => 123.8729],
        'Bagong Sirang' => ['poblacion' => false, 'population_2020' => 1694, 'lat' => 12.9472, 'lng' => 123.8575],
        'Bonga' => ['poblacion' => false, 'population_2020' => 2091, 'lat' => 12.9351, 'lng' => 123.8640],
        'Buenavista' => ['poblacion' => false, 'population_2020' => 2488, 'lat' => 12.9371, 'lng' => 123.8538],
        'Burabod' => ['poblacion' => false, 'population_2020' => 985, 'lat' => 12.9330, 'lng' => 123.8516],
        'Caburacan' => ['poblacion' => false, 'population_2020' => 1382, 'lat' => 12.9249, 'lng' => 123.8554],
        'Canjela' => ['poblacion' => false, 'population_2020' => 1779, 'lat' => 12.9360, 'lng' => 123.8374],
        'Cogon' => ['poblacion' => false, 'population_2020' => 2176, 'lat' => 12.9127, 'lng' => 123.8630],
        'Cumadcad' => ['poblacion' => false, 'population_2020' => 2573, 'lat' => 12.9446, 'lng' => 123.8238],
        'Dangcalan' => ['poblacion' => false, 'population_2020' => 1070, 'lat' => 12.9025, 'lng' => 123.8767],
        'Dinapa' => ['poblacion' => false, 'population_2020' => 1467, 'lat' => 12.9427, 'lng' => 123.8146],
        'La Union' => ['poblacion' => false, 'population_2020' => 1864, 'lat' => 12.9414, 'lng' => 123.8722],
        'Libtong' => ['poblacion' => false, 'population_2020' => 2261, 'lat' => 12.9464, 'lng' => 123.8582],
        'Loreto' => ['poblacion' => false, 'population_2020' => 2658, 'lat' => 12.9359, 'lng' => 123.8630],
        'Macalaya' => ['poblacion' => false, 'population_2020' => 1155, 'lat' => 12.9362, 'lng' => 123.8551],
        'Maracabac' => ['poblacion' => false, 'population_2020' => 1552, 'lat' => 12.9344, 'lng' => 123.8505],
        'Mayon' => ['poblacion' => false, 'population_2020' => 1949, 'lat' => 12.9242, 'lng' => 123.8574],
        'Maypangi' => ['poblacion' => false, 'population_2020' => 2346, 'lat' => 12.9380, 'lng' => 123.8366],
        'Milagrosa' => ['poblacion' => false, 'population_2020' => 2743, 'lat' => 12.9124, 'lng' => 123.8656],
        'Miluya' => ['poblacion' => false, 'population_2020' => 1240, 'lat' => 12.9472, 'lng' => 123.8235],
        'Monte Carmelo' => ['poblacion' => false, 'population_2020' => 1637, 'lat' => 12.9028, 'lng' => 123.8736],
        'Oras' => ['poblacion' => false, 'population_2020' => 2034, 'lat' => 12.9399, 'lng' => 123.8158],
        'Pandan' => ['poblacion' => false, 'population_2020' => 2431, 'lat' => 12.9419, 'lng' => 123.8715],
        'Poblacion' => ['poblacion' => true, 'population_2020' => 5240, 'lat' => 12.9556, 'lng' => 123.8767],
        'Quirapi' => ['poblacion' => false, 'population_2020' => 1325, 'lat' => 12.9368, 'lng' => 123.8621],
        'Saclayan' => ['poblacion' => false, 'population_2020' => 1722, 'lat' => 12.9354, 'lng' => 123.8565],
        'Salvacion' => ['poblacion' => false, 'population_2020' => 2119, 'lat' => 12.9358, 'lng' => 123.8496],
        'San Isidro' => ['poblacion' => false, 'population_2020' => 2516, 'lat' => 12.9236, 'lng' => 123.8593],
        'San Rafael' => ['poblacion' => false, 'population_2020' => 1013, 'lat' => 12.9400, 'lng' => 123.8359],
        'San Roque' => ['poblacion' => false, 'population_2020' => 1410, 'lat' => 12.9122, 'lng' => 123.8682],
        'San Vicente' => ['poblacion' => false, 'population_2020' => 1807, 'lat' => 12.9497, 'lng' => 123.8234],
        'Sogoy' => ['poblacion' => false, 'population_2020' => 2204, 'lat' => 12.9033, 'lng' => 123.8706],
        'Tomalaytay' => ['poblacion' => false, 'population_2020' => 2601, 'lat' => 12.9371, 'lng' => 123.8170],
    ],
];
