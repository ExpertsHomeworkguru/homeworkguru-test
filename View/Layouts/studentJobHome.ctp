<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <?php /*<link rel="canonical" href="<?php if(!empty($jobData['Job']['id'])){?>http://www.homeworkguru.com/academic-jobs/<?php echo $jobData['Job']['id']; }else{?>http://www.homeworkguru.com/<?php }?>" />*/?>
   <link rel="canonical" href="<?php echo h('https://homeworkguru.com' . (!empty($seo_canonical_path) ? $seo_canonical_path : strtok($this->request->here, '?'))); ?>" />
<meta name="language" content="English" />
<meta name="author" content="Homework Guru" />
<meta name="Revisit-After" content="1 Days" />
<?php // Keep the test site out of search engines; index the live site.
$isTestHost = (stripos(env('HTTP_HOST'), 'test.') === 0);
?>
<meta name="robots" content="<?php echo $isTestHost ? 'noindex, nofollow, noarchive, nosnippet' : 'index,follow'; ?>">
<meta name="rating" content="General" />



<title><?php  echo $title_for_layout=$jobData['Job']['job_title'];?></title>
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

    <script src="<?php echo $this->Html->url('/'); ?>assets/js/bootstrap.bundle.min.js"></script>
<script type="application/ld+json">
{
  "@context": "http://schema.org",
  "@type": "Organization",
  "name": "HomeworkGuru.com",
  "sameAs":"https://www.homeworkguru.com/",
  "url":"https://www.homeworkguru.com/",
  "logo":"https://www.homeworkguru.com/img/homelogo.png",
  "aggregateRating":{
  	"@type":"AggregateRating",
    "ratingValue":"5",
    "reviewCount":"5",
    "bestRating":"5",
    "author":{
    	"@type":"Organization",
        "name":"Google",
        "sameAs":"https://www.google.com/"
     },
     "url":"https://www.google.com/maps/place/Homework+Guru/@28.6295513,77.0800483,15z/data=!4m6!3m5!1s0x390d055574abde7b:0x8ad146788d1755ec!8m2!3d28.6295513!4d77.0800483!16s%2Fg%2F11fhtzn1_m?entry=ttu"}
}
</script>
 
<script type="application/ld+json">
    {
      "@context" : "https://schema.org/",
      "@type" : "JobPosting",
      "title" : "<?php echo $jobData['Job']['job_title']; ?>",
      "url" : "https://homeworkguru.com/academic-jobs/<?php echo $jobData['Job']['id']; ?>",
      "description" : <?php echo json_encode(preg_replace('/\s+/', ' ', trim($jobData['Job']['job_description'])));?>,
      "datePosted" : "<?php echo date('Y-m-d',strtotime($jobData['Job']['createdAt'])); ?>",
      "dateModified": "<?php echo date('Y-m-d',strtotime($jobData['Job']['updatedAt'])); ?>",
      "validThrough" : "<?php echo $jobData['Job']['deadline']; ?>",
      "employmentType": "<?php echo $jobData['Job']['job_type']; ?>",
      "directApply": true,
      "jobLocation":{
          "@type":"Place",
          "address":{
              "@type":"PostalAddress",
              "name":"<?php echo $jobData['Localities']['locality']; ?>",
              "addressCountry":"<?php echo $jobData['Country']['country_code'] ?? $jobData['Country']['country_name']; ?>",
              "streetAddress":"<?php echo $jobData['Localities']['locality']; ?>",
              "addressLocality":"<?php echo $jobData['CityProvince']['province']; ?>",
              "addressRegion":"<?php echo $jobData['City']['city']; ?>",
              "postalCode":"<?php echo $jobData['Job']['postal_code']; ?>"
          }
      },
      "applicantLocationRequirements":{
          "@type":"Country",
          "name": "<?php echo $jobData['Country']['country_name']; ?>"
      },
      "experienceRequirements": {
          "@type": "OccupationalExperienceRequirements",
          "monthsOfExperience": <?php echo ($jobData['Job']['experience_yrs'] ?? 5)*12; ?>
          
      },
      "hiringOrganization" : {
        "@type" : "Organization",
        "name" : "<?php echo $jobData['Job']['organisation']; ?>",
        "url":"<?php echo $jobData['Job']['org_website'] ?? 'https://www.homeworkguru.com';?>",
        "sameAs" : "https://www.homeworkguru.com",
        "logo" : "https://www.homeworkguru.com/jobs/<?php echo $jobData['Job']['logo']; ?>"
      },
      "occupationalCategory":"<?php echo $jobData['Job']['job_category']; ?>",
      "industry":"<?php echo $jobData['Job']['job_category']; ?>",
      <?php $skills = array_map('trim', explode(",", $jobData['Job']['subject']));?>
      "skills":<?php echo json_encode($skills, JSON_PRETTY_PRINT); ?>,
      "baseSalary": {
        "@type": "MonetaryAmount",
        "currency": "<?php $currency = $jobData['Job']['currency'];

            // Check if string contains any special character
            if (preg_match('/[^a-zA-Z0-9\s]/', $currency)) {
                // Special character present → last 2 chars remove
                $result = substr($currency, 0, -2);
            } else {
                // No special character → same value
                $result = $currency;
            }
            echo $result;
        ?>",
        "value": {
          "@type": "QuantitativeValue",
          "minValue": <?php echo $jobData['Job']['amount']; ?>,
          "maxValue": <?php echo ($jobData['Job']['max_amount'] > 0) ? $jobData['Job']['max_amount'] : $jobData['Job']['amount']; ?>,
          "unitText": "<?php echo $jobData['Job']['base_salary_unit']; ?>"
        }
      },
      "identifier": {
          "@type": "PropertyValue",
          "name": "Homework Guru",
          "value": "JOB<?php echo $jobData['Job']['id']; ?>"
        }
     
    }
    </script>

	
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-41211344-1', 'homeworkguru.com');
  ga('send', 'pageview');

</script>
</head>
<?php $user_id			=	$this->Session->read('user_id');
$username				=		$this->Session->read('username');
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

<style>
    .header-three .header-nav {
    height: 100px;
    padding-top: 5px;
}
.header-three .header-nav.add-header-three {
    border: 0;
    height: 100px;
    padding-top: 0;
    box-shadow: 0 4px 15px rgb(0 0 0/8%);
    transition-duration: .4s;
}
@media (max-width: 767.98px){
#mobile_btn {
    top: 41px;
}
</style>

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
                                <!--<li class="active has-submenu">-->
                                <!--    <a href="<?php/* echo $this->html->url('/'); */?>">Home</a>-->
                                   
                                <!--</li>-->
                                <li class="has-submenu">
                                    <a href="#">Subjects <i class="fas fa-chevron-down"></i></a>
                                    <ul class="submenu">
                                       <li><a href="#">Mathematics</a></li>
                                        <li><a href="#">Engineering</a></li>
                                         <li><a href="#">Management</a></li>
                                        <li><a href="#">Commerece</a></li>
                                        <li><a href="#">Humanities List</a></li>
                                        <li><a href="#">Medical</a></li>
                                        <li><a href="#">Science</a></li>
                                        <li><a href="#">Law</a></li>
                                        <li><a href="#">Language</a></li>
                                        <li><a href="#">Data Analysis</a></li>
                                    </ul>
                                </li>
                                <li class="has-submenu">
                                    <a href="#">Test Prep <i class="fas fa-chevron-down"></i></a>
                                    <ul class="submenu">
                                         <li><a href="#">GMAT</a></li>
                                        <li><a href="#">GRE</a></li>
                                        <li><a href="#">IELTS</a></li>
                                        <li><a href="#">TOEFL</a></li>
                                        <li><a href="#">ACT</a></li>
                                        <li><a href="#">AP</a></li>
                                        <li><a href="#">AS A Levels</a></li>
                                        <li><a href="#">CAHSEE</a></li>
                                        <li><a href="#">CLEP</a></li>
                                        <li><a href="#">DAT</a></li>
                                        <li><a href="#">GCSE</a></li>
                                        <li><a href="#">GED</a></li>
                                       
                                    </ul>
                                </li>
                                <li class="has-submenu">
                                    <a href="#">Editing Service <i class="fas fa-chevron-down"></i></a>
                                    <ul class="submenu">
									
                                        <li><a href="#">Editing</a></li>
                                        <li><a href="#">Formatting</a></li>
                                        <li><a href="#">Translations</a></li>
                                        <li><a href="#">Statistical Analysis</a></li>
                                        <li><a href="#">Publication Support</a></li>
                                        <li><a href="#">Illustrations</a></li>
                                       
                                    </ul>
                                </li>
                                 <li class="has-submenu">
                                    <a href="#">Employer<i class="fas fa-chevron-down"></i></a>
                                    <ul class="submenu">
                                        <li><a href="/employees/login">Login</a></li>
                                        <li><a href="/employees/signup">Signup</a></li>
                                        <li><a href="/academic-jobs">Academic Jobs</a></li>
                                                        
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
                            
			<?php 	} ?>
 			
                            
                            
                            
                            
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
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<!--<a href="https://api.whatsapp.com/send?phone=919667330989&amp;text=Hi Homework Guru" class="float" target="_blank">-->
<!--<i class="fa fa-whatsapp my-float"></i>-->
</a>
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
  
    <script src="<?php echo $this->Html->url('/'); ?>assets/js/owl.carousel.min.js"></script>

    <script src="<?php echo $this->Html->url('/'); ?>assets/plugins/slick/slick.js"></script>

    <script src="<?php echo $this->Html->url('/'); ?>assets/plugins/aos/aos.js"></script>

    <script src="<?php echo $this->Html->url('/'); ?>assets/js/script.js"></script>
</body>

</html>