<?php
// config.php - подключение к базе данных и запуск сессии
session_start();

$host = 'localhost';
$user = 'root';
$password = 'root';
$dbname = 'shoe_shop';
$port = 8889; // Для MAMP обычно 8889. Если не работает, попробуйте 3306.

$mysqli = new mysqli($host, $user, $password, $dbname, $port);

if ($mysqli->connect_error) {
    die('Ошибка подключения к базе данных: ' . $mysqli->connect_error);
}

$mysqli->set_charset('utf8mb4');

function isAuth() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}
?>
