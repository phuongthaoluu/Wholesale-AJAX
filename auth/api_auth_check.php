
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = ($_SESSION['logged_in'] ?? false) === true;
if (session_status() === PHP_SESSION_ACTIVE) {
    session_write_close();
}
if (!$isLoggedIn) {
    http_response_code(401);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized. Please login first.'
    ]);
    exit;
}
session_write_close();