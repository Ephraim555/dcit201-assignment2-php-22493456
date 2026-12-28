<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 4
declare(strict_types=1);
require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable{
    use Timestampable;
   
    function __construct(protected string $title, protected string $date){}

    public abstract function formatHeader(array $columns): string;
    public abstract function formatRow(array $row): string;

    public function formatFooter(int $count): string{
        return "Records: " .$count."\n" .$this->stamp($this->date);
    }

    #[Override]
    final public function export(array $rows): string
    {
        $text = $this->formatHeader(array_keys($rows[0]))."\n";
         foreach ($rows as $row){
            $text .= $this->formatRow($row)."\n";
            }
        $text .= $this->formatFooter(count($rows))."\n";

        return $text;
    }
}
?>