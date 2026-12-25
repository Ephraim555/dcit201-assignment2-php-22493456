<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 2
declare(strict_types=1);
require_once 'Product.php';
class FoodItem extends Product{
    // private string $expiryDate;
    function __construct( string $name, float $price, string $sku, private string $expiryDate) {
        parent::__construct($name, $price, $sku);
        // $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool{
        return $this->expiryDate < $today;
    }
}
?>