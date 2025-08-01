<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'booking_system');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$selected_seat = $_POST['selected_seat'];
$fname = $_POST['fname'];
$lname = $_POST['lname'];
// Other fields...

// Check if the seat is already booked and confirmed
$sql = "SELECT * FROM booking WHERE seat_number = ? AND is_confirmed = TRUE";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $selected_seat);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Seat is already fully booked
    echo "<script>alert('This seat is already fully booked. Please select another seat.'); window.location.href='seat.php';</script>";
} else {
    // Check if the seat is reserved but not confirmed
    $sql = "SELECT * FROM booking WHERE seat_number = ? AND is_confirmed = FALSE";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $selected_seat);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Check if the reservation has expired
        $row = $result->fetch_assoc();
        $reserved_at = strtotime($row['reserved_at']);
        $current_time = time();
        $time_diff = $current_time - $reserved_at;

        if ($time_diff > 180) { // 180 seconds = 3 minutes
            // Reservation expired, delete the record
            $sql = "DELETE FROM booking WHERE seat_number = ? AND is_confirmed = FALSE";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $selected_seat);
            $stmt->execute();

            // Proceed to reserve the seat for the current user
            reserveSeat($conn, $selected_seat, $fname, $lname);
        } else {
            // Reservation is still valid
            echo "<script>alert('This seat is temporarily reserved. Please select another seat.'); window.location.href='seat.php';</script>";
        }
    } else {
        // No reservation found, proceed to reserve the seat
        reserveSeat($conn, $selected_seat, $fname, $lname);
    }
}

function reserveSeat($conn, $selected_seat, $fname, $lname) {
    $reserved_at = date('Y-m-d H:i:s');

    $sql = "INSERT INTO booking (seat_number, first_name, last_name, reserved_at, is_confirmed) VALUES (?, ?, ?, ?, FALSE)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $selected_seat, $fname, $lname, $reserved_at);

    if ($stmt->execute()) {
        echo "<script>alert('Seat reserved! Please complete the payment within 3 minutes.'); window.location.href='payment.php?seat=".$selected_seat."';</script>";
    } else {
        echo "<script>alert('Failed to reserve seat. Please try again.'); window.location.href='seat.php';</script>";
    }
}

$conn->close();
?>