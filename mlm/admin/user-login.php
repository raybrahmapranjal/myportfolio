<?php 

session_start();

if (isset($_SESSION['userType'])) {

    if ($_SESSION['userType'] == 'user') {
       
        header("location: ../index");
        exit(); 
    } else {
        
        header("location: ../user-login"); 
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
    <title>Admin-Bag | responsive login page html</title>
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
  <body class="login-layout-full login">
    <div class="page-brand-info">
      <div class="brand">
        <img class="brand-img" src="assets/images/w-logo.png" alt="..." />
      </div>
      <p class="font-size-20">
        Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
        tempor incididunt ut labore et dolore magna aliqua.
      </p>
    </div>
    <div class="loginColumns">
      <div>
        <h1 class="logo-name">SMBT</h1>
      </div>
      <h3>User Login</h3>
      <p style="color: red"><?php if (isset($_SESSION['errorLogin'])) {
              echo $_SESSION['errorLogin'];
              unset($_SESSION['errorLogin']);

            } 
                
            ?>
              
          </p>
      <!-- <p>
        fully responsive admin dashboard template built with Bootstrap
        Framework, HTML5 and CSS3, Media query.
      </p>
      <p>Login in. To see it in action.</p> -->
      <form
        action="session/user-session"
        class="top15"
        method="POST"
      >
        <div class="form-group">
          <input
            required=""
            name="email"
            placeholder="Email"
            class="form-control"
            type="email"
          />
        </div>
        <div class="form-group">
          <input
            required=""
            name="password"
            placeholder="Password"
            class="form-control"
            type="password"
          />
        </div>
        <button class="btn aqua block full-width bottom15" type="submit">
          Login
        </button>
        <a href="forgot_password.html"><small>Forgot password?</small></a>
        <p class="text-muted text-center">
          <small>Do not have an account?</small>
        </p>
        <a href="register" class="btn btn-sm btn-white btn-block"
          >Create an account</a
        >
      </form>
      <p class="copyR">
        <small>SmartBTR &copy; 2024</small>
      </p>
    </div>
  </body>
</html>
