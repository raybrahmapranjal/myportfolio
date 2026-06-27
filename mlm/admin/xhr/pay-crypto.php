<?php


$curl = curl_init();

$jwtToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpZCI6IjU5MTAwNjU0OTAiLCJpYXQiOjE3MzI3OTA1NzAsImV4cCI6MTczMjc5MDg3MH0.jDSyHZBn-Kn1Rs3Na2jCAbcs7sHI58r4kRzKxw2ybIw';  // Use the JWT 
$apiKey = 'YJT3EMX-PHYM40H-K5CPTSA-BQARDJM'; 
$recipientAddress = 'bc1q95wk8kuwqcu0chv3e8t3mmdpktm98czkqyxv8y'; 
$currency = 'btc';  
$amount = 0.1; 

$data = [
    "withdrawals" => [
        [
            "address" => $recipientAddress,
            "currency" => $currency,
            "amount" => $amount,
            // "ipn_callback_url" => "https://api.nowpayments.io/v1/payout?batch_id=123456789&status=sending&order_by=id&order=asc&date_from&date_to&limit=20&page=0" 
        ]
    ]
];

// Set cURL options
curl_setopt_array($curl, [
    CURLOPT_URL => 'https://api-sandbox.nowpayments.io/v1/payout',  
    CURLOPT_RETURNTRANSFER => true, 
    CURLOPT_CUSTOMREQUEST => 'POST',  
    CURLOPT_POSTFIELDS => json_encode($data),  
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $jwtToken, 
        'x-api-key: ' . $apiKey, 
        'Content-Type: application/json' 
    ]
]);


$response = curl_exec($curl);

if ($response === false) {
    echo "cURL Error: " . curl_error($curl);
} else {
   
    $responseData = json_decode($response, true);

    
    if (isset($responseData['statusCode']) && $responseData['statusCode'] == 403) {
        echo "Access Denied. Possible reasons could be IP restrictions or API permissions.\n";
    }

    echo "Payout Response: " . print_r($responseData, true);
}

curl_close($curl);

?>
