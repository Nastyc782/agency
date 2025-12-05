<?php

$user = current_user();
if (!$user) {
    json_response(['message' => 'Unauthorized'], 401);
}

// Fetch active + completed packages
$stmt = db()->prepare('SELECT up.*, p.name AS package_name FROM user_packages up JOIN packages p ON up.package_id = p.id WHERE up.user_id = ?');
$stmt->execute([(int)$user['id']]);
$userPackages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch last 10 activities
$stmt = db()->prepare('SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 10');
$stmt->execute([(int)$user['id']]);
$activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

json_response([
    'user' => [
        'id'      => (int)$user['id'],
        'name'    => $user['name'],
        'phone'   => $user['phone'],
        'role'    => $user['role'],
        'balance' => (float)$user['balance'],
        'referral_code' => $user['referral_code'],
    ],
    'packages'   => $userPackages,
    'activities' => $activities,
]);




