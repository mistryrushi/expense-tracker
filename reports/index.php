<?php
require_once __DIR__ . '/../config/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$uid = $_SESSION['user_id'];
$month = date('n');
$year = date('Y');

// Category breakdown
$stmt = $pdo->prepare('SELECT category, SUM(amount) as total FROM expenses WHERE user_id = ? AND MONTH(date) = ? AND YEAR(date) = ? GROUP BY category ORDER BY total DESC');
$stmt->execute([$uid, $month, $year]);
$categoryData = $stmt->fetchAll();

// Monthly totals (last 6 months)
$monthlyData = [];
for ($i = 5; $i >= 0; $i--) {
    $m = date('n', strtotime("-$i months"));
    $y = date('Y', strtotime("-$i months"));
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(amount),0) FROM expenses WHERE user_id = ? AND MONTH(date) = ? AND YEAR(date) = ?');
    $stmt->execute([$uid, $m, $y]);
    $monthlyData[] = [
        'label' => date('M Y', strtotime("-$i months")),
        'total' => floatval($stmt->fetchColumn())
    ];
}

$catLabels = array_column($categoryData, 'category');
$catValues = array_column($categoryData, 'total');
$monthLabels = array_column($monthlyData, 'label');
$monthValues = array_column($monthlyData, 'total');

require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">Reports - <?= date('F Y') ?></h1>

<?php if (empty($categoryData)): ?>
<div class="card"><p style="color:var(--text-light);">No expense data yet. Add some expenses to see reports.</p></div>
<?php else: ?>

<div class="stats-grid" style="margin-bottom:24px;">
    <?php foreach ($categoryData as $c): ?>
    <div class="stat-card">
        <div class="stat-icon <?= ['Food'=>'orange','Travel'=>'blue','Shopping'=>'green','Bills'=>'red','Others'=>'blue'][$c['category']] ?? 'blue' ?>">
            <i class="fas fa-<?= ['Food'=>'utensils','Travel'=>'plane','Shopping'=>'shopping-bag','Bills'=>'file-invoice','Others'=>'ellipsis-h'][$c['category']] ?? 'tag' ?>"></i>
        </div>
        <div class="stat-info">
            <h3>₹<?= number_format($c['total'], 2) ?></h3>
            <p><?= htmlspecialchars($c['category']) ?></p>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="charts-grid">
    <div class="card">
        <h3>Category Breakdown</h3>
        <canvas id="pieChart"></canvas>
    </div>
    <div class="card">
        <h3>Monthly Trend (Last 6 Months)</h3>
        <canvas id="barChart"></canvas>
    </div>
</div>

<script>
const colors = ['#f59e0b','#2563eb','#22c55e','#ef4444','#64748b'];
new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
        labels: <?= json_encode($catLabels) ?>,
        datasets: [{
            data: <?= json_encode(array_map('floatval', $catValues)) ?>,
            backgroundColor: colors.slice(0, <?= count($catLabels) ?>)
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($monthLabels) ?>,
        datasets: [{
            label: 'Expenses (₹)',
            data: <?= json_encode($monthValues) ?>,
            backgroundColor: '#2563eb',
            borderRadius: 6
        }]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true } }, plugins: { legend: { display: false } } }
});
</script>

<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
