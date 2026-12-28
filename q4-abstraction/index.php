<?php
// Name: Maron Kabukuor Amenyah
// Student ID: 22487509
// Question: 4

declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir('output')) {
        mkdir('output');
    }
    $path = "output/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}

$rows = [
    ['ID' => '10234567', 'Name' => 'Selorm Agbeko', 'Lab 1' => 78, 'Lab 2' => 85],
    ['ID' => '10345678', 'Name' => 'Naa Lartey', 'Lab 1' => 64, 'Lab 2' => 71.5],
    ['ID' => '10456789', 'Name' => 'Daniel Tetteh', 'Lab 1' => 90, 'Lab 2' => 88],
];

$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-28');
$markdown = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28');

echo "CSV:\n" . $csv->export($rows) . "\n";
echo "Markdown:\n" . $markdown->export($rows) . "\n";

echo 'Saved: ' . saveReport($csv, $rows, 'lab-scores') . "\n";
echo 'Saved: ' . saveReport($markdown, $rows, 'lab-scores') . "\n";

try {
    $csv->export([]);
} catch (InvalidArgumentException $e) {
    echo "Empty report: {$e->getMessage()}\n";
}

try {
    new ReportExporter('Test', '2026-12-28');
} catch (Error $e) {
    echo "Abstract class: {$e->getMessage()}\n";
}