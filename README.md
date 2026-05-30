# 🎓 Exam Hall Seating Management System

[![PHP](https://img.shields.io/badge/PHP-7%2B-777BB4?logo=php&logoColor=white)](#tech-stack)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?logo=mysql&logoColor=white)](#tech-stack)
[![XAMPP](https://img.shields.io/badge/XAMPP-Apache%20%2B%20MySQL-FB7A24?logo=xampp&logoColor=white)](#tech-stack)
[![License](https://img.shields.io/badge/License-Educational-green)](#license)

---

## 📋 Overview

The **Exam Hall Seating Management System** is a full-stack **DBMS mini project** designed to help colleges and universities efficiently manage exam hall seating arrangements. It automates the tedious process of assigning seats to students across multiple examination halls, ensuring that students from the same department are **not seated adjacent** to each other — a common anti-cheating measure.

Built with **PHP**, **MySQL**, and a responsive **HTML/CSS/JavaScript** frontend, this project demonstrates core database management concepts including normalization, referential integrity, ACID transactions, indexing, and prepared statements — making it an ideal academic project for DBMS coursework.

---

## 🛠️ Tech Stack

| Layer      | Technology                        |
|------------|-----------------------------------|
| 🎨 Frontend | HTML5, CSS3, JavaScript (ES6+)  |
| ⚙️ Backend  | PHP 7+                          |
| 🗄️ Database | MySQL 5.7+                      |
| 🖥️ Server   | XAMPP (Apache + MySQL bundled)   |

---

## ✨ Features

- 🔐 **Admin Authentication** — Secure login with hashed passwords (bcrypt)
- 👨‍🎓 **Student Management** — Full CRUD (Create, Read, Update, Delete) operations for student records
- 🏛️ **Hall Management** — Add, edit, and manage examination halls with capacity tracking
- 📚 **Subject Management** — Maintain subjects with codes, names, and exam dates
- 🪑 **Automatic Seating Generation** — Smart allocation with department interleaving to prevent cheating
- 📊 **Hall-wise Seating Reports** — View seating arrangements organized by examination hall
- 🔍 **Student Seat Search** — Quickly find where any student is seated for an exam
- 🖨️ **Print-friendly Reports** — Clean, printer-optimized layouts for physical distribution
- 📱 **Responsive Design** — Works seamlessly on mobile phones, tablets, and desktops
- ✅ **Form Validation** — Both client-side (JavaScript) and server-side (PHP) validation
- 🔔 **Success/Error Notifications** — Visual toast messages for all user actions
- 🔎 **Search Functionality** — Real-time search/filter on all listing pages

---

## 📁 Project Structure

```
exam-hall-seating/
│
├── 📄 index.php                  # Login page (entry point)
├── 📄 dashboard.php              # Admin dashboard with statistics
├── 📄 logout.php                 # Session destroy & redirect
│
├── 📂 database/
│   └── 📄 exam_hall_seating.sql  # Complete database schema + seed data
│
├── 📂 includes/
│   ├── 📄 db_connect.php         # Database connection (PDO)
│   ├── 📄 header.php             # Common HTML head & navigation
│   └── 📄 footer.php             # Common footer & JS includes
│
├── 📂 students/
│   ├── 📄 list.php               # Student listing with search
│   ├── 📄 add.php                # Add new student form
│   ├── 📄 edit.php               # Edit student form
│   └── 📄 delete.php             # Delete student handler
│
├── 📂 halls/
│   ├── 📄 list.php               # Hall listing with search
│   ├── 📄 add.php                # Add new hall form
│   ├── 📄 edit.php               # Edit hall form
│   └── 📄 delete.php             # Delete hall handler
│
├── 📂 subjects/
│   ├── 📄 list.php               # Subject listing with search
│   ├── 📄 add.php                # Add new subject form
│   ├── 📄 edit.php               # Edit subject form
│   └── 📄 delete.php             # Delete subject handler
│
├── 📂 seating/
│   ├── 📄 generate.php           # Seating generation page & logic
│   └── 📄 reports.php            # View & print seating reports
│
├── 📂 assets/
│   ├── 📂 css/
│   │   └── 📄 style.css          # All application styles
│   └── 📂 js/
│       └── 📄 main.js            # Client-side validation & interactions
│
└── 📄 README.md                  # This file
```

---

## 🚀 Step-by-Step Setup Instructions

> [!NOTE]
> This guide assumes you are setting up the project on a **Windows** machine. The steps are similar for macOS/Linux with minor path differences.

### 📌 Prerequisites

Before you begin, make sure you have:

1. **XAMPP** installed on your computer
   - 🔗 Download from: [https://www.apachefriends.org/](https://www.apachefriends.org/)
   - Choose the version with **PHP 7.4+** or **PHP 8.x**
   - Install with default settings (keep the install path as `C:\xampp`)

---

### 📝 Step 1: Start XAMPP Services

1. Open the **XAMPP Control Panel**
   - Find it in your Start Menu or at `C:\xampp\xampp-control.exe`
2. Click **Start** next to **Apache** ✅
3. Click **Start** next to **MySQL** ✅
4. Both should turn **green** — this means the servers are running

> [!TIP]
> If Apache fails to start, it's usually because **port 80** is in use (by Skype, IIS, etc.). You can change the port in `httpd.conf` or stop the conflicting service.

---

### 📝 Step 2: Copy Project Files

1. Navigate to your XAMPP installation directory:
   ```
   C:\xampp\htdocs\
   ```
2. Copy the **entire project folder** into `htdocs`
3. Rename the folder to `exam-seating` (for cleaner URLs)
   ```
   C:\xampp\htdocs\exam-seating\
   ```

Your folder should now look like:
```
C:\xampp\htdocs\exam-seating\
├── index.php
├── dashboard.php
├── database/
│   └── exam_hall_seating.sql
├── includes/
├── students/
├── halls/
├── subjects/
├── seating/
├── assets/
└── ...
```

---

### 📝 Step 3: Create the Database

1. Open your web browser and go to:
   ```
   http://localhost/phpmyadmin
   ```
2. In the left sidebar, click **"New"** to create a new database
3. In the **"Database name"** field, type:
   ```
   exam_hall_seating
   ```
4. Set the collation dropdown to **`utf8mb4_general_ci`**
5. Click **"Create"** ✅

#### Import the SQL File:

6. Click on the newly created **`exam_hall_seating`** database in the sidebar
7. Click the **"Import"** tab at the top
8. Click **"Choose File"** (or "Browse")
9. Navigate to and select:
   ```
   C:\xampp\htdocs\exam-seating\database\exam_hall_seating.sql
   ```
10. Scroll down and click **"Go"** ✅
11. You should see a success message: _"Import has been successfully finished"_

> [!IMPORTANT]
> Make sure you select the `exam_hall_seating` database **before** clicking Import. Importing into the wrong database will cause errors.

---

### 📝 Step 4: Access the Application

1. Open your web browser and go to:
   ```
   http://localhost/exam-seating/
   ```
2. You should see the **Login Page** 🎉
3. Enter the default credentials (see below) and click **Login**

---

## 🔑 Default Login Credentials

| Field      | Value       |
|------------|-------------|
| 👤 Username | `admin`    |
| 🔒 Password | `admin123` |

> [!CAUTION]
> Change the default password after your first login if deploying in any shared environment. The default credentials are for development and demonstration purposes only.

---

## 🗄️ Database Schema

### 📐 ER Diagram

```
 ┌──────────────────┐
 │      admins       │
 │──────────────────│
 │ PK  id           │
 │     username      │
 │     password      │
 │     created_at    │
 └──────────────────┘
        (standalone — no FK relationships)


 ┌──────────────────┐         ┌──────────────────────────┐         ┌──────────────────┐
 │     students      │         │         seating           │         │      halls        │
 │──────────────────│         │──────────────────────────│         │──────────────────│
 │ PK  id           │───┐     │ PK  id                   │     ┌───│ PK  id           │
 │     roll_number   │   │     │ FK  student_id ──────────│─────┘   │     hall_name     │
 │     name          │   │     │ FK  hall_id ─────────────│───┘     │     building      │
 │     department    │   └────▶│ FK  subject_id ──────────│──┐      │     capacity      │
 │     semester      │  1   *  │     seat_number          │  │      │     created_at    │
 │     created_at    │         │     created_at           │  │      └──────────────────┘
 └──────────────────┘         └──────────────────────────┘  │               1     *
                                        *     1              │
                               ┌────────────────────────────┘
                               │
                        ┌──────────────────┐
                        │     subjects      │
                        │──────────────────│
                        │ PK  id           │
                        │     subject_code  │
                        │     subject_name  │
                        │     exam_date     │
                        │     created_at    │
                        └──────────────────┘

 Cardinality:
   students  ──── 1 : * ────  seating
   halls     ──── 1 : * ────  seating
   subjects  ──── 1 : * ────  seating
```

---

### 📊 Tables Description

#### 1️⃣ `admins` — Stores administrator login credentials

| Column       | Data Type         | Constraints                    | Description                  |
|--------------|-------------------|--------------------------------|------------------------------|
| `id`         | INT               | PRIMARY KEY, AUTO_INCREMENT    | Unique admin identifier      |
| `username`   | VARCHAR(50)       | UNIQUE, NOT NULL               | Login username               |
| `password`   | VARCHAR(255)      | NOT NULL                       | Bcrypt hashed password       |
| `created_at` | TIMESTAMP         | DEFAULT CURRENT_TIMESTAMP      | Account creation timestamp   |

#### 2️⃣ `students` — Stores student information

| Column       | Data Type         | Constraints                    | Description                  |
|--------------|-------------------|--------------------------------|------------------------------|
| `id`         | INT               | PRIMARY KEY, AUTO_INCREMENT    | Unique student identifier    |
| `roll_number`| VARCHAR(20)       | UNIQUE, NOT NULL               | Student roll/register number |
| `name`       | VARCHAR(100)      | NOT NULL                       | Student full name            |
| `department` | VARCHAR(50)       | NOT NULL                       | Department (CSE, ECE, etc.)  |
| `semester`   | INT               | NOT NULL, CHECK (1-8)          | Current semester (1 to 8)    |
| `created_at` | TIMESTAMP         | DEFAULT CURRENT_TIMESTAMP      | Record creation timestamp    |

#### 3️⃣ `halls` — Stores examination hall details

| Column       | Data Type         | Constraints                    | Description                  |
|--------------|-------------------|--------------------------------|------------------------------|
| `id`         | INT               | PRIMARY KEY, AUTO_INCREMENT    | Unique hall identifier       |
| `hall_name`  | VARCHAR(50)       | UNIQUE, NOT NULL               | Name of the exam hall        |
| `building`   | VARCHAR(100)      | NOT NULL                       | Building where hall is located |
| `capacity`   | INT               | NOT NULL, CHECK (> 0)          | Maximum seating capacity     |
| `created_at` | TIMESTAMP         | DEFAULT CURRENT_TIMESTAMP      | Record creation timestamp    |

#### 4️⃣ `subjects` — Stores subject/exam information

| Column         | Data Type       | Constraints                    | Description                  |
|----------------|-----------------|--------------------------------|------------------------------|
| `id`           | INT             | PRIMARY KEY, AUTO_INCREMENT    | Unique subject identifier    |
| `subject_code` | VARCHAR(20)     | UNIQUE, NOT NULL               | Subject code (e.g., CS301)   |
| `subject_name` | VARCHAR(100)    | NOT NULL                       | Full subject name            |
| `exam_date`    | DATE            | NOT NULL                       | Scheduled exam date          |
| `created_at`   | TIMESTAMP       | DEFAULT CURRENT_TIMESTAMP      | Record creation timestamp    |

#### 5️⃣ `seating` — Stores generated seating arrangements

| Column       | Data Type         | Constraints                    | Description                  |
|--------------|-------------------|--------------------------------|------------------------------|
| `id`         | INT               | PRIMARY KEY, AUTO_INCREMENT    | Unique seating record ID     |
| `student_id` | INT               | FOREIGN KEY → students(id), ON DELETE CASCADE | Linked student |
| `hall_id`    | INT               | FOREIGN KEY → halls(id), ON DELETE CASCADE    | Assigned hall   |
| `subject_id` | INT              | FOREIGN KEY → subjects(id), ON DELETE CASCADE | Exam subject    |
| `seat_number`| VARCHAR(20)       | NOT NULL                       | Seat label (e.g., H1-S001)  |
| `created_at` | TIMESTAMP         | DEFAULT CURRENT_TIMESTAMP      | Assignment timestamp         |

> **Composite Unique Constraint:** `UNIQUE(student_id, subject_id)` — ensures a student gets only one seat per exam subject.

---

### 🔗 Relationships

| Relationship             | Type          | Description                                                |
|--------------------------|---------------|------------------------------------------------------------|
| `students` → `seating`  | One-to-Many   | A student can have multiple seating records (different exams) |
| `halls` → `seating`     | One-to-Many   | A hall can accommodate many students across exams            |
| `subjects` → `seating`  | One-to-Many   | A subject exam can have many students seated                 |
| `admins`                 | Standalone    | No foreign key relationship with other tables                |

---

## 📖 DBMS Concepts Used

### 1️⃣ Normalization (up to 3NF)

The database schema is normalized to **Third Normal Form (3NF)** to eliminate redundancy and ensure data integrity:

| Normal Form | Requirement                                                | How We Satisfy It                                                                                   |
|-------------|------------------------------------------------------------|------------------------------------------------------------------------------------------------------|
| **1NF**     | All columns contain atomic (indivisible) values; no repeating groups | Each column stores a single value. Student info, hall info, and subject info are in separate tables.  |
| **2NF**     | No partial dependencies — all non-key attributes depend on the **entire** primary key | Every table uses a single-column primary key (`id`), so partial dependency is impossible.             |
| **3NF**     | No transitive dependencies — non-key attributes don't depend on other non-key attributes | Department info is stored only in `students`, hall details only in `halls`, etc. No derived data.     |

### 2️⃣ Referential Integrity

- **Foreign Keys** in the `seating` table reference `students(id)`, `halls(id)`, and `subjects(id)`
- **ON DELETE CASCADE** ensures that if a student, hall, or subject is deleted, all related seating records are automatically removed — preventing orphan records
- The database engine enforces these constraints, making it impossible to create a seating record for a non-existent student

### 3️⃣ ACID Properties

The seating generation process uses **database transactions** to ensure ACID compliance:

| Property        | Implementation                                                                  |
|-----------------|---------------------------------------------------------------------------------|
| **Atomicity**   | `BEGIN TRANSACTION` → generate all seats → `COMMIT`. If any step fails → `ROLLBACK` (all-or-nothing) |
| **Consistency** | Foreign key checks and unique constraints ensure the DB is always in a valid state |
| **Isolation**   | Each seating generation runs as a single transaction, preventing partial reads    |
| **Durability**  | Once `COMMIT` is executed, the seating data is permanently stored on disk        |

### 4️⃣ Indexing

Strategic indexes are created for **query optimization**:

| Index                          | Table      | Purpose                                          |
|--------------------------------|------------|--------------------------------------------------|
| `idx_student_department`       | `students` | Fast filtering/grouping by department             |
| `idx_seating_student`          | `seating`  | Quick lookup of a student's seat assignments      |
| `idx_seating_subject`          | `seating`  | Efficient subject-wise seating report generation  |
| `idx_subject_exam_date`        | `subjects` | Fast filtering by exam date                       |

### 5️⃣ Prepared Statements

**All** SQL queries use **PDO Prepared Statements** to prevent SQL injection attacks:

```php
// ❌ Vulnerable (NEVER do this)
$sql = "SELECT * FROM students WHERE id = " . $_GET['id'];

// ✅ Safe (What we use)
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute([':id' => $_GET['id']]);
```

Prepared statements separate SQL logic from user data, making injection attacks impossible.

### 6️⃣ Constraints

| Constraint      | Usage                                                                 |
|-----------------|-----------------------------------------------------------------------|
| `PRIMARY KEY`   | Unique identifier for every row in every table                        |
| `FOREIGN KEY`   | Links `seating` to `students`, `halls`, and `subjects`                |
| `UNIQUE`        | Prevents duplicate roll numbers, hall names, subject codes            |
| `NOT NULL`      | Ensures critical fields are always populated                          |
| `CHECK`         | Validates semester range (1-8) and capacity (> 0)                     |
| `DEFAULT`       | Auto-sets `created_at` timestamps                                     |

---

## 🧮 Seating Allocation Algorithm

The heart of this system is the **department-interleaving seating algorithm**. Here's how it works:

```
┌─────────────────────────────────────────────────────┐
│           SEATING GENERATION ALGORITHM               │
├─────────────────────────────────────────────────────┤
│                                                      │
│  Step 1: 📥 Fetch all students for the subject       │
│          GROUP BY department                          │
│                                                      │
│  Step 2: 🔀 Interleave students round-robin          │
│          across departments                           │
│          CSE → ECE → ME → CSE → ECE → ME → ...      │
│                                                      │
│  Step 3: 🏛️ Fetch all halls sorted by capacity       │
│                                                      │
│  Step 4: 📋 Distribute interleaved list across        │
│          halls based on each hall's capacity          │
│                                                      │
│  Step 5: 🏷️ Generate seat numbers                    │
│          Format: H{hall_id}-S{sequence}               │
│          Example: H1-S001, H1-S002, H2-S001          │
│                                                      │
│  Step 6: 💾 INSERT all records in a single            │
│          transaction (BEGIN → INSERT → COMMIT)        │
│                                                      │
└─────────────────────────────────────────────────────┘
```

**Example Interleaving:**

```
Before (grouped by dept):
  CSE: [Alice, Bob, Charlie]
  ECE: [David, Eve]
  ME:  [Frank, Grace, Henry]

After interleaving (round-robin):
  [Alice, David, Frank, Bob, Eve, Grace, Charlie, Henry]

→ No two adjacent students are from the same department! ✅
```

---

## 🖥️ Sample Screens Description

### 1️⃣ Login Page
🎨 Full-screen gradient background (blue-to-purple) with a **centered login card**. Clean design with username and password fields, a submit button, and subtle animations on focus.

### 2️⃣ Dashboard
📊 **Stat cards** at the top showing total counts (Students, Halls, Subjects, Seating Records) with colorful icons. Below are **quick action buttons** for navigating to all management modules.

### 3️⃣ Student / Hall / Subject List Pages
📋 **Searchable data tables** with columns for each entity's attributes. Each row has **Edit** (✏️) and **Delete** (🗑️) action buttons. A real-time search bar filters rows as you type. An **"Add New"** button sits at the top.

### 4️⃣ Add / Edit Forms
📝 Clean, card-based forms with labeled input fields. Client-side validation highlights errors in red with helper text. Server-side validation provides fallback protection. Success redirects to the list page with a notification.

### 5️⃣ Seating Generation Page
🪑 A **subject selector dropdown** at the top, followed by a **"Generate Seating"** button. After generation, the page displays **hall-wise seating tables** showing seat number, student name, roll number, and department — color-coded by department.

### 6️⃣ Reports Page
📄 **Student search** input to find any student's seat by roll number or name. Below, **subject-wise hall reports** display in organized cards. A **"Print Report"** button generates a clean, print-optimized version without navigation elements.

---

## 🔧 Troubleshooting

### ❌ XAMPP MySQL Won't Start

**Cause:** Port 3306 is already in use (another MySQL instance or application).

**Fix:**
1. Open XAMPP Control Panel → Click **Config** next to MySQL
2. Open `my.ini`
3. Change `port=3306` to `port=3307`
4. Save and restart MySQL
5. Update `db_connect.php` with the new port:
   ```php
   $host = 'localhost:3307';
   ```

---

### ❌ Database Connection Error

**Cause:** Database doesn't exist or XAMPP services aren't running.

**Fix:**
1. Ensure both **Apache** and **MySQL** are running (green) in XAMPP
2. Verify the database name in `includes/db_connect.php` matches `exam_hall_seating`
3. Confirm the database was created in phpMyAdmin
4. Check that the SQL file was imported successfully

---

### ❌ CSS / JavaScript Not Loading

**Cause:** Incorrect file paths or project folder name mismatch.

**Fix:**
1. Ensure the project folder name matches the URL you're accessing
2. Check that `assets/css/style.css` and `assets/js/main.js` exist
3. Clear your browser cache (`Ctrl + Shift + R`)

---

### ❌ Login Not Working

**Cause:** The admin user wasn't created during SQL import.

**Fix:**
1. Go to `http://localhost/phpmyadmin`
2. Select the `exam_hall_seating` database
3. Click on the `admins` table
4. Verify there is a row with username `admin`
5. If not, re-import the SQL file: go to **Import** tab → select `exam_hall_seating.sql` → click **Go**

---

### ❌ "Table doesn't exist" Error

**Cause:** SQL import was incomplete or the wrong database was selected.

**Fix:**
1. Drop the `exam_hall_seating` database in phpMyAdmin
2. Create it again (follow Step 3 in setup)
3. Re-import the SQL file

---

## 📚 Learning Outcomes

By studying and building this project, you will learn:

- ✅ How to design a **relational database schema** with proper normalization
- ✅ How to implement **CRUD operations** with PHP and MySQL
- ✅ How to use **PDO prepared statements** for secure database queries
- ✅ How to implement **user authentication** with password hashing
- ✅ How to build a **responsive web UI** with HTML, CSS, and JavaScript
- ✅ How to use **database transactions** for atomic operations
- ✅ How to write an **allocation algorithm** with department interleaving
- ✅ How to generate **print-friendly reports** from database data

---

## 📄 License

This project is created for **educational purposes** as part of a DBMS (Database Management Systems) mini project / lab assignment.

> Feel free to use, modify, and distribute this project for learning and academic submissions. Attribution is appreciated but not required.

---

## 🙏 Acknowledgments

- [XAMPP](https://www.apachefriends.org/) — For the easy-to-use local server environment
- [phpMyAdmin](https://www.phpmyadmin.net/) — For visual database management
- [PHP Documentation](https://www.php.net/docs.php) — For the comprehensive language reference
- [MySQL Documentation](https://dev.mysql.com/doc/) — For the database engine reference

---

<p align="center">
  Made with ❤️ for DBMS coursework<br/>
  <strong>Exam Hall Seating Management System</strong> — Simplifying exam logistics, one seat at a time 🪑
</p>
