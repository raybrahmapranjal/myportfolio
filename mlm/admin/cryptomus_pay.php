<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cryptomus Payment</title>
</head>
<body>

    <!-- Payment button -->
    <button id="payment-button">Pay Now</button>

    <script>
        // When the button is clicked, we will fetch the payment URL and redirect the user
        document.getElementById("payment-button").addEventListener("click", function() {
            // Send a request to the backend to get the payment URL
            fetch('xhr/cryptomus-pay')  // Replace with your actual PHP file path
                .then(response => response.json())
                .then(data => {
                    // Check if the payment URL was received successfully
                    if (data.payment_url) {
                        // Redirect the user to the payment URL
                        window.location.href = data.payment_url;
                    } else if (data.error) {
                        // Display error if something went wrong in the backend
                        alert('Error: ' + data.error);
                    } else {
                        alert('Unexpected response. Please try again.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                });
        });
    </script>

</body>
</html>
