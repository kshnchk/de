<?php
// Файл: pages/admin.php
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

$filterStatus = isset($_GET['status']) ? $_GET['status'] : '';
$filterRoom = isset($_GET['room']) ? (int)$_GET['room'] : 0;

$filteredRequests = $requests;
if ($filterStatus) {
    $filteredRequests = array_filter($filteredRequests, function($req) use ($filterStatus) {
        return $req['Статус'] === $filterStatus;
    });
}
if ($filterRoom > 0) {
    $filteredRequests = array_filter($filteredRequests, function($req) use ($filterRoom) {
        return $req['ID_помещения'] === $filterRoom;
    });
}

$rooms = $requestManager->getRooms();

$perPage = 10;
$totalRequests = count($filteredRequests);
$totalPages = ceil($totalRequests / $perPage);
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$currentPage = max(1, min($currentPage, $totalPages));
$offset = ($currentPage - 1) * $perPage;
$paginatedRequests = array_slice($filteredRequests, $offset, $perPage);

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
                <a href="admin.php" class="active">Админ панель</a>
                <div class="user-info">
                    <span>Администратор</span>
                    <a href="login.php?logout=1" class="btn-logout">Выйти</a>
                </div>
            </nav>
        </div>
    </header>

    <main>
        <div class="page-content animate">
            <div class="card animate" style="margin-top: 0;">
                <div class="card-header">
                    <h2>Администратор</h2>
                    <p style="color: var(--dark-green); font-size: 12px;">Управление заявками на бронирование банкетных залов</p>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-success"><?= $message ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <div class="filter-section">
                    <form method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end; width: 100%;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="filter_status">Статус</label>
                            <select id="filter_status" name="status">
                                <option value="">Все</option>
                                <option value="Новая" <?= $filterStatus === 'Новая' ? 'selected' : '' ?>>Новая</option>
                                <option value="Банкет назначен" <?= $filterStatus === 'Банкет назначен' ? 'selected' : '' ?>>Банкет назначен</option>
                                <option value="Банкет завершен" <?= $filterStatus === 'Банкет завершен' ? 'selected' : '' ?>>Банкет завершен</option>
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="filter_room">Помещение</label>
                            <select id="filter_room" name="room">
                                <option value="">Все</option>
                                <?php foreach ($rooms as $room): ?>
                                    <option value="<?= $room['ID_помещения'] ?>" <?= $filterRoom == $room['ID_помещения'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($room['Тип']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="filter-buttons">
                            <button type="submit" class="btn btn-sm btn-success">Применить</button>
                            <a href="admin.php" class="btn btn-sm btn-danger">Сбросить</a>
                        </div>
                    </form>
                </div>
                
                <?php if (empty($paginatedRequests)): ?>
                    <div style="text-align: center; padding: 2rem 0;">
                        <p style="font-size: 16px;">Заявок не найдено</p>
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
                                    <th>Отзыв</th>
                                    <th>Действие</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($paginatedRequests as $req): ?>
                                    <tr>
                                        <td>#<?= $req['ID_заявки'] ?></td>
                                        <td><?= htmlspecialchars($req['ФИО_пользователя']) ?></td>
                                        <td><?= htmlspecialchars($req['Email']) ?></td>
                                        <td><?= htmlspecialchars($req['Тип']) ?></td>
                                        <td><?= date('d.m.Y', strtotime($req['Дата_начала'])) ?></td>
                                        <td><?= date('H:i', strtotime($req['Время_начала'] ?? '18:00')) ?></td>
                                        <td><?= $payments[$req['Способ_оплаты']] ?? $req['Способ_оплаты'] ?></td>
                                        <td>
                                            <span class="status-badge status-completed">
                                                <?= $req['Статус'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($req['Отзыв']): ?>
                                                <div style="max-width: 150px; word-wrap: break-word;">
                                                    <span style="color: var(--dark-green);">Оставлен</span>
                                                    <br><small style="color: #666; font-size: 12px;"><?= htmlspecialchars($req['Отзыв']) ?></small>
                                                    <br><small style="color: #999; font-size: 10px;"><?= date('d.m.Y H:i', strtotime($req['Дата_отзыва'])) ?></small>
                                                </div>
                                            <?php else: ?>
                                                <span style="color: #999;">Не оставлен</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="request_id" value="<?= $req['ID_заявки'] ?>">
                                                <select name="status" onchange="this.form.submit()" style="padding: 0.3rem; border-radius: 4px; font-family:'Oswald',sans-serif; font-size:14px; border:2px solid #e0e0e0;">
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
                    
                    <?php if ($totalPages > 1): ?>
                        <div class="pagination">
                            <?php if ($currentPage > 1): ?>
                                <a href="?page=<?= $currentPage - 1 ?>&status=<?= urlencode($filterStatus) ?>&room=<?= $filterRoom ?>">Назад</a>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <a href="?page=<?= $i ?>&status=<?= urlencode($filterStatus) ?>&room=<?= $filterRoom ?>" 
                                   class="<?= $i === $currentPage ? 'active' : '' ?>">
                                    <?= $i ?>
                                </a>
                            <?php endfor; ?>
                            
                            <?php if ($currentPage < $totalPages): ?>
                                <a href="?page=<?= $currentPage + 1 ?>&status=<?= urlencode($filterStatus) ?>&room=<?= $filterRoom ?>">Вперед</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div style="margin-top: 1rem; text-align: center; color: #666; font-size: 16px;">
                        Всего заявок: <?= $totalRequests ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script src="../assets/js/main.js"></script>
</body>
</html>