<?php
require_once 'database.php';

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM employees WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: index.php?message=Employee deleted successfully");
} else {
    header("Location: index.php?message=Invalid delete request");
}
exit;
