
<?php
session_start();
include('dbconnect.php');
if(isset($_POST['submit'])){
    $_SESSION['from'] = $_POST['from'];
    $_SESSION['to'] = $_POST['to'];
    $_SESSION['date'] = $_POST['date'];


} 
?>
<!DOCTYPE html>
<html lang="en">
<head>                     
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Booking System</title>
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
                <li><a href="#">Home</a></li>
                <li><a href="#about-us">About us</a></li>
                <li><a href="contactus.php">Contact</a></li>
                <li><a href="blogs.php">Blogs</a></li>
                <li><a href="gallery.php">Gallery</a></li>
            </ul>
        </nav>
</div>


    <div class="container" >
    <div class="welcome">
        <div style="border-radius: 20px; backdrop-filter: blur(30px); min-width: 350px; min-height: 350px; padding: 40px; margin: 20px; background-color: rgba(40, 91, 94, 0.24); box-shadow: 2px 4px 30px rgb(0, 130, 130); border: 2px solid rgba(198, 224, 255, 0.937);">
            <h1 class="text-shadow">WELCOME <br>TO<br>TransGO EXPRESS</h1>
            <div class="tags">
                <p class="text-shadow"><small>The Ultimate Travelling <b style="color: goldenrod;">Experience</b></small></p>
            </div>
        </div>
    </div>

    <div class="search-box">
        <h2>Book Your Bus Ticket Now</h2>
        <img src="buslogo.png" class="img-fluid mb-1" alt="busLogo" width="40px"><br/>
    <form id="routeForm" action="page3.php" method="POST">
        <label for="from">Travel From</label>
        <select id="from" name="from" required>
            <option value="">Select Region</option>
            <option value="dar-es-salaam">Dar-es-Salaam</option>
            <option value="morogoro">Morogoro</option>
            <option value="dodoma">Dodoma</option>
            <option value="singida">Singida</option>
        </select>

        <label for="to">Travel To</label>
        <select id="to" name="to" required>
            <option value="">Select Region</option>
            <option value="dar-es-salaam">Dar-es-Salaam</option>
            <option value="morogoro">Morogoro</option>
            <option value="dodoma">Dodoma</option>
            <option value="singida">Singida</option>
        </select>

        <label for="date">Date</label>
        <input type="date" id="date" name="date" required>
        <input type="hidden" id="route_id" name="route_id" >
        <button type="submit" name = "submit">Search</button>
    </form>
    </div>

    </div>



<section class="about-us" id="about-us">
        <h2>About Us</h2>
        <p>Safiri Nasi Company was founded in 2025 by a group of of passionate and ambitious individuals fueled with the motive of bringing to you luxury of travelling to the place of your choice, at your pace and time.
            It all started with an idea from one individual on a way that one could move from place to place with all the luxury he/she wants(something similar to travelling by plane) but Air services are too costful, so how could accomplish this? So he shared the idea with a few of his colleagues and to his surprise they were aboard with his idea. Their determination is unmatched as it took them only a few months to reach where it is now, There for having said all that we'd like to thank you all for choosing and trusting us, welcome aboard family and 'SAFIRI NASI'</p>
</section>

    <section class="additional-info">
            <h3>Why travel with us</h3>
            <p>Safari Nasi company is a new, current, stylish and modern bus company that has been founded with a group of young, ambitious and talented group of friends with the purpose of bringing to you the luxury of travelling wherever you want , whenever you want as if it where your own car!. Safiri Nasi provides you with various amenities, making you feel as if you're in heaven, from WiFi to Air Conditioning to Restroom Facilities, all At the price of what's in your pocket. So Why not Us!</p>
    </section>



    <footer>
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
   <!--script for booking-form-->
   <script>
    const fromSelect = document.getElementById('from');
    const toSelect = document.getElementById('to');
    const dateInput = document.getElementById('date');

    // Disable the option in "Travel To" that is selected in "Travel From"
    fromSelect.addEventListener('change', function() {
        const selectedValue = this.value;
        Array.from(toSelect.options).forEach(option => {
            option.disabled = (option.value === selectedValue);
        });
    });

    // Disable the option in "Travel From" that is selected in "Travel To"
    toSelect.addEventListener('change', function() {
        const selectedValue = this.value;
        Array.from(fromSelect.options).forEach(option => {
            option.disabled = (option.value === selectedValue);
        });
    });

    // Limit the date selection to today onward
    const today = new Date().toISOString().split('T')[0];
    dateInput.setAttribute('min', today);

    
</script>

</body>
</html>
