<?php

// Protected: list deposits and withdrawals for the current user

$user = current_user();
if (!$user) {
    json_response(['message' => 'Unauthorized'], 401);
}

$pdo = db();

$stmt = $pdo->prepare('SELECT id, amount, payment_method, status, trans_id, created_at FROM deposits WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([(int)$user['id']]);
$deposits = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare('SELECT id, amount, status, admin_note, created_at FROM withdrawals WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([(int)$user['id']]);
$withdrawals = $stmt->fetchAll(PDO::FETCH_ASSOC);

json_response([
    'deposits'    => $deposits,
    'withdrawals' => $withdrawals,
]);

<?php

// Return recent deposits and withdrawals for the current user.

$user = current_user();
if (!$user) {
    json_response(['message' => 'Unauthorized'], 401);
}

$userId = (int)$user['id'];

// Last 20 deposits
$stmt = db()->prepare('
    SELECT id, amount, payment_method, status, trans_id, created_at
    FROM deposits
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 20
');
$stmt->execute([$userId]);
$deposits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Last 20 withdrawals
$stmt = db()->prepare('
    SELECT id, amount, status, admin_note, created_at
    FROM withdrawals
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 20
');
$stmt->execute([$userId]);
$withdrawals = $stmt->fetchAll(PDO::FETCH_ASSOC);

json_response([
    'deposits'    => $deposits,
    'withdrawals' => $withdrawals,
]);


