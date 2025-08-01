<?php
session_start();
include 'dbconnect.php'; // Use the connection from this file

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and retrieve POST data
    $username = $conn->real_escape_string($_POST['username']);
    $password = $conn->real_escape_string($_POST['password']);

    // Check if username and password are provided
    if (!empty($username) && !empty($password)) {
        // Use prepared statements to prevent SQL injection
        $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username, $password); // "ss" means both parameters are strings
        $stmt->execute();
        $result = $stmt->get_result(); // Execute the query and get the result

        // Check if a matching record exists
        if ($result->num_rows == 1) {
            // Valid login, set session and redirect
            $admin = $result->fetch_assoc();
            $_SESSION['admin_id'] = $admin['admin_id'];
            header("Location: admin_dashboard.php"); // Redirect to the dashboard
            exit();
        } else {
            // Invalid login, show an error
            $error = "Invalid username or password.";
        }

        $stmt->close(); // Close the statement
    } else {
        $error = "Please enter both username and password.";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN LOGIN</title>
    <link rel="stylesheet" href="adminlogin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="topbar">

        <header>
            <div class="logo">
                <img src="buslogo.png" class="img-fluid mb-1" alt="busLogo" width="40px"><br/>
    
                <h4 class="text-shadow">ADMIN DASHBOARD</h4>
            </div>
            
        </header>
</div>

<div class="login">
    <h1>ADMIN LOGIN</h1>
    <!-- Show error message if login fails -->
    <?php if (isset($error)): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form action="adminlogin.php" method="POST">
        <input id="type" type="text" name="username" placeholder="Username" required>
        <input id="pass" type="password" name="password" placeholder="Password" required>
        <button type="submit">Log In</button>
    </form>
</div>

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

             <div class="footerbottom"><p>Copyright &copy; 2024 <br><a href="#">safirinasiweb</a><br>All rights reserved</p></div>

    </footer>
</body>
</html>
