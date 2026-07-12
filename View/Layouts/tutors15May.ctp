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
<?php echo $this->Html->css('edu_css');?>
<?php echo $this->Html->css('jquery.ui.all');?>
<link href='http://fonts.googleapis.com/css?family=Open+Sans:600,400,300,700' rel='stylesheet' type='text/css'>
<?php echo $this->Html->script('jquery.min');?>
<?php echo $this->Html->script('home_js');?>
<?php echo $this->Html->script('jquery.fancybox-1.3.4.pack');?>
<?php echo $this->Html->script('validation');?>
<?php echo $this->Html->css('responsive.css');?>
<?php echo $this->Html->css('popup.css');?>

<?php echo $this->Html->script('jquery-ui.js');?>
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-41211344-1', 'homeworkguru.com');
  ga('send', 'pageview');

</script>
</head>


<body>
<div class="main_div" id="primary">
  <div class="w100p brdblue10px" id="scroll">
    <div class="container container915">
		
     	<?php echo $this->element('header');?>
		<?php echo $this->Session->flash(); ?>

      <div class="cb4"></div>
      <!-- box start-->
       <?php echo $content_for_layout ?>
      <!-- inner gray box start close-->
      <div class="cb4"></div>
      <div class="sep w100p fl"></div>
   
		
		<?php echo $this->element('social');?>
		

	  <div class="cb2"></div>
	  <div class="sep w100p fl"></div>
	  <div class="cb2"></div>
	  
	    <div class="w100p fl">
		
		<div class="fl">
		
		
		<?php echo $this->Html->link(
					$this->Html->image('satisfaction_icon.png', array('alt' => '', 'border' => '0' )),
					'http://homeworkguru.com/',
					array('target' => '_blank', 'escape' => false)
				);
			?>
			<?php echo $this->Html->link(
					$this->Html->image('no_plagiarism.png', array('alt' => '', 'border' => '0' )),
					'http://homeworkguru.com/',
					array('target' => '_blank', 'escape' => false)
				);
			?>
		<!--<a id="bbblink" class="sevtbum" href="http://www.bbb.org/atlanta/business-reviews/tutoring/tutorology-in-conyers-ga-27430251#bbbseal" title="Tutorology, LLC, Tutoring, Conyers, GA" style="display: block;position: relative;overflow: hidden; width: 60px; height: 98px; margin: 0px; padding: 0px;"><img style="padding: 0px; border: none;" id="bbblinkimg" src="http://seal-atlanta.bbb.org/logo/sevtbum/tutorology-27430251.png" width="120" height="98" alt="Tutorology, LLC, Tutoring, Conyers, GA" /></a><script type="text/javascript">var bbbprotocol = ( ("https:" == document.location.protocol) ? "https://" : "http://" ); document.write(unescape("%3Cscript src='" + bbbprotocol + 'seal-atlanta.bbb.org' + unescape('%2Flogo%2Ftutorology-27430251.js') + "' type='text/javascript'%3E%3C/script%3E"));</script>
		-->
		
		</div>
		<div class="fr fs12 fc_00 mt4"> <span class="fl mt1"></span> <?php echo $this->Html->link(
					$this->Html->image('paypal.jpg', array('alt' => '', 'border' => '0','width'=>"71" ,'height'=>"23" )),
					'http://homeworkguru.com/',
					array('target' => '_blank', 'escape' => false)
				);
			?>
			<?php echo $this->Html->link(
					$this->Html->image('mastercard.jpg', array('alt' => '', 'border' => '0','width'=>"37" ,'height'=>"23" )),
					'http://homeworkguru.com/',
					array('target' => '_blank', 'escape' => false)
				);
			?>
			<?php echo $this->Html->link(
					$this->Html->image('visa.jpg', array('alt' => '', 'border' => '0','width'=>"38" ,'height'=>"23" )),
					'http://homeworkguru.com/',
					array('target' => '_blank', 'escape' => false)
				);
			?>
			<?php echo $this->Html->link(
					$this->Html->image('amex.jpg', array('alt' => '', 'border' => '0','width'=>"37" ,'height'=>"23" )),
					'http://homeworkguru.com/',
					array('target' => '_blank', 'escape' => false)
				);
			?>
			<?php echo $this->Html->link(
						$this->Html->image('discover.jpg', array('alt' => '', 'border' => '0','width'=>"36" ,'height'=>"23" )),
						'http://homeworkguru.com/',
						array('target' => '_blank', 'escape' => false)
					);
				?>
		      <div class="cb2"></div>
		</div>
		
		
		</div>
	  
      <div class="cb"></div>
    </div>
    <!-- box start close-->
    <div class="cb"></div>
	
    <!-- container close-->
  </div>
  <!-- top menu close-->
</div>

<div class="cb"></div>
	<?php echo $this->element('footer');?>
	<?php echo $this->element('sql_dump'); ?>
<div class="cb"></div>
<!-- main div close-->
</div>

