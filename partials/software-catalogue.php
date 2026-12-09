<?php
// The navigation and directory share one catalogue so every landing page is discoverable.
function rp_software_catalogue(): array
{
    static $catalogue;
    if ($catalogue !== null) return $catalogue;

    $main = json_decode(file_get_contents(__DIR__ . '/industry-pages.json'), true, 512, JSON_THROW_ON_ERROR);
    $niches = json_decode(file_get_contents(__DIR__ . '/niche-pages.json'), true, 512, JSON_THROW_ON_ERROR);
    $catalogue = [
        'main' => ['title' => 'Main industries', 'pages' => []],
        'equipment' => ['title' => 'Equipment workshops', 'pages' => []],
        'electronics' => ['title' => 'Electronics workshops', 'pages' => []],
        'specialist' => ['title' => 'Specialist repairs', 'pages' => []],
    ];
    foreach (['shoe', 'bag', 'tailor', 'watch', 'jewellery', 'dry-cleaning', 'bike', 'phone', 'computer'] as $key) {
        $catalogue['main']['pages'][] = $main[$key];
    }
    foreach ($niches as $page) $catalogue[$page['group']]['pages'][] = $page;
    return $catalogue;
}
