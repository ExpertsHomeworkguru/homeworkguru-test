<!DOCTYPE html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
   <link rel="canonical" href="<?php echo Router::url(null, true);?>" />
<meta name="language" content="English" />
<meta name="author" content="Homework Guru" />
<meta name="Revisit-After" content="1 Days" />
<?php // Keep the test site out of search engines; index the live site.
$isTestHost = (stripos(env('HTTP_HOST'), 'test.') === 0);
?>
<meta name="robots" content="<?php echo $isTestHost ? 'noindex, nofollow, noarchive, nosnippet' : 'index,follow'; ?>">
<meta name="rating" content="General" />

<?php if($product_data[0]['Product']['post_type']=='service') {$p_type = 'Services';}else {$p_type = 'Products';}?>
<title>Academic <?= $p_type; ?> From Experts | Homework Guru </title>

<?php
    $meta_description = "Find the best ✔ Qualified ✔ Experienced ✔ Trusted $category_name From Experts. Get ✔reviews ✔ratings ✔contact details of Teachers at Homework Guru.";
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

    <script src="<?php echo $this->Html->url('/'); ?>assets/js/bootstrap.bundle.min.js"></script>

    
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-41211344-1', 'homeworkguru.com');
  ga('send', 'pageview');

</script>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-41211344-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-41211344-1');
</script>
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9815685833678353"
     crossorigin="anonymous"></script>

<script type="application/ld+json">
        {
            "@context": "http://schema.org",
            "@type": "Organization",
            "name": "homeworkguru.com",        
            "url":"https://www.homeworkguru.com/",         
            "aggregateRating":{
                "@type":"AggregateRating",
                "ratingValue":"4.7",
                "reviewCount":"623",
                "bestRating":"5",
                "author":{
                    "@type":"Organization",
                    "name":"Google",
                    "sameAs":"https://www.google.com/"
                },
                "url":"https://www.google.com/maps/place/Homework+Guru/@28.6295513,77.0774734,17z/data=!3m1!4b1!4m6!3m5!1s0x390d055574abde7b:0x8ad146788d1755ec!8m2!3d28.6295513!4d77.0800483!16s%2Fg%2F11fhtzn1_m?entry=ttu"}
        }
    </script>
    
</head>
<?php $user_id          =   $this->Session->read('user_id');
$username               =       $this->Session->read('username');
?>
<body class="body-home-one">

<style>
    .header-three .header-navbar-rht li a.header-login2 {
    background-color: #4a76ff;
    border-radius: 5px;
    padding: 6px 6px!important;
    font-size: 15px;
    color: #fff;
    text-transform: capitalize;
}
</style>

    <div class="main-wrapper">
        <header class="header  header-three">
            <div class="header-fixed">
                <nav class="navbar navbar-expand-lg header-nav scroll-sticky-three">                    
                    <div class="container mt-2">
                        <div class="navbar-header">
                            <a id="mobile_btn" href="javascript:void(0);">
                                <span class="bar-icon">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </span>
                            </a>
                            <a href="<?php echo $this->Html->url('/'); ?>" class="navbar-brand logo">
                                <img src="<?php echo $this->Html->url('/'); ?>assets/img/home.png" class="img-fluid" alt="Logo"  style="background-color:#fff;max-width:190%;">
                            </a>
                        </div>
                        
                        <!-- Comment Start By Raj -->
                        <!--<div class="container d-md-none">-->
                        <!--        <div class="row">-->
                        <!--            <div class="col-6 p-2">-->
                        <!--                <a class="btn btn-primary btn-block btn-sm" href="/user/login">Login</a>-->
                        <!--            </div>-->
                        <!--            <div class="col-6 p-2">-->
                        <!--                <a class="btn btn-danger btn-block btn-sm" href="/find-experts">Request a Tutor</a>-->
                        <!--            </div>-->
                        <!--        </div>-->
                        <!--    </div>-->
                        <!-- Comment End By Raj -->
                        <div class="main-menu-wrapper">
                            <div class="menu-header">
                                <a href="<?php echo $this->Html->url('/'); ?>" class="menu-logo">
                                    <img src="<?php echo $this->Html->url('/'); ?>./img/logo2.png" class="img-fluid" alt="Logo">
                                </a>
                                <a id="menu_close" class="menu-close" href="javascript:void(0);">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        
                            <ul class="main-nav">
                                <!--<li class="active has-submenu">-->
                                <!--    <a href="<?php/* echo $this->html->url('/'); */?>">Home</a>-->
                                   
                                <!--</li>-->
                               
                               
                                <li class="has-submenu">
                                    <a href="#">Platform<i class="fas fa-chevron-down"></i></a>
                                    <ul class="submenu">
                                      <li><a href="#">Smart School</a></li>
                                        <li><a href="#">Smart College</a></li>
                                        <li><a href="#">Smart Coaching</a></li>
                                        <li><a href="#">Smart Tutoring Platform</a></li>
                                        <li><a href="#">Smart Admission Agent</a></li>
                                        <li><a href="#">Smart Tutor</a></li>
                                        <li><a href="#">Smart Trainer</a></li>
                                        <li><a href="#">Smart Counselor</a></li>
                                    </ul>
                                </li>

                                <li class="has-submenu">
                                    <a href="#">Product<i class="fas fa-chevron-down"></i></a>
                                    <ul class="submenu">
                                    
                                        <li><a href="#">Attendance Management</a></li>
                                    <li><a href="#">Timetable Management</a></li>
                                    <li><a href="#">Learning Management System (LMS)</a></li>
                                    <li><a href="#">Curriculum Management</a></li>
                                    <li><a href="#">Examination and Grade Management</a></li>
                                    <li><a href="#">Question and Answer Management</a></li>
                                    <li><a href="#">Fees Management</a></li>
                                    <li><a href="#">Faculty Management</a></li>
                                    <li><a href="#">Library Management</a></li>
                                    <li><a href="#">Transport Management</a></li>
                                    <li><a href="#">Inventory Management</a></li>
                                    <li><a href="#">Student Batch Management</a></li>
                                    <li><a href="#">Hostel and Accommodation Management</a></li>
                                    <li><a href="#">Scholarship and Reward Management</a></li>
                                    <li><a href="#">Hiring Platform and Management</a></li>
                                    <li><a href="#">Academic Event Management</a></li>
                                    <li><a href="#">Alumni Management</a></li>
                                    <li><a href="#">Lead Management</a></li>
                                    <li><a href="#">Digital Course Marketplace</a></li>
                                    <li><a href="#">Student Information System</a></li>
                                    <li><a href="#">Parent Portal</a></li>
                                    <li><a href="#">Writing and Plagiarism Tools</a></li>
                                    <li><a href="#">Communication Tools</a></li>
                                    <li><a href="#">Mobile Application Development</a></li>
                                    <li><a href="#">Marketing and CRM</a></li>
                                    <li><a href="#">Branding Solution</a></li>

                                    </ul>
                                </li>
                                <li class="has-submenu">
                                    <a href="#">Industry<i class="fas fa-chevron-down"></i></a>
                                    <ul class="submenu">
                                        <li><a href="#">Nursery and Play Schools</a></li>
                                        <li><a href="#">Elementary Schools</a></li>
                                        <li><a href="#">High Schools</a></li>
                                        <li><a href="#">Colleges</a></li>
                                        <li><a href="#">Universities</a></li>
                                        <li><a href="#">Tutoring Websites</a></li>
                                        <li><a href="#">Coaching Institutes</a></li>
                                        <li><a href="#">Training Institutes</a></li>
                                        <li><a href="#">Individual Tutors and Trainers</a></li>
                                        <li><a href="#">Admission Agents and Consultants</a></li>                  
                                    </ul>
                                </li>
                                <li class="has-submenu">
                                    <a href="#">Tutor Job <i class="fas fa-chevron-down"></i></a>
                                    <ul class="submenu">
                                        <li><a href="<?php echo $this->Html->url('/tutors/login'); ?>">Login</a></li>
                                        <li><a href="<?php echo $this->Html->url('/tutors/myAccount'); ?>">Sign Up</a></li>
                                         <li><a href="<?php echo $this->Html->url('/tutor-jobs'); ?>">All Tutor Jobs</a></li>
                                       
                                    </ul>
                                </li>
                              
                                <li class="login-link">
                                    <a href="#">Login / Signup</a>
                                </li>
                            </ul>
                        </div>
                        <ul class="nav header-navbar-rht">
                            
                                <?php  if(!empty($user_id))
                {
                ?>
            
                <li class="nav-item">
                                <a class="nav-link header-login2" href="#">Welcome <?php echo $username;?>&nbsp;</a>
                            </li>
                                <li class="nav-item">
                                <?php $type="#question"; echo $this->Html->link('My Dashboard', array('controller' => 'users', 'action' => 'mydashboard'.$type));?>&nbsp;</li>
            
                            <li class="nav-item">
                                <a class="nav-link header-login2" href="<?php echo $this->html->url('/users/logout'); ?>">Logout</a>
                            </li>
                            
            <?php   }else{ ?>
        <li class="nav-item">
                                <a class="nav-link header-login" href="<?php echo $this->html->url('/users/login'); ?>">Login</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link header-login" href="<?php echo $this->html->url('/users/signup'); ?>">Sign up</a>
                            </li>
                            
            <?php }?>
            
                            
                            
                            
                            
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
                                    <img src="<?php echo $this->Html->url('/'); ?>img/home.png" alt="logo">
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
                                    <li><a href="https://www.homeworkguru.com/About-Us">About Us</a></li>
                                    <li><a href="https://www.homeworkguru.com/tutors/login">Careers</a></li>
                                    <li><a href="https://www.homeworkguru.com/Contact-us">Contact Us</a></li>
                                    <li><a href="https://www.homeworkguru.com/Make-Payment">Make Payment</a></li>
                                    <li><a href="https://www.homeworkguru.com/Partnerships">Partnerships</a></li>
                                     <li><a href="/find-experts">Request a Tutor</a></li>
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
                <style>
    .float{
    position:fixed;
    width:60px;
    height:60px;
    bottom:40px;
    right:40px;
    background-color:#25d366;
    color:#FFF;
    border-radius:50px;
    text-align:center;
  font-size:30px;
    box-shadow: 2px 2px 3px #999;
  z-index:100;
}

.my-float{
    margin-top:16px;
}
 #floating-icons {
      position: fixed;
      top: 90%;
      right: 30px;
      transform: translateY(-50%);
    }

    .floating-icon {
      display: block;
      width: 50px;
      height: 50px;
      background-color: #25d366;
      color: #fff;
      border-radius: 50%;
      text-align: center;
      line-height: 50px;
      margin-bottom: 10px;
      transition: transform 0.3s ease-in-out;
    }
  .floating-icon1 {
      display: block;
      width: 50px;
      height: 50px;
      background-color: #6610f2;
      color: #fff;
      border-radius: 50%;
      text-align: center;
      line-height: 50px;
      margin-bottom: 35px;
      transition: transform 0.3s ease-in-out;
    }
 .floating-icon2 {
      display: block;
      width: 50px;
      height: 50px;
      background-color: #FA2962;
      color: #fff;
      border-radius: 50%;
      text-align: center;
      line-height: 50px;
      margin-bottom: 10px;
      transition: transform 0.3s ease-in-out;
    }

    .floating-icon:hover {
      transform: scale(1.2);
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<!--<a href="https://api.whatsapp.com/send?phone=919667330989&amp;text=Hi Homework Guru" class="float" target="_blank">
<i class="fa fa-whatsapp my-float"></i>

</a>-->
<div id="floating-icons">
<!--     <a href="https://api.whatsapp.com/send?phone=919667330989&amp;text=Hi Homework Guru" class="floating-icon" target="_blank">-->
<!--<i class="fa fa-whatsapp my-float"></i>-->
<!--    </a>-->
    
     <a href="https://www.homeworkguru.com/find-experts" class="floating-icon2">
   <i class="fa fa-user-plus"></i>
   <a href="https://www.homeworkguru.com/leads" class="floating-icon1">
     <i class="fa fa-phone my-float"></i>
    </a>
    </a>
  </div>
                <div class="container">

                    <div class="copyright-border"></div>
                    <div class="copyright ">
                        <div class="row align-items-center">
                            <div class="col-md-6 ">
                                <div class="term-privacy">
                                    <div class="social-icon">
                                        <ul class="align-items-center">
                                            <li>
                                                <a href="https://www.homeworkguru.com/Terms-Of-Service">Terms</a>
                                            </li>
                                            <li>
                                                <a href="https://www.homeworkguru.com/Privacy-Policy">Privacy </a>
                                            </li>
                                            <li>
                                                <a href="https://www.homeworkguru.com/sitemap">Sitemap </a>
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
  
    <script src="<?php echo $this->Html->url('/'); ?>assets/js/owl.carousel.min.js"></script>

    <script src="<?php echo $this->Html->url('/'); ?>assets/plugins/slick/slick.js"></script>

    <script src="<?php echo $this->Html->url('/'); ?>assets/plugins/aos/aos.js"></script>

    <script src="<?php echo $this->Html->url('/'); ?>assets/js/script.js"></script>
</body>

</html>