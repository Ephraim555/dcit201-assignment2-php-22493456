<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 3
declare(strict_types=1);
require_once 'PaymentMethod.php';
require_once 'BankTransfer.php';
require_once 'CashPayment.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'Checkout.php';

$bankTransfer = new BankTransfer("GCB Bank");
$cashPayment = new CashPayment();
$mobileMoney = new MobileMoney(Network::MTN, "0241234567");
$cardPayment = new CardPayment("1234567890123456");

$paymentMethods = [$bankTransfer, $cashPayment, $mobileMoney, $cardPayment];

$totalFee = 0;
foreach($paymentMethods as $method){
    echo checkout($method, 200);
    $totalFee += $method->getFee(200);
}
echo "Total Fees: GHS". number_format($totalFee, 2);
echo "\n";

try {
    $mobileMoney = new MobileMoney(Network::Telecel, "33457");
} catch (InvalidArgumentException $e){
    echo $e->getMessage();
}
?>