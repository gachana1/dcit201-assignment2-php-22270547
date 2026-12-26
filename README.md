# DCIT 201 Assignment 2

Name: Achana Godfred
Student ID: 22270547
Repository: https://github.com/gachana1/dcit201-assignment2-php-22270547
PHP version: 8.5.4

## Question 1: Encapsulation

How to run:

```
php q1-encapsulation/index.php
```

Output:

```
DCIT 201, 85: added
DCIT 203, 72: added
MATH 223, 47: added
UGRC 210, 150: rejected
DCIT 201 again: rejected
dcit205 (bad code): rejected
Courses: 3
Average: 68
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: E
Grade for UGRC 210: N/A
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

Answer:

private controls who can access a property: only code inside the class can read or change it. readonly controls changing: the property gets its value once and cannot be changed afterwards.

$studentId is public and readonly because anyone may read an ID, but nobody should change it. $scores is private because it must change when scores are added, but only through addScore(), which checks them.

## Question 2: Inheritance

How to run:

```
php q2-inheritance/index.php
```

Output:

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-12-31
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-01-15
Electric Kettle (EL-001) - GHS 150.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2000.00 | Warranty: 24 months | Storage: 128 GB
FD-001 expired: no
FD-002 expired: yes
After 10% off: Galaxy A15 (PH-001) - GHS 1800.00 | Warranty: 24 months | Storage: 128 GB
Phone is a Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

Answer:

SmartPhone can use $this->name because it is protected, so subclasses can access it. It cannot use $this->sku because sku is private to Product. A subclass must call getSku() instead.

Error when overriding getSku() in FoodItem:

```
Fatal error: Cannot override final method Product::getSku() in q2-inheritance\FoodItem.php on line 24
```

getSku() is declared final in Product, so no subclass is allowed to override it.

## Question 3: Polymorphism

How to run:

```
php q3-polymorphism/index.php
```

Output:

```
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

Answer:

checkout() accepts any object that implements PaymentMethod and calls getName() and getFee() on it. PHP runs the version belonging to the actual object, so the results differ although the code of checkout() never changes.

To support a gift voucher, I would add a new class, such as GiftVoucher, that implements PaymentMethod, and create an object of it where it is used. I would not need to change checkout(), the interface or the other payment classes.

## Question 4: Abstraction

How to run:

```
php q4-abstraction/index.php
```

Output:

```
ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Efua Sam,64
Records: 3 | Generated on 2026-12-26

Saved: output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Efua Sam | 64 |

Records: 3 | Generated on 2026-12-26

Saved: output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

Answer:

export() is final because the steps (header, rows, footer) must be the same for every exporter, so no subclass may change them. formatHeader() and formatRow() are abstract because each format writes them differently, so every subclass must provide its own.

The interface Exportable says what an exporter can do, without saying how. The abstract class ReportExporter holds the shared data and steps, and leaves the formatting to subclasses. The trait Timestampable is a reusable method that can be added to any class.

## Use of AI

I used Claude (an AI tool) to guide me through this assignment. . I created the files, ran and tested the programs, and committed the work.