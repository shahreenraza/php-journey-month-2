<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// admin sees everything, staff only their own
$isAdmin = $_SESSION['role'] === 'admin';
$scope   = $isAdmin ? '' : 'WHERE assigned_to = ?';
$p       = $isAdmin ? [] : [$_SESSION['user_id']];

// 1. enquiries per month
$stmt = $pdo->prepare("SELECT DATE_FORMAT(created_at, '%Y-%m') AS ym, COUNT(*) AS total
                       FROM enquiries $scope GROUP BY ym ORDER BY ym");
$stmt->execute($p);
$perMonth = $stmt->fetchAll();

// 2. per-service breakdown
$stmt = $pdo->prepare("SELECT Service, COUNT(*) AS total
                       FROM enquiries $scope GROUP BY Service");
$stmt->execute($p);
$perService = $stmt->fetchAll();

// 3. conversion rate
$stmt = $pdo->prepare("SELECT COUNT(*) AS total, SUM(Status = 'Converted') AS converted
                       FROM enquiries $scope");
$stmt->execute($p);
$row  = $stmt->fetch();
$rate = $row['total'] ? round($row['converted'] / $row['total'] * 100, 1) : 0;
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body class="container mt-4">
  <a href="enquiries.php">&larr; Back to list</a>
  <h2 class="mt-3">Dashboard</h2>

  <div class="alert alert-info">
    Conversion rate: <b><?= $rate ?>%</b>
    (<?= (int)$row['converted'] ?> of <?= (int)$row['total'] ?> enquiries converted)
  </div>

  <div class="row">
    <div class="col-md-6"><canvas id="monthChart"></canvas></div>
    <div class="col-md-6"><canvas id="serviceChart"></canvas></div>
  </div>

  <script>
    const months   = <?= json_encode(array_column($perMonth, 'ym')) ?>;
    const monthCnt = <?= json_encode(array_map('intval', array_column($perMonth, 'total'))) ?>;
    const services = <?= json_encode(array_column($perService, 'Service')) ?>;
    const servCnt  = <?= json_encode(array_map('intval', array_column($perService, 'total'))) ?>;

    new Chart(document.getElementById('monthChart'), {
      type: 'bar',
      data: { labels: months, datasets: [{ label: 'Enquiries per month', data: monthCnt }] }
    });

    new Chart(document.getElementById('serviceChart'), {
      type: 'pie',
      data: { labels: services, datasets: [{ data: servCnt }] }
    });
  </script>
</body>
</html>