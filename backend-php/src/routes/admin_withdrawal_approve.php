<?php

require __DIR__ . '/admin_guard.php';

$pdo = db();

// Ensure withdrawal exists and is pending
$stmt = $pdo->prepare('SELECT * FROM withdrawals WHERE id = ?');
$stmt->execute([$withdrawalId]);
$w = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$w) {
    json_response(['message' => 'Withdrawal not found'], 404);
}
if ($w['status'] !== 'pending') {
    json_response(['message' => 'Withdrawal not pending'], 400);
}

$upd = $pdo->prepare('UPDATE withdrawals SET status = "approved" WHERE id = ?');
$upd->execute([$withdrawalId]);

$log = $pdo->prepare('INSERT INTO admin_logs (admin_id, action, target) VALUES (?,?,?)');
$log->execute([
    (int)$adminUser['id'],
    'withdrawal_approve',
    "withdrawal_id={$withdrawalId}",
]);

json_response(['message' => 'Withdrawal approved']);

<?php

// Approve a withdrawal (admin only). In real life, this is after sending money.

$admin = current_user();
if (!$admin || $admin['role'] !== 'admin') {
    json_response(['message' => 'Forbidden'], 403);
}

// $withdrawalId provided by router
$pdo = db();

$stmt = $pdo->prepare('SELECT * FROM withdrawals WHERE id = ?');
$stmt->execute([$withdrawalId]);
$w = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$w) {
    json_response(['message' => 'Withdrawal not found'], 404);
}

if ($w['status'] !== 'pending') {
    json_response(['message' => 'Withdrawal not pending'], 400);
}

$upd = $pdo->prepare('UPDATE withdrawals SET status = "approved" WHERE id = ?');
$upd->execute([$withdrawalId]);

// Activity log for user
$log = $pdo->prepare('INSERT INTO activity_logs (user_id, type, description) VALUES (?,?,?)');
$log->execute([
    (int)$w['user_id'],
    'withdraw_approved',
    "Withdrawal #{$withdrawalId} for {$w['amount']} RWF approved",
]);

// Admin log
$adminLog = $pdo->prepare('INSERT INTO admin_logs (admin_id, action, target) VALUES (?,?,?)');
$adminLog->execute([
    (int)$admin['id'],
    'withdraw_approve',
    "Withdrawal ID {$withdrawalId}",
]);

json_response(['message' => 'Withdrawal approved']);


