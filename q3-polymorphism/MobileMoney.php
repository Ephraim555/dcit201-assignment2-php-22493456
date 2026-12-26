<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 3
declare(strict_types=1);
require_once 'Network.php';
require_once 'PaymentMethod.php';
class MobileMoney implements PaymentMethod{
    
    function __construct(private Network $network, private string $phone)
    {
        if (!preg_match('/^0\d{9}$/D', $phone)){
            throw new InvalidArgumentException("Phone number must be 10 digits starting with 0 got " .$phone);
        }
    }

    #[Override]
    public function getFee(float $amount): float{
        return 0.01 * $amount;
    }
    #[Override]
    public function getName(): string
    {
        return "Mobile Money "."\n". "Network: ".$this->network->value;
    }
}
?>