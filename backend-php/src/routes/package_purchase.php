<?php

// Protected: user buys a package using existing balance

$user = current_user();
if (!$user) {
    json_response(['message' => 'Unauthorized'], 401);
}

// Load package
$stmt = db()->prepare('SELECT * FROM packages WHERE id = ?');
$stmt->execute([$packageId]);
$package = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$package) {
    json_response(['message' => 'Package not found'], 404);
}

$price = (float)$package['price'];

// Check balance
if ((float)$user['balance'] < $price) {
    json_response(['message' => 'Insufficient balance'], 400);
}

// Deduct balance
$updUser = db()->prepare('UPDATE users SET balance = balance - ? WHERE id = ?');
$updUser->execute([$price, (int)$user['id']]);

// Create user_package (active, starts now)
$remainingDays = (int)$package['duration_days'];
$now = date('Y-m-d H:i:s');
$end = (new DateTimeImmutable($now))->modify('+' . $remainingDays . ' days')->format('Y-m-d H:i:s');

$ins = db()->prepare('INSERT INTO user_packages (user_id, package_id, daily_income, remaining_days, status, auto_start_time, auto_end_time) VALUES (?,?,?,?,?,?,?)');
$ins->execute([
    (int)$user['id'],
    (int)$package['id'],
    (float)$package['daily_income'],
    $remainingDays,
    'active',
    $now,
    $end,
]);

$userPackageId = (int)db()->lastInsertId();

// Activity log
$log = db()->prepare('INSERT INTO activity_logs (user_id, type, description) VALUES (?,?,?)');
$log->execute([
    (int)$user['id'],
    'package_purchase',
    "Purchased package {$package['name']} (price {$price})",
]);

json_response([
    'message' => 'Package purchased successfully',
    'user_package_id' => $userPackageId,
]);

<?php

// Purchase a package using user's current balance.
// Assumes payment via MTN is already reflected in balance (via deposit endpoint).

$user = current_user();
if (!$user) {
    json_response(['message' => 'Unauthorized'], 401);
}

$input = json_decode(file_get_contents('php://input'), true) ?? [];

// $packageId is provided by router (public/index.php)
if ($packageId <= 0) {
    json_response(['message' => 'Invalid package id'], 400);
}

// Load package
$stmt = db()->prepare('SELECT * FROM packages WHERE id = ?');
$stmt->execute([$packageId]);
$pkg = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pkg) {
    json_response(['message' => 'Package not found'], 404);
}

$price = (float)$pkg['price'];

if ((float)$user['balance'] < $price) {
    json_response(['message' => 'Insufficient balance. Please recharge first.'], 400);
}

// Deduct balance
$pdo = db();
$pdo->beginTransaction();

try {
    $upd = $pdo->prepare('UPDATE users SET balance = balance - ? WHERE id = ?');
    $upd->execute([$price, (int)$user['id']]);

    // Create user_package
    $insert = $pdo->prepare('
        INSERT INTO user_packages (user_id, package_id, daily_income, remaining_days, status, auto_start_time, auto_end_time)
        VALUES (?,?,?,?,?,?,?)
    ');

    $autoStart = date('Y-m-d H:i:s');
    $autoEnd   = date('Y-m-d H:i:s', strtotime("+{$pkg['duration_days']} days"));

    $insert->execute([
        (int)$user['id'],
        (int)$pkg['id'],
        (float)$pkg['daily_income'],
        (int)$pkg['duration_days'],
        'active',
        $autoStart,
        $autoEnd,
    ]);

    $userPackageId = (int)$pdo->lastInsertId();

    // Activity: package purchase
    $log = $pdo->prepare('INSERT INTO activity_logs (user_id, type, description) VALUES (?,?,?)');
    $log->execute([
        (int)$user['id'],
        'package_purchase',
        "Purchased package {$pkg['name']} (ID {$pkg['id']}) for {$price} RWF",
    ]);

    $pdo->commit();

    json_response([
        'message' => 'Package purchased successfully',
        'user_package_id' => $userPackageId,
    ]);
} catch (Throwable $e) {
    $pdo->rollBack();
    json_response(['message' => 'Failed to purchase package', 'error' => $e->getMessage()], 500);
}


