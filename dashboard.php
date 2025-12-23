<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard – Books Everything</title>

<style>
body {
    font-family: Arial;
    background: #f4f6f8;
    margin: 0;
}
.header {
    background: #4b0082;
    color: white;
    padding: 15px;
}
.container {
    padding: 20px;
}
.book {
    background: white;
    padding: 15px;
    margin-bottom: 15px;
    border-radius: 6px;
}
.book h3 {
    margin: 0;
}
.buy-btn {
    background: #28a745;
    color: white;
    padding: 8px 15px;
    text-decoration: none;
    border-radius: 4px;
}
.buy-btn:hover {
    background: #218838;
}
.logout {
    float: right;
    color: white;
}
</style>
</head>

<body>

<div class="header">
    Welcome, <?= htmlspecialchars($_SESSION['username']) ?>
    <a class="logout" href="logout.php">Logout</a>
</div>

<div class="container">
<h2>📚 Psychology Books Collection</h2>

<?php
$books = [
["Thinking, Fast and Slow","Daniel Kahneman",2011,"Explores two systems of thinking: fast intuitive and slow analytical."],
["The Power of Habit","Charles Duhigg",2012,"How habits shape our lives and how to change them."],
["Influence","Robert Cialdini",1984,"Psychology behind persuasion and influence."],
["Man's Search for Meaning","Viktor E. Frankl",1946,"Finding meaning through suffering."],
["The Social Animal","David Brooks",2011,"Explores human behavior and social psychology."],
["The Interpretation of Dreams","Sigmund Freud",1899,"Foundation of psychoanalysis."],
["The Psychology of Self-Esteem","Nathaniel Branden",1969,"Importance of self-esteem in life."],
["Flow","Mihaly Csikszentmihalyi",1990,"Optimal experience and happiness."],
["The Happiness Hypothesis","Jonathan Haidt",2006,"Ancient wisdom meets modern psychology."],
["The Evolution of Cooperation","Robert Axelrod",1984,"Why cooperation evolves."]
];

foreach ($books as $index => $b) {
    echo "
    <div class='book'>
        <h3>$b[0]</h3>
        <p><strong>Author:</strong> $b[1]</p>
        <p><strong>Published:</strong> $b[2]</p>
        <p>$b[3]</p>
        <a class='buy-btn' href='payment.php?book=$index'>Buy</a>
    </div>";
}
?>

</div>
</body>
</html>
