<?php
// Enable error reporting for debugging (optional, remove in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Include Cryptomus SDK autoload (make sure the path is correct)
require_once '../cryptomus/vendor/autoload.php'; // Adjust this to your SDK path

// Set up API keys and merchant UUID
const PAYMENT_KEY = 'your_payment_key';  // Replace with your actual Cryptomus API key
const MERCHANT_UUID = '585d5143-afec-473e-ab1a-494ebed09543';  // Replace with your actual Merchant UUID

// Create an instance of the payment client
$payment = \Cryptomus\Api\Client::payment(PAYMENT_KEY, MERCHANT_UUID);

// Data for creating the payment
$data = [
    'amount' => '10',  // Amount in USD
    'currency' => 'USD',  // Currency code (USD, EUR, etc.)
    'network' => 'TRX',  // Network (TRX, BTC, ETH, etc.)
    'order_id' => 'order_12345',  // Unique Order ID
    'url_return' => 'https://example.com/return',  // URL to redirect after payment
    'url_callback' => 'https://example.com/callback',  // URL for callback
];

try {
    // Create the payment using the Cryptomus API
    $result = $payment->create($data);
    $paymentUrl = $result['url'];  // This URL will direct to Cryptomus UI for payment

    // Return the payment URL as a JSON response
    echo json_encode(['payment_url' => $paymentUrl]);
} catch (\Cryptomus\Api\RequestBuilderException $e) {
    // Return error message if something went wrong
    echo json_encode(['error' => $e->getMessage()]);
}
?>
