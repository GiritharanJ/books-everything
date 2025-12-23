<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Books Everything</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
        }

        .logo-title {
            display: flex;
            align-items: center;
        }

        .logo-title img {
            margin-right: 50px;
        }

        .social-icons a img {
            width: 28px;
            margin-left: 30px;
        }

        nav {
            padding: 10px 20px;
        }
    </style>
</head>

<body>

<header>
    <!-- LEFT: Logo + Title -->
    <div class="logo-title">
        <img src="assets/logo.png" alt="Logo" height="60">
        <h1>Books Everything</h1>
    </div>

    <!-- RIGHT: Social Media Icons -->
    <div class="social-icons">
        <a href="https://www.facebook.com/bookseverything" target="_blank">
            <img src="assets/facebook.png" alt="Facebook">
        </a>

        <a href="https://www.instagram.com/bookseverything3/" target="_blank">
            <img src="assets/instagram.png" alt="Instagram">
        </a>

        <a href="https://bookseverything.quora.com/" target="_blank">
            <img src="assets/Quora.png" alt="Quora">
        </a>

        <a href="https://www.youtube.com/@bookseverything" target="_blank">
            <img src="assets/youtube.png" alt="YouTube">
        </a>
    </div>
</header>

<!-- Banner -->
<img src="assets/Banner.png" width="100%" height="350">

<!-- Navigation -->
<nav>
    <a href="index.php">Home</a> |
    <a href="login.php">Login</a> |
    <a href="register.php">Register</a>
</nav>

<hr>

<h2>Welcome to Books Everything</h2>
<p>
We publish high-quality books across technology, fiction, education, motivational story, inspiration people stories.
</p>

</body>
</html>
