<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 2
declare(strict_types=1);
require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem{

    function __construct(string $name, float $price, string $sku, int $warrantyMonths, private int $storageSize)
    {
        return parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    #[Override]
    public function getSummary(): string
    {
        return parent::getSummary() . " Storage Size: " . $this->storageSize. " GB";
    }
}
?>