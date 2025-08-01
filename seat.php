<?php
session_start();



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
        <section class="seat-selection" style="margin-bottom:200px;">
            <h2>Select Your  favourite Seat from our bus</h2>
            <div class="bus">


                <div class="row">

                    <div class="seat" onclick="toggleSeat(this)">2A</div>
                    <div class="seat" onclick="toggleSeat(this)">2B</div>
                    <div class="seat" onclick="toggleSeat(this)">2C</div>
                    <div class="seat" onclick="toggleSeat(this)">2D</div>
                </div>
                <div class="row">
                    <div class="seat" onclick="toggleSeat(this)">3A</div>
                    <div class="seat" onclick="toggleSeat(this)">3B</div>
                    <div class="seat" onclick="toggleSeat(this)">3C</div>
                    <div class="seat" onclick="toggleSeat(this)">3D</div>
                </div>
                    <div class="row">
                    <div class="seat" onclick="toggleSeat(this)">4A</div>
                    <div class="seat" onclick="toggleSeat(this)">4B</div>
                    <div class="seat" onclick="toggleSeat(this)">4C</div>
                    <div class="seat" onclick="toggleSeat(this)">4D</div>
                </div>
                <div class="row">
                    <div class="seat" onclick="toggleSeat(this)">5A</div>
                    <div class="seat" onclick="toggleSeat(this)">5B</div>
                    <div class="seat" onclick="toggleSeat(this)">5C</div>
                    <div class="seat" onclick="toggleSeat(this)">5D</div>
                </div>
                <div class="row">
                    <div class="seat" onclick="toggleSeat(this)">6A</div>
                    <div class="seat" onclick="toggleSeat(this)">6B</div>
                    <div class="seat" onclick="toggleSeat(this)">6C</div>
                    <div class="seat" onclick="toggleSeat(this)">6D</div>
                </div>
                <div class="row">
                    <div class="seat" onclick="toggleSeat(this)">7A</div>
                    <div class="seat" onclick="toggleSeat(this)">7B</div>
                    <div class="seat" onclick="toggleSeat(this)">7C</div>
                    <div class="seat" onclick="toggleSeat(this)">7D</div>
                </div>
                <div class="row">
                    <div class="seat" onclick="toggleSeat(this)">8A</div>
                    <div class="seat" onclick="toggleSeat(this)">8B</div>
                    <div class="seat" onclick="toggleSeat(this)">8C</div>
                    <div class="seat" onclick="toggleSeat(this)">8D</div>
                </div>
                <div class="row">
                    <div class="seat" onclick="toggleSeat(this)">9A</div>
                    <div class="seat" onclick="toggleSeat(this)">9B</div>
                    <div class="seat" onclick="toggleSeat(this)">9C</div>
                    <div class="seat" onclick="toggleSeat(this)">9D</div>
                </div>
                <div class="row">
                    <div class="seat" onclick="toggleSeat(this)">10A</div>
                    <div class="seat" onclick="toggleSeat(this)">10B</div>
                    <div class="seat" onclick="toggleSeat(this)">10C</div>
                    <div class="seat" onclick="toggleSeat(this)">10D</div>
                </div>
                <div class="row">
                    <div class="seat" onclick="toggleSeat(this)">11A</div>
                    <div class="seat" onclick="toggleSeat(this)">11B</div>
                    <div class="seat" onclick="toggleSeat(this)">11C</div>
                    <div class="seat" onclick="toggleSeat(this)">11D</div>
                </div>
                <div class="row">
                    <div class="seat" onclick="toggleSeat(this)">12A</div>
                    <div class="seat" onclick="toggleSeat(this)">12B</div>
                    <div class="seat" onclick="toggleSeat(this)">12C</div>
                    <div class="seat" onclick="toggleSeat(this)">12D</div>
                </div>
                <div class="row">
                    <div class="seat" onclick="toggleSeat(this)">13A</div>
                    <div class="seat" onclick="toggleSeat(this)">13B</div>
                    <div class="seat" onclick="toggleSeat(this)">13C</div>
                    <div class="seat" onclick="toggleSeat(this)">13D</div>
                </div>
                <div class="row last-row">

                    <div class="seat" onclick="toggleSeat(this)">14A</div>
                    <div class="seat" onclick="toggleSeat(this)">14B</div>
                    <div class="seat" onclick="toggleSeat(this)">14C</div>
                    <div class="seat" onclick="toggleSeat(this)">14D</div>
                    <div class="seat" onclick="toggleSeat(this)">14E</div>
                </div>
            </div>
            <button class="confirm-button" onclick="confirmSeats()">Confirm Selected Seats</button>
        </section>
    </div>
<!--form container-->
<div id="form-container" class="form-container" style="display: none;">
    <form action="confirm_booking.php" method="POST">
        <label for="fname">FIRST NAME:</label><br>
        <input type="text" id="fname" name="fname" placeholder="Enter your FIRST NAME" required><br>
        
        <label for="lname">LAST NAME:</label><br>
        <input type="text" id="lname" name="lname" placeholder="Enter your LAST NAME" required><br>
        
        <label for="contacts">CONTACTS:</label><br>
        <input type="tel" id="contacts" pattern="[+]{1}255[ ]?[6-7]{1}[0-9]{8}" title="Enter a valid phone number with country code (e.g., +255 6XXXXXXXX or +255 7XXXXXXXX)" name="phone_number" placeholder="Enter your contact (+255 6XXXXXXXX or +255 7XXXXXXXX)" required><br>
        
        <label for="email">EMAIL:</label><br>
        <input type="email" id="email" name="email" placeholder="Enter your EMAIL" required><br>
        
        <label for="boarding_point">BOARDING POINT:</label><br>
        <input type="text" id="boarding_point" name="boarding_point" placeholder="Enter your location for boarding" required><br>
        
        <label for="dropoff_point">DROPOFF POINT:</label><br>
        <input type="text" id="dropoff_point" name="dropoff_point" placeholder="Enter your location for dropping" required><br>
        
        <!-- Ensure these hidden fields have proper PHP values -->
        <input type="hidden" name="seat_number" value="<?php echo isset($seat_number) ? htmlspecialchars($seat_number) : ''; ?>">
        <input type="hidden" name="user_id" value="<?php echo isset($user_id) ? htmlspecialchars($user_id) : ''; ?>">
        <input type="hidden" name="reserved_at" value="<?php echo isset($reserved_at) ? htmlspecialchars($reserved_at) : ''; ?>">
        <input type="hidden" name="is_confirmed" value="<?php echo isset($is_confirmed) ? htmlspecialchars($is_confirmed) : ''; ?>">

        <button class="submit" type="submit">Submit</button>
        <button class="goBack" onclick="goBack()">Go Back</button>
    </form>

    
</div>

<footer style="height: 156px; margin-top:5px;">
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
<!--form container script-->
<script>
    function confirmSeats() {
        // Hide div 1
        document.getElementById('seat-selection').style.display = 'none';
        // Show div 2
        document.getElementById('form-container').style.display = 'block';
    }
    function goBack() {
        // Hide div 1
        document.getElementById('seat-selection').style.display = 'block';
        // Show div 2
        document.getElementById('form-container').style.display = 'none';
    }
</script>

<!--footer-->



<!--script for bus selection-->
<script>
    async function fetchSeatStatus(seat_number) {
    try {
        const response = await fetch(`check_seat.php?seat=${seat_number}`);
        const data = await response.json();
        return data.occupied;
    } catch (error) {
        console.error('Error fetching seat status:', error);
        return false; // Assume not occupied if there's an error
    }
}

async function updateSeats() {
    const seats = document.querySelectorAll('.seat');
    for (const seat of seats) {
        const seat_number = seat.innerText.trim();
        const occupied = await fetchSeatStatus(seat_number);
        if (occupied) {
            seat.classList.add('occupied');
            seat.onclick = null; // Disable clicking for occupied seats
        } else {
            seat.classList.remove('occupied');
            seat.onclick = () => toggleSeat(seat); // Re-enable click
        }
    }
}

async function toggleSeat(seat) {
    const seat_number = seat.innerText.trim();

    // Check if the seat is occupied
    const occupied = await fetchSeatStatus(seat_number);

    if (occupied) {
        alert(`Seat ${seat_number} is occupied.`);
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
}

// Initialize seat statuses when the page loads
window.onload = updateSeats;


        let selectedSeat = null;
        
        function toggleSeat(seat) {
            // Remove 'selected' class from previously selected seat
            if (selectedSeat && selectedSeat !== seat) {
                selectedSeat.classList.remove('selected');
            }
        
            // Toggle 'selected' class on the clicked seat
            if (seat === selectedSeat) {
                selectedSeat = null;
                seat.classList.remove('selected');
            } else {
                selectedSeat = seat;
                seat.classList.add('selected');
            }
        }
        
        function confirmSeats() {
            // Check if a seat is selected
            if (selectedSeat) {
                // If a seat is selected, continue with the query
                document.getElementById('seat-selection').style.display = 'none';
                document.getElementById('form-container').style.display = 'block';
            } else {
                // Provide feedback to the user that no seat is selected
                alert('Please select a seat before confirming.');
            }
        }
        
        function goBack() {
            document.getElementById('seat-selection').style.display = 'block';
            document.getElementById('form-container').style.display = 'none';
        }
        </script>
 

</body>
</html>
