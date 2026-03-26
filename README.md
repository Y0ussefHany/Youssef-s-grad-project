# Code Vortex — Library Management System

A university graduation project: a web-based library system built with **HTML + JavaScript + PHP (API) + MySQL**.

## Architecture

```
Frontend:  Pure HTML files  →  public/*.html, public/admin/*.html
Logic:     Standalone JS    →  public/js/*.js
Backend:   PHP JSON API     →  api/*.php
Database:  MySQL (PDO)      →  includes/db.php
```

The HTML pages load JS files. JS uses `fetch()` to call PHP API endpoints that return JSON.  
No PHP is mixed into HTML — clean separation of concerns.

## Project Structure

```
├── api/                    ← PHP API endpoints (return JSON)
│   ├── session.php         GET  — check login status
│   ├── login.php           POST — authenticate user
│   ├── register.php        POST — create account
│   ├── logout.php          POST — destroy session
│   ├── books.php           GET  — list books | POST — add book (admin)
│   ├── books_update.php    POST — update book (admin)
│   ├── books_delete.php    POST — delete book (admin)
│   ├── borrow.php          GET  — my borrows | POST — borrow a book
│   └── borrows_admin.php   GET  — all borrows (admin) | POST — mark returned
│
├── public/                 ← Frontend (static files)
│   ├── css/style.css       ← Shared stylesheet
│   ├── js/                 ← JavaScript files
│   │   ├── login.js
│   │   ├── register.js
│   │   ├── home.js
│   │   ├── books.js
│   │   ├── borrow.js
│   │   ├── admin-books.js
│   │   ├── admin-borrows.js
│   │   └── admin-edit-book.js
│   ├── login.html
│   ├── register.html
│   ├── home.html
│   ├── books.html
│   ├── borrow.html
│   └── admin/
│       ├── books.html
│       ├── borrows.html
│       └── edit-book.html
│
├── includes/               ← Shared PHP
│   ├── db.php              ← PDO MySQL connection
│   └── auth.php            ← Session & auth helpers
│
├── database/
│   └── setup.sql           ← Full DB schema + sample data
│
├── old/                    ← Previous versions (reference only)
├── router.php              ← PHP built-in server router
├── start.bat               ← Double-click to start server
└── README.md
```

## Setup

### 1. Requirements
- **PHP 8.0+** with `pdo_mysql` extension enabled
- **MySQL 5.7+** running locally

### 2. Database
```bash
mysql -u root -p < database/setup.sql
```
Or import `database/setup.sql` via phpMyAdmin / MySQL Workbench.

### 3. Configure
Edit `includes/db.php` and set your MySQL password:
```php
define('DB_PASS', 'your_password_here');
```

### 4. Run
```bash
php -S localhost:8000 router.php
```
Or double-click `start.bat` on Windows.

Then open: **http://localhost:8000**

## Default Accounts

| Username | Password | Role  |
|----------|----------|-------|
| admin    | password | Admin |
| youssef  | password | User  |
| ahmed    | password | User  |

## Admin Panel

Login as `admin` / `password`, then access:
- **إدارة الكتب** (Manage Books): `/public/admin/books.html`
- **إدارة الاستعارات** (Manage Borrows): `/public/admin/borrows.html`

Admin can: add books, edit books, delete books, and mark borrows as returned.

## API Reference

All API endpoints return JSON with `Content-Type: application/json; charset=utf-8`.

| Endpoint | Method | Auth | Description |
|---|---|---|---|
| `/api/session.php` | GET | — | Check login status |
| `/api/login.php` | POST | — | Login with username + password |
| `/api/register.php` | POST | — | Register new user |
| `/api/logout.php` | POST | — | Logout |
| `/api/books.php` | GET | User | List all books (or `?id=X` for one) |
| `/api/books.php` | POST | Admin | Add a book |
| `/api/books_update.php` | POST | Admin | Update a book |
| `/api/books_delete.php` | POST | Admin | Delete a book |
| `/api/borrow.php` | GET | User | My borrow history |
| `/api/borrow.php` | POST | User | Borrow a book |
| `/api/borrows_admin.php` | GET | Admin | All borrow records |
| `/api/borrows_admin.php` | POST | Admin | Mark borrow as returned |

---

Designed by **Eng. Youssef Hany** © 2026
