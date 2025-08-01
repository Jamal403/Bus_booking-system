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
    <title>Edit Schedule</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        h1 {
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
        button {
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

        button {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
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
       
<h1>Edit Schedule</h1>

    <?php
    include 'dbconnect.php';

    // Check if schedule_id is provided in the URL
    if (isset($_GET['schedule_id'])) {
        $schedule_id = $_GET['schedule_id'];

        // Fetching data
        $query = "SELECT * FROM schedule WHERE schedule_id = $schedule_id";
        $result = mysqli_query($conn, $query);

        // Check if the schedule exists
        if (mysqli_num_rows($result) > 0) {
            $schedule = mysqli_fetch_assoc($result);
        } else {
            echo "Schedule not found.";
            exit;
        }
    } else {
        echo "No schedule ID provided.";
        exit;
    }

    // Handle form submission
    if (isset($_POST['submit'])) {
        // Getting form data
        $bus_id = $_POST['bus_id'];
        $route_id = $_POST['route_id'];
        $departure_time = $_POST['departure_time'];
        $arrival_time = $_POST['arrival_time'];
        $fare = $_POST['fare'];

        // Updating the database
        $query = "UPDATE schedule SET bus_id = '$bus_id', route_id = '$route_id', departure_time = '$departure_time', 
                  arrival_time = '$arrival_time', fare = '$fare', updated_at = NOW() WHERE schedule_id = $schedule_id";

        if (mysqli_query($conn, $query)) {
            echo "Schedule Updated Successfully!";
            header("Location: schedule.php");
            exit;
        } else {
            echo "Error updating schedule: " . mysqli_error($conn);
        }

        $conn->close();
    }
    ?>

    <div class="form-container">
        <form method="POST" action="">
            <label for="bus_id">Bus ID:</label>
            <input type="number" id="bus_id" value="<?php echo $schedule['bus_id']; ?>" name="bus_id" required>

            <label for="route_id">Route ID:</label>
            <input type="number" id="route_id" value="<?php echo $schedule['route_id']; ?>" name="route_id" required>

            <label for="departure_time">Departure Time:</label>
            <input type="time" id="departure_time" value="<?php echo $schedule['departure_time']; ?>" name="departure_time" required>

            <label for="arrival_time">Arrival Time:</label>
            <input type="time" id="arrival_time" value="<?php echo $schedule['arrival_time']; ?>" name="arrival_time" required>

            <label for="fare">Fare:</label>
            <input type="number" value="<?php echo $schedule['fare']; ?>" id="fare" name="fare" required>

            <button type="submit" name="submit">Edit Schedule</button>
        </form>
    </div>
</body>
</html>
