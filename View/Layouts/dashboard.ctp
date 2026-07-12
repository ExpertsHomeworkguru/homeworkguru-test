<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=8">
    <link rel="canonical" href="<?php if($pageId =='About Us'){?>http://www.homeworkguru.com/pages/About+Us<?php }else{?>http://www.homeworkguru.com/<?php }?>" />
    <meta name="language" content="English" />
    <meta name="author" content="Homework Guru" />
    <?php
        $sub = $this->Session->read('Subject');
        if($page == 'single'){
            $currency = array(
                'USD' => 'USD $',
                'CAD' => 'CAD $',
                'Pound' => '£',
                'Euro' => '€',
                'INR' => '₹'
            ); 
            $chrg = (!empty($tutor['Tutor']['selectCurrency']))?$currency[$tutor['Tutor']['selectCurrency']]:'₹';
            $tutor['Tutor']['charges'] = $tutor['Tutor']['charges']?$tutor['Tutor']['charges']:200;
            if($tutor['Tutor']['chargespriority'] == 2 && $tutor['Tutor']['chargesPerWord']){
                $charges = $tutor['Tutor']['chargesPerWord']." Per Word";
            }else{    
                $charges = $tutor['Tutor']['chargesPerHour']?$tutor['Tutor']['chargesPerHour']:$tutor['Tutor']['charges'];
                $charges .= " Per Hour";
            } ?>
            <meta name="title" content="<?= $tutor['Tutor']['name'].', '.$sub['subject'] . ', online tutor '.$chrg. ' '.$charges; ?>" />
            <meta name="description" content="<?= ($tutor['Tutor']['description'] == '')?'Hey I am '.$tutor['Tutor']['name']:$tutor['Tutor']['description']; ?>">
            <title><?= $tutor['Tutor']['name'].', '.$sub['subject'] . ', online tutor '.$chrg. ' ' .$charges; ?></title>
        <?php }
        if($page == 'list'){ ?>
            <meta name="title" content="Online <?= $sub['subject']; ?> Tutor : Homework Guru " />
            <meta name="description" content="Online <?= $sub['subject']; ?> teachers | <?= $sub['subject']; ?> teachers | Call private <?= $sub['subject']; ?> teachers for tutoring">
            <title>Online <?= $sub['subject']; ?> Tutor : Homework Guru </title>
        <?php }
    ?>
    
    <meta name="Revisit-After" content="1 Days" />
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="rating" content="General" />
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="HandheldFriendly" content="true">
    
    <?php
    	echo $this->Html->charset();
    	echo $this->Html->meta('favicon.ioc');
    	echo $this->Html->meta('keywords',$keywords_for_layout);
    	//echo $this->Html->meta('description',$meta_description);		
    	
    ?>
	<?php echo $this->Html->css('edu_csstutor');?>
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
 <?php 
        $urls= $_SERVER['REQUEST_URI'];  
        $parts = explode('/', $urls);
        $keyword = end($parts);
        if($keyword == 'dashboard') {       
            $title = "Dashboard";
        }
    ?> 
<title><?php echo $title; ?></title>
<!-- common start here -->
 
<?php echo $this->element('inc/common');?>
<!-- common end here --> 
<!-- header start here -->
<?php echo $this->element('inc/header');?>
<!-- header end here -->
<main>
<?php echo $content_for_layout; ?> 
</main>
<!-- footer start here -->
 

<!-- footer end here -->