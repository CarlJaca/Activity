<?php
$host = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "login_system";

$conn = mysqli_connect($host, $dbUser, $dbPass, $dbName, );

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
