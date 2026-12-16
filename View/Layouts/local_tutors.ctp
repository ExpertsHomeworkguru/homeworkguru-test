
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $urls= $_SERVER['REQUEST_URI']; 
     // Use explode to separate the string
    $parts = explode('-', $urls);
    
    // The last part will contain "bhubaneswar"
    $locationPart = end($parts);
     $substring = "_";
           if (strpos($locationPart, $substring) !== false) {
         		$loc_value=str_replace("_"," ",$locationPart);
         		        

          } else {
          	$loc_value = $locationPart;
          }
    //   print_r($locationPart);die;
    // If needed, further clean the string to ensure it's just the location
    //$location_richresult = strtolower(trim($locationPart));
   // print_r($location_richresult);die;
    if (strpos($urls, "profile") !== false) {
    $parts = explode('-', $urls);
    
    $index = array_search('in', $parts);
     $remainingArray = array_slice($parts, $index + 1);
    $secondIndex = array_search('in', $remainingArray);
    $main_index = $secondIndex + 1;
    $loc = $remainingArray[$main_index];
    $location = str_replace('&', '', $loc);
    $url= $parts[0].'-'.$parts[1];
    
} else {
   $url=$urls;
  if (strpos($url, "online") !== false) {
    $parts = explode('-', $url);
    $position = array_search("in", $parts);
    $loc = str_replace('&', ' ', $parts[$position + 1]);
    $location= $loc;
    
  }
  }
  
 // echo "<pre>"; print_r($tutor['Tutor']); 
    ?>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=8">
    <link rel="canonical" href="<?php if($pageId =='About Us'){?>https://homeworkguru.com/pages/About+Us<?php }else{?>https://homeworkguru.com<?php echo h(strtok($url, '?')); }?>" />
    <meta name="language" content="English" />
    <meta name="author" content="Homework Guru" />
    <?php
     $arr=array();      if(!empty($selected_department)){
                        foreach($selected_department as $department) { 
                            array_push($arr,$department["stream"]);
                        }
                        $teach_data=implode(',',$arr);
     }else{
         $teach_data='';
     }
        $Experttype = $tutor_experttype['Tutor']['expert_type'];
        $Expertsubtype = $tutor_expertsubtype['Tutor']['expert_subtype'];
        $sub = $this->Session->read('Subject');
        if($page == 'single'){
            $currency = array(
                'USD' => 'USD $',
                'CAD' => 'CAD $',
                'Pound' => '£',
                'Euro' => '€',
                'INR' => '₹'
            ); 
                $chargeword = $chargeperword['Tutor']['chargesPerWord'];
                $chargehour = $chargeperhour['Tutor']['chargesPerHour'];
                $tutor_curr = $tutor_currency['Tutor']['selectCurrency'];
               
                if ($tutor_curr == 91) {
                    $currency_symbol = '₹';
                } elseif ($tutor_curr == 61) {
                    $currency_symbol = '€';
                } elseif ($tutor_curr == 44) {
                    $currency_symbol = '£';
                } elseif ($tutor_curr == 1 || $tutor_curr == 2) {
                    $currency_symbol = '$';
                } else {
                    $currency_symbol = '₹'; // You can set a default symbol here or handle it differently
                }
                
                
                if($myCity != '' ) {
                    $tutorCity = $myCity;
                } else if($tutor['Tutor']['city_goog_location'] != '') {
                    $tutorCity = $tutor['Tutor']['city_goog_location'];
                } else if($tutor_city_name != '') {
                    $tutorCity = $tutor_city_name;
                } else {
                    $tutorCity = $city_goog_location_tutor;
                }
                
            ?>
          <meta name="title" content="<?= (!empty($Expertsubtype) && !empty($Experttype)) ? $tutor['Tutor']['name'] . ',' . $teach_data . ', ' . $Expertsubtype . ' ' . $Experttype . ' ' . $currency_symbol . ' ' .($chargeword !== null ? $chargeword . ' Per Word' : $chargehour . ' Per Hour'). ' in ' . $loc_value : $tutor['Tutor']['name'] . ', ' . $teach_data . ' Online Tutor ' . $currency_symbol . ' ' . ($chargeword !== null ? $chargeword . ' Per Word' : $chargehour . ' Per Hour'). ' in ' . $loc_value; ?>" />

            <meta name="description" content="<?= ($tutor['Tutor']['description'] == '')?'Hey I am '.$tutor['Tutor']['name']:$tutor['Tutor']['description']; ?>">
            <title><?= (!empty($Expertsubtype) && !empty($Experttype)) ? $tutor['Tutor']['name'] . ',' . $teach_data . ', ' . $Expertsubtype . ' ' . $Experttype . ' ' . $currency_symbol . ' ' . ($chargeword !== null ? $chargeword . ' Per Word' : $chargehour . ' Per Hour') . ' in ' . $loc_value : $tutor['Tutor']['name'] . ', ' . $teach_data . ' Online Tutor ' . $currency_symbol . ' ' . ($chargeword !== null ? $chargeword . ' Per Word' : $chargehour . ' Per Hour') . ' in ' . $loc_value; ?>></title>
        <?php }
        if($page == 'list'){ ?>
            <meta name="title" content="Online <?= $sub['subject']; ?> tutors in <?=$loc_value; ?><?= !empty($location_richresult) ? ' in ' . $location_richresult : ''; ?>: Homework Guru " />
            <meta name="description" content="Online <?= $sub['subject']; ?> tutors In <?=$loc_value; ?> | <?= $sub['subject']; ?> tutors | WhatsApp, Message & Call private <?= $sub['subject']; ?> tutors for tutoring In <?=$loc_value; ?> <?= !empty($location_richresult) ? ' in ' . $location_richresult : ''; ?>">
            <title>Online <?= $sub['subject']; ?> tutors in <?=$loc_value; ?><?= !empty($location_richresult) ? ' in ' . $location_richresult : ''; ?> : Homework Guru </title>
        <?php }
    ?>
    
    <meta name="Revisit-After" content="1 Days" />
    <?php // Keep the test site out of search engines; index the live site.
    $isTestHost = (stripos(env('HTTP_HOST'), 'test.') === 0);
    ?>
    <meta name="robots" content="<?php echo $isTestHost ? 'noindex, nofollow, noarchive, nosnippet' : 'index,follow'; ?>">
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
    <!-- Google tag (gtag.js) -->
<script async
src="https://www.googletagmanager.com/gtag/js?id=UA-41211344-1"></scr
ipt>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', 'UA-41211344-1');
</script>
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9815685833678353"
     crossorigin="anonymous"></script>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<?php  
    $parts = explode('/', $urls);
    $keyword = end($parts);
   // Checking different keywords
    if($keyword == 'myAccount') {
        $title = "My Account";
    } elseif($keyword == 'mysubjects') {
        $title = "My Subjects";
    } elseif($keyword == 'myservices') {
        $title = "My Services";
    } elseif($keyword == 'buy-subscription') {
        $title = "Buy Subscription";
    } elseif($keyword == 'aboutme') {
        $title = "About Me";
    } elseif($keyword == 'changepassword') {
        $title = "Change password";
    } else {
        $title = "HomeWorkGuru"; // Default title
    }
?>
<!-- end -->
<title><?php echo $title; ?></title>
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