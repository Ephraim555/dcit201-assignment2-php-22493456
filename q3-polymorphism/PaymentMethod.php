<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 2
declare(strict_types=1);

interface PaymentMethod{
    public function getName():string;
    public function getFee(float $amount):float;
}
?>