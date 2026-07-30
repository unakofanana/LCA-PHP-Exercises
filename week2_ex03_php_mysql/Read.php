<?php
require_once 'db_connect.php';

$sql = "SELECT * FROM employees";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Read Employees</title>
</head>
<body>
    <h2>All Employees (Read View)</h2>
    <ul>
        <?php while ($row = $result->fetch_assoc()): ?>
            <li>
                <strong><?= htmlspecialchars($row['name']) ?></strong> - 
                <?= htmlspecialchars($row['email']) ?> 
                (<?= htmlspecialchars($row['department']) ?>)
            </li>
        <?php endwhile; ?>
    </ul>
    <a href="index.php">Back to Index</a>
</body>
</html>