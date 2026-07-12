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
<meta name="title" content="<?php echo $meta_title; ?>">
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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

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
                            
			<?php 	}else{ ?>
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



<div class="account-content" style="margin-top: 20px;">
<div class="account-box">
<div class="login-right">
<div class="login-header">
<h3>Register <span></span></h3>

 <?php echo $this->Flash->render(); ?>
</div>
 <?php   echo $this->form->create('User', array('action' => 'signup','enctype'=>"multipart/form-data"));?>
<div class="row">
<div class="col-lg-6">
<?php if(!empty($_REQUEST['id'])){
				$sched_id=$_REQUEST['id'];
				  echo $this->form->text('User.sched_id',array('value'=>$sched_id,'type'=>'hidden'));
			}?>
<div class="form-group">
<label class="form-control-label">First Name</label>
 <?php   echo $this->form->text('User.fname',array('class'=>'form-control','onfocus'=>"javascript:if(this.value=='First Name'){this.value=''};" ,'onblur'=>"javascript:if(this.value==''){this.value='First Name'};"));?>
</div>
</div>
<div class="col-lg-6">
<div class="form-group">
<label class="form-control-label">Last Name</label>
 <?php   echo $this->form->text('User.lname',array('class'=>'form-control','onfocus'=>"javascript:if(this.value=='Last Name'){this.value=''};" ,'onblur'=>"javascript:if(this.value==''){this.value='Last Name'};"));?>

</div>
</div>
</div>
<div class="form-group">
<label class="form-control-label">Email Address</label>

 <?php   echo $this->form->text('User.email',array('class'=>'form-control','onfocus'=>"javascript:if(this.value=='Email'){this.value=''};" ,'onblur'=>"javascript:if(this.value==''){this.value='Email'};"));?>

</div>
<div class="row">
<div class="col-lg-6">
<div class="form-group">
<label class="form-control-label">Password</label>
  <?php echo $this->form->password('User.password',array('class'=>'form-control','onfocus'=>"javascript:if(this.value=='Password'){this.value=''};" ,'onblur'=>"javascript:if(this.value==''){this.value='Password'};"));?>
</div>
</div>
<div class="col-lg-6">
<div class="form-group">
<label class="form-control-label">Confirm Password</label>
 <?php echo $this->form->password('User.confirmpassword',array('class'=>'form-control','onfocus'=>"javascript:if(this.value=='Confirmpassword'){this.value=''};" ,'onblur'=>"javascript:if(this.value==''){this.value='Confirmpassword'};"));?>
</div>
</div>
</div>
<div class="row">
<div class="col-lg-6">
<div class="form-group">
<label class="form-control-label">Country</label>
  <?php
                 echo $this->Form->Select('User.country',$country_array,array('class'=>'form-control','onchange'=>'getCity(this.value)','placeholder'=>'country','empty'=>'Select Country') );
               ?>
</div>
</div>
<div class="col-lg-6">
<div class="form-group">
<label class="form-control-label">City</label>
 <?php
                     echo $this->form->input("User.city",array("id"=>"citydata","placeholder"=>"city","label"=>false,"class"=>"form-control","required"=>true,"type"=>"select","options"=>$city_array,'empty'=>'Select City'));
                     ?>
</div>
</div>
</div>
<div class="row">
<div class="col-lg-6">
<div class="form-group">
<label class="form-control-label">Phone</label>
 <?php echo $this->form->text('User.phone',array('class'=>'form-control','onfocus'=>"javascript:if(this.value=='Phone'){this.value=''};" ,'onblur'=>"javascript:if(this.value==''){this.value='Phone'};" , "onkeypress"=>"return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))", 'minlength'=>'10' ,'maxlength'=>'10'));?>
                
</div>
</div>

</div>
<div class="form-group">
<div class="form-check form-check-xs custom-checkbox">
<input type="checkbox" class="form-check-input" name="agreeCheckboxUser" id="UserAgree" checked onfocus="javascript:if(this.value=='Terms'){this.value=''};" onblur="javascript:if(this.value==''){this.value='Terms'};">
<label class="form-check-label" for="agree_checkbox_user">I agree to Homework Guru</label> <a tabindex="-1" href="https://www.homeworkguru.com/Privacy+Policy">Privacy Policy</a> &amp; <a tabindex="-1" href="https://www.homeworkguru.com/Terms+Of+Service"> Terms.</a>
</div>
</div>

	<?php   echo $this->form->submit('Create Account',array('class'=>'btn btn-primary login-btn','id'=>'submit','onclick'=>'return validateForm();'));?>
<div class="text-center dont-have">Have an account? <a href="<?php echo $this->Html->url('/users/login'); ?>">Login</a></div>
 <?php   echo $this->form->end();?>
</div>
</div>
</div>


<script>

		
function validateForm(){
		
		var regex = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
		var demail=$("#UserEmail").val();
		
		var password=$("#UserPassword").val();
		var cpassword=$("#UserConfirmpassword").val();
		var fname=$("#UserFname").val();
		var lname=$("#UserLname").val();
		var lname=$("#UserLname").val();
		var phone=$("#UserPhone").val();
		var terms=$("#UserAgree").val();
		if(fname	=="" || fname =="First Name"){
			alert("Please enter first name");
			$("#UserFname").focus();
			return false;
		}

		if(lname	=="" || lname =="Last Name"){
			alert("Please enter last name");
			$("#UserLname").focus();
			return false;
		}	
		
		if(!regex.test(demail)){
		alert("Enter a valid e-mail address");
		$("#UserEmail").focus();
		return false;
		}
		
		if(password	=="" || password =="Password"){
			alert("Please enter password");
			$("#UserPassword").focus();
			return false;
		}

		
		if(cpassword	=="" || cpassword == "Confirmpassword"){
			alert("Please enter confirm password");
			$("#UserConfirmpassword").focus();
			return false;
		}
		
	
		
		if(phone	=="" || phone=="Phone"){
			alert("Please enter phone number");
			$("#UserPhone").focus();
			return false;
		}
		if(terms	=="" || terms=="Terms"){
			alert("Please enter Term");
			$("#UserAgree").focus();
			return false;
		}
		if($('#UserAgree').prop('checked')==false){
		alert("Please tick privacy policy");
		return false;
		}
		return true;
}
</script>
<script>
function getCity(aid){
if(aid!=''){
	 $.ajax({ type: 'POST',
	    //dataType: "json",
	 url: "<?= $this->Html->url('/tutors/getCity/');?>"+aid, 
	// data: formData, 
	 success: function(data,textStatus,xhr)
	 { 
	
		$("#citydata").html(data);
		
	 	
	 },
	  error: function(xhr,textStatus,error)
	  { 
	  alert(textStatus);
	   } 
	});	
}
}



    (function($){"use strict";if($('.toggle-password').length>0){$(document).on('click','.toggle-password',function(){$(this).toggleClass("fa-eye fa-eye-slash");var input=$(".pass-input");if(input.attr("type")=="password"){input.attr("type","text");}else{input.attr("type","password");}});}
if($(window).width()>767){if($('.theiaStickySidebar').length>0){$('.theiaStickySidebar').theiaStickySidebar({additionalMarginTop:30});}}
if($(window).width()<=991){var Sidemenu=function(){this.$menuItem=$('.main-nav a');};function init(){var $this=Sidemenu;$('.main-nav a').on('click',function(e){if($(this).parent().hasClass('has-submenu')){e.preventDefault();}
if(!$(this).hasClass('submenu')){$('ul',$(this).parents('ul:first')).slideUp(350);$('a',$(this).parents('ul:first')).removeClass('submenu');$(this).next('ul').slideDown(350);$(this).addClass('submenu');}else if($(this).hasClass('submenu')){$(this).removeClass('submenu');$(this).next('ul').slideUp(350);}});}
init();}
if($('.select').length>0){$('.select').select2({minimumResultsForSearch:-1,width:'100%'});}
if($('.datetimepicker').length>0){$('.datetimepicker').datetimepicker({format:'DD/MM/YYYY',icons:{up:"fas fa-chevron-up",down:"fas fa-chevron-down",next:'fas fa-chevron-right',previous:'fas fa-chevron-left'}});}
if($('.floating').length>0){$('.floating').on('focus blur',function(e){$(this).parents('.form-focus').toggleClass('focused',(e.type==='focus'||this.value.length>0));}).trigger('blur');}
$('.header-fixed').append('<div class="sidebar-overlay"></div>');

    $(document).on('click','#mobile_btn',function(){
    $('main-wrapper').toggleClass('slide-nav');
    $('.sidebar-overlay').toggleClass('opened');
    $('html').addClass('menu-opened');return false;});

    $(document).on('click','.sidebar-overlay',function(){$('html').removeClass('menu-opened');
    $(this).removeClass('opened');
    $('main-wrapper').removeClass('slide-nav');});

    $(document).on('click','#menu_close',function(){$('html').removeClass('menu-opened');
        $('.sidebar-overlay').removeClass('opened');
        $('main-wrapper').removeClass('slide-nav');});
        var tooltipTriggerList=[].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList=tooltipTriggerList.map(function(tooltipTriggerEl){return new bootstrap.Tooltip(tooltipTriggerEl)})
            if($('.owl-carousel.mentoring-course').length>0){var owl=$('.owl-carousel.mentoring-course');
            owl.owlCarousel({margin:30,nav:false,nav:true,loop:true,responsive:{0:{items:1},768:{items:3},1170:{items:4}}});}
            if($('.owl-carousel.popular-course-slide-two').length>0){var owl=$('.owl-carousel.popular-course-slide-two');owl.owlCarousel({margin:30,nav:false,nav:true,loop:true,responsive:{0:{items:1},768:{items:2},1170:{items:3}}});}
            if($('.say-about.slider-for').length>0){$('.say-about.slider-for').slick({slidesToShow:1,slidesToScroll:1,arrows:true,fade:true,asNavFor:'.client-img.slider-nav'});}
if($('.client-img.slider-nav').length>0){$('.client-img.slider-nav').slick({slidesToShow:5,slidesToScroll:1,asNavFor:'.say-about.slider-for',dots:true,arrows:false,centerMode:true,focusOnSelect:true});}
if($('.mentor-testimonial.lazy').length>0){$(".mentor-testimonial.lazy").slick({lazyLoad:'ondemand',infinite:true});}
if($('.strength-list .counterUp').length>0){$('.strength-list .counterUp').counterUp({delay:15,time:1500});}
$(window).scroll(function(){var sticky=$('.scroll-sticky'),scroll=$(window).scrollTop();if(scroll>=100)sticky.addClass('add-header-bg');else sticky.removeClass('add-header-bg');});$(window).scroll(function(){var sticky=$('.scroll-sticky-three'),scroll=$(window).scrollTop();if(scroll>=100)sticky.addClass('add-header-three');else sticky.removeClass('add-header-three');});if($('.back-to-top-icon').length>0){var scrollTrigger=100,backToTop=function(){var scrollTop=$(window).scrollTop();if(scrollTop>scrollTrigger){$('.back-to-top-icon').addClass('show');}else{$('.back-to-top-icon').removeClass('show');}};backToTop();$(window).on('scroll',function(){backToTop();});$('.back-to-top-icon').on('click',function(e){e.preventDefault();$('html,body').animate({scrollTop:0},700);});}
if($('.main-wrapper .aos').length>0){AOS.init({duration:1200,once:true});}
$(".hours-info").on('click','.trash',function(){$(this).closest('.hours-cont').remove();return false;});$(".add-hours").on('click',function(){var hourscontent='<div class="row form-row hours-cont">'+
'<div class="col-12 col-md-10">'+
'<div class="row form-row">'+
'<div class="col-12 col-md-6">'+
'<div class="form-group">'+
'<label>Start Time</label>'+
'<select class="form-control form-select">'+
'<option>Select</option>'+
'<option>12.00 am</option>'+
'<option>1.00 am</option>'+
'<option>2.00 am</option>'+
'<option>3.00 am</option>'+
'<option>4.00 am</option>'+
'<option>5.00 am</option>'+
'<option>6.00 am</option>'+
'<option>7.00 am</option>'+
'<option>8.00 am</option>'+
'<option>9.00 am</option>'+
'<option>10.00 am</option>'+
'<option>11.00 am</option>'+
'<option>1.00 pm</option>'+
'<option>2.00 pm</option>'+
'<option>3.00 pm</option>'+
'<option>4.00 pm</option>'+
'<option>5.00 pm</option>'+
'<option>6.00 pm</option>'+
'<option>7.00 pm</option>'+
'<option>8.00 pm</option>'+
'<option>9.00 pm</option>'+
'<option>10.00 pm</option>'+
'<option>11.00 pm</option>'+
'</select>'+
'</div>'+
'</div>'+
'<div class="col-12 col-md-6">'+
'<div class="form-group">'+
'<label>End Time</label>'+
'<select class="form-control form-select">'+
'<option>Select</option>'+
'<option>12.00 am</option>'+
'<option>1.00 am</option>'+
'<option>2.00 am</option>'+
'<option>3.00 am</option>'+
'<option>4.00 am</option>'+
'<option>5.00 am</option>'+
'<option>6.00 am</option>'+
'<option>7.00 am</option>'+
'<option>8.00 am</option>'+
'<option>9.00 am</option>'+
'<option>10.00 am</option>'+
'<option>11.00 am</option>'+
'<option>1.00 pm</option>'+
'<option>2.00 pm</option>'+
'<option>3.00 pm</option>'+
'<option>4.00 pm</option>'+
'<option>5.00 pm</option>'+
'<option>6.00 pm</option>'+
'<option>7.00 pm</option>'+
'<option>8.00 pm</option>'+
'<option>9.00 pm</option>'+
'<option>10.00 pm</option>'+
'<option>11.00 pm</option>'+
'</select>'+
'</div>'+
'</div>'+
'</div>'+
'</div>'+
'<div class="col-12 col-md-2"><label class="d-md-block d-sm-none d-none">&nbsp;</label><a href="#" class="btn btn-danger trash"><i class="far fa-trash-alt"></i></a></div>'+
'</div>';$(".hours-info").append(hourscontent);return false;});function resizeInnerDiv(){var height=$(window).height();var header_height=$(".header").height();var footer_height=$(".footer").height();var setheight=height-header_height;var trueheight=setheight-footer_height;$(".content").css("min-height",trueheight);}
if($('.content').length>0){resizeInnerDiv();}
$(window).resize(function(){if($('.content').length>0){resizeInnerDiv();}});if($('.bookingrange').length>0){var start=moment().subtract(6,'days');var end=moment();function booking_range(start,end){$('.bookingrange span').html(start.format('MMMM D, YYYY')+' - '+end.format('MMMM D, YYYY'));}
$('.bookingrange').daterangepicker({startDate:start,endDate:end,ranges:{'Today':[moment(),moment()],'Yesterday':[moment().subtract(1,'days'),moment().subtract(1,'days')],'Last 7 Days':[moment().subtract(6,'days'),moment()],'Last 30 Days':[moment().subtract(29,'days'),moment()],'This Month':[moment().startOf('month'),moment().endOf('month')],'Last Month':[moment().subtract(1,'month').startOf('month'),moment().subtract(1,'month').endOf('month')]}},booking_range);booking_range(start,end);}
var chatAppTarget=$('.chat-window');(function(){if($(window).width()>991)
chatAppTarget.removeClass('chat-slide');$(document).on("click",".chat-window .chat-users-list a.media",function(){if($(window).width()<=991){chatAppTarget.addClass('chat-slide');}
return false;});

$(document).on("click","#back_user_list",function(){if($(window).width()<=991){chatAppTarget.removeClass('chat-slide');}
return false;});})();$(window).on('load',function(){if($('#loader').length>0){$('#loader').delay(350).fadeOut('slow');$('body').delay(350).css({'overflow':'visible'});}})})(jQuery);
</script>

<script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
  
    <script src="<?php echo $this->Html->url('/'); ?>assets/js/owl.carousel.min.js"></script>

    <script src="<?php echo $this->Html->url('/'); ?>assets/plugins/slick/slick.js"></script>

    <script src="<?php echo $this->Html->url('/'); ?>assets/plugins/aos/aos.js"></script>

    <script src="<?php echo $this->Html->url('/'); ?>assets/js/script.js"></script>
</body>

</html>