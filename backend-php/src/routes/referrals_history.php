<?php

// Protected: list referral bonuses earned by current user (as inviter)

$user = current_user();
if (!$user) {
    json_response(['message' => 'Unauthorized'], 401);
}

$stmt = db()->prepare('
    SELECT rb.id,
           rb.amount,
           rb.created_at,
           ru.name AS referred_name,
           ru.phone AS referred_phone,
           d.amount AS deposit_amount,
           d.trans_id
    FROM referral_bonuses rb
    JOIN users ru ON rb.referred_user_id = ru.id
    JOIN deposits d ON rb.deposit_id = d.id
    WHERE rb.inviter_id = ?
    ORDER BY rb.created_at DESC
');
$stmt->execute([(int)$user['id']]);
$bonuses = $stmt->fetchAll(PDO::FETCH_ASSOC);

json_response(['referrals' => $bonuses]);


