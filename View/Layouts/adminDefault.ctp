<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title><?php  echo $title_for_layout?></title>
 </head><?php echo $this->html->meta('icon','/cakeproject/favicon.ico', array('type' =>'icon'));?><!-- Include external files and scripts here (See HTML helper for more info.) -->
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta http-equiv="content-language" content="en" />
	<meta name="robots" content="noindex,nofollow" />
<?php echo $scripts_for_layout ?>
</head>

<body>
<?php
echo  $this->Html->script('prototype');
print $this->Html->script('scriptaculous.js?load=effects');
print $this->Html->script('jquery');


?>
<?php
echo $this->Html->css('lightbox');
print $this->Html->css('layout/reset');
print $this->Html->css('layout/main');
print $this->Html->css('layout/2col');
print $this->Html->css('layout/1col');
print $this->Html->css('layout/style');
print $this->Html->css('layout/mystyle');

?>
<?php echo $this->Html->css('edu_css');?>
<?php echo $this->Html->css('select2.min');?>
<?php echo $this->Html->script('assets/js/jquery-1.12.4.min.js');?>
<?php echo $this->Html->script('select2.min.js');?>
<?php $file = 'main.js?ver='.time(); echo $this->Html->script($file);?><style>
 .login{text-align:centre;}
 .textStyle td{font-family:Arial, Helvetica, sans-serif; font-size:14px;}
</style>
<div id="main" >

	<!-- Tray -->
	<?php echo $this->element('header_admin');?>
	 <!-- /header -->

	<hr class="noscreen" />

	<!-- Columns -->
	<div  class="box" id="cols">

		<!-- Aside (Left Column) -->
		<?php echo $this->element('left'); ?>
		 <!-- /aside -->

		<hr class="noscreen" />

		<!-- Content (Right Column) -->
		<div id="content" class="box">

<?php echo $content_for_layout ?>
		</div> <!-- /content -->

	</div> <!-- /cols -->

	<hr class="noscreen" />
<br />
	<!-- Footer -->
	<?php echo $this->element('footer_admin');?>
	
	<?php echo $this->element('sql_dump'); ?>	 <!-- /footer -->

</div>
</body>
</html>
