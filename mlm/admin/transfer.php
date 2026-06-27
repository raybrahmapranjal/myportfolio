<?php

// If the form has been submitted, process the payout
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $walletAddress = $_POST['walletAddress'];  // User's wallet address
    $amount = $_POST['amount'];                // Amount to send in cryptocurrency (e.g., 0.01 BTC)
    $cryptoCurrency = $_POST['cryptoCurrency'];  // Cryptocurrency type (e.g., 'btc', 'eth', 'ltc')

    // Define your API Key and credentials
    $api_key = "6BAKZF4-68DMY6J-G0YZHGN-NB8BBX2";  // Replace with your NOWPayments API key
    $email = "abcxyzs@protonmail.com";  // Replace with your registered email
    $password = "Integrity@1";  // Replace with your registered password

    $auth_url = "https://api-sandbox.nowpayments.io/v1/auth";  // URL to get JWT token (sandbox for testing)
    $api_url = "https://api-sandbox.nowpayments.io/v1/payout";  // Sandbox URL for testing. Use production URL in production

    // Step 1: Obtain the JWT Token
    $requestData = json_encode([
        "email" => $email,  // Provide your registered email
        "password" => $password  // Provide your registered password
    ]);

    // Initialize cURL for JWT token retrieval
    $ch = curl_init();

    // Set cURL options for the authentication request
    curl_setopt_array($ch, [
        CURLOPT_URL => $auth_url,  // Authentication API URL
        CURLOPT_RETURNTRANSFER => true,  // Return the response as a string
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',  // POST request
        CURLOPT_POSTFIELDS => $requestData,  // JSON-encoded request data
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',  // Specify the content type
        ],
    ]);

    // Execute the cURL request and capture the response
    $response = curl_exec($ch);

    // Check for errors
    if ($response === false) {
        echo json_encode(["errorMessage" => "cURL error: " . curl_error($ch)]);
        curl_close($ch);
        exit;
    }

    // Get the HTTP status code
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    // Check if the HTTP code is 200 (OK)
    if ($httpCode != 200) {
        echo json_encode(["errorMessage" => "Failed to retrieve JWT token. HTTP Status Code: " . $httpCode . " Response: " . $response]);
        curl_close($ch);
        exit;
    }

    // Decode the response to get the JWT token
    $responseData = json_decode($response, true);

    // Check if the response contains the JWT token
    if (isset($responseData['token'])) {
        // Successfully retrieved the JWT token
        $jwt_token = $responseData['token'];
        curl_close($ch);
    } else {
        // Handle the error (if token is not present)
        echo json_encode(["errorMessage" => "Failed to retrieve JWT token. Response: " . json_encode($responseData)]);
        curl_close($ch);
        exit;
    }

    // Step 2: Use the JWT Token to make the Payout API Request
    // Prepare the request data for the payout API
    $requestData = json_encode([
        "currency" => $cryptoCurrency,          // Cryptocurrency for the payout (e.g., 'btc', 'eth')
        "amount" => $amount,                    // Amount to send in the specified cryptocurrency
        "payout_address" => $walletAddress,     // User's wallet address
        "payment_id" => "payout_" . time(),     // Unique identifier for the payment
        "ipn_callback_url" => "https://yourwebsite.com/ipn_callback",  // Optional IPN callback URL
    ]);

    // Initialize cURL for the payout request
    $ch = curl_init();

    // Set cURL options for the payout request
    curl_setopt_array($ch, [
        CURLOPT_URL => $api_url,  // Payout API URL
        CURLOPT_RETURNTRANSFER => true,  // Return the response as a string
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',  // POST request
        CURLOPT_POSTFIELDS => $requestData,  // JSON-encoded request data
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $jwt_token,  // Include the JWT token in the Authorization header
            'Content-Type: application/json',  // Specify the content type
        ],
    ]);

    // Execute the cURL request and capture the response
    $response = curl_exec($ch);

    // Check for errors
    if ($response === false) {
        echo json_encode(["errorMessage" => "cURL error: " . curl_error($ch)]);
        curl_close($ch);
        exit;
    }

    // Get the HTTP status code
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    // Check if the HTTP code is 200 (OK)
    if ($httpCode != 200) {
        echo json_encode(["errorMessage" => "Failed to create payout. HTTP Status Code: " . $httpCode . " Response: " . $response]);
        curl_close($ch);
        exit;
    }

    // Decode the response from JSON
    $responseData = json_decode($response, true);

    // Check if the response contains the necessary information
    if (isset($responseData['status']) && $responseData['status'] == 'success') {
        // Successfully initiated the payout, return the payout details
        echo json_encode([
            'status' => 'success',
            'payout_id' => $responseData['payout_id'],  // Payout ID
            'amount_sent' => $responseData['amount'],  // Amount sent
            'payout_address' => $responseData['payout_address'],  // Payout address
            'payment_id' => $responseData['payment_id'],  // Unique payment ID
        ]);
    } else {
        // If there's an issue with the payout, return an error message
        echo json_encode([
            'errorMessage' => isset($responseData['message']) ? $responseData['message'] : 'Failed to create the payout.'
        ]);
    }

    curl_close($ch);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Payout Request</title>
</head>
<body>
    <h1>Request Cryptocurrency Payout</h1>
    <form method="POST" action="">
        <label for="amount">Amount:</label>
        <input type="text" name="amount" required><br><br>

        <label for="cryptoCurrency">Cryptocurrency:</label>
        <select name="cryptoCurrency" required>
            <option value="btc">Bitcoin (BTC)</option>
            <option value="eth">Ethereum (ETH)</option>
            <option value="ltc">Litecoin (LTC)</option>
        </select><br><br>

        <label for="walletAddress">Wallet Address:</label>
        <input type="text" name="walletAddress" required><br><br>

        <input type="submit" value="Create Payout Request">
    </form>

    <?php
    // Display response from the POST request
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $responseData = json_decode($response, true);
        if (isset($responseData['status']) && $responseData['status'] == 'success') {
            echo "<h2>Payout Request Success</h2>";
            echo "<p>Payout ID: " . $responseData['payout_id'] . "</p>";
            echo "<p>Amount Sent: " . $responseData['amount_sent'] . "</p>";
            echo "<p>Payout Address: " . $responseData['payout_address'] . "</p>";
            echo "<p>Payment ID: " . $responseData['payment_id'] . "</p>";
        } else {
            echo "<p style='color: red;'>Error: " . $responseData['errorMessage'] . "</p>";
        }
    }
    ?>
</body>
</html>
