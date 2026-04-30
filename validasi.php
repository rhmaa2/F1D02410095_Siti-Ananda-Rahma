<?php
session_start();
include "dbms.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password'");

if (mysqli_num_rows($query) > 0) {
    $_SESSION['username'] = $username;
    header("Location: index.php");
} else {
    echo "Login gagal!";
}
?>