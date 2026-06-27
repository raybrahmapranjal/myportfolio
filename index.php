<?php
  if(!file_exists("visitors.txt")){
    $counter = 0;
    file_put_contents("visitors.txt", $counter);
  } else {
    $counter = (int)file_get_contents("visitors.txt");
    $counter++;
    file_put_contents("visitors.txt", $counter);
  }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="cryptomus" content="585d5143" />
        <!-- required meta -->
        <meta charset="utf-8">
        
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <!-- #favicon -->
        <link rel="shortcut icon" href="assets/images/prfavicon.png" type="image/x-icon">
        <link rel="icon" href="assets/images/prfavicon.png" type="image/png">
        <!-- #title -->
            <title>Pranjal Brahma Ray | Web Developer, Android Developer</title>
            <meta name="description" content="Pranjal offers the best web development services in Gossaigaon. He specialize in creating custom websites that drive results. Contact him today!">
            <meta name="author" content="Pranjal Brahma Ray">
            <meta name="keywords" content="Best Web Development in BTR,best  developer in btr,best web developer,best developer in btc,best developer in gossaigaon,best developer in kokrajhar,website design in gossaigaon,website design in kokrajhar,website design in btr,website design in btc,webdeveloper in btr, webdeveloper in btc, webdeveloper in gossaigaon,webdeveloper in kokrajhar,kokrajhar webdeveloper,gossaigaon webdeveloper,btr webdeveloper,btc webdeveloper, online website design, gossaigaon website designer,gossaigaon webdeveloper,kokrajhar website designer,kokrajhar website developer,gossaigaon website developer,best webdeveloper in gossaigaon, best webdeveloper in kokrajhar, best webdeveloper in btr,best webdeveloper in btc">
        <!-- ==== css dependencies start ==== -->
        <!-- bootstrap five css -->
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
        <!-- bootstrap icons css -->
        <link rel="stylesheet" href="assets/css/bootstrap-icons.min.css">
        <!-- material icons css -->
        <link rel="stylesheet" href="assets/css/material-icons.css">
        <!-- font awesome six css -->
        <link rel="stylesheet" href="assets/css/all.min.css">
        <!-- nice select css -->
        <link rel="stylesheet" href="assets/css/nice-select.css">
        <!-- magnific popup css -->
        <link rel="stylesheet" href="assets/css/magnific-popup.css">
        <!-- slick css -->
        <link rel="stylesheet" href="assets/css/slick.css">
        <!-- odometer css -->
        <link rel="stylesheet" href="assets/css/odometer.css">
        <!-- ==== / css dependencies end ==== -->
        <!-- main css -->
        <link rel="stylesheet" href="assets/css/main.min.css">
        <link rel="stylesheet" href="assets/css/custom.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    </head>
    <body>
        
               
        
        <!-- ==== preloader start ==== -->
        <div id="preloader">
            <div id="loader"></div>
        </div>
        <!-- ==== / preloader end ==== -->
        <!-- ==== mouse cursor drag start ==== -->
        <div class="mouseCursor cursor-outer"></div>
        <div class="mouseCursor cursor-inner">
            <span>Drag</span>
        </div>
        <!-- ==== / mouse cursor drag end ==== -->
        <!-- ==== page wrapper start ==== -->
        <div class="my-app">
            <!-- ==== header start ==== -->
            <header class="header">
                <div class="primary-navbar" data-background="assets/images/header-bg.png">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <nav class="navbar p-0">
                                    <div class="navbar__logo">
                                        <a href="index.html" aria-label="home page" title="logo">
                                            <!-- <img src="assets/images/logo.png" alt="Image"> -->
                                            <h3>PRANJAL.ME</h3><br>
                                             
                                        </a>
                                        <!--<p>Visitors: <?php echo $counter;?> </p>-->
                                    </div>
                                    <div class="navbar__menu">
                                        <ul class="navbar__list">
                                            <li class="navbar__item navbar__item--has-children nav-fade">
                                                 <a href="index.php">Home</a>
                                            <li class="navbar__item nav-fade">
                                                <a href="#about">About Me</a>
                                            </li>
                                            <li class="navbar__item navbar__item--has-children nav-fade">
                                                <a href="#portfolio">My Portfolio</a>
                                            </li>
                                            <li class="navbar__item navbar__item--has-children nav-fade">
                                                <a href="#works">My Works</a>
                                            </li>
                                            
                                            <li class="navbar__item nav-fade">
                                                <a href="#contact">Contact</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="navbar__options">
                                        <button class="open-mobile-info animated-bar d-none d-xl-flex" aria-label="toggle offset info" title="open offset info">
                                            <span class="bar-line"></span>
                                        </button>
                                        <button class="open-mobile-menu animated-bar d-flex d-xl-none" aria-label="toggle mobile menu" title="open mobile menu">
                                            <span class="bar-line"></span>
                                        </button>
                                    </div>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!-- ==== mobile menu start ==== -->
            <div class="mobile-menu d-block d-xl-none">
                <nav class="mobile-menu__wrapper">
                    <div class="mobile-menu__header nav-fade">
                        <div class="mobile-menu__logo"></div>
                        <button aria-label="close mobile menu" class="close-mobile-menu">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                    <div class="mobile-menu__list"></div>
                    <!-- <div class="mobile-menu__social social nav-fade">
                        <a
                            href="https://www.facebook.com/"
                            target="_blank"
                            aria-label="share us on facebook"
                            title="facebook"
                            class="fb"
                        >
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a
                            href="https://www.twitter.com/"
                            target="_blank"
                            aria-label="share us on twitter"
                            title="twitter"
                            class="tw"
                        >
                            <i class="bi bi-linkedin"></i>
                        </a>
                        <a
                            href="https://www.youtube.com/"
                            class="yt"
                            target="_blank"
                            aria-label="share us on youtube"
                            title="youtube"
                        >
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                        <a
                            href="https://www.instagram.com/"
                            target="_blank"
                            aria-label="share us on instagram"
                            title="instagram"
                            class="in"
                        >
                            <i class="bi bi-instagram"></i>
                        </a>
                    </div> -->
                </nav>
            </div>
            <div class="mobile-menu__backdrop"></div>
            <!-- ==== / mobile menu end ==== -->
            <!-- ==== offset info start ==== -->
                <div class="menu">
                    <button aria-label="close off canvas" class="off-canvas-close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                    <div class="menu-inner">
                        <div class="gallery">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <section class="about-me fade-wrapper">
                            <div class="container">
                                <div class="row gaper">
                                    
                                    <div class="col-12 col-lg-12 col-xxl-12">
                                        <div class="banner__meta fade-top">
                                            <div class="banner__meta-single bg-grd-one">
                                               
                                                <div class="content">
                                                    <h4 class="title-md ">
                                                        Get in touch 
                                                        <br>
                                                        <span id="textTyped" class="text-quaternary text-capitalize"></span>
                                                    </h4>
                                                </div>
                                                <div class="dert">
                                                    <p class="text-quaternary text-md">Follow Me</p>
                                                    <div class="social justify-content-start">
                                                        <a href="https://www.linkedin.com/in/pranjal-brahma-ray-1a211926b/" class="tw" target="_blank">
                                                            <i class="fa-brands fa-linkedin"></i>
                                                        </a>
                                                        <a href="https://wa.me/8134000271" class="in" target="_blank">
                                                            <i class="fa-brands fa-whatsapp"></i>
                                                        </a>
                                                        <a href="https://github.com/raybrahmapranjal" class="fb" target="_blank">
                                                            <i class="fa-brands fa-github"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </section>

                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <!-- ==== offset info end ==== -->
            <!-- ==== / header end ==== -->
            <div id="smooth-wrapper">
                <div id="smooth-content">
                    <main>
                        <!-- ==== banner start ==== -->
                        <section class="banner">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="banner__inner">
                                            <div class="banner__meta">
                                                <div class="banner__meta-single bg-grd-one">
                                                    <div class="thumb">
                                                        <img src="assets/images/pr.jpg" alt="Image">
                                                    </div>
                                                    <div class="content">
                                                        <p class="title-sm fw-7">
                                                            <a href="#about">Pranjal Brahma Ray</a>
                                                        </p>
                                                        <p class="text-sm text-quaternary d-flex align-items-center fw-7">
                                                            <span class="circle-image-background_address">
                                                                <i class="fa-solid fa-briefcase"></i>
                                                            </span><span class="company-info">Web Developer at <a href="https://smartbtr.com" target="_blank">SmartBTR Private Limited</a></span>
                                                        </p>
                                                        <p class="text-sm text-quaternary d-flex align-items-center fw-7">
                                                            <span class="circle-image-background_address2">
                                                                <i class="fa-solid fa-location-dot"></i>
                                                            </span>
                                                            
                                                            Lives in Gossaigaon, Kokrajhar
                                                        </p>
                                                        <p class="text-sm text-quaternary d-flex align-items-center fw-7">
                                                            <span class="circle-image-background_address3">
                                                                <i class="fa-solid fa fa-phone"></i>
                                                            </span>
                                                            
                                                            +91 8134000271
                                                        </p>
                                                        <p class="text-sm text-quaternary d-flex align-items-center fw-7">
                                                            <span class="circle-image-background_address4">
                                                                <i class="fa-solid fa fa-envelope"></i>
                                                            </span>
                                                            
                                                            pranjal12roy@gmail.com
                                                        </p>
                                                    </div>
                                                    <hr>
                                                    <div class="social justify-content-start">
                                                         <a href="https://www.linkedin.com/in/pranjal-brahma-ray-1a211926b/" class="tw" target="_blank">
                                                            <i class="fa-brands fa-linkedin"></i>
                                                        </a>
                                                        <a href="https://wa.me/8134000271" class="in" target="_blank">
                                                            <i class="fa-brands fa-whatsapp"></i>
                                                        </a>
                                                        <a href="https://github.com/raybrahmapranjal" class="fb" target="_blank">
                                                            <i class="fa-brands fa-github"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="banner__meta-btn">
                                                    <a href="#contact" class="fw-7 text-capitalize rt-btn">
                                                        Hire Me
                                                        <i class="fa-solid fa-circle-arrow-right"></i>
                                                    </a>
                                                </div>
                                                <div class="banner__meta-btn">
                                                    <button aria-label="download my cv" class="fw-7 text-capitalize rt-btn" id="downloadCv">
                                                        Download Resume
                                                        <i class="fa-solid fa-cloud-arrow-down"></i>
                                                    </button>
                                                </div>
                                                <p class="text-senary tertiary-text">
                                                    &copy; 2023. All Rights Reserved.
                                                    
                                                </p>
                                            </div>
                                            <div class="banner__content">
                                                <div class="banner__content-single bg-grd-two">
                                                    <h4 class="title-xxl  fw-5 title-anim">
                                                         PRANJAL ,
                                                        <br>
                                                       
                                                        <div class="stack" style="--stacks: 3;">
                                                            <span style="--index: 0;">WEB DEVELOPER</span>
                                                            <span style="--index: 1;">WEB DEVELOPER</span>
                                                            <span style="--index: 2;">WEB DEVELOPER</span>
                                                        </div>
                                                    </h4>

                                                    <p>
                                                      I am Pranjal Brahma Ray a passionate full stack web developer and android developer with expertise in creating high-quality and efficient web applications and mobile applications with years of experience in the field. I have strong analytical and problem-solving skills, combined with I attention to detail and commitment to quality. I have ability to work collaboratively with clients and team members, and my dedication to delivering projects on time and within budget, ensure that I consistently exceeds expectations.
                                                    </p>
                                                    <hr>
                                                    <div class="cta">
                                                        <div class="cta-single">
                                                            <p class="d-flex align-items-center">
                                                                <i class="fa-solid fa-check"></i>
                                                                <span>3+</span>
                                                            </p>
                                                            <p class="text-uppercase text-quaternary text-sm">YEARS EXPERIENCE</p>
                                                        </div>
                                                        <div class="cta-single">
                                                            <p class="d-flex align-items-center">
                                                                <i class="fa-solid fa-check"></i>
                                                                <span>15+</span>
                                                            </p>
                                                            <p class="text-uppercase text-quaternary text-sm">CLIENTS WORLD WIDE</p>
                                                        </div>
                                                        <div class="cta-single">
                                                            <p class="d-flex align-items-center">
                                                                <i class="fa-solid fa-check"></i>
                                                                <span>15+</span>
                                                            </p>
                                                            <p class="text-uppercase text-quaternary text-sm">TOTAL PROJECTS</p>
                                                        </div>
                                                        <div class="cta-single">
                                                            <a href="#contact" class="fw-7 text-capitalize anim-btn">
                                                                <span class="btn-anim"> Hire Me</span>
                                                                <span class="btn-m">hire me</span>
                                                                <i class="fa-solid fa-circle-arrow-right"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="banner__content-study pt-60 fade-wrapper"id="portfolio">
                                                    <div class="title-animation position-relative d-flex align-items-center justify-content-center">
                                                        <div class="overflow-hidden position-relative">
                                                            <h2 class="fw-5 text-white title-xl">My</h2>
                                                        </div>
                                                        <div class="overflow-hidden position-relative">
                                                            <h2 class="fw-5 text-quinary title-xl">Portfolio</h2>
                                                        </div>
                                                    </div>
                                                    <div class="banner__content-study__inner">
                                                        <div class="banner__content-study__single fade-top">
                                                            <div class="tag">
                                                                <a href="https://bmtt.in/">Tourism Website </a>
                                                                <!-- <a href="case-study-single.html">
                                                                    Client Review
                                                                    <i class="bi bi-play"></i>
                                                                </a> -->
                                                            </div>
                                                            <div class="content d-flex align-items-center justify-content-between">
                                                                <div class="content__left">
                                                                    <h3 class="title-lg">
                                                                        <a href="https://bmtt.in/">Blue Mountain Tours and Travels</a>
                                                                    </h3>
                                                                </div>
                                                                <div class="content__right">
                                                                    <p class="text-sm text-capitalize">
                                                                        <a href="https://bmtt.in/">Sikkim and Darjeeling</a>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="case-study-hover d-none d-md-block" data-background="assets/images/projects/project1.png"></div>
                                                        </div>
                                                        <div class="banner__content-study__single fade-top">
                                                            <div class="tag">
                                                                <a href="https://araddhanursery.in">E-commerce Website</a>
                                                                <!-- <a href="case-study-single.html">
                                                                    Client Review
                                                                    <i class="bi bi-play"></i>
                                                                </a> -->
                                                            </div>
                                                            <div class="content d-flex align-items-center justify-content-between">
                                                                <div class="content__left">
                                                                    <h3 class="title-lg">
                                                                        <a href="https://araddhanursery.in">Araddha Nursery and Agricultural Farm</a>
                                                                    </h3>
                                                                </div>
                                                                <div class="content__right">
                                                                    <p class="text-sm text-capitalize">
                                                                        <a href="https://araddhanursery.in">Gossaigaon, Kokrajhar</a>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="case-study-hover d-none d-md-block" data-background="assets/images/projects/araddha.png"></div>
                                                        </div>
                                                        <div class="banner__content-study__single fade-top">
                                                            <div class="tag">
                                                                <a href="https://btrjobportal.com/">Governmental Website</a>
                                                                <!-- <a href="case-study-single.html">
                                                                    Client Review
                                                                    <i class="bi bi-play"></i>
                                                                </a> -->
                                                            </div>
                                                            <div class="content d-flex align-items-center justify-content-between">
                                                                <div class="content__left">
                                                                    <h3 class="title-lg">
                                                                        <a href="https://btrjobportal.com/">Bodoland Job Portal</a>
                                                                    </h3>
                                                                </div>
                                                                <div class="content__right">
                                                                    <p class="text-sm text-capitalize">
                                                                        <a href="https://btrjobportal.com/">SEED, BTR</a>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="case-study-hover d-none d-md-block" data-background="assets/images/projects/job.png"></div>
                                                        </div>
                                                        <div class="banner__content-study__single fade-top">
                                                            <div class="tag">
                                                                <a href="https://seedbtr.com/">Governmental Website</a>
                                                               <!--  <a href="case-study-single.html">
                                                                    Client Review
                                                                    <i class="bi bi-play"></i>
                                                                </a> -->
                                                            </div>
                                                            <div class="content d-flex align-items-center justify-content-between">
                                                                <div class="content__left">
                                                                    <h3 class="title-lg">
                                                                        <a href="https://seedbtr.com/">Skill Employment and Entrepreneurship Department</a>
                                                                    </h3>
                                                                </div>
                                                                <div class="content__right">
                                                                    <p class="text-sm text-capitalize">
                                                                        <a href="https://seedbtr.com/">SEED, BTR</a>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="case-study-hover d-none d-md-block" data-background="assets/images/projects/seed.png"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="banner__content-about pt-60 fade-wrapper"id="about">
                                                    <div class="title-animation position-relative d-flex align-items-center justify-content-center">
                                                        <div class="overflow-hidden position-relative">
                                                            <h2 class="fw-5 text-white title-xl">About</h2>
                                                        </div>
                                                        <div class="overflow-hidden position-relative">
                                                            <h2 class="fw-5 text-quinary title-xl">Me</h2>
                                                        </div>
                                                    </div>
                                                    <div class="banner__content-about-inner">
                                                        <h3 class="title-xxl text-capitalize fw-4 title-anim">
                                                            Hi i'm Pranjal,
                                                            <!-- <span class="fw-7">Web Designer</span> -->
                                                            I
                                                            work as a
                                                            <span class="span-block">Web Developer</span>
                                                            @
                                                            <img class="SmartBTR" src="assets/images/icons/logo.png" alt="Description of the image">
                                                           <!--  <span class="fw-7">
                                                                in
                                                                Brooklyn
                                                            </span>
                                                            . -->
                                                        </h3>
                                                        <div class="bn-about-thumb fade-top">
                                                            <img src="assets/images/pr.jpg" alt="Image">
                                                            <!-- <a href="https://www.linkedin.com/in/pranjal-brahma-ray-1a211926b/" class="tw" target="_blank">
                                                            <i class="fa-brands fa-linkedin"></i>
                                                            </a> -->
                                                        </div>
                                                        <!-- <div class="bn-about__content fade-top">
                                                            <div class="bn-about__content-left">
                                                                <h3 class="title-lg">Awwwards.</h3>
                                                            </div>
                                                            <div class="bn-about__content-right">
                                                                <ul>
                                                                    <li>site of the day portfolio (2020)</li>
                                                                    <li>best website content (2021)</li>
                                                                    <li>up labs contest winning (2022)</li>
                                                                    <li>site of the day portfolio (2020)</li>
                                                                </ul>
                                                            </div>
                                                        </div> -->
                                                    </div>
                                                </div>
                                                <div class="banner__history fade-wrapper">
                                                    <h3 class="title-xl">History</h3>
                                                    <div class="banner__history-single fade-top">
                                                        <div class="lefter">
                                                            <h2 class="title-lg">Now</h2>
                                                        </div>
                                                        <div class="righter">
                                                            <h2 class="title-lg">Full Stack Senior Web Developer</h2>
                                                            <p>SmartBTR Private Limited</p>
                                                        </div>
                                                    </div>
                                                    <div class="banner__history-single fade-top">
                                                        <div class="lefter">
                                                            <h2 class="title-lg">2022</h2>
                                                        </div>
                                                        <div class="righter">
                                                            <h2 class="title-lg">Web Developer</h2>
                                                            <p>SmartBTR Private Limited</p>
                                                        </div>
                                                    </div>
                                                    <div class="banner__history-single fade-top">
                                                        <div class="lefter">
                                                            <h2 class="title-lg">2021</h2>
                                                        </div>
                                                        <div class="righter">
                                                            <h2 class="title-lg">Teacher , Computer Science</h2>
                                                            <p>Computer Department, Sapatgram College</p>
                                                        </div>
                                                    </div>
                                                    <div class="banner__history-single fade-top">
                                                        <div class="lefter">
                                                            <h2 class="title-lg">2020</h2>
                                                        </div>
                                                        <div class="righter">
                                                            <h2 class="title-lg">Completed, MCA </h2>
                                                            <p>Bodoland University, Kokrajhar</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="banner__sidebar fade-wrapper">
                                                <div class="banner__sidebar-single bg-grd-two">
                                                    <h5 class="title-sm">My Specializations</h5>
                                                    <div class="banner__sidebar-special fade-top">
                                                        <a href="javascript:void(0);">
                                                            <span class="service-info">
                                                                <span class="fw-5">Web Development</span>
                                                                <span class="text-sm">15+ Projects</span>
                                                            </span>
                                                            <span class="circle-image-background">
                                                                 <img src="assets/images/icons/web.png" alt="Web Development Image">
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="banner__sidebar-special fade-top">
                                                        <a href="javascript:void(0);">
                                                            <span class="service-info">
                                                                <span class="fw-5">Android Development</span>
                                                                <span class="text-sm">2+ years</span>
                                                            </span>
                                                             <span class="circle-image-background2">
                                                                 <img src="assets/images/icons/icon4.png" alt="Web Development Image">
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="banner__sidebar-special fade-top">
                                                        <a href="javascript:void(0);">
                                                            <span class="service-info">
                                                                <span class="fw-5">My SQL</span>
                                                                <span class="text-sm">2+ years</span>
                                                            </span>
                                                             <span class="circle-image-background3">
                                                                 <img src="assets/images/icons/data.png" alt="Web Development Image">
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="banner__sidebar-special fade-top">
                                                        <a href="javascript:void(0);">
                                                            <span class="service-info">
                                                                <span class="fw-5">JAVA</span>
                                                                <span class="text-sm">2+ years</span>
                                                            </span>
                                                             <span class="circle-image-background4">
                                                                 <img src="assets/images/icons/java.png" alt="Web Development Image">
                                                            </span>
                                                        </a>
                                                    </div>
                                                     <div class="banner__sidebar-special fade-top">
                                                        <a href="javascript:void(0);">
                                                            <span class="service-info">
                                                                <span class="fw-5">PHP</span>
                                                                <span class="text-sm">4+ years</span>
                                                            </span>
                                                             <span class="circle-image-background5">
                                                                 <img src="assets/images/icons/php.png" alt="Web Development Image">
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="banner__sidebar-single bg-grd-two">
                                                    <h5 class="title-sm">Education & Experience</h5>
                                                    <div class="banner__sidebar-experience fade-top">
                                                        <div class="time-frame">
                                                            <span class="text-xs">2022</span>
                                                            <span class="text-xs">-</span>
                                                            <span class="text-xs">Present</span>
                                                        </div>
                                                        <p class="designation text-quaternary">Web Developer</p>
                                                        <p class="ins-name text-quaternary text-xs">SmartBTR</p>
                                                    </div>
                                                    <div class="banner__sidebar-experience fade-top">
                                                        <div class="time-frame">
                                                            <span class="text-xs">2020</span>
                                                            <!-- <span class="text-xs">-</span>
                                                            <span class="text-xs">Present</span> -->
                                                        </div>
                                                        <p class="designation text-quaternary">Masters in Computer Applications(M.C.A)</p>
                                                        <p class="ins-name text-quaternary text-xs">Bodoland University</p>
                                                    </div>
                                                    <div class="banner__sidebar-experience fade-top">
                                                        <div class="time-frame">
                                                            <span class="text-xs">2016</span>
                                                            <!-- <span class="text-xs">-</span>
                                                            <span class="text-xs">Present</span> -->
                                                        </div>
                                                        <p class="designation text-quaternary">Graduation(B.Sc, Chemistry )</p>
                                                        <p class="ins-name text-quaternary text-xs">Gossaigaon College(Gauhati University)</p>
                                                    </div>
                                                    <div class="banner__sidebar-experience fade-top">
                                                        <div class="time-frame">
                                                            <span class="text-xs">2012</span>
                                                            <!-- <span class="text-xs">-</span>
                                                            <span class="text-xs">Present</span> -->
                                                        </div>
                                                        <p class="designation text-quaternary">Class 10+2</p>
                                                        <p class="ins-name text-quaternary text-xs">Anundoram Borooah Academy(AHSEC)</p>
                                                    </div>
                                                    <div class="banner__sidebar-experience fade-top">
                                                        <div class="time-frame">
                                                            <span class="text-xs">2009</span>
                                                            <!-- <span class="text-xs">-</span>
                                                            <span class="text-xs">Present</span> -->
                                                        </div>
                                                        <p class="designation text-quaternary">HSLC</p>
                                                        <p class="ins-name text-quaternary text-xs">St.Anthony's E.M High School(SEBA)</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tag-t">
                                <h2>PRANJAL</h2>
                            </div>
                        </section>
                        <!-- ==== / banner end ==== -->
                        <!-- ==== image view start ==== -->
                        <div class="img-view pt-120" id="works">
                            <div class="img-view__wrapper img-view__left">
                                <div class="img-view__single">
                                    <img src="assets/images/projects/iti.png" alt="Image">
                                </div>
                                <div class="img-view__single">
                                    <img src="assets/images/projects/seed.png" alt="Image">
                                </div>
                                <div class="img-view__single">
                                    <img src="assets/images/projects/iti.png" alt="Image">
                                </div>
                                <div class="img-view__single">
                                    <img src="assets/images/projects/seed.png" alt="Image">
                                </div>
                                <div class="img-view__single">
                                    <img src="assets/images/projects/project1.png" alt="Image">
                                </div>
                                <div class="img-view__single">
                                    <img src="assets/images/projects/araddha.png" alt="Image">
                                </div>
                                <div class="img-view__single">
                                    <img src="assets/images/projects/logo.png" alt="Image">
                                </div>
                            </div>
                            <div class="img-view__wrapper img-view__right">
                                <div class="img-view__single">
                                    <img src="assets/images/projects/project1.png" alt="Image">
                                </div>
                                <div class="img-view__single">
                                    <img src="assets/images/projects/seed2.png" alt="Image">
                                </div>
                                <div class="img-view__single">
                                    <img src="assets/images/projects/logo.png" alt="Image">
                                </div>
                                <div class="img-view__single">
                                    <img src="assets/images/projects/employ.png" alt="Image">
                                </div>
                                <div class="img-view__single">
                                    <img src="assets/images/projects/iti.png" alt="Image">
                                </div>
                                <div class="img-view__single">
                                    <img src="assets/images/projects/employ.png" alt="Image">
                                </div>
                                <div class="img-view__single">
                                    <img src="assets/images/projects/logo.png" alt="Image">
                                </div>
                            </div>
                        </div>
                        <!-- ==== / image view end ==== -->
                    </main>

                    <!-- ==== footer start ==== -->

                    <footer class="footer pt-120" id="contact">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                    <div class="footer__intro d-flex align-items-center justify-content-center flex-column flex-sm-row justify-content-sm-between flex-wrap">
                                        <h2 class="title-xl text-quaternary fw-4 title-anim">Let's Work Together</h2>
                                        <h5 class="title-sm">SEND ME A MESSAGE</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <div class="col-12">
                                    <div class="footer__content text-center pt-120 pb-120">
                                        <h2 class="light-title-xl text-uppercase fw-5">
                                            <a href="mailto:pranjal12roy@gmail.com" class="animated-text">pranjal12roy@gmail.com</a>
                                        </h2>
                                    </div>
                                </div>
                            </div>
                            <!-- ==== contact start ==== -->
                        <section class="section contact-m fade-wrapper">
                            <div class="container">
                                
                                <div class="row">
                                    <div class="col-12">
                                        <div class="map-wrapper">
                                            <div class="row gaper">
                                                
                                                <div class="col-12 col-lg-12">
                                                    <div class="contact-main__form  fade-top">
                                                        <h3>Feel Free to Send me a mail</h3>
                                                        <form action="#" method="POST" class="section__content-cta" id="myForm">
                                                            <div class="group-wrapper">
                                                                <div class="group-input">
                                                                    <input type="text" name="name" id="name" placeholder="Name">
                                                                </div>
                                                                <div class="group-input">
                                                                    <i class="email-message" id="email-message"></i>
                                                                    <input type="email" name="email" id="email" placeholder="Email">
                                                                </div>
                                                            </div>
                                                            <div class="group-input">
                                                                <select class="subject" name="subject" id="select" type="select">
                                                                    <option data-display="Subject"selected>Subject</option>
                                                                    <option value="Web Development">Web Development</option>
                                                                    <option value="Android Development">Android Development</option>
                                                                    <option value="Other Projects">Other Projects</option>
                                                                </select>
                                                            </div>
                                                            <div class="group-input">
                                                                <textarea name="message" id="message" placeholder="Message"></textarea>
                                                            </div>
                                                               <div class="form-cta justify-content-start">
                                                                <button type="button" id="contactSubmit" class="btn" onclick="submitForm()">Send Message</button>
                                                                <i class="error-message" style="color: red;"></i>
                                                                
                                                                 
                                                                </div>
                                                               
                                                    
                                                        </form>
                                                      <!-- Toast message container -->
                                                        <div class="toast" id="toast"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- ==== / contact end ==== -->
                        </div>
                        <div class="footer__copyright" data-background="assets/images/footer-bg.png">
                            <div class="container">
                                <div class="row align-items-center gaper">
                                    <div class="col-12 col-lg-8">
                                        <div class="footer__copyright-text text-center text-lg-start">
                                            <p class="text-senary tertiary-text">
                                                &copy;
                                                <span id="copyYear"></span>. All Rights Reserved @pranjal.me<br>
                                                Total Visitors: <?php echo $counter;?>
                                                
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-4">
                                        <div class="social justify-content-center justify-content-lg-end">
                                             <a href="https://www.linkedin.com/in/pranjal-brahma-ray-1a211926b/" class="tw" target="_blank">
                                                <i class="fa-brands fa-linkedin"></i>
                                            </a>
                                            <a href="https://wa.me/8134000271" class="in" target="_blank">
                                                <i class="fa-brands fa-whatsapp"></i>
                                            </a>
                                            <a href="https://github.com/raybrahmapranjal" class="fb" target="_blank">
                                                <i class="fa-brands fa-github"></i>
                                            </a>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </footer>
                    <!-- ==== / footer end ==== -->
                </div>
            </div>
        </div>
        <!-- ==== / page wrapper end ==== -->
        <!-- ==== scroll to top start ==== -->
        <button class="progress-wrap" aria-label="scroll indicator" title="go to top">
            <span></span>
            <svg
                class="progress-circle svg-content"
                width="100%"
                height="100%"
                viewBox="-1 -1 102 102"
            >
                <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"/>
            </svg>
        </button>
        <!-- ==== / scroll to top end ==== -->
        <!-- ==== js dependencies ==== -->
        <!-- jquery -->
        <script src="assets/js/jquery-3.7.0.min.js"></script>
        <!-- bootstrap five js -->
        <script src="assets/js/bootstrap.bundle.min.js"></script>
        <!-- nice select js -->
        <script src="assets/js/jquery.nice-select.min.js"></script>
        <!-- magnific popup js -->
        <script src="assets/js/jquery.magnific-popup.min.js"></script>
        <!-- slick js -->
        <script src="assets/js/slick.min.js"></script>
        <!-- odometer js -->
        <script src="assets/js/odometer.min.js"></script>
        <!-- scroll smoother js -->
        <script src="assets/js/ScrollSmoother.min.js"></script>
        <!-- splittext js -->
        <script src="assets/js/SplitText.min.js"></script>
        <!-- scrollto js -->
        <script src="assets/js/ScrollToPlugin.min.js"></script>
        <!-- scrolltrigger js -->
        <script src="assets/js/ScrollTrigger.min.js"></script>
        <!-- gsap js -->
        <script src="assets/js/gsap.min.js"></script>
        <!-- chroma js -->
        <script src="assets/js/chroma.min.js"></script>
        <!-- viewport js -->
        <script src="assets/js/viewport.jquery.js"></script>
        <!-- typed js -->
        <script src="assets/js/typed.umd.js"></script>
        <!-- ==== / js dependencies end ==== -->
        <!-- main js -->
        <script src="assets/js/custom.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
       <script>
    function submitForm() {
        var name = document.getElementById('name').value.trim();
        var email = document.getElementById('email').value.trim();
        var subject = document.getElementById('select').value;
        var message = document.getElementById('message').value.trim();

        // Email regex pattern
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!name || !email || subject === 'Subject' || !message) {
            document.querySelector('.error-message').textContent = 'Please fill in all fields.';
            return;
        } else if (!emailPattern.test(email)) {
            document.querySelector('.error-message').textContent = 'Please enter a valid email address.';
            return;
        }

        var form = document.getElementById('myForm');
        var formData = new FormData(form);

        showLoadingEffect();

        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'xhr/contact.php', true);
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                hideLoadingEffect();

                try {
                    var response = JSON.parse(xhr.responseText);

                    if (response.success) {
                        toastr.success(response.message);

                        setTimeout(function () {
                            location.reload();
                        }, 3000);
                        resetForm();
                    } else {
                        toastr.error(response.message || 'Something went wrong.');
                    }
                } catch (e) {
                    toastr.error('Unexpected error.');
                }
            }
        };
        xhr.send(formData);
    }

    function showLoadingEffect() {
        var submitButton = document.getElementById('contactSubmit');
        submitButton.classList.add('btn-loading');
        submitButton.disabled = true;
        submitButton.textContent = '';
    }

    function hideLoadingEffect() {
        var submitButton = document.getElementById('contactSubmit');
        submitButton.classList.remove('btn-loading');
        submitButton.disabled = false;
        submitButton.textContent = 'Send Message';
    }

    function resetForm() {
        var form = document.getElementById('myForm');
        form.reset();
        document.querySelector('.error-message').textContent = '';
    }

    // Optional toast function if you want custom toasts without toastr
    function displayToast(message, color) {
        var toast = document.getElementById('toast');
        toast.textContent = message;
        toast.style.backgroundColor = color;
        toast.style.display = 'block';

        setTimeout(function () {
            toast.style.display = 'none';
        }, 3000);
    }
</script>


    </body>

</html>
