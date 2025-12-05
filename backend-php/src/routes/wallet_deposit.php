<?php

// Simulated MTN Mobile Money deposit with referral bonus and KYC check.

$user = current_user();
if (!$user) {
    json_response(['message' => 'Unauthorized'], 401);
}

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$amount = (float)($input['amount'] ?? 0);

if ($amount <= 0) {
    json_response(['message' => 'Invalid amount'], 422);
}

// KYC check for high deposits (>= 100000 RWF)
if ($amount >= 100000) {
    $stmtKyc = db()->prepare('SELECT status FROM kyc_profiles WHERE user_id = ? LIMIT 1');
    $stmtKyc->execute([(int)$user['id']]);
    $kyc = $stmtKyc->fetch(PDO::FETCH_ASSOC);
    if (!$kyc || $kyc['status'] !== 'verified') {
        json_response(['message' => 'Please complete KYC verification to deposit this amount'], 403);
    }
}

$pdo = db();
// Load fee settings (single row)
$feeRow = $pdo->query('SELECT deposit_fee_percent FROM fee_settings LIMIT 1')->fetch(PDO::FETCH_ASSOC) ?: ['deposit_fee_percent' => 0];
$depositFeePercent = (float)$feeRow['deposit_fee_percent'];
$feeAmount = round($amount * $depositFeePercent / 100, 2);
$netAmount = $amount - $feeAmount;
if ($netAmount <= 0) {
    json_response(['message' => 'Deposit amount too small after fees'], 422);
}

$pdo->beginTransaction();

try {
    // Create deposit with status=success (simulate instant payment)
    $stmt = $pdo->prepare('
        INSERT INTO deposits (user_id, amount, payment_method, status, trans_id, proof)
        VALUES (?,?,?,?,?,?)
    ');
    $transId = 'MTN-' . time() . '-' . random_int(1000, 9999);
    $stmt->execute([
        (int)$user['id'],
        $amount,
        'mtn',
        'success',
        $transId,
        null,
    ]);

    $depositId = (int)$pdo->lastInsertId();

    // Update user balance with net amount (after fee)
    $upd = $pdo->prepare('UPDATE users SET balance = balance + ? WHERE id = ?');
    $upd->execute([$netAmount, (int)$user['id']]);

    // Activity: recharge
    $log = $pdo->prepare('INSERT INTO activity_logs (user_id, type, description) VALUES (?,?,?)');
    $log->execute([
        (int)$user['id'],
        'recharge',
        "Deposit of {$amount} RWF via MTN (net {$netAmount}, fee {$feeAmount}), trans_id {$transId}",
    ]);

    // Referral bonus: 10% to inviter if exists
    if (!empty($user['referred_by'])) {
        $bonus = round($amount * 0.10, 2);

        // Insert referral bonus record
        $ref = $pdo->prepare('
            INSERT INTO referral_bonuses (inviter_id, referred_user_id, deposit_id, amount)
            VALUES (?,?,?,?)
        ');
        $ref->execute([
            (int)$user['referred_by'],
            (int)$user['id'],
            $depositId,
            $bonus,
        ]);

        // Credit inviter balance
        $updInv = $pdo->prepare('UPDATE users SET balance = balance + ? WHERE id = ?');
        $updInv->execute([$bonus, (int)$user['referred_by']]);

        // Activity log for inviter
        $logInv = $pdo->prepare('INSERT INTO activity_logs (user_id, type, description) VALUES (?,?,?)');
        $logInv->execute([
            (int)$user['referred_by'],
            'referral_bonus',
            "Referral bonus of {$bonus} RWF from user ID {$user['id']} deposit #{$depositId}",
        ]);
    }

    $pdo->commit();

    json_response([
        'message'    => 'Deposit successful',
        'deposit_id' => $depositId,
        'trans_id'   => $transId,
    ]);
} catch (Throwable $e) {
    $pdo->rollBack();
    json_response(['message' => 'Failed to create deposit', 'error' => $e->getMessage()], 500);
}

