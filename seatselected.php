<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'booking_system');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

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
        header("Location: payment_form.php?seat=$selected_seat");
        exit();
    } else {
        header("Location: seat.php");
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Seat Selection - SAFIRI_NASI</title>
    <link rel="stylesheet" href="seat.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="topbar">
        <header>
            <div class="logo">
                <img src="buslogo.png" class="img-fluid mb-1" alt="busLogo" width="40px"><br/>
                <h4 class="text-shadow">TransGO Express</h4>
            </div>
        </header>
        <nav>
            <div class="logo"><img src="buslogo.png" class="img-fluid mb-1" alt="busLogo" width="40px"></div>
            <input type="checkbox" id="check">
            <label for="check" class="checkbtn">
              <i class="fas fa-bars"></i>
            </label>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#about-us">About us</a></li>
                <li><a href="contactus.php">Contact</a></li>
                <li><a href="blogs.php">Blogs</a></li>
                <li><a href="gallery.php">Gallery</a></li>
            </ul>
        </nav>
    </div>

    <div id="seat-selection">
        <section class="seat-selection">
            <h2>Select Your Favourite Seat from Our Bus</h2>
            <div class="bus">
                <!-- Example seat layout -->
                <div class="row">
                    <div class="seat" onclick="toggleSeat(this)">2A</div>
                    <div class="seat" onclick="toggleSeat(this)">2B</div>
                    <div class="seat" onclick="toggleSeat(this)">2C</div>
                    <div class="seat" onclick="toggleSeat(this)">2D</div>
                </div>
                <!-- Repeat similar blocks for other rows -->
                <button class="confirm-button" onclick="showSummary()">Confirm Selected Seats</button>
            </div>
        </section>

        <!-- Summary Form (Initially hidden) -->
        <div id="summary-form" style="display: none;">
            <form method="POST" action="seat.php">
                <h3>Booking Summary</h3>
                <p id="seat-summary"></p>
                <label for="fname">First Name:</label>
                <input type="text" id="fname" name="fname" required>
                <label for="lname">Last Name:</label>
                <input type="text" id="lname" name="lname" required>
                <label for="contacts">Contacts:</label>
                <input type="text" id="contacts" name="contacts" required>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                <label for="boarding_point">Boarding Point:</label>
                <input type="text" id="boarding_point" name="boarding_point" required>
                <label for="dropoff_point">Drop-off Point:</label>
                <input type="text" id="dropoff_point" name="dropoff_point" required>
                <input type="hidden" id="seat_number" name="seat_number">
                <button type="submit">Confirm Booking</button>
            </form>
        </div>
    </div>

    <script src="seat_selection.js"></script>
    <script>
        function toggleSeat(seat) {
            const seatNumber = seat.innerText.trim();

            // Check if the seat is occupied
            fetch(`check_seat.php?seat=${seatNumber}`)
                .then(response => response.json())
                .then(data => {
                    if (data.occupied) {
                        alert(`Seat ${seatNumber} is occupied.`);
                        return;
                    }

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
                });
        }

        function showSummary() {
            if (selectedSeat) {
                const seatNumber = selectedSeat.innerText.trim();
                document.getElementById('seat-summary').innerText = `Seat Number: ${seatNumber}`;
                document.getElementById('seat_number').value = seatNumber;
                document.getElementById('summary-form').style.display = 'block';
            } else {
                alert('Please select a seat before confirming.');
            }
        }
    </script>
</body>
</html>
