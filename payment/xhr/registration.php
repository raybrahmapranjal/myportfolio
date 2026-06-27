<?php
session_start();
include '../../classes/Crud.php';

$crud = new Crud();
date_default_timezone_set("Asia/Kolkata");
$today = date("Y-m-d");
$time = date("H:i:s");
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['phone'])) {
    // Validate and sanitize inputs
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $salt = '}#f4ga~g%7hjg4&j(7mk?/!bj30ab-wi=6^7-$^R9F|GK5J#E6WT;IO[JN'; // random string

    $hash = hash('sha512', $password . $salt);

    $gender = $_POST['gender'];
   
    // File uploads
    $image = $_FILES["image"];
    

    // Validation and upload error handling
    if ($image["error"] != 0 ) {
        echo json_encode(['status' => 'error', 'message' => 'Error uploading files']);
        exit;
    }

    // File type validation
    $allowedImageTypes = ['jpg', 'jpeg', 'png', 'gif'];
    
    $imageFileType = strtolower(pathinfo($image["name"], PATHINFO_EXTENSION));
   
    if (!in_array($imageFileType, $allowedImageTypes)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid file type']);
        exit;
    }

    // File upload directory
    $targetDir = "uploads/";

    // Unique file names
    $imageFileName = md5(uniqid()) . '.' . $imageFileType;
   

    // Paths to save files
    $imagePath = $targetDir . $imageFileName;
   

    // Move files to the target directory
    if (move_uploaded_file($image["tmp_name"],"../".$imagePath)) {
        // Check if email or phone already exists
        $registration1 = $crud->Read("users", "`phone`='$phone'");
        $registration2 = $crud->Read("users", "`user_email`='$email'");

        if ($registration1) {
            echo json_encode(['status' => 'error', 'message' => 'Phone number already exists']);
            exit;
        } elseif ($registration2) {
            echo json_encode(['status' => 'error', 'message' => 'Email already exists']);
            exit;
        }
         $countStudents = $crud->Count("users","1");
        if ($countStudents>0) {
                   $id=$countStudents+1;
                }else{
                    $id=1;
                }
            $registration_id = "SMBT" .date('Y') . $id ;
            //  $dob = '2024-04-08';
            

        // Data to be inserted
        $data = [
            'referral_id' => $registration_id,
            'user_name' => $name,
            'user_email' => $email,
            'phone' => $phone,
            'password' => $hash,
            'gender' => $gender,
             'userType'=>'user',
            'profile_img' => $imagePath,
            'joining_date' =>$today
            
        ];


        // Create new record
        $create = $crud->Create($data, "users");

        if ($create) {
            // $to = $email;
            // $from = "no-reply@sitinternational.org";
            // $subject = "Registration Successful: SIT International";
            // // $message = "<h2>Mail Received!</h2>";
            // $message .= "<p style='font-size:16px; line-height:18px'>Dear $name, <br><br>We are pleased to inform you that your application for registration at SmartBTR Institute of Technology International has been successfully received and processed. Congratulations on taking this important step towards furthering your education and career goals.<br><br> Your registration details have been duly noted, and you are now officially enrolled for the upcoming academic session. We appreciate the time and effort you invested in completing the application process.<br><br> Kindly use the following details to login to our portal:<br><br>

            //     Registration ID: <b>$registration_id</b><br>
            //     Password: <b>$birth_date</b><br><br><b>To complete your enrollment process, please log in to sitinternational.org and apply for your desired course.</b><br><br>Please ensure to keep this acknowledgment email for your records. It contains important information regarding your registration.<br><br>Once again, congratulations on your successful registration. We look forward to welcoming you to SmartBTR Institute of Technology International and wish you every success in your academic pursuits.<br><br>Best regards,<br><br>Admission Team,<br>SmartBTR Institute of Technology International</p>";

            // $header = "From:SIT International <" . $from . "> \r\n";
            // $header .= "MIME-Version: 1.0 \r\n";
            // $header .= "Content-type: text/html;charset=UTF-8 \r\n";

            // $result = mail($to, $subject, $message, $header);
            echo json_encode(['status' => 'success', 'message' => 'Registration successful']);
            exit;
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error during registration']);
            exit;
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error while uploading files']);
        exit;
    }
}
?>
