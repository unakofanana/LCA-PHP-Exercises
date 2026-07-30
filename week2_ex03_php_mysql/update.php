<?php
require_once 'db_connect.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit();
}

// Fetch current employee data
$stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$employee = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$employee) {
    header("Location: index.php");
    exit();
}

// Handle Form Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);

    $update_stmt = $conn->prepare("UPDATE employees SET name = ?, email = ?, department = ? WHERE id = ?");
    $update_stmt->bind_param("sssi", $name, $email, $department, $id);

    if ($update_stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error updating record: " . $update_stmt->error;
    }
    $update_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Employee</title>
</head>
<body>
    <h2>Edit Employee</h2>

    <form action="update.php?id=<?= $id ?>" method="POST">
        <p><label>Name: <br><input type="text" name="name" value="<?= htmlspecialchars($employee['name']) ?>" required></label></p>
        <p><label>Email: <br><input type="email" name="email" value="<?= htmlspecialchars($employee['email']) ?>" required></label></p>
        <p><label>Department: <br><input type="text" name="department" value="<?= htmlspecialchars($employee['department']) ?>" required></label></p>
        <p><button type="submit">Update Employee</button> | <a href="index.php">Cancel</a></p>
    </form>
</body>
</html>