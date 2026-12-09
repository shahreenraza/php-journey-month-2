<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$isAdmin = $_SESSION['role'] === 'admin';
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM enquiries WHERE Enquiries_id = ?");
$stmt->execute([$id]);
$enq = $stmt->fetch();

// not found, or staff trying to open someone else's enquiry
if (!$enq || (!$isAdmin && $enq['assigned_to'] != $_SESSION['user_id'])) {
    die('Enquiry not found.');
}

$statuses = ['New', 'Contacted', 'Converted', 'Closed'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newStatus = $_POST['status'] ?? '';

    // change status + write the audit log together
    if (in_array($newStatus, $statuses) && $newStatus !== $enq['Status']) {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("UPDATE enquiries SET Status = ? WHERE Enquiries_id = ?");
        $stmt->execute([$newStatus, $id]);

        $stmt = $pdo->prepare("INSERT INTO status_log (Enquiries_id, changed_by, old_status, new_status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id, $_SESSION['user_id'], $enq['Status'], $newStatus]);

        $pdo->commit();
    }

    // only admins can assign
    if ($isAdmin && isset($_POST['assigned_to'])) {
        $assign = $_POST['assigned_to'] === '' ? null : (int)$_POST['assigned_to'];
        $stmt = $pdo->prepare("UPDATE enquiries SET assigned_to = ? WHERE Enquiries_id = ?");
        $stmt->execute([$assign, $id]);
    }

    header("Location: enquiry.php?id=$id");
    exit;
}

// staff list for the admin dropdown
$staff = $pdo->query("SELECT User_id, Name FROM users WHERE Role = 'staff'")->fetchAll();

// audit history
$stmt = $pdo->prepare("SELECT l.old_status, l.new_status, l.changed_at, u.Name
                       FROM status_log l JOIN users u ON u.User_id = l.changed_by
                       WHERE l.Enquiries_id = ? ORDER BY l.changed_at DESC");
$stmt->execute([$id]);
$history = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Enquiry</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
  <a href="enquiries.php">&larr; Back to list</a>
  <h2 class="mt-3"><?= htmlspecialchars($enq['Name']) ?></h2>

  <p>
    <b>Email:</b> <?= htmlspecialchars($enq['Email']) ?><br>
    <b>Phone:</b> <?= htmlspecialchars($enq['Phone']) ?><br>
    <b>Service:</b> <?= htmlspecialchars($enq['Service']) ?><br>
    <b>Budget:</b> <?= htmlspecialchars($enq['Budget']) ?><br>
    <b>Message:</b> <?= htmlspecialchars($enq['Message']) ?>
  </p>

  <form method="post" class="mb-4">
    <label>Status</label>
    <select class="form-select mb-2" name="status">
      <?php foreach ($statuses as $s): ?>
        <option <?= $enq['Status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
      <?php endforeach; ?>
    </select>

    <?php if ($isAdmin): ?>
      <label>Assigned to</label>
      <select class="form-select mb-2" name="assigned_to">
        <option value="">Unassigned</option>
        <?php foreach ($staff as $u): ?>
          <option value="<?= $u['User_id'] ?>" <?= $enq['assigned_to'] == $u['User_id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($u['Name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    <?php endif; ?>

    <button class="btn btn-primary">Save</button>
  </form>

  <h5>Status history</h5>
  <table class="table table-sm">
    <tr><th>Changed by</th><th>From</th><th>To</th><th>When</th></tr>
    <?php foreach ($history as $h): ?>
      <tr>
        <td><?= htmlspecialchars($h['Name']) ?></td>
        <td><?= htmlspecialchars($h['old_status']) ?></td>
        <td><?= htmlspecialchars($h['new_status']) ?></td>
        <td><?= htmlspecialchars($h['changed_at']) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$history): ?><tr><td colspan="4">No changes yet.</td></tr><?php endif; ?>
  </table>
</body>
</html>