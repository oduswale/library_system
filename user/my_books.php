<?php
include(__DIR__.'/../config/database.php');
include(__DIR__.'/../includes/header.php');
include(__DIR__.'/../includes/navbar.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: /library_system/public/login.php');
    exit;
}

$userId = $_SESSION['user_id'];

/* ==========================
FETCH BORROWED BOOKS
========================== */
$borrowed_books = $conn->query("
    SELECT br.id AS borrow_id,
        br.borrow_date,
        br.return_date,
        br.status,
        b.id AS book_id,
        b.title,
        b.author,
        b.file_path
    FROM borrow_records br
    JOIN books b ON br.book_id = b.id
    WHERE br.user_id = $userId
    ORDER BY br.borrow_date DESC
");
?>

<div class="container py-4">
<h4>My Books</h4>

<?php if ($borrowed_books->num_rows === 0): ?>
    <p>You haven't borrowed any books yet.
    <a href="/library_system/user/browse.php">Browse books</a>
    </p>
<?php else: ?>

<table class="table table-sm table-bordered">
<thead>
<tr>
    <th>Title</th>
    <th>Author</th>
    <th>Borrowed Date</th>
    <th>Return Date</th>
    <th>Status</th>
    <th>Return Status</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

<?php while ($r = $borrowed_books->fetch_assoc()): ?>

<?php
$borrowDate = strtotime($r['borrow_date']);
$dueDate = strtotime("+7 days", $borrowDate);
$now = time();

$isOverdue = ($r['status'] === 'borrowed' && $now > $dueDate);
?>

<tr class="<?= $isOverdue ? 'table-danger' : '' ?>">

    <!-- TITLE -->
    <td>
        <?= htmlspecialchars($r['title']) ?><br>
        <small style="color:red;">
            <?= htmlspecialchars($r['file_path']) ?>
        </small>
    </td>

    <!-- AUTHOR -->
    <td><?= htmlspecialchars($r['author']) ?></td>

    <!-- BORROW DATE -->
    <td><?= htmlspecialchars($r['borrow_date']) ?></td>

    <!-- RETURN DATE -->
    <td>
        <?= !empty($r['return_date']) ? htmlspecialchars($r['return_date']) : '-' ?>
    </td>

    <!-- STATUS BADGE -->
    <td>
        <?php if ($r['status'] === 'borrowed'): ?>

            <?php if ($isOverdue): ?>
                <span class="badge bg-danger">Overdue</span>
            <?php else: ?>
                <span class="badge bg-warning text-dark">Borrowed</span>
            <?php endif; ?>

        <?php else: ?>
            <span class="badge bg-success">Returned</span>
        <?php endif; ?>
    </td>

    <!-- RETURN STATUS -->
    <td>
        <?php if ($r['status'] === 'returned'): ?>

            <?php
            $borrow = strtotime($r['borrow_date']);
            $return = strtotime($r['return_date']);
            $due = strtotime("+7 days", $borrow);

            if ($return <= $due) {
                echo '<span class="badge bg-success">On Time</span>';
            } else {
                echo '<span class="badge bg-danger">Late</span>';
            }
            ?>

        <?php else: ?>
            <span class="text-muted">Not Returned</span>
        <?php endif; ?>
    </td>

    <!-- ACTION -->
    <td>
        <?php if ($r['status'] === 'borrowed'): ?>

            <?php if (!empty($r['file_path'])): ?>
                <a href="/library_system/user/view_pdf.php?file=<?= urlencode($r['file_path']) ?>" 
                   class="btn btn-sm btn-primary"
                   target="_blank">
                    Read
                </a>
            <?php else: ?>
                <span class="text-danger">No File</span>
            <?php endif; ?>

            <a href="/library_system/actions/return_action.php?id=<?= $r['borrow_id'] ?>"
               class="btn btn-sm btn-danger"
               onclick="return confirm('Return this book?')">
                Return
            </a>

        <?php else: ?>
            <span class="text-muted">Completed</span>
        <?php endif; ?>
    </td>

</tr>

<?php endwhile; ?>

</tbody>
</table>

<?php endif; ?>
</div>

<?php include(__DIR__.'/../includes/footer.php'); ?>