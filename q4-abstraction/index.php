<?php
// Name: Abofour Ferdinard Kumi
// Student ID: 22483364
// Question 4: Abstraction

declare(strict_types=1);

require_once __DIR__ . '/exporters.php';

$rows = [
    ['ID' => '22483364', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '11111111', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['ID' => '22222222', 'Name' => 'Esi Owusu', 'Score' => 91],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-24'),
    new MarkdownExporter('Lab Scores', '2026-12-24'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Test', '2026-12-24');
} catch (Error $e) {
    echo "{$e->getMessage()}\n";
}