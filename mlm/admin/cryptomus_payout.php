<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cryptomus Payout</title>
</head>
<body>

    <!-- Payout button -->
    <button id="payout-button">Pay Now</button>

    <script>
        // When the button is clicked, we will fetch the payout result and handle it
        document.getElementById("payout-button").addEventListener("click", function() {
            // Send a request to the backend to initiate the payout
            fetch('xhr/cryptomus-payout')  // Replace with your actual PHP file path
                .then(response => response.json())
                .then(data => {
                    // Check if the payout was successful
                    if (data.status === 'success') {
                        alert('Payout created successfully. Transaction ID: ' + data.transaction_id);
                    } else if (data.status === 'error') {
                        // Display error if something went wrong in the backend
                        alert('Error: ' + data.message);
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
