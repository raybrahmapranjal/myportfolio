<?php

$api_url = "https://api-sandbox.nowpayments.io/v1/invoice";

$api_key = "6BAKZF4-68DMY6J-G0YZHGN-NB8BBX2"; 

$data = array(
    "price_amount" => 50,  
    "price_currency" => "usd",  
    "pay_currency" => "btc",  
    "order_id" => "TestOrder-123",  
    "order_description" => "Test Product", 
    // "ipn_callback_url" => "https://yourwebsite.com/ipn_callback",  
    "success_url" => "http://localhost/mlm/admin/success", 
    "cancel_url" => "http://localhost/mlm/admin/fail.html", 

);


$ch = curl_init();

// Set cURL options
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));  
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'x-api-key: ' . $api_key,  
    'Content-Type: application/json' 
));


$response = curl_exec($ch);

if ($response === false) {
    echo "cURL error: " . curl_error($ch);
    curl_close($ch);
    exit;
}


$response_data = json_decode($response, true);
curl_close($ch);

if (isset($response_data['invoice_url'])) {
   
    echo "Test Invoice Created! Redirecting to payment page...";
    header("Location: " . $response_data['invoice_url']);
    exit();
} else {
  
    echo "Error: " . (isset($response_data['message']) ? $response_data['message'] : 'Unknown error');
}
?>
