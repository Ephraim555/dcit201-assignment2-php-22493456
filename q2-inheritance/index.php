<?php
// Name: Ephraim Sowah-Ablorh, SID: 22493456, Question 2
declare(strict_types=1);
require_once 'FoodItem.php';
require_once 'SmartPhone.php';

    $fooditem = new FoodItem("Milk", 5.99, "F123", "2028-06-30");
    $fooditem2 = new FoodItem("Bread", 2.49, "F124", "2023-06-15");
    $electronicitem = new ElectronicItem("Laptop", 1499.99, "E789", 12);
    $smartphone = new SmartPhone("iPhone 12", 999.99, "S456", 24, 128);

    echo $fooditem->getSummary() . "\n";
    echo $fooditem2->getSummary() . "\n";
    echo $electronicitem->getSummary() . "\n";
    echo $smartphone->getSummary() . "\n";

    echo "Is the first food item expired? " . ($fooditem->isExpired("2023-06-01") ? "Yes" : "No") . "\n";
    echo "Is the second food item expired? " . ($fooditem2->isExpired("2023-06-16") ? "Yes" : "No") . "\n";
    echo"\n";
    echo " -----Applying 10% discount on smartphone ----" . "\n";
    $smartphone->applyDiscount(10);
    echo $smartphone->getSummary() . "\n";

    if ($smartphone instanceof Product){
        echo "Smartphone is an instance of Product!";
    } else {
        echo "Smartphone is not an instance of Product!";
    }
    echo "\n";
    echo "Parent class of Smartphone: ";
    echo get_parent_class($smartphone) . "\n";
    echo "Parent class of Electronic Item: ";
    echo get_parent_class($electronicitem);
?>