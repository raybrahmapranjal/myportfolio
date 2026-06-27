<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);


require_once '../cryptomus/vendor/autoload.php'; 


const PAYOUT_KEY = 'R78EQuD2PO0b2ahbVhOof6O9ihMaMLN7FNXDJtj5GnkSqCQk02Illz930EitdvhVzBFJ3PH2KJEKOrXpBBoDzJajfHryy79vG3dZiA1ApuiP5ydBmeJl6aGrNSNrSGMJ'; // Your payout API key
const MERCHANT_UUID = '585d5143-afec-473e-ab1a-494ebed09543'; 


$payout = \Cryptomus\Api\Client::payout(PAYOUT_KEY, MERCHANT_UUID);


$data = [
    'amount' => '15',
    'currency' => 'USD',
    'network' => 'TRON',  
    'order_id' => '555321',
    'address' => 'TXguLRFtrAFrEDA17WuPfrxB84jVzJcNNV',
    'is_subtract' => '1', 
    'url_callback' => 'https://example.com/callback',  
];

try {
    $result = $payout->create($data);
    echo json_encode(['status' => 'success', 'message' => 'Payout created successfully', 'transaction_id' => $result['transaction_id']]);
} catch (\Cryptomus\Api\RequestBuilderException $e) {
    // Log the full exception for debugging
    error_log("Error creating payout: " . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

?>
