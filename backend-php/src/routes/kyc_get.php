<?php

$user = current_user();
if (!$user) {
    json_response(['message' => 'Unauthorized'], 401);
}

$stmt = db()->prepare('SELECT * FROM kyc_profiles WHERE user_id = ? LIMIT 1');
$stmt->execute([(int)$user['id']]);
$kyc = $stmt->fetch(PDO::FETCH_ASSOC);

json_response(['kyc' => $kyc]);


