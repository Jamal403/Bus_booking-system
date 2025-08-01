<?php
session_start();
include('dbconnect.php');

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ensure the form fields 'from', 'to', and 'date' are set
    if (isset($_POST['from'], $_POST['to'], $_POST['date'])) {
        $from = $conn->real_escape_string($_POST['from']);
        $to = $conn->real_escape_string($_POST['to']);
        $date = $conn->real_escape_string($_POST['date']);

        // Store these in session variables if needed
        $_SESSION['from'] = $from;
        $_SESSION['to'] = $to;
        $_SESSION['date'] = $date;
        
        // Query to get the bus details and schedule based on user selection
        $query = "SELECT bus.bus_number, schedule.departure_time, schedule.arrival_time, schedule.fare, schedule.bus_id
                  FROM schedule 
                  JOIN bus ON schedule.bus_id = bus.bus_id
                  JOIN route ON schedule.route_id = route.route_id
                  WHERE route.source = '$from' AND route.destination = '$to'";
        
        $result = $conn->query($query);
        
        // Check if the query was successful
        if ($result === false) {
            echo "Error: Could not execute query: " . $conn->error;
            exit;
        }
    } else {
        echo "Error: Form data missing!";
        exit;
    }
} else {
    echo "Error: Invalid request method!";
    exit;
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Schedule</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="style.css">
    <style>
        /* Add some basic styling */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        .select-seat-btn {
            background-color: #4CAF50; /* Green */
            border: none;
            color: white;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            cursor: pointer;
        }
    </style>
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

<h2>Available Buses and Schedules from <?php echo htmlspecialchars($from); ?> to <?php echo htmlspecialchars($to); ?> on <?php echo htmlspecialchars($date); ?></h2>
<div style="width: 80%; position: absolute; top: 45%; left: 50%; transform: translate(-50%, -50%);">
<table>
    <tr>
        <th>Bus Plate Number</th>
        <th>Time</th>
        <th>Fare</th>
        <th></th> <!-- Empty column for the Select Seat button -->
    </tr>
    <?php
    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row["bus_number"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["departure_time"]) . " - " . htmlspecialchars($row["arrival_time"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["fare"]) . "</td>";
            echo "<td><a href='seat.php?bus_number=" . htmlspecialchars($row["bus_number"]) . "' class='select-seat-btn'>Select Seat</a></td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No buses available for this route on the selected date</td></tr>";
    }
    $conn->close();
    ?>
</table>
</div>
<!--footer-->
<footer style="position: fixed;">
        <div class="footertop">
            <div class="contact-us">
                <h3>Contact Us</h3>
                <!-- Contact details -->
                <div class="phone">
                    <a href="tel:+255689000761"><i class="fas fa-phone-volume"></i>+255689000761</a>
                </div>
                <div class="email">
                    <a href="mailto:isaacshaban54@gmail.com"><i class="fas fa-envelope"></i>isaacshaban54@gmail.com</a>
                </div>
            </div>
            <div class="follow-us">
                <h3>Follow Us</h3>
                <!-- Social media links -->
                <div class="media-icons" style="align-items: center;">
                    <a href="#" class="icon facebook" style="--color: #4267B2" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="icon instagram" style="--color: #E1306C" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="icon tiktok" style="--color: #ff0050" target="_blank"><i class="fab fa-tiktok"></i></a>
                    <a href="#" class="icon youtube" style="--color: #b24242" target="_blank"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>

             <div class="footerbottom"><p>Copyright &copy; 2025 <br><a href="#">safirinasiweb</a><br>All rights reserved</p></div>

</footer>
</body>
</html>