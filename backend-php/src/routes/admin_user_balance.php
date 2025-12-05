<?php

require __DIR__ . '/admin_guard.php';

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$balance = isset($input['balance']) ? (float)$input['balance'] : null;

if ($balance === null) {
    json_response(['message' => 'balance is required'], 422);
}

// Update balance
$stmt = db()->prepare('UPDATE users SET balance = ? WHERE id = ?');
$stmt->execute([$balance, $userId]);

// Admin log
$log = db()->prepare('INSERT INTO admin_logs (admin_id, action, target) VALUES (?,?,?)');
$log->execute([
    (int)$adminUser['id'],
    'edit_balance',
    "user_id={$userId}, new_balance={$balance}",
]);

json_response(['message' => 'Balance updated']);

<?php

// Admin can adjust user balance (set to a specific value).

$admin = current_user();
if (!$admin || $admin['role'] !== 'admin') {
    json_response(['message' => 'Forbidden'], 403);
}

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$newBalance = isset($input['balance']) ? (float)$input['balance'] : null;

if ($newBalance === null || $newBalance < 0) {
    json_response(['message' => 'Invalid balance'], 422);
}

// $userId provided by router
$pdo = db();

$upd = $pdo->prepare('UPDATE users SET balance = ? WHERE id = ?');
$upd->execute([$newBalance, $userId]);

// Admin log
$log = $pdo->prepare('INSERT INTO admin_logs (admin_id, action, target) VALUES (?,?,?)');
$log->execute([
    (int)$admin['id'],
    'edit_balance',
    "User ID {$userId} new balance {$newBalance}",
]);

json_response(['message' => 'Balance updated']);


