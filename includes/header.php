<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/modules.php';

$user = require_login();
$page = basename($_SERVER['PHP_SELF']);
$activeModule = active_module_slug($page, $_GET['m'] ?? '');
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
<div class="layout">
    <nav class="sidebar">
        <a class="nav-item <?= $page === 'index.php' ? 'active' : '' ?>" href="index.php">
            <span class="nav-icon">DB</span>
            <span>Dashboard</span>
        </a>
        <p class="nav-heading">Guidance Modules</p>
        <?php foreach (GUIDANCE_MODULES as $navSlug => $navModule): ?>
            <a class="nav-item <?= $activeModule === $navSlug ? 'active' : '' ?>"
               href="<?= e(module_url($navSlug, $navModule)) ?>" title="<?= e($navModule['description']) ?>">
                <span class="nav-icon"><?= e($navModule['icon']) ?></span>
                <span><?= e($navModule['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
    <main class="content">
