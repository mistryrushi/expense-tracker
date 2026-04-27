<?php
require_once __DIR__ . '/../config/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$uid = $_SESSION['user_id'];
$id = intval($_GET['id'] ?? 0);
$error = '';
$success = '';

$stmt = $pdo->prepare('SELECT * FROM expenses WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $uid]);
$expense = $stmt->fetch();

if (!$expense) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = floatval($_POST['amount'] ?? 0);
    $category = $_POST['category'] ?? '';
    $date = $_POST['date'] ?? '';
    $desc = trim($_POST['description'] ?? '');
    $categories = ['Food','Travel','Shopping','Bills','Others'];

    if ($amount <= 0 || !in_array($category, $categories) || empty($date)) {
        $error = 'Please fill in all fields correctly.';
    } else {
        $stmt = $pdo->prepare('UPDATE expenses SET amount = ?, category = ?, description = ?, date = ? WHERE id = ? AND user_id = ?');
        $stmt->execute([$amount, $category, $desc, $date, $id, $uid]);
        $success = 'Expense updated!';
        $expense = array_merge($expense, ['amount' => $amount, 'category' => $category, 'description' => $desc, 'date' => $date]);
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">Edit Expense</h1>

<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

<div class="card" style="max-width:500px;">
    <form method="POST">
        <div class="form-group">
            <label>Amount (₹)</label>
            <input type="number" name="amount" step="0.01" min="0.01" value="<?= $expense['amount'] ?>" required>
        </div>
        <div class="form-group">
            <label>Category</label>
            <select name="category" required>
                <?php foreach (['Food','Travel','Shopping','Bills','Others'] as $c): ?>
                <option <?= $expense['category'] === $c ? 'selected' : '' ?>><?= $c ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" value="<?= $expense['date'] ?>" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="3"><?= htmlspecialchars($expense['description']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update Expense</button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
