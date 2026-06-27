<?php 

session_start();

if (isset($_SESSION['userType'])) {

    if ($_SESSION['userType'] == 'ADMIN') {
       
        header("location: ../index");
        exit(); 
    } else {
        
        header("location: ../login"); 
        exit(); 
    }
} 
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin | responsive login page html</title>
    <!-- Bootstrap -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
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
    <!--[if lt IE 9]>
      <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
    <![endif]-->
    <!--[if lt IE 9]> <script src="dist/html5shiv.js"></script> <![endif]-->
  </head>
  <body class="login">
    <div class="middle-box text-center loginscreen">
      <div class="widgets-container">
        <div>
          <h1 class="logo-name">ADMIN</h1>
        </div>
        <h3>Welcome to Admin Login</h3>
        <p style="color: red"><?php if (isset($_SESSION['errorLogin'])) {
              echo $_SESSION['errorLogin'];
              unset($_SESSION['errorLogin']);

            } 
                
            ?>
              
          </p>
        <form
          action="session/session"
          class="top15" method="POST"
        >
          <div class="form-group">
            <input
              type="email"
              required=""name="email"
              placeholder="Email"
              class="form-control"
            />
          </div>
          <div class="form-group">
            <input
              type="password"
              required=""name="password"
              placeholder="Password"
              class="form-control"
            />
          </div>
          <button class="btn aqua block full-width bottom15" type="submit">
            Login
          </button>
          <a href="forgot_password.html"><small>Forgot password?</small></a>
          <p class="text-muted text-center">
            <!-- <small>Do not have an account?</small> -->
          </p>
          <!-- <a href="register.html" class="btn btn-sm btn-white btn-block"
            >Create an account</a
          > -->
        </form>
        <p class="top15">
          <!-- <small>Admin-Bag is easy to use and customize &copy; 2016-2017</small> -->
        </p>
      </div>
    </div>
  </body>
</html>
