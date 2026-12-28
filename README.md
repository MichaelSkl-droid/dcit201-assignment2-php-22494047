# dcit201-assignment2-php-22494047

**Name:** Letsukuma Michael Seyram  
**Student ID:** 22494047  
**Repository:** https://github.com/YOUR-USERNAME/dcit201-assignment2-php-22494047

## How to run

Run these from the project root.

| Question | Command |
|---|---|
| 1. Encapsulation | `php q1-encapsulation/index.php` |
| 2. Inheritance | `php q2-inheritance/index.php` |
| 3. Polymorphism | `php q3-polymorphism/index.php` |
| 4. Abstraction | `php q4-abstraction/index.php` |

## Question 1: Encapsulation

### Output

```
Student: Letsukuma Michael Seyram (22494047)
Average with no scores: 0

DCIT 201 (85): added
MATH 126 (72.5): added
STAT 111 (64): added
UGRC 150 (105): rejected
DCIT 201 (90): rejected
dcit201 (70): rejected

Courses: 3
Average: 73.83
Grade for DCIT 201: A
Grade for MATH 126: B
Grade for STAT 111: C
Grade for UGRC 110: N/A

Empty name: Name cannot be empty.
Outside access: Cannot access private property StudentRecord::$scores
Changing ID: Cannot modify readonly property StudentRecord::$studentId
```

### private and readonly

`private` controls **who can access** a property: only code inside the class that declares it. `readonly` controls **how often it can be written**: once it has been given a value, it cannot be changed.

`$studentId` is public and readonly because other code may need to read the ID, but it must never change after the record is created. `$scores` is private because scores do change as courses are added, but only through `addScore()`, which checks the course code, the score range and duplicates. Outside code therefore cannot bypass those checks.

## Question 2: Inheritance

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-30
Electric Kettle (EL-001) - GHS 180.00, 12-month warranty
Galaxy A15 (PH-001) - GHS 2000.00, 24-month warranty, 128GB storage

Checking expiry on 2026-12-28
FD-001: not expired
FD-002: expired

After 10% discount:
Galaxy A15 (PH-001) - GHS 1800.00, 24-month warranty, 128GB storage

SmartPhone is a Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Why SmartPhone can use $this->name but not $this->sku

`$name` is `protected`, so it is accessible in `Product` and in every class that inherits from it, including `SmartPhone`. `$sku` is `private`, so only code written inside `Product` can access it. Subclasses read it through `getSku()`.

### Overriding getSku() in FoodItem

```
PHP Fatal error:  Cannot override final method Product::getSku() in C:\Users\HP\IdeaProjects\dcit201-assignment2-php-22494047\q2-inheritance\FoodItem.php on line 25
```

`getSku()` is declared `final` in `Product`, which means no subclass is allowed to override it. PHP stops with a fatal error before the program can run.

## Question 3: Polymorphism

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50

Rejected: Phone number must be 10 digits starting with 0.
```

### How checkout() gives different results

`checkout()` accepts any object that implements `PaymentMethod`. It calls `getName()` and `getFee()`, and PHP runs the version belonging to the class of the object passed in. The function stays the same while the behaviour differs.

To support a gift voucher, I would add a new class, for example `GiftVoucher`, that implements `PaymentMethod` with its own `getName()` and `getFee()`, then load it and create an object where it is used. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

### Output

```
Student ID,Name,Score
22494047,Letsukuma Michael Seyram,85
10000001,Ama Mensah,78
10000002,Kofi Boateng,69
Records: 3. Generated on 2026-12-28

Saved to: C:\Users\HP\IdeaProjects\dcit201-assignment2-php-22494047\q4-abstraction/output/lab-scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 22494047 | Letsukuma Michael Seyram | 85 |
| 10000001 | Ama Mensah | 78 |
| 10000002 | Kofi Boateng | 69 |

Records: 3. Generated on 2026-12-28

Saved to: C:\Users\HP\IdeaProjects\dcit201-assignment2-php-22494047\q4-abstraction/output/lab-scores.md

Cannot instantiate: Cannot instantiate abstract class ReportExporter
```

### Why export() is final but formatHeader() and formatRow() are abstract

`export()` defines the steps every report follows: header, rows, then footer. Making it `final` stops a subclass from changing that order. `formatHeader()` and `formatRow()` are `abstract` because each format writes these differently, so every concrete exporter must provide its own.

### Interface, abstract class and trait

- **Interface (`Exportable`)** is the contract. It states that an object can export rows and give a file extension, and `saveReport()` depends only on this.
- **Abstract class (`ReportExporter`)** holds the shared data and logic, such as the title, date, footer and export steps. It cannot be instantiated.
- **Trait (`Timestampable`)** is a reusable method, `stamp()`, that can be added to any class without inheritance.

## Use of AI tools

I used Claude (an AI tool) to explain IDE errors, check parts of my work against the instructions, suggest commit messages, provide the Question 3 test program and provide a template for the written explanations in this README.