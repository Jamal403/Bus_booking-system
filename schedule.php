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
    <title>Schedule</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <style>
        .contain {
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .button-container {
            text-align: right;
            margin-bottom: 15px;
        }
        .button-container a {
            text-decoration: none;
            padding: 10px 15px;
            background-color: #007bff;
            color: #fff;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
            color: #333;
        }
        td {
            color: #555;
        }
        .action-buttons a {
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 3px;
            margin-right: 5px;
        }
        .action-buttons .edit-btn {
            background-color: #28a745;
            color: #fff;
        }
        .action-buttons .delete-btn {
            background-color: #dc3545;
            color: #fff;
        }
        .pagination {
            text-align: center;
        }
        .pagination a {
            text-decoration: none;
            padding: 5px 10px;
            border: 1px solid #ddd;
            margin: 0 5px;
            color: #007bff;
        }
        .pagination a.active {
            background-color: #007bff;
            color: #fff;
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
    <section>
        <main>
            <div class="contain">
                <h1>Bus Booking Management System</h1>
                <div class="button-container">
                    <a href="add_schedule.php">Add New</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Bus ID</th>
                            <th>Route ID</th>
                            <th>Departure Time</th>
                            <th>Arrival Time</th>
                            <th>Fare</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Database connection
                        $pdo = new PDO("mysql:host=localhost;dbname=booking_system", "root", "");

                        // Fetch all schedules
                        $sql = "SELECT * FROM schedule";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute();
                        $schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        // Display each schedule
                        foreach ($schedules as $schedule) {
                            echo "<tr>";
                            echo "<td>{$schedule['schedule_id']}</td>
                                  <td>{$schedule['bus_id']}</td>
                                  <td>{$schedule['route_id']}</td>
                                  <td>{$schedule['departure_time']}</td>
                                  <td>{$schedule['arrival_time']}</td>
                                  <td>{$schedule['fare']}</td>
                                  <td>{$schedule['created_at']}</td>
                                  <td>{$schedule['updated_at']}</td>
                                  <td class='action-buttons'>
                                      <a href='edit_schedule.php?schedule_id={$schedule['schedule_id']}' class='edit-btn'>Edit</a>
                                  </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
                <div class="pagination">
                    <!-- Pagination Links (if needed, you can implement pagination here) -->
                    <a href="#" class="active">1</a>
                    <a href="#">2</a>
                    <a href="#">3</a>
                    <a href="#">Next</a>
                </div>
            </div>
            <script>
                // Basic JavaScript for confirming deletions
                document.querySelectorAll('.delete-btn').forEach(function(deleteButton) {
                    deleteButton.addEventListener('click', function(event) {
                        event.preventDefault();
                        if (confirm('Are you sure you want to delete this entry?')) {
                            window.location.href = this.href;
                        }
                    });
                });
            </script>
        </main>
    </section>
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

             <div class="footerbottom"><p>Copyright &copy; 2025<br><a href="#">safirinasiweb</a><br>All rights reserved</p></div>

    </footer>
</body>
</html>
