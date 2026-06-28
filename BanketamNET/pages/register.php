<?php
// Файл: pages/register.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$auth = new Auth();

if ($auth->isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';
$formData = ['login' => '', 'fio' => '', 'phone' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    $passwordConfirm = $_POST['password_confirm'];
    $fio = trim($_POST['fio']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    
    $formData = ['login' => $login, 'fio' => $fio, 'phone' => $phone, 'email' => $email];
    
    $errors = [];
    
    if (!validateLogin($login)) {
        $errors[] = 'Логин должен содержать только латиницу и цифры, не менее 6 символов';
    }
    
    if (!validatePassword($password)) {
        $errors[] = 'Пароль должен содержать не менее 8 символов';
    }
    
    if ($password !== $passwordConfirm) {
        $errors[] = 'Пароли не совпадают';
    }
    
    if (!validateFIO($fio)) {
        $errors[] = 'ФИО должно содержать только кириллицу и пробелы';
    }
    
    if (!validatePhone($phone)) {
        $errors[] = 'Телефон должен быть в формате 8(XXX)XXX-XX-XX';
    }
    
    if (!validateEmail($email)) {
        $errors[] = 'Некорректный формат email';
    }
    
    if (empty($errors)) {
        $result = $auth->register($login, $password, $fio, $phone, $email);
        if ($result['success']) {
            $success = $result['message'];
            $formData = ['login' => '', 'fio' => '', 'phone' => '', 'email' => ''];
        } else {
            $error = $result['message'];
        }
    } else {
        $error = implode('<br>', $errors);
    }
}

$currentPage = 'register';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - <?= SITE_NAME ?></title>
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
                <a href="../pages/index.php">На сайт</a>
                <a href="login.php">Вход</a>
                <a href="register.php" class="active">Регистрация</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="page-content" style="max-width: 500px; margin: 0 auto; padding-top: 2rem;">
            <div class="card animate" style="margin-top: 0;">
                <div class="card-header">
                    <h2>Регистрация</h2>
                    <p style="color: var(--dark-green); font-size: 12px;">Создайте аккаунт для бронирования банкетных залов</p>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>
                
                <form method="POST" id="registerForm" novalidate>
                    <div class="form-group">
                        <label for="login">Логин *</label>
                        <input type="text" id="login" name="login" value="<?= htmlspecialchars($formData['login']) ?>" 
                               required pattern="[a-zA-Z0-9]{6,}" 
                               placeholder="Введите логин">
                        <small>Латиница и цифры, не менее 6 символов</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Пароль *</label>
                        <input type="password" id="password" name="password" required minlength="8" placeholder="Введите пароль">
                        <small>Минимум 8 символов</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="password_confirm">Подтверждение пароля *</label>
                        <input type="password" id="password_confirm" name="password_confirm" required placeholder="Подтвердите пароль">
                    </div>
                    
                    <div class="form-group">
                        <label for="fio">ФИО *</label>
                        <input type="text" id="fio" name="fio" value="<?= htmlspecialchars($formData['fio']) ?>" 
                               required pattern="[А-Яа-яЁё\s]+" placeholder="Введите фамилию, имя и отчество">
                        <small>Только кириллица и пробелы</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Телефон *</label>
                        <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($formData['phone']) ?>" 
                               required placeholder="Введите номер телефона">
                        <small>Формат: 8(XXX)XXX-XX-XX</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($formData['email']) ?>" 
                               required placeholder="Введите адрес электронной почты">
                    </div>
                    
                    <button type="submit" class="btn btn-block">Зарегистрироваться</button>
                </form>
                
                <p style="text-align: center; margin-top: 1.5rem; font-size: 16px;">
                    Уже зарегистрированы? <a href="login.php" class="link-green">Войти</a>
                </p>
            </div>
        </div>
    </main>

    <script src="../assets/js/main.js"></script>
</body>
</html>