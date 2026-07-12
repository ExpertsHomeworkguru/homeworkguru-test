<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="utf-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">

<link rel="shortcut icon" type="image/x-icon" href="<?php echo $this->Html->url('/'); ?>assets/images/favicon.png">

<link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/css/bootstrap.min.css">
<link href="/favicon.ico" type="image/x-icon" rel="icon"/><link href="/favicon.ico" type="image/x-icon" rel="shortcut icon"/></head>

<link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/plugins/fontawesome/css/fontawesome.min.css">
<link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/plugins/fontawesome/css/all.min.css">

<link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/css/style.css">
<script src="<?php echo $this->Html->url('/'); ?>assets/js/jquery-3.6.0.min.js"></script>

</head>
<body class="chat-page">

<div class="main-wrapper">


<div class="content">
<?php echo $this->fetch('content'); ?>

</div>

<script>
$(document).ready(function()
      {
		  
	const element = document.getElementById('chating');
   element.scrollTop = element.scrollHeight;	  
		  
		  
		  
	chatBox = document.querySelector(".chating");

	scrollToBottom();
	
	function scrollToBottom(){
		chatBox.scrollTop = chatBox.scrollHeight;
	  }
	  });
/* $(document).ready(function()
      {  
         scrollingElement.scrollTop = scrollingElement.scrollHeight;
       });   
   $(window).load(function() {
  $("html, body").animate({ scrollTop: $(document).height() }, 1000);
});*/
       
</script>
<!--<footer class="footer">

<div class="footer-top">
<div class="container-fluid">
<div class="row">
<div class="col-lg-3 col-md-6">

<div class="footer-widget footer-about">
<div class="footer-logo">
<img src="<?php echo $this->Html->url('/'); ?>assets/img/logo.png" alt="logo">
</div>
 <div class="footer-about-content">
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. </p>
<div class="social-icon">
<ul>
<li>
<a href="chat.html#" target="_blank"><i class="fab fa-facebook-f"></i> </a>
</li>
<li>
<a href="chat.html#" target="_blank"><i class="fab fa-twitter"></i> </a>
</li>
<li>
<a href="chat.html#" target="_blank"><i class="fab fa-linkedin-in"></i></a>
</li>
<li>
<a href="chat.html#" target="_blank"><i class="fab fa-instagram"></i></a>
</li>
<li>
<a href="chat.html#" target="_blank"><i class="fab fa-dribbble"></i> </a>
</li>
</ul>
</div>
</div>
</div>

</div>
<div class="col-lg-3 col-md-6">

<div class="footer-widget footer-menu">
<h2 class="footer-title">For Mentee</h2>
<ul>
<li><a href="search.html">Search Mentors</a></li>
<li><a href="login.html">Login</a></li>
<li><a href="register.html">Register</a></li>
<li><a href="booking.html">Booking</a></li>
<li><a href="dashboard-mentee.html">Mentee Dashboard</a></li>
</ul>
</div>

</div>
<div class="col-lg-3 col-md-6">

<div class="footer-widget footer-menu">
<h2 class="footer-title">For Mentors</h2>
<ul>
<li><a href="appointments.html">Appointments</a></li>
<li><a href="chat.html">Chat</a></li>
<li><a href="login.html">Login</a></li>
<li><a href="register.html">Register</a></li>
<li><a href="dashboard.html">Mentor Dashboard</a></li>
</ul>
</div>

</div>
<div class="col-lg-3 col-md-6">

<div class="footer-widget footer-contact">
<h2 class="footer-title">Contact Us</h2>
<div class="footer-contact-info">
<div class="footer-address">
<span><i class="fas fa-map-marker-alt"></i></span>
<p> 3556 Beech Street, San Francisco,<br> California, CA 94108 </p>
</div>
<p>
<i class="fas fa-phone-alt"></i>
+1 315 369 5943
</p>
<p class="mb-0">
<i class="fas fa-envelope"></i>
<a href="https://mentoring-html.dreamguystech.com/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="49242c273d263b20272e092c31282439252c672a2624">[email&#160;protected]</a>
</p>
</div>
</div>

</div>
</div>
</div>
</div>


<div class="footer-bottom">
<div class="container-fluid">

<div class="copyright">
<div class="row">
<div class="col-12 text-center">
<div class="copyright-text">
<p class="mb-0">&copy; 2020 Mentoring. All rights reserved.</p>
</div>
</div>
</div>
</div>

</div>
</div>

</footer>-->

</div>


<div class="modal fade call-modal" id="voice_call">
<div class="modal-dialog modal-dialog-centered" role="document">
<div class="modal-content">
<div class="modal-body">

<div class="call-box incoming-box">
<div class="call-wrapper">
<div class="call-inner">
<div class="call-user">
<img alt="User Image" src="assets/img/user/user.jpg" class="call-avatar">
<h4>Marvin Downey</h4>
<span>Connecting...</span>
</div>
<div class="call-items">
<a href="javascript:void(0);" class="btn call-item call-end" data-bs-dismiss="modal" aria-label="Close"><i class="material-icons">call_end</i></a>
<a href="voice-call.html" class="btn call-item call-start"><i class="material-icons">call</i></a>
</div>
</div>
</div>
</div>

</div>
</div>
</div>
</div>


<div class="modal fade call-modal" id="video_call">
<div class="modal-dialog modal-dialog-centered" role="document">
<div class="modal-content">
<div class="modal-body">

<div class="call-box incoming-box">
<div class="call-wrapper">
<div class="call-inner">
<div class="call-user">
<img class="call-avatar" src="assets/img/user/user.jpg" alt="User Image">
<h4>Richard Wilson</h4>
<span>Calling ...</span>
</div>
<div class="call-items">
<a href="javascript:void(0);" class="btn call-item call-end" data-bs-dismiss="modal" aria-label="Close"><i class="material-icons">call_end</i></a>
<a href="video-call.html" class="btn call-item call-start"><i class="material-icons">videocam</i></a>
</div>
</div>
</div>
</div>

</div>
</div>
</div>
</div>


<script data-cfasync="false" src="https://mentoring-html.dreamguystech.com/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script src="<?php echo $this->Html->url('/'); ?>assets/js/bootstrap.bundle.min.js"></script>

<script src="<?php echo $this->Html->url('/'); ?>assets/js/script.js"></script>
</body>
</html>