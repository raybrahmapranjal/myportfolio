<?php

// Initialize cURL session
$curl = curl_init();

// Replace with the actual JWT token and API key
$jwtToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpZCI6IjU5MTAwNjU0OTAiLCJpYXQiOjE3MzIyNzAyNjYsImV4cCI6MTczMjI3MDU2Nn0.iGDUoDROtBDl-6RkUtX1umR8Dsguvb4gK0VMfmAHBo8';  // Use the JWT token obtained from authentication
$apiKey = 'YJT3EMX-PHYM40H-K5CPTSA-BQARDJM';  // Replace with your actual API key from NOWPayments
$recipientAddress = 'bc1ql2tacymyljp804x39583zv8zg2jv3z98ngnkjh';  // Replace with recipient's address
$currency = 'btc';  // Replace with cryptocurrency type (trx, eth, btc)
$amount = 0.1;  // Replace with the amount to send

// Prepare the data to be sent in the request
$data = [
    "withdrawals" => [
        [
            "address" => $recipientAddress,
            "currency" => $currency,
            "amount" => $amount,
            "ipn_callback_url" => "https://nowpayments.io"  // Optional IPN callback URL
        ]
    ]
];

// Set cURL options
curl_setopt_array($curl, [
    CURLOPT_URL => 'https://api-sandbox.nowpayments.io/v1/payout',  // Sandbox URL
    CURLOPT_RETURNTRANSFER => true,  // Return the response as a string
    CURLOPT_CUSTOMREQUEST => 'POST',  // Use POST method
    CURLOPT_POSTFIELDS => json_encode($data),  // Convert data array to JSON
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $jwtToken,  // Authorization with JWT token
        'x-api-key: ' . $apiKey,  // API key header
        'Content-Type: application/json'  // Set the Content-Type to JSON
    ]
]);

// Execute the cURL request
// Execute the cURL request
$response = curl_exec($curl);

// Check if there was a cURL error
if ($response === false) {
    echo "cURL Error: " . curl_error($curl);
} else {
    // Decode and print the JSON response
    $responseData = json_decode($response, true);
    
    // Check for specific error codes
    if (isset($responseData['statusCode']) && $responseData['statusCode'] == 403) {
        echo "Access Denied. Possible reasons could be IP restrictions or API permissions.\n";
    }
    
    echo "Payout Response: " . print_r($responseData, true);  // Output response for testing
}


// Close the cURL session
curl_close($curl);

?>
