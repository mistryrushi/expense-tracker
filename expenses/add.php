<?php
require_once __DIR__ . '/../config/auth_check.php';
require_once __DIR__ . '/../config/db.php';
var_dump($pdo);

$uid = $_SESSION['user_id'];
var_dump($uid);
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = floatval($_POST['amount'] ?? 0);
    $category = $_POST['category'] ?? '';
    $date = $_POST['date'] ?? '';
    $desc = trim($_POST['description'] ?? '');
    $categories = ['Food','Travel','Shopping','Bills','Others'];

    if ($amount <= 0 || !in_array($category, $categories) || empty($date)) {
        $error = 'Please fill in all required fields correctly.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO expenses (user_id, amount, category, description, date) VALUES (?, ?, ?, ?, ?)');
        try {
    $stmt->execute([$uid, $amount, $category, $desc, $date]);
    $success = 'Expense added successfully!';
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage();
}
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">Add Expense</h1>

<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

<div class="card" style="max-width:500px;">
    <form method="POST">
        <div class="form-group">
            <label>Amount (₹) *</label>
            <input type="number" name="amount" step="0.01" min="0.01" required>
        </div>
        <div class="form-group">
            <label>Category *</label>
            <select name="category" required>
                <option value="">Select Category</option>
                <option>Food</option>
                <option>Travel</option>
                <option>Shopping</option>
                <option>Bills</option>
                <option>Others</option>
            </select>
        </div>
        <div class="form-group">
            <label>Date *</label>
            <input type="date" name="date" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="3" placeholder="Optional description..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Add Expense</button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
