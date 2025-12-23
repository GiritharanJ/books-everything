<?php
$conn = pg_connect("host=localhost dbname=webapp user=webuser password=Learn123");
if (!$conn) {
    die("Database connection failed");
}
?>
