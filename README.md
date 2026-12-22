DCIT 201: Programming I — Assignment 2 (OOP Principles in PHP)

• Name: Abel Amissah
• Student ID: 22457571
• GitHub Repository: https://github.com/Belykhim/dcit201-assignment2-php-22457571


## How to Run Each Question

Ensure PHP 8.1 or higher is installed (`php -v`). From the root directory of this repository, run each question from the command line using the commands below:

* **Question 1 (Encapsulation):**
```bash
php q1-encapsulation/index.php
```

* **Question 2 (Inheritance):**
```bash
php q2-inheritance/index.php
```

* **Question 3 (Polymorphism):**
```bash
php q3-polymorphism/index.php
```

* **Question 4 (Abstraction):**
```bash
php q4-abstraction/index.php
```

---

## Question 1: Encapsulation (`q1-encapsulation`)

### Conceptual Explanations
* **Difference between `private` and `readonly`:** `private` controls visibility—a `private` property can only be read or modified from inside the class that declares it. `readonly` controls mutability—once a `readonly` property is initialized (typically in the constructor), its value cannot be overwritten or modified anywhere, even from inside the same class.
* **Why `$studentId` is `public readonly` while `$scores` is `private`:** A student's ID needs to be read directly by external code (such as display scripts or transcripts) without requiring boilerplate getter methods, making `public` convenient, while `readonly` guarantees the ID remains permanent once created. By contrast, `$scores` must be `private` so external code cannot bypass validation rules (such as valid course code formatting, the 0–100 score range, or duplicate course checks) by modifying the array directly.

### Program Output
```text
=== Student Record Initialization ===
Student: Abel Amissah (ID: 22457571)

=== Adding Course Scores ===
DCIT 201 (86): ADDED
DCIT 203 (74.5): ADDED
MATH 223 (68): ADDED
DCIT 205 (104): REJECTED
DCIT 201 (91): REJECTED
dcit 207 (79): REJECTED
ECON201 (80): REJECTED

=== Academic Summary ===
Total Courses: 3
Current Average: 76.17
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: C+
Grade for STAT 201 (unregistered): N/A

=== Testing Access & Validation Guards ===
[Caught] Empty name: Student name cannot be blank.
[Caught] Private property access: Cannot access private property StudentRecord::$scores
[Caught] Readonly modification: Cannot modify readonly property StudentRecord::$studentId
```

---

## Question 2: Inheritance (`q2-inheritance`)

### Conceptual Explanations
* **Why `SmartPhone` can use `$this->name` but not `$this->sku`:** In `Product`, `$name` is declared `protected`, which makes it accessible to `Product` and any class that inherits from it (`ElectronicItem` and `SmartPhone`). `$sku` is declared `private`, restricting its access strictly to `Product` itself; subclasses do not inherit direct access to `private` properties and must call `Product::getSku()` instead.
* **Result of attempting to override `getSku()` in `FoodItem`:**
```text
Fatal error: Cannot override final method Product::getSku() in q2-inheritance/FoodItem.php on line 36
```
**Explanation:** `getSku()` is marked with the `final` keyword in `Product`. In PHP, a `final` method cannot be overridden by any subclass, guaranteeing that every product's SKU retrieval behaves identically across the entire inheritance hierarchy.

### Program Output
```text
=== Campus Shop Products ===
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-15
Fresh Milk 1L (FD-002) - GHS 28.50 | Expires: 2026-11-30
Electric Kettle (EL-104) - GHS 185.00 | Warranty: 12 months
Samsung Galaxy A55 (SP-309) - GHS 4,200.00 | Warranty: 24 months | Storage: 256GB

=== Expiry Checks (Today: 2026-12-16) ===
Is Jasmine Rice expired? No
Is Fresh Milk expired? Yes

=== Applying 10% Discount to SmartPhone ===
Updated Phone Summary: Samsung Galaxy A55 (SP-309) - GHS 3,780.00 | Warranty: 24 months | Storage: 256GB

=== Inheritance Verification ===
Is SmartPhone an instance of Product? Yes
Direct parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

---

## Question 3: Polymorphism (`q3-polymorphism`)

### Conceptual Explanations
* **How `checkout()` gives a different result for each object although its code never changes:** `checkout()` type-hints against the `PaymentMethod` interface rather than any concrete class. Through runtime polymorphism (dynamic dispatch), PHP invokes the specific `getName()` and `getFee()` implementations belonging to whichever object is passed in at runtime (`MobileMoney`, `CardPayment`, `CashPayment`, or `BankTransfer`). `checkout()` only relies on the shared contract guaranteed by the interface.
* **Supporting a new payment type (e.g., Gift Voucher):**
  * **What to add:** Create a new class (e.g., `GiftVoucher`) that implements `PaymentMethod` and defines its own `getName()` and `getFee(float $amount)` methods, then instantiate it when creating payment methods.
  * **What does NOT need to change:** The `PaymentMethod` interface, all existing payment classes, and the `checkout()` function require zero modifications.

### Program Output
```text
=== Processing Checkout for GHS 200.00 ===
Method: Mobile Money (MTN - 0244123456) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card ending in 9087 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50
Total Fees Across All Methods: GHS 10.50

=== Testing Invalid Mobile Money Number ===
[Caught] Invalid Mobile Money: Phone number must be 10 digits starting with 0.
```

---

## Question 4: Abstraction (`q4-abstraction`)

### Conceptual Explanations
* **Why `export()` is `final` while `formatHeader()` and `formatRow()` are `abstract`:** `ReportExporter::export()` implements the Template Method pattern, enforcing a fixed workflow: build the header from column keys, format each data row, and append the footer. Marking `export()` as `final` prevents subclasses from altering or skipping any step in that sequence. Meanwhile, `formatHeader()` and `formatRow()` are declared `abstract` because the parent class does not know the target output syntax—each concrete subclass (`CsvExporter` or `MarkdownExporter`) must supply its own formatting rules.
* **Comparison of the interface, abstract class, and trait:**
  * **Interface (`Exportable`):** Defines the public capability contract (`export()` and `getFileExtension()`) with no state or implementation, allowing functions like `saveReport()` to work with any compatible exporter.
  * **Abstract Class (`ReportExporter`):** Serves as a partial base blueprint that holds shared state (`$title`, `$date`), implements common logic (`export()`, `formatFooter()`), and enforces structure via abstract methods. It cannot be instantiated directly.
  * **Trait (`Timestampable`):** Provides horizontal code reuse (`stamp()`) that can be mixed into classes independently of PHP's single-inheritance chain.

### Program Output
```text
=== Q4: ABSTRACTION TEST ===

--- CSV Export Output ---
Student ID,Name,Course,Score,Grade
22457571,Abel Amissah,DCIT 201,88.5,A
22451002,Henry Nyame,DCIT 201,76,B+
22451003,Hazel Boateng,DCIT 201,64.5,C
22451004,Frances Eshun,DCIT 201,91,A
Total records: 4 | Generated on 2026-12-16
Saved CSV report to: output/lab_scores.csv

--- Markdown Export Output ---
# DCIT 201 Lab Scores Report

| Student ID | Name | Course | Score | Grade |
| --- | --- | --- | --- | --- |
| 22457571 | Abel Amissah | DCIT 201 | 88.5 | A |
| 22451002 | Henry Nyame | DCIT 201 | 76 | B+ |
| 22451003 | Hazel Boateng | DCIT 201 | 64.5 | C |
| 22451004 | Frances Eshun | DCIT 201 | 91 | A |

*Total records: 4 | Generated on 2026-12-16*
Saved Markdown report to: output/lab_scores.md

--- Testing Abstract Class Instantiation ---
Caught Error: Cannot instantiate abstract class ReportExporter
```

---

## AI Usage Acknowledgment
* Used AI tools to understand and clarify the assignment instructions.
