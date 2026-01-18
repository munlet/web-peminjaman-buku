<?php
require '../config.php';
require_login();
$id = intval($_GET['id'] ?? 0);
if($id){
    $stmt = pdo()->prepare('DELETE FROM books WHERE id = ?');
    $stmt->execute([$id]);
}
header('Location: index.php');
exit;
