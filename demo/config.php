<?php
    // Blockonmics API stuff
    $apikey = "OWX9hRPBW9wyzTmZcrkdsOlwMCzjbFDsaZpTPjlj6Oc";
    $url = "https://www.blockonomics.co/api/";
    
    $options = array( 
        'http' => array(
            'header'  => 'Authorization: Bearer '.$apikey,
            'method'  => 'POST',
            'content' => '',
            'ignore_errors' => true
        )   
    );

    // Connection info
    $conn = mysqli_connect("localhost", "u355669643_admin", "cryp_Admin@123", "u355669643_blockonomics"); // enter your info
?>