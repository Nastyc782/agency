<?php

require __DIR__ . '/admin_guard.php';

$input = json_decode(file_get_contents('php://input'), true) ?? [];

$dep = isset($input['deposit_fee_percent']) ? (float)$input['deposit_fee_percent'] : null;
$wdp = isset($input['withdrawal_fee_percent']) ? (float)$input['withdrawal_fee_percent'] : null;
$wdf = isset($input['withdrawal_fee_fixed']) ? (float)$input['withdrawal_fee_fixed'] : null;

if ($dep === null || $wdp === null || $wdf === null) {
    json_response(['message' => 'All fee fields are required'], 422);
}

$stmt = db()->prepare('UPDATE fee_settings SET deposit_fee_percent = ?, withdrawal_fee_percent = ?, withdrawal_fee_fixed = ? WHERE id = 1');
$stmt->execute([$dep, $wdp, $wdf]);

$log = db()->prepare('INSERT INTO admin_logs (admin_id, action, target) VALUES (?,?,?)');
$log->execute([
    (int)$adminUser['id'],
    'update_fees',
    "deposit={$dep}, withdrawal_percent={$wdp}, withdrawal_fixed={$wdf}",
]);

json_response(['message' => 'Fee settings updated']);


