<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$isAdmin = $_SESSION['role'] === 'admin';

$search  = trim($_GET['search'] ?? '');
$status  = $_GET['status'] ?? '';
$service = $_GET['service'] ?? '';
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 5;

$where  = [];
$params = [];

if (!$isAdmin) {
    $where[]  = 'assigned_to = ?';
    $params[] = $_SESSION['user_id'];
}
if ($search !== '') {
    $where[]  = '(Name LIKE ? OR Email LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($status !== '') {
    $where[]  = 'Status = ?';
    $params[] = $status;
}
if ($service !== '') {
    $where[]  = 'Service = ?';
    $params[] = $service;
}

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// total rows, for pagination
$stmt = $pdo->prepare("SELECT COUNT(*) FROM enquiries $whereSql");
$stmt->execute($params);
$total  = (int)$stmt->fetchColumn();
$pages  = max(1, (int)ceil($total / $perPage));
$offset = ($page - 1) * $perPage;

// rows for this page
$stmt = $pdo->prepare("SELECT * FROM enquiries $whereSql ORDER BY created_at DESC LIMIT ? OFFSET ?");
foreach ($params as $i => $p) {
    $stmt->bindValue($i + 1, $p);
}
$stmt->bindValue(count($params) + 1, $perPage, PDO::PARAM_INT);
$stmt->bindValue(count($params) + 2, $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// service list for the dropdown
$services = $pdo->query("SELECT DISTINCT Service FROM enquiries ORDER BY Service")->fetchAll(PDO::FETCH_COLUMN);
$statuses = ['New', 'Contacted', 'Converted', 'Closed'];
?>
<!DOCTYPE html>
<html>

<head>
    <title>Enquiries</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h2>Enquiries</h2>
        <div>
            <?= htmlspecialchars($_SESSION['name']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)
            <a href="logout.php" class="btn btn-sm btn-outline-secondary">Logout</a>
        </div>
    </div>

    <form method="get" class="row g-2 mb-3">
        <div class="col-md-4">
            <input class="form-control" name="search" placeholder="Search name or email" value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-3">
            <select class="form-select" name="status">
                <option value="">All statuses</option>
                <?php foreach ($statuses as $s): ?>
                    <option <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select" name="service">
                <option value="">All services</option>
                <?php foreach ($services as $sv): ?>
                    <option <?= $service === $sv ? 'selected' : '' ?>><?= htmlspecialchars($sv) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>
<a href="export.php?<?= http_build_query(['search' => $search, 'status' => $status, 'service' => $service]) ?>"
   class="btn btn-sm btn-success mb-2">Export CSV</a>
    <table class="table table-striped">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Service</th>
            <th>Budget</th>
            <th>Status</th>
            <th>Date</th>
            <th></th>
        </tr>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['Name']) ?></td>
                <td><?= htmlspecialchars($r['Email']) ?></td>
                <td><?= htmlspecialchars($r['Service']) ?></td>
                <td><?= htmlspecialchars($r['Budget']) ?></td>
                <td><?= htmlspecialchars($r['Status']) ?></td>
                <td><?= htmlspecialchars($r['created_at']) ?></td>
                <td><a href="enquiry.php?id=<?= (int)$r['Enquiries_id'] ?>">View</a></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr>
                <td colspan="7">No enquiries found.</td>
            </tr><?php endif; ?>
    </table>

    <nav>
        <ul class="pagination">
            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
</body>
</html>