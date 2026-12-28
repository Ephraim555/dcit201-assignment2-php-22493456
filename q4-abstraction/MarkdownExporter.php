<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 4
declare(strict_types=1);

require_once 'ReportExporter.php';
class MarkdownExporter extends ReportExporter{
    #[Override]
    public function formatHeader(array $columns): string
    {
        return "# ". $this->title."\n\n" . "| ". implode(" | " , $columns)." |" ."\n" ."| ". implode(" | ", array_fill(0, count($columns), "---")). " |" ;
    }
    #[Override]
    public function formatRow(array $row): string
    {
        return "| ". implode(" | " , $row)." |";
    }
    #[Override]
    public function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }
    #[Override]
    public function getFileExtension(): string
    {
        return "md";
    }
}
?>