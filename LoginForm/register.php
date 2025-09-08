<?php
// Handle feedback from register_inc.php
$alert = "";

if (isset($_GET['error'])) 
    switch ($_GET['error']) {
        case "emptyfields":
            $alert = "⚠️ Please fill in all fields!";
            break;
        case "invalidusername":
            $alert = "❌ Invalid username! Only letters, numbers, and underscores are allowed.";
            break;
        case "passwordmismatch":
            $alert = "🔁 Passwords do not match!";
            break;
        case "usernametaken":
            $alert = "🙅 Username is already taken!";
            break;
        case "sqlerror1":
        case "sqlerror2":
            $alert = "💥 Database error. Please try again later.";
            break;
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTER</title>
    <link rel="stylesheet" href="dist/css/bootstrap.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #fbc2eb, #a6c1ee);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .wrapper {
            background: #ffffff;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 15px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
        }
        header {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 25px;
            text-align: center;
            color: #333;
        }
        .alert-message {
            font-size: 14px;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        .alert-error {
            background-color: #ffe5e5;
            color: #cc0000;
            border: 1px solid #cc0000;
        }
        .alert-success {
            background-color: #e0ffe5;
            color: #006600;
            border: 1px solid #00cc66;
        }
        .field {
            margin-bottom: 20px;
        }
        .field label {
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }
        .field input[type="text"],
        .field input[type="email"],
        .field input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.3s ease;
        }
        .field input:focus {
            border-color: #a6c1ee;
        }
        .field.button input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: #a770ef;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .field.button input[type="submit"]:hover {
            background: #f8ceec;
            color: #000;
        }
        p {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }
        p a {
            font-weight: bold;
            color: #a770ef;
            text-decoration: none;
        }
        p a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <section class="form sign-up">
            <header>📝 Registration Form</header>

            <?php if ($alert): ?>
                <div class="alert-message <?php echo (isset($_GET['success'])) ? 'alert-success' : 'alert-error'; ?>">
                    <?php echo $alert; ?>
                </div>
            <?php endif; ?>

            <form action="register_inc.php" method="post">
                <div class="field input">
                    <label for="username">Enter username</label>
                    <input type="text" id="username" name="username" placeholder="👤 Username" required>
                </div>
                <div class="field input">
                    <label for="email">Enter email</label>
                    <input type="email" id="email" name="email" placeholder="📧 Email" required>
                </div>
                <div class="field input">
                    <label for="password">Enter password</label>
                    <input type="password" id="password" name="password" placeholder="🔒 Password" required>
                </div>
                <div class="field input">
                    <label for="confirm_password">Confirm password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="🔁 Confirm Password" required>
                </div>
                <div class="field button">
                    <input type="submit" name="submit" value="🎉 REGISTER">
                </div>
            </form>

            <p>Already have an account? <a href="login.php">Login here</a></p>

            <?php
            if (isset($_SESSION['success'])) {
                echo "<div class='alert-success'>{$_SESSION['success']}</div>";
                unset($_SESSION['success']); // Clear after showing once
            }
            ?>
        </section>
    </div>
</body>
</html>
