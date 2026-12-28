# dcit201-assignment2-php-22487509
```
Student: Maron Kabukuor Amenyah (22487509)
Average with no scores: 0
DCIT 201, 82: added
DCIT 203, 67.5: added
DCIT 211, 74: added
DCIT 207, 105 (above 100): rejected
DCIT 207, 58: added
DCIT 201 again (duplicate): rejected
dcit203 (bad format): rejected
Courses: 4
Average: 70.38
Score for DCIT 203: 67.5
Grade for DCIT 201: A
Grade for DCIT 203: C+
Grade for DCIT 211: B
Grade for DCIT 207: D+
Grade for DCIT 205 (not added): N/A
Bad ID: Student ID must be exactly 8 digits
Empty name: Name cannot be empty
Reading scores: Cannot access private property StudentRecord::$scores
Changing ID: Cannot modify readonly property StudentRecord::$studentId
```
# AI use
I used AI to check the errors in the code and to correct them


# DCIT 201 Assignment 2

**Name:** Maron Kabukuor Amenyah  
**Student ID:** 22487509  
**Repository:** https://github.com/Maron-kabs/dcit201-assignment2-php-22487509

## How to run

You need PHP 8.1 or newer. Go into a question's folder and run `php index.php`. For example:

```
cd q1-encapsulation
php index.php
```

## Question 1: Encapsulation

```
Student: Maron Kabukuor Amenyah (22487509)
Average with no scores: 0
DCIT 201, 82: added
DCIT 203, 67.5: added
DCIT 211, 74: added
DCIT 207, 105 (above 100): rejected
DCIT 207, 58: added
DCIT 201 again (duplicate): rejected
dcit203 (bad format): rejected
Courses: 4
Average: 70.38
Score for DCIT 203: 67.5
Grade for DCIT 201: A
Grade for DCIT 203: C+
Grade for DCIT 211: B
Grade for DCIT 207: D+
Grade for DCIT 205 (not added): N/A
Bad ID: Student ID must be exactly 8 digits
Empty name: Name cannot be empty
Reading scores: Cannot access private property StudentRecord::$scores
Changing ID: Cannot modify readonly property StudentRecord::$studentId
```

`private` controls who can use a property: only code inside the class. `readonly` controls changes: it can be set once and never again.

`$studentId` is public because other code may need to read it, and `readonly` because it must never change. `$scores` is private because it does change, but only through `addScore()`, which checks each score first.

## Question 2: Inheritance

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.50 | Expires: 2026-12-20
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Samsung Galaxy A15 (EL-002) - GHS 2,000.00 | Warranty: 24 months | Storage: 128GB
Rice expired on 2026-12-28? No
Milk expired on 2026-12-28? Yes
Phone after 10% discount: Samsung Galaxy A15 (EL-002) - GHS 1,800.00 | Warranty: 24 months | Storage: 128GB
Discount of 150%: Discount must be between 0 and 100
Is the phone a Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

`SmartPhone` can use `$this->name` because it is `protected`, which lets subclasses use it. `$sku` is `private`, so only code inside `Product` can use it. `SmartPhone` has to call `getSku()` instead.

Error when `FoodItem` overrides `getSku()`:

```
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 20
```

`getSku()` is `final` in `Product`, so no subclass can replace it. This means a product's stock code is always the real one.

## AI use
I used claude to help me identify the errors in my code and corrwet them
I ran the programs myself to get the outputs above.

# DCIT 201 Assignment 2

**Name:** Maron Kabukuor Amenyah  
**Student ID:** 22487509  
**Repository:** https://github.com/Maron-kabs/dcit201-assignment2-php-22487509

## How to run

You need PHP 8.1 or newer. Go into a question's folder and run `php index.php`. For example:

```
cd q1-encapsulation
php index.php
```

## Question 1: Encapsulation

```
Student: Maron Kabukuor Amenyah (22487509)
Average with no scores: 0
DCIT 201, 82: added
DCIT 203, 67.5: added
DCIT 211, 74: added
DCIT 207, 105 (above 100): rejected
DCIT 207, 58: added
DCIT 201 again (duplicate): rejected
dcit203 (bad format): rejected
Courses: 4
Average: 70.38
Score for DCIT 203: 67.5
Grade for DCIT 201: A
Grade for DCIT 203: C+
Grade for DCIT 211: B
Grade for DCIT 207: D+
Grade for DCIT 205 (not added): N/A
Bad ID: Student ID must be exactly 8 digits
Empty name: Name cannot be empty
Reading scores: Cannot access private property StudentRecord::$scores
Changing ID: Cannot modify readonly property StudentRecord::$studentId
```

`private` controls who can use a property: only code inside the class. `readonly` controls changes: it can be set once and never again.

`$studentId` is public because other code may need to read it, and `readonly` because it must never change. `$scores` is private because it does change, but only through `addScore()`, which checks each score first.

## Question 2: Inheritance

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.50 | Expires: 2026-12-20
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Samsung Galaxy A15 (EL-002) - GHS 2,000.00 | Warranty: 24 months | Storage: 128GB
Rice expired on 2026-12-28? No
Milk expired on 2026-12-28? Yes
Phone after 10% discount: Samsung Galaxy A15 (EL-002) - GHS 1,800.00 | Warranty: 24 months | Storage: 128GB
Discount of 150%: Discount must be between 0 and 100
Is the phone a Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

`SmartPhone` can use `$this->name` because it is `protected`, which lets subclasses use it. `$sku` is `private`, so only code inside `Product` can use it. `SmartPhone` has to call `getSku()` instead.

Error when `FoodItem` overrides `getSku()`:

```
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 20
```

`getSku()` is `final` in `Product`, so no subclass can replace it. This means a product's stock code is always the real one.

## AI use

I ran the programs myself to get the outputs above and used AI to check for mistakes which i corrected before pushing.

## Question 4: Abstraction

Run this one from inside its folder, because it saves files to `output/`.

```
CSV:
ID,Name,Lab 1,Lab 2
10234567,Selorm Agbeko,78,85
10345678,Naa Lartey,64,71.5
10456789,Daniel Tetteh,90,88
Records: 3 | Generated on 2026-12-28

Markdown:
# DCIT 201 Lab Scores

| ID | Name | Lab 1 | Lab 2 |
| --- | --- | --- | --- |
| 10234567 | Selorm Agbeko | 78 | 85 |
| 10345678 | Naa Lartey | 64 | 71.5 |
| 10456789 | Daniel Tetteh | 90 | 88 |

Records: 3 | Generated on 2026-12-28

Saved: output/lab-scores.csv
Saved: output/lab-scores.md
Empty report: There are no rows to export
Abstract class: Cannot instantiate abstract class ReportExporter
```

`export()` is `final` because the order is the same for every report: header, rows, footer. No exporter should change it. `formatHeader()` and `formatRow()` are abstract because each format writes them differently, so each exporter must provide its own.

`export()` is `final` because every report follows the same steps: header, rows, then footer. I don't want an exporter to change that order. `formatHeader()` and `formatRow()` are abstract because CSV and Markdown write them differently, so each one has to do its own.

The interface is like a promise: anything `Exportable` can be exported and saved. The abstract class holds the code both exporters share. The trait is just a small extra, the "Generated on" line, that any class could use.


- **Abstract class (`ReportExporter`):** holds the code and data that all the exporters share.
- **Trait (`Timestampable`):** a small piece of code that any class can reuse, even one that is not an exporter.

# AI use
 I used AI to check and recheck my code to make sure therre are no errors