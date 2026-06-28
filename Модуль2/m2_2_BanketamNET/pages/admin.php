<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$auth = new Auth();

if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    header('Location: login.php');
    exit;
}

$requestManager = new RequestManager();
$requests = $requestManager->getAllRequests();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $requestId = (int)$_POST['request_id'];
    $status = $_POST['status'];
    
    if (in_array($status, ['Новая', 'Банкет назначен', 'Банкет завершен'])) {
        if ($requestManager->updateRequestStatus($requestId, $status)) {
            $message = 'Статус заявки успешно обновлен';
            $requests = $requestManager->getAllRequests();
        } else {
            $error = 'Ошибка при обновлении статуса';
        }
    }
}

$payments = [
    'предоплата_QR' => 'Предоплата QR',
    'карта_МИР' => 'Карта МИР',
    'постоплата_офис' => 'Постоплата'
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ панель - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="header-content">
            <a href="../pages/index.php" class="logo">
                <span>Банкетам.Нет</span>
            </a>
            <nav class="nav-links">
                <a href="admin.php" class="active">Админ панель</a>
                <div class="user-info">
                    <span>Администратор</span>
                    <a href="login.php?logout=1" class="btn-logout">Выйти</a>
                </div>
            </nav>
        </div>
    </header>

    <main>
        <div class="page-content">
            <div class="card" style="margin-top: 0;">
                <div class="card-header">
                    <h2>Администратор</h2>
                    <p>Управление заявками на бронирование банкетных залов</p>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-success"><?= $message ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <?php if (empty($requests)): ?>
                    <div style="text-align: center; padding: 2rem 0;">
                        <p>Заявок не найдено</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Пользователь</th>
                                    <th>Email</th>
                                    <th>Помещение</th>
                                    <th>Дата</th>
                                    <th>Время</th>
                                    <th>Способ оплаты</th>
                                    <th>Статус</th>
                                    <th>Действие</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($requests as $req): ?>
                                    <tr>
                                        <td>#<?= $req['ID_заявки'] ?></td>
                                        <td><?= htmlspecialchars($req['ФИО_пользователя']) ?></td>
                                        <td><?= htmlspecialchars($req['Email']) ?></td>
                                        <td><?= htmlspecialchars($req['Тип']) ?></td>
                                        <td><?= date('d.m.Y', strtotime($req['Дата_начала'])) ?></td>
                                        <td><?= date('H:i', strtotime($req['Время_начала'] ?? '18:00')) ?></td>
                                        <td><?= $payments[$req['Способ_оплаты']] ?? $req['Способ_оплаты'] ?></td>
                                        <td>
                                            <span class="status-badge">
                                                <?= $req['Статус'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form method="POST">
                                                <input type="hidden" name="request_id" value="<?= $req['ID_заявки'] ?>">
                                                <select name="status" onchange="this.form.submit()">
                                                    <option value="Новая" <?= $req['Статус'] === 'Новая' ? 'selected' : '' ?>>Новая</option>
                                                    <option value="Банкет назначен" <?= $req['Статус'] === 'Банкет назначен' ? 'selected' : '' ?>>Банкет назначен</option>
                                                    <option value="Банкет завершен" <?= $req['Статус'] === 'Банкет завершен' ? 'selected' : '' ?>>Банкет завершен</option>
                                                </select>
                                                <input type="hidden" name="update_status" value="1">
                                            </form>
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