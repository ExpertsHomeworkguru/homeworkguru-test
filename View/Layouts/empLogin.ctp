
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title><?php echo $title_for_layout;?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">

<link rel="shortcut icon" type="image/x-icon" href="<?php echo $this->Html->url('/'); ?>assets/img/favicon.png">

<link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/css/bootstrap.min.css">

<link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/plugins/fontawesome/css/fontawesome.min.css">
<link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/plugins/fontawesome/css/all.min.css">

<link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/css/style.css">
<?php
		echo $this->Html->meta('icon');
		echo $this->fetch('meta');
		
		$emp_id	=	$this->Session->read('emp_id');
?>
</head>
<body class="account-page">

<div class="main-wrapper">

<div class="bg-pattern-style">
 <?php echo $content_for_layout; ?>
</div>

</div>


<script src="<?php echo $this->Html->url('/'); ?>assets/js/jquery-3.6.0.min.js"></script>

<script src="<?php echo $this->Html->url('/'); ?>assets/js/bootstrap.bundle.min.js"></script>

<script src="<?php echo $this->Html->url('/'); ?>assets/js/script.js"></script>
<?php echo $this->element('sql_dump'); ?>
</body>
</html>