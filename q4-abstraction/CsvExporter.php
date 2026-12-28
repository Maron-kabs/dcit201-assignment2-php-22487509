<?php
// Name: Maron Kabukuor Amenyah
// Student ID: 22487509
// Question: 4

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns) . "\n";
    }

    protected function formatRow(array $row): string
    {
        return implode(',', $row) . "\n";
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}