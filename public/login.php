<?php

require_once __DIR__ . '/../includes/auth.php';

if (current_user() !== null) {
    header('Location: index.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (login($username, $password)) {
        header('Location: index.php');
        exit;
    }

    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in — KTLA Guidance</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
<form class="login-card" method="post">
    <div class="login-logo">KTLA</div>
    <h1>Guidance Management System</h1>
    <p class="muted">King Thomas Learning Academy</p>

    <?php if ($error !== null): ?>
        <p class="alert"><?= e($error) ?></p>
    <?php endif; ?>

    <label>Username
        <input type="text" name="username" required autofocus>
    </label>
    <label>Password
        <input type="password" name="password" required>
    </label>
    <button class="btn btn-primary" type="submit">Sign in</button>
</form>
</body>
</html>
