<a href="#" class="scroll-to-top"><i class="fa fa-angle-up" aria-hidden="true"></i></a>
<style>
  h4 {
    font-size: 12px !important;
    font-weight: 800 !important;
  }
</style>
<style>
  .float {
    position: fixed;
    width: 60px;
    height: 60px;
    bottom: 40px;
    right: 40px;
    background-color: #25d366;
    color: #FFF;
    border-radius: 50px;
    text-align: center;
    font-size: 30px;
    box-shadow: 2px 2px 3px #999;
    z-index: 100;
  }

  .my-float {
    margin-top: 16px;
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

  .footer-small-box {
    padding: 60px 15px;
  }

  .footer-small-box .container {
    z-index: 9;
    position: relative;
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


<?php //echo $this->Html->script('assets/js/popper.min.js');?>
<?php echo $this->Html->script('dist/js/bootstrap.min.js');?>
<?php echo $this->Html->script('assets/js/plugins.js');?>
<?php echo $this->Html->script('assets/js/navigation.js');?>
<?php echo $this->Html->script('assets/js/navigation.fixed.js');?>
<?php echo $this->Html->script('assets/js/owl.carousel.min.js');?>
<?php echo $this->Html->script('assets/js/main.js');?>
</br>
</br>
</br>
<?php 
$fArray = array(78,);
$fArray	=	array('3'=>'Chemistry Tutoring Help',
							'4'=>'Civil Engineering Tutoring Help',
							'7'=>'Electrical Engineering Tutoring Help','8'=>'Finance Tutoring Help','9'=>'Math Assignment Help','10'=>'Matlab Tutoring Help',
							'11'=>'Mechanical Engineering Tutoring Help','12'=>'Chemical Engineering Tutoring Help');?>

<!-- <div class="footer  bggry fs12 footer-small-box"> -->
  <!-- Footer links important -->
  <!-- <div class="container pt6">
    <?php
    //echo "<pre>";

foreach($pageCategory as $pageCat => $pageVal){
	$pageAction = str_replace(" ","-",rtrim(strtolower($pageVal)));
	
	//echo $pageAction."<br/>";
	?>
    <?php if(!empty($fPagesh[$pageCat])){ ?>
    <p class="fs14 fc_00 bo" style="color:#000;">
      <?php echo $this->Html->link($pageVal, array('controller' => $pageAction.'/', 'action' =>'' ));?>
    </p>
    <ul class="w100p fl fs13 ftlink">
      <?php		$i=0;
			foreach($fPagesh[$pageCat] as $page): ?>
      <?php if($i < 4){ ?>
      <li>
        <?php echo $this->Html->link($page['Page']['name'], array('controller' => '', 'action' => strtolower(str_replace(" ", "-", rtrim($page['Page']['name'])))));?>
      </li>
      <?php }else{ ?>
      <li class="overview-continued overview-continued<?php echo $pageCat; ?>">
        <?php echo $this->Html->link($page['Page']['name'], array('controller' => '', 'action' => strtolower(str_replace(" ", "-", rtrim($page['Page']['name'])))));?>
      </li>
      <?php } $i++;
		endforeach; ?>

    </ul>
    <a id="show-overview<?php echo $pageCat; ?>" style="cursor:pointer;" class="show_page chn" onclick=showPage(<?php
      echo $pageCat; ?>); ><h4>More..</h4></a>
    <a id="hide-overview<?php echo $pageCat; ?>" style="cursor:pointer" class="hide_page" onclick=hidePage(<?php echo
      $pageCat; ?>); ><h4>Less..</h4></a>
    <?php	} ?>
    <div class="cb2"></div>
    <?php } ?>

  </div> -->
  <!-- <div class="container">
    <div class="fl fc_00 b">
      <?php if(!empty($fPages))foreach($fPages as $page): 
	
	if(trim($page['Page']['name']) != "Careers"){
		echo $this->Html->link($page['Page']['name'], array('controller' => 'pages', 'action' => urlencode(rtrim($page['Page']['name']))));}else{?>
      <?php  echo $this->Html->link($page['Page']['name'], array('controller' => 'tutors', 'action' => "login"));}?>
      |
      <?php endforeach; ?> <strong><a href="http://www.homeworkguru.com/blog/" target="_new">Blog</a> |
        <?php echo $this->Html->link('Registration', array('controller' => 'pages', 'action' => 'registration'));?> |
        <?php echo $this->Html->link('Site Map', array('controller' => 'pages', 'action' => 'sitemap'));?> , All rights
        reserved.
      </strong>
      <div class="cb2"></div>
    </div>
    <div class="cb"></div>
  </div>


  <div class="cb"></div> -->
<!-- </div> -->

  <footer class="footer footer-three pt-0">
    <div class="footer-top footer-two-top aos " data-aos="fade-up">
      <div class="container">
        <div class="row">
          <div class="col-lg-4 col-md-6">

            <div class="footer-widget footer-about">
              <div class="footer-logo">
                <img src="<?php echo $this->Html->url('/'); ?>assets/img/home.png" alt="logo">
              </div>
              <div class="footer-about-content">
                <p class="footer-sub-text"><b>Homework Guru</b> offers one-to-one learning solutions for students and
                  professionals.</p>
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
        .float {
          position: fixed;
          width: 60px;
          height: 60px;
          bottom: 40px;
          right: 40px;
          background-color: #25d366;
          color: #FFF;
          border-radius: 50px;
          text-align: center;
          font-size: 30px;
          box-shadow: 2px 2px 3px #999;
          z-index: 100;
        }

        .my-float {
          margin-top: 16px;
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
      <!-- <a href="https://api.whatsapp.com/send?phone=919667330989&amp;text=Hi Homework Guru" class="float" target="_blank">
        <i class="fa fa-whatsapp my-float"></i>

      </a> -->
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
                <p class="mb-0">&copy; 2024 Homework Guru. All rights reserved.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      
    </div>

  </footer>
</body>

</html>