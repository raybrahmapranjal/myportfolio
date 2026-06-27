<?php 
session_start();
if (empty($_SESSION['this_user_id'])) {
   $_SESSION['errorLogin'] = "Access Denied!";
   header('location: 403');
   exit();
} else {
   include '../classes/Crud.php';
   $crud = new Crud();
   date_default_timezone_set("Asia/Kolkata");
   $today = date("Y-m-d");
   $time = date("H:i:s");
   $sessionName =  $_SESSION['this_user_username'];
   $userType = $_SESSION['userType'];
   $userID = $_SESSION['this_user_id'];

   
}

$filename = basename($_SERVER['PHP_SELF']);
$pathinfo = pathinfo($filename);
$pageName = basename($filename, '.' . $pathinfo['extension']);
$pageName = ucwords(str_replace("-", " ", $pageName)); 
$pageName = ucwords(str_replace("_", "", $pageName));
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="cryptomus" content="585d5143" />
    <title><?php echo $pageName;?>- Admin | dashboard</title>
    <!-- Bootstrap -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
    <!-- slimscroll -->
    <link href="assets/css/jquery.slimscroll.css" rel="stylesheet" />
    <!-- project -->
    <link href="assets/css/project.css" rel="stylesheet" />
    <!--timeline_horizontal-->
    <link rel="stylesheet" href="assets/css/horizontalTimeLine.css" />
    <!--flotCart-->
    <link href="assets/css/flotCart.css" rel="stylesheet" />
    <!-- dataTables -->
    <link href="assets/css/buttons.dataTables.min.css" rel="stylesheet" />
    <link href="assets/css/dataTables.bootstrap.min.css" rel="stylesheet" />
    <link href="assets/css/responsive.dataTables.min.css" rel="stylesheet" />
    <link href="assets/css/fixedHeader.dataTables.min.css" rel="stylesheet" />
    <!-- Fontes -->
    <link href="assets/css/font-awesome.min.css" rel="stylesheet" />
    <link href="assets/css/simple-line-icons.css" rel="stylesheet" />
    <link href="assets/css/buttons.css" rel="stylesheet" />
    <!-- animate css -->
    <link href="assets/css/animate.css" rel="stylesheet" />
    <!-- adminbag main css -->
    <link href="assets/css/main.css" rel="stylesheet" />
    <!-- dark theme css -->
    <link href="assets/css/dark.css" rel="stylesheet" />
    <!-- media css for responsive  -->
    <link href="assets/css/main.media.css" rel="stylesheet" />
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>