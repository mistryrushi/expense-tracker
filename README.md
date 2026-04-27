# Smart Daily Expense Tracker

A full-stack expense tracking web application built with PHP, MySQL, HTML, CSS, and JavaScript.

## Features
- User registration & login with secure password hashing
- Dashboard with monthly stats, budget progress bar, and top spending category
- Add, edit, delete expenses (with AJAX delete)
- Categories: Food, Travel, Shopping, Bills, Others
- Monthly budget setting with exceeded-budget alert
- Reports with Chart.js (pie chart + bar chart)
- Filter expenses by date range and category
- Responsive, mobile-friendly design with sidebar navigation

## How to Run on XAMPP (Step-by-Step)

### 1. Install XAMPP
Download and install from https://www.apachefriends.org/

### 2. Start Services
Open XAMPP Control Panel → Start **Apache** and **MySQL**.

### 3. Copy Project Files
Copy the entire `expense-tracker` folder to:
```
C:\xampp\htdocs\expense-tracker
```

### 4. Create the Database
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click **"Import"** tab
3. Choose the file `database.sql` from this project
4. Click **"Go"** to execute

**Or** manually:
1. Click **"New"** in phpMyAdmin
2. Create database named `expense_tracker`
3. Select it, go to **SQL** tab
4. Paste contents of `database.sql` and execute

### 5. Configure Database Connection (if needed)
Edit `config/db.php` if your MySQL credentials differ from defaults:
- Host: `localhost`
- Username: `root`
- Password: `` (empty by default on XAMPP)

### 6. Open the App
Visit: `http://localhost/expense-tracker`

### 7. Register & Start Using
1. Click "Register" to create an account
2. Login with your credentials
3. Set a monthly budget from the sidebar
4. Start adding expenses!

## File Structure
```
expense-tracker/
├── config/
│   ├── db.php              # Database connection (PDO)
│   └── auth_check.php      # Session auth middleware
├── auth/
│   ├── login.php           # Login page
│   ├── register.php        # Registration page
│   └── logout.php          # Logout handler
├── dashboard/
│   ├── index.php           # Main dashboard
│   └── budget.php          # Set monthly budget
├── expenses/
│   ├── index.php           # List all expenses (with filters)
│   ├── add.php             # Add new expense
│   ├── edit.php            # Edit expense
│   └── delete.php          # Delete expense (supports AJAX)
├── reports/
│   └── index.php           # Charts & reports
├── assets/
│   ├── css/style.css       # All styles
│   └── js/app.js           # Client-side JS
├── includes/
│   ├── header.php          # Common header + sidebar
│   └── footer.php          # Common footer
├── database.sql            # SQL setup file
├── index.php               # Root redirect
└── README.md               # This file
```

## Security
- Passwords hashed with `password_hash()` (bcrypt)
- All queries use PDO prepared statements (SQL injection prevention)
- All outputs escaped with `htmlspecialchars()` (XSS prevention)
- Session-based authentication with unauthorized redirect
- User can only access their own data (user_id checks in all queries)

## Tech Stack
- **Frontend**: HTML5, CSS3, JavaScript, Chart.js
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+ / MariaDB
- **Server**: Apache (XAMPP)
