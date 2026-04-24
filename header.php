<?php if (!isset($pageTitle)) { $pageTitle = 'Магазин обуви'; } ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Магазин обуви</h1>
    <nav>
        <a href="index.php">Главная</a>
        <a href="products.php">Товары</a>
        <a href="cart.php">Корзина</a>
        <?php if (isAuth()): ?>
            <?php if (isAdmin()): ?>
                <a href="admin.php">Админ-панель</a>
            <?php endif; ?>
            <a href="logout.php">Выйти</a>
        <?php else: ?>
            <a href="register.php">Регистрация</a>
            <a href="login.php">Вход</a>
        <?php endif; ?>
    </nav>
</header>
<div class="container">
