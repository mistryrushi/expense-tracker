<?php
require_once __DIR__ . '/../config/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$uid = $_SESSION['user_id'];
$month = date('n');
$year = date('Y');

// Total expenses this month
$stmt = $pdo->prepare('SELECT COALESCE(SUM(amount),0) as total FROM expenses WHERE user_id = ? AND MONTH(date) = ? AND YEAR(date) = ?');
$stmt->execute([$uid, $month, $year]);
$totalExpenses = $stmt->fetchColumn();

// Transaction count
$stmt = $pdo->prepare('SELECT COUNT(*) FROM expenses WHERE user_id = ? AND MONTH(date) = ? AND YEAR(date) = ?');
$stmt->execute([$uid, $month, $year]);
$txCount = $stmt->fetchColumn();

// Budget
$stmt = $pdo->prepare('SELECT amount FROM budgets WHERE user_id = ? AND month = ? AND year = ?');
$stmt->execute([$uid, $month, $year]);
$budget = $stmt->fetchColumn();
$remaining = $budget ? $budget - $totalExpenses : null;
$budgetPercent = ($budget > 0) 
    ? min(100, round(($totalExpenses / $budget) * 100)) 
    : 0;

// Top category
$stmt = $pdo->prepare('SELECT category, SUM(amount) as total FROM expenses WHERE user_id = ? AND MONTH(date) = ? AND YEAR(date) = ? GROUP BY category ORDER BY total DESC LIMIT 1');
$stmt->execute([$uid, $month, $year]);
$topCat = $stmt->fetch();

// Recent expenses
$stmt = $pdo->prepare('SELECT * FROM expenses WHERE user_id = ? ORDER BY date DESC LIMIT 5');
$stmt->execute([$uid]);
$recent = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">Dashboard</h1>

<?php if ($budget && $totalExpenses > $budget): ?>
<div class="alert alert-danger" style="font-weight:600;">
    ⚠️ Budget Exceeded! You've spent ₹<?= number_format($totalExpenses, 2) ?> against a budget of ₹<?= number_format($budget, 2) ?>.
</div>
<?php endif; ?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-rupee-sign"></i></div>
        <div class="stat-info">
            <h3>₹<?= number_format($totalExpenses, 2) ?></h3>
            <p>This Month's Expenses</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon <?= ($remaining !== null && $remaining < 0) ? 'red' : 'green' ?>">
            <i class="fas fa-wallet"></i>
        </div>
        <div class="stat-info">
            <h3><?= $budget ? '₹' . number_format(max(0, $remaining), 2) : 'Not Set' ?></h3>
            <p>Remaining Budget</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-receipt"></i></div>
        <div class="stat-info">
            <h3><?= $txCount ?></h3>
            <p>Transactions</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-star"></i></div>
        <div class="stat-info">
            <h3><?= $topCat ? htmlspecialchars($topCat['category']) : 'N/A' ?></h3>
            <p>Top Spending Category</p>
        </div>
    </div>
</div>

<?php if ($budget): ?>
<div class="card">
    <h3>Budget Usage (<?= date('F Y') ?>)</h3>
    <div class="progress-bar">
        <div class="progress-fill <?= $budgetPercent > 90 ? 'danger' : ($budgetPercent > 70 ? 'warn' : 'safe') ?>"
             style="width: <?= $budgetPercent ?>%"></div>
    </div>
    <p style="font-size:13px;color:var(--text-light);">
        ₹<?= number_format($totalExpenses, 2) ?> of ₹<?= number_format($budget, 2) ?> (<?= $budgetPercent ?>%)
    </p>
</div>
<?php endif; ?>

<div class="card">
    <h3>Recent Expenses</h3>
    <?php if (empty($recent)): ?>
        <p style="color:var(--text-light);">No expenses yet. <a href="/expense-tracker/expenses/add.php">Add one</a>.</p>
    <?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead><tr><th>Date</th><th>Category</th><th>Description</th><th>Amount</th></tr></thead>
            <tbody>
            <?php foreach ($recent as $e): ?>
            <tr>
                <td><?= date('M d, Y', strtotime($e['date'])) ?></td>
                <td><span class="badge badge-<?= strtolower($e['category']) ?>"><?= htmlspecialchars($e['category']) ?></span></td>
                <td><?= htmlspecialchars($e['description'] ?: '-') ?></td>
                <td>₹<?= number_format($e['amount'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
