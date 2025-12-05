<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Simple routing for API
if (strpos($uri, '/api/') !== 0) {
    json_response(['message' => 'Not Found'], 404);
}

$path = substr($uri, 4); // remove /api

// Auth routes
if ($path === '/auth/register' && $method === 'POST') {
    require __DIR__ . '/../src/routes/auth_register.php';
    exit;
}

if ($path === '/auth/login' && $method === 'POST') {
    require __DIR__ . '/../src/routes/auth_login.php';
    exit;
}

// User dashboard (protected)
if ($path === '/user/dashboard' && $method === 'GET') {
    require __DIR__ . '/../src/routes/user_dashboard.php';
    exit;
}

// Packages list (public)
if ($path === '/packages' && $method === 'GET') {
    require __DIR__ . '/../src/routes/packages_list.php';
    exit;
}

// Package purchase (protected)
if (preg_match('#^/packages/(\d+)/purchase$#', $path, $m) && $method === 'POST') {
    $packageId = (int)$m[1];
    require __DIR__ . '/../src/routes/package_purchase.php';
    exit;
}

// Wallet: deposit / withdraw / transactions (protected)
if ($path === '/wallet/deposit' && $method === 'POST') {
    require __DIR__ . '/../src/routes/wallet_deposit.php';
    exit;
}

if ($path === '/wallet/withdraw' && $method === 'POST') {
    require __DIR__ . '/../src/routes/wallet_withdraw.php';
    exit;
}

if ($path === '/wallet/transactions' && $method === 'GET') {
    require __DIR__ . '/../src/routes/wallet_transactions.php';
    exit;
}

// Referral history (protected)
if ($path === '/referrals/history' && $method === 'GET') {
    require __DIR__ . '/../src/routes/referrals_history.php';
    exit;
}

// KYC (protected)
if ($path === '/user/kyc' && $method === 'GET') {
    require __DIR__ . '/../src/routes/kyc_get.php';
    exit;
}

if ($path === '/user/kyc' && $method === 'POST') {
    require __DIR__ . '/../src/routes/kyc_submit.php';
    exit;
}

// --- Admin routes (must be admin) ---

if ($path === '/admin/users' && $method === 'GET') {
    require __DIR__ . '/../src/routes/admin_users_list.php';
    exit;
}

if ($path === '/admin/kyc' && $method === 'GET') {
    require __DIR__ . '/../src/routes/admin_kyc_list.php';
    exit;
}

if (preg_match('#^/admin/kyc/(\d+)$#', $path, $m) && in_array($method, ['PATCH','POST'], true)) {
    $kycId = (int)$m[1];
    require __DIR__ . '/../src/routes/admin_kyc_update.php';
    exit;
}

if (preg_match('#^/admin/users/(\d+)/balance$#', $path, $m) && in_array($method, ['PATCH','POST'], true)) {
    $userId = (int)$m[1];
    require __DIR__ . '/../src/routes/admin_user_balance.php';
    exit;
}

if (preg_match('#^/admin/users/(\d+)/status$#', $path, $m) && in_array($method, ['PATCH','POST'], true)) {
    $userId = (int)$m[1];
    require __DIR__ . '/../src/routes/admin_user_status.php';
    exit;
}

if ($path === '/admin/deposits' && $method === 'GET') {
    require __DIR__ . '/../src/routes/admin_deposits_list.php';
    exit;
}

if ($path === '/admin/fees' && $method === 'GET') {
    require __DIR__ . '/../src/routes/admin_fee_settings_get.php';
    exit;
}

if ($path === '/admin/fees' && in_array($method, ['PATCH','POST'], true)) {
    require __DIR__ . '/../src/routes/admin_fee_settings_update.php';
    exit;
}

if ($path === '/admin/withdrawals' && $method === 'GET') {
    require __DIR__ . '/../src/routes/admin_withdrawals_list.php';
    exit;
}

if (preg_match('#^/admin/withdrawals/(\d+)/approve$#', $path, $m) && in_array($method, ['PATCH','POST'], true)) {
    $withdrawalId = (int)$m[1];
    require __DIR__ . '/../src/routes/admin_withdrawal_approve.php';
    exit;
}

if (preg_match('#^/admin/withdrawals/(\d+)/decline$#', $path, $m) && in_array($method, ['PATCH','POST'], true)) {
    $withdrawalId = (int)$m[1];
    require __DIR__ . '/../src/routes/admin_withdrawal_decline.php';
    exit;
}

json_response(['message' => 'Route not found'], 404);


