# QRSC — QR Student & Teacher Center

![QRSC Logo](assets/logo.svg)

[![PHP](https://img.shields.io/badge/PHP-%3E%3D7.4-8892BF)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-%3E%3D5.7-00758F)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-4.6-563D7C)](https://getbootstrap.com/)

A lightweight, responsive school management dashboard built with plain PHP, MySQL and modern frontend libraries — designed to manage students, teachers, classes, logins and generate/serve QR-based records.

## Highlights

- Beautiful, minimal admin dashboard for school workflows
- Admin, Teacher and Student sections with profile and class views
- Simple authentication for teacher logins
- File upload support for student/teacher profile images
- Clean, modular asset organization (CSS, JS, images, SCSS)

## Features

- Admin panel: add/update/delete students, teachers, departments
- Teacher login management and profile pages
- Student and teacher image uploads and profile handling
- Class lists and basic class management pages
- SQL import to seed the database (see DataBase/qrsc.sql)
- Static asset structure compatible with build tools (SCSS source provided)

## Tech Stack

- Backend: PHP (vanilla) with modular pages in `Admin/`, `Teacher/`
- Database: MySQL (SQL file: `DataBase/qrsc.sql`)
- Frontend: Bootstrap 4.6, jQuery, SimpleBar, custom SCSS → CSS
- Static: SVG logo, profile images in `assets/images/profile/` and `uploads/`

## Repo Layout (top-level)

- `index.php` — public entry
- `conn.php` — database connection (root)
- `Admin/` — admin interface and pages
- `Teacher/` — teacher pages
- `assets/` — production CSS/JS/images
- `DataBase/qrsc.sql` — DB schema & seed data
- `uploads/` — runtime uploaded profile files

## Installation (local, Windows/XAMPP)

1. Install XAMPP (or similar) with PHP and MySQL.
2. Place the project folder into `C:/xampp/htdocs/` (or your web root).
3. Import `DataBase/qrsc.sql` using phpMyAdmin or `mysql` CLI.
4. Update DB credentials in `conn.php` files (root and under `Admin/`/`Teacher/`) to match your MySQL user.
   - Typical variables: host, username, password, database
5. Start Apache & MySQL and open `http://localhost/QRSC/` (adjust path).

Quick alternative (built-in PHP server):

```bash
# from project root
php -S localhost:8000
# then open http://localhost:8000 in the browser
```

Note: When using the built-in server, ensure file upload paths and php.ini upload limits are configured.

## Configuration Notes

- DB connection: edit `conn.php` in project root; copy changes to the `Admin/conn.php` and `Teacher/conn.php` if present.
- Uploads: `uploads/student/` and `uploads/teacher/` should be writable by the webserver.
- Assets: SCSS sources are in `scss/` (or in `Admin/assets/scss/`) and compiled CSS lives in `assets/css/`.

## How to Use (quick)

- Admin dashboard: open `Admin/index.php` — manage students, teachers, classes.
- Teacher pages: open `Teacher/index.php` and use the login pages under `Teacher/`.
- Student lists and profiles: `Admin/students.php` and related pages.

## Where to Find Things

- SQL schema & data: [DataBase/qrsc.sql](DataBase/qrsc.sql)
- Admin logic: [Admin/server.php](Admin/server.php), [Admin/login.php](Admin/login.php)
- Assets (CSS/JS): [assets/css/styles.min.css](assets/css/styles.min.css), [assets/js/app.min.js](assets/js/app.min.js)

## Contribution

- Fork the repo, make feature branches, and open a PR.
- For visual updates, edit SCSS under `scss/` or `Admin/assets/scss/` and recompile.
- For DB changes, version migration scripts into `DataBase/migrations/` (not present yet).

## Suggestions / Next Improvements

- Add Composer and PSR-4 autoloading for cleaner backend structure
- Implement CSRF protection and password hashing improvements
- Add unit/integration tests and a CI pipeline
- Provide a PNG export of the logo and sample screenshots in `docs/`

## License

This project does not include a license file. Add a `LICENSE` to clarify terms (MIT recommended for open source).

---

If you'd like, I can:
- Export the SVG to PNG (various sizes),
- Add sample screenshots to `docs/` and embed them in the README, or
- Generate a `LICENSE` file (MIT) and a simple `CONTRIBUTING.md`.

