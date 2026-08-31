<?php

require_once __DIR__ . '/auth.php';

$user = require_login();
$page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' — ' : '' ?>KTLA Guidance</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
    <div class="brand">
        <span class="logo">KTLA</span>
        <span>Guidance Management System</span>
    </div>
    <div class="account">
        <span><?= e($user['full_name']) ?> · <?= e(ucfirst($user['role'])) ?></span>
        <a class="btn btn-ghost" href="logout.php">Log out</a>
    </div>
</header>
<nav class="tabs">
    <a class="<?= $page === 'index.php' ? 'active' : '' ?>" href="index.php">Dashboard</a>
    <a class="<?= in_array($page, ['students.php', 'student_form.php'], true) ? 'active' : '' ?>" href="students.php">Students</a>
    <a class="<?= in_array($page, ['sessions.php', 'session_form.php'], true) ? 'active' : '' ?>" href="sessions.php">Counseling Sessions</a>
</nav>
<main class="content">
