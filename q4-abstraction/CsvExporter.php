<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 4
declare(strict_types=1);
require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter{

    #[Override]
    public function formatHeader(array $columns): string
    {
        return implode(", ", $columns);
    }

    #[Override]
    public function formatRow(array $row): string
    {
       return implode(",", $row);
    }

    #[Override]
    public function getFileExtension(): string
    {
        return "csv";
    }
}

?>