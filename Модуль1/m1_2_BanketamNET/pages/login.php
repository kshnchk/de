<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

$auth = new Auth();

if (isset($_GET['logout'])) {
    $auth->logout();
    header('Location: login.php');
    exit;
}

if ($auth->isLoggedIn()) {
    if ($auth->isAdmin()) {
        header('Location: admin.php');
    } else {
        header('Location: dashboard.php');
    }
    exit;
}

$error = '';
$login = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    
    if (empty($login) || empty($password)) {
        $error = 'Заполните все поля';
    } else {
        $result = $auth->login($login, $password);
        if ($result['success']) {
            if ($auth->isAdmin()) {
                header('Location: admin.php');
            } else {
                header('Location: dashboard.php');
            }
            exit;
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="header-content">
            <a href="../pages/index.php" class="logo">
                <span>Банкетам.Нет</span>
            </a>
            <nav class="nav-links">
                <a href="../pages/index.php">На сайт</a>
                <a href="login.php" class="active">Вход</a>
                <a href="register.php">Регистрация</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="page-content" style="max-width: 400px; margin: 0 auto; padding-top: 2rem;">
            <div class="card" style="margin-top: 0;">
                <div class="card-header">
                    <h2>Вход в систему</h2>
                    <p>Введите свои данные для входа</p>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="login">Логин</label>
                        <input type="text" id="login" name="login" value="<?= htmlspecialchars($login) ?>" required placeholder="Введите логин">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Пароль</label>
                        <input type="password" id="password" name="password" required placeholder="Введите пароль">
                    </div>
                    
                    <button type="submit" class="btn btn-block">Войти</button>
                </form>
                
                <p style="text-align: center; margin-top: 1.5rem; font-size: 16px;">
                    Еще не зарегистрированы? <a href="register.php">Зарегистрироваться</a>
                </p>
            </div>
        </div>
    </main>
</body>
</html>