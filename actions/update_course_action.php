<?php
include(__DIR__.'/../config/database.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['course_id'])) {
        die("Course ID missing.");
    }

    $course_id = (int)$_POST['course_id'];
    $course_name = $_POST['course_name'];

    $stmt = $conn->prepare("UPDATE courses SET course_name=? WHERE id=?");
    $stmt->bind_param("si", $course_name, $course_id);

    if ($stmt->execute()) {
        
       header("Location: ../admin/manage_courses.php");
        exit;
    } else {
        echo "Update failed.";
    }
}
?>