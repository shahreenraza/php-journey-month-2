<?php
/** @var bool $isAdmin */
require 'auth.php';

$statuses = ['Pending', 'Confirmed', 'In Progress', 'Done', 'Cancelled'];
$badge = ['Pending' => 'secondary', 'Confirmed' => 'primary', 'In Progress' => 'warning',
          'Done' => 'success', 'Cancelled' => 'danger'];

$search  = trim($_GET['search'] ?? '');
$status  = $_GET['status'] ?? '';
$branch  = (int)($_GET['branch'] ?? 0);
$date    = $_GET['date'] ?? '';
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

if (!in_array($status, $statuses, true)) { $status = ''; }
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) { $date = ''; }

$where  = [];
$params = [];

if (!$isAdmin) {                       // mechanics see only their own bookings
    $where[]  = 'b.assigned_to = ?';
    $params[] = $_SESSION['user_id'];
}
if ($search !== '') {
    $where[]  = '(b.Customer_name LIKE ? OR b.Phone LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($status !== '') { $where[] = 'b.Status = ?';       $params[] = $status; }
if ($branch > 0)    { $where[] = 'b.Branch_id = ?';    $params[] = $branch; }
if ($date !== '')   { $where[] = 'b.Booking_date = ?'; $params[] = $date; }

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// query 1: how many rows match (for the page numbers)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings b $whereSql");
$stmt->execute($params);
$total  = (int)$stmt->fetchColumn();
$pages  = max(1, (int)ceil($total / $perPage));
$offset = ($page - 1) * $perPage;

// query 2: the rows for this page
$sql = "SELECT b.Booking_id, b.Customer_name, b.Phone, b.Booking_date, b.Slot, b.Status,
               s.Name AS Service, br.Name AS Branch, u.Name AS Mechanic
        FROM bookings b
        JOIN services s  ON s.Service_id = b.Service_id
        JOIN branches br ON br.Branch_id = b.Branch_id
        LEFT JOIN users u ON u.User_id = b.assigned_to
        $whereSql
        ORDER BY b.Booking_date DESC, b.Slot DESC
        LIMIT ? OFFSET ?";
$stmt = $pdo->prepare($sql);
foreach ($params as $i => $p) {
    $stmt->bindValue($i + 1, $p);
}
$stmt->bindValue(count($params) + 1, $perPage, PDO::PARAM_INT);
$stmt->bindValue(count($params) + 2, $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$branchList = $pdo->query("SELECT Branch_id, Name FROM branches ORDER BY Name")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Bookings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php require 'admin_nav.php'; ?>
<div class="container">
  <form method="get" class="row g-2 mb-3">
    <div class="col-md-3">
      <input class="form-control" name="search" placeholder="Name or phone" value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-2">
      <select class="form-select" name="status">
        <option value="">All statuses</option>
        <?php foreach ($statuses as $s): ?>
          <option <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <select class="form-select" name="branch">
        <option value="0">All branches</option>
        <?php foreach ($branchList as $b): ?>
          <option value="<?= (int)$b['Branch_id'] ?>" <?= $branch === (int)$b['Branch_id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($b['Name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <input class="form-control" type="date" name="date" value="<?= htmlspecialchars($date) ?>">
    </div>
    <div class="col-md-2">
      <button class="btn btn-primary w-100">Filter</button>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <tr>
        <th>#</th><th>Customer</th><th>Service</th><th>Branch</th>
        <th>Date</th><th>Time</th><th>Mechanic</th><th>Status</th><th></th>
      </tr>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= (int)$r['Booking_id'] ?></td>
          <td><?= htmlspecialchars($r['Customer_name']) ?><br><small class="text-muted"><?= htmlspecialchars($r['Phone']) ?></small></td>
          <td><?= htmlspecialchars($r['Service']) ?></td>
          <td><?= htmlspecialchars($r['Branch']) ?></td>
          <td><?= htmlspecialchars($r['Booking_date']) ?></td>
          <td><?= htmlspecialchars(substr($r['Slot'], 0, 5)) ?></td>
          <td><?= $r['Mechanic'] ? htmlspecialchars($r['Mechanic']) : '<span class="text-muted">Unassigned</span>' ?></td>
          <td><span class="badge bg-<?= $badge[$r['Status']] ?>"><?= htmlspecialchars($r['Status']) ?></span></td>
          <td><a href="booking.php?id=<?= (int)$r['Booking_id'] ?>">View</a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="9">No bookings found.</td></tr><?php endif; ?>
    </table>
  </div>

  <nav>
    <ul class="pagination">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
          <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
</div>
</body>
</html>

