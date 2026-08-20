# Employee Management System

A simple full-stack Employee Management System built with **PHP, MySQL and XAMPP**,
featuring session-based authentication, an Employees + Departments module with full
CRUD, a REST API, search/filter, and a dark/light theme toggle.

---

## Github Repository: https://github.com/Jonaslk-97y/Employees-Management-System

## 1. Tools Used

| Tool | Purpose |
|---|---|
| XAMPP (Apache + MySQL/MariaDB + PHP 8) | Local dev/runtime environment |
| PHP 8 (vanilla, no framework) | Server-side logic, REST API |
| MySQL / phpMyAdmin | Relational database |
| PDO (PHP Data Objects) | Database access layer (prepared statements) |
| Vanilla JavaScript (Fetch API) | AJAX calls to the REST API, modals, theme toggle |
| Vanilla CSS (CSS variables) | Styling, responsiveness, dark/light theme |
| PHPUnit 10 (via Composer) | Unit tests |

No JS/CSS frameworks were used, so there is nothing to `npm install` — the only
optional dependency is **Composer**, needed solely to run the unit tests.

---

## 2. Project Structure

```
employee-management-system/
├── api/                        # REST API (JSON)
│   ├── bootstrap.php           # shared session/DB/response helpers
│   ├── employees.php           # /api/employees endpoint (GET/POST/PUT/DELETE)
│   ├── departments.php         # /api/departments endpoint (GET/POST/PUT/DELETE)
│   └── .htaccess                # optional pretty REST URLs (mod_rewrite)
├── assets/
│   ├── css/
│   │   └── style.css           # NSA-inspired palette, responsive, dark/light theme
│   └── js/
│       ├── theme.js            # dark/light theme toggle
│       ├── employees.js        # employees page logic (AJAX + modals)
│       └── departments.js      # departments page logic (AJAX + modals)
├── config/
│   ├── config.php              # app constants, session start, hard-coded credentials
│   └── database.php            # PDO connection factory
├── database/
│   └── schema.sql              # CREATE TABLE + seed data (import in phpMyAdmin)
├── includes/
│   ├── auth_check.php          # redirects to login.php if not authenticated
│   ├── header.php              # shared <head>
│   ├── navbar.php              # shared top navigation
│   └── footer.php              # shared footer + script includes
├── src/
│   ├── EmployeeRepository.php  # Employee CRUD/data-access logic (used by API + tests)
│   └── DepartmentRepository.php# Department CRUD/data-access logic (used by API + tests)
├── tests/
│   └── EmployeeRepositoryTest.php  # PHPUnit tests for the Employee CRUD feature
├── login.php
├── logout.php
├── index.php                   # redirects to login/dashboard
├── dashboard.php
├── employees.php               # Employee list page + Add/Edit/View/Delete modals
├── departments.php             # Department list page + Add/Edit/Delete modals
├── composer.json
├── phpunit.xml
└── README.md
```

---

## 3. Setup & Installation

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) installed (Apache + MySQL + PHP 8+)
- (Optional, only for running tests) [Composer](https://getcomposer.org/)

### Steps

1. **Project location**
   The project already lives at:
   ```
   C:\xampp\htdocs\employee-management-system
   ```
   All files from this delivery should be placed directly inside that folder
   (so that `C:\xampp\htdocs\employee-management-system\index.php` exists).

2. **Start services**
   Open the XAMPP Control Panel and start **Apache** and **MySQL**.

3. **Create the database**
   - Open `http://localhost/phpmyadmin`
   - Click **Import** → choose `database/schema.sql` from this project → **Go**
   - This creates the `nsa_employee_management_system` database, the
     `departments` and `employees` tables (with the foreign key between
     them), and inserts sample data.

   *(Alternatively, paste the contents of `database/schema.sql` into the
   phpMyAdmin SQL tab and run it.)*

4. **Check database credentials**
   `config/database.php` uses: host `localhost`, port `3307`, user `root`,
   password `` (empty). The port is set to `3307` rather than the default
   `3306` because a separate, previously-installed MySQL service was
   occupying port 3306 on this machine — if your MySQL runs on the
   default port instead, change `$port` back to `'3306'` there. Update
   `$user`/`$pass` too if your MySQL root user has a password.
   `phpMyAdmin/config.inc.php` must use the same port — see
   `$cfg['Servers'][$i]['port']`.

5. **Run the app**
   Visit:
   ```
   http://localhost/employee-management-system/
   ```
   You'll be redirected to the login page.

### Login Details

| Field | Value |
|---|---|
| Username | `admin` |
| Password | `admin123` |

These are intentionally hard-coded in `config/config.php` per the project
requirement (no user-registration flow was requested).

### Running the Unit Tests (optional)

From the project root, with Composer installed:

```bash
composer install
vendor/bin/phpunit
```

The tests use an **in-memory SQLite** database (via PDO), so no MySQL
connection or seeded data is required to run them — they exercise the same
`App\EmployeeRepository` class that powers the live `/api/employees`
endpoint.

---

## 4. REST API Reference

All endpoints return JSON and require an authenticated session (log in via
the UI first — the browser's session cookie is reused for the AJAX calls).

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/employees.php` | List employees. Supports `?search=` and `?department_id=` |
| GET | `/api/employees.php?id=5` | Full details of one employee, including linked department |
| POST | `/api/employees.php` | Create an employee (JSON body: `name`, `email`, `position`, `department_id`) |
| PUT | `/api/employees.php?id=5` | Update an employee |
| DELETE | `/api/employees.php?id=5` | Delete an employee |
| GET | `/api/departments.php` | List departments (with employee counts) |
| GET | `/api/departments.php?id=2` | Single department |
| POST | `/api/departments.php` | Create a department (JSON body: `department_name`, `description`) |
| PUT | `/api/departments.php?id=2` | Update a department |
| DELETE | `/api/departments.php?id=2` | Delete a department (blocked with `409` if employees are still assigned) |

If Apache's `mod_rewrite` is enabled and `AllowOverride All` is set for the
project folder, `api/.htaccess` also exposes pretty paths such as
`/api/employees/5`. This is **not required** — the front-end JavaScript
uses the query-string form (`?id=5`) by default so the app works on a
stock XAMPP install with zero extra Apache configuration.

---

## 5. Assumptions Made

- Authentication is intentionally simple: **one hard-coded admin
  account**, stored in `config/config.php`, checked on login and gating
  access via `$_SESSION`. No password hashing/user table was requested,
  so none was built — in a production system this would use a `users`
  table with hashed passwords.
- A department **cannot be deleted** while employees are still assigned to
  it (`ON DELETE RESTRICT` at the DB level, plus a friendly `409` check in
  the API) — this protects referential integrity rather than silently
  orphaning or cascading deletes of employee data.
- Email is treated as a case-insensitive unique identifier per employee
  (stored lower-cased) to avoid accidental duplicates like
  `Jane@x.com` / `jane@x.com`.
- The REST API shares its `EmployeeRepository` / `DepartmentRepository`
  classes with the unit tests, so the same validation/business logic used
  in production is what's actually under test.
- Default XAMPP MySQL credentials (`root` / no password) are assumed;
  update `config/database.php` if yours differ.

---

## 6. Bonus Features Implemented

- ✅ **REST API architecture** with dedicated `/api/employees` and
  `/api/departments` endpoints (full CRUD, proper HTTP status codes).
- ✅ **Search & filter** for employees (by name/email/position, and by
  department), debounced client-side and executed via the API.
- ✅ **Dark / light theme toggle**, persisted in `localStorage`, applied
  before first paint to avoid a flash of the wrong theme.
- ✅ **Responsive design** — the layout, navigation and data tables adapt
  down to mobile widths (tables collapse into stacked cards).
- ✅ **Unit tests** (PHPUnit) for the Employee CRUD feature, run against an
  in-memory SQLite database.
- ✅ **View employee details** modal showing full employee info plus its
  linked department (name + description) via a JOIN.
- ✅ Proper **primary key / foreign key** relationship between
  `employees.department_id` and `departments.department_id`, with
  `ON DELETE RESTRICT` / `ON UPDATE CASCADE`.
- ✅ Optional pretty REST URLs via `api/.htaccess` (progressive
  enhancement, not required for the app to work).
