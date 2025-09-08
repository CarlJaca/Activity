<?php
session_start();

if (isset($_POST['submit'])) {
    require('config.php');

    // Get the submitted username and password
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Check for empty fields
    if (empty($username) || empty($password)) {
        header("Location: index.php?error=emptyfields");
        exit();
    }

    // Prepare SQL to fetch the user by username
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_stmt_init($conn);

    if (!mysqli_stmt_prepare($stmt, $sql)) {
        header("Location: index.php?error=sqlerror");
        exit();
    }

    // Bind parameter and execute
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // If user found
    if ($row = mysqli_fetch_assoc($result)) {
        // Verify the password
        if (!password_verify($password, $row['password'])) {
            header("Location: index.php?error=wrongpass");
            exit();
        } else {
            // ✅ Password correct — set session variables
            $_SESSION['sessionId'] = $row['id'];
            $_SESSION['sessionUsername'] = $row['username'];
            $_SESSION['sessionEmail'] = isset($row['email']) ? $row['email'] : 'none';

            // ✅ Store plain success message (not HTML)
            $_SESSION['success'] = "🎉 You have been logged in successfully!";

            // ✅ Redirect to dashboard (correct path)
            header("Location: dashboard/index.php");
            exit();
        }
    } else {
        // No user found
        header("Location: index.php?error=nouser");
        exit();
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
} else {
    // If user tries to access this file directly
    header("Location: index.php?error=accessforbidden");
    exit();
}
