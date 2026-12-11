
<?php
/** @var bool $isAdmin */
require 'auth.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT b.*, s.Name AS Service, s.Price, br.Name AS Branch, u.Name AS Mechanic
                       FROM bookings b
                       JOIN services s  ON s.Service_id = b.Service_id
                       JOIN branches br ON br.Branch_id = b.Branch_id
                       LEFT JOIN users u ON u.User_id = b.assigned_to
                       WHERE b.Booking_id = ?");
$stmt->execute([$id]);
$bk = $stmt->fetch();

// not found, or a mechanic opening someone else's booking
if (!$bk || (!$isAdmin && $bk['assigned_to'] != $_SESSION['user_id'])) {
    die('Booking not found.');
}

// the allowed steps (workflow)
$flow = [
    'Pending'     => ['Confirmed', 'Cancelled'],
    'Confirmed'   => ['In Progress', 'Cancelled'],
    'In Progress' => ['Done'],
    'Done'        => [],
    'Cancelled'   => [],
];
$canDo  = $isAdmin ? ['Confirmed', 'In Progress', 'Done', 'Cancelled'] : ['In Progress', 'Done'];
$next   = array_values(array_intersect($flow[$bk['Status']], $canDo));
$locked = in_array($bk['Status'], ['Done', 'Cancelled'], true);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'status') {
        $new = $_POST['status'] ?? '';
        if (!in_array($new, $next, true)) {
            $error = 'That status change is not allowed.';
        } else {
            try {
                $pdo->beginTransaction();

                // the "AND Status = ?" stops two people changing it at the same moment
                $stmt = $pdo->prepare("UPDATE bookings SET Status = ? WHERE Booking_id = ? AND Status = ?");
                $stmt->execute([$new, $id, $bk['Status']]);

                if ($stmt->rowCount() === 1) {
                    $stmt = $pdo->prepare("INSERT INTO status_log (Booking_id, changed_by, old_status, new_status)
                                           VALUES (?, ?, ?, ?)");
                    $stmt->execute([$id, $_SESSION['user_id'], $bk['Status'], $new]);
                    $pdo->commit();
                    header("Location: booking.php?id=$id&saved=1");
                    exit;
                }
                $pdo->rollBack();
                $error = 'Someone else changed this booking. Please reload.';
            } catch (PDOException $e) {
                if ($pdo->inTransaction()) { $pdo->rollBack(); }
                $error = 'Could not update the status.';
            }
        }
    } elseif ($action === 'assign' && $isAdmin && !$locked) {
        $mech = ($_POST['mechanic'] ?? '') === '' ? null : (int)$_POST['mechanic'];
        $ok = true;
        if ($mech !== null) {
            // must be a mechanic of THIS booking's branch
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE User_id = ? AND Role = 'mechanic' AND Branch_id = ?");
            $stmt->execute([$mech, $bk['Branch_id']]);
            $ok = (bool)$stmt->fetchColumn();
        }
        if ($ok) {
            $stmt = $pdo->prepare("UPDATE bookings SET assigned_to = ? WHERE Booking_id = ?");
            $stmt->execute([$mech, $id]);
            header("Location: booking.php?id=$id&saved=1");
            exit;
        }
        $error = 'Choose a mechanic from this branch.';
    }
}

// mechanics of this booking's branch (for the dropdown)
$stmt = $pdo->prepare("SELECT User_id, Name FROM users WHERE Role = 'mechanic' AND Branch_id = ? ORDER BY Name");
$stmt->execute([$bk['Branch_id']]);
$mechanics = $stmt->fetchAll();

// history
$stmt = $pdo->prepare("SELECT l.old_status, l.new_status, l.changed_at, u.Name
                       FROM status_log l JOIN users u ON u.User_id = l.changed_by
                       WHERE l.Booking_id = ? ORDER BY l.changed_at DESC, l.log_id DESC");
$stmt->execute([$id]);
$history = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Booking #<?= (int)$bk['Booking_id'] ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php require 'admin_nav.php'; ?>
<div class="container" style="max-width: 760px;">
  <a href="bookings.php">&larr; Back to list</a>
  <h3 class="mt-3">Booking #<?= (int)$bk['Booking_id'] ?></h3>

  <?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Saved.</div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

  <p>
    <b>Customer:</b> <?= htmlspecialchars($bk['Customer_name']) ?><br>
    <b>Phone:</b> <?= htmlspecialchars($bk['Phone']) ?><br>
    <b>Email:</b> <?= htmlspecialchars($bk['Email'] ?? '') ?><br>
    <b>Car:</b> <?= htmlspecialchars($bk['Car_model'] ?? '') ?><br>
    <b>Service:</b> <?= htmlspecialchars($bk['Service']) ?> (₹<?= number_format($bk['Price'], 2) ?>)<br>
    <b>Branch:</b> <?= htmlspecialchars($bk['Branch']) ?><br>
    <b>When:</b> <?= htmlspecialchars($bk['Booking_date']) ?> at <?= htmlspecialchars(substr($bk['Slot'], 0, 5)) ?><br>
    <b>Mechanic:</b> <?= $bk['Mechanic'] ? htmlspecialchars($bk['Mechanic']) : 'Unassigned' ?><br>
    <b>Status:</b> <?= htmlspecialchars($bk['Status']) ?>
  </p>

  <?php if ($isAdmin && !$locked): ?>
    <form method="post" class="mb-4">
      <input type="hidden" name="action" value="assign">
      <label class="form-label">Assign mechanic (<?= htmlspecialchars($bk['Branch']) ?>)</label>
      <div class="input-group">
        <select class="form-select" name="mechanic">
          <option value="">Unassigned</option>
          <?php foreach ($mechanics as $m): ?>
            <option value="<?= (int)$m['User_id'] ?>" <?= $bk['assigned_to'] == $m['User_id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($m['Name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <button class="btn btn-primary">Assign</button>
      </div>
    </form>
  <?php endif; ?>

  <?php if ($next): ?>
    <form method="post" class="mb-4">
      <input type="hidden" name="action" value="status">
      <label class="form-label">Move to</label>
      <div class="input-group">
        <select class="form-select" name="status">
          <?php foreach ($next as $n): ?>
            <option><?= htmlspecialchars($n) ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn btn-success">Update status</button>
      </div>
    </form>
  <?php else: ?>
    <p class="text-muted">No further status changes are available for you.</p>
  <?php endif; ?>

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
</div>
</body>
</html>