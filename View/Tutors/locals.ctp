<?php
require_once APP . 'Vendor/connection.php';
    if(!empty($tutors)){
        $totalCount = count($tutors); 
    }?>
    <!-- searchform start here -->
    <?php echo $this->element('inc/searchform',array('totalCount' => $totalCount,'grade'=>$grade,
    'subject'=>$subject,'subjectAndStream'=>$subjectAndStream));
            $subss = $this->Session->read('Subject');
            $sub_name = $subss['subject'];
              $urlsnew= $_SERVER['REQUEST_URI']; 
    $parts1 = explode('-', $urlsnew);
    $locationnew= $parts1[6];
    
     $requestUri = $_SERVER['REQUEST_URI'];
     
     // Use explode to separate the string
    $parts = explode('-', $requestUri);
    
    // The last part will contain "bhubaneswar"
    $locationPart = end($parts);
    
    $substring = "_";
           if (strpos($locationPart, $substring) !== false) {
         		$loc_value=str_replace("_"," ",$locationPart);
         		        

          } else {
          	$loc_value = $locationPart;
          }
    // If needed, further clean the string to ensure it's just the location
    $location_richresult = strtolower(trim($loc_value));
    //print_r($location);die;
    
   // print_r($localities);die;
    ?>
    <?php

// Your Google Maps API Key
$apiKey = 'AIzaSyCzgKheZU3K3p1009nu6shlvaO4-qwivSA';

// Pincode and City
$pincode = '110001';  // Example Pincode
$city = 'New Delhi';   // Example City

// Construct the address for the API request
$address = urlencode($city . ', ' . $pincode);

// The API URL to get geolocation data
$url = "https://maps.googleapis.com/maps/api/geocode/json?address=$address&key=$apiKey";

// Send GET request to the Google Maps Geocoding API
$response = file_get_contents($url);
// print_r($response);die;
// Decode the JSON response
$responseData = json_decode($response, true);

// Check if the response contains valid data
if ($responseData['status'] == 'OK') {
    // Extract latitude and longitude from the API response
    $latitude = $responseData['results'][0]['geometry']['location']['lat'];
    $longitude = $responseData['results'][0]['geometry']['location']['lng'];
    
    // Output the latitude and longitude
    //echo "Latitude: " . $latitude . "<br>";
    //echo "Longitude: " . $longitude . "<br>";
} else {
    // Handle error if no results are found
    //echo "Geocoding failed: " . $responseData['status'];
}

?>

    <?php 

        if(!empty($country_name)){
            $addressCountry = $country_name['Country']['country_name'];
        }
        if(!empty($city_name)){
            $addressCity = $city_name['City']['city'];
        }
        if(!empty($postalCode)){
            $postalCode = $pincode;
        } else {
             $postalCode = "";
        }
    
    ?>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    "image": "https://homeworkguru.com/img/logo2.png",
    "address": {
        "@type": "PostalAddress",
        "addressLocality": "<?php echo $location_richresult; ?>",
         "areaServed": {
            "@type": "City",
            "name": "<?php 
                if (!empty($localities)) {
                    $localityNames = [];
                    foreach ($localities as $locality) {
                        $localityNames[] = $locality['Locality']['locality'];
                    }
                    echo implode(', ', $localityNames);
                } else {
                    echo 'No Locality';
                }
            ?>"
        }
    
    },
    "name": "Online <?php echo $sub_name; ?> Tutor in <?php echo $location_richresult; ?>",
    "description": "<?php echo $totalCount; ?> online <?php echo $sub_name; ?> teachers in <?php echo $location_richresult;?>. WhatsApp, message & call private teachers for tutoring & assignment help.",
    "aggregateRating": {
        "@type": "AggregateRating",
        "bestRating": 5,
        "ratingValue": 5,
        "ratingCount": 100
    },
    "url": "https://www.homeworkguru.com<?php echo $requestUri; ?>",
    "itemListElement": [
        <?php
        if (!empty($tutors)) {
            foreach ($tutors as $index => $tutor) {
                $tutorName = ($tutor['Tutor']['status']==2) ? $tutor['Tutor']['institute_name'] : $tutor['Tutor']['name'];
                $tutorProfileUrl = "tutor-" . $tutor['Tutor']['id'] . "-subject-" . str_replace(" ", "_", $subject) . "-" . str_replace(" ", "_", ucwords(strtolower($tutorName))) . "-in-" . str_replace(" ", "_", $city_value);
                
                // Create an array for the tutor's structured data
                $tutorData = [
                    "@type" => "ListItem",
                    "position" => $index + 1,
                    "item" => [
                        "@type" => "Tutor",
                        "name" => ucwords(strtolower($tutorName)),
                        "image" => "https://homeworkguru.com/images/tutorImage/" . $tutor['Tutor']['tutorImage'],
                        "description" => $tutor['Tutor']['description'] ?: "Experienced tutor in " . $subject,
                        "url" => "https://www.homeworkguru.com/tutors/profile/" . $tutorProfileUrl
                    ]
                ];

                echo json_encode($tutorData);
                if ($index < count($tutors) - 1) {
                    echo ",";
                }
            }
        }
        ?>
    ]
}
</script>





   
    <!-- searchform end here -->

    <div class="container mt-5">
        <div class="row">
        <?php
            if(!empty($tutors)){
                $totalCount = count($tutors);
                foreach($tutors as $tutor){
                    $tutorGrade = $tutor['Tutorgrade'];
                    $tutorsubject = $tutor['Tutorsubject'];
                    $tutor = $tutor['Tutor'];
                    $tutor_city = $tutor['tutor_city'];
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
					$academicExp=$tutor['academicExp'];
                    $tutorId = $tutor['id'];
                    $status = $tutor['status'];
                    $tutorName = ($status==2) ? ucwords(strtolower($tutor['institute_name'])) : ucwords(strtolower($tutor['name']));
                    $email = $tutor['email'];
                    $mobile = $tutor['phone'];
                    $subscription = $tutor['subscription'];
                    $startTime = $tutor['startTime']?substr($tutor['startTime'],0,5):"";
                    $endTime   = $tutor['endTime']?substr($tutor['endTime'],0,5):"";
                    $time = "";
                    if($startTime !="" && $endTime!=""){
                        $time =$startTime."-".$endTime;
                    }else{
                        $time ="09:00-20:00";
                    }

                    $tutor['Tutor'];
                    //$charges   = ($tutor['charges']!="")?" &#8377;".$tutor['charges']."/Hour":"200/Hour";

                    $tutor['charges'] = $tutor['charges']?$tutor['charges']:200;
                    if($tutor['chargespriority'] == 2){
                        $charges =   $tutor['chargesPerWord']." Per Word";
                    }else{
                        $charges =   $tutor['chargesPerHour']?$tutor['chargesPerHour']:$tutor['charges'];
                        $charges .= " Per Hour";
                    }
                    $charges   = $charges;
                    $qualification = $tutor['course']?$course[$tutor['course']]:"";

                    $tutorImage = $tutor['tutorImage']?$tutor['tutorImage']:"tutorDefault.jpeg";
                    $tutorDescrption = $tutor['description'];
                    if($tutorDescrption==""){
                        $tutorDescrption = "<p>Hey I am ".$tutorName." Done my ".$qualification.".<p>";
                        $tutorDescrption .= "<p>Having Skills to guide ".$tgrades."<p>";
                        $tutorDescrption .= "<p>With Subject : ".$tsubjects."<p>" ;
                    }
                    $location   = ($tutor['city']!="")?$tutor['city']:"";
                    $city=$location;
			        $result2 = mysqli_query($con, "SELECT city FROM cities where id=$city");
								 $row2 = mysqli_fetch_array($result2);
							
								$city_tutor= ltrim($row2['city']);
							$fetch_city=str_replace(" ","_",$city_tutor);

					 $goog_location   = ($tutor['city_goog_location']!="")?$tutor['city_goog_location']:"";
					 if(!empty($goog_location)){
                    $google_location=$goog_location;
					 }
                    $name = str_replace(' ', '_', $tutorName);
                    $tutor_name = strtolower($name);

                    $gradesMap = array(13=>"Graduate",14=>"PostGraduate",15=>"PHD",16=>"ProfessionalTraining");
        	        $gradeText = "grade";
                	if($grade > 12){
                		$grade = $gradesMap[$grade];
                		$gradeText = "course-degree";
                	}

                    $cityValue = str_replace(" ","_",$city_value);
                   // $converted_city = ucwords($city_value);
                     $subject=str_replace(" ","_",$subject);
                     
                    if($typo !='stream'){
                   
                       $tutorProfileUrl ="tutor-".$tutorId."-subject-".$subject."-".$name."-in-".$cityValue;  
                
                    }else{
                   
                    $tutorProfileUrl = "tutor-".$tutorId."-stream-".$subject."-".$name."-in-".$cityValue;
                    }
                    $currency = array(
                        'USD' => 'USD <i class="fa fa-dollar-sign"></i>',
                        'CAD' => 'CAD <i class="fa fa-dollar-sign"></i>',
                        'Pound' => '<i class="fa fa-pound-sign"></i>',
                        'Euro' => '<i class="fa fa-euro-sign"></i>',
                        'INR' => '<i class="fa fa-rupee-sign"></i>'
                    );
                    ?>
                    <div class="col-xl-4 col-lg-6 col-md-6"> 
                        <a href="<?php echo Router::url(array('controller'=>'tutors', 'action'=>'profile',$tutorProfileUrl))?>" >
                            <div class="gridview card box-shadow">
                                <figure> 
                                <?php if($subscription == 1){ ?>
                                    <span class="verified"></span> 
                                  <?php } ?>  
                                    <?php echo $this->Html->image("images/tutorImage/".$tutorImage,array('class'=>'img-fluid','alt' => 'Expert')); ?>
                                </figure>
                                <div class="card-body wrapper text-center">
                                    <h3 class="card-title"><?php echo $tutorName; ?></h3>
                                    <small><?php echo $qualification; ?></small> 
                                    <!-- <p class="card-text">---</p> --> 
                                </div>
                                <div class="card-footer courses-content d-flex justify-content-between align-items-center bg-white"> 
                                    <small class="exp"><span><i class="fal fa-briefcase"></i></span> <?php echo ($tutor['institute_total_years_operation']) ? $tutor['institute_total_years_operation'] : $academicExp; ?> Yrs</small> 
                                    <small class="wallet"><span><?= (!empty($tutor['selectCurrency']))?$currency[$tutor['selectCurrency']]:'<i class="fal fa-rupee-sign"></i>'; ?></span><?php echo $charges; ?></small> 
                                </div>
                                <div class="card-footer courses-content d-flex justify-content-between align-items-center bg-white">
                                    <small class="location"><span><i class="fal fa-map-marker-alt"></i></span> <?php 
                                   
                                        echo $tutor_city;
                                   
                                   ?></small>
                                    <small class="location"><span><!-- <i class="fa fa-handshake"></i> --></span><?php
                                  //type added on listing
                                        /*$help_type = $tutor['helpType'];

                                        if ($help_type == 1) {
                                            echo 'Online Tutoring'; 
                                        } else
                                        if ($expert_type['Tutor']['expert_type'] == 'tutor') {
                                            if ($expert_subtype['Tutor']['expert_subtype'] == 'online') {
                                                echo 'Tutor Online';
                                            } else if ($expert_subtype['Tutor']['expert_subtype'] == 'home') {
                                                echo 'Tutor Home';
                                            }
                                        } else if ($expert_type['Tutor']['expert_type'] == 'academic') {
                                            if ($expert_subtype['Tutor']['expert_subtype'] == 'writer') {
                                                echo 'Academic Writer';
                                            } else if ($expert_subtype['Tutor']['expert_subtype'] == 'editor') {
                                                echo 'Academic Editor';
                                            } else if ($expert_subtype['Tutor']['expert_subtype'] == 'proofreader') {
                                                echo 'Academic Proofreader';
                                            }
                                        } else if ($expert_type['Tutor']['expert_type'] == 'trainer') {
                                            if ($expert_subtype['Tutor']['expert_subtype'] == 'personal') {
                                                echo 'Trainer Personal';
                                            } else if ($expert_subtype['Tutor']['expert_subtype'] == 'corporate') {
                                                echo 'Trainer Corporate';
                                            }
                                        } else if ($expert_type['Tutor']['expert_type'] == 'counselors') {
                                            if ($expert_subtype['Tutor']['expert_subtype'] == 'counselor') {
                                                echo 'Counselors Counselor';
                                            } else if ($expert_subtype['Tutor']['expert_subtype'] == 'mentor') {
                                                echo 'Counselors Mentor';
                                            }
                                        }*/
                                        
                                        $help_type = $tutor['helpType'];

                                        if ($help_type == 1) {
                                            echo 'Online Tutoring'; 
                                        } else
                                        if ($tutor['expert_type'] == 'tutor') {
                                            if ($tutor['expert_subtype'] == 'online') {
                                                echo 'Tutor Online';
                                            } else if ($tutor['expert_subtype'] == 'home') {
                                                echo 'Tutor Home';
                                            }
                                        } else if ($tutor['expert_type'] == 'academic') {
                                            if ($tutor['expert_subtype'] == 'writer') {
                                                echo 'Academic Writer';
                                            } else if ($tutor['expert_subtype'] == 'editor') {
                                                echo 'Academic Editor';
                                            } else if ($tutor['expert_subtype'] == 'proofreader') {
                                                echo 'Academic Proofreader';
                                            }
                                        } else if ($tutor['expert_type'] == 'trainer') {
                                            if ($tutor['expert_subtype'] == 'personal') {
                                                echo 'Trainer Personal';
                                            } else if ($tutor['expert_subtype'] == 'corporate') {
                                                echo 'Trainer Corporate';
                                            }
                                        } else if ($tutor['expert_type'] == 'counselors') {
                                            if ($tutor['expert_subtype'] == 'counselor') {
                                                echo 'Counselors Counselor';
                                            } else if ($tutor['expert_subtype'] == 'mentor') {
                                                echo 'Counselors Mentor';
                                            }
                                        } else if ($tutor['expert_type'] == 'institute') {
                                            if ($tutor['expert_subtype'] == 'online') {
                                                echo 'Institute Online';
                                            } else if ($tutor['expert_subtype'] == 'classroom') {
                                                echo 'Institute Classroom';
                                            }
                                        }

                                    
                                    
                                  //  echo ($tutor['helpType'] == 1)?'Online Tutoring':'Academic Writing'; ?></small> 
                                </div>
                                <!--<div class="card-footer light-blue d-flex justify-content-between align-items-center"> 
                                  <!-- <span class="badge badge-pill badge-info">Coaching Center</span> -->
                                    <!-- <div class="score"><span class="black">Superb<em class="gray-color">350 Reviews</em></span></div> -->
                               <!-- </div>-->
                            </div>
                        </a>
                    </div>
                  <!-- /strip grid -->
                <!-- /row -->
                <?php 
                }
            } else { ?>
                <div class="noTutor" >
                    No Tutor Available For This Course
                </div>
            <?php 
            } ?>   
        </div>
    </div>
<!-- /container --> 

<!-- top categories start here -->  
<?php //echo $this->element('inc/topcategories');?>
<!-- top categories end here -->