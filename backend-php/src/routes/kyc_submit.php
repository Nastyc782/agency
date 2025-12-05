<?php

$user = current_user();
if (!$user) {
    json_response(['message' => 'Unauthorized'], 401);
}

$input = json_decode(file_get_contents('php://input'), true) ?? [];

$fullName      = trim($input['full_name'] ?? '');
$nationalId    = trim($input['national_id'] ?? '');
$documentType  = trim($input['document_type'] ?? '');
$documentImage = trim($input['document_image'] ?? '');
$selfieImage   = trim($input['selfie_image'] ?? '');

if ($fullName === '' || $nationalId === '' || $documentImage === '' || $selfieImage === '') {
    json_response(['message' => 'Missing required KYC fields'], 422);
}

if (!in_array($documentType, ['id_card', 'passport'], true)) {
    json_response(['message' => 'document_type must be id_card or passport'], 422);
}

$pdo = db();

$stmt = $pdo->prepare('SELECT id FROM kyc_profiles WHERE user_id = ? LIMIT 1');
$stmt->execute([(int)$user['id']]);
$existing = $stmt->fetch(PDO::FETCH_ASSOC);

if ($existing) {
    $upd = $pdo->prepare('UPDATE kyc_profiles SET full_name = ?, national_id = ?, document_type = ?, document_image = ?, selfie_image = ?, status = "pending" WHERE id = ?');
    $upd->execute([$fullName, $nationalId, $documentType, $documentImage, $selfieImage, (int)$existing['id']]);
    $id = (int)$existing['id'];
} else {
    $ins = $pdo->prepare('INSERT INTO kyc_profiles (user_id, full_name, national_id, document_type, document_image, selfie_image, status) VALUES (?,?,?,?,?,?, "pending")');
    $ins->execute([(int)$user['id'], $fullName, $nationalId, $documentType, $documentImage, $selfieImage]);
    $id = (int)$pdo->lastInsertId();
}

json_response([
    'message' => 'KYC submitted, pending review',
    'kyc_id'  => $id,
]);


