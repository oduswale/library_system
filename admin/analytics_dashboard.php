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

/* ================= KPIs ================= */
$totalBorrows = $conn->query("SELECT COUNT(*) AS c FROM log_table")->fetch_assoc()['c'];
$totalReturned = $conn->query("SELECT COUNT(*) AS c FROM log_table WHERE status='returned'")->fetch_assoc()['c'];
$activeLoans = $conn->query("SELECT COUNT(*) AS c FROM log_table WHERE status='borrowed'")->fetch_assoc()['c'];

/* ================= TOP BOOKS (FIXED JOIN) ================= */
$books = $conn->query("
    SELECT books.title, COUNT(*) AS total
    FROM log_table
    LEFT JOIN books ON books.id = log_table.book_id
    GROUP BY books.title
    ORDER BY total DESC
    LIMIT 5
");

$bookLabels = [];
$bookData = [];

while ($b = $books->fetch_assoc()) {
    $bookLabels[] = $b['title'];
    $bookData[] = $b['total'];
}

/* ================= TOP USERS (FIXED JOIN) ================= */
$users = $conn->query("
    SELECT users.name, COUNT(*) AS total
    FROM log_table
    LEFT JOIN users ON users.id = log_table.user_id
    GROUP BY users.name
    ORDER BY total DESC
    LIMIT 5
");

$userLabels = [];
$userData = [];

while ($u = $users->fetch_assoc()) {
    $userLabels[] = $u['name'];
    $userData[] = $u['total'];
}

/* ================= DAILY TREND ================= */
$trend = $conn->query("
    SELECT DATE(date_borrowed) AS d, COUNT(*) AS c
    FROM log_table
    GROUP BY DATE(date_borrowed)
    ORDER BY d DESC
    LIMIT 7
");

$trendLabels = [];
$trendData = [];

while ($t = $trend->fetch_assoc()) {
    $trendLabels[] = $t['d'];
    $trendData[] = $t['c'];
}
?>

<div class="container py-4">

<h3>📊 Analytics Dashboard</h3>

<!-- KPI CARDS -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3">Total Borrows <h4><?= $totalBorrows ?></h4></div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">Returned <h4><?= $totalReturned ?></h4></div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">Active Loans <h4><?= $activeLoans ?></h4></div>
    </div>
</div>

<!-- FILTERS -->
<form class="row g-2 mb-3">
    <div class="col-md-3">
        <input class="form-control" name="user" placeholder="User Name"
               value="<?= htmlspecialchars($user) ?>">
    </div>

    <div class="col-md-3">
        <input class="form-control" name="book" placeholder="Book Title"
               value="<?= htmlspecialchars($book) ?>">
    </div>

    <div class="col-md-2">
        <input type="date" class="form-control" name="from"
               value="<?= htmlspecialchars($from) ?>">
    </div>

    <div class="col-md-2">
        <input type="date" class="form-control" name="to"
               value="<?= htmlspecialchars($to) ?>">
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>
</form>

<!-- EXPORT -->
<div class="mb-3">
    <a href="export_logs_excel.php" class="btn btn-success btn-sm">📥 Excel</a>
    <a href="export_logs_pdf.php" class="btn btn-danger btn-sm">📄 PDF</a>
</div>

<!-- CHARTS -->
<div class="row">

    <div class="col-md-6">
        <h5>📚 Top Borrowed Books</h5>
        <canvas id="bookChart"></canvas>
    </div>

    <div class="col-md-6">
        <h5>👤 Top Users</h5>
        <canvas id="userChart"></canvas>
    </div>

</div>

<div class="mt-4">
    <h5>📈 Daily Borrow Trend</h5>
    <canvas id="trendChart"></canvas>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('bookChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($bookLabels) ?>,
        datasets: [{
            label: 'Books',
            data: <?= json_encode($bookData) ?>
        }]
    }
});

new Chart(document.getElementById('userChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($userLabels) ?>,
        datasets: [{
            label: 'Users',
            data: <?= json_encode($userData) ?>
        }]
    }
});

new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($trendLabels) ?>,
        datasets: [{
            label: 'Borrows per Day',
            data: <?= json_encode($trendData) ?>
        }]
    }
});
</script>

<?php include(__DIR__.'/../includes/footer.php'); ?>