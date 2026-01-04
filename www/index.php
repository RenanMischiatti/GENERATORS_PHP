<?php

declare(strict_types=1);

require_once __DIR__ . '/Integration/DataXML.php';
require_once __DIR__ . '/Integration/DataAPI.php';

function mem(string $label): void
{
    echo $label . ': '
        . round(memory_get_usage(true) / 1024 / 1024, 2)
        . " MB\n";
}

$xmlIntegration = new DataXML();
$apiIntegration = new DataAPI();

$data = [
    'XML' => $xmlIntegration->get(),
    'API' => $apiIntegration->get()
];

mem("Memória inicial");

foreach ($data as $source => $records) {

    echo "\n=== Source: {$source} ===\n";
    mem("Antes de consumir");

    $total = 0.0;
    $count = 0;

    foreach ($records as $record) {
        $total += $record['valor'];
        $count++;

        // Log a cada 100k (opcional, mas didático)
        if ($count % 100_000 === 0) {
            mem("Processados {$count}");
        }
    }

    $average = $count > 0 ? $total / $count : 0;

    mem("Após consumir");

    echo "Total Orders: {$count}\n";
    echo "Total Value: " . number_format($total, 2) . "\n";
    echo "Average Value: " . number_format($average, 2) . "\n";
}

echo "\nPico de memória: "
    . round(memory_get_peak_usage(true) / 1024 / 1024, 2)
    . " MB\n";
