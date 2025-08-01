<?php
session_start();

// Check if the session variables are set
if (isset($_SESSION['from'], $_SESSION['to'], $_SESSION['date'])) {
    $source = $_SESSION['from'];
    $destination = $_SESSION['to'];
    $date = $_SESSION['date'];
} else {
    echo "<div class='error-message'>Journey details are incomplete. Please go back and complete the booking process.</div>";
    exit;
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "booking_system";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user_id from the POST request or session
$user_id = $_POST['user_id'] ?? $_SESSION['user_id'] ?? null;
if (!$user_id) {
    echo "<div class='error-message'>User information not provided. Please go back and complete the booking process.</div>";
    exit;
}

// Fetch user details from the database
$sql = "SELECT user_name, phone_number, email FROM user WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $full_name = $user['user_name'];
    $phone_number = $user['phone_number'];
    $email = $user['email'];
} else {
    echo "<div class='error-message'>User information could not be retrieved.</div>";
    exit;
}

// Fetch route details from the schedule and route tables based on source and destination
$route_sql = "
    SELECT s.departure_time, s.arrival_time, s.fare, r.source, r.destination 
    FROM schedule s 
    JOIN route r ON s.route_id = r.route_id 
    WHERE r.source = ? AND r.destination = ?";
$route_stmt = $conn->prepare($route_sql);
$route_stmt->bind_param("ss", $source, $destination);
$route_stmt->execute();
$route_result = $route_stmt->get_result();

if ($route_result->num_rows > 0) {
    $route = $route_result->fetch_assoc();
    $departure_time = $route['departure_time'];
    $arrival_time = $route['arrival_time'];
    $fare = $route['fare'];
} else {
    echo "<div class='error-message'>Route information could not be retrieved.</div>";
    exit;
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Summary</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .summary-container {
            max-width: 600px;
            margin: 50px auto;
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        p {
            font-size: 16px;
            line-height: 1.5;
            margin: 10px 0;
        }
        strong {
            color: #555;
        }
        .summary-details {
            margin-bottom: 20px;
        }
        .proceed-btn {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-align: center;
        }
        .proceed-btn:hover {
            background-color: #0056b3;
        }
        .error-message {
            color: red;
            font-weight: bold;
            text-align: center;
            margin-top: 20px;
        }

        @media print {
            /* Hide specific details and buttons when printing */
            .print-hide {
                display: none;
            }

            /* Add custom footer text */
            .print-footer {
                display: block;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                text-align: center;
                font-size: 12px;
                color: #000;
            }
        }

        /* Default styles */
        .print-footer {
            display: none;
        }
    </style>
    <!-- Include jsPDF library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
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

<div class="summary-container">
    <h2>Booking Summary</h2>
    <div class="summary-details">
        <p><strong>Name:</strong> <?php echo htmlspecialchars($full_name); ?></p>
        <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($phone_number); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
        <p><strong>From:</strong> <?php echo htmlspecialchars($source); ?></p>
        <p><strong>To:</strong> <?php echo htmlspecialchars($destination); ?></p>
        <p><strong>Departure Time:</strong> <?php echo htmlspecialchars($departure_time); ?></p>
        <p><strong>Arrival Time:</strong> <?php echo htmlspecialchars($arrival_time); ?></p>
        <p><strong>Fare:</strong> Tshs <?php echo htmlspecialchars($fare); ?>/=</p>
    </div>

    
    <form action="#" method="POST">
        <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user_id); ?>">
        <input type="hidden" name="source" value="<?php echo htmlspecialchars($source); ?>">
        <input type="hidden" name="destination" value="<?php echo htmlspecialchars($destination); ?>">
        <input type="hidden" name="date" value="<?php echo htmlspecialchars($date); ?>">
        <p class="print-hide"><strong>Pay to:</strong> +255-711-400-145</p>
        <p class="print-hide"><strong>name of company:</strong> SAFIRI NASI ONLINE SERVICES</p>

        <!-- Button to proceed to payment and download summary -->
        <button type="button" class="print-hide" onclick="confirmPayment()">download ticket while admin confirms</button>
        
    </form>
</div>
<div class="print-footer">Safiri Nasi Online Services</div>

<script>
async function confirmPayment() {
    // Simulate payment processing
    alert('wait to be confirmed by the admin,you will get feedback  soon from +255711400145 ');
    // Download the summary as a PDF
    await downloadSummary();
}

async function downloadSummary() {
    const { jsPDF } = window.jspdf;

    // Create a new instance of jsPDF
    const doc = new jsPDF();

    // Get the summary content, excluding elements with the 'print-hide' class
    const content = document.querySelector('.summary-container').cloneNode(true);
    content.querySelectorAll('.print-hide').forEach(el => el.remove());

    // Get the content as a string
    const summaryContent = content.innerText;

    // Add the summary content to the PDF
    doc.text(summaryContent, 10, 10);

    // Add custom footer text
    doc.text('Safiri Nasi Online Services', 10, doc.internal.pageSize.height - 10);

    // Save the PDF
    doc.save('booking-ticket.pdf');
}
</script>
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