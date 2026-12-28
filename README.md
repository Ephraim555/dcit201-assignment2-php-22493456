# DCIT 201 Assignment 2: Object-Oriented Programming Principles in PHP

- **Name:** Ephraim Sowah-Ablorh
- **Student ID:** 22493456
- **Repository:** https://github.com/Ephraim555/dcit201-assignment2-php-22493456

Run each question starting from the main folder of the repository.

## Question 1: Encapsulation

**How to run:**

```
cd q1-encapsulation
php index.php
```

**Output:**

```
MATH 101: 85.5 successfully added!
DCIT 440: 77.5 successfully added!
CBAS 340: 97 successfully added!
Invalid score added for STAT 230. Score must be between 0 and 100
MATH 101 has already been added! 

Course Code must match '*four capital letters, a space  and three digits*' format. Invalid course code added: Dcit 0y1
Average Score: 86.67
Grade for DCIT 440: B+
Grade for STAT 230: N/A
Grade for CBAS 340: A
Name: John Doe
Score for DCIT 440: 77.5
Course Count: 3
Name must not be empty
Cannot access private property StudentRecord::$scores
Cannot modify readonly property StudentRecord::$studentId
ID must be exactly 8 digits
```

**Difference between `private` and `readonly`:**

`private` controls access: the property or method can only be used by code inside the class that declares it.

`readonly` controls modification: once the property has been set, it cannot be changed again, even inside the class.

**Why `$studentId` is public and readonly while `$scores` is private:**

`$studentId` is public so that other code can read it, and readonly so that it cannot be changed once it has been set.

`$scores` is private so that code outside the class cannot access it directly. Scores can only be added through `addScore()`, which validates them first.

## Question 2: Inheritance

**How to run:**

```
cd q2-inheritance
php index.php
```

**Output:**

```
Milk (F123) - GHS 5.99 | Expiry Date: 2028-06-30
Bread (F124) - GHS 2.49 | Expiry Date: 2023-06-15
Laptop (E789) - GHS 1,499.99 | Warranty: 12 months
iPhone 12 (S456) - GHS 999.99 | Warranty: 24 months | Storage Size: 128 GB
Is the first food item expired? No
Is the second food item expired? Yes

 -----Applying 10% discount on smartphone ----
iPhone 12 (S456) - GHS 899.99 | Warranty: 24 months | Storage Size: 128 GB
Smartphone is an instance of Product!
Parent class of Smartphone: ElectronicItem
Parent class of Electronic Item: Product
```

**Why `SmartPhone` can use `$this->name` but not `$this->sku`:**

`$name` is `protected`, so it can be used inside `Product` and all of its child classes, including `SmartPhone`.

`$sku` is `private`, so it can only be used inside `Product` itself. `SmartPhone` can still read the SKU through the inherited public method `getSku()`.

**Error from overriding `getSku()` in `FoodItem`:**

```
PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 20
```

**What the error means:**

`getSku()` is declared `final` in `Product`, so child classes inherit it but cannot override it. This ensures that every product returns its SKU in the same way.

## Question 3: Polymorphism

**How to run:**

```
cd q3-polymorphism
php index.php
```

**Output:**

```
Amount: GHS200.00
Payment Method: GCB Bank
Fee: GHS3.50
Total: GHS203.50

Amount: GHS200.00
Payment Method: Cash Payment
Fee: GHS0.00
Total: GHS200.00

Amount: GHS200.00
Payment Method: Mobile Money 
Network: MTN
Fee: GHS2.00
Total: GHS202.00

Amount: GHS200.00
Payment Method: Card. Ends with: 3456
Fee: GHS5.00
Total: GHS205.00

Total Fees: GHS10.50
Phone number must be 10 digits starting with 0 got 33457
```

**How `checkout()` gives a different result for each object:**

This is polymorphism. `checkout()` accepts any object that implements `PaymentMethod` and calls `$method->getName()` and `$method->getFee($amount)` on it. Each class has its own version of these methods, so PHP runs the version that belongs to the object passed in.

**Supporting a gift voucher (what to add, what not to change):**

I would add a `Voucher` class that implements `PaymentMethod`, with its own `getName()` and `getFee()` methods.

I would not need to change `checkout()`, the `PaymentMethod` interface or the existing payment classes.

## Question 4: Abstraction

**How to run:**

```
cd q4-abstraction
php index.php
```

**Output:**

```
Name,Score
John Doe,30
Jane Smith,25
Alice Johnson,35
Records: 3
Generated on 2026-10-01

# Markdown Report

| Name | Score |
| --- | --- |
| John Doe | 30 |
| Jane Smith | 25 |
| Alice Johnson | 35 |

Records: 3
Generated on 2026-10-01

Saved to:
output/csvreport.csv
output/markdownreport.md
Error: Cannot instantiate abstract class ReportExporter
```

**Why `export()` is final while `formatHeader()` and `formatRow()` are abstract:**

`export()` is final so that the order of the steps (header, rows, footer) stays the same and cannot be changed by child classes.

`formatHeader()` and `formatRow()` are abstract because the formatting is different for each file type. Every concrete class that extends `ReportExporter` must provide its own version of both methods.

**Roles of the interface, the abstract class and the trait:**

- **Interface (`Exportable`):** defines what every exporter must have, `export()` and `getFileExtension()`, without any code. This lets `saveReport()` accept any exporter.
- **Abstract class (`ReportExporter`):** provides the code that all exporters share, such as `export()` and `formatFooter()`, and leaves the formatting to its child classes.
- **Trait (`Timestampable`):** provides the reusable `stamp()` method, which can be added to any class without inheritance.

## Use of AI tools

I used Claude AI to explain the instructions and PHP syntax, to give example code that I adapted, and to test my code and find bugs I didn't notice.
