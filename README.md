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