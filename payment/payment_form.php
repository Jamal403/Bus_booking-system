<?php

session_start();
/*
if(isset($_SESSION['from']) && isset($_SESSION['to']) && isset($_SESSION['date']) && isset($_SESSION['route_id']))
{
 $source = $_SESSION['from'];
 $dest = $_SESSION['to'];
 $route_id = $_SESSION['route_id'];
 $date = $_SESSION['date'];
} 


*/
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .payment-container {
            max-width: 400px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .payment-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .payment-container label {
            display: block;
            margin-bottom: 8px;
        }
        .payment-container input, 
        .payment-container select,
        .payment-container button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .payment-container button {
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
        }
        .payment-container button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<?php
// Database connection
require 'dbconnect.php'; // Ensure this file contains your database connection details

// Retrieve the schedule_id from the request (you might get this from a session or URL parameter)
$schedule_id = isset($_GET['schedule_id']) ? intval($_GET['schedule_id']) : 0;

// Check if schedule_id is valid
if ($schedule_id > 0) {
    // Query to fetch the fare
    $query = "SELECT fare FROM schedule WHERE schedule_id = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $schedule_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if a fare was found
    if ($row = $result->fetch_assoc()) {
        $fare = $row['fare'];
    } else {
        $fare = 0; // Default or error value
    }

    // Close the statement and connection
    $stmt->close();
    $mysqli->close();
} else {
    $fare = 0; // Default or error value
}
?>

<?php if ($fare > 0): ?>
    <div class="payment-container">
        <h2>Complete Your Payment</h2>
        <form action="process_payment.php" method="POST">
            
            <label for="amount">Amount (TZS)</label>
            <input type="number" id="amount" name="amount" required readonly value="<?php echo htmlspecialchars($fare); ?>">

            <label for="phone_number">Phone Number</label>
            <input type="tel" id="phone_number" name="phone_number" pattern="(\+255[0-9]{9}|0[0-9]{9})" placeholder="e.g. 0754000000 or +255123456789" required>

            <label for="payment_method">Payment Method</label>
            <select id="payment_method" name="payment_method" required>
                <option value="airtel_money">Airtel Money</option>
                <option value="mpesa">M-Pesa</option>
                <option value="tigopesa">Tigo Pesa</option>
                <option value="halopesa">HaloPesa</option>
            </select>

            <button type="submit">Pay Now</button>
        </form>
    </div>
<?php else: ?>
    <div class="payment-container">
        <h2>Error</h2>
        <p>Unable to retrieve fare information. Please try again later.</p>
    </div>
<?php endif; ?>

</body>
</html>