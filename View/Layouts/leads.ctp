<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
   <link rel="canonical" href="<?php if($pageId =='About Us'){?>http://www.homeworkguru.com/pages/About+Us<?php }else{?>http://www.homeworkguru.com/<?php }?>" />
<meta name="language" content="English" />
<meta name="author" content="Homework Guru" />
<meta name="Revisit-After" content="1 Days" />
<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
<meta name="rating" content="General" />



<title><?php  echo $title_for_layout;?></title>
<?php
	echo $this->Html->charset();
	echo $this->Html->meta('favicon.ioc');
	echo $this->Html->meta('keywords',$keywords_for_layout);
	echo $this->Html->meta('description',$meta_description);		
	
?>
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo $this->Html->url('/'); ?>img/favicon.png">

    <link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/css/bootstrap.min.css">

    <link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/plugins/fontawesome/css/all.min.css">

    <link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/css/owl.theme.default.min.css">

    <link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/plugins/slick/slick.css">
    <link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/plugins/slick/slick-theme.css">

    <link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/plugins/aos/aos.css">

    <link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/css/style.css">
	 <script src="<?php echo $this->Html->url('/'); ?>assets/js/jquery-3.6.0.min.js"></script>
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-41211344-1', 'homeworkguru.com');
  ga('send', 'pageview');

</script>

</head>

<body class="body-home-one">

    <div class="main-wrapper">

        <header class="header  header-three">
            <div class="header-fixed">
                <nav class="navbar navbar-expand-lg header-nav scroll-sticky-three">
                    <div class="container">
                        <div class="navbar-header">
                            <a id="mobile_btn" href="javascript:void(0);">
                                <span class="bar-icon">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </span>
                            </a>
                            <a href="<?php echo $this->Html->url('/'); ?>" class="navbar-brand logo">
                                <img src="<?php echo $this->Html->url('/'); ?>assets/img/home.png" class="img-fluid" alt="Logo" style="background-color:#fff;max-width:190%;">
                            </a>
                        </div>
                        <div class="main-menu-wrapper">
                            <div class="menu-header">
                                <a href="<?php echo $this->Html->url('/'); ?>" class="menu-logo">
                                    <img src="<?php echo $this->Html->url('/'); ?>assets/img/home.png" class="img-fluid" alt="Logo">
                                </a>
                                <a id="menu_close" class="menu-close" href="javascript:void(0);">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                            <ul class="main-nav">
                               
                                
                            </ul>
                        </div>
                        <ul class="nav header-navbar-rht">
                            <li class="nav-item">
                                <a class="nav-link header-login" href="#"><i class="fas fa-phone-alt"></i> 9667330989 </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link header-login" href="#"><i class="far fa-envelope"></i> support@homeworkguru.com</a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </header>

<?php echo $this->fetch('content'); ?>

        <footer class="footer footer-three">

            <div class="footer-top footer-two-top aos " data-aos="fade-up">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">

                            <div class="footer-widget footer-about">
                                <div class="footer-logo">
                                    <img src="<?php echo $this->Html->url('/'); ?>assets/img/home.png" alt="logo">
                                </div>
                                <div class="footer-about-content">
                                    <p class="footer-sub-text"><b>Homework Guru</b> offers one-to-one learning solutions for students and professionals.</p>
                                </div>
                                <div class="footer-three-contact">
                                    <p><span><a href="#">support@homeworkguru.com</a></span>
                                    </p>
                                    <p><span> +91-9667330989</span></p>
                                </div>
                            </div>

                        </div>
                        <div class="col-lg-2 col-md-6">

                            <div class="footer-widget footer-menu">
                                <h2 class="footer-title">Useful Links</h2>
                                <ul>
                                    <li><a href="https://www.homeworkguru.com/pages/About+Us">About Us</a></li>
                                    <li><a href="https://www.homeworkguru.com/tutors/login">Careers</a></li>
                                    <li><a href="https://www.homeworkguru.com/pages/Contact+us">Contact Us</a></li>
                                    <li><a href="https://www.homeworkguru.com/pages/Make+Payment">Make Payment</a></li>
                                    <li><a href="https://www.homeworkguru.com/pages/Partnerships">Partnerships</a></li>
                                </ul>
                            </div>

                        </div>
                        <div class="col-lg-2 col-md-6">

                            <div class="footer-widget footer-menu">
                                <h2 class="footer-title">Online Tutoring</h2>
                                <ul>
                                    <li><a href="https://www.homeworkguru.com/Google-Adwords-Training">Google Adwords Training</a></li>
                                    <li><a href="https://www.homeworkguru.com/Google-Analytics-Training">Google Analytics Training</a></li>
                                    <li><a href="https://www.homeworkguru.com/Microsoft-Project-Training">Microsoft Project Training</a></li>
                                    <li><a href="https://www.homeworkguru.com/Online-Calculus-Tutors">Online Calculus Tutors</a></li>
                                    <li><a href="https://www.homeworkguru.com/Online-Accounting-Tutors">Online Accounting Tutors</a></li>
                                </ul>
                            </div>

                        </div>
                        <div class="col-lg-4 col-md-6">

                            <div class="subscriber-two">
                                <h2 class="footer-title">News letter</h2>
                                <form action="#">
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Enter your email address">
                                        <a href="#" class="btn bg-path d-flex align-items-center">
                                            <i class="far fa-envelope"></i>
                                        </a>
                                    </div>
                                    <div class="bottom-border-two"></div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>


            <div class="footer-bottom ">
                <div class="container">

                    <div class="copyright-border"></div>
                    <div class="copyright ">
                        <div class="row align-items-center">
                            <div class="col-md-6 ">
                                <div class="term-privacy">
                                    <div class="social-icon">
                                        <ul class="align-items-center">
                                            <li>
                                                <a href="https://www.homeworkguru.com/pages/Terms+Of+Service">Terms</a>
                                            </li>
                                            <li>
                                                <a href="https://www.homeworkguru.com/pages/Privacy+Policy">Privacy </a>
                                            </li>
                                            <li>
                                                <a href="https://www.homeworkguru.com/pages/sitemap">Sitemap </a>
                                            </li>
                                            <!-- <li>
                                                <a href="https://www.homeworkguru.com/pages/Copyright+2010-20">Copyright 2010-20 </a>
                                            </li>
                                            <li>
                                                <a href="https://www.homeworkguru.com/pages/Start+Your+Tutoring+Business">Start Your Tutor Business</a>
                                            </li> -->
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 ">
                                <div class="copyright-text">
                                    <p class="mb-0">&copy; 2022 Homework Guru. All rights reserved.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </footer>

    </div>


    <script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
   
    <script src="<?php echo $this->Html->url('/'); ?>assets/js/bootstrap.bundle.min.js"></script>

    <script src="<?php echo $this->Html->url('/'); ?>assets/js/owl.carousel.min.js"></script>

    <script src="<?php echo $this->Html->url('/'); ?>assets/plugins/slick/slick.js"></script>

    <script src="<?php echo $this->Html->url('/'); ?>assets/plugins/aos/aos.js"></script>

    <script src="<?php echo $this->Html->url('/'); ?>assets/js/script.js"></script>
</body>

</html>