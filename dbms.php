<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "skintep";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Login Gagal: " . mysqli_connect_error());
}
?>