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
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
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
<div class="">
        <div style="border-radius: 20px; backdrop-filter: blur(30px); min-width: 350px; min-height: 350px; padding: 40px; margin: 20px; background-color: rgba(40, 91, 94, 0.24); box-shadow: 2px 4px 30px rgb(0, 130, 130); border: 2px solid rgba(198, 224, 255, 0.937);">
            <h1 class="text-shadow">WELCOME <br>ADMIN TO<br>TransGO EXPRESS</h1>
            <div class="tags">
                <p class="text-shadow"><small>The Ultimate Travelling <b style="color: goldenrod;">Experience</b></small></p>
            </div>
        </div>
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

             <div class="footerbottom"><p>Copyright &copy; 2025 <br><a href="#">safirinasiweb</a><br>All rights reserved</p></div>

</footer>

    
</body>
</html>