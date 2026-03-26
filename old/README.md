# Code Vortex — Library Management System

A PHP library management system using MySQL. No XAMPP needed — uses PHP built-in server.

## Quick Start

1. Make sure PHP 8+ is installed and in your PATH
2. Make sure MySQL is running (e.g. via MySQL Installer, or any MySQL server)
3. Import the database:
   ```
   mysql -u root -p < database/setup.sql
   ```
   Or import `database/setup.sql` through phpMyAdmin / MySQL Workbench.
4. Double-click `start.bat` or run:
   ```
   php -S localhost:8000 router.php
   ```
5. Open http://localhost:8000

## Database Config

Edit `includes/db.php` if your MySQL credentials are different from the defaults:
- **Host:** localhost
- **User:** root
- **Password:** *(empty)*
- **Database:** library_system

## Default Accounts

| Username | Password | Role  |
|----------|----------|-------|
| admin    | password | Admin |
| youssef  | password | User  |
| ahmed    | password | User  |

## Project Structure

```
├── router.php              # PHP built-in server router
├── start.bat               # Quick start script
├── database/
│   └── setup.sql           # MySQL schema + seed data
├── includes/
│   ├── db.php              # PDO MySQL connection
│   └── auth.php            # Session & auth helpers
├── pages/
│   ├── login.php           # Login page
│   ├── register.php        # Registration page
│   ├── home.php            # Dashboard
│   ├── books.php           # Browse books
│   ├── borrow.php          # Borrow a book
│   ├── logout.php          # Logout
│   └── admin/
│       ├── books.php       # CRUD: Add / Edit / Delete books
│       ├── edit_book.php   # Edit book form
│       └── borrows.php     # Manage borrow records / returns
├── public/
│   ├── index.php           # Entry point (redirects to login)
│   └── css/style.css       # Stylesheet
└── old/                    # Old version (archived)
```

## Features

- **User auth**: Register, login, logout with hashed passwords
- **Browse books**: Search/filter books, see availability
- **Borrow system**: Borrow books, see your borrow history
- **Admin panel**: Add/edit/delete books, manage all borrow records, mark returns
- **MySQL**: Standard MySQL database with utf8mb4 support
- **No XAMPP needed**: Uses PHP built-in server
