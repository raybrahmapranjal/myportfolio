<?php
// Set your NOWPayments API Key
$apiKey = '6BAKZF4-68DMY6J-G0YZHGN-NB8BBX2';

// Initialize cURL session
$ch = curl_init();

// Set cURL options
curl_setopt($ch, CURLOPT_URL, 'https://api.nowpayments.io/v1/currencies');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $apiKey
]);

// Execute the cURL request
$response = curl_exec($ch);

// Check if cURL request was successful
if(curl_errno($ch)) {
    echo 'Error:' . curl_error($ch);
    exit();
}

// Get HTTP response code
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
if ($httpCode != 200) {
    echo "Error: Received HTTP code $httpCode from API.";
    exit();
}

// Close cURL session
curl_close($ch);

// Decode the JSON response
$data = json_decode($response, true);

// Check if the API returned success
if(isset($data['success']) && $data['success'] === true) {
    $currencies = $data['currencies'];
} else {
    $currencies = [];
    echo "Failed to fetch cryptocurrencies. Response: " . $response; // Display the raw response for debugging
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Cryptocurrency</title>
</head>
<body>
    <h1>Select Cryptocurrency</h1>

    <!-- Dropdown for selecting a cryptocurrency -->
    <select id="cryptoDropdown">
        <option value="">Select a cryptocurrency</option>
        <?php if (!empty($currencies)): ?>
            <?php foreach ($currencies as $crypto): ?>
                <option value="<?php echo $crypto['currency_code']; ?>">
                    <?php echo $crypto['currency_name']; ?> (<?php echo $crypto['currency_code']; ?>)
                </option>
            <?php endforeach; ?>
        <?php else: ?>
            <option value="">No cryptocurrencies found</option>
        <?php endif; ?>
    </select>

</body>
</html>
