<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 4
declare(strict_types=1);

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

$rows = [
    ['Name' => 'John Doe', 'Score' => 30],
    ['Name' => 'Jane Smith', 'Score' => 25],
    ['Name' => 'Alice Johnson', 'Score' => 35]

];

$csvExporter = new CsvExporter("CSV Report", "2026-10-01");
$markdownExporter = new MarkdownExporter("Markdown Report", "2026-10-01");

echo $csvExporter->export($rows) . "\n";
echo $markdownExporter->export($rows) . "\n";

echo "Saved to:\n";
echo saveReport($csvExporter, $rows, "csvreport") . "\n";
echo saveReport($markdownExporter, $rows, "markdownreport") . "\n";

try {
    $report = new ReportExporter("Invalid Report", "2026-10-01");
} catch (Error $e) {
    echo "Error: " . $e->getMessage();
}
?>