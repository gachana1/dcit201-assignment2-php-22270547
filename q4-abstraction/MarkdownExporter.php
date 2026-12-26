<?php
// Name: Achana Godfred, Student ID: 22270547, Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $line = "| " . implode(" | ", $columns) . " |";
        $divider = "|" . str_repeat(" --- |", count($columns));

        return "# " . $this->title . "\n\n" . $line . "\n" . $divider;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    protected function formatFooter(int $count): string
    {
        // a blank line keeps the footer outside the table
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}