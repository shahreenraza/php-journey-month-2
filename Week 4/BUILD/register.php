<?php
require 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
       $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? '';
    if ($name === '' || $email === '' || $password === '') {
        $error = 'All fields are required.';
    } elseif (!in_array($role, ['admin', 'staff'])) {
        $error = 'Invalid role.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (Name, Email, Password_hash, Role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $hash, $role]);
            header('Location: login.php');
            exit;
               } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'Email already registered.';
            } else {
                $error = 'Something went wrong. Try again.';
            }
     }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
  <h2>Register</h2>
  <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post">
   <input class="form-control mb-2" type="text" name="name" placeholder="Name" required>
<input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
<input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
<select class="form-control mb-2" name="role">
  <option value="staff">Staff</option>
  <option value="admin">Admin</option>
</select>
    <button class="btn btn-primary">Register</button>
  </form>
</body>
</html>