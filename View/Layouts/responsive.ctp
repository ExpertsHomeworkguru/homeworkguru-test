<!DOCTYPE html>
<html lang="en">
   <head>
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=8">
      <link rel="canonical" href="<?php if($pageId =='About Us'){?>http://www.homeworkguru.com/pages/About+Us<?php }else{?>http://www.homeworkguru.com/<?php }?>" />
      <meta name="language" content="English" />
      <meta name="author" content="Homework Guru" />
      <meta name="Revisit-After" content="1 Days" />
      <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
      <meta name="rating" content="General" />
      <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no">
      <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
      <meta name="HandheldFriendly" content="true">
      <title><?php  echo $title_for_layout;?></title>
      <?php
         echo $this->Html->charset();
         echo $this->Html->meta('favicon.ioc');
         echo $this->Html->meta('keywords',$keywords_for_layout);
         echo $this->Html->meta('description',$meta_description);		
         
         ?>
      <?php echo $this->Html->css('material-design-iconic-font.min.css');?>
      <?php echo $this->Html->css('font-awesome.min.css');?>
      <link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i" rel="stylesheet">
      <?php echo $this->Html->css('select2.min.css.css');?>
      <?php echo $this->Html->css('daterangepicker.css');?> 
      <?php echo $this->Html->css('responsive.css');?>
   </head>
   <body>
      <div class="main_div page-wrapper font-robo brdblue1px">
      <div  style="width:100%;padding:2%" align="center">
      <img class="col-2" src="http://homeworkguru.com/img/logo2.png"  alt="Homework Guru" title="Homework Guru">
      </div>
      <!-- <div><div class="fr_main r-padd" >Contact : 9999999999</div></div> -->
      <div>
         <div class="wrapper wrapper--w780 fl_main brdblue10px">
            <div class="card card-2" >
               <div class="card-body" >
                  <div>Homework Guru offers one-to-one learning solutions for students and professionals.A pioneer in the education space , we provide quality Thesis help, online tutoring,homework help, exam preparation help  to students across the globe at a very affordable price.With a diverse and highly educated tutor base of over 10,000 registered tutors ,we have been able make learning fun.</div>
                  <div class="only_web para-content" >
                     <div>Our personalized teaching methods ensure that students not only work on basic and advanced concepts but also meet their long and short time academic goals.Though our services are utilized primarily for after school and summer study, Homework Guru is also used by home-schooled students, athletic coaches, youth counselors, probation officers as well as special needs and gifted students. Our goal is to supplement your current educational program by helping you or your child grasp difficult concepts, build good study habits and excel in school/college.</div>
                     <div class="para-content" >Contact Us </div>
                     <div>+91-9667330989</div>
                     <div  class="para-content"  >Please email us</div>
                     <div>General Info: support@homeworkguru.com</div>
                     <div>Client Services: clients@homeworkguru.com</div>
                     <div>Institutional Sales: sales@homeworkguru.com</div>
                  </div>
               </div>
            </div>
         </div>
         <div class="wrapper wrapper--w780 brdblue10px fl_main marginL">        
            <?php echo $content_for_layout ?>
         </div>
         <div class="wrapper wrapper--w780 brdblue10px fl_main">
            <div class="card card-2" >
                
                  <div class="mobile_margin only_mobile" >
                     <div >Our personalized teaching methods ensure that students not only work on basic and advanced concepts but also meet their long and short time academic goals.Though our services are utilized primarily for after school and summer study, Homework Guru is also used by home-schooled students, athletic coaches, youth counselors, probation officers as well as special needs and gifted students. Our goal is to supplement your current educational program by helping you or your child grasp difficult concepts, build good study habits and excel in school/college.</div>
                     <div class="para-content" >Contact Us </div>
                     <div>+91-9667330989</div>
                     <div class="para-content" >Please email us</div>
                     <div>General Info: support@homeworkguru.com</div>
                     <div>Client Services: clients@homeworkguru.com</div>
                     <div>Institutional Sales: sales@homeworkguru.com</div>
                  
               </div>
            </div>
         </div>
         </div>
      </div>
      <!-- Jquery JS-->
      <?php
         echo $this->Html->script('jquery.min');
         echo $this->Html->script('select2.min');
         echo $this->Html->script('moment.min');    
         echo $this->Html->script('daterangepicker');
         echo $this->Html->script('global');
         ?>
      <!-- Main JS-->
      <script src="js/global.js"></script>
   </body>
   <!-- This templates was made by Colorlib (https://colorlib.com) -->
</html>
<!-- end document-->