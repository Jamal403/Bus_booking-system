<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'booking_system');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check seat availability via AJAX request
if (isset($_GET['seat'])) {
    $seat_number = $_GET['seat'];

    // Check if the seat is already booked and confirmed
    $sql = "SELECT * FROM booking WHERE seat_number = ? AND is_confirmed = TRUE";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $seat_number);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Seat is confirmed and fully booked
        echo json_encode(['occupied' => true]);
    } else {
        // Check if the seat is reserved but not confirmed
        $sql = "SELECT * FROM booking WHERE seat_number = ? AND is_confirmed = FALSE";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $seat_number);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $reserved_at = strtotime($row['reserved_at']);
            $current_time = time();
            $time_diff = $current_time - $reserved_at;

            if ($time_diff > 180) { // 3 minutes expiration time
                // Reservation expired, delete the record
                $sql = "DELETE FROM booking WHERE seat_number = ? AND is_confirmed = FALSE";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $seat_number);
                $stmt->execute();

                echo json_encode(['occupied' => false]);
            } else {
                // Seat is temporarily reserved
                echo json_encode(['occupied' => true]);
            }
        } else {
            // Seat is available
            echo json_encode(['occupied' => false]);
        }
    }
    exit();
}

// Reserve seat when the user confirms
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_seat = $_POST['seat_number'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $contacts = $_POST['contacts'];
    $email = $_POST['email'];
    $boarding_point = $_POST['boarding_point'];
    $dropoff_point = $_POST['dropoff_point'];

    $reserved_at = date('Y-m-d H:i:s');

    $sql = "INSERT INTO booking (seat_number, first_name, last_name, contacts, email, boarding_point, dropoff_point, reserved_at, is_confirmed) VALUES (?, ?, ?, ?, ?, ?, ?, ?, FALSE)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $selected_seat, $fname, $lname, $contacts, $email, $boarding_point, $dropoff_point, $reserved_at);

    if ($stmt->execute()) {
        // Reservation successful
        header("Location: payment_form.php?seat=" . urlencode($selected_seat));
        exit();
    } else {
        // Reservation failed
        header("Location: seatnew.php");
        exit();
    }

    $stmt->close();
    $conn->close();
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seat Selection</title>
    <style>
        /* Basic styling */
        .seat {
            display: inline-block;
            width: 30px;
            height: 30px;
            margin: 5px;
            text-align: center;
            line-height: 30px;
            cursor: pointer;
            background-color: #4CAF50;
            color: white;
            border-radius: 5px;
        }
        .occupied {
            background-color: #f44336;
            cursor: not-allowed;
        }
        .selected {
            background-color: #2196F3;
        }
        #form-container {
            display: none;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<h2>Select Your Seat</h2>

<div id="seat-selection">
    <!-- Seat Layout (Example with 4 seats) -->
    <div class="seat">1A</div>
    <div class="seat">1B</div>
    <div class="seat">2A</div>
    <div class="seat">2B</div>
</div>

<button onclick="confirmSeats()">Confirm Seat</button>

<div id="form-container">
    <h3>Fill Your Details</h3>
    <form method="POST" action="summary_page.php">
        <input type="hidden" name="seat_number" value="">
        <label for="fname">First Name:</label><br>
        <input type="text" id="fname" name="fname" required><br>
        <label for="lname">Last Name:</label><br>
        <input type="text" id="lname" name="lname" required><br>
        <label for="contacts">Contacts:</label><br>
        <input type="text" id="contacts" name="contacts" required><br>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br>
        <label for="boarding_point">Boarding Point:</label><br>
        <input type="text" id="boarding_point" name="boarding_point" required><br>
        <label for="dropoff_point">Dropoff Point:</label><br>
        <input type="text" id="dropoff_point" name="dropoff_point" required><br><br>
        <input type="submit" value="Reserve Seat">
    </form>
</div>

<script>
    let selectedSeat = null;

    async function fetchSeatStatus(seatNumber) {
        try {
            const response = await fetch(`seatnew.php?seat=${seatNumber}`);
            const data = await response.json();
            return data.occupied;
        } catch (error) {
            console.error('Error fetching seat status:', error);
            return false; // Assume not occupied if there's an error
        }
    }

    async function updateSeats() {
        const seats = document.querySelectorAll('.seat');
        for (const seat of seats) {
            const seatNumber = seat.innerText.trim();
            const occupied = await fetchSeatStatus(seatNumber);
            if (occupied) {
                seat.classList.add('occupied');
                seat.onclick = null; // Disable clicking for occupied seats
            } else {
                seat.classList.remove('occupied');
                seat.onclick = () => toggleSeat(seat); // Re-enable click
            }
        }
    }

    function toggleSeat(seat) {
        const seatNumber = seat.innerText.trim();

        // Proceed with the seat selection if not occupied
        if (selectedSeat && selectedSeat !== seat) {
            selectedSeat.classList.remove('selected');
        }

        if (seat === selectedSeat) {
            selectedSeat = null;
            seat.classList.remove('selected');
        } else {
            selectedSeat = seat;
            seat.classList.add('selected');
        }
    }

    function confirmSeats() {
        // Check if a seat is selected
        if (selectedSeat) {
            // Update form with the selected seat
            document.querySelector('input[name="seat_number"]').value = selectedSeat.innerText.trim();
            document.getElementById('seat-selection').style.display = 'none';
            document.getElementById('form-container').style.display = 'block';
        } else {
            alert('Please select a seat before confirming.');
        }
    }

    window.onload = updateSeats;
</script>

</body>
</html>
