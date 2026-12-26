<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 3
declare(strict_types=1);
require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod{

    function __construct(private string $cardNumber)
    {
    }

    #[Override]
    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }

    #[Override]
    public function getName(): string
    {
        return "Card. Ends with: ".substr($this->cardNumber, -4);
    }
}
?>