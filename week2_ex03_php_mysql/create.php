<?php
require_once 'db_connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);

    if (!empty($name) && !empty($email) && !empty($department)) {
        $stmt = $conn->prepare("INSERT INTO employees (name, email, department) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $department);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Error adding record: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Employee</title>
</head>
<body>
    <h2>Add New Employee</h2>
    <?php if ($error): ?><p style="color:red;"><?= $error ?></p><?php endif; ?>

    <form action="create.php" method="POST">
        <p><label>Name: <br><input type="text" name="name" required></label></p>
        <p><label>Email: <br><input type="email" name="email" required></label></p>
        <p><label>Department: <br><input type="text" name="department" required></label></p>
        <p><button type="submit">Save Employee</button> | <a href="index.php">Cancel</a></p>
    </form>
</body>
</html>