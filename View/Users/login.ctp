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



<div class="account-content" style="margin-top: 100px;">
<div class="account-box">
<div class="login-right">
<div class="login-header">
<h3>Login <span></span></h3>

 <?php echo $this->Flash->render(); ?>
</div>
 <?php      echo $this->form->create('User', array('action' => 'login'));?>
<div class="form-group">
<?php if(!empty($_REQUEST['id'])){
				$sched_id=$_REQUEST['id'];
				  echo $this->form->text('User.sched_id',array('value'=>$sched_id,'type'=>'hidden'));
			}?>
<label class="form-control-label">Email Address</label>
  <?php   echo $this->form->text('User.email',array('class'=>'form-control' ,'onfocus'=>"javascript:if(this.value=='Email'){this.value=''};" ,'onblur'=>"javascript:if(this.value==''){this.value='Email'};",'id'=>'loginEmail'));?>
</div>
<div class="form-group">
<label class="form-control-label">Password</label>
<div class="pass-group">
<input type="password" class="form-control pass-input" name="data[User][password]" onfocus="javascript:if(this.value=='Password'){this.value=''};" onblur="javascript:if(this.value==''){this.value='Password'};" required >

<!--<span class="fas fa-eye toggle-password"></span>-->
</div>
</div>
<div class="text-end">
<!--<a class="forgot-link" href="forgot-password.html">Forgot Password ?</a>-->
</div>
  <?php   echo $this->form->submit('Login',array('class'=>'btn btn-primary login-btn','onclick'=>'return loginForm();'));?>
			  <font color="#FF0000"><script>var msg=	'<?php echo strip_tags($this->Session->flash()); ?>';if(msg!=""){	alert(msg);}</script></font>
<div class="text-center dont-have">Don’t have an account? 
<?php if(!empty($_REQUEST['id'])){
				$sched_id=$_REQUEST['id']; ?>
				<a href="<?php echo $this->Html->url('/users/signup/?id='.$sched_id); ?>">Register</a>

				<?php
				  		}
						else{?>
				<a href="<?php echo $this->Html->url('/users/signup'); ?>">Register</a>
		
						<?php } ?>
</div>
 <?php   echo $this->form->end();?>
</div>
</div>
</div>


<script>
function loginForm(){
		var regex = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
		var demail=$("#loginEmail").val();
		if(!regex.test(demail)){
		alert("Please enter a valid e-mail address");
		$("#loginEmail").focus();
		return false;
		}
		return true;
}

function openWindow(){
 window.open("<?php echo $this->base;?>/users/forgotPassword/", "_blank", "toolbar=yes, scrollbars=yes, resizable=yes, top=200, left=200, width=700, height=600");

	
}
</script>
<script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
  
    <script src="<?php echo $this->Html->url('/'); ?>assets/js/owl.carousel.min.js"></script>

    <script src="<?php echo $this->Html->url('/'); ?>assets/plugins/slick/slick.js"></script>

    <script src="<?php echo $this->Html->url('/'); ?>assets/plugins/aos/aos.js"></script>

    <script src="<?php echo $this->Html->url('/'); ?>assets/js/script.js"></script>
</body>

</html>