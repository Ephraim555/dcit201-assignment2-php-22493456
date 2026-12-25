<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 2
declare(strict_types=1);
require_once 'Product.php';
class ElectronicItem extends Product{
    
    function __construct(string $name, float $price, string $sku, protected int $warrantyMonths)
    {
        return parent::__construct($name, $price, $sku);
    }

    #[Override]
    function getSummary(): string
    {
        return parent::getSummary() . " Warranty: " . $this->warrantyMonths. " months";
    }
}
?>
