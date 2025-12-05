<?php

require __DIR__ . '/admin_guard.php';

$stmt = db()->query('SELECT id, name, phone, role, balance, status, created_at FROM users ORDER BY created_at DESC');
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

json_response(['users' => $users]);

<?php

// List all users (admin only).

$admin = current_user();
if (!$admin || $admin['role'] !== 'admin') {
    json_response(['message' => 'Forbidden'], 403);
}

$stmt = db()->query('SELECT id, name, phone, role, balance, status, referral_code, referred_by, created_at FROM users ORDER BY created_at DESC');
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

json_response(['users' => $users]);


