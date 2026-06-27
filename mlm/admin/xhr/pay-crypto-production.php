<?php

// Initialize cURL session
$curl = curl_init();

// Replace with the actual JWT token and API key
$jwtToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpZCI6IjU0MDI1MTExMjYiLCJpYXQiOjE3MzIyNjg3NjgsImV4cCI6MTczMjI2OTA2OH0.ZNYTpZODaf4-iD91OR05ag1WM_qct9SEj_9UVsUgQiw';  // Use the JWT token obtained from authentication
$apiKey = '6W1ZTXV-6144PEZ-GVHQW72-PFMC42E';  // Replace with your actual API key from NOWPayments
$recipientAddress = 'bc1ql2tacymyljp804x39583zv8zg2jv3z98ngnkjh';  // Replace with recipient's address
$currency = 'btc';  // Replace with cryptocurrency type (trx, eth, btc)
$amount = 200;  // Replace with the amount to send

// Prepare the data to be sent in the request
$data = [
    "withdrawals" => [
        [
            "address" => $recipientAddress,
            "currency" => $currency,
            "amount" => $amount,
            "ipn_callback_url"=> "https://nowpayments.io"
        ]
    ]
];

// Set cURL options
curl_setopt_array($curl, [
    CURLOPT_URL => 'https://api.nowpayments.io/v1/payout',  // Production URL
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
$response = curl_exec($curl);

// Check if there was a cURL error
if ($response === false) {
    echo "cURL Error: " . curl_error($curl);
} else {
    // Decode and print the JSON response
    $responseData = json_decode($response, true);
    echo "Payout Response: " . print_r($responseData, true);
}

// Close the cURL session
curl_close($curl);

?>
