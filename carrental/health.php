<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/includes/config.php';

try {
    $count = (int)$dbh->query("SELECT COUNT(*) FROM tblvehicles")->fetchColumn();
    http_response_code(200);
    echo json_encode(array(
        'status' => 'ok',
        'service' => 'ryde-india',
        'database' => 'connected',
        'vehicles' => $count,
        'timestamp' => gmdate('c'),
    ));
} catch (Exception $e) {
    http_response_code(503);
    echo json_encode(array(
        'status' => 'error',
        'service' => 'ryde-india',
        'database' => 'unavailable',
    ));
}
