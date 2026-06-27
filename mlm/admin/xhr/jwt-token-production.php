<?php
// Correct URL for the production environment
$curl = curl_init();
$email = "abcxyzs@protonmail.com";  // Replace with your actual email
$password = "iNTEGRITY21";  // Replace with your actual password

$data = [
    "email" => $email,
    "password" => $password
];

curl_setopt_array($curl, [
    CURLOPT_URL => 'https://api.nowpayments.io/v1/auth',  // Production environment endpoint
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json'  // Make sure the Content-Type is set correctly
    ]
]);

$response = curl_exec($curl);

if ($response === false) {
    echo "cURL Error: " . curl_error($curl);
} else {
    $responseData = json_decode($response, true);

    if (isset($responseData['token'])) {
        // Successfully received token
        $jwtToken = $responseData['token'];
        echo "JWT Token: " . $jwtToken;
    } else {
        // Display the error message if any
        echo "Error: " . $responseData['message'];
    }
}

curl_close($curl);
?>
