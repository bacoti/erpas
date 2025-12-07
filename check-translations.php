#!/usr/bin/env php
<?php

/**
 * Script untuk mengecek terjemahan yang hilang
 * 
 * Usage: php check-translations.php
 */

$enFile = __DIR__ . '/resources/data/lang/en.json';
$idFile = __DIR__ . '/resources/data/lang/id.json';

if (!file_exists($enFile)) {
    echo "Error: File en.json tidak ditemukan di $enFile\n";
    exit(1);
}

if (!file_exists($idFile)) {
    echo "Error: File id.json tidak ditemukan di $idFile\n";
    exit(1);
}

$enTranslations = json_decode(file_get_contents($enFile), true);
$idTranslations = json_decode(file_get_contents($idFile), true);

if (!$enTranslations || !$idTranslations) {
    echo "Error: Gagal membaca file JSON\n";
    exit(1);
}

echo "===========================================\n";
echo "CHECK TERJEMAHAN BAHASA INDONESIA\n";
echo "===========================================\n\n";

echo "Total terjemahan dalam en.json: " . count($enTranslations) . "\n";
echo "Total terjemahan dalam id.json: " . count($idTranslations) . "\n\n";

// Cari kata yang ada di en.json tapi tidak ada di id.json
$missingInId = array_diff_key($enTranslations, $idTranslations);

if (empty($missingInId)) {
    echo "✓ Semua kata dari en.json sudah ada terjemahannya di id.json\n\n";
} else {
    echo "✗ Ditemukan " . count($missingInId) . " kata yang belum diterjemahkan:\n\n";
    
    foreach ($missingInId as $key => $value) {
        echo "  - \"$key\": \"$value\" (belum diterjemahkan)\n";
    }
    
    echo "\n";
    echo "Tambahkan kata-kata berikut ke file id.json:\n\n";
    echo json_encode($missingInId, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
}

// Cari kata yang ada di id.json tapi tidak ada di en.json (mungkin typo atau tidak diperlukan)
$extraInId = array_diff_key($idTranslations, $enTranslations);

if (!empty($extraInId)) {
    echo "⚠ Ditemukan " . count($extraInId) . " kata di id.json yang tidak ada di en.json:\n\n";
    
    foreach ($extraInId as $key => $value) {
        echo "  - \"$key\": \"$value\"\n";
    }
    
    echo "\n";
}

// Cari kata yang identik (belum diterjemahkan dengan benar)
$identical = [];
foreach ($idTranslations as $key => $value) {
    if (isset($enTranslations[$key]) && strtolower($value) === strtolower($enTranslations[$key])) {
        $identical[$key] = $value;
    }
}

if (!empty($identical)) {
    echo "⚠ Ditemukan " . count($identical) . " kata yang mungkin belum diterjemahkan (sama dengan bahasa Inggris):\n\n";
    
    foreach ($identical as $key => $value) {
        echo "  - \"$key\": \"$value\"\n";
    }
    
    echo "\n";
}

echo "===========================================\n";
echo "SELESAI\n";
echo "===========================================\n";

exit(empty($missingInId) ? 0 : 1);
