<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 3
declare(strict_types=1);

class CardPayment implements PaymentMethod{

    function __construct(private string $cardname)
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
        return substr($this->cardname, -4);
    }
}
?>