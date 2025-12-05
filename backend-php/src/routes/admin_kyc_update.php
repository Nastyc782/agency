<?php

require __DIR__ . '/admin_guard.php';

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$status = $input['status'] ?? null;
$note   = $input['admin_note'] ?? '';

if (!in_array($status, ['verified', 'rejected'], true)) {
    json_response(['message' => 'status must be verified or rejected'], 422);
}

$stmt = db()->prepare('UPDATE kyc_profiles SET status = ?, admin_note = ? WHERE id = ?');
$stmt->execute([$status, $note, $kycId]);

$log = db()->prepare('INSERT INTO admin_logs (admin_id, action, target) VALUES (?,?,?)');
$log->execute([
    (int)$adminUser['id'],
    'kyc_update',
    "kyc_id={$kycId}, status={$status}",
]);

json_response(['message' => 'KYC updated']);


