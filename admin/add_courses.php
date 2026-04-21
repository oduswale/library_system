<?php
include(__DIR__.'/../config/database.php');
include(__DIR__.'/../includes/header.php');
include(__DIR__.'/../includes/navbar.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /library_system/public/login.php');
    exit;
}

/* EDIT MODE */
$edit_mode = false;
$course = null;

if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_mode = true;
    $course_id = (int)$_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM courses WHERE id=?");
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $course = $result->fetch_assoc();

    if (!$course) {
        die("Course not found.");
    }
}
?>

<div class="container py-4">
    <h4><?= $edit_mode ? 'Edit Course' : 'Add New Course' ?></h4>

    <form action="<?= $edit_mode ? '../actions/update_course_action.php' : '../actions/add_course_action.php' ?>" 
          method="POST">

        <?php if ($edit_mode): ?>
            <input type="hidden" name="course_id" value="<?= $course['id'] ?>">
        <?php endif; ?>

        <div class="mb-3">
            <input class="form-control"
                   name="course_name"
                   placeholder="Course Name"
                   value="<?= $edit_mode ? htmlspecialchars($course['course_name']) : '' ?>"
                   required>
        </div>

        <button class="btn btn-primary">
            <?= $edit_mode ? 'Update Course' : 'Add Course' ?>
        </button>
    </form>
</div>

<?php include(__DIR__.'/../includes/footer.php'); ?>