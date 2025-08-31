
<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>SQL Quiz - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Welcome to SQL Basics Quiz</h2>
    <form action="quiz.php" method="post">
        <input type="text" name="username" placeholder="Enter your name" required>
        <button type="submit">Start Quiz</button>
    </form>
</div>
</body>
</html>