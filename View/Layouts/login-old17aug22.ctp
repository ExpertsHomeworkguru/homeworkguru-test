<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta http-equiv="X-UA-Compatible" content="IE=8">
<title><?php echo $title_for_layout;?></title>
<?php echo $this->Html->css('edu_css');?>
<link href='http://fonts.googleapis.com/css?family=Open+Sans:600,400,300,700' rel='stylesheet' type='text/css'>
<?php echo $this->Html->script('jquery.min');?>
<?php echo $this->Html->charset(); ?>
<?php echo $this->Html->script('home_js');?>
<?php
		echo $this->Html->meta('icon');
		echo $this->fetch('meta');
		
		$user_id	=	$this->Session->read('user_id');
?>
</head>
<div class="main_div">
  <div class="w100p brdblue10px">
    <div class="container">
		
     	<?php echo $this->element('header');?>
		
      <div class="cb4"></div>
      <!-- box start-->
      <?php echo $content_for_layout; ?>
      <!-- inner gray box start close-->
      <div class="cb4"></div>
      <div class="sep w100p fl"></div>
      <div class="w250 p1" style="margin:0 auto">
		<?php echo $this->element('social');?>
		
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

</body>
</html>

