<?php
// Файл: pages/dashboard.php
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
        $result = $requestManager->addReview($requestId, $_SESSION['user_id'], $review);
        if ($result['success']) {
            $message = $result['message'];
            $requests = $requestManager->getUserRequests($_SESSION['user_id']);
        } else {
            $error = $result['message'];
        }
    }
}

$currentPage = 'dashboard';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои заявки - <?= SITE_NAME ?></title>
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
        <div class="page-content animate">
            <div class="card animate" style="margin-top: 0;">
                <div class="card-header">
                    <h2>Мои заявки</h2>
                    <p style="color: var(--dark-green); font-size: 12px;">Здесь вы можете просмотреть все свои заявки на бронирование банкетных залов</p>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-success"><?= $message ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <?php if (empty($requests)): ?>
                    <div style="text-align: center; padding: 2rem 0;">
                        <p style="font-size: 16px; color: #555;">У вас пока нет заявок</p>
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
                                    <th>Действие</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($requests as $req): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($req['Тип']) ?></strong></td>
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
                                            <?php if ($req['Статус'] === 'Банкет завершен'): ?>
                                                <?php if ($req['Отзыв']): ?>
                                                    <button id="reviewBtn_<?= $req['ID_заявки'] ?>" class="btn btn-sm btn-success" onclick="showReviewForm(<?= $req['ID_заявки'] ?>)">
                                                        Редактировать отзыв
                                                    </button>
                                                <?php else: ?>
                                                    <button id="reviewBtn_<?= $req['ID_заявки'] ?>" class="btn btn-sm btn-success" onclick="showReviewForm(<?= $req['ID_заявки'] ?>)">
                                                        Оставить отзыв
                                                    </button>
                                                <?php endif; ?>
                                                
                                                <div id="reviewForm_<?= $req['ID_заявки'] ?>" style="display: none; margin-top: 0.5rem;">
                                                    <form method="POST" action="">
                                                        <input type="hidden" name="request_id" value="<?= $req['ID_заявки'] ?>">
                                                        <textarea name="review" rows="3" placeholder="Введите ваш отзыв о проведенном банкете..." style="width:100%; padding:0.5rem; border:2px solid #e0e0e0; border-radius:4px; font-family:'Oswald',sans-serif; font-size:16px;"><?= htmlspecialchars($req['Отзыв'] ?? '') ?></textarea>
                                                        <div style="margin-top: 0.3rem; display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                                            <button type="submit" name="save_review" class="btn btn-sm btn-success">Отправить отзыв</button>
                                                            <button type="button" class="btn btn-sm btn-danger" onclick="hideReviewForm(<?= $req['ID_заявки'] ?>)">Отмена</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            <?php else: ?>
                                                <span style="color: #999; font-size: 12px;">Отзыв доступен после завершения банкета</span>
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

    <script src="../assets/js/main.js"></script>
</body>
</html>