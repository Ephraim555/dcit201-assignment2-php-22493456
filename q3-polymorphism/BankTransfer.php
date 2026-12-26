<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 3
declare(strict_types=1);
require_once 'PaymentMethod.php';

class BankTransfer implements PaymentMethod{
    function __construct(private string $bankName){}

    #[Override]
    public function getFee(float $amount): float
    {
        return 3.50;
    }

    #[Override]
    public function getName(): string
    {
        return "Bank Name: ".$this->bankName;
    }
}
?>