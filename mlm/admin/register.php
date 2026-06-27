<?php 
session_start();
if ($_SESSION['this_user_id']) {
   include '../classes/Crud.php';
   $crud = new Crud();
   date_default_timezone_set("Asia/Kolkata");
   $today = date("Y-m-d");
   $time = date("H:i:s");
   
   $userID = $_SESSION['this_user_id'];
   $user_ref=$crud->Read("users","`id`=$userID");
   if($user_ref){
    $ref_id=$user_ref[0]['referral_id'];
    echo $ref_id;

   }
   
} 
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin-Bag | responsive register page</title>
    <!-- Bootstrap -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
    <!-- icheck -->
    <link href="assets/css/skins/all.css" rel="stylesheet" />
    <!-- slimscroll -->
    <link href="assets/css/jquery.slimscroll.css" rel="stylesheet" />
    <!-- Fontes -->
    <link href="assets/css/font-awesome.min.css" rel="stylesheet" />
    <link href="assets/css/simple-line-icons.css" rel="stylesheet" />
    <!-- all buttons css -->
    <link href="assets/css/buttons.css" rel="stylesheet" />
    <!-- animate css -->
    <link href="assets/css/animate.css" rel="stylesheet" />
    <!-- adminbag main css -->
    <link href="assets/css/main.css" rel="stylesheet" />
    <!-- dark theme css -->
    <link href="assets/css/dark.css" rel="stylesheet" />
    <!-- media css for responsive  -->
    <link href="assets/css/main.media.css" rel="stylesheet" />
     <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.7/dist/sweetalert2.min.css" rel="stylesheet">
    <!--[if lt IE 9]>
      <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
    <![endif]-->
    <!--[if lt IE 9]> <script src="dist/html5shiv.js"></script> <![endif]-->
  </head>
  <style type="text/css">
    .form-group {
  display: flex;
  flex-direction: column;
  align-items: flex-start; /* Aligns content to the left */
}

label {
  margin-bottom: 0.5rem; /* Optional: adds space between the label and input */
}

  </style>
  <body class="login">
    <div class="middle-box text-center loginscreen">
      <div class="widgets-container">
        <div>
          <!-- <h1 class="logo-name">SIGNUP</h1> -->
        </div>
        <h3>User Registration</h3>
        <!-- <p>Create account to see it in action.</p> -->

        <form
          action=""
          class="m-t"
          method="POST"
          enctype="multipart/form-data"
        >
          <div class="form-group">
            <label>Full Name</label>
            <input
              type="text"
             
              name="name"
              id="name"
              placeholder="Name"
              class="form-control"
            />
          </div>
          <div class="form-group">
            <label>Phone </label>
            <input
              type="phone"
              
              name="phone"
              id="phone"
              placeholder="Phone"
              class="form-control"
            />
          </div>
          <p class="text-left" id="phone-error"></p>
          <div class="form-group">
            <label>Email</label>
              <input
                  type="email"
                  
                  name="email"
                  id="email"
                  placeholder="Email"
                  class="form-control"
              />
          </div>
          <p class="text-left" id="email-error"></p>
          <div class="form-group">
            <label>Gender</label>
                <div class="col-md-10 text-left">
                  
                  <label class="mt-radio">
                  <input type="radio" class="iCheck" checked=""name="gender" id="gender" value="male" id="optionsRadios22" name="optionsRadios">
                  male </label>
                  <label class="mt-radio">
                  <input type="radio" class="iCheck" checked=""name="gender" id="gender" value="female" id="optionsRadios23" name="optionsRadios">
                  female </label>
                  <label class="mt-radio">
                  <input type="radio" class="iCheck" name="gender" id="gender" value="other" id="optionsRadios24" name="optionsRadios">
                  other </label>
                </div>
          </div>
          <div class="form-group">
            <label>Password</label>
            <input
              type="password"
             
              name="password"
              id="password"
              placeholder="Password"
              class="form-control"
            />
          </div>
          <div class="form-group">
            <label>Profile Image</label>
            <input
              type="file"
              name="image"
              id="image"
              placeholder="Profile Image"
              class="form-control"
            />
          </div>

          <div class="form-group">
            <img 
              id="responseImage" 
              width="200px" 
              height="250px"
              style="padding-top: 6px; border-radius: 18px; display: none;" 
              alt="Image Preview"
            />
          </div>


          <div class="form-group">
            <div class="i-checks text-left">
              <input type="checkbox" class="iCheck" indeterminate="true" />
              Agree the terms and policy
            </div>
          </div>
          <button class="btn aqua block full-width m-b" id="add-user" type="">
            Register
          </button>
          <p id="formErrorMessage" class="text-left" style="color: red"></p>
          <p class="text-muted text-center">
            <small>Already have an account?</small>
          </p>
          <a href="login.html" class="btn btn-sm btn-white btn-block">Login</a>
        </form>
        <p class="top15">
          <small>Admin-Bag is easy to use and customize &copy; 2016-2017</small>
        </p>
      </div>
    </div>
  </body>
  <!-- Go top -->
  <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
  <script src="assets/js/vendor/jquery.min.js"></script>
  <!-- icheck -->
  <script src="assets/js/vendor/icheck.js"></script>
  <!-- bootstrap js -->
  <script src="assets/js/vendor/bootstrap.min.js"></script>
  <!-- pace js -->
  <script src="assets/js/vendor/pace/pace.min.js"></script>
  <!-- main js -->
  <script src="assets/js/main.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    $(document).ready(function () {
      $(".i-checks").iCheck({
        checkboxClass: "icheckbox_square-red",
        radioClass: "iradio_square-green",
      });
    });
  </script>
  <script type="text/javascript">
  function readURL(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        // Show the image element
        $('#responseImage').show();
        // Set the source of the image
        $('#responseImage').attr('src', e.target.result);
      }
      reader.readAsDataURL(input.files[0]);
    } else {
      // Hide the image preview if no image is selected
      $('#responseImage').hide();
      $('#responseImage').attr('src', '');
    }
  }

  // Trigger the readURL function when a file is selected
  $("#image").change(function() {
    readURL(this);
  });
</script>

  <script>
$(document).ready(function () {
    
    $('#email').on('blur', function () {
        var email = $(this).val();
        $.ajax({
            url: 'xhr/validate-email', 
            type: 'POST',
            data: { email: email },
            success: function (response) {
                if (response === 'invalid') {
                    $('#email-error').text('Invalid Email address').css('color', 'red');
                    $("#add-user").prop("disabled", true);
                } else if (response === 'exists') {
                    $('#email-error').text('Email already exists').css('color', 'red');
                    $("#add-user").prop("disabled", true);
                } else {
                    $('#email-error').text('').css('color', ''); 
                    $("#add-user").prop("disabled", false);
                }
            }
        });
    });

    
    $('#phone').on('blur', function () {
    var phone = $(this).val();
        $.ajax({
            url: 'xhr/validate-phone', 
            type: 'POST',
            data: { phone: phone },
            success: function (response) {
                if (response === 'invalid') {
                    $('#phone-error').text('Invalid Phone Number').css('color', 'red');
                    $("#add-user").prop("disabled", true);
                } else if (response === 'exists') {
                    $('#phone-error').text('Phone Number already exists').css('color', 'red');
                    $("#add-user").prop("disabled", true);
                } else {
                    $('#phone-error').text('').css('color', ''); 
                    $("#add-user").prop("disabled", false);
                }
            }
        });
    });
});
</script>
<script>
        $(function () {
            $('#add-user').on('click', function (event) {
              // alert("Button clicked! Form submission will follow...");
                event.preventDefault();
                // Retrieve form values
                var name = $("#name").val();
                var email = $("#email").val();
                var phone = $("#phone").val();
                
                var gender = $("input[type=radio]:checked").val();
                var password = $("#password").val();
                var imageFile = $("#image")[0].files[0];
                

                // Creating a FormData object for file upload
                var formData = new FormData();
                formData.append('name', name);
                formData.append('email', email);
                formData.append('password', password);
                formData.append('phone', phone);
               
                formData.append('gender', gender);
             
                formData.append('image', imageFile);
          

                // Validating form fields
                if (name==null || name=='' ||email==null || email=='' || phone==null || phone==''||  password==null || password==''||  gender==null || gender==''  || imageFile==null || imageFile=='' ) {
                    $("#formErrorMessage").html("Fill all the details to continue ...");
                    $("#add-user").preventDefault;                  
                }else{
                // Displaying a loading spinner or message while processing the form               
                $("#formErrorMessage").html("");
                // Making an AJAX request to the server
                $.ajax({
                    type: "POST",
                    processData: false,
                    contentType: false,
                    cache: false,
                    dataType: "json",
                    url: "xhr/registration",
                    mimeType: 'multipart/form-data',
                    data: formData,
                    beforeSend:function(){
                        $("#add-student").hide();
                        // $("#add-student-dummy").show();
                    },
                    success: function (response) {
                        // Handle the response from the server
                        $("#add-user").show();
                        // $("#add-student-dummy").hide();
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                head: 'Registration successful',
                                // title:'Check your email for application process ',
                                showConfirmButton: true,
                                timer: 2000
                            }).then(function () {
                                window.location.href = 'create_payment_link';
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Registration failed',
                                html: `<span style="color: red;">${response.message}</span>`
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Request failed',
                            text: 'Something went wrong'
                        });
                    },
                    complete: function () {
                        // Re-enable the button after request completion
                        $("#add-user").prop("disabled", false);
                    }
                });
                }
                
            });
        });
    </script>
</html>
