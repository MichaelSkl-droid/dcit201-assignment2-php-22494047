<?php
// Name: Letsukuma Michael Seyram | Student ID: 22494047 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $separator = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n" . $this->formatRow($columns) . "\n" . $this->formatRow($separator);
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    // The blank line stops the footer from becoming part of the table.
    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}