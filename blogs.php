<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BLOGS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="style.css">
    <style>
        /* Center the video */
        .video-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh; /* Full height */
        }

        video {
            max-width: 100%; /* Ensures responsiveness */
            height: auto;
        }

        .centered-heading {
            text-align: center;
            margin-top: 15px;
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

    <h2 class="centered-heading">VIDEO ON HOW TO BOOK TICKET</h2>
    
    <div class="video-container">
        <video width="1600" height="900" controls>
            <source src="Screencast from 2024-09-10 01-00-38.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>


    <footer >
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