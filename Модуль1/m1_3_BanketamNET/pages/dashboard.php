<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$auth = new Auth();

if (!$auth->isLoggedIn() || $auth->isAdmin()) {
    header('Location: login.php');
    exit;
}

$requestManager = new RequestManager();
$user = $auth->getCurrentUser();
$requests = $requestManager->getUserRequests($_SESSION['user_id']);

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_review'])) {
    $requestId = (int)$_POST['request_id'];
    $review = trim($_POST['review']);
    
    if (empty($review)) {
        $error = 'Введите текст отзыва';
    } else {
        $stmt = Database::getInstance()->prepare(
            "UPDATE `Заявки` SET `Отзыв` = ?, `Дата_отзыва` = NOW() WHERE `ID_заявки` = ?"
        );
        if ($stmt->execute([$review, $requestId])) {
            $message = 'Отзыв успешно сохранен';
            $requests = $requestManager->getUserRequests($_SESSION['user_id']);
        } else {
            $error = 'Ошибка при сохранении отзыва';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои заявки - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="header-content">
            <a href="../pages/index.php" class="logo">
                <span>Банкетам.Нет</span>
            </a>
            <nav class="nav-links">
                <a href="dashboard.php" class="active">Мои заявки</a>
                <a href="create_request.php">Новая заявка</a>
                <div class="user-info">
                    <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    <a href="login.php?logout=1" class="btn-logout">Выйти</a>
                </div>
            </nav>
        </div>
    </header>

    <main>
        <div class="page-content">
            <div class="card" style="margin-top: 0;">
                <div class="card-header">
                    <h2>Мои заявки</h2>
                    <p>Здесь вы можете просмотреть все свои заявки на бронирование банкетных залов</p>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-success"><?= $message ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <?php if (empty($requests)): ?>
                    <div style="text-align: center; padding: 2rem 0;">
                        <p>У вас пока нет заявок</p>
                        <a href="create_request.php" class="btn" style="margin-top: 1.5rem;">Создать заявку</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Помещение</th>
                                    <th>Дата</th>
                                    <th>Время</th>
                                    <th>Способ оплаты</th>
                                    <th>Статус</th>
                                    <th>Отзыв</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($requests as $req): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($req['Тип']) ?></td>
                                        <td><?= date('d.m.Y', strtotime($req['Дата_начала'])) ?></td>
                                        <td><?= date('H:i', strtotime($req['Время_начала'] ?? '18:00')) ?></td>
                                        <td>
                                            <?php
                                            $payments = [
                                                'предоплата_QR' => 'Предоплата QR',
                                                'карта_МИР' => 'Карта МИР',
                                                'постоплата_офис' => 'Постоплата'
                                            ];
                                            echo $payments[$req['Способ_оплаты']] ?? $req['Способ_оплаты'];
                                            ?>
                                        </td>
                                        <td>
                                            <span class="status-badge">
                                                <?= $req['Статус'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($req['Отзыв']): ?>
                                                <div>
                                                    <span>Оставлен</span>
                                                    <br><small><?= htmlspecialchars($req['Отзыв']) ?></small>
                                                    <br><small><?= date('d.m.Y H:i', strtotime($req['Дата_отзыва'])) ?></small>
                                                </div>
                                            <?php else: ?>
                                                <span>Не оставлен</span>
                                                <?php if ($req['Статус'] === 'Банкет завершен'): ?>
                                                    <form method="POST" style="margin-top: 0.5rem;">
                                                        <input type="hidden" name="request_id" value="<?= $req['ID_заявки'] ?>">
                                                        <textarea name="review" rows="2" placeholder="Ваш отзыв..." style="width:100%; padding:0.5rem;"></textarea>
                                                        <button type="submit" name="save_review" class="btn btn-sm">Оставить отзыв</button>
                                                    </form>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>