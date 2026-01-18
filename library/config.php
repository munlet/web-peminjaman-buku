<?php
// config.php - database connection & helpers
session_start();

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'library');
define('DB_USER', 'root');
define('DB_PASS', '');

function pdo() {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }
    return $pdo;
}

function is_logged_in(){
    return isset($_SESSION['admin']);
}

function require_login(){
    if(!is_logged_in()){
        header('Location: /login.php');
        exit;
    }
}
?>
