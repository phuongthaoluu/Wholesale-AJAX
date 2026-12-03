<?php
session_start();

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: products.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' && $password === '') {
        $error = 'Please enter your username and password!';

    } elseif ($username === '') {
        $error = 'Please enter your username!';

    } elseif ($password === '') {
        $error = 'Please enter your password!';

    } elseif (
        hash_equals('Admin', $username) &&
        hash_equals('demo123', $password)
    ) {
        session_regenerate_id(true);

        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = 'Admin';

        header('Location: products.php');
        exit;

    } else {
        $error = 'Incorrect username or password!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Wholesale Management</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
    <link rel="stylesheet" href="assets/css/login.css?v=<?= filemtime(__DIR__ . '/assets/css/login.css') ?>">
    <link rel="stylesheet"  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <div class="user-icon">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>
                </svg>
            </div>

            <div class="login-content">

                <h2>WELCOME BACK!</h2>

                <p class="login-subtitle">
                    Sign in to Wholesale Management
                </p>

                <?php if ($error !== ''): ?>
                    <div class="login-error" role="alert">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="login.php">

                    <div class="input-group">
                        <span class="input-icon">
                            <i class="fa fa-user"></i>
                        </span>

                        <input
                            type="text"
                            name="username"
                            placeholder="Username"
                            value="<?= htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            autocomplete="username"
                        >
                    </div>

                    <div class="input-group">
                        <span class="input-icon">
                            <i class="fa fa-lock"></i>
                        </span>

                        <input
                            type="password"
                            name="password"
                            placeholder="Password"
                            autocomplete="current-password"
                        >
                    </div>

                    <button type="submit" class="login-button">
                        LOGIN
                    </button>

                </form>

                <p class="login-footer">
                    WHOLESALE PRODUCT MANAGEMENT SYSTEM
                </p>

            </div>

        </div>

    </div>

</body>
</html>
