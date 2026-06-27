<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="cryptomus" content="585d5143" />
    <title>Cryptomus Payment Integration</title>
    <style>
        /* Simple styling for the button */
        .pay-button {
            background-color: #007BFF;
            color: white;
            padding: 15px 25px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
        }
        .pay-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h2>Pay with Cryptomus</h2>
    
    <!-- Pay Button -->
    <button class="pay-button" id="payButton">Pay Now</button>
    
    <script>
        // Payment URL (this should come from your server-side PHP after generating the payment link)
        const paymentUrl = 'https://pranjal.me/cryptomus_585d5143.html'; // Replace with the generated payment URL

        // Add click event to button
        document.getElementById('payButton').addEventListener('click', function() {
            // Redirect to Cryptomus payment page
            window.location.href = paymentUrl;
        });
    </script>
</body>
</html>
