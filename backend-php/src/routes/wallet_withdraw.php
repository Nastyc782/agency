<?php

// Create a withdrawal request (1 per 24 hours; balance must be sufficient; KYC for large amounts).

$user = current_user();
if (!$user) {
    json_response(['message' => 'Unauthorized'], 401);
}

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$amount = (float)($input['amount'] ?? 0);

if ($amount <= 0) {
    json_response(['message' => 'Invalid amount'], 422);
}

// KYC check for high withdrawals (>= 100000 RWF)
if ($amount >= 100000) {
    $stmtKyc = db()->prepare('SELECT status FROM kyc_profiles WHERE user_id = ? LIMIT 1');
    $stmtKyc->execute([(int)$user['id']]);
    $kyc = $stmtKyc->fetch(PDO::FETCH_ASSOC);
    if (!$kyc || $kyc['status'] !== 'verified') {
        json_response(['message' => 'Please complete KYC verification to withdraw this amount'], 403);
    }
}

// Check 1 withdrawal per 24 hours
$stmt = db()->prepare('
    SELECT id FROM withdrawals
    WHERE user_id = ? AND created_at >= (NOW() - INTERVAL 1 DAY)
    ORDER BY created_at DESC
    LIMIT 1
');
$stmt->execute([(int)$user['id']]);
if ($stmt->fetch()) {
    json_response(['message' => 'You can only request one withdrawal per 24 hours'], 400);
}

// Load fee settings
$pdo = db();
$feeRow = $pdo->query('SELECT withdrawal_fee_percent, withdrawal_fee_fixed FROM fee_settings LIMIT 1')->fetch(PDO::FETCH_ASSOC) ?: ['withdrawal_fee_percent' => 0, 'withdrawal_fee_fixed' => 0];
$wdFeePercent = (float)$feeRow['withdrawal_fee_percent'];
$wdFeeFixed   = (float)$feeRow['withdrawal_fee_fixed'];
$feeAmount    = round($amount * $wdFeePercent / 100 + $wdFeeFixed, 2);
$totalDebit   = $amount + $feeAmount;

// Check balance (must cover amount + fee)
if ((float)$user['balance'] < $totalDebit) {
    json_response(['message' => 'Insufficient balance to cover amount plus fees'], 400);
}

$pdo->beginTransaction();

try {
    // Deduct balance immediately (amount + fee)
    $upd = $pdo->prepare('UPDATE users SET balance = balance - ? WHERE id = ?');
    $upd->execute([$totalDebit, (int)$user['id']]);

    // Create withdrawal pending
    $ins = $pdo->prepare('
        INSERT INTO withdrawals (user_id, amount, status, admin_note)
        VALUES (?,?,?,?)
    ');
    $ins->execute([
        (int)$user['id'],
        $amount,
        'pending',
        null,
    ]);
    $withdrawalId = (int)$pdo->lastInsertId();

    // Activity log
    $log = $pdo->prepare('INSERT INTO activity_logs (user_id, type, description) VALUES (?,?,?)');
    $log->execute([
        (int)$user['id'],
        'withdraw_request',
        "Withdrawal request of {$amount} RWF (fee {$feeAmount}, total debit {$totalDebit}) (ID {$withdrawalId})",
    ]);

    $pdo->commit();

    json_response([
        'message'        => 'Withdrawal request created',
        'withdrawal_id'  => $withdrawalId,
    ]);
} catch (Throwable $e) {
    $pdo->rollBack();
    json_response(['message' => 'Failed to create withdrawal', 'error' => $e->getMessage()], 500);
}

