<?php
$conn = new mysqli("localhost", "root", "", "employees");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SHOW TABLES LIKE 'employees'");
if ($result && $result->num_rows > 0) {
    echo "Table 'employees' exists ✅";
} else {
    echo "Table 'employees' does NOT exist ❌";
}
?>
