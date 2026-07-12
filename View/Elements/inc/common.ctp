<!-- favicon icon -->
<link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.png">
<?php echo $this->Html->css('dist/css/bootstrap.min.css');?>
<!-- css start here --> 
<?php echo $this->Html->css('assets/css/styles.css');?>
<?php echo $this->Html->script('assets/js/jquery-1.12.4.min.js');?>
<?php echo $this->Html->script('jquery-ui.js');?>
<?php $file = 'main.js?ver='.time(); echo $this->Html->script($file);?>
<?php echo $this->Html->css('jquery.ui.all');?>

<?php echo $this->Html->css('select2.min');?>
<?php echo $this->Html->script('select2.min.js');?>
</head>
<body>  