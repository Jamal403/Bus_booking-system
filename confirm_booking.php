<?php

session_start();
/*
if(isset($_SESSION['from']) && isset($_SESSION['to']) && isset($_SESSION['date']) && isset($_SESSION['route_id']))
{
 $source = $_SESSION['from'];
 $dest = $_SESSION['to'];
 $route_id = $_SESSION['route_id'];
 $date = $_SESSION['date'];
} */

// Database connection
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "booking_system"; 

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = $conn->real_escape_string($_POST['fname']);
    $lname = $conn->real_escape_string($_POST['lname']);
    $phone_number = $conn->real_escape_string($_POST['phone_number']);
    $email = $conn->real_escape_string($_POST['email']);
    $boarding_point = $conn->real_escape_string($_POST['boarding_point']);
    $dropoff_point = $conn->real_escape_string($_POST['dropoff_point']);
    $seat_number = $conn->real_escape_string($_POST['seat_number']);
    
    // You need to pass schedule_id via POST or set it earlier in the session
    $schedule_id = isset($_SESSION['schedule_id']) ? $_SESSION['schedule_id'] : 1;  // Set a default for now, but modify it as per your system
    
    // Combine first and last name to form user_name
    $user_name = $fname . ' ' . $lname;

    // Get current date and time for created_at and updated_at
    $now = date('Y-m-d H:i:s');

    // Insert into user table
    $sql = "INSERT INTO user (user_name, email, phone_number, boarding, dropping, created_at, updated_at) 
            VALUES ('$user_name', '$email', '$phone_number', '$boarding_point', '$dropoff_point', '$now', '$now')";

    if ($conn->query($sql) === TRUE) {
        // Get the inserted user_id
        $user_id = $conn->insert_id;
        $_SESSION['user_id'] = $user_id;

        // Insert into booking table
        $booking_sql = "INSERT INTO booking (user_id, schedule_id, seat_number, booking_date, created_at, updated_at) 
                        VALUES ('$user_id', '$schedule_id', '$seat_number', '$now', '$now', '$now')";

        if ($conn->query($booking_sql) === TRUE) {
            // Redirect to summary_page.php if successful
            header("Location: summary_page.php");
            exit(); // Always call exit after header redirection
        } else {
            echo "Error: " . $booking_sql . "<br>" . $conn->error;
        }
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>