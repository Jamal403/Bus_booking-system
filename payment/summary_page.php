<?php
session_start();

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database connection
$conn = new mysqli('localhost', 'root', '', 'booking_system');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure user_id is set
if (!isset($_SESSION['user_id'])) {
    die("User ID not set in session.");
}

$user_id = $_SESSION['user_id'];

// Fetch user details from the database
$sql = "SELECT user_name, phone_number, email FROM user WHERE user_id = ? LIMIT 1";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die('Prepare failed: ' . htmlspecialchars($conn->error));
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $full_name = $user['user_name'];
    $phone_number = $user['phone_number'];
    $email = $user['email'];
} else {
    die("No user found with the given user ID.");
}

// Assuming $seat_number, $boarding_point, and $dropoff_point are set somewhere in your code
$seat_number = isset($_SESSION['seat_number']) ? $_SESSION['seat_number'] : '';
$boarding_point = isset($_SESSION['boarding_point']) ? $_SESSION['boarding_point'] : '';
$dropoff_point = isset($_SESSION['dropoff_point']) ? $_SESSION['dropoff_point'] : '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Summary - SAFIRI_NASI</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="topbar">
    <header>
        <div class="logo">
            <img src="buslogo.png" class="img-fluid mb-1" alt="busLogo" width="40px"><br/>

            <h4>MAJAVA Express</h4>
        </div>
        
    </header>
        <nav>
            <div class="logo"><img src="buslogo.png" class="img-fluid mb-1" alt="busLogo" width="40px"></div>
            <input type="checkbox" id="check">
            <label for="check" class="checkbtn">
              <i class="fas fa-bars"></i>
            </label>


            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#about-us">About us</a></li>
                <li><a href="contactus.php">Contact</a></li>
                <li><a href="blogs.php">Blogs</a></li>
                <li><a href="gallery.php">Gallery</a></li>
            </ul>
        </nav>
</div>
    <div class="summary-container">
        <h2>Booking Summary</h2>
        <p><strong>Full Name:</strong> <?php echo htmlspecialchars($full_name); ?></p>
        <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($phone_number); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
        <p><strong>Boarding Point:</strong> <?php echo htmlspecialchars($boarding_point); ?></p>
        <p><strong>Drop-off Point:</strong> <?php echo htmlspecialchars($dropoff_point); ?></p>
        <p><strong>Seat Number:</strong> <?php echo htmlspecialchars($seat_number); ?></p>

        <form action="payment.php" method="post">
            <button type="submit">Proceed to Payment</button>
        </form>

        <button class="back-button" onclick="goBack()">Go Back to Seat Selection</button>
    </div>
    
    <script>
        function goBack() {
            window.location.href = 'seat.php';
        }
    </script>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>