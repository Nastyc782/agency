<?php

declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

// Simple CLI script to process daily earnings.
// You can run it via cron: php /path/to/backend-php/cron_process_daily_earnings.php

$pdo = db();

$stmt = $pdo->prepare('SELECT up.*, u.balance, u.id AS user_id FROM user_packages up JOIN users u ON up.user_id = u.id WHERE up.status = "active"');
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($rows as $row) {
    $userId       = (int)$row['user_id'];
    $dailyIncome  = (float)$row['daily_income'];
    $remaining    = (int)$row['remaining_days'];
    $packageId    = (int)$row['id'];

    // Update user balance
    $updUser = $pdo->prepare('UPDATE users SET balance = balance + ? WHERE id = ?');
    $updUser->execute([$dailyIncome, $userId]);

    // Update package remaining days
    $remaining--;
    $status = $remaining <= 0 ? 'completed' : 'active';

    $updPkg = $pdo->prepare('UPDATE user_packages SET remaining_days = ?, status = ? WHERE id = ?');
    $updPkg->execute([$remaining, $status, $packageId]);

    // Activity log
    $log = $pdo->prepare('INSERT INTO activity_logs (user_id, type, description) VALUES (?,?,?)');
    $log->execute([
        $userId,
        'daily_income',
        "Daily income {$dailyIncome} added for user_package #{$packageId}",
    ]);
}

echo "Daily earnings processed: " . count($rows) . " records.\n";




