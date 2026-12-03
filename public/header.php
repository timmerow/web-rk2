<?php
if (!isset($page)) {
    http_response_code(404);
    exit;
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · Чайный лист</title>
    <link rel="icon" href="assets/leaf.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/shop.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="wrap header-inner">
        <a class="brand" href="index.php"><img src="assets/leaf.svg" width="36" height="36" alt="">Чайный лист</a>
        <nav class="site-nav" aria-label="Основная навигация">
            <a href="index.php" <?= $page === 'home' ? 'aria-current="page"' : '' ?>>Главная</a>
            <a href="shop.php" <?= $page === 'shop' ? 'aria-current="page"' : '' ?>>Магазин</a>
            <a href="contacts.php" <?= $page === 'contacts' ? 'aria-current="page"' : '' ?>>Контакты</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="list.php" <?= $page === 'list' ? 'aria-current="page"' : '' ?>>Список покупок</a>
            <?php endif; ?>
        </nav>
        <div class="account">
            <?php if (isset($_SESSION['user_id'])): ?>
                <form method="post" action="action.php">
                    <?php csrfField(); ?>
                    <button class="outline" type="submit" name="action" value="logout">Выйти</button>
                </form>
            <?php else: ?>
                <details id="login" class="login" <?= !empty($_SESSION['open_login']) ? 'open' : '' ?>>
                    <summary class="outline">Войти</summary>
                    <form class="login-panel" method="post" action="action.php">
                        <?php csrfField(); ?>
                        <input type="hidden" name="action" value="login">
                        <?php if (!empty($_SESSION['open_login'])): ?>
                            <p class="form-error" role="alert"><?= e($_SESSION['open_login']) ?></p>
                            <?php unset($_SESSION['open_login']); ?>
                        <?php endif; ?>
                        <label>Эл. почта <input type="email" name="email" autocomplete="username" maxlength="254" required></label>
                        <label>Пароль <input type="password" name="password" autocomplete="current-password" maxlength="72" required></label>
                        <button class="button" type="submit">Войти</button>
                        <a href="register.php">Создать аккаунт</a>
                    </form>
                </details>
            <?php endif; ?>
        </div>
    </div>
    <?php if ($page === 'home'): ?>
        <nav class="wrap section-nav" aria-label="Разделы главной страницы">
            <a href="#about">О магазине</a>
            <a href="#collection">Ассортимент</a>
            <a href="#footer">Почта магазина</a>
        </nav>
    <?php endif; ?>
</header>
<main class="wrap" id="main">
    <?php if (isset($_SESSION['notice'])): ?>
        <p class="notice" role="status"><?= e($_SESSION['notice']) ?></p>
        <?php unset($_SESSION['notice']); ?>
    <?php endif; ?>
