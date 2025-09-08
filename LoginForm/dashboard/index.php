<?php
session_start();

// 🔒 Block access if user is not logged in
if (!isset($_SESSION['sessionUsername'])) {
    header("Location: ../index.php?error=unauthorized");
    exit();
}

// ✅ Get user session data
$username = $_SESSION['sessionUsername'];
$email = $_SESSION['sessionEmail'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #fbc2eb, #a6c1ee);
            margin: 0;
            padding: 0;
            display: flex;
            height: 100vh;
            justify-content: center;
            align-items: center;
        }

        .dashboard-container {
            background: #ffffff;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 15px 25px rgba(0,0,0,0.1);
            text-align: center;
            width: 100%;
            max-width: 500px;
        }

        h1 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
        }

        p {
            font-size: 16px;
            color: #555;
            margin-bottom: 20px;
        }

        .logout-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 12px 25px;
            background: #a770ef;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #f8ceec;
            color: #000;
        }

        .alert-success {
            background-color: #e0ffe5;
            color: #006600;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #00cc66;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="dashboard-container">
        <!-- 🎉 Success message if available -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert-success">
                <?php echo $_SESSION['success']; ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <h1>🎉 Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
        <p>Your email: <strong><?php echo htmlspecialchars($email); ?></strong></p>

        <a href="../logout.php" class="logout-btn">🚪 Logout</a>
    </div>

</body>
</html>
