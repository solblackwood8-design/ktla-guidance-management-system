# ktla-guidance-management-system

Web-Based Management System for Guidance Services at King Thomas Learning Academy - PHP &amp; MySQL

## Features

- Session-based login for guidance staff (admin / counselor roles), passwords hashed with `password_hash()`
- Sidebar navigation for the ten core guidance modules: Student Inventory, Information Services,
  Wellness &amp; Prevention, Counseling, Testing, Career Guidance, Consultation, Follow-up, Referral and
  Homeroom Guidance
- Dashboard with student, session and open-case counts, per-module record counts and a breakdown of
  counseling sessions by type
- Student Inventory: add, edit, delete and search by name, student number, grade level or section
- Counseling session logs: add, edit, delete, filter by status (Open / Ongoing / Resolved)
- The remaining eight modules share `public/module.php` / `public/module_form.php`, storing records in
  the `service_records` table keyed by module slug; each record may be tied to a student or logged as a
  group / school-wide activity

## Requirements

- PHP 8.0+ with the `pdo_mysql` extension
- MySQL 5.7+ / MariaDB 10.4+

## Setup

```bash
# 1. Create the database and tables
mysql -u root -p < database/schema.sql

# 2. Create the application database user (adjust the password)
mysql -u root -p -e "CREATE USER 'ktla'@'localhost' IDENTIFIED BY 'ktla'; \
  GRANT ALL ON ktla_guidance.* TO 'ktla'@'localhost';"

# 3. Load demo accounts and sample records
php database/seed.php

# 4. Run the app
php -S localhost:8080 -t public
```

Then open http://localhost:8080/.

Demo accounts created by the seeder:

| Username    | Password       | Role      |
|-------------|----------------|-----------|
| `admin`     | `admin123`     | admin     |
| `counselor` | `counselor123` | counselor |

Change these before deploying.

## Configuration

Database credentials are read from environment variables, with local defaults in
`config/database.php`: `DB_HOST` (127.0.0.1), `DB_NAME` (ktla_guidance), `DB_USER` (ktla),
`DB_PASS` (ktla).

## Project structure

```
config/     database connection
database/   schema.sql and seed.php
includes/   auth helpers, module registry and shared layout
public/     web root — login, dashboard, students, sessions, assets
```

Deploy with the web server document root pointing at `public/` so that `config/`,
`database/` and `includes/` are not web-accessible.
