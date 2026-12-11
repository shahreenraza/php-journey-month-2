<?php
/** @var bool $isAdmin */
require 'auth.php';

if (!$isAdmin) {                       // dashboard is for the owner only
    header('Location: bookings.php');
    exit;
}

// 1. bookings per branch
//    LEFT JOIN, so a branch with 0 bookings still appears in the chart
$perBranch = $pdo->query("SELECT br.Name, COUNT(b.Booking_id) AS total
                          FROM branches br
                          LEFT JOIN bookings b ON b.Branch_id = br.Branch_id
                          GROUP BY br.Branch_id, br.Name
                          ORDER BY br.Name")->fetchAll();

// 2. bookings per month, split by branch
$rows = $pdo->query("SELECT DATE_FORMAT(b.Booking_date, '%Y-%m') AS ym, br.Name AS branch, COUNT(*) AS total
                     FROM bookings b
                     JOIN branches br ON br.Branch_id = b.Branch_id
                     GROUP BY ym, br.Branch_id, br.Name
                     ORDER BY ym")->fetchAll();

$months = array_values(array_unique(array_column($rows, 'ym')));
sort($months);

// fill every branch x month with 0, then put in the real counts
$grid = [];
foreach (array_column($perBranch, 'Name') as $n) {
    foreach ($months as $m) { $grid[$n][$m] = 0; }
}
foreach ($rows as $r) {
    $grid[$r['branch']][$r['ym']] = (int)$r['total'];
}
$datasets = [];
foreach ($grid as $n => $byMonth) {
    $datasets[] = ['label' => $n, 'data' => array_values($byMonth)];
}

// 3. bookings by status
$perStatus = $pdo->query("SELECT Status, COUNT(*) AS total FROM bookings GROUP BY Status")->fetchAll();

// 4. summary numbers
$sum = $pdo->query("SELECT COUNT(*) AS total,
                           SUM(b.Status = 'Done') AS done,
                           SUM(CASE WHEN b.Status = 'Done' THEN s.Price ELSE 0 END) AS revenue
                    FROM bookings b
                    JOIN services s ON s.Service_id = b.Service_id")->fetch();

$flags = JSON_HEX_TAG | JSON_HEX_AMP;
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body>
<?php require 'admin_nav.php'; ?>
<div class="container">
  <h3 class="mb-3">Dashboard</h3>

  <div class="row mb-4 text-center">
    <div class="col-md-4 mb-2"><div class="card p-3"><div class="text-muted">All bookings</div><div class="fs-3"><?= (int)$sum['total'] ?></div></div></div>
    <div class="col-md-4 mb-2"><div class="card p-3"><div class="text-muted">Completed</div><div class="fs-3"><?= (int)$sum['done'] ?></div></div></div>
    <div class="col-md-4 mb-2"><div class="card p-3"><div class="text-muted">Revenue (completed)</div><div class="fs-3">₹<?= number_format((float)$sum['revenue'], 2) ?></div></div></div>
  </div>

  <div class="row">
    <div class="col-md-6 mb-4">
      <h6>Bookings per branch</h6>
      <canvas id="branchChart"></canvas>
    </div>
    <div class="col-md-6 mb-4">
      <h6>Bookings by status</h6>
      <canvas id="statusChart"></canvas>
    </div>
    <div class="col-12 mb-4">
      <h6>Bookings per month, by branch</h6>
      <canvas id="monthChart"></canvas>
    </div>
  </div>
</div>

<script>
const noDecimals = { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } };

new Chart(document.getElementById('branchChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_column($perBranch, 'Name'), $flags) ?>,
    datasets: [{ label: 'Bookings', data: <?= json_encode(array_map('intval', array_column($perBranch, 'total'))) ?> }]
  },
  options: { ...noDecimals, plugins: { legend: { display: false } } }
});

new Chart(document.getElementById('statusChart'), {
  type: 'doughnut',
  data: {
    labels: <?= json_encode(array_column($perStatus, 'Status'), $flags) ?>,
    datasets: [{ data: <?= json_encode(array_map('intval', array_column($perStatus, 'total'))) ?> }]
  }
});

new Chart(document.getElementById('monthChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($months, $flags) ?>,
    datasets: <?= json_encode($datasets, $flags) ?>
  },
  options: noDecimals
});
</script>
</body>
</html>