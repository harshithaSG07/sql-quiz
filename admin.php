<?php
include "db.php";
$result = $conn->query("SELECT * FROM users ORDER BY score DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Results</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>All Quiz Results</h2>
    <table>
        <tr><th>ID</th><th>Username</th><th>Score</th></tr>
        <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['username']; ?></td>
                <td><?php echo $row['score']; ?></td>
            </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>