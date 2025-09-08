<?php
session_start();

// Initialize error variables
$errorClass = "";
$errorMsg = "";

// Check for error messages in URL
if (isset($_GET['error'])) {
    if ($_GET['error'] == "wrongpass") {
        $errorClass = "input-error";
        $errorMsg = "❌ Incorrect password!";
    } elseif ($_GET['error'] == "nouser") {
        $errorClass = "input-error";
        $errorMsg = "🙅 No user found with that username!";
    } elseif ($_GET['error'] == "emptyfields") {
        $errorClass = "input-error";
        $errorMsg = "⚠️ Please fill in all fields!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LOGIN FORM</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #a1c4fd, #c2e9fb);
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
            max-width: 400px;
        }

        header {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 25px;
            text-align: center;
            color: #333;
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
        .field input[type="password"],
        .field input[type="email"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .field input:focus {
            border-color: #4facfe;
        }

        .field.button input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: #4facfe;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .field.button input[type="submit"]:hover {
            background: #00f2fe;
        }

        .input-error {
            border: 2px solid red !important;
            background-color: #ffe5e5;
        }

        .error-message {
            color: red;
            font-size: 14px;
            text-align: center;
            margin-top: -10px;
            margin-bottom: 15px;
        }

        p {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        p a {
            font-weight: bold;
            color: #4facfe;
            text-decoration: none;
        }

        p a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <section class="form sign up">
            <header>🔐 Login</header>
            <form method="post" action="login_inc.php"> 

                <div class="field input">
                    <label>Enter username</label>
                    <input type="text" name="username" placeholder="👤 Username" class="<?php echo $errorClass; ?>">
                </div>

                <div class="field input">
                    <label>Enter email</label>
                    <input type="email" name="email" placeholder="📧 Email (optional)">
                </div>

                <div class="field input">
                    <label>Enter password</label>
                    <input type="password" name="password" placeholder="🔒 Password" class="<?php echo $errorClass; ?>">
                </div>

                <?php
                if (!empty($errorMsg)) {
                    echo "<p class='error-message'>$errorMsg</p>";
                }
                ?>

                <div class="field button">
                    <input type="submit" name="submit" value="🚀 LOGIN">
                </div>
            </form>
            
            <!-- Corrected navigation links -->
            <p>Don't have an account? <a href="register.php">Register here</a></p>

        </section>
    </div>
</body>
</html>
