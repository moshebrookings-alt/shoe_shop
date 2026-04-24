<?php
require_once 'config.php';

if (!isAuth() || !isAdmin()) {
    redirect('login.php');
}

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $mysqli->prepare('DELETE FROM products WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
}

redirect('admin.php');
?>
