<?php
// Файл: includes/auth.php
require_once 'db.php';

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function register($login, $password, $fio, $phone, $email) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM `Пользователи` WHERE `Логин` = ?");
        $stmt->execute([$login]);
        if ($stmt->fetchColumn() > 0) {
            return ['success' => false, 'message' => 'Пользователь с таким логином уже существует'];
        }
        
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM `Пользователи` WHERE `Email` = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            return ['success' => false, 'message' => 'Пользователь с таким email уже существует'];
        }
        
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        
        $stmt = $this->db->prepare(
            "INSERT INTO `Пользователи` (`Логин`, `Пароль`, `ФИО`, `Телефон`, `Email`, `Роль`) 
             VALUES (?, ?, ?, ?, ?, 'пользователь')"
        );
        
        if ($stmt->execute([$login, $hashedPassword, $fio, $phone, $email])) {
            return ['success' => true, 'message' => 'Регистрация успешно завершена'];
        }
        
        return ['success' => false, 'message' => 'Ошибка при регистрации'];
    }
    
    public function login($login, $password) {
        // Администратор: Admin26 / Demo20
        if ($login === 'Admin26' && $password === 'Demo20') {
            $_SESSION['user_id'] = 1;
            $_SESSION['user_login'] = 'Admin26';
            $_SESSION['user_name'] = 'Администратор';
            $_SESSION['user_role'] = 'администратор';
            return ['success' => true, 'message' => 'Вход выполнен успешно'];
        }
        
        $stmt = $this->db->prepare(
            "SELECT `ID_пользователя`, `Логин`, `Пароль`, `ФИО`, `Роль` 
             FROM `Пользователи` WHERE `Логин` = ?"
        );
        $stmt->execute([$login]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['Пароль'])) {
            $_SESSION['user_id'] = $user['ID_пользователя'];
            $_SESSION['user_login'] = $user['Логин'];
            $_SESSION['user_name'] = $user['ФИО'];
            $_SESSION['user_role'] = $user['Роль'];
            return ['success' => true, 'message' => 'Вход выполнен успешно'];
        }
        
        return ['success' => false, 'message' => 'Неверный логин или пароль'];
    }
    
    public function logout() {
        session_destroy();
        return ['success' => true];
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    public function isAdmin() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'администратор';
    }
    
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        $stmt = $this->db->prepare(
            "SELECT `ID_пользователя`, `Логин`, `ФИО`, `Телефон`, `Email`, `Роль` 
             FROM `Пользователи` WHERE `ID_пользователя` = ?"
        );
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    }
}
?>