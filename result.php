<?php
session_start();
include "db.php";

$username = $_SESSION["username"];
$score = 0;

foreach ($_POST as $qid => $ans) {
    $id = substr($qid, 1);
    $res = $conn->query("SELECT answer FROM questions WHERE id=$id");
    $row = $res->fetch_assoc();
    if ($row['answer'] == $ans) {
        $score++;
    }
}

// Save score
$conn->query("INSERT INTO users (username, score) VALUES ('$username', $score)");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Quiz Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Quiz Completed</h2>
    <p>Hello <b><?php echo $username; ?></b>, your score is <b><?php echo $score; ?></b> out of 5.</p>
    <a href="index.php">Try Again</a>
</div>
</body>
</html>