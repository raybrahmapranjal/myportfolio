<?php
    // Bitcoin address
    $chl = "bitcoin:bc1q95wk8kuwqcu0chv3e8t3mmdpktm98czkqyxv8y"; // Bitcoin address with URI scheme (bitcoin:)

    // URL encode the Bitcoin address to ensure it's safe for the URL
    $chl_encoded = urlencode($chl);

    // QR Code Generator API URL (no need for cht or choe parameters)
    $qrcode_url = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . $chl_encoded;

    // Output the QR code image
    echo '<img src="' . $qrcode_url . '" alt="QR Code for Bitcoin Address" />';
?>
