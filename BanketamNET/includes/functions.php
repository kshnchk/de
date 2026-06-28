<?php
// Файл: includes/functions.php
require_once 'db.php';

class RequestManager {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function createRequest($userId, $roomId, $startDate, $startTime, $paymentMethod) {
        $stmt = $this->db->prepare(
            "INSERT INTO `Заявки` (`ID_пользователя`, `ID_помещения`, `Дата_начала`, `Время_начала`, `Способ_оплаты`, `Статус`) 
             VALUES (?, ?, ?, ?, ?, 'Новая')"
        );
        
        if ($stmt->execute([$userId, $roomId, $startDate, $startTime, $paymentMethod])) {
            return ['success' => true, 'message' => 'Заявка успешно создана'];
        }
        return ['success' => false, 'message' => 'Ошибка при создании заявки'];
    }
    
    public function getUserRequests($userId) {
        $stmt = $this->db->prepare(
            "SELECT з.*, п.`Тип`
             FROM `Заявки` з 
             JOIN `Помещения` п ON з.`ID_помещения` = п.`ID_помещения` 
             WHERE з.`ID_пользователя` = ? 
             ORDER BY з.`Дата_создания` DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    public function getAllRequests() {
        $stmt = $this->db->prepare(
            "SELECT з.*, п.`ФИО` as `ФИО_пользователя`, п.`Email`, 
                    помещ.`Тип`
             FROM `Заявки` з 
             JOIN `Пользователи` п ON з.`ID_пользователя` = п.`ID_пользователя` 
             JOIN `Помещения` помещ ON з.`ID_помещения` = помещ.`ID_помещения` 
             ORDER BY з.`Дата_создания` DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function updateRequestStatus($requestId, $status) {
        $stmt = $this->db->prepare(
            "UPDATE `Заявки` SET `Статус` = ? WHERE `ID_заявки` = ?"
        );
        return $stmt->execute([$status, $requestId]);
    }
    
    public function addReview($requestId, $userId, $review) {
        $stmt = $this->db->prepare(
            "SELECT `Статус` FROM `Заявки` WHERE `ID_заявки` = ? AND `ID_пользователя` = ?"
        );
        $stmt->execute([$requestId, $userId]);
        $request = $stmt->fetch();
        
        if (!$request) {
            return ['success' => false, 'message' => 'Заявка не найдена'];
        }
        
        if ($request['Статус'] !== 'Банкет завершен') {
            return ['success' => false, 'message' => 'Отзыв можно оставить только после завершения банкета'];
        }
        
        $stmt = $this->db->prepare(
            "UPDATE `Заявки` SET `Отзыв` = ?, `Дата_отзыва` = NOW() WHERE `ID_заявки` = ?"
        );
        
        if ($stmt->execute([$review, $requestId])) {
            return ['success' => true, 'message' => 'Отзыв успешно сохранен'];
        }
        
        return ['success' => false, 'message' => 'Ошибка при сохранении отзыва'];
    }
    
    public function getRooms() {
        $stmt = $this->db->prepare("SELECT * FROM `Помещения` ORDER BY `Тип`");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getPaymentMethods() {
        return [
            'предоплата_QR' => 'Предоплата по QR-коду',
            'карта_МИР' => 'Оплата картой МИР',
            'постоплата_офис' => 'Постоплата в офисе организации'
        ];
    }
}

function validateLogin($login) {
    return preg_match('/^[a-zA-Z0-9]{6,}$/', $login);
}

function validatePassword($password) {
    return strlen($password) >= 8;
}

function validateFIO($fio) {
    return preg_match('/^[А-Яа-яЁё\s]+$/u', $fio) && strlen(trim($fio)) > 0;
}

function validatePhone($phone) {
    return preg_match('/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $phone);
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validateDate($date) {
    $d = DateTime::createFromFormat('d.m.Y', $date);
    return $d && $d->format('d.m.Y') === $date;
}
?>