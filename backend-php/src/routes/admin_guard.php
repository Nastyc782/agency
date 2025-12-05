<?php

// Helper to ensure current user is admin

$adminUser = current_user();
if (!$adminUser) {
    json_response(['message' => 'Unauthorized'], 401);
}
if ($adminUser['role'] !== 'admin') {
    json_response(['message' => 'Forbidden, admin only'], 403);
}


