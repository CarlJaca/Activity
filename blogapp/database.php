<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "blogapp";  // <--- Changed from blog_system to blogapp

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
