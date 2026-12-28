<?php
// Name: Maron Kabukuor Amenyah
// Student ID: 22487509
// Question: 4

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $dashes = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n"
            . '| ' . implode(' | ', $columns) . " |\n"
            . '| ' . implode(' | ', $dashes) . " |\n";
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . " |\n";
    }

    protected function formatFooter(int $count): string
    {
        // The blank line stops the footer becoming part of the table
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}