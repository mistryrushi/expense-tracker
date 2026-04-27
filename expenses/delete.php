<?php
require_once __DIR__ . '/../config/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$uid = $_SESSION['user_id'];
$id = intval($_GET['id'] ?? 0);

$stmt = $pdo->prepare('DELETE FROM expenses WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $uid]);

if (isset($_GET['ajax'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => true]);
    exit;
}

header('Location: index.php');
exit;
