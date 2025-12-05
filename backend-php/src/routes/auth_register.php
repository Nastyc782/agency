<?php

$input = json_decode(file_get_contents('php://input'), true) ?? [];

$name     = trim($input['name'] ?? '');
$phone    = trim($input['phone'] ?? '');
$password = $input['password'] ?? '';
$refCode  = trim($input['referral_code'] ?? '');

if ($name === '' || $phone === '' || $password === '') {
    json_response(['message' => 'name, phone and password are required'], 422);
}

// Check if phone already exists
$stmt = db()->prepare('SELECT id FROM users WHERE phone = ? LIMIT 1');
$stmt->execute([$phone]);
if ($stmt->fetch()) {
    json_response(['message' => 'Phone already registered'], 409);
}

$referredBy = null;
if ($refCode !== '') {
    $stmt = db()->prepare('SELECT id FROM users WHERE referral_code = ? LIMIT 1');
    $stmt->execute([$refCode]);
    if ($refUser = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $referredBy = $refUser['id'];
    }
}

$referralCode = 'REF' . random_int(100000, 999999);

$stmt = db()->prepare('INSERT INTO users (name, phone, password, role, balance, referral_code, referred_by, status) VALUES (?,?,?,?,?,?,?,?)');
$stmt->execute([
    $name,
    $phone,
    password_hash($password, PASSWORD_BCRYPT),
    'user',
    0,
    $referralCode,
    $referredBy,
    'active',
]);

$userId = (int)db()->lastInsertId();

// Activity log: registration
$stmt = db()->prepare('INSERT INTO activity_logs (user_id, type, description) VALUES (?,?,?)');
$stmt->execute([$userId, 'register', 'User registered']);

$payload = [
    'sub' => $userId,
    'role'=> 'user',
    'iat' => time(),
    'exp' => time() + $config['jwt']['ttl'],
];

$token = jwt_encode($payload);

json_response([
    'user' => [
        'id'     => $userId,
        'name'   => $name,
        'phone'  => $phone,
        'role'   => 'user',
        'balance'=> 0,
    ],
    'token' => $token,
]);




