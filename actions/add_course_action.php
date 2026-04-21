<?php
include(__DIR__.'/../config/database.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['course_name']) || empty($_POST['course_name'])) {
        die("Course name is required.");
    }

    $course_name = trim($_POST['course_name']);

    $stmt = $conn->prepare("INSERT INTO courses (course_name, created_at) VALUES (?, NOW())");
    $stmt->bind_param("s", $course_name);

    if ($stmt->execute()) {
        header("Location: ../admin/manage_courses.php");
        exit;
    } else {
        die("Insert failed: " . $conn->error);
    }
}
?>