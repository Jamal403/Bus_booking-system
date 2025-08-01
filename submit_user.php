<?php
// Database connection details
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "booking_system"; 

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Capture form data
$first_name = mysqli_real_escape_string($conn, $_POST['fname']);
$last_name = mysqli_real_escape_string($conn, $_POST['lname']);
$contacts = mysqli_real_escape_string($conn, $_POST['contacts']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$boarding_point = mysqli_real_escape_string($conn, $_POST['boarding_point']);
$dropoff_point = mysqli_real_escape_string($conn, $_POST['dropoff_point']);

// Combine first and last name
$name = $first_name . ' ' . $last_name;

// Prepare the SQL statement
$sql = "INSERT INTO user (name, email, phone_number, boarding, dropping)
        VALUES ('$name', '$email', '$contacts', '$boarding_point', '$dropoff_point')";

// Execute the query
if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
    // Redirect to a success page or display a success message
    header("Location: payment.php"); // Redirect to a success page
    exit(); // Stop further script execution
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close the connection
$conn->close();
?>
