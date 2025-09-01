<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_tour'])) {
    $user_id = $_SESSION['user_id'];
    $tour_id = $_POST['tour_id'];
    $package_type = $_POST['package_type'];
    $payment_method = $_POST['payment_method'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $duration = $_POST['duration'];

    // Personal details
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $dob = $_POST['dob'];
    $mobile_number = $_POST['mobile_number'];
    $trip_purpose = $_POST['trip_purpose'];
    $id_type = $_POST['id_type'];
    $id_number = $_POST['id_number'];
    $email = $_POST['email'];
    $nationality = $_POST['nationality'];
    $home_address = $_POST['home_address'];

    // Securely retrieve the price from the database
    $valid_packages = ['family', 'couple', 'friends', 'solo'];
    if (!in_array($package_type, $valid_packages)) {
        $_SESSION['booking_error'] = "Invalid package type selected.";
        header("Location: booking.php");
        exit();
    }
    
    $price_sql = "SELECT {$package_type}_price FROM tours WHERE id = ?";
    $price_stmt = $conn->prepare($price_sql);
    $price_stmt->bind_param("i", $tour_id);
    $price_stmt->execute();
    $price_result = $price_stmt->get_result();
    $price_row = $price_result->fetch_assoc();
    $price = $price_row["{$package_type}_price"];

    // The SQL query to insert all new fields
    $sql = "INSERT INTO bookings (user_id, tour_id, package_type, price, payment_method, start_date, end_date, duration_days, first_name, last_name, dob, mobile_number, trip_purpose, id_type, id_number, email, nationality, home_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iissssssssssssssss", $user_id, $tour_id, $package_type, $price, $payment_method, $start_date, $end_date, $duration, $first_name, $last_name, $dob, $mobile_number, $trip_purpose, $id_type, $id_number, $email, $nationality, $home_address);
    
    if ($stmt->execute()) {
        $_SESSION['booking_success'] = "Your tour has been successfully booked! 🎉";
    } else {
        $_SESSION['booking_error'] = "Booking failed. Please try again. MySQL Error: " . $conn->error;
    }
    header("Location: booking.php");
    exit();
}

$sql = "SELECT * FROM tours";
$result = $conn->query($sql);
$tours = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $tours[] = $row;
    }
}

// The SQL query to select and display all new fields
$sql = "SELECT t.destination, t.country, b.package_type, b.price, b.payment_method, b.start_date, b.end_date, b.duration_days, b.first_name, b.last_name, b.dob, b.mobile_number, b.trip_purpose, b.id_type, b.id_number, b.email, b.nationality, b.home_address
        FROM bookings b JOIN tours t ON b.tour_id = t.id
        WHERE b.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$bookings_result = $stmt->get_result();
$user_bookings = [];
while($row = $bookings_result->fetch_assoc()) {
    $user_bookings[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Tour</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4, #fad390, #6a89cc, #b8e994);
            background-size: 400% 400%;
            animation: gradientBG 10s ease infinite;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .container {
            width: 90%;
            max-width: 1200px;
            margin-top: 30px;
            margin-bottom: 30px;
        }
        h1 {
            text-align: center;
            color: #04205bff;
            margin-bottom: 30px;
        }
        .message-box {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
        }
        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .tour-cards {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
        }
        .tour-card {
            background: rgba(197, 235, 234, 0.95);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 1);
            transition: transform 0.3s;
        }
        .tour-card:hover {
            transform: translateY(-5px);
        }
        .tour-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        .card-content {
            padding: 20px;
        }
        .card-content h3 {
            margin: 0;
            color: #333;
        }
        .card-content p {
            font-size: 14px;
            line-height: 1.5;
            color: #555;
            margin: 10px 0;
        }
        .book-button {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #405cd7ff;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 15px;
            transition: background-color 0.3s;
        }
        .book-button:hover {
            background-color: #85096cff;
        }
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.6);
            padding-top: 60px;
        }
        .modal-content {
            background-color: #c0eae9ff;
            margin: 5% auto;
            padding: 30px;
            border-radius: 15px;
            width: 80%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            position: relative;
        }
        .close-button {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            position: absolute;
            top: 10px;
            right: 20px;
        }
        .close-button:hover, .close-button:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
        /* Style for form inputs */
        .step-form {
            display: none;
        }
        .step-form.active {
            display: block;
        }
        /* New and updated CSS for alignment */
        .form-field {
            display: flex;
            flex-direction: column;
            margin-bottom: 20px;
        }
        .form-field label {
            text-align: left;
            margin-bottom: 5px; /* Adds space below the label */
            font-size: 14px;
            color: #555;
        }
        .form-field input[type="text"],
        .form-field input[type="date"],
        .form-field input[type="tel"],
        .form-field input[type="email"],
        .form-field input[type="number"],
        .form-field select {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .step-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .step-buttons button {
            background-color: #6a89cc;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
        }
        .step-buttons button:hover {
            background-color: #051e65ff;
        }
        #review-summary p {
            margin-bottom: 10px;
            font-size: 16px;
        }
        #review-summary strong {
            color: #4a69bd;
        }
        .booking-history {
            background: rgba(255, 255, 255, 0.95);
            padding: 20px;
            border-radius: 15px;
            margin-top: 50px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .booking-item {
            background: #e6f0ff;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 10px;
            border-left: 5px solid #6a89cc;
        }
        .back-to-dashboard-button {
            display: block;
            width: fit-content;
            margin: 20px auto;
            background-color: #6a89cc;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        .back-to-dashboard-button:hover {
            background-color: #4a69bd;
        }
        /* Footer Styles */
        .site-footer {
            background-color: #2c3e50;
            color: #ecf0f1;
            padding: 30px 0;
            text-align: center;
            width: 100%;
            margin-top: auto;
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
    <div class="container">
        <h1>Available Tours ✈️</h1>
        <?php
        if (isset($_SESSION['booking_success'])) {
            echo '<p class="message-box success-message">' . $_SESSION['booking_success'] . '</p>';
            unset($_SESSION['booking_success']);
        }
        if (isset($_SESSION['booking_error'])) {
            echo '<p class="message-box error-message">' . $_SESSION['booking_error'] . '</p>';
            unset($_SESSION['booking_error']);
        }
        ?>
        <div class="tour-cards" id="tour-cards-container">
            <?php if (!empty($tours)): ?>
                <?php foreach ($tours as $tour): ?>
                    <div class="tour-card">
                        <img src="<?php echo htmlspecialchars($tour['image_url']); ?>" alt="<?php echo htmlspecialchars($tour['destination']); ?>">
                        <div class="card-content">
                            <h3><?php echo htmlspecialchars($tour['destination']); ?>, <?php echo htmlspecialchars($tour['country']); ?></h3>
                            <p><?php echo htmlspecialchars($tour['description']); ?></p>
                            <button class="book-button" onclick='openBookingModal(<?php echo json_encode($tour, JSON_HEX_APOS); ?>)'>Book Now</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align:center;">No tours available yet. Check back later!</p>
            <?php endif; ?>
        </div>
        <div class="booking-history">
            <h2>Your Booked Tours</h2>
            <div id="booking-list">
                <?php if (!empty($user_bookings)): ?>
                    <?php foreach ($user_bookings as $booking): ?>
                        <div class="booking-item">
                            <strong>Destination:</strong> <?php echo htmlspecialchars($booking['destination']); ?>, <?php echo htmlspecialchars($booking['country']); ?><br>
                            <strong>Package:</strong> <?php echo htmlspecialchars($booking['package_type']); ?><br>
                            <strong>Price:</strong> $<?php echo htmlspecialchars($booking['price']); ?><br>
                            <strong>Payment Method:</strong> <?php echo htmlspecialchars($booking['payment_method']); ?><br>
                            <strong>Start Date:</strong> <?php echo htmlspecialchars($booking['start_date']); ?><br>
                            <strong>End Date:</strong> <?php echo htmlspecialchars($booking['end_date']); ?><br>
                            <strong>Duration:</strong> <?php echo htmlspecialchars($booking['duration_days']); ?> days<br>
                            <strong>Name:</strong> <?php echo htmlspecialchars($booking['first_name']); ?> <?php echo htmlspecialchars($booking['last_name']); ?><br>
                            <strong>Email:</strong> <?php echo htmlspecialchars($booking['email']); ?><br>
                            <strong>Mobile:</strong> <?php echo htmlspecialchars($booking['mobile_number']); ?><br>
                            <strong>Nationality:</strong> <?php echo htmlspecialchars($booking['nationality']); ?><br>
                            <strong>Home Address:</strong> <?php echo htmlspecialchars($booking['home_address']); ?><br>
                            <strong>ID:</strong> <?php echo htmlspecialchars($booking['id_type']); ?> (No: <?php echo htmlspecialchars($booking['id_number']); ?>)<br>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>You have no current bookings.</p>
                <?php endif; ?>
            </div>
            <a href="dashboard.php" class="back-to-dashboard-button">Back to Dashboard</a>
        </div>
    </div>

    <div id="bookingModal" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h2 id="modal-title"></h2>
            <form id="bookingForm" method="post" action="booking.php">
                <input type="hidden" name="book_tour" value="1">
                <input type="hidden" id="tour_id_input" name="tour_id">
                <input type="hidden" id="selected_tour_destination" name="selected_tour_destination">
                <input type="hidden" id="selected_tour_country" name="selected_tour_country">

                <div id="step1" class="step-form active">
                    <h3>Step 1: Your Personal Details</h3>
                    <p>Please enter your details to proceed with the booking.</p>
                    
                    <div class="form-field">
                        <label for="first_name">First Name:</label>
                        <input type="text" id="first_name" name="first_name" required autocomplete="off">
                    </div>
                    
                    <div class="form-field">
                        <label for="last_name">Last Name:</label>
                        <input type="text" id="last_name" name="last_name" required autocomplete="off">
                    </div>
                    
                    <div class="form-field">
                        <label for="nationality">Nationality:</label>
                        <select id="nationality" name="nationality" required>
                            <option value="">Select Nationality</option>
                            <option value="Afghan">Afghan</option>
                            <option value="Albanian">Albanian</option>
                            <option value="Algerian">Algerian</option>
                            <option value="American">American</option>
                            <option value="Andorran">Andorran</option>
                            <option value="Angolan">Angolan</option>
                            <option value="Antiguans">Antiguans</option>
                            <option value="Argentinean">Argentinean</option>
                            <option value="Armenian">Armenian</option>
                            <option value="Australian">Australian</option>
                            <option value="Austrian">Austrian</option>
                            <option value="Azerbaijani">Azerbaijani</option>
                            <option value="Bahamian">Bahamian</option>
                            <option value="Bahraini">Bahraini</option>
                            <option value="Bangladeshi">Bangladeshi</option>
                            <option value="Barbadian">Barbadian</option>
                            <option value="Belarusian">Belarusian</option>
                            <option value="Belgian">Belgian</option>
                            <option value="Belizean">Belizean</option>
                            <option value="Beninese">Beninese</option>
                            <option value="Bhutanese">Bhutanese</option>
                            <option value="Bolivian">Bolivian</option>
                            <option value="Bosnian">Bosnian</option>
                            <option value="Botswanan">Botswanan</option>
                            <option value="Brazilian">Brazilian</option>
                            <option value="Bruneian">Bruneian</option>
                            <option value="Bulgarian">Bulgarian</option>
                            <option value="Burkinabe">Burkinabe</option>
                            <option value="Burmese">Burmese</option>
                            <option value="Burundian">Burundian</option>
                            <option value="Cambodian">Cambodian</option>
                            <option value="Cameroonian">Cameroonian</option>
                            <option value="Canadian">Canadian</option>
                            <option value="Cape Verdean">Cape Verdean</option>
                            <option value="Central African">Central African</option>
                            <option value="Chadian">Chadian</option>
                            <option value="Chilean">Chilean</option>
                            <option value="Chinese">Chinese</option>
                            <option value="Colombian">Colombian</option>
                            <option value="Comoran">Comoran</option>
                            <option value="Congolese">Congolese</option>
                            <option value="Costa Rican">Costa Rican</option>
                            <option value="Croatian">Croatian</option>
                            <option value="Cuban">Cuban</option>
                            <option value="Cypriot">Cypriot</option>
                            <option value="Czech">Czech</option>
                            <option value="Danish">Danish</option>
                            <option value="Djibouti">Djibouti</option>
                            <option value="Dominican">Dominican</option>
                            <option value="Dutch">Dutch</option>
                            <option value="East Timorese">East Timorese</option>
                            <option value="Ecuadorean">Ecuadorean</option>
                            <option value="Egyptian">Egyptian</option>
                            <option value="Emirian">Emirian</option>
                            <option value="Equatorial Guinean">Equatorial Guinean</option>
                            <option value="Eritrean">Eritrean</option>
                            <option value="Estonian">Estonian</option>
                            <option value="Ethiopian">Ethiopian</option>
                            <option value="Fijian">Fijian</option>
                            <option value="Filipino">Filipino</option>
                            <option value="Finnish">Finnish</option>
                            <option value="French">French</option>
                            <option value="Gabonese">Gabonese</option>
                            <option value="Gambian">Gambian</option>
                            <option value="Georgian">Georgian</option>
                            <option value="German">German</option>
                            <option value="Ghanaian">Ghanaian</option>
                            <option value="Greek">Greek</option>
                            <option value="Grenadian">Grenadian</option>
                            <option value="Guatemalan">Guatemalan</option>
                            <option value="Guinea-Bissauan">Guinea-Bissauan</option>
                            <option value="Guinean">Guinean</option>
                            <option value="Guyanese">Guyanese</option>
                            <option value="Haitian">Haitian</option>
                            <option value="Herzegovinian">Herzegovinian</option>
                            <option value="Honduran">Honduran</option>
                            <option value="Hungarian">Hungarian</option>
                            <option value="I-Kiribati">I-Kiribati</option>
                            <option value="Icelandic">Icelandic</option>
                            <option value="Indian">Indian</option>
                            <option value="Indonesian">Indonesian</option>
                            <option value="Iranian">Iranian</option>
                            <option value="Iraqi">Iraqi</option>
                            <option value="Irish">Irish</option>
                            <option value="Israeli">Israeli</option>
                            <option value="Italian">Italian</option>
                            <option value="Ivorian">Ivorian</option>
                            <option value="Jamaican">Jamaican</option>
                            <option value="Japanese">Japanese</option>
                            <option value="Jordanian">Jordanian</option>
                            <option value="Kazakhstani">Kazakhstani</option>
                            <option value="Kenyan">Kenyan</option>
                            <option value="Kittian and Nevisian">Kittian and Nevisian</option>
                            <option value="Kuwaiti">Kuwaiti</option>
                            <option value="Kyrgyz">Kyrgyz</option>
                            <option value="Laotian">Laotian</option>
                            <option value="Latvian">Latvian</option>
                            <option value="Lebanese">Lebanese</option>
                            <option value="Liberian">Liberian</option>
                            <option value="Libyan">Libyan</option>
                            <option value="Liechtensteiner">Liechtensteiner</option>
                            <option value="Lithuanian">Lithuanian</option>
                            <option value="Luxembourger">Luxembourger</option>
                            <option value="Macedonian">Macedonian</option>
                            <option value="Malagasy">Malagasy</option>
                            <option value="Malawian">Malawian</option>
                            <option value="Malaysian">Malaysian</option>
                            <option value="Maldivan">Maldivan</option>
                            <option value="Malian">Malian</option>
                            <option value="Maltese">Maltese</option>
                            <option value="Marshallese">Marshallese</option>
                            <option value="Mauritanian">Mauritanian</option>
                            <option value="Mauritian">Mauritian</option>
                            <option value="Mexican">Mexican</option>
                            <option value="Micronesian">Micronesian</option>
                            <option value="Moldovan">Moldovan</option>
                            <option value="Monacan">Monacan</option>
                            <option value="Mongolian">Mongolian</option>
                            <option value="Moroccan">Moroccan</option>
                            <option value="Mosotho">Mosotho</option>
                            <option value="Motswana">Motswana</option>
                            <option value="Mozambican">Mozambican</option>
                            <option value="Namibian">Namibian</option>
                            <option value="Nauruan">Nauruan</option>
                            <option value="Nepalese">Nepalese</option>
                            <option value="New Zealander">New Zealander</option>
                            <option value="Nicaraguan">Nicaraguan</option>
                            <option value="Nigerian">Nigerian</option>
                            <option value="Nigerien">Nigerien</option>
                            <option value="North Korean">North Korean</option>
                            <option value="Northern Irish">Northern Irish</option>
                            <option value="Norwegian">Norwegian</option>
                            <option value="Omani">Omani</option>
                            <option value="Pakistani">Pakistani</option>
                            <option value="Palauan">Palauan</option>
                            <option value="Panamanian">Panamanian</option>
                            <option value="Papua New Guinean">Papua New Guinean</option>
                            <option value="Paraguayan">Paraguayan</option>
                            <option value="Peruvian">Peruvian</option>
                            <option value="Polish">Polish</option>
                            <option value="Portuguese">Portuguese</option>
                            <option value="Qatari">Qatari</option>
                            <option value="Romanian">Romanian</option>
                            <option value="Russian">Russian</option>
                            <option value="Rwandan">Rwandan</option>
                            <option value="Saint Lucian">Saint Lucian</option>
                            <option value="Salvadoran">Salvadoran</option>
                            <option value="Samoan">Samoan</option>
                            <option value="San Marinese">San Marinese</option>
                            <option value="Sao Tomean">Sao Tomean</option>
                            <option value="Saudi">Saudi</option>
                            <option value="Scottish">Scottish</option>
                            <option value="Senegalese">Senegalese</option>
                            <option value="Serbian">Serbian</option>
                            <option value="Seychellois">Seychellois</option>
                            <option value="Sierra Leonean">Sierra Leonean</option>
                            <option value="Singaporean">Singaporean</option>
                            <option value="Slovakian">Slovakian</option>
                            <option value="Slovenian">Slovenian</option>
                            <option value="Solomon Islander">Solomon Islander</option>
                            <option value="Somali">Somali</option>
                            <option value="South African">South African</option>
                            <option value="South Korean">South Korean</option>
                            <option value="Spanish">Spanish</option>
                            <option value="Sri Lankan">Sri Lankan</option>
                            <option value="Sudanese">Sudanese</option>
                            <option value="Surinamer">Surinamer</option>
                            <option value="Swazi">Swazi</option>
                            <option value="Swedish">Swedish</option>
                            <option value="Swiss">Swiss</option>
                            <option value="Syrian">Syrian</option>
                            <option value="Taiwanese">Taiwanese</option>
                            <option value="Tajik">Tajik</option>
                            <option value="Tanzanian">Tanzanian</option>
                            <option value="Thai">Thai</option>
                            <option value="Togolese">Togolese</option>
                            <option value="Tongan">Tongan</option>
                            <option value="Trinidadian or Tobagonian">Trinidadian or Tobagonian</option>
                            <option value="Tunisian">Tunisian</option>
                            <option value="Turkish">Turkish</option>
                            <option value="Tuvaluan">Tuvaluan</option>
                            <option value="Ugandan">Ugandan</option>
                            <option value="Ukrainian">Ukrainian</option>
                            <option value="Uruguayan">Uruguayan</option>
                            <option value="Uzbekistani">Uzbekistani</option>
                            <option value="Venezuelan">Venezuelan</option>
                            <option value="Vietnamese">Vietnamese</option>
                            <option value="Welsh">Welsh</option>
                            <option value="Yemenite">Yemenite</option>
                            <option value="Zambian">Zambian</option>
                            <option value="Zimbabwean">Zimbabwean</option>
                        </select>
                    </div>
                    
                    <div class="form-field">
                        <label for="home_address">Home Address:</label>
                        <input type="text" id="home_address" name="home_address" required autocomplete="off">
                    </div>
                    
                    <div class="form-field">
                        <label for="dob">Date of Birth:</label>
                        <input type="date" id="dob" name="dob" required>
                    </div>
                    
                    <div class="form-field">
                        <label for="mobile_number">Mobile Number:</label>
                        <input type="tel" id="mobile_number" name="mobile_number" required autocomplete="off" oninput="validateMobileNumber(this)">
                    </div>
                    
                    <div class="form-field">
                        <label for="trip_purpose">Purpose of Trip:</label>
                        <select id="trip_purpose" name="trip_purpose" required>
                            <option value="">Select Purpose</option>
                            <option value="Leisure">Leisure</option>
                            <option value="Business">Business</option>
                            <option value="Family Visit">Family Visit</option>
                            <option value="Education">Education</option>
                            <option value="Medical">Medical</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-field">
                        <label for="id_type">ID/Passport Type:</label>
                        <select id="id_type" name="id_type" required>
                            <option value="">Select ID Type</option>
                            <option value="Passport">Passport</option>
                            <option value="National ID">National ID</option>
                            <option value="Driver's License">Driver's License</option>
                        </select>
                    </div>

                    <div class="form-field">
                        <label for="id_number">ID/Passport Number:</label>
                        <input type="text" id="id_number" name="id_number" required autocomplete="off">
                    </div>
                    
                    <div class="form-field">
                        <label for="email">Email Address:</label>
                        <input type="email" id="email" name="email" required autocomplete="off">
                    </div>

                    <div class="step-buttons">
                        <button type="button" onclick="nextStep()">Next</button>
                    </div>
                </div>

                <div id="step2" class="step-form">
                    <h3>Step 2: Choose Your Package</h3>
                    <p>Your trip price is based on the package you select:</p>
                    <div id="package-options"></div>
                    <div class="step-buttons">
                        <button type="button" onclick="prevStep()">Back</button>
                        <button type="button" onclick="nextStep()">Next</button>
                    </div>
                </div>

                <div id="step3" class="step-form">
                    <h3>Step 3: Payment & Booking Details</h3>
                    <p>Select your payment method and dates:</p>
                    <div class="form-field">
                        <label for="payment_method">Payment Method:</label>
                        <select id="payment_method" name="payment_method" required>
                            <option value="">Select a method</option>
                            <option value="Credit Card">Credit Card</option>
                            <option value="PayPal">PayPal</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="E-wallet">E-wallet</option>
                            <option value="On-site Cash">On-site Cash</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="start_date">Start Date:</label>
                        <input type="date" id="start_date" name="start_date" required>
                    </div>
                    <div class="form-field">
                        <label for="end_date">End Date:</label>
                        <input type="date" id="end_date" name="end_date" required>
                    </div>
                    <div class="form-field">
                        <label for="duration">Duration (days):</label>
                        <input type="number" id="duration" name="duration" required readonly>
                    </div>
                    <div class="step-buttons">
                        <button type="button" onclick="prevStep()">Back</button>
                        <button type="button" onclick="nextStep()">Next</button>
                    </div>
                </div>

                <div id="step4" class="step-form">
                    <h3>Step 4: Review Your Booking</h3>
                    <p>Please review your booking details before confirming.</p>
                    <div id="review-summary"></div>
                    <div class="step-buttons">
                        <button type="button" onclick="prevStep()">Back</button>
                        <button type="submit">Confirm & Pay</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        let currentStep = 1;
        let tourData = {};

        function openBookingModal(data) {
            tourData = data;
            document.getElementById('modal-title').innerText = `Booking for ${tourData.destination}, ${tourData.country}`;
            document.getElementById('tour_id_input').value = tourData.id;
            document.getElementById('selected_tour_destination').value = tourData.destination;
            document.getElementById('selected_tour_country').value = tourData.country;

            const packageOptions = document.getElementById('package-options');
            packageOptions.innerHTML = `
                <input type="radio" id="family" name="package_type" value="family" data-price="${tourData.family_price}" required>
                <label for="family">Family Package (4 persons): $${tourData.family_price}</label><br><br>
                <input type="radio" id="couple" name="package_type" value="couple" data-price="${tourData.couple_price}">
                <label for="couple">Couple Package (2 persons): $${tourData.couple_price}</label><br><br>
                <input type="radio" id="friends" name="package_type" value="friends" data-price="${tourData.friends_price}">
                <label for="friends">Friends Package (5 persons): $${tourData.friends_price}</label><br><br>
                <input type="radio" id="solo" name="package_type" value="solo" data-price="${tourData.solo_price}">
                <label for="solo">Solo Package: $${tourData.solo_price}</label><br><br>
            `;

            currentStep = 1;
            showStep(currentStep);
            document.getElementById("bookingModal").style.display = "block";
        }

        function showStep(step) {
            const steps = document.querySelectorAll('.step-form');
            steps.forEach(s => s.classList.remove('active'));
            document.getElementById(`step${step}`).classList.add('active');
        }

        function nextStep() {
            const currentStepDiv = document.getElementById(`step${currentStep}`);
            const inputs = currentStepDiv.querySelectorAll('input[required], select[required], textarea[required]');
            let allFilled = true;

            inputs.forEach(input => {
                if (input.type === 'radio') {
                    const group = document.querySelector(`input[name="${input.name}"]:checked`);
                    if (!group) {
                        allFilled = false;
                    }
                } else if (!input.value) {
                    allFilled = false;
                }
            });

            if (allFilled) {
                currentStep++;
                if (currentStep === 4) {
                    updateReviewSummary();
                }
                showStep(currentStep);
            } else {
                alert("Please fill out all required fields.");
            }
        }

        function prevStep() {
            currentStep--;
            showStep(currentStep);
        }
        
        function validateMobileNumber(input) {
            input.value = input.value.replace(/[^0-9]/g, '');
        }
        
        // This function now uses a more reliable date parsing method
        function calculateDuration() {
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const durationInput = document.getElementById('duration');

            if (startDateInput.value && endDateInput.value) {
                // Parse dates using YYYY-MM-DD format for consistency
                const start = new Date(startDateInput.value.replace(/-/g, '/'));
                const end = new Date(endDateInput.value.replace(/-/g, '/'));

                if (end >= start) {
                    const diffTime = Math.abs(end.getTime() - start.getTime());
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                    durationInput.value = diffDays;
                } else {
                    durationInput.value = '';
                }
            } else {
                durationInput.value = '';
            }
        }

        // Add event listeners to the date inputs
        document.getElementById('start_date').addEventListener('change', calculateDuration);
        document.getElementById('end_date').addEventListener('change', calculateDuration);

        function updateReviewSummary() {
            const selectedPackage = document.querySelector('input[name="package_type"]:checked');
            const selectedPayment = document.getElementById('payment_method').value;
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;
            const duration = document.getElementById('duration').value;
            const firstName = document.getElementById('first_name').value;
            const lastName = document.getElementById('last_name').value;
            const email = document.getElementById('email').value;
            const tripPurpose = document.getElementById('trip_purpose').value;
            const nationality = document.getElementById('nationality').value;
            const mobileNumber = document.getElementById('mobile_number').value;
            const idType = document.getElementById('id_type').value;
            const idNumber = document.getElementById('id_number').value;

            // Check if hotel_name, hotel_features, and hotel_photo_url exist in tourData
            const hotelName = tourData.hotel_name ? tourData.hotel_name : 'N/A';
            const hotelFeatures = tourData.hotel_features ? tourData.hotel_features : 'N/A';
            const hotelPhotoUrl = tourData.hotel_photo_url ? tourData.hotel_photo_url : '';
            const hotelPhotoHtml = hotelPhotoUrl ? `<img src="${hotelPhotoUrl}" alt="Hotel Photo" style="width: 100%; height: auto; border-radius: 8px; margin-top: 10px;">` : '';

            const reviewHtml = `
                <h3>Booking Summary</h3>
                <p><strong>Tour Destination:</strong> ${tourData.destination}, ${tourData.country}</p>
                <p><strong>Package Type:</strong> ${selectedPackage.value.charAt(0).toUpperCase() + selectedPackage.value.slice(1)}</p>
                <p><strong>Package Price:</strong> $${selectedPackage.getAttribute('data-price')}</p>
                <p><strong>Start Date:</strong> ${startDate}</p>
                <p><strong>End Date:</strong> ${endDate}</p>
                <p><strong>Duration:</strong> ${duration} days</p>
                <p><strong>Payment Method:</strong> ${selectedPayment}</p>
                
                <hr>

                <h3>Hotel Details</h3>
                <p><strong>Hotel Name:</strong> ${hotelName}</p>
                <p><strong>Hotel Features:</strong> ${hotelFeatures}</p>
                ${hotelPhotoHtml}

                <hr>
                
                <h3>Personal Details</h3>
                <p><strong>Full Name:</strong> ${firstName} ${lastName}</p>
                <p><strong>Email:</strong> ${email}</p>
                <p><strong>Mobile Number:</strong> ${mobileNumber}</p>
                <p><strong>Nationality:</strong> ${nationality}</p>
                <p><strong>Purpose of Trip:</strong> ${tripPurpose}</p>
                <p><strong>ID:</strong> ${idType} (No: ${idNumber})</p>

                <hr>
                <p><strong>Important Note:</strong> Your flight details and boarding passes will be emailed to you within 2 days of this booking. Please keep an eye on your inbox.</p>
            `;
            document.getElementById('review-summary').innerHTML = reviewHtml;
        }

        document.querySelector(".close-button").onclick = function() {
            document.getElementById("bookingModal").style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == document.getElementById("bookingModal")) {
                document.getElementById("bookingModal").style.display = "none";
            }
        }
    </script>
</body>
</html>