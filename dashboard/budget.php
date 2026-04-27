<?php
require_once __DIR__ . '/../config/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$uid = $_SESSION['user_id'];
$month = date('n');
$year = date('Y');
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = floatval($_POST['amount'] ?? 0);
    $m = intval($_POST['month'] ?? $month);
    $y = intval($_POST['year'] ?? $year);
    if ($amount > 0) {
        $stmt = $pdo->prepare('INSERT INTO budgets (user_id, month, year, amount) VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE amount = ?');
        $stmt->execute([$uid, $m, $y, $amount, $amount]);
        $success = 'Budget saved!';
    }
}

$amount = $_POST['amount'] ?? 0;

// Check if budget exists
$stmt = $pdo->prepare("SELECT id FROM budgets WHERE user_id = ? AND month = ? AND year = ?");
$stmt->execute([$uid, $month, $year]);

if ($stmt->rowCount() > 0) {
    // UPDATE existing budget
    $stmt = $pdo->prepare("UPDATE budgets SET amount = ? WHERE user_id = ? AND month = ? AND year = ?");
    $stmt->execute([$amount, $uid, $month, $year]);
} else {
    // INSERT new budget
    $stmt = $pdo->prepare("INSERT INTO budgets (user_id, month, year, amount) VALUES (?, ?, ?, ?)");
    $stmt->execute([$uid, $month, $year, $amount]);
}

echo "Budget updated successfully!";

// Get current budget
$stmt = $pdo->prepare('SELECT amount FROM budgets WHERE user_id = ? AND month = ? AND year = ?');
$stmt->execute([$uid, $month, $year]);
$currentBudget = $stmt->fetchColumn();

require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">Set Monthly Budget</h1>

<?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

<div class="card" style="max-width:500px;">
    <h3>Budget for <?= date('F Y') ?></h3>
    <?php if ($currentBudget): ?>
        <p style="margin-bottom:16px;">Current budget: <strong>₹<?= number_format($currentBudget, 2) ?></strong></p>
    <?php endif; ?>
    <form method="POST">
        <input type="hidden" name="month" value="<?= $month ?>">
        <input type="hidden" name="year" value="<?= $year ?>">
        <div class="form-group">
            <label>Budget Amount (₹)</label>
            <input type="number" name="amount" step="0.01" min="1" value="<?= $currentBudget ?: '' ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Save Budget</button>
    </form>
    
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
