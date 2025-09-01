<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


session_start();


require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle the form submission for adding a new tour
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_tour'])) {
    
    // Check if all required fields are set and not empty
    if (
        isset($_POST['country']) && !empty($_POST['country']) &&
        isset($_POST['destination']) && !empty($_POST['destination']) &&
        isset($_POST['description']) && !empty($_POST['description']) &&
        isset($_POST['family_price']) &&
        isset($_POST['couple_price']) &&
        isset($_POST['friends_price']) &&
        isset($_POST['solo_price']) &&
        isset($_POST['image_url']) && !empty($_POST['image_url']) &&
        isset($_POST['hotel_name']) && !empty($_POST['hotel_name']) &&
        isset($_POST['hotel_photo_url']) && !empty($_POST['hotel_photo_url']) &&
        isset($_POST['hotel_features']) && !empty($_POST['hotel_features'])
    ) {
        $country = $_POST['country'];
        $destination = $_POST['destination'];
        $description = $_POST['description'];
        $family_price = $_POST['family_price'];
        $couple_price = $_POST['couple_price'];
        $friends_price = $_POST['friends_price'];
        $solo_price = $_POST['solo_price'];
        $image_url = $_POST['image_url'];
        $hotel_name = $_POST['hotel_name'];
        $hotel_photo_url = $_POST['hotel_photo_url'];
        $hotel_features = $_POST['hotel_features'];

        // Prepare and execute the SQL query to insert the new tour
        $sql = "INSERT INTO tours (country, destination, description, family_price, couple_price, friends_price, solo_price, image_url, hotel_name, hotel_photo_url, hotel_features) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssddddssss", $country, $destination, $description, $family_price, $couple_price, $friends_price, $solo_price, $image_url, $hotel_name, $hotel_photo_url, $hotel_features);
        
        if ($stmt->execute()) {
            $_SESSION['tour_added'] = "Tour successfully added!";
        } else {
            $_SESSION['tour_error'] = "Failed to add tour. MySQL Error: " . $conn->error;
        }
    } else {
        $_SESSION['tour_error'] = "Please fill in all the required fields.";
    }
    
    // Redirect to the same page to prevent form resubmission on refresh
    header("Location: admin.php");
    exit();
}

// Handle the request to delete a tour
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM tours WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin.php");
    exit();
}

// Fetch all tours from the database to display them
$sql = "SELECT * FROM tours";
$result = $conn->query($sql);
$tours = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $tours[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Tours</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4, #fad390, #6a89cc, #b8e994);
            background-size: 400% 400%;
            animation: gradientBG 10s ease infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .admin-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 90%;
            max-width: 700px;
        }

        h2 {
            text-align: center;
            color: #6a89cc;
            margin-bottom: 20px;
        }

        .tour-form div {
            margin-bottom: 10px;
        }

        .tour-form input, .tour-form select, .tour-form textarea {
            width: calc(100% - 20px);
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        
        .tour-form textarea {
            height: 80px;
        }

        .tour-form button {
            background-color: #6a89cc;
            color: white;
            border: none;
            padding: 12px 20px;
            margin-top: 15px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s;
        }

        .tour-form button:hover {
            background-color: #4a69bd;
        }

        #tours-list {
            margin-top: 30px;
            border-top: 2px solid #ccc;
            padding-top: 20px;
        }
        
        .tour-item {
            display: flex;
            align-items: center;
            background: #e6f0ff;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 10px;
            position: relative;
        }

        .tour-item img {
            width: 100px;
            height: 100px;
            object-fit: contain; 
            border-radius: 8px;
            margin-right: 20px;
        }

        .tour-details {
            flex-grow: 1;
        }

        .tour-details h3 {
            margin: 0;
            color: #333;
        }

        .delete-button {
            background-color: #ff6347;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        
        .delete-button:hover {
            background-color: #e5533d;
        }

        .back-button {
            background-color: #6c757d;
            color: white;
            border: none;
            padding: 12px 20px;
            margin-top: 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        
        .back-button:hover {
            background-color: #5a6268;
        }
        
        .success-message {
            color: green;
            text-align: center;
            font-weight: bold;
        }
        .error-message {
            color: red;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php 
        // Display the success message if it exists in the session
        if (isset($_SESSION['tour_added'])) {
            echo '<p class="success-message">' . $_SESSION['tour_added'] . '</p>';
            unset($_SESSION['tour_added']); // Unset it to prevent it from showing on refresh
        }
        // Display the error message if it exists in the session
        if (isset($_SESSION['tour_error'])) {
            echo '<p class="error-message">' . $_SESSION['tour_error'] . '</p>';
            unset($_SESSION['tour_error']);
        }
        ?>
        <h2>Add New Tour 🌍</h2>
        <form class="tour-form" method="post" action="admin.php">
            <input type="hidden" name="add_tour" value="1">
            
            <div>
                <input type="text" id="country" name="country" placeholder="Country" required>
            </div>
            
            <div>
                <input type="text" id="destination" name="destination" placeholder="Destination" required>
            </div>
            
            <div>
                <textarea id="description" name="description" placeholder="Enter a short description of the destination" required></textarea>
            </div>
            
            <div>
                <input type="number" id="family_price" name="family_price" placeholder="Family Package Price" required>
            </div>
            
            <div>
                <input type="number" id="couple_price" name="couple_price" placeholder="Couple Package Price" required>
            </div>
            
            <div>
                <input type="number" id="friends_price" name="friends_price" placeholder="Friends Package Price" required>
            </div>
            
            <div>
                <input type="number" id="solo_price" name="solo_price" placeholder="Solo Package Price" required>
            </div>
            
            <div>
                <input type="text" id="hotel_name" name="hotel_name" placeholder="Hotel Name" required>
            </div>
            
            <div>
                <input type="url" id="hotel_photo_url" name="hotel_photo_url" placeholder="Hotel Photo URL (e.g., https://example.com/hotel.jpg)" required>
            </div>
            
            <div>
                <textarea id="hotel_features" name="hotel_features" placeholder="Hotel Features (e.g., Free Wi-Fi, Pool)" required></textarea>
            </div>
            
            <div>
                <input type="url" id="image_url" name="image_url" placeholder="Tour Image URL (e.g., https://example.com/image.jpg)" required>
            </div>
            
            <button type="submit">Add Tour</button>
        </form>

        <h3 style="text-align:center; color: #6a89cc; margin-top: 30px;">Added Tours</h3>
        <div id="tours-list">
            <?php if (!empty($tours)): ?>
                <?php foreach ($tours as $tour): ?>
                    <div class="tour-item">
                        <img src="<?php echo htmlspecialchars($tour['image_url']); ?>" alt="<?php echo htmlspecialchars($tour['destination']); ?>">
                        <div class="tour-details">
                            <h3><?php echo htmlspecialchars($tour['destination']); ?>, <?php echo htmlspecialchars($tour['country']); ?></h3>
                            <p><?php echo htmlspecialchars($tour['description']); ?></p>
                            <p>Family: $<?php echo htmlspecialchars($tour['family_price']); ?> | Couple: $<?php echo htmlspecialchars($tour['couple_price']); ?> | Friends: $<?php echo htmlspecialchars($tour['friends_price']); ?> | Solo: $<?php echo htmlspecialchars($tour['solo_price']); ?></p>
                            <p><strong>Hotel:</strong> <?php echo htmlspecialchars($tour['hotel_name']); ?></p>
                            <p><strong>Features:</strong> <?php echo htmlspecialchars($tour['hotel_features']); ?></p>
                        </div>
                        <a href="admin.php?delete=<?php echo $tour['id']; ?>" class="delete-button" onclick="return confirm('Are you sure you want to delete this tour?');">Delete</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center;">No tours added yet.</p>
            <?php endif; ?>
        </div>
        <a href="dashboard.php" class="back-button">Back to Dashboard</a>
    </div>
</body>
</html>