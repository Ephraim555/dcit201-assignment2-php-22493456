<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 4
declare(strict_types=1);

require_once 'Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string{
    if (!is_dir("output")){
        mkdir("output");
    }

    $path = "output/". $basename . "." . $e->getFileExtension();

    file_put_contents($path, $e->export($rows));

    return $path;
}
?>