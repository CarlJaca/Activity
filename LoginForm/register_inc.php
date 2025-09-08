<?php
// Start session
session_start();

if (isset($_POST['submit'])) {
    require('config.php'); // Your DB connection

    // Get form input
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate input
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        header("Location: register.php?error=emptyfields");
        exit();
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: register.php?error=invalidemail");
        exit();
    } elseif (!preg_match("/^[a-zA-Z0-9_]+$/", $username)) {
        header("Location: register.php?error=invalidusername");
        exit();
    } elseif ($password !== $confirm_password) {
        header("Location: register.php?error=passwordmismatch");
        exit();
    } else {
        // Check if username or email already exists
        $checkSql = "SELECT username FROM users WHERE username = ? OR email = ?";
        $checkStmt = mysqli_stmt_init($conn);

        if (!mysqli_stmt_prepare($checkStmt, $checkSql)) {
            header("Location: register.php?error=sqlerror1");
            exit();
        }

        mysqli_stmt_bind_param($checkStmt, "ss", $username, $email);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);

        if (mysqli_stmt_num_rows($checkStmt) > 0) {
            header("Location: register.php?error=usernametaken");
            exit();
        } else {
            // Insert new user
            $insertSql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $insertStmt = mysqli_stmt_init($conn);

            if (!mysqli_stmt_prepare($insertStmt, $insertSql)) {
                header("Location: register.php?error=sqlerror2");
                exit();
            }

            $hashedPass = password_hash($password, PASSWORD_DEFAULT);
            mysqli_stmt_bind_param($insertStmt, "sss", $username, $email, $hashedPass);
            mysqli_stmt_execute($insertStmt);

            // Optionally set a success message in session
            $_SESSION['success'] = "<div class='alert alert-success'>✅ Registration successful! Please log in.</div>";

            // Redirect to login
            header("Location: register.php?success=registered");
// OR: header("Location: index.php?success=registered");
exit();
        }

        mysqli_stmt_close($checkStmt);
    }

    mysqli_close($conn);
} else {
    header("Location: register.php");
    exit();
}
