<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

$auth = new Auth();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="header-content">
            <a href="../pages/index.php" class="logo">
                <span>Банкетам.Нет</span>
            </a>
            <nav class="nav-links">
                <?php if ($auth->isLoggedIn()): ?>
                    <?php if ($auth->isAdmin()): ?>
                        <a href="admin.php">Админ панель</a>
                    <?php else: ?>
                        <a href="dashboard.php">Мои заявки</a>
                        <a href="create_request.php">Новая заявка</a>
                    <?php endif; ?>
                    <div class="user-info">
                        <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                        <a href="login.php?logout=1" class="btn-logout">Выйти</a>
                    </div>
                <?php else: ?>
                    <a href="login.php">Вход</a>
                    <a href="register.php">Регистрация</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>
        <div class="home-content">
            <div class="home-header">
                <h1>Банкетам.Нет</h1>
                <p class="home-description">
                    Информационная система для бронирования помещений для проведения банкетов.
                    Выберите идеальное место для вашего праздника!
                </p>
            </div>
            
            <?php if (!$auth->isLoggedIn()): ?>
                <div class="home-actions">
                    <p class="home-actions-text">Для начала работы необходимо авторизоваться</p>
                    <div class="home-buttons">
                        <a href="register.php" class="btn">Зарегистрироваться</a>
                        <a href="login.php" class="btn">Войти</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>