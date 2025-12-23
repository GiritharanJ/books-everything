<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $mobile   = $_POST['mobile'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO app_users (username, email, mobile, password)
              VALUES ($1, $2, $3, $4)";

    $result = pg_query_params($conn, $query,
        [$username, $email, $mobile, $password]
    );

    if ($result) {
        header("Location: login.php");
        exit;
    } else {
        echo "❌ User already exists or invalid data";
    }
}
?>

<h2>Register – Books Everything</h2>

<form method="POST">
Username:<br>
<input type="text" name="username" required><br><br>

Email (Gmail):<br>
<input type="email" name="email" required><br><br>

Mobile Number:<br>
<input type="text" name="mobile" pattern="[0-9]{10}" required><br><br>

Password:<br>
<input type="password" name="password" required><br><br>

<input type="submit" value="Register">
</form>

<p><a href="index.php">Back to Home</a></p>
