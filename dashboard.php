<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>

<h2>Welcome to your Dashboard, <?php echo $_SESSION['username']; ?>!</h2>

<button onclick="window.location.href='logout.php'">Logout</button>

</body>
</html>
