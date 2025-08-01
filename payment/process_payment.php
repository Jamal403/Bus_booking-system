<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = $_POST['amount'];
    $phone_number = $_POST['phone_number'];
    $payment_method = $_POST['payment_method'];

    // Validate input
    if (empty($phone_number) || empty($payment_method)) {
        die("All fields are required.");
    }

    // Prepare to call the payment API (example pseudo-code, replace with actual API calls)
    switch ($payment_method) {
        case 'airtel_money':
            // Call Airtel Money API
            $response = processAirtelMoneyPayment($phone_number, $amount);
            break;
        case 'mpesa':
            // Call M-Pesa API
            $response = processMpesaPayment($phone_number, $amount);
            break;
        case 'tigopesa':
            // Call Tigo Pesa API
            $response = processTigoPesaPayment($phone_number, $amount);
            break;
        case 'halopesa':
            // Call HaloPesa API
            $response = processHaloPesaPayment($phone_number, $amount);
            break;
        default:
            die("Invalid payment method selected.");
    }

    // Handle the response (this is just a placeholder, implement actual logic based on API response)
    if ($response['status'] == 'success') {
        echo "<script>alert('Payment will be confirmed by admin please wait!!'); window.location.href='summary_page.php';</script>";
    } else {
        echo "<script>alert('Payment failed: " . $response['message'] . "'); window.history.back();</script>";
    }
}

// Example function placeholders
function processAirtelMoneyPayment($phone, $amount) {
    // Call Airtel Money API
    return ['status' => 'success', 'message' => 'Payment will be confirmed by admin please wait!'];
}

function processMpesaPayment($phone, $amount) {
    // Call M-Pesa API
    return ['status' => 'success', 'message' => 'Payment will be confirmed by admin please wait!'];
}

function processTigoPesaPayment($phone, $amount) {
    // Call Tigo Pesa API
    return ['status' => 'success', 'message' => 'Payment will be confirmed by admin please wait!'];
}

function processHaloPesaPayment($phone, $amount) {
    // Call HaloPesa API
    return ['status' => 'success', 'message' => 'Payment will be confirmed by admin please wait!'];
}
?>