<?php
$provinces = json_decode(file_get_contents('https://emsifa.github.io/api-wilayah-indonesia/api/provinces.json'), true);
$allCities = [];
foreach ($provinces as $prov) {
    $cities = json_decode(file_get_contents('https://emsifa.github.io/api-wilayah-indonesia/api/regencies/' . $prov['id'] . '.json'), true);
    if ($cities) {
        foreach ($cities as $city) {
            $allCities[] = $city['name'];
        }
    }
}
sort($allCities);
file_put_contents('public/kota.json', json_encode($allCities));
echo "Loaded " . count($allCities) . " cities.\n";
