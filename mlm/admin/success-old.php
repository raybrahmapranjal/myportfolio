<?php
// Function to get payment details from NOWPayments API using Order ID
function getPaymentDetails($order_id) {
    $api_key = "your_nowpayments_api_key";  // Replace with your actual API key
    $url = "https://api-sandbox.nowpayments.io/v1/payment/" . $order_id;  // Use Order ID for the API request

    // Initialize cURL session
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'x-api-key: ' . $api_key
    ));

    // Execute cURL request and capture the response
    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        echo "cURL Error: " . curl_error($ch);
    }
    curl_close($ch);

    // Decode the response JSON
    return json_decode($response, true);
}

// Check if order_id is passed in URL
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : null;

if ($order_id) {
    // Fetch the payment details
    $payment_details = getPaymentDetails($order_id);
    
    // Log the full response for debugging (for error log check)
    error_log("Payment Details Response: " . print_r($payment_details, true));
    
    if (isset($payment_details['status']) && $payment_details['status'] === 'finished') {
        // If payment is completed, extract payment details
        $payment_id = $payment_details['payment_id'];  // Payment ID from the response
        $amount_sent = $payment_details['amount_sent'];  // Amount sent by the user (cryptocurrency)
        $amount_received = $payment_details['amount_received'];  // Amount received by you (fiat currency)
        $status = $payment_details['status'];  // Payment status
        $pay_currency = $payment_details['pay_currency'];  // Cryptocurrency used (BTC, ETH, etc.)
        $price_currency = $payment_details['price_currency'];  // Fiat currency received (USD, EUR, etc.)
    } else {
        // Payment wasn't successful, show error message
        $error_message = "Payment not completed. Please check your payment status.";
    }
} else {
    // If order_id is not provided, show an error
    $error_message = "Invalid Order ID.";
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Payment Successful</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
  </head>
  <body class="login">
    <div class="wrapper-content">
        <div class="clearfix">
            <div class="text-center">
                <h1 style="color: #a6f2a6;font-weight: 600">Payment Successful</h1>
            </div>
        </div>
        <main>
            <div class="table-scrollable">
                <table class="table table-hover top15">
                    <thead>
                        <tr>
                            <th class="service">Payment ID</th>
                            <th class="desc">Order ID</th>
                            <th>Amount Sent</th>
                            <th>Amount Received</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($payment_details)) { ?>
                        <tr>
                            <td class="service"><?php echo $payment_id; ?></td>
                            <td class="desc"><?php echo $order_id; ?></td>
                            <td class="unit"><?php echo $amount_sent . " " . $pay_currency; ?></td>
                            <td class="qty"><?php echo $amount_received . " " . $price_currency; ?></td>
                            <td class="total"><?php echo ucfirst($status); ?></td>
                        </tr>
                        <?php } else { ?>
                        <tr>
                            <td colspan="5" class="text-center text-danger"><?php echo $error_message; ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script src="assets/js/vendor/jquery.min.js"></script>
    <script src="assets/js/vendor/bootstrap.min.js"></script>
  </body>
</html>
