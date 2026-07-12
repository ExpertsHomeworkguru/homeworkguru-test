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
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-41211344-1', 'homeworkguru.com');
  ga('send', 'pageview');

</script>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<title>HomeWorkGuru</title>
<!-- common start here -->
 
<?php echo $this->element('inc/common');?>
<!-- common end here --> 
<!-- header start here -->
<?php echo $this->element('inc/header');?>
<!-- header end here -->
<main>
<?php echo $content_for_layout ?> 
</main>
<!-- footer start here -->
 
<?php echo $this->element('inc/footer');?>
<!-- footer end here -->