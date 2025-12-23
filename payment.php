<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$bookNames = [
"Thinking, Fast and Slow",
"The Power of Habit",
"Influence",
"Man's Search for Meaning",
"The Social Animal",
"The Interpretation of Dreams",
"The Psychology of Self-Esteem",
"Flow",
"The Happiness Hypothesis",
"The Evolution of Cooperation"
];

$bookIndex = $_GET['book'] ?? 0;
$bookName = $bookNames[$bookIndex];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $upi = trim($_POST['upi']);

    // 🔐 UPI validation (must contain @)
    if (strpos($upi, '@') === false) {

        pg_query_params(
            $conn,
            "INSERT INTO payments (user_id, book_name, upi_id, status)
             VALUES ($1, $2, $3, 'FAILED')",
            [$_SESSION['user_id'], $bookName, $upi]
        );

        header("Location: failed.php");
        exit;
    } else {

        pg_query_params(
            $conn,
            "INSERT INTO payments (user_id, book_name, upi_id, status)
             VALUES ($1, $2, $3, 'SUCCESS')",
            [$_SESSION['user_id'], $bookName, $upi]
        );

        header("Location: success.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>UPI Payment</title>
<style>
body { font-family: Arial; background:#f4f4f4; }
.box {
    background:#fff;
    width:400px;
    margin:100px auto;
    padding:20px;
    border-radius:6px;
}
.btn {
    background:#007bff;
    color:#fff;
    padding:8px 15px;
    border:none;
}
</style>
</head>

<body>
<div class="box">
<h2>💳 UPI Payment</h2>
<p><strong>Book:</strong> <?= htmlspecialchars($bookName) ?></p>

<form method="POST">
    Enter UPI ID:<br><br>
    <input type="text" name="upi" placeholder="xxx@ybl" required><br><br>
    <input class="btn" type="submit" value="Pay">
</form>
</div>
</body>
</html>
