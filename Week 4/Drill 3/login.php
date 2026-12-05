<?php
$message = "";
$sql = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Connect to the database
    $pdo = new PDO("mysql:host=localhost;dbname=workout;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Get what the user typed
    $email    = $_POST["email"];
    $password = $_POST["password"];

 // THE FIX: placeholders instead of gluing text into the SQL
$sql = "SELECT * FROM demo_users WHERE Email = :email AND Password = :password";

$stmt = $pdo->prepare($sql);                                // 1. send the query
$stmt->execute(['email' => $email, 'password' => $password]); // 2. send the data separately
$result = $stmt->fetch();                                   // 3. get the row (or false)

    // 5. If a row came back, the login "worked"
    if ($result) {
        $message = "Logged in";
    } else {
        $message = "Invalid login";
    }
}
?>

<h2>Login</h2>

<form method="POST">
    Email: <input type="text" name="email"><br><br>
    Password: <input type="text" name="password"><br><br>
    <button type="submit">Login</button>
</form>

<h3><?php echo $message; ?></h3>
<p>Query that ran: <code><?php echo $sql; ?></code></p>