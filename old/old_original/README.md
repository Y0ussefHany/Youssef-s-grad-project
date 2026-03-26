# Code Vortex — Library Management System

## 📋 Project Overview
A PHP + MySQL library system where users can register, login, browse books, and borrow them.

---

## ⚙️ Setup Instructions (XAMPP)

### 1. Install XAMPP
Download and install from https://www.apachefriends.org/

### 2. Copy the project
Copy the **entire project folder** into:
```
C:\xampp\htdocs\library
```
So the structure looks like:
```
C:\xampp\htdocs\library\
    css\style.css
    html\...
    includes\db.php
    MYSQL\...
    php\...
```

### 3. Start Apache & MySQL
Open **XAMPP Control Panel** → Start **Apache** and **MySQL**.

### 4. Create the database
1. Open your browser → go to **http://localhost/phpmyadmin**
2. Click **Import** (top menu)
3. Choose the file: `MYSQL/library_system_full.sql`
4. Click **Go**

This creates the `library_system` database with all tables and sample data.

### 5. Open the project
Go to: **http://localhost/library/php/login.php**

### 6. Sample login credentials
| Username | Password | Role  |
|----------|----------|-------|
| admin    | password | admin |
| youssef  | password | user  |
| ahmed    | password | user  |

---

## 📁 Project Structure

| Folder/File         | Purpose                                      |
|---------------------|----------------------------------------------|
| `html/`             | Static HTML mockups (design reference only)   |
| `php/`              | Working PHP pages (login, register, books...) |
| `css/style.css`     | Main stylesheet                               |
| `includes/db.php`   | Database connection config                    |
| `MYSQL/`            | SQL files to set up the database              |

### Key PHP Pages
- `php/login.php` — Login page (entry point)
- `php/register.php` — Registration page
- `php/index.php` — Homepage (requires login)
- `php/books.php` — Browse all books (requires login)
- `php/borrow.php` — Borrow a book (requires login)
- `php/logout.php` — Logs out and redirects to login

---

## 🗄️ Database Tables

- **users** — id, name, email, password (hashed), role
- **books** — id, title, author, category, quantity
- **borrow_records** — id, user_id, book_id, borrow_date, return_date, status

---

## 🎯 What Students Need To Do

The project runs as-is, but it needs improvements. Here are the tasks:

1. **Fix the CSS/Layout** — The nav menu, footer positioning, and responsive design need work
2. **Connect HTML to PHP** — The static HTML pages in `html/` are design mockups; the real pages are in `php/`
3. **Add missing features** — Admin panel, return book functionality, user profile, etc.
4. **Improve the UI** — Make it look better, add animations, fix the mobile hamburger menu
5. **Security** — Review and improve input validation

---

## 🔧 Database Connection
Edit `includes/db.php` if your MySQL credentials are different:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');       // default XAMPP has no password
define('DB_NAME', 'library_system');
```
