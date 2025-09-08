<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include "database.php";

// Check if form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $category = $_POST['category'] ?? '';
    
    // Check if image uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $image = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];
        $target = "uploads/" . basename($image);

        if (move_uploaded_file($tmpName, $target)) {
            // Prepare and insert
            $sql = "INSERT INTO posts (title, content, category, image) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            
            if (!$stmt) {
                die("SQL error: " . $conn->error);
            }

            $stmt->bind_param("ssss", $title, $content, $category, $image);
            if ($stmt->execute()) {
                header("Location: index.php");
                exit;
            } else {
                echo "Error inserting: " . $stmt->error;
            }
        } else {
            echo "Failed to upload image.";
        }
    } else {
        echo "Image upload error: " . $_FILES['image']['error'];
    }
} else {
    echo "No form submitted.";
}
?>
