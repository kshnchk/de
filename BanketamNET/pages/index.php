<?php
// Файл: pages/index.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$auth = new Auth();
$currentPage = 'home';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="header-content">
            <a href="../pages/index.php" class="logo">
                <img src="../assets/images/icon2.svg" alt="Банкетам.Нет" width="40" height="40">
                <span>Банкетам.Нет</span>
            </a>
            <nav class="nav-links">
                <?php if ($auth->isLoggedIn()): ?>
                    <?php if ($auth->isAdmin()): ?>
                        <!-- Администратор видит только Админ панель (На сайт скрыт) -->
                        <a href="admin.php">Админ панель</a>
                    <?php else: ?>
                        <!-- Обычный пользователь видит все разделы (На сайт скрыт) -->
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
        <div class="home-content animate">
            <div class="home-header">
                <h1>Банкетам.Нет</h1>
                <p class="home-description">
                    Информационная система для бронирования помещений для проведения банкетов.
                    Выберите идеальное место для вашего праздника!
                </p>
            </div>
            
            <div class="slider-container">
                <div class="slider" id="mainSlider">
                    <img src="../assets/images/slide1.jpeg" alt="Банкетный зал" class="slide">
                    <img src="../assets/images/slide2.jpeg" alt="Ресторан" class="slide">
                    <img src="../assets/images/slide3.jpeg" alt="Летняя веранда" class="slide">
                    <img src="../assets/images/slide4.jpeg" alt="Закрытая веранда" class="slide">
                </div>
                <button class="slider-btn prev" onclick="changeSlide(-1)">‹</button>
                <button class="slider-btn next" onclick="changeSlide(1)">›</button>
                <div class="slider-dots" id="sliderDots"></div>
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

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>О нас</h3>
                <p>Портал «Банкетам.Нет» — ваш надежный помощник в организации банкетов и торжеств.</p>
            </div>
            <div class="footer-section">
                <h3>Наше местонахождение</h3>
                <p>г. Москва, ул. Большая Ордынка, д. 15</p>
                <p>Телефон: +7 (495) 123-45-67</p>
                <p style="margin-top:0.5rem; font-size:12px; color: var(--white);">Если возникли вопросы или пожелания, позвоните нам. Ответим оперативно и подробно.</p>
            </div>
            <div class="footer-section">
                <h3>Мы в соцсетях</h3>
                <div class="social-links">
                    <a href="#" title="Социальная сеть 1">
                        <img src="../assets/images/soc1.png" alt="Соцсеть 1">
                    </a>
                    <a href="#" title="Социальная сеть 2">
                        <img src="../assets/images/soc2.png" alt="Соцсеть 2">
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script>
</body>
</html>