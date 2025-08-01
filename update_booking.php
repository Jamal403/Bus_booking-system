<?php
// Database connection
$mysqli = new mysqli("localhost", "root", "", "booking_system");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];

    // Update query
    $stmt = $mysqli->prepare("UPDATE booking SET status = ? WHERE booking_id = ?");
    $stmt->bind_param("si", $status, $booking_id);

    if ($stmt->execute()) {
        header("Location: booking_list.php?success=1");
    } else {
        echo "Error updating record: " . $mysqli->error;
    }

    $stmt->close();
}

$mysqli->close();
?>
