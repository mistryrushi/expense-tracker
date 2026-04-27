<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker</title>
    <link rel="stylesheet" href="/expense-tracker/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
</head>
<body>
<?php if (isset($_SESSION['user_id'])): ?>
<div class="app-layout">
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-wallet"></i>
            <span>ExpenseTracker</span>
        </div>
        <ul class="sidebar-menu">
            <li><a href="/expense-tracker/dashboard/"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="/expense-tracker/expenses/add.php"><i class="fas fa-plus-circle"></i> Add Expense</a></li>
            <li><a href="/expense-tracker/expenses/"><i class="fas fa-list"></i> All Expenses</a></li>
            <li><a href="/expense-tracker/reports/"><i class="fas fa-chart-pie"></i> Reports</a></li>
            <li><a href="/expense-tracker/dashboard/budget.php"><i class="fas fa-piggy-bank"></i> Set Budget</a></li>
        </ul>
        <div class="sidebar-footer">
            <span>Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
            <a href="/expense-tracker/auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>
    <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
    <main class="main-content">
<?php endif; ?>
