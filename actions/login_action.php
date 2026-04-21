<?php
session_start();
include(__DIR__.'/../config/database.php');

$email = $_POST['email'];
$pass = $_POST['password'];

$stmt = $conn->prepare('SELECT id, name, password, role FROM users WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();

$res = $stmt->get_result();

if ($res->num_rows === 1) {
    $u = $res->fetch_assoc();

    if (password_verify($pass, $u['password'])) {

        /* ✅ FIXED SESSION KEYS */
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['name']    = $u['name'];   // 🔥 FIX HERE
        $_SESSION['role']    = $u['role'];

        if ($u['role'] === 'admin') {
            header('Location: /library_system/admin/dashboard.php');
        } else {
            header('Location: /library_system/user/dashboard.php');
        }
        exit;
    }
}

echo 'Invalid credentials';
?>