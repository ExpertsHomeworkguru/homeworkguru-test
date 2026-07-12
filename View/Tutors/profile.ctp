<script type="application/ld+json">
{
  "@context": "http://schema.org",
  "@type": "Organization",
  "name": "HomeworkGuru.com",
  "sameAs":"https://www.homeworkguru.com/",
  "url":"https://www.homeworkguru.com/",
  "logo":"https://www.homeworkguru.com/img/homelogo.png",
  "aggregateRating":{
  	"@type":"AggregateRating",
    "ratingValue":"5",
    "reviewCount":"5",
    "bestRating":"5",
    "author":{
    	"@type":"Organization",
        "name":"Google",
        "sameAs":"https://www.google.com/"
     },
     "url":"https://www.google.com/maps/place/Homework+Guru/@28.6295513,77.0800483,15z/data=!4m6!3m5!1s0x390d055574abde7b:0x8ad146788d1755ec!8m2!3d28.6295513!4d77.0800483!16s%2Fg%2F11fhtzn1_m?entry=ttu"}
}
</script>

<?php 

require_once APP . 'Vendor/connection.php';

            //fetched city value from location_city table
            $substring = "-";
            if (strpos($city, $substring) !== false) {
                 $city_value=str_replace("-"," ",$city);
            } else {
             $city_value = $city;
            }    
            $result4 = mysqli_query($con, "SELECT location_city FROM tutors WHERE location_city = '" . mysqli_real_escape_string($con, $city_value) . "'");
            $row4 = mysqli_fetch_array($result4);
            $cityValue = $row4['location_city'];
            $converted_city = ucwords($cityValue);
            //end
            $subscription = $tutor['Tutor']['subscription'];
			$city=$tutor['Tutor']['city'];
			$result2 = mysqli_query($con, "SELECT city FROM cities where id=$city");
								 $row2 = mysqli_fetch_array($result2);
			     $city_tutor= $row2['city'];
				$country=$tutor['Tutor']['country'];
			$result22 = mysqli_query($con, "SELECT country_name FROM countries where country_id=$country");
								 $row22 = mysqli_fetch_array($result22);
							
								$country_name= $row22['country_name'];
								
			$result222 = mysqli_query($con, "SELECT locality FROM localities where id='".$tutor['Tutor']['locality_id']."'");
			$row222 = mysqli_fetch_array($result222);
			$locality_name= $row222['locality'];
			
			
			$university=$tutor['Tutor']['university'];
			$result3 = mysqli_query($con, "SELECT institute FROM institutes where id=$university");
								 $row3 = mysqli_fetch_array($result3);
							
								$university_tutor= $row3['institute'];					
	$term = $this->request->params['pass'][0];
		$termsArray = explode("-",$term);
		//echo "<pre>";print_r($termsArray);
		
		$type=$termsArray[2];
	//	$topic=$termsArray[3];
	    $topic =str_replace("&"," ",$termsArray[3]);
	  
		if($termsArray[4]=='grade'){
		$grade_id=$termsArray[5];	
		}
		else{
		$grade_id=$termsArray[6];
		}
		
    $subjectDetail = $this->Session->read('Subject'); 
    $subject = $subjectDetail['subject'];
    $grade = $subjectDetail['grades'];
    $gradeText = "grade";
    if($grade > 12){
        $grade = $grades[$grade];
        $gradeText = "course-degree";
    }
    $tutorurl = "tutor-subject-".$subject."-".$gradeText."-".$grade; 

    $tutorGrade = $tutor['Tutorgrade'];
    $tutorsubject = $tutor['Tutorsubject'];
    $tutor = $tutor['Tutor'];

    $tgrades = array();
    foreach($tutorGrade as $tgrade){
        $tgrades[] = $grades[$tgrade["gradeId"]];
    }
    $tgrades = array_unique($tgrades);
    $tgrades = implode(", ",$tgrades);
    $tsubjects = array();

    foreach($tutorsubject as $tsubject){
        $tsubjects[] = $tsubject["subject"];
    }
    $tsubjects = array_unique($tsubjects);
    $tsubjects = implode(", ",$tsubjects);

    $tutorId = $tutor['id'];
    $tutorName = ($tutor['status']==2) ? $tutor['institute_name'] : $tutor['name'];
    $email = $tutor['email'];
    $mobile = $tutor['phone'];
    $startTime = $tutor['startTime']?substr($tutor['startTime'],0,5):"";
    $endTime   = $tutor['endTime']?substr($tutor['endTime'],0,5):"";
    $time = "";
    if($startTime !="" && $endTime!=""){
        $time =$startTime."-".$endTime;
    }else{
        $time ="09:00-20:00";
    }
$pass_to_contact = array('tutorId' => $tutorId,'startTime'=>$startTime,'endTime'=>$endTime,'type'=>$type,'topic'=>$topic,'grade_id'=>$grade_id);  
  $tutor['charges'] = $tutor['charges']?$tutor['charges']:200;
   //old code/// if($tutor['chargespriority'] == 2 && $tutor['chargesPerWord']){
        if($tutor['chargesPerWord']){
        $charges =   $tutor['chargesPerWord']." Per Word";
    }else{    
        $charges =   $tutor['chargesPerHour']?$tutor['chargesPerHour']:$tutor['charges'];
        $charges .= " / Hour";
    }
    $qualification = $higestQualification[$tutor['qualification']];

    $tutorImage = $tutor['tutorImage']?$tutor['tutorImage']:"tutorDefault.jpeg";
    $tutorDescrption = str_replace('"', "'", $tutor['description']);
    $currentUrl = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    //$tutorDescrption = str_replace('',)$tutor['description']; 

    if($tutorDescrption==""){
        $tutorDescrption = "<p>Hey I am ".$tutorName." Done my ".$qualification.".<p>";
        $tutorDescrption .= "<p>Having Skills to guide ".$tgrades."<p>";
        $tutorDescrption .= "<p>With Subject : ".$tsubjects."<p>" ;
    }
    $location   = ($tutor['city']!="")?$tutor['city']:"";
      $city_goog_location   = ($tutor['city_goog_location']!="")?$tutor['city_goog_location']:"";
    $courseName = $tutor['course']?$course[$tutor['course']] : ""; 
    $currency = array(
        'USD' => 'USD <i class="fa fa-dollar-sign"></i>',
        'CAD' => 'CAD <i class="fa fa-dollar-sign"></i>',
        'Pound' => '<i class="fa fa-pound-sign"></i>',
        'Euro' => '<i class="fa fa-euro-sign"></i>',
        'INR' => '<i class="fa fa-rupee-sign"></i>'
    );
    $charges = (!empty($tutor['selectCurrency'])) ? $currency[$tutor['selectCurrency']].$charges :'<i class="fa fa-rupee-sign"></i>'.$charges;
 //echo "<pre>"; print_r($tutor["havPenTablet"]);exit;
 if(($tutorurl != null) && ($tutorurl !='')){
 $imgg="https://www.homeworkguru.com/img/images/tutorImage/".$tutorImage;
 }else{
 $imgg="https://www.homeworkguru.com/img/images/tutorImage/tutorDefault.jpeg";    
 }
                          
                        if(($tutor["helpType"] == 1) || ($tutor["helpType"] ==3 )){
                            $helpType1 = "Online Tutoring - ".$tutor["chargesPerHour"]." per Hour";
                        }else{
                            $helpType1 = "Thesis / Research Paper Help - ".$tutor["chargesPerWord"]." per Word";
                        }
     if($startTime !="" && $endTime!=""){
        $startTime1 =$startTime;
        $endTime1=$endTime;
    }else{
       $startTime1 ="09:00";
        $endTime1 ="20:00";
    }
    $city_goog_location=$tutor["city_goog_location"];
    if(($city_goog_location !=NULL) && ($city_goog_location !='')){
        $loc_detail = $city_goog_location;
    }else{
        $loc_detail = $city_tutor;
    }
    $cityname=$tutor_city_name;
    
    if(($cityname !=NULL) && ($cityname !='')){
        $tutorcityname = $cityname;
    }else{
        $tutorcityname = '';
    }
    $pincode=$tutor_pincode['Tutor']['pincode'];
    
    if(($pincode !=NULL) && ($pincode !='')){
        $pincode_detail = $pincode;
    }else{
        $pincode_detail = '';
    }
    $structuredData = array(
        "@type" => "OfferCatalog",
        "itemListElement" => array()
    );
    foreach($selected_department as $department) {
        $structuredData["ItemListElement"][] = array(
            "@type" => "Offer",
            "itemOffered" => [
                "@type" => "Service",
                "name" => $department['stream'] .' tutoring'
            ]
        );
    }
    foreach($sub as $subs) {
        $structuredData["ItemListElement"][] = array(
           "@type" => "Offer",
           "itemOffered" => [
                    "@type" => "Service",
                    "name" => $subs['Tutorsubject']['subject'].' tutoring'
                ]
        );
    }
    $jsonLdScript = json_encode($structuredData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>


<script type="application/ld+json">
    {
        "@context" : "https://schema.org/",
        "@type" : "LocalBusiness",
        "url": "<?php echo $currentUrl; ?>",
        "name" : "<?php echo $tutorName; ?>",
        "areaServed":{
            "@type":"GeoCircle",
            "geoRadius": "5.0",
            "geoMidpoint": {
                "@type": "GeoCoordinates",
                "latitude": "<?php echo $myLatitude; ?>",
                "longitude": "<?php echo $myLongitude; ?>"
            }
        },
       "location": {
            "@type": "Place",
            "geo": {
              "@type": "GeoCoordinates",
              "latitude": "<?php echo $myLatitude; ?>",
              "longitude": "<?php echo $myLongitude; ?>"
            },
            "address": {
              "@type": "PostalAddress",
              "streetAddress": "<?php echo $loc_detail; ?>",
              "city":"<?php echo $tutorcityname; ?>",
              "location":"<?php 
                        if (!empty($localities)) {
                            $localityNames = [];
                            foreach ($localities as $locality) {
                                $localityNames[] = $locality['Locality']['locality'];
                            }
                            echo implode(', ', $localityNames);
                        } else {
                            echo 'No Locality';
                        }
                    ?>",
              
              "pincode":"<?php echo $pincode_detail; ?>"
            },
            "name": "<?php echo $loc_detail; ?>"
        },
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "<?php echo $loc_detail; ?>"
        },
        "description" : "<?php echo $tutorDescrption; ?>",
        "image" : ["<?php echo $imgg; ?>"],
        "priceRange": "<?php echo $helpType1; ?>",
        "openingHoursSpecification": [
            {
              "@type": "OpeningHoursSpecification",
              "opens": "<?php echo $startTime1; ?>",
              "closes": "<?php echo $endTime1; ?>"
            }
        ],
        "hasOfferCatalog": [
            <?php echo $jsonLdScript; ?>
        ]   
      }
     
    </script>
    
    

    <section class="breadcrumb-backgroundColor profile-header">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><?php echo $this->Html->link('Home', array('controller' => 'users', 'action' => 'home'));?></li>
                            <li class="breadcrumb-item"><?php echo $this->Html->link('Tutors', array('controller' => 'tutors', 'action' =>'online',$tutorurl));?></li>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo $tutorName; ?></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <div class="container">
            <div class=" wrapper-container clearfix">
                <div class="row d-flex proRow">
                    <div class="profile-avatar bd-highlight">
                        <?php if($subscription == 1) { ?>
                        <div class="verified-badge"></div>
                        <?php } ?>
                        <?php echo $this->Html->image("images/tutorImage/".$tutorImage,array('class'=>'img-fluid','alt' => 'Expert')); ?>
                    </div>
                    <div class="bd-highlight">
                        <div class="pro-details">
                            <h2><?php echo $tutorName; ?></h2>
                            <small><?php echo $courseName; ?></small>
                            <div class="exp"><span><i class="fal fa-briefcase"></i></span><?php echo $time; ?></div>
                            <div class="location"><span><i class="fal fa-map-marker-alt"></i></span><?php if(!empty($converted_city)){
                                
                                echo $converted_city;
                            }
                            else {
                                echo 'India';
                            }
                            ?>
                             <br>
                            <?php 
                            if($myCity != ''){ 
                              ?>
                              <span><i class="fas fa-city"></i></span>
                              <?php echo $myCity;
                            } else if(!empty($tutor_city_name)){
                              ?>
                                 <span><i class="fas fa-city"></i></span>
                                <?php echo $tutor_city_name;
                            } else {

                            }
                            
                            ?>
                            
                            
                            <?php //echo $city_tutor;?></div>
                        </div>
                    </div>
                    <div class="ml-auto pro-info-header bd-highlight">
                        <div class="clearfix pt-3">
                            <button type="button" class="btn btn-outline-primary btn-sm btn-radius mr-2 disabled" style="font-size:16px;">  <?php echo $charges;?></button>
                            <a href="https://www.homeworkguru.com/find-experts" title="Request a tutor"><button type="button" class="btn btn-primary btn-radius">Request a tutor</button></a>
                        </div>
                        <div class="clearfix pt-4"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!----new code---->
        <!--<section>
 <div class="container">
            <div class=" wrapper-container clearfix">
    <li class="list-group-item" itemprop="location areaServed address" itemscope itemtype="http://schema.org/PostalAddress http://schema.org/Place">
                                       <div class="display-flex">
                                           <span><i class="fas fa-map-marker-alt fixed-icon-margin" style="padding-left: 1px;"></i></span>
                                           <span itemprop="name">
                                            <?php
                                               /*if($locality_name !='') {
                                                  echo $locality_name.', ';
                                                }
                                                if($myCity != ''){ 
                                                    echo $myCity. ', ';
                                                } else if(!empty($tutor_city_name)){
                                                    echo $tutor_city_name. ', ';
                                                }
                                                if($myState != ''){
                                                    echo $myState; 
                                                } else {
                                                    echo $loc_detail; 
                                                }*/
                                            ?>
                                           </span>
                                       </div>
                                   </li>
                                       
    
</br>

                                             
                                               </div>
                                               </div>
                                                   </section>-->

<!----new code end-->
  <!-- /results -->
  
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-8">
                <div class="box-detail clearfix">
                    <h2 class="heading-24">About Me</h2>
                    <p class="text-justify"><?php echo $tutorDescrption; ?></p>
                </div>
                 <div class="box-detail clearfix">
                    <h2 class="heading-24">Expert Location</h2>
                    <div class="task-tags"> 
                    
                            <span>Country: 
                            <?php 
                              if($myCountry != '' ){
                                echo $myCountry;
                              } else if ($country_name != '') {
                                echo $country_name;
                              } else {
                                echo 'India';
                              }     
                              ?>                         
                            </span>

                            <?php 
                            if($myState != '' ){
                              ?>
                              <span>State: 
                                <?php echo $myState; ?>
                              </span>
                              <?php 
                            }                               
                            ?>
                            
                            <span>City/Province: 
                            <?php
                              if($myCity != '' ){
                                echo $myCity;
                              } else {
                                echo $loc_detail;
                              }    
                              ?>                          
                            </span> 
                            
                            <?php 
                            if($tutor['tutor_locality']){
                              ?>
                              <span>Localities: 
                                <?php echo $tutor['tutor_locality']; ?>
                              </span>
                              <?php 
                            }                               
                            ?>
                      
                       
                    </div>
                </div>
                <?php if(!empty($tutor['board_ids'])) { ?>
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Boards</h2>
                    <div class="task-tags"> 
                        <?php
                        $query_1 = mysqli_query($con, "SELECT board_name FROM boards where id IN (".$tutor['board_ids'].")");
                        while ($row_1 = mysqli_fetch_assoc($query_1)) {
                            echo '<span>'.$row_1['board_name'].'</span>';
                        }
                        
                        ?>
                    </div>
                </div>
                <?php } ?>
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Language OF Delivery</h2>
                    <div class="task-tags"> 
                        <?php
                        $language = explode(',', $tutor['delivery_language']);
                        foreach ($language as $lang) { ?>
                            <span><?= $lang; ?></span>  
                        <?php } ?>
                    </div>
                </div>
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Teaches</h2>
                    <div class="task-tags"> 
                    <?php
                        foreach($selected_department as $department) { 
                            echo "<span>".$department["stream"]."</span>";
                        }
                        /*if(count($tutorsubject)>0){
                            foreach($tutorsubject as $tsubject) { 
                                echo "<span>".$tsubject["subject"]."</span>";
                            }    
                        }else{
                            echo "<span>".$subject."</span>";
                        }*/
                    ?>    
                    </div>
                </div>
                 <div class="box-detail clearfix">
                    <h2 class="heading-24">My Topics</h2>
                    <div class="task-tags"> 
                     <?php  
                        foreach($sub as $subs) {
                          
                                echo "<span>".$subs['Tutorsubject']['subject']."</span>";
                            
                        } ?>
				
                    </div>
                </div>
                <?php 
                    $Experttype = $tutor_experttype['Tutor']['expert_type'];                    
                    $Expertsubtype = $tutor_expertsubtype['Tutor']['expert_subtype'];
                    ?>
                <div class="box-detail clearfix">
                    <h2 class="heading-24"><?php echo ucfirst($Experttype); ?> Type</h2>
                    <div class="task-tags"> 
                    <?php 
                        $symbol = (!empty($tutor['selectCurrency']))?$currency[$tutor['selectCurrency']]:'<i class="fal fa-rupee-sign"></i>';
                        // if(($tutor["helpType"] == 1) || ($tutor["helpType"] == 3)){
                        //     $helpType = "Online Tutoring - ".$symbol.$tutor["chargesPerHour"]." per Hour";
                        // }else{
                        //     $helpType = "Thesis / Research Paper Help - ".$symbol.$tutor["chargesPerWord"]." per Word";
                        // }
                        
                        if($Experttype == 'tutor' && $Expertsubtype == 'online'){
                            $helpType = "Online Tutor - ".$symbol.$tutor["chargesPerHour"]." per Hour";
                        }elseif($Experttype == 'tutor' && $Expertsubtype == 'home'){
                            $helpType = "Home Tutor - ".$symbol.$tutor["chargesPerHour"]." per Hour";
                        }
                        if($Experttype == 'trainer' && $Expertsubtype == 'personal'){
                            $helpType = "Personal Trainer - ".$symbol.$tutor["chargesPerHour"]." per Hour";
                        }elseif($Experttype == 'trainer' && $Expertsubtype == 'corporate'){
                            $helpType = "Corporate Trainer - ".$symbol.$tutor["chargesPerHour"]." per Hour";
                        }
                        if($Experttype == 'academic' && $Expertsubtype == 'writer'){
                            $helpType = "Academic Writer - ".$symbol.$tutor["chargesPerWord"]." per Word";
                        }elseif($Experttype == 'academic' && $Expertsubtype == 'editor'){
                            $helpType = "Academic Editor - ".$symbol.$tutor["chargesPerWord"]." per Word";
                        }elseif($Experttype == 'academic' && $Expertsubtype == 'proofreader'){
                            $helpType = "Academic Proofreader - ".$symbol.$tutor["chargesPerWord"]." per Word";
                        }
                        if($Experttype == 'counselors' && $Expertsubtype == 'counselor'){
                            $helpType = "Counselors Counselor - ".$symbol.$tutor["chargesPerHour"]." per Hour";
                        }elseif($Experttype == 'counselors' && $Expertsubtype == 'mentor'){
                            $helpType = "Counselors Mentor - ".$symbol.$tutor["chargesPerHour"]." per Hour";
                        }
                        
                        if($Experttype == 'institute' && $Expertsubtype == 'online'){
                            $helpType = "Online Institute - ".$symbol.$tutor["chargesPerHour"]." per Hour";
                        }elseif($Experttype == 'institute' && $Expertsubtype == 'classroom'){
                            $helpType = "Classroom Institute - ".$symbol.$tutor["chargesPerHour"]." per Hour";
                        }
                        ?>
                        <span><?php echo $helpType ; ?></span> 
                    </div>
                </div>
        <?php if($tutor['status'] != 2) { ?>
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Education</h2>
                    <div class="task-tags"> 
                        <span><?= $qualification; ?></span>
                        <span>Passing Year: <?= $tutor['passing_year']; ?></span>
                        <span><?= $courseName; ?></span>
                        <span><?= $university_tutor; ?></span>
                    </div>
                </div>
        <?php } ?>
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Grade</h2>
                    <div class="task-tags">
                    <?php  
                        foreach($tutorGrade as $grade) {
                            if($grades[$grade['gradeId']] != "" ){
                                echo "<span>".$grades[$grade['gradeId']]."</span>";
                            }
                        } ?>
                    </div>
                </div>
        <?php if($tutor['status'] != 2) { ?>
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Experience</h2>
                    <div class="task-tags">
                    <?php  
                        echo "<span>Academic Experience : ".$tutor["academicExp"]." Years</span>";
                        echo "<span>Industry Experience : ".$tutor["industryExp"]." Years</span>"; ?>          
                    </div>
                    <div class="task-tags">
                    <?php  
                        echo "<span>Job Profile  : ".$tutor["jobprofile"]."</span>";
                    ?>          
                    </div>
                </div>

                <div class="box-detail clearfix">
                    <h2 class="heading-24">Writing Type</h2>
                    <div class="task-tags">
                    <?php 
                        $writingType = explode(",",$tutor["writingType"]);
                        if(($tutor["writingType"] !='') && ($tutor["writingType"] !=NULL)){
                        if(in_array(1,$writingType)) echo "<span>Thesis</span>"; 
                        if(in_array(2,$writingType)) echo "<span>Research Paper</span>";
                        if(in_array(3,$writingType)) echo "<span>Dissertation</span>";
                        if(in_array(4,$writingType)) echo "<span>Essay</span>";
                        }
                        else{
                            echo "<span>NA</span>";
                        }
                        ?>
                    </div>
                </div>

                 <div class="box-detail clearfix">
                    <h2 class="heading-24">Session Delivered Through</h2>
                    <div class="task-tags">
                    <?php 
                        $sessionDelivery = explode(",",$tutor["sessionDelivery"]);
                           if(($tutor["sessionDelivery"] !='') && ($tutor["sessionDelivery"] !=NULL)){
                        if(in_array(1,$sessionDelivery)) echo "<span>Skype</span>"; 
                        if(in_array(2,$sessionDelivery)) echo "<span>Zoom</span>";
                        if(in_array(3,$sessionDelivery)) echo "<span>Google Hangouts</span>";
                        if(in_array(4,$sessionDelivery)) echo "<span>Email</span>"; 
                           }
                           else{
                               echo "<span>NA</span>";
                           }
                        ?>
                    </div>
                </div>
                
                 <div class="box-detail clearfix">
                    <h2 class="heading-24">Online Whiteboard Experience</h2>
                    <div class="task-tags">
                    <?php 
                      if(($tutor["whiteboardExperience"] !='') && ($tutor["whiteboardExperience"] !=NULL)){
                        if($tutor["whiteboardExperience"] == 1) echo "<span>YES</span>"; 
                        if($tutor["whiteboardExperience"] == 2) echo "<span>NO</span>"; 
                      }
                      else{
                          echo "<span>NA</span>";  
                      }
                        
                        ?>
                    </div>
                </div>
                <?php 
                
                if($tutor['helpType'] == 3){ ?>
                 <div class="box-detail clearfix">
                    <h2 class="heading-24">Job Location</h2>
                    <div class="task-tags"><span>
                    <?php 
                       
                           if(($tutor["job_location"] !='') && ($tutor["job_location"] !=NULL)){
                         echo $tutor['job_location']; 
                       
                        }
                        else{
                          echo "NA";  
                      }
                      ?></span>
                    </div>
                </div>
                  <div class="box-detail clearfix">
                    <h2 class="heading-24">Distance can Travel</h2>
                    <div class="task-tags"><span>
                    <?php 
                       
                           if(($tutor["distance_travel"] !='') && ($tutor["distance_travel"] !=NULL)){
                         echo $tutor['distance_travel']; 
                       
                        }
                        else{
                          echo "NA";  
                      }
                      ?></span>
                    </div>
                </div>
                <?php } ?>
                <!--<div class="box-detail clearfix">
                    <h2 class="heading-24">Pen Tablet Available</h2>
                    <div class="task-tags">
                    <?php 
                    
                        if($tutor["havPenTablet"] == 1) echo "<span>YES</span>"; 
                        if($tutor["havPenTablet"] == 2) echo "<span>NO</span>"; ?>
                    </div>
                </div>-->
                  <div class="box-detail clearfix">
                    <h2 class="heading-24">Technology Experience</h2>
                    <div class="task-tags">
                    <?php 
                        $technologyExperience = explode(",",$tutor["technologyExperience"]);
                           if(($tutor["technologyExperience"] !='') && ($tutor["technologyExperience"] !=NULL)){
                        if(in_array(1,$technologyExperience)) echo "<span>Microsoft Word</span>"; 
                        if(in_array(2,$technologyExperience)) echo "<span>Microsoft Excel</span>";
                        if(in_array(3,$technologyExperience)) echo "<span>Microsoft Powerpoint</span>";
                        }
                        else{
                          echo "<span>NA</span>";  
                      }
                      ?>
                    </div>
                </div>
                 
                  <!-- tools available part -->
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Tools Available</h2>
                    <div class="task-tags">
                    <?php 
                     
                       $tools_available = explode(",", $tutor["toolsAvailable"]);

                        if (!empty($tools_available)) {
                            if (in_array('1', $tools_available)) {
                                echo "<span>Pen Tablet</span>";
                            }
                            if (in_array('2', $tools_available)) {
                                echo "<span>Headphones with a Microphone</span>";
                            }
                            if (in_array('3', $tools_available)) {
                                echo "<span>Good Internet Connection</span>";
                            }
                        } else {
                            echo "<span>NA</span>";
                        }
                      ?>
                    </div>
                </div>
                <!-- end -->
        <?php } ?>
        
        <?php if($tutor['status'] == 2) { ?>
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Institute Details</h2>
                    <div class="task-tags">
                    <?php 
                        $businessTypeArray = ['sole'=>'Sole proprietorship', 'pvt_ltd'=>'Private Limited', 'public'=>'Public', 'llc'=>'LLC'];
                        echo "<span>Year of Incorporation : ".$tutor["institute_year_of_incorporation"]." </span>";
                        echo "<span>Total Years Operation : ".$tutor["institute_total_years_operation"]." </span>";
                        echo "<span>Total Branches : ".$tutor["institute_total_branches"]." </span>";
                        echo "<span>Business Type : ".$businessTypeArray[$tutor["institute_business_type"]]." </span>"; 
                    ?>          
                    </div>
                </div>
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Social Media Links</h2>
                    <div class="task-tags">
                    <div class="social-icons" style= "font-size: 36px;">
                        <a href="<?php echo !empty($tutor['institute_facebook']) ? $tutor['institute_facebook'] : '#';?>" target="_blank" class="facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="<?php echo !empty($tutor['institute_instagram']) ? $tutor['institute_instagram'] : '#';?>" target="_blank" class="instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="<?php echo !empty($tutor['institute_twitter']) ? $tutor['institute_twitter'] : '#';?>" target="_blank" class="twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="<?php echo !empty($tutor['institute_linkedin']) ? $tutor['institute_linkedin'] : '#';?>" target="_blank" class="linkedin">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                    </div>
                </div>

                 <?php if($tutor['instituteAward']) { ?>
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Institute Certification/Award</h2>
                    <div class="task-tags">
                        <a href="/img/images/instituteImage/<?php echo $tutor['instituteAward'];?>" target="_blank"><img src="/img/images/instituteImage/<?php echo $tutor['instituteAward'];?>" width="100px" alt="institute Award" /></a> 
                    </div>
                </div>
                <?php } ?>
                
                <?php if($tutor['instituteImage']) { ?>
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Institute Picture</h2>
                    <div class="task-tags">
                        <a href="/img/images/instituteImage/<?php echo $tutor['instituteImage'];?>" target="_blank"><img src="/img/images/instituteImage/<?php echo $tutor['instituteImage'];?>" width="100px" alt="institute picture" /></a> 
                    </div>
                </div>
                <?php } ?>
        <?php } ?>
            </div>
              <!-- /col -->
              
            <aside class="col-lg-4">
                <div class="contactForm  successmessage" ></div>
                <div class="box-detail contactForm" id='contactFormMain'>          
                    <?php echo $this->element('inc/contact',$pass_to_contact);?>
                </div>
                <ul class="share-buttons">
                    <li><a class="fb-share" href="#0"><i class="fab fa-facebook-f"></i> Share</a></li>
                    <li><a class="twitter-share" href="#0"><i class="fab fa-twitter"></i> Tweet</a></li>
                    <li><a class="gplus-share" href="#0"><i class="fab fa-linkedin-in"></i> Share</a></li>
                </ul>
            </aside>
        </div>
        <!-- /row --> 
    </div>
    <!-- /container --> 
<!-- similar teachers start here -->
<?php //include('inc/similarteachers.php') ?> 