<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["username"])) {
    $_SESSION["username"] = $_POST["username"];
}

// Fetch 5 questions
$sql = "SELECT * FROM questions ORDER BY RAND() LIMIT 5";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>SQL Quiz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>SQL Basics Quiz</h2>
    <form action="result.php" method="post">
        <?php
        $qno = 1;
        while($row = $result->fetch_assoc()) {
            echo "<div class='question'>";
            echo "<p>$qno. " . $row['question'] . "</p>";
            echo "<input type='radio' name='q".$row['id']."' value='1'> ".$row['option1']."<br>";
            echo "<input type='radio' name='q".$row['id']."' value='2'> ".$row['option2']."<br>";
            echo "<input type='radio' name='q".$row['id']."' value='3'> ".$row['option3']."<br>";
            echo "<input type='radio' name='q".$row['id']."' value='4'> ".$row['option4']."<br>";
            echo "</div>";
            $qno++;
        }
        ?>
        <button type="submit">Submit Answers</button>
    </form>
</div>
</body>
</html>