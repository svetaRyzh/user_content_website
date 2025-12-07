<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/public/css/style.css">
    <title><?= $title ?? SITE_NAME ?></title>
</head>
<body>
<header class="header">
    <div class="container">
        <nav class="nav">
            <a href="/" class="logo"><?= SITE_NAME ?></a>
            <div class="nav-links">
                <a href="/mods">Каталог</a>
                <?php if (!empty($_SESSION['user'])): ?>
                    <a href="/mods/create">Добавить мод</a>
                    <?php if ($_SESSION['user']['role'] === 'moderator'): ?>
                        <a href="/admin">Админ-панель</a>
                    <?php endif; ?>
                    <span class="user-info"><?= htmlspecialchars($_SESSION['user']['username']) ?></span>
                    <a href="/logout">Выход</a>
                <?php else: ?>
                    <a href="/login">Вход</a>
                    <a href="/register">Регистрация</a>
                <?php endif; ?>
            </div>
        </nav>
    </div>
</header>
<main class="main">
    <div class="container">
        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-error"><?= htmlspecialchars($_SESSION['error']) ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>