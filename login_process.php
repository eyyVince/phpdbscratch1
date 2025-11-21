<?php
$host = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "db_user";

$con = mysqli_connect($host, $username, $password, $dbname);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

session_start();

if (isset($_POST['username']) && isset($_POST['password'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['username'];
            header("Location: welcome.php");
            exit();
        } else {
            echo "Incorrect password!";
        }

    } else {
        echo "Username not found!";
    }
}

mysqli_close($con);
?>
