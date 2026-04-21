<?php
include(__DIR__.'/../config/database.php');
include(__DIR__.'/../includes/header.php');
include(__DIR__.'/../includes/navbar.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /library_system/public/login.php');
    exit;
}

$courses = $conn->query("SELECT * FROM courses ORDER BY course_name ASC");

$edit_mode = false;
$book = null;

/* CHECK IF EDITING */
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_mode = true;
    $book_id = (int)$_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM books WHERE id=?");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc();

    if (!$book) {
        die("Book not found.");
    }
}
?>

<div class="container py-4">
<h4><?= $edit_mode ? 'Edit Book' : 'Add New Book' ?></h4>

<?php
$updateActionPath = __DIR__ . '/../actions/update_book_action.php';
if (!file_exists($updateActionPath)) {
    die("⚠️ Error: update_book_action.php not found in actions folder.");
}
?>

<form action="<?= $edit_mode ? '../actions/update_book_action.php' : '../actions/add_book_action.php' ?>"  
      method="POST" 
      enctype="multipart/form-data">
    <?php if ($edit_mode): ?>
        <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
    <?php endif; ?>

    <div class="mb-3">
        <input class="form-control"
               name="title"
               placeholder="Title"
               value="<?= $edit_mode ? htmlspecialchars($book['title']) : '' ?>"
               required>
    </div>

    <div class="mb-3">
        <input class="form-control"
               name="author"
               placeholder="Author"
               value="<?= $edit_mode ? htmlspecialchars($book['author']) : '' ?>"
               required>
    </div>

    <div class="mb-3">
        <select class="form-control" name="course_id" required>
            <option value="">Select Course</option>
            <?php while ($course = $courses->fetch_assoc()): ?>
                <option value="<?= $course['id']; ?>"
                    <?= ($edit_mode && $book['course_id'] == $course['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($course['course_name']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="mb-3">
        <input type="number"
               class="form-control"
               name="quantity"
               min="1"
               value="<?= $edit_mode ? $book['quantity'] : 1 ?>"
               required>
    </div>

    <div class="mb-3">
<label>Upload PDF (optional)</label>
<input type="file" name="file" class="form-control" accept=".pdf">
</div>

    <button class="btn btn-primary">
        <?= $edit_mode ? 'Update Book' : 'Add Book' ?>
    </button>

</form>
</div>

<?php include(__DIR__.'/../includes/footer.php'); ?>