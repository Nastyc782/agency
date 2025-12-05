<?php

require __DIR__ . '/admin_guard.php';

$stmt = db()->query('SELECT w.id, u.name AS user_name, u.phone, w.amount, w.status, w.admin_note, w.created_at FROM withdrawals w JOIN users u ON w.user_id = u.id ORDER BY w.created_at DESC');
$withdrawals = $stmt->fetchAll(PDO::FETCH_ASSOC);

json_response(['withdrawals' => $withdrawals]);

<?php

// List all withdrawals (admin only).

$admin = current_user();
if (!$admin || $admin['role'] !== 'admin') {
    json_response(['message' => 'Forbidden'], 403);
}

$stmt = db()->query('
    SELECT w.id, w.user_id, u.name AS user_name, w.amount, w.status, w.admin_note, w.created_at
    FROM withdrawals w
    JOIN users u ON w.user_id = u.id
    ORDER BY w.created_at DESC
    LIMIT 100
');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

json_response(['withdrawals' => $rows]);


