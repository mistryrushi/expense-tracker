<?php
require_once __DIR__ . '/../config/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$uid = $_SESSION['user_id'];

// Filter
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$cat = $_GET['category'] ?? '';

$sql = 'SELECT * FROM expenses WHERE user_id = ?';
$params = [$uid];

if ($from) { $sql .= ' AND date >= ?'; $params[] = $from; }
if ($to) { $sql .= ' AND date <= ?'; $params[] = $to; }
if ($cat) { $sql .= ' AND category = ?'; $params[] = $cat; }

$sql .= ' ORDER BY date DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$expenses = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">All Expenses</h1>

<div class="card">
    <form class="filter-bar" method="GET">
        <div class="form-group">
            <label>From</label>
            <input type="date" name="from" value="<?= htmlspecialchars($from) ?>">
        </div>
        <div class="form-group">
            <label>To</label>
            <input type="date" name="to" value="<?= htmlspecialchars($to) ?>">
        </div>
        <div class="form-group">
            <label>Category</label>
            <select name="category">
                <option value="">All</option>
                <?php foreach (['Food','Travel','Shopping','Bills','Others'] as $c): ?>
                <option <?= $cat === $c ? 'selected' : '' ?>><?= $c ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    </form>

    <div class="table-wrapper">
        <table>
            <thead><tr><th>Date</th><th>Category</th><th>Description</th><th>Amount</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (empty($expenses)): ?>
                <tr><td colspan="5" style="text-align:center;color:var(--text-light);">No expenses found.</td></tr>
            <?php endif; ?>
            <?php foreach ($expenses as $e): ?>
            <tr id="row-<?= $e['id'] ?>">
                <td><?= date('M d, Y', strtotime($e['date'])) ?></td>
                <td><span class="badge badge-<?= strtolower($e['category']) ?>"><?= htmlspecialchars($e['category']) ?></span></td>
                <td><?= htmlspecialchars($e['description'] ?: '-') ?></td>
                <td>₹<?= number_format($e['amount'], 2) ?></td>
                <td class="actions">
                    <a href="edit.php?id=<?= $e['id'] ?>" class="edit"><i class="fas fa-edit"></i></a>
                    <a href="javascript:void(0)" class="delete" onclick="ajaxDelete(<?= $e['id'] ?>, document.getElementById('row-<?= $e['id'] ?>'))"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
