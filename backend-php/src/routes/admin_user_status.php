<?php

require __DIR__ . '/admin_guard.php';

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$status = $input['status'] ?? null;

if (!in_array($status, ['active', 'blocked'], true)) {
    json_response(['message' => 'status must be active or blocked'], 422);
}

$stmt = db()->prepare('UPDATE users SET status = ? WHERE id = ?');
$stmt->execute([$status, $userId]);

$log = db()->prepare('INSERT INTO admin_logs (admin_id, action, target) VALUES (?,?,?)');
$log->execute([
    (int)$adminUser['id'],
    'change_status',
    "user_id={$userId}, status={$status}",
]);

json_response(['message' => 'User status updated']);

<?php

// Admin can block/unblock user.

$admin = current_user();
if (!$admin || $admin['role'] !== 'admin') {
    json_response(['message' => 'Forbidden'], 403);
}

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$status = $input['status'] ?? null;

if (!in_array($status, ['active', 'blocked'], true)) {
    json_response(['message' => 'Invalid status'], 422);
}

// $userId provided by router
$pdo = db();

$upd = $pdo->prepare('UPDATE users SET status = ? WHERE id = ?');
$upd->execute([$status, $userId]);

// Admin log
$log = $pdo->prepare('INSERT INTO admin_logs (admin_id, action, target) VALUES (?,?,?)');
$log->execute([
    (int)$admin['id'],
    'change_status',
    "User ID {$userId} status {$status}",
]);

json_response(['message' => 'Status updated']);


