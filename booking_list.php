<?php

session_start();

// If the user is not logged in, redirect to the login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}


// Database connection
$mysqli = new mysqli("localhost", "root", "", "booking_system");

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// SQL query to fetch bookings
$query = "SELECT booking.booking_id, booking.created_at, user.user_name, booking.status 
          FROM booking 
          INNER JOIN user ON booking.user_id = user.user_id";
$result = $mysqli->query($query);

// Check if the query was successful
if (!$result) {
    // If the query fails, show the error message
    die("Query failed: " . $mysqli->error);
}

// Continue if the query was successful
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bus Booking Management</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <style>
        /* Reset some default styles */
        body, h1, table {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        .header1 {
            background-color: #003366;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        h1 {
            font-size: 2em;
            margin: 0;
        }

        main {
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        thead {
            background-color: #f4f4f4;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .edit-button {
            color: #007bff;
            cursor: pointer;
            text-decoration: underline;
        }

        .edit-button:hover {
            color: #0056b3;
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.5);
            padding-top: 60px;
        }

        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            border-radius: 8px;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: #000;
            text-decoration: none;
            cursor: pointer;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 8px;
        }

        select, button {
            margin-bottom: 12px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        button {
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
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
    <div class="header1">
        <h1>Bus Booking Management</h1>
    </div>
    
    <main>
        <table>
            <thead>
                <tr>
                    <th>Ref. No. (Created At)</th>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo date('Y-m-d H:i:s', strtotime($row['created_at'])); ?></td>
                    <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                    <td><span class="edit-button" onclick="openEditModal(<?php echo $row['booking_id']; ?>)">confirm payment</span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>

    <!-- Modal structure for editing -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <form action="update_booking.php" method="post" id="editForm">
                <input type="hidden" name="booking_id" id="bookingId">
                <label for="status">Status:</label>
                <select name="status" id="status">
                    <option value="Paid">Paid</option>
                    <option value="Unpaid">Unpaid</option>
                </select>
                <button type="submit">Save</button>
                <button type="button" onclick="closeEditModal()">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(bookingId) {
            // Pass the booking_id to the modal form
            document.getElementById('bookingId').value = bookingId;
            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }
    </script>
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