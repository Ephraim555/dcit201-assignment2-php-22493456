<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 3
declare(strict_types=1);
require_once 'PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string{
    return "Amount: GHS". number_format($amount, 2). "\n" . "Payment Method: ". $method->getName() . "\n". "Fee: GHS" . number_format($method->getFee($amount), 2)."\n" . "Total: GHS". number_format($amount + $method->getFee($amount), 2) ."\n". "\n";
}
?>