<?php
// Name: Achana Godfred, Student ID: 22270547, Question 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ["ID" => "10000001", "Name" => "Ama Mensah", "Score" => 85],
    ["ID" => "10000002", "Name" => "Kofi Boateng", "Score" => 72],
    ["ID" => "10000003", "Name" => "Efua Sam", "Score" => 64],
];

$date = date("Y-m-d");
$exporters = [
    new CsvExporter("Lab Scores", $date),
    new MarkdownExporter("Lab Scores", $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    $path = saveReport($exporter, $rows, "lab-scores");
    echo "Saved: output/" . basename($path) . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter("Lab Scores", $date);
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}