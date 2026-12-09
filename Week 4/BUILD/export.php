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

$stmt = $pdo->prepare("SELECT Enquiries_id, Name, Email, Phone, Service, Budget, Status, created_at
                       FROM enquiries $whereSql ORDER BY created_at DESC");
$stmt->execute($params);

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="enquiries.csv"');

$out = fopen('php://output', 'w');
fputcsv($out, ['ID', 'Name', 'Email', 'Phone', 'Service', 'Budget', 'Status', 'Created']);
while ($row = $stmt->fetch()) {
    fputcsv($out, $row);
}
fclose($out);