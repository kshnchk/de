<?php
// Файл: pages/create_request.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$auth = new Auth();

// Только обычные пользователи могут видеть эту страницу
if (!$auth->isLoggedIn() || $auth->isAdmin()) {
    header('Location: login.php');
    exit;
}

$requestManager = new RequestManager();
$rooms = $requestManager->getRooms();
$paymentMethods = $requestManager->getPaymentMethods();

$message = '';
$error = '';
$formData = ['room_id' => '', 'start_date' => '', 'start_time' => '', 'payment_method' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomId = (int)$_POST['room_id'];
    $startDate = trim($_POST['start_date']);
    $startTime = trim($_POST['start_time']);
    $paymentMethod = $_POST['payment_method'];
    
    $formData = ['room_id' => $roomId, 'start_date' => $startDate, 'start_time' => $startTime, 'payment_method' => $paymentMethod];
    
    if ($roomId <= 0) {
        $error = 'Выберите помещение';
    } elseif (!validateDate($startDate)) {
        $error = 'Введите дату в формате ДД.ММ.ГГГГ';
    } elseif (empty($startTime)) {
        $error = 'Выберите время начала банкета';
    } elseif (!array_key_exists($paymentMethod, $paymentMethods)) {
        $error = 'Выберите способ оплаты';
    } else {
        $dateObj = DateTime::createFromFormat('d.m.Y', $startDate);
        $dbDate = $dateObj->format('Y-m-d');
        
        $result = $requestManager->createRequest($_SESSION['user_id'], $roomId, $dbDate, $startTime, $paymentMethod);
        if ($result['success']) {
            $message = $result['message'];
            $formData = ['room_id' => '', 'start_date' => '', 'start_time' => '', 'payment_method' => ''];
        } else {
            $error = $result['message'];
        }
    }
}

$currentPage = 'create_request';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новая заявка - <?= SITE_NAME ?></title>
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
                <a href="dashboard.php">Мои заявки</a>
                <a href="create_request.php" class="active">Новая заявка</a>
                <div class="user-info">
                    <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    <a href="login.php?logout=1" class="btn-logout">Выйти</a>
                </div>
            </nav>
        </div>
    </header>

    <main>
        <div class="page-content" style="max-width: 600px; margin: 0 auto; padding-top: 2rem;">
            <div class="card animate" style="margin-top: 0;">
                <div class="card-header">
                    <h2>Новая заявка на бронирование</h2>
                    <p style="color: var(--dark-green); font-size: 12px;">Заполните форму для бронирования банкетного зала</p>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-success"><?= $message ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="room_id">Выберите помещение *</label>
                        <select id="room_id" name="room_id" required>
                            <option value="">Выберите помещение</option>
                            <?php foreach ($rooms as $room): ?>
                                <option value="<?= $room['ID_помещения'] ?>" 
                                        title="<?= htmlspecialchars($room['Описание']) ?>"
                                        <?= $formData['room_id'] == $room['ID_помещения'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($room['Тип']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small>Наведите курсор на вариант, чтобы увидеть описание помещения</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="start_date">Желаемая дата начала *</label>
                        <input type="text" id="start_date" name="start_date" 
                               value="<?= htmlspecialchars($formData['start_date']) ?>" 
                               placeholder="ДД.ММ.ГГГГ" required
                               pattern="\d{2}\.\d{2}\.\d{4}">
                        <small>Формат: ДД.ММ.ГГГГ</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="start_time">Желаемое время начала *</label>
                        <input type="time" id="start_time" name="start_time" 
                               value="<?= htmlspecialchars($formData['start_time']) ?>" required>
                        <small>Выберите удобное время начала банкета</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="payment_method">Способ оплаты *</label>
                        <select id="payment_method" name="payment_method" required>
                            <option value="">Выберите способ оплаты</option>
                            <?php foreach ($paymentMethods as $key => $value): ?>
                                <option value="<?= $key ?>" <?= $formData['payment_method'] === $key ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($value) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-block">Отправить заявку</button>
                </form>
            </div>
        </div>
    </main>

    <script src="../assets/js/main.js"></script>
</body>
</html>