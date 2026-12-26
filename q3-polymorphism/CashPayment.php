<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 3
declare(strict_types=1);
require_once 'PaymentMethod.php';
class CashPayment implements PaymentMethod{
    
#[Override]
	public function getFee(float $amount): float
    {
        return 0.0;
    }
    
    #[Override]
    public function getName(): string
    {
        return "Cash Payment";
    }
}
?>