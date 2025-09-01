<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Tourism Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4, #fad390, #6a89cc, #b8e994);
            background-size: 400% 400%;
            animation: gradientBG 10s ease infinite;
            color: #333;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .dashboard-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 80%;
            max-width: 600px;
            margin: auto; /* Center the container */
            margin-top: 50px;
            margin-bottom: 50px;
        }

        h1 {
            color: #6a89cc;
            margin-bottom: 20px;
        }

        .menu-buttons button, .menu-buttons a {
            background-color: #6a89cc;
            color: white;
            border: none;
            padding: 15px 30px;
            margin: 10px;
            border-radius: 10px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .menu-buttons button:hover, .menu-buttons a:hover {
            background-color: #4a69bd;
        }

        #admin-menu {
            display: none;
        }
        
        /* New Footer Styles */
        .site-footer {
            background-color: #2c3e50;
            color: #ecf0f1;
            padding: 30px 0;
            text-align: center;
            width: 100%;
            margin-top: auto; /* Pushes the footer to the bottom */
        }
        .footer-logo {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        .footer-logo h3 {
            margin: 0;
            font-size: 24px;
        }
        .tagline {
            font-size: 14px;
            margin-bottom: 20px;
        }
        .social-links {
            margin-bottom: 20px;
        }
        .social-links a {
            color: #ecf0f1;
            font-size: 20px;
            margin: 0 10px;
            transition: color 0.3s;
        }
        .social-links a:hover {
            color: #3498db;
        }
        .footer-bottom-text {
            font-size: 12px;
            color: #bdc3c7;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>! 👋</h1>
        <div class="menu-buttons">
            <?php if ($_SESSION['role'] == 'admin'): ?>
                <a href="admin.php">Manage Tours (Admin) </a>
            <?php endif; ?>
            <a href="booking.php">View and Book Tours </a>
            <a href="logout.php">Log Out </a>
        </div>
    </div>

    <footer class="site-footer">
        <div class="footer-logo">
            <h3>SS Tourism Management 🗺️</h3>
        </div>
        <p class="tagline">Explore the world with us, one destination at a time. 🌍</p>
        <div class="social-links">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
        </div>
        <p class="footer-bottom-text">&copy; 2025 SS Tourism Management. All rights reserved. ✅</p>
    </footer>

</body>
</html>