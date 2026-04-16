<?php
session_start();

if (!isset($_SESSION{'user'})) {
    header("Location: imdex.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION['user']; ?>!</h2>
    <a href="logout.php">Logout</a>

    <a href="add.php"> Add Student</a>
</body>
</html>