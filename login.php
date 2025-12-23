<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login    = $_POST['login']; // username or email
    $password = $_POST['password'];

    $query = "SELECT * FROM app_users
              WHERE username = $1 OR email = $1";
    $result = pg_query_params($conn, $query, [$login]);
    $user = pg_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        echo "❌ Invalid login credentials";
    }
}
?>

<h2>Login – Books Everything</h2>

<form method="POST">
Username or Email:<br>
<input type="text" name="login" required><br><br>

Password:<br>
<input type="password" name="password" required><br><br>

<input type="submit" value="Login">
</form>

<p><a href="index.php">Back to Home</a></p>
