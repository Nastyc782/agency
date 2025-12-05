<?php

require __DIR__ . '/admin_guard.php';

$stmt = db()->query('SELECT d.id, u.name AS user_name, u.phone, d.amount, d.payment_method, d.status, d.trans_id, d.created_at FROM deposits d JOIN users u ON d.user_id = u.id ORDER BY d.created_at DESC');
$deposits = $stmt->fetchAll(PDO::FETCH_ASSOC);

json_response(['deposits' => $deposits]);

<?php

// List all deposits (admin only).

$admin = current_user();
if (!$admin || $admin['role'] !== 'admin') {
    json_response(['message' => 'Forbidden'], 403);
}

$stmt = db()->query('
    SELECT d.id, d.user_id, u.name AS user_name, d.amount, d.payment_method, d.status, d.trans_id, d.created_at
    FROM deposits d
    JOIN users u ON d.user_id = u.id
    ORDER BY d.created_at DESC
    LIMIT 100
');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

json_response(['deposits' => $rows]);


