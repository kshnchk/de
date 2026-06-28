<?php
// Файл: includes/config.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'banquetam_net');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SITE_URL', 'http://localhost/banquetam-net/');
define('SITE_NAME', 'Портал «Банкетам.Нет»');

// Настройки сессии
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
session_start();
?>