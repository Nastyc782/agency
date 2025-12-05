<?php

$input = json_decode(file_get_contents('php://input'), true) ?? [];

$phone    = trim($input['phone'] ?? '');
$password = $input['password'] ?? '';

if ($phone === '' || $password === '') {
    json_response(['message' => 'phone and password are required'], 422);
}

$stmt = db()->prepare('SELECT * FROM users WHERE phone = ? LIMIT 1');
$stmt->execute([$phone]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($password, $user['password'])) {
    json_response(['message' => 'Invalid credentials'], 401);
}

if ($user['status'] !== 'active') {
    json_response(['message' => 'User is blocked'], 403);
}

$payload = [
    'sub'  => (int)$user['id'],
    'role' => $user['role'],
    'iat'  => time(),
    'exp'  => time() + $config['jwt']['ttl'],
];

$token = jwt_encode($payload);

// Activity log: login
$stmt = db()->prepare('INSERT INTO activity_logs (user_id, type, description) VALUES (?,?,?)');
$stmt->execute([(int)$user['id'], 'login', 'User logged in']);

json_response([
    'user' => [
        'id'      => (int)$user['id'],
        'name'    => $user['name'],
        'phone'   => $user['phone'],
        'role'    => $user['role'],
        'balance' => (float)$user['balance'],
    ],
    'token' => $token,
]);




