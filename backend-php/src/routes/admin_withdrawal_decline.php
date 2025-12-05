<?php

require __DIR__ . '/admin_guard.php';

$pdo = db();

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$note = $input['admin_note'] ?? '';

$stmt = $pdo->prepare('SELECT * FROM withdrawals WHERE id = ?');
$stmt->execute([$withdrawalId]);
$w = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$w) {
    json_response(['message' => 'Withdrawal not found'], 404);
}
if ($w['status'] !== 'pending') {
    json_response(['message' => 'Withdrawal not pending'], 400);
}

$pdo->beginTransaction();

try {
    // Refund user balance
    $updUser = $pdo->prepare('UPDATE users SET balance = balance + ? WHERE id = ?');
    $updUser->execute([(float)$w['amount'], (int)$w['user_id']]);

    // Update withdrawal
    $upd = $pdo->prepare('UPDATE withdrawals SET status = "declined", admin_note = ? WHERE id = ?');
    $upd->execute([$note, $withdrawalId]);

    $log = $pdo->prepare('INSERT INTO admin_logs (admin_id, action, target) VALUES (?,?,?)');
    $log->execute([
        (int)$adminUser['id'],
        'withdrawal_decline',
        "withdrawal_id={$withdrawalId}",
    ]);

    $pdo->commit();
    json_response(['message' => 'Withdrawal declined and funds returned to user']);
} catch (Throwable $e) {
    $pdo->rollBack();
    json_response(['message' => 'Failed to decline withdrawal', 'error' => $e->getMessage()], 500);
}

<?php

// Decline a withdrawal (admin only). Refunds amount to user balance.

$admin = current_user();
if (!$admin || $admin['role'] !== 'admin') {
    json_response(['message' => 'Forbidden'], 403);
}

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$note = $input['admin_note'] ?? 'Declined by admin';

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

$pdo->beginTransaction();

try {
    // Refund user balance
    $refund = $pdo->prepare('UPDATE users SET balance = balance + ? WHERE id = ?');
    $refund->execute([(float)$w['amount'], (int)$w['user_id']]);

    // Mark as declined
    $upd = $pdo->prepare('UPDATE withdrawals SET status = "declined", admin_note = ? WHERE id = ?');
    $upd->execute([$note, $withdrawalId]);

    // Activity log for user
    $log = $pdo->prepare('INSERT INTO activity_logs (user_id, type, description) VALUES (?,?,?)');
    $log->execute([
        (int)$w['user_id'],
        'withdraw_declined',
        "Withdrawal #{$withdrawalId} for {$w['amount']} RWF declined: {$note}",
    ]);

    // Admin log
    $adminLog = $pdo->prepare('INSERT INTO admin_logs (admin_id, action, target) VALUES (?,?,?)');
    $adminLog->execute([
        (int)$admin['id'],
        'withdraw_decline',
        "Withdrawal ID {$withdrawalId}",
    ]);

    $pdo->commit();
    json_response(['message' => 'Withdrawal declined and amount refunded']);
} catch (Throwable $e) {
    $pdo->rollBack();
    json_response(['message' => 'Failed to decline withdrawal', 'error' => $e->getMessage()], 500);
}


