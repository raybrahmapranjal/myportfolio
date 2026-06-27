<?php
$apiKey = '6BAKZF4-68DMY6J-G0YZHGN-NB8BBX2';  // Your Sandbox API Key from NOWPayments
$walletAddress = 'bc1ql2tacymyljp804x39583zv8zg2jv3z98ngnkjh';  // Replace with your Trust Wallet address
$amount = 0.01;  // Amount in crypto (e.g., 0.01 BTC)
$cryptoCurrency = 'bitcoin';  // Cryptocurrency (e.g., bitcoin)

$requestData = [
    'price_amount' => $amount,
    'price_currency' => 'USD', 
    "pay_currency" => "btc", // USD equivalent
    'pay_currency' => $cryptoCurrency,  // Cryptocurrency type (e.g., bitcoin)
    'order_id' => 'order_' . time(),
    'destination' => $walletAddress,  // Trust Wallet address
    'callback_url' => 'YOUR_CALLBACK_URL',  // Optional callback URL for payment status
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://api-sandbox.nowpayments.io/v1/invoice');  // Use the sandbox API URL
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $apiKey,
    'Content-Type: application/json',
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));

$response = curl_exec($ch);
if (curl_errno($ch)) {
    echo json_encode(['errorMessage' => curl_error($ch)]);
    exit;
}

curl_close($ch);
$responseData = json_decode($response, true);

if (isset($responseData['invoice_url'])) {
    echo json_encode(['invoice_url' => $responseData['invoice_url']]);  // Return the invoice URL for payment
} else {
    echo json_encode(['errorMessage' => 'Failed to create the invoice.']);
}
?>
