<?php
session_start();
include(__DIR__ . '/../config/database.php');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: /library_system/public/register.php");
    exit;
}

$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

/* CHECK IF EMAIL EXISTS */
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    die("Email already exists.");
}

/* INSERT USER */
$stmt = $conn->prepare("
    INSERT INTO users (name, email, password, role)
    VALUES (?, ?, ?, 'user')
");
$stmt->bind_param("sss", $name, $email, $password);

if ($stmt->execute()) {

    /* AUTO LOGIN AFTER REGISTER */
    $_SESSION['user_id'] = $stmt->insert_id;
    $_SESSION['user_name'] = $name;
    $_SESSION['role'] = 'user';

    header("Location: /library_system/user/dashboard.php");
    exit;
} else {
    die("Registration failed.");
}