<?php

// Public: list available investment packages

$stmt = db()->query('SELECT id, name, price, daily_income, duration_days FROM packages ORDER BY id ASC');
$packages = $stmt->fetchAll(PDO::FETCH_ASSOC);

json_response(['packages' => $packages]);

<?php

// Public: list all investment packages (DMA1–DMA4 etc.)

$stmt = db()->query('SELECT id, name, price, daily_income, duration_days FROM packages ORDER BY price ASC');
$packages = $stmt->fetchAll(PDO::FETCH_ASSOC);

json_response(['packages' => $packages]);


