<?php

require __DIR__ . '/admin_guard.php';

$stmt = db()->query('SELECT k.*, u.name AS user_name, u.phone FROM kyc_profiles k JOIN users u ON k.user_id = u.id ORDER BY k.created_at DESC');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

json_response(['kyc' => $rows]);


