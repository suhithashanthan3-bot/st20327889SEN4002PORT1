<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $email = $_POST['email'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $check_sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("ss", $username, $email);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            $error = "Username or email is already taken.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_sql = "INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, 'customer')";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("sss", $username, $hashed_password, $email);

            if ($insert_stmt->execute()) {
                $success = "Registration successful! You can now log in.";
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Tourism Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4, #fad390, #6a89cc, #b8e994);
            background-size: 400% 400%;
            animation: gradientBG 10s ease infinite;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .register-box {
            background: rgba(120, 222, 250, 0.95);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(7, 1, 89, 0.3);
            text-align: center;
            width: 320px;
        }

        .register-box h2 {
            margin-bottom: 20px;
            color: #333;
        }
        
        .register-box input {
            width: calc(100% - 24px);
            padding: 12px;
            margin: 10px 0;
            border-radius: 10px;
            border: 1px solid #ccc;
            outline: none;
            font-size: 16px;
        }

        .register-box button {
            width: 100%;
            padding: 12px;
            background: #6a89cc;
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .register-box button:hover {
            background: #4a69bd;
        }

        .error-message {
            color: red;
            margin-top: -10px;
            margin-bottom: 10px;
        }

        .success-message {
            color: green;
            margin-top: -10px;
            margin-bottom: 10px;
        }
        
        .login-button {
            width: 100%;
            padding: 12px;
            background: transparent;
            border: 2px solid #6a89cc;
            border-radius: 10px;
            color: #6a89cc;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 15px;
        }
        
        .login-button:hover {
            background: #6a89cc;
            color: white;
        }
    </style>
</head>
<body>
    <div class="register-box">
        <h2>Register New Account</h2>
        <?php if (isset($error)): ?>
            <p class="error-message"><?php echo $error; ?></p>
        <?php endif; ?>
        <?php if (isset($success)): ?>
            <p class="success-message"><?php echo $success; ?></p>
        <?php endif; ?>
        <form method="post" action="register.php">
            <input type="text" id="username" name="username" placeholder="Choose a Username" required autocomplete="off">
            <input type="password" id="password" name="password" placeholder="Enter Password" required>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
            <input type="email" id="email" name="email" placeholder="Enter Email" required autocomplete="off">
            <button type="submit">Register</button>
        </form>
        <button class="login-button" onclick="location.href='login.php'">Already have an account? Login here</button>
    </div>
</body>
</html>