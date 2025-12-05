<?php

require __DIR__ . '/admin_guard.php';

$row = db()->query('SELECT * FROM fee_settings LIMIT 1')->fetch(PDO::FETCH_ASSOC);

json_response(['fees' => $row]);


