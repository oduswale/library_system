<?php
include(__DIR__.'/../config/database.php');
include(__DIR__.'/../includes/header.php');
include(__DIR__.'/../includes/navbar.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /library_system/public/login.php');
    exit;
}

/* ================= FILTERS ================= */
$user = $_GET['user'] ?? '';
$book = $_GET['book'] ?? '';
$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';

/* ================= PAGINATION ================= */
$limit = 10;
$page = isset($_GET['page']) ? (int)$page : 1;
$page = max(1, $page);
$offset = ($page - 1) * $limit;

/* ================= BUILD WHERE ================= */
$where = [];
$params = [];

if ($user !== '') {
    $where[] = "users.name LIKE ?";
    $params[] = "%$user%";
}

if ($book !== '') {
    $where[] = "books.title LIKE ?";
    $params[] = "%$book%";
}

if ($from !== '') {
    $where[] = "log_table.date_borrowed >= ?";
    $params[] = $from;
}

if ($to !== '') {
    $where[] = "log_table.date_borrowed <= ?";
    $params[] = $to;
}

$whereSQL = count($where) ? "WHERE " . implode(" AND ", $where) : "";

/* ================= COUNT QUERY ================= */
$countSQL = "SELECT COUNT(*) AS total
             FROM log_table
             LEFT JOIN users ON users.id = log_table.user_id
             LEFT JOIN books ON books.id = log_table.book_id
             $whereSQL";

$stmt = $conn->prepare($countSQL);

if ($params) {
    $types = str_repeat("s", count($params));
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$totalRows = $stmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

/* ================= MAIN QUERY ================= */
$sql = "SELECT 
            log_table.*,
            users.name AS user_name,
            books.title AS book_title
        FROM log_table
        LEFT JOIN users ON users.id = log_table.user_id
        LEFT JOIN books ON books.id = log_table.book_id
        $whereSQL
        ORDER BY log_table.date_borrowed DESC
        LIMIT ? OFFSET ?";

$stmt = $conn->prepare($sql);

if ($params) {
    $types = str_repeat("s", count($params)) . "ii";
    $params[] = $limit;
    $params[] = $offset;
    $stmt->bind_param($types, ...$params);
} else {
    $stmt->bind_param("ii", $limit, $offset);
}

$stmt->execute();
$logs = $stmt->get_result();
?>

<div class="container py-4">

<h4>📊 Admin Log Dashboard</h4>

<!-- ================= FILTER FORM ================= -->
<form method="GET" class="row g-2 mb-3">

    <div class="col-md-3">
        <input type="text" name="user" class="form-control" placeholder="User Name"
               value="<?= htmlspecialchars($user) ?>">
    </div>

    <div class="col-md-3">
        <input type="text" name="book" class="form-control" placeholder="Book Title"
               value="<?= htmlspecialchars($book) ?>">
    </div>

    <div class="col-md-2">
        <input type="date" name="from" class="form-control"
               value="<?= htmlspecialchars($from) ?>">
    </div>

    <div class="col-md-2">
        <input type="date" name="to" class="form-control"
               value="<?= htmlspecialchars($to) ?>">
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>

</form>

<!-- ================= EXPORT ================= -->
<div class="mb-3">
    <a href="export_logs_excel.php?user=<?= urlencode($user) ?>&book=<?= urlencode($book) ?>&from=<?= $from ?>&to=<?= $to ?>" class="btn btn-success btn-sm">📥 Excel</a>

    <a href="export_logs_pdf.php?user=<?= urlencode($user) ?>&book=<?= urlencode($book) ?>&from=<?= $from ?>&to=<?= $to ?>" class="btn btn-danger btn-sm">📄 PDF</a>
</div>

<!-- ================= TABLE ================= -->
<table class="table table-bordered table-sm">
<thead>
<tr>
    <th>User</th>
    <th>Book</th>
    <th>Borrowed Date</th>
    <th>Returned Date</th>
    <th>Status</th>
    <th>IP Address</th>
</tr>
</thead>

<tbody>

<?php if ($logs && $logs->num_rows > 0): ?>
    <?php while ($row = $logs->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['user_name'] ?? 'Unknown User') ?></td>
            <td><?= htmlspecialchars($row['book_title'] ?? 'Unknown Book') ?></td>
            <td><?= htmlspecialchars($row['date_borrowed']) ?></td>
            <td><?= $row['date_returned'] ? htmlspecialchars($row['date_returned']) : '-' ?></td>
            <td>
                <?php if ($row['status'] === 'borrowed'): ?>
                    <span class="badge bg-warning">Borrowed</span>
                <?php else: ?>
                    <span class="badge bg-success">Returned</span>
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($row['ip_address']) ?></td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="6" class="text-center">No records found</td>
    </tr>
<?php endif; ?>

</tbody>
</table>

<!-- ================= PAGINATION ================= -->
<nav>
<ul class="pagination">
<?php for ($i = 1; $i <= $totalPages; $i++): ?>
    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
        <a class="page-link"
           href="?page=<?= $i ?>&user=<?= urlencode($user) ?>&book=<?= urlencode($book) ?>&from=<?= $from ?>&to=<?= $to ?>">
            <?= $i ?>
        </a>
    </li>
<?php endfor; ?>
</ul>
</nav>

</div>

<?php include(__DIR__.'/../includes/footer.php'); ?>