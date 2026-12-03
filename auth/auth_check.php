
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (($_SESSION['logged_in'] ?? false) !== true) {
    $scriptPath = $_SERVER['SCRIPT_NAME'] ?? '';
    $loginPath = str_ends_with($scriptPath, '/categories/index.php')
        ? '../login.php'
        : 'login.php';
    header('Location: ' . $loginPath);
    exit;
}