<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 3
declare(strict_types=1);

function checkout(PaymentMethod $method, float $amount): string{
    return "Amount: ". $amount. "\n" . "Payment Method: ". $method->getName() . "\n". "Fee: " . $method->getFee($amount)."\n" . "Total: ".($amount - $method->getFee($amount));
}
?>