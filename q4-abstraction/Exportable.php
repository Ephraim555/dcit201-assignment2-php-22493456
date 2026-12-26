<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 4
declare(strict_types=1);

interface Exportable{
    public function export(): string;
    public function getFileExtension(): string;
}

?>