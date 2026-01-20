<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['adname'];
    $password = $_POST['pass'];

    $user = 'root';
    $pass = '';
    $db = 'fleet';

    $con = new mysqli('localhost', $user, $pass, $db);
    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

    $result = mysqli_query($con, "SELECT * FROM user WHERE user_id='" . $user_id . "' AND password='" . $password . "'");
    $records = mysqli_num_rows($result);

    if ($records == 0) {
        echo '<script type="text/javascript">alert("Wrong User ID or Password");window.location=\'adminlogin.html\';</script>';
    } else {
        // Successful login, redirect to dashboard.html
        header('Location: dashboard.html');
        exit();
    }

    mysqli_close($con);
}
?>
