<?php
session_start();
include(__DIR__.'/../config/database.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /library_system/public/login.php');
    exit;
}

$id = (int)$_GET['id'];

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM courses WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header('Location: /library_system/admin/manage_courses.php');
exit;