<?php
session_start();

// If the user is not logged in, redirect to the login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Add New Schedule</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .h1 {
            text-align: center;
            color: #333;
            margin-top: 20px;
        }

        .form-container {
            max-width: 500px;
            margin: 30px auto;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }

        input[type="number"],
        input[type="time"],
        input[type="submit"] {
            width: calc(100% - 22px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        input[type="number"]:focus,
        input[type="time"]:focus {
            border-color: #007bff;
            outline: none;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
<div class="topbar">

        <header>
            <div class="logo">
                <img src="buslogo.png" class="img-fluid mb-1" alt="busLogo" width="40px"><br/>
    
                <h4 class="text-shadow">ADMIN DASHBOARD</h4>
            </div>
            
        </header>
            <nav>
                <div class="logo"><img src="buslogo.png" class="img-fluid mb-1" alt="busLogo" width="40px"></div>
                <input type="checkbox" id="check">
                <label for="check" class="checkbtn">
                  <i class="fas fa-bars"></i>
                </label>
    
    
                <ul>
                    <li><a href="admin_dashboard.php">Home</a></li>
                    <li><a href="schedule.php">Schedule</a></li>
                    <li><a href="booking_list.php">Booked list</a></li>
                    <li><a href="logout.php">Log Out</a></li>
                </ul>
            </nav>
</div>
    <h1 class="h1">Add a New Schedule</h1>
    <div class="form-container">
        <form method="POST" action="add_schedule.php">
            <label for="bus_id">Bus ID:</label>
            <input type="number" id="bus_id" name="bus_id" required><br>

            <label for="route_id">Route ID:</label>
            <input type="number" id="route_id" name="route_id" required><br>

            <label for="departure_time">Departure Time:</label>
            <input type="time" id="departure_time" name="departure_time" required><br>

            <label for="arrival_time">Arrival Time:</label>
            <input type="time" id="arrival_time" name="arrival_time" required><br>

            <label for="fare">Fare:</label>
            <input type="number" id="fare" name="fare" required><br>

            <input type="submit" value="Add Schedule">
        </form>
    </div>
    <footer style="height: 156px; position: fixed; mmargin-top:20px;">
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

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'dbconnect.php';

    // Getting form data
    $bus_id = $_POST['bus_id'];
    $route_id = $_POST['route_id'];
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $fare = $_POST['fare'];

    // Inserting data into the schedule table
    $query = "INSERT INTO schedule (bus_id, route_id, departure_time, arrival_time, fare, created_at, updated_at) 
              VALUES ('$bus_id', '$route_id', '$departure_time', '$arrival_time', '$fare', NOW(), NOW())";

    if (mysqli_query($conn, $query)) {
        echo "New schedule added successfully!";
        // Redirecting to the dashboard
        header("Location: schedule.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    $conn->close();
}
?>
