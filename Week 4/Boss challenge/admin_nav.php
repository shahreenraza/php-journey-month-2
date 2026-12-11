
<nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container">
    <span class="navbar-brand">Bookings</span>
    <div class="d-flex align-items-center gap-2 text-white">
      <a class="btn btn-sm btn-outline-light" href="bookings.php">Bookings</a>
      <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
        <a class="btn btn-sm btn-outline-light" href="dashboard.php">Dashboard</a>
      <?php endif; ?>
      <span><?= htmlspecialchars($_SESSION['name'] ?? '') ?> (<?= htmlspecialchars($_SESSION['role'] ?? '') ?>)</span>
      <a class="btn btn-sm btn-outline-secondary" href="logout.php">Logout</a>
    </div>
  </div>
</nav>
