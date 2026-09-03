<?php
require_once APP . 'Config/class.phpmailer.php';
require_once APP . 'Config/config.php';

require_once APP . 'Config/razorpay-php/Razorpay.php';
require_once APP . 'Config/dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

ob_start();

App::uses('AppController', 'Controller','CakeEmail');

class TutorsController extends AppController {
	/**
	* Controller name
	* @var string
	*/
	var $helpers=array('Html','Js','Form','Ajax','Session');
	var $name = 'Tutors';
	var $components=array('Session','RequestHandler','Email','Paginator');
	/**
	* This controller does not use a modelmy
	* @var array
	*/
	var $uses = array('Tutor','Product','Order','Schedule','Tutorgrade','Tutorsubject','Country','Coresubject','Department','Stream','Course','Stream_subject_mapping','DemoChat');

	/**
	 * Displays a view
	 * @param mixed What page to display
	 * @return void
	 */

	public function profile($tutorProfileId){

		$this->loadModel('Tutor');
		$this->loadModel('CityProvince');
		$this->loadModel('Locality');
	 	$tutorProfileArray = explode("-",$tutorProfileId);
	 //	print_r($tutorProfileArray);die;
	 	$tutorId = $tutorProfileArray[1];
	 	$this->Tutor->bindModel(
	 		array('hasMany' => 
	 			array(
	 				'Tutorgrade',
	 				array('className' 	=> 'Tutorgrade',
	 					'foreignKey'	=> false,
	 					'conditions' 	=> array('Tutorgrade.tutorId = Tutor.id')
	 				),
	 				'Tutorsubject',
	 				array('className' 	=> 'Tutorsubject',
	 					'foreignKey'	=> false,
	 					'conditions'	=> array('Tutorgrade.tutor_id = Tutor.id')
	 				)
	 			)
	 		)
	 	);

	 	$tutors = $this->Tutor->find("first",
	 			array('joins' => array(
	 				array(
	 					'table' 		=> 'tutorgrades', 
	 					'type' 			=> 'INNER',
	 					'conditions' 	=> array('tutorgrades.tutor_id = Tutor.id')
	 				)
	 			),
	 			"order"			=> "id DESC",
	 			"conditions"	=> array("Tutor.id"=>$tutorId)
	 		)
	 	);
	 
	    $tutor_experttype = $this->Tutor->find('first', array(
		    'conditions' => array(
		        'Tutor.id' => $tutorId
		    ),
		    'fields' => array('Tutor.expert_type')
		));
		$tutor_expertsubtype = $this->Tutor->find('first', array(
		    'conditions' => array(
		        'Tutor.id' => $tutorId
		    ),
		    'fields' => array('Tutor.expert_subtype')
		));
		$chargeperword = $this->Tutor->find('first', array(
		    'conditions' => array(
		        'Tutor.id' => $tutorId
		    ),
		    'fields' => array('Tutor.chargesPerWord')
		));
		$chargeperhour = $this->Tutor->find('first', array(
		    'conditions' => array(
		        'Tutor.id' => $tutorId
		    ),
		    'fields' => array('Tutor.chargesPerHour')
		));
		$tutor_currency = $this->Tutor->find('first', array(
		    'conditions' => array(
		        'Tutor.id' => $tutorId
		    ),
		    'fields' => array('Tutor.selectCurrency')
		));
		$tutor_pincode = $this->Tutor->find('first', array(
		    'conditions' => array(
		        'Tutor.id' => $tutorId
		    ),
		    'fields' => array('Tutor.pincode')
		));

        $tutor_city = $this->Tutor->find('first', array(
		    'conditions' => array(
		        'Tutor.id' => $tutorId
		    ),
		    'fields' => array('Tutor.tutor_city')
		));
		$tutor_city_name= $tutor_city['Tutor']['tutor_city'];
		
	 	$dep_list = explode(',', $tutors['Tutor']['department_list']);	
	 	$stream_list = explode(',', $tutors['Tutor']['stream_list']);
	 	$selected_department = [];
	 	if (!empty($dep_list[0])) {
	 		foreach ($dep_list as $key => $value) {
	 			$department = $this->Department->find("first",array('conditions'=>array('id'=>$value)));
	 			$streams = $this->Stream->find("first",array('conditions'=>array('id'=>$stream_list[$key])));
	 			$selected_department[] = array(
	 				'department_name'=> $department['Department']['name'],
	 				'stream' => $streams['Stream']['name']
	 			);
	 		}
	 	}else{
	 		$department = $this->Department->find("first",array('conditions'=>array('id'=>$tutors['Tutor']['department'])));
	 		$streams = $this->Stream->find("first",array('conditions'=>array('id'=>$tutors['Tutor']['stream'])));
	 		$selected_department[] = array(
	 			'department_name'=> $department['Department']['name'],
	 			'stream' => $streams['Stream']['name']
	 		);
	 	}
	 	$city_value = $tutorProfileArray[6];
	 	   $city_province = $this->CityProvince->find('first', array(
            'conditions' => array(
                'CityProvince.province LIKE' => '%' . $city_value . '%'
            ),
            'fields' => array('CityProvince.id')
        ));
	   // print_r($city_province['CityProvince']['id']);die;

       // $cityprovince_id = $city_province['CityProvince']['id'];
        
        if (!empty($city_province)) {
            $cityprovince_id = $city_province['CityProvince']['id'];
        
            // Now search in the localities table using the city_id
            $localities = $this->Locality->find('all', array(
                'conditions' => array(
                    'Locality.city_id' => $cityprovince_id
                ),
                'fields' => array('Locality.locality') // Fetch the locality field
            ));
        	$this->set('localities',$localities); 
        }
				
	 	$this->set('tutor',$tutors);
	 	$this->set('tutor_experttype',$tutor_experttype);
	 	$this->set('tutor_expertsubtype',$tutor_expertsubtype);
	 	$this->set('chargeperword',$chargeperword);
	 	$this->set('chargeperhour',$chargeperhour);
	 	$this->set('tutor_currency',$tutor_currency);
	 	$this->set('tutor_pincode',$tutor_pincode);
    	$this->set('tutor_city_name',$tutor_city_name);
	 
        //START Get all all locations param

    	$tutorCountryId = $tutors['Tutor']['country'];
    	$tutorStateId 	= $tutors['Tutor']['state'];
    	$tutorCityId 	= $tutors['Tutor']['city'];
    	
    	$tutorLocalityId 	= $tutors['Tutor']['locality_id'];


    	
    	// get Country name
    	if ($tutorCountryId != '') {
    		$myCountryDetails = $this->Tutorsubject->query("Select country_name from countries where country_id=".$tutorCountryId);
        	$myCountry = $myCountryDetails[0]['countries']['country_name'];
    	} else {
    		$myCountry = '';
    	}
        

    	// get State name    	
    	if ($tutorStateId != '') {
    		$myStateDetails = $this->Tutorsubject->query("Select city from cities where country_id=".$tutorCountryId." AND id=".$tutorStateId);
        	$myState = $myStateDetails[0]['cities']['city'];
    	} else {
    		$myState = '';
    	}
        
        // get City name    	
    	if ($tutorCityId != '' && $tutorCityId != '1') {
    		$myCityDetails = $this->Tutorsubject->query("Select province from city_provinces where country_id=".$tutorCountryId." AND id=".$tutorCityId);
        	$myCity = $myCityDetails[0]['city_provinces']['province'];
            if($tutorLocalityId) {
                $localityLatLong = $this->Locality->find("first",array('conditions'=>array('id'=>$tutorLocalityId)));
                $myLatitude = $localityLatLong['Locality']['latitude'];
                $myLongitude = $localityLatLong['Locality']['longitude'];
            }else {
                $myLatLongDetails = $this->Tutorsubject->query("Select latitude,longitude from latitude_longitude where city_id=".$tutorCityId);
            	$myLatitude = $myLatLongDetails[0]['latitude_longitude']['latitude'];
            	$myLongitude = $myLatLongDetails[0]['latitude_longitude']['longitude'];
            }
    	} else {
    		$myCity = '';
    		$myLatitude = '';
        	$myLongitude = '';
    	}
    	
    	//echo $myLatitude.'__'.$myLongitude;
    	
    	


    	
    	$city_goog_location_tutor= $tutor_city['Tutor']['city_goog_location'];
    	$this->set('city_goog_location_tutor', $city_goog_location_tutor);

    	$this->set('myCity',$myCity);
    	$this->set('myState',$myState);
    	$this->set('myCountry',$myCountry);
    	
    	
    	if($myLatitude == "" || $myLongitude =="") {
    	    
    	    
    	    if($myCity != ''){
    	        $tutorCity = $myCity;
    	    } else  if ($tutor_city_name != ''){
    	        $tutorCity = $tutor_city_name;
    	    } else if ($city_goog_location_tutor != '') {
    	         
    	         $tutorCity = $city_goog_location_tutor;
    	    } else {
    	        $tutorCity = $myState;
    	    }
            
            
    	    $fetchLatLong = $this->getLatLong($tutorCity);
    	  
            // Decode JSON into a PHP associative array
            $data = json_decode($fetchLatLong, true);
            
            // Access individual values
            $myLatitude = $data['latitude'];
            $myLongitude = $data['longitude'];
    	}
    	
    	
    	$this->set('myLatitude',$myLatitude);
    	$this->set('myLongitude',$myLongitude);

	 	//END LOCATION PARAM
	 	

	 	$this->set('page','single');
	 	$course = $this->Course->find("list",array('fields'=>array('courseId','courseName')));
	 	$this->set('course',$course);
	 	$this->set('selected_department',$selected_department);	
	 	$sub=$this->Tutorsubject->find('all', array('conditions'=>array('tutor_id'=>$tutorId)));
	 	$this->set('sub', $sub);
	 	$this->layout ='tutors';
	 }
	 
	 
	 public function getLatLong($city){
	     
	    //$city = "Kolkata";
        $url = "https://nominatim.openstreetmap.org/search?q=" . urlencode($city) . "&format=json&limit=1&addressdetails=1";
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Provide a valid User-Agent, as required by Nominatim's usage policy
        curl_setopt($ch, CURLOPT_USERAGENT, 'MyAppName/1.0 (contact@myapp.com)');
        
        // Capture the header and the body in the response
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_NOBODY, false);
        
        $response = curl_exec($ch);
        
        if ($response === false) {
            $latitude = '';
            $longitude = '';
        } else {
            // Separate headers from body
            $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
            $headers = substr($response, 0, $headerSize);
            $body = substr($response, $headerSize);
        
            // Attempt to decode the JSON body
            $data = json_decode($body, true);
            
            // If valid JSON was returned, attempt to read latitude and longitude
            if (!empty($data) && isset($data[0]['lat'], $data[0]['lon'])) {
                $latitude = $data[0]['lat'];
                $longitude = $data[0]['lon'];
        
            } else {
                $latitude = '';
                $longitude = '';
            }
        }
        
        $myData['latitude'] = $latitude;
        $myData['longitude'] = $longitude;
       
 		return json_encode($myData); 
        
        curl_close($ch);
	 }

	//Old Code Online 26-6-2025
/*	public function tutor(){
		$searchInput 	= $this->data['Subject']['subject'];
		$searchCity 	= $this->data['Subject']['city'];
		print_r($searchCity);die;
		$get_city = ltrim($searchCity);
	    $fetch_city=str_replace(" ","_",$get_city);
		$searchInputArr = explode("-",$searchInput);
		if($searchInputArr[0] == "stream"){
		
			$stream = $this->Stream->find("first",array('conditions'=>array('id'=>$searchInputArr[1])));
			$stream_str=$stream["Stream"]["name"];
			$fetch_stream=str_replace(" ","_",$stream_str);
		
		//old	$title = "tutor-stream-".$stream["Stream"]["name"];
		   	$title = "tutor-stream-".$fetch_stream;
		}else{
			$subject = $this->Coresubject->find("first",array('conditions'=>array('id'=>$searchInputArr[1])));
			$sub_str=$subject["Coresubject"]["name"];
			$fetch_subject=str_replace(" ","_",$sub_str);
		
			//old////$title = "tutor-subject-".$subject["Coresubject"]["name"];
			$title = "tutor-subject-".$fetch_subject;
		}
		// $subject =$this->data['Subject']['subject'];
		// $grade =$this->data['Subject']['grades'];
		// $grades = array(
		// 	13 =>"Graduate",
		// 	14 =>"PostGraduate",
		// 	15 =>"PHD",
		// 	16 =>"ProfessionalTraining"
		// );
		// $gradeText = "grade";
		// if($grade > 12){
		// 	$grade = $grades[$grade];
		// 	$gradeText = "course";
		// }
		// $tutorurl = $title."-".$gradeText."-".$grade."-in-".$fetch_city; 
       $tutorurl = $title."-in-".$fetch_city;
	//	print_r($tutorurl);die;
		$this->redirect('/tutors/online/'.$tutorurl);
	} */

	//Old Code Online 5-4-2025
/*	public function online(){
	  Configure::write('debug', 0);
    $this->loadModel('City');
     $this->loadModel('CityProvince');
     $this->loadModel('Locality');
    $this->loadModel('Tutor');
		if(isset($this->request->params["term"]) && !empty($this->request->params["term"])){
			$term = $this->request->params["term"];
			$termsArray = explode("-",$term);
    	$typo=$termsArray[1];
	    $this->set('typo',$typo);
			$subjectDetail = array();	 
				if(count($termsArray)>0){			    
					$subjectDetail['subject']=str_replace("_"," ",$termsArray[2]);
					//$subjectDetail['grades']=$termsArray[4];
          $city=$termsArray[4];                
          $substring = "_";
          if (strpos($city, $substring) !== false) {
         		$city_value=str_replace("_"," ",$city);
          } else {
          	$city_value = $city;
          }
         // print_r($city_value);die;
					$this->Session->delete('Subject');
				  $this->Session->write('Subject',$subjectDetail);
				}
		}else if($this->data){
			$this->Session->delete('Subject');
			$this->Session->write('Subject',$this->data['Subject']);
			$subjectDetail = $this->Session->read('Subject'); 
		}
		
     //  $city_value = 'BarapaliTown'; // Your variable

        $city_province = $this->CityProvince->find('first', array(
            'conditions' => array(
                'CityProvince.province LIKE' => '%' . $city_value . '%'
            ),
            'fields' => array('CityProvince.id')
        ));
	   // print_r($city_province['CityProvince']['id']);die;

       // $cityprovince_id = $city_province['CityProvince']['id'];
        
        if (!empty($city_province)) {
        $cityprovince_id = $city_province['CityProvince']['id'];
    
        // Now search in the localities table using the city_id
        $localities = $this->Locality->find('all', array(
            'conditions' => array(
                'Locality.city_id' => $cityprovince_id
            ),
            'fields' => array('Locality.locality') // Fetch the locality field
        ));
        	$this->set('localities',$localities); 
       // print_r($localities);die;
        // Check if localities were found
        // if (!empty($localities)) {
        //     foreach ($localities as $locality) {
        //         echo $locality['Locality']['locality'] . "<br>"; // Print each locality
        //     }
        // }
        }

		//$grade   = $subjectDetail['grades'];
		$subject = $subjectDetail['subject'];
		//$city =1;
		$this->Tutor->bindModel(
			array('hasMany' => 
				array(
					// 'Tutorgrade',
					// array('className' => 'Tutorgrade',
					// 	'foreignKey'=>false,
					// 	'conditions' => array('Tutorgrade.tutorId = Tutor.id')
					// ),
					'Tutorsubject',
					array('className' => 'Tutorsubject',
						'foreignKey'=>false,
						'conditions' => array('tutorsubjects.tutor_id = Tutor.id')
					)
				)
			)
		);
		if($subject == ''){
			$whereArr = array("Tutor.tutor_city"=>$city_value,"Tutor.city !=" =>'');
		}else{
				 $whereArr = array("tutorsubjects.subject LIKE "=>"%".$subject."%","Tutor.tutor_city"=>$city_value,"Tutor.city !=" =>'');
		       
				if($termsArray[1] == "stream"){	
			    $termsArray[2]=str_replace("_"," ",$termsArray[2]);
			    $sub_str=$termsArray[2];
			    $this->set('sub_str',$sub_str);
				$streams = $this->Stream->find("first",array('conditions'=>array('name'=>$termsArray[2])));
				$str=$streams["Stream"]["id"];
				
				$whereArr = array("tutorgrades.gradeId"=>$grade,"Tutor.tutor_city"=>$city_value,'FIND_IN_SET('.$str.',stream_list)');
				
				$this->set('selectedSubjectStream',"stream-".$streams["Stream"]["id"]);
				$this->set('subject',$termsArray[2]);
				$join = array(
					array(
						'table' => 'tutorgrades', 
						'type' => 'INNER',
						'conditions' => array('tutorgrades.tutor_id = Tutor.id')
					)
				);
		   	}else{
				$coreSubjects = $this->Coresubject->find("first",array('conditions'=>array('name'=>$termsArray[2])));
			    $this->set('selectedSubjectStream',"subject-".$coreSubjects["Coresubject"]["id"]);
					$this->set('subject',$termsArray[2]);
					// if($termsArray[2] == ''){
					// 	print_r('khali h');
					// }die;
				$join = array(
					// array(
					// 	'table' => 'tutorgrades', 
					// 	'type' => 'INNER',
					// 	'conditions' => array('tutorgrades.tutor_id = Tutor.id')
					// ),
					array(
						'table' => 'tutorsubjects', 
						'type' => 'INNER',
						'conditions' => array('tutorsubjects.tutor_id = Tutor.id')
					)
				);
		   	}   
		  }
	   	$tutors = $this->Tutor->find("all",
			array(
				"joins"		=> $join,
				"order"		=>"id DESC",
				"conditions"=>$whereArr
			//	"fields" => array("DISTINCT Tutor.id", "Tutor.*")
				
			)
		);
		   //changes done for profile url	
   	    $tutor_id = $tutors[0]['Tutor']['id'];
		$expert_type = $this->Tutor->find('first', array(
		    'conditions' => array(
		        'Tutor.id' => $tutor_id
		    ),
		    'fields' => array('Tutor.expert_type')
		));
		$this->set('expert_type',$expert_type); 

     	$expert_subtype = $this->Tutor->find('first', array(
     		  'conditions' => array(
		        'Tutor.id' => $tutor_id
		    ),
    	'fields' => array('Tutor.expert_subtype')));	
     	$this->set('expert_subtype',$expert_subtype); 
     	//end
     	// start to get country name and pincode
		$city_id = $tutors[0]['Tutor']['city'];
		$locationcity_id = $tutors[0]['Tutor']['location_city'];
		$country_id = $tutors[0]['Tutor']['country'];
		$pincode = $tutors[0]['Tutor']['pincode'];

		$city_name = $this->City->find('first', array(
		    'conditions' => array(
		        'City.id' => $city_id
		    ),
		    'fields' => array('City.city')
		));

		$country_name = $this->Country->find('first', array(
		    'conditions' => array(
		        'Country.country_id' => $country_id
		    ),
		    'fields' => array('Country.country_name')
		));
		$this->set('city_name',$city_name);
		$this->set('country_name',$country_name);
		$this->set('pincode',$pincode);
		// end 
	
		$this->set('tutors',$tutors);
		//$this->set('grade',$grade);
		$this->set('higestQualification',$higestQualification);
		$course = $this->Course->find("list",array('fields'=>array('courseId','courseName')));
        $this->set('course',$course);
		$subjects = $this->Coresubject->find('list');
		$streams  = $this->Stream->find("list");
		$subjectsWithPrefix = array(""=>"Subject");
		foreach ($subjects as $key => $value) {
			$subjectsWithPrefix[ "subject-" . $key] = $value;
		}
		$streamsWithPrefix = array();
		foreach ($streams as $key => $value) {
			$streamsWithPrefix[ "stream-" . $key] = $value;
		}
		$subjectAndStream = array_merge($subjectsWithPrefix,$streamsWithPrefix);
		$this->set("subjectAndStream",$subjectAndStream);
		$this->set('page','list');
		//	$city_array = $this->City->find("list",array("fields"=>array("city","city")));
		//	$this->set('city_array', $city_array);
		$cityArray = $this->Tutor->find('list', array(
    'fields' => array('Tutor.location_city', 'Tutor.location_city'),
       'order' => 'location_city asc' 
        ));

		// Normalize values to lowercase, trim, and remove duplicates
		$uniqueCityArray = array_unique(array_map('trim', array_map('strtoupper', $cityArray)), SORT_STRING);

		$trimmedArray = array_map('trim', array_keys($uniqueCityArray));

		// Combine the trimmed keys with the original values to create a new array
		$uniqueCityArray = array_combine($trimmedArray, $uniqueCityArray);
		
		function removeEntriesWithQuestionMark($array) {
		    // Create a new array to hold the filtered results
		    $filteredArray = [];
		    
		    // Loop through each element in the array
		    foreach ($array as $key => $value) {
		        // Check if the value does not contain '?'
		        if (strpos($value, '?') === false) {
		            // Add the item to the filtered array
		            $filteredArray[$key] = $value;
		        }
		    }
	    
			    // Return the filtered array
			    return $filteredArray;
		}

		// Apply the function to filter the array
		$filteredArray = removeEntriesWithQuestionMark($uniqueCityArray);

		$this->set('city_array', $filteredArray);
		
	//	$this->set('city_array', $uniqueCityArray);
				$this->set('city_value', $city_value);
				$this->layout ='tutors';
				//echo $this->request->params["term"]."ssss";exit;
	}
*/

	public function fillGrade(){
		$tutors = $this->Tutor->find("all");
		foreach($tutors as $tutor){
			$gdata = array();
			$gdata["tutor_id"]=$tutor["Tutor"]["id"];
			$grades =$tutor["Tutor"]["grade"];
			$grades = explode(",",$grades);
			//pr($tutor);
			foreach($grades as $grade){
				$gdata["gradeId"] = $grade;
				$this->Tutorgrade->create();
				$this->Tutorgrade->save($gdata);
			}		
		}
		exit;
	} 

	public function fillSubject(){
		$tutors = $this->Tutor->find("all");
		foreach($tutors as $tutor){
			$gdata = array();		
			$subjects =$tutor["Tutor"]["subject"];
			$subjects = explode(",",$subjects);
			//pr($tutor);
			foreach($subjects as $subject){
				$gdata["subject"] = $subject;
				$gdata["tutor_id"]=$tutor["Tutor"]["id"];
				$this->Tutorsubject->create();
				$this->Tutorsubject->save($gdata);
			}		
		}
		exit;
	} 

	public function schedule(){ 
		$username = "Guest";
		$this->loadModel('Country');
	     		$this->loadModel('Tutor');
	     			$this->loadModel('User');
	     				$this->loadModel('DemoChat');
    	date_default_timezone_set("Asia/Kolkata");
		$date = new \DateTime();
		//$date->setTimezone(new \DateTimeZone('+0800')); //GMT
		$dates= $date->format('Y-m-d H:i:s');
		if($this->Session->read('username') && !empty($this->Session->read('username'))){
			$username = $this->Session->read('username');
		}
		if($this->Session->read('email') && !empty($this->Session->read('email'))){
			$email = $this->Session->read('email');
		}
		$usermobile = "";
			
		$schedule["tutiondate"] = $_REQUEST['tutiondate'] ;
		$schedule["tutor_id"]   = $_REQUEST['tutorId']  ;
		$schedule["user_id"] = $this->Session->read('user_id');
		$schedule["message"] = $_REQUEST['message'];
		$schedule["type"] = $_REQUEST['type'];
		$schedule["topic"] = $_REQUEST['topic'];
		if($_REQUEST['grade_id']=='PostGraduate'){
			$grade=14;
		}
		else if($_REQUEST['grade_id']=='Graduate'){
			$grade=13;
		}
		else if($_REQUEST['grade_id']=='PHD'){
			$grade=15;
		}
		else if($_REQUEST['grade_id']=='ProfessionalTraining'){
			$grade=16;
		}
		else {
			$grade= $_REQUEST['grade_id'];
		}
	//	print_r($_REQUEST);
	//	die;
		$schedule["grade_id"] = $grade;
			$schedule["createdOn"] = $dates;
		//$startTimeHour = ($_REQUEST['startTimeHour'] > 9 )?$_REQUEST['startTimeHour']:"0".$_REQUEST['startTimeHour'];
		//$startTimeMin = ($_REQUEST['startTimeMin'] > 9 )?$_REQUEST['startTimeMin']:"0".$_REQUEST['startTimeMin'];
		$schedule["time"] = $_REQUEST['time'];
		$result = $this->Schedule->save($schedule);
		
		if(isset($result['Schedule']['id'])){
			$sched_id=$result['Schedule']['id'];
			/*$tutor = $this->Tutor->find("first",array("conditions"=>array("id"=>$schedule["tutor_id"])));
			$tutor_name= $tutor["Tutor"]["name"];
			$mailDetail = array();
			$mailDetail['to']="support@homeworkguru.com";
			$mailDetail['subject']= $username." Wants to Connect with ".$tutor_name;
			$mailDetail['from']   ="support@homeworkguru.com";
			$mailDetail['name']	  =	$username;
			$mailDetail['email']	  =	$email;
			$mailDetail['usermobile']	  =	$usermobile;
			$this->sendMail($mailDetail,$tutor);
			echo $result['Schedule']['id'];exit;*/
			if(!empty($this->Session->read('user_id'))){
			    $data['DemoChat']['demo_id'] = $sched_id;
		$data['DemoChat']['reply_from'] =  $this->Session->read('user_id');
		$data['DemoChat']['reply_to'] = $_REQUEST['tutorId'];
		$data['DemoChat']['reply'] = $_REQUEST['message'];
		$data['DemoChat']['reply_type'] = 'student';
		$data['DemoChat']['created'] = date('Y-m-d H:i:s');
		$data['DemoChat']['date'] = date('Y-m-d');
		$this->DemoChat->save($data);
			    ///////////////////////////mail to user start////////////////////////////
            			    	$name		=	$this->Session->read('username');
            					$userEmail	=	$this->Session->read('email');
            						$logo = "<a href='https://www.homeworkguru.com/' style='text-align:center' ><img src='https://homeworkguru.com/img/home.png' class='img-responsive' alt='Homework Guru' title='Homework Guru' style='height:100px;width:150px;' /></a>";
            		$txt ='<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<!-- start coded_template: id:27240644869 path:/Corona Email.html -->
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0 ">
    <meta name="format-detection" content="telephone=no">

    <!--[if !mso]>

<!-->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!--<![endif]-->
    <style type="text/css">
      body {
        margin: 0 auto;
        padding: 0;
        -webkit-text-size-adjust: 100% !important;
        -ms-text-size-adjust: 100% !important;
        -webkit-font-smoothing: antialiased !important;
      }
      img {
        border: 0 !important;
        outline: none !important;
      }
      p {
        Margin: 0px !important;
        Padding: 0px !important;
      }
      table {
        border-collapse: collapse;
        mso-table-lspace: 0px;
        mso-table-rspace: 0px;
      }
      td,
      a,
      span {
        border-collapse: collapse;
        mso-line-height-rule: exactly;
        
      }
      .ExternalClass * {
        line-height: 100%;
      }
      .em_defaultlink a {
        color: inherit !important;
        text-decoration: none !important;
      }
      .em_g_img+div {
        display: none;
      }
      a[x-apple-data-detectors],
      u+.em_body a,
      #MessageViewBody a {
        color: inherit !important;
        text-decoration: none !important;
        font-size: inherit !important;
        font-family: inherit !important;
        font-weight: inherit !important;
        line-height: inherit !important;
      }
      @media only screen and (max-width:667px) {
        .em_main_table {
          width: 100% !important;
        }
        .em_wrapper {
          width: 100% !important;
        }
        .em_hide {
          display: none !important;
        }
        .em_full_img img {
          width: 100% !important;
          height: auto !important;
        }
        .em_center {
          text-align: center !important;
        }
        .em_side10 {
          width: 10px !important;
        }
        .em_aside10 {
          padding: 0px 10px !important;
        }
        .em_side15 {
          width: 15px !important;
        }
        .em_aside15 {
          padding: 0px 15px !important;
        }
        .em_ptop {
          padding-top: 20px !important;
        }
        .em_pbottom {
          padding-bottom: 20px !important;
        }
        .em_h20 {
          height: 20px !important;
          font-size: 1px !important;
          line-height: 1px !important;
        }
        .em_h30 {
          height: 30px !important;
        }
        .em_mob_block {
          display: block !important;
        }
        .em_hauto {
          height: auto !important;
        }
        .em_clear {
          clear: both !important;
          width: 100% !important;
          display: block !important;
        }
        u+.em_body .em_full_wrap {
          width: 100% !important;
          width: 100vw !important;
        }
        .em_font37 {
          font-size: 30px !important;
          line-height: 34px !important;
        }
      }
      @media screen and (max-width: 480px) {
        .em_font37 {
          font-size: 20px !important;
          line-height: 24px !important;
        }
        .em_sky_w {
          width: 10% !important;
          height: auto !important;
        }
        .em_sky_w img {
          width: 10% !important;
          height: auto !important;
        }
        .em_font18 {
          font-size: 14px !important;
          line-height: 24px !important;
        }
      }
    </style>
    <meta name="generator" content="HubSpot">
 
    <meta name="x-apple-disable-message-reformatting">
    <meta name="robots" content="noindex,follow">
  </head>
  <body class="em_body" style="margin:0px auto; padding:0px;" bgcolor="#ffffff">

    <!-- == Header Section == -->
  
    <!-- == //Header Section == -->

    <!-- == Body Section == -->
	
    <table width="100%" border="0" cellspacing="0" cellpadding="0" class="em_full_wrap" bgcolor="#ffffff" style="table-layout:fixed;">
      <tbody>
        <tr>
          <td align="center" valign="top">
            <table align="center" width="750" border="0" cellspacing="0" cellpadding="0" class="em_main_table" style="width:750px; table-layout:fixed;">
              <tbody>
                <tr>
                  <td valign="top" align="center">
                    <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                      <tbody>
                        <tr>
                          <td valign="top" align="center" style="padding:0px 70px;" class="em_aside15">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                              <tbody>
							   <tr>
                          <td valign="top" align="center" style="padding:0px 60px;" class="em_aside15">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                              <tbody>
                                <tr>
                                  <td valign="top" align="center" class="em_defaultlink em_font18" style="font-size:25px; line-height:28px; color:#000000; font-weight:1000; font-family:  Montserrat, Arial, sans-serif; padding:13px 0px; background-color:#29B2E2">Homework Guru</td>
                                </tr>
                              </tbody>
                            </table>
                          </td>
                        </tr>
                                <tr>
                                  <td valign="top" align="left" class="em_defaultlink em_font18 em_ptop" style="font-size:14px; line-height:28px; color:#7E7A7A;font-weight:300; padding-top:58px;font-family:Verdana, Calibri, Tahoma, Serif;"><span style="font-weight:600;color:black;font-size:18px;">Hi '.$name.',</span><br>
                                    <br>
                                   Thank you for scheduling a demo with our expert.<br>
                                   
                                   Currently our
            experts are evaluating your request and will get back to you shortly.<br>
                                    In case you need any further support, you can directly email us&nbsp;at<br class="em_hide">
                                    <span style="font-weight:600;"><a href="mailto:hello@uplers.com" style="text-decoration:none; color:#000000;" data-hs-link-id="0" target="_blank">support@homeworkguru.com</a></span>
                                    </td>
                                </tr>
                                <tr>
                                  <td valign="top" align="left" class="em_defaultlink em_ptop em_pbottom em_font18" style="font-size:16px; line-height:28px; color:#7E7A7A; font-family:Verdana, Calibri, Tahoma, Serif; font-weight:200; padding-top:35px; padding-bottom:72px;">Kind Regards,<br>
                                    <span style="font-weight:600;">Allen Paul</span></td>
                                </tr>
                              </tbody>
                            </table>
                          </td>
                        </tr>
                       
						<tr>
                          <td>
						<hr>
						</td>
						</tr>
                        <tr>
                          <td valign="top" align="center" style="padding:0px 60px;" class="em_aside15">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                              <tbody>
                                <tr>
                                  <td valign="top" align="center" class="em_defaultlink em_font18" style="font-size:12px; line-height:28px; color:#000000; font-weight:500; font-family: Montserrat, Arial, sans-serif; padding:13px 0px;"><a href="https://www.homeworkguru.com/" target="_blank" style="color:#000000; text-decoration:none;" data-hs-link-id="0">Online Tutoring</a> &nbsp;&nbsp;|&nbsp;&nbsp; <a href="https://www.homeworkguru.com/" target="_blank" style="color:#000000; text-decoration:none;" data-hs-link-id="0">Homework Help</a> <span class="em_hide">&nbsp;&nbsp;|&nbsp;&nbsp;</span><span class="em_mob_block"></span> <a href="https://www.homeworkguru.com/" target="_blank" style="color:#000000; text-decoration:none;" data-hs-link-id="0">Thesis Help</a> &nbsp;&nbsp;|&nbsp;&nbsp; <a href="https://www.homeworkguru.com/" target="_blank" style="color:#000000; text-decoration:none;" data-hs-link-id="0">Admission Help</a></td>
                                </tr>
                              </tbody>
                            </table>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- == //Body Section == -->

    <!-- == Footer Section == -->
    <table width="100%" border="0" cellspacing="0" cellpadding="0" class="em_full_wrap" bgcolor="#ffffff" style="table-layout:fixed;">
      <tbody>
        <tr>
          <td align="center" valign="top">
            <table align="center" width="750" border="0" cellspacing="0" cellpadding="0" class="em_main_table" style="width:750px; table-layout:fixed; background-color:#efefef;" bgcolor="#efefef">
              <tbody>
                <tr>
                  <td valign="top" align="center" style="padding:0px 70px;" class="em_aside15">
                    <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                      <tbody>
                        <tr>
                          <td valign="top" align="center" style="padding-top:52px;" class="em_ptop">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                              <tbody>
                                <tr>
                                  <td valign="top" align="center">
                                    <table width="477" border="0" cellspacing="0" cellpadding="0" align="left" style="width:477px;" class="em_wrapper">
                                      <tbody>
                                        <tr>
                                          <td valign="top" align="center">
                                            <table width="477" border="0" cellspacing="0" cellpadding="0" align="center" style="width:477px;" class="em_wrapper">
                                              <tbody>
                                                <tr>
                                                  <td valign="top" align="center">
                                                    <table width="467" border="0" cellspacing="0" cellpadding="0" align="center" style="width:467px;" class="em_wrapper">
                                                      <tbody>
                                                        <tr>
                                                          <td valign="top" align="center">
                                                            <table border="0" cellspacing="0" cellpadding="0" align="left" class="em_wrapper">
                                                              <tbody>
                                                                <tr>
                                                                  <td valign="top" align="center" width="127" style="width:127px;"><a href="" target="_blank" style="text-decoration:none;" data-hs-link-id="1"><img src="https://homeworkguru.com/img/home.png" width="120" height="100" alt="Homework Guru" border="0" style="display:block; font-size:20px; line-height:24px; color:#000000; font-family:Arial, sans-serif; max-width:127px;" srcset="" sizes="(max-width: 127px) 100vw, 127px"></a></td>
                                                                </tr>
                                                              </tbody>
                                                            </table>
                                                          </td>
                                                        </tr>
                                                        <tr>
                                                          <td valign="top" align="left" class="em_defaultlink em_center" style="font-size:12px; line-height:18px; color:#000000; font-family: '."Montserrat".';, Arial, sans-serif; padding-top:21px;">© Copyright 2020 Homework Guru. All&nbsp;rights&nbsp;reserved.&nbsp;<a href="#" target="_blank" style="text-decoration:underline; color:#000000;" data-hs-link-id="0"></a></td>
                                                        </tr>
                                                      </tbody>
                                                    </table>
                                                  </td>
                                                  <td width="10" style="widt10px;" class="em_hide">&nbsp;</td>
                                                </tr>
                                              </tbody>
                                            </table>
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>

                                    <!--[if gte mso 9]></td><td valign="top"><![endif]-->
                                 
                                  </td>
                                </tr>
                              </tbody>
                            </table>
                          </td>
                        </tr>
                        <tr>
                          <td height="60" style="height:60px;" class="em_h20">&nbsp;</td>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                </tr>
              
              
              </tbody>
            </table>
          </td>
        </tr>
      </tbody>
    </table>

  </body>
</html>';
            $subject= "Thank you for asking us a question";
            $this->testing($txt,$userEmail,$subject); 	/////////////////////////////////////////mail to user end//////
            	////////////////////mail to admin/////////////////////////
            		$userId = $this->Session->read('user_id');
            	
	    		   $userData = $this->User->find('first', array(
	    		      
	    		       'conditions' =>
                array('User.id' => $userId,
                    'User.status' => 1)));	
                   
                    $mobile=$userData['User']['phone']; 
                      $country=$userData['User']['country'];
                      
                    $countryId = $this->Country->find('first', array(
	    		       'conditions' =>
                array('Country.country_id' => $country)));
                                 //   print_r($userData);                    
                                 
                     $countryName=$countryId['Country']['country_name'];
                    
                     $tutorId= $_REQUEST['tutorId'];
                      $tutoId = $this->Tutor->find('first', array(
	    		       'conditions' =>
                array('Tutor.id' => $tutorId)));	
                $tutorName=$tutoId['Tutor']['name'];
                
	    		$logo = "<a href='https://www.homeworkguru.com/' style='text-align:center' ><img src='https://homeworkguru.com/img/home.png' class='img-responsive' alt='Homework Guru' title='Homework Guru' style='height:100px;width:150px;' /></a>";
                		$txt ='<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<!-- start coded_template: id:27240644869 path:/Corona Email.html -->
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0 ">
    <meta name="format-detection" content="telephone=no">

    <!--[if !mso]>

<!-->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!--<![endif]-->
    <style type="text/css">
      body {
        margin: 0 auto;
        padding: 0;
        -webkit-text-size-adjust: 100% !important;
        -ms-text-size-adjust: 100% !important;
        -webkit-font-smoothing: antialiased !important;
      }
      img {
        border: 0 !important;
        outline: none !important;
      }
      p {
        Margin: 0px !important;
        Padding: 0px !important;
      }
      table {
        border-collapse: collapse;
        mso-table-lspace: 0px;
        mso-table-rspace: 0px;
      }
      td,
      a,
      span {
        border-collapse: collapse;
        mso-line-height-rule: exactly;
        
      }
      .ExternalClass * {
        line-height: 100%;
      }
      .em_defaultlink a {
        color: inherit !important;
        text-decoration: none !important;
      }
      .em_g_img+div {
        display: none;
      }
      a[x-apple-data-detectors],
      u+.em_body a,
      #MessageViewBody a {
        color: inherit !important;
        text-decoration: none !important;
        font-size: inherit !important;
        font-family: inherit !important;
        font-weight: inherit !important;
        line-height: inherit !important;
      }
      @media only screen and (max-width:667px) {
        .em_main_table {
          width: 100% !important;
        }
        .em_wrapper {
          width: 100% !important;
        }
        .em_hide {
          display: none !important;
        }
        .em_full_img img {
          width: 100% !important;
          height: auto !important;
        }
        .em_center {
          text-align: center !important;
        }
        .em_side10 {
          width: 10px !important;
        }
        .em_aside10 {
          padding: 0px 10px !important;
        }
        .em_side15 {
          width: 15px !important;
        }
        .em_aside15 {
          padding: 0px 15px !important;
        }
        .em_ptop {
          padding-top: 20px !important;
        }
        .em_pbottom {
          padding-bottom: 20px !important;
        }
        .em_h20 {
          height: 20px !important;
          font-size: 1px !important;
          line-height: 1px !important;
        }
        .em_h30 {
          height: 30px !important;
        }
        .em_mob_block {
          display: block !important;
        }
        .em_hauto {
          height: auto !important;
        }
        .em_clear {
          clear: both !important;
          width: 100% !important;
          display: block !important;
        }
        u+.em_body .em_full_wrap {
          width: 100% !important;
          width: 100vw !important;
        }
        .em_font37 {
          font-size: 30px !important;
          line-height: 34px !important;
        }
      }
      @media screen and (max-width: 480px) {
        .em_font37 {
          font-size: 20px !important;
          line-height: 24px !important;
        }
        .em_sky_w {
          width: 10% !important;
          height: auto !important;
        }
        .em_sky_w img {
          width: 10% !important;
          height: auto !important;
        }
        .em_font18 {
          font-size: 14px !important;
          line-height: 24px !important;
        }
      }
    </style>
    <meta name="generator" content="HubSpot">
 
    <meta name="x-apple-disable-message-reformatting">
    <meta name="robots" content="noindex,follow">
  </head>
  <body class="em_body" style="margin:0px auto; padding:0px;" bgcolor="#ffffff">

    <!-- == Header Section == -->
  
    <!-- == //Header Section == -->

    <!-- == Body Section == -->
	
    <table width="100%" border="0" cellspacing="0" cellpadding="0" class="em_full_wrap" bgcolor="#ffffff" style="table-layout:fixed;">
      <tbody>
        <tr>
          <td align="center" valign="top">
            <table align="center" width="750" border="0" cellspacing="0" cellpadding="0" class="em_main_table" style="width:750px; table-layout:fixed;">
              <tbody>
                <tr>
                  <td valign="top" align="center">
                    <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                      <tbody>
                        <tr>
                          <td valign="top" align="center" style="padding:0px 70px;" class="em_aside15">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                              <tbody>
							   <tr>
                          <td valign="top" align="center" style="padding:0px 60px;" class="em_aside15">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                              <tbody>
                                <tr>
                                  <td valign="top" align="center" class="em_defaultlink em_font18" style="font-size:25px; line-height:28px; color:#000000; font-weight:1000; font-family:  Montserrat, Arial, sans-serif; padding:13px 0px; background-color:#29B2E2">Homework Guru</td>
                                </tr>
                              </tbody>
                            </table>
                          </td>
                        </tr>
                                <tr>
                                  <td valign="top" align="left" class="em_defaultlink em_font18 em_ptop" style="font-size:14px; line-height:28px; color:#7E7A7A;font-weight:300; padding-top:58px;font-family:Verdana, Calibri, Tahoma, Serif;"><span style="font-weight:600;color:black;font-size:18px;">Hi,</span><br>
                                    <br>
                                   New Assignment Uploaded On Homework Guru.<br>
                                   
                                   Please find the details below<br>
                                   Student Name: '.$name.'<br>
                                   Email Id: '.$userEmail.'<br>
                                   Phone No.: '.$mobile.'<br>
                                   Country: '.$countryName.'<br>
                                   Expert Name: '.$tutorName.'<br>
                                 
                                    
                                    </td>
                                </tr>
                                <tr>
                                  <td valign="top" align="left" class="em_defaultlink em_ptop em_pbottom em_font18" style="font-size:16px; line-height:28px; color:#7E7A7A; font-family:Verdana, Calibri, Tahoma, Serif; font-weight:200; padding-top:35px; padding-bottom:72px;">Kind Regards,<br>
                                    <span style="font-weight:600;">Allen Paul</span></td>
                                </tr>
                              </tbody>
                            </table>
                          </td>
                        </tr>
                       
						<tr>
                          <td>
						<hr>
						</td>
						</tr>
                        <tr>
                          <td valign="top" align="center" style="padding:0px 60px;" class="em_aside15">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                              <tbody>
                                <tr>
                                  <td valign="top" align="center" class="em_defaultlink em_font18" style="font-size:12px; line-height:28px; color:#000000; font-weight:500; font-family: Montserrat, Arial, sans-serif; padding:13px 0px;"><a href="https://www.homeworkguru.com/" target="_blank" style="color:#000000; text-decoration:none;" data-hs-link-id="0">Online Tutoring</a> &nbsp;&nbsp;|&nbsp;&nbsp; <a href="https://www.homeworkguru.com/" target="_blank" style="color:#000000; text-decoration:none;" data-hs-link-id="0">Homework Help</a> <span class="em_hide">&nbsp;&nbsp;|&nbsp;&nbsp;</span><span class="em_mob_block"></span> <a href="https://www.homeworkguru.com/" target="_blank" style="color:#000000; text-decoration:none;" data-hs-link-id="0">Thesis Help</a> &nbsp;&nbsp;|&nbsp;&nbsp; <a href="https://www.homeworkguru.com/" target="_blank" style="color:#000000; text-decoration:none;" data-hs-link-id="0">Admission Help</a></td>
                                </tr>
                              </tbody>
                            </table>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- == //Body Section == -->

    <!-- == Footer Section == -->
    <table width="100%" border="0" cellspacing="0" cellpadding="0" class="em_full_wrap" bgcolor="#ffffff" style="table-layout:fixed;">
      <tbody>
        <tr>
          <td align="center" valign="top">
            <table align="center" width="750" border="0" cellspacing="0" cellpadding="0" class="em_main_table" style="width:750px; table-layout:fixed; background-color:#efefef;" bgcolor="#efefef">
              <tbody>
                <tr>
                  <td valign="top" align="center" style="padding:0px 70px;" class="em_aside15">
                    <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                      <tbody>
                        <tr>
                          <td valign="top" align="center" style="padding-top:52px;" class="em_ptop">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                              <tbody>
                                <tr>
                                  <td valign="top" align="center">
                                    <table width="477" border="0" cellspacing="0" cellpadding="0" align="left" style="width:477px;" class="em_wrapper">
                                      <tbody>
                                        <tr>
                                          <td valign="top" align="center">
                                            <table width="477" border="0" cellspacing="0" cellpadding="0" align="center" style="width:477px;" class="em_wrapper">
                                              <tbody>
                                                <tr>
                                                  <td valign="top" align="center">
                                                    <table width="467" border="0" cellspacing="0" cellpadding="0" align="center" style="width:467px;" class="em_wrapper">
                                                      <tbody>
                                                        <tr>
                                                          <td valign="top" align="center">
                                                            <table border="0" cellspacing="0" cellpadding="0" align="left" class="em_wrapper">
                                                              <tbody>
                                                                <tr>
                                                                  <td valign="top" align="center" width="127" style="width:127px;"><a href="" target="_blank" style="text-decoration:none;" data-hs-link-id="1"><img src="https://homeworkguru.com/img/home.png" width="120" height="100" alt="Homework Guru" border="0" style="display:block; font-size:20px; line-height:24px; color:#000000; font-family:Arial, sans-serif; max-width:127px;" srcset="" sizes="(max-width: 127px) 100vw, 127px"></a></td>
                                                                </tr>
                                                              </tbody>
                                                            </table>
                                                          </td>
                                                        </tr>
                                                        <tr>
                                                          <td valign="top" align="left" class="em_defaultlink em_center" style="font-size:12px; line-height:18px; color:#000000; font-family: '."Montserrat".';, Arial, sans-serif; padding-top:21px;">© Copyright 2020 Homework Guru. All&nbsp;rights&nbsp;reserved.&nbsp;<a href="#" target="_blank" style="text-decoration:underline; color:#000000;" data-hs-link-id="0"></a></td>
                                                        </tr>
                                                      </tbody>
                                                    </table>
                                                  </td>
                                                  <td width="10" style="widt10px;" class="em_hide">&nbsp;</td>
                                                </tr>
                                              </tbody>
                                            </table>
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>

                                    <!--[if gte mso 9]></td><td valign="top"><![endif]-->
                                 
                                  </td>
                                </tr>
                              </tbody>
                            </table>
                          </td>
                        </tr>
                        <tr>
                          <td height="60" style="height:60px;" class="em_h20">&nbsp;</td>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                </tr>
              
              
              </tbody>
            </table>
          </td>
        </tr>
      </tbody>
    </table>

  </body>
</html>';
                $subject= "New Question Asked";
               //echo $txt;die;
               $userEmail="support@homeworkguru.com";
                $this->testing($txt,$userEmail,$subject); 	
	    						////////////////////mail to admin end/////////////////////////
			   $type="#schedule";
			$this->redirect(array('controller'=>'users','action'=>'mydashboard?type='.$type));	
			}
			else{
			$this->redirect(array('controller'=>'users','action'=>'login?id='.$sched_id));
			}
		}
	}
	
	
	public function schedulechat(){ 
		//Configure::write('debug', 1);
 		$this->loadModel('Tutor');
    	$this->loadModel('User');
    	$this->loadModel('Schedule');
		$this->loadModel('DemoChat');
		date_default_timezone_set("Asia/Kolkata");
		$date = new \DateTime();
		$dates= $date->format('Y-m-d H:i:s');		

		if(!empty($_REQUEST['user_id'])){
			$schedule["tutiondate"] = $dates ;
			$schedule["tutor_id"]   = $_REQUEST['tutor_id'];
			$schedule["user_id"] = $_REQUEST['user_id'];
			$schedule["message"] = 'Hello';
			$schedule["type"] = null;
			$schedule["topic"] = $_REQUEST['product_type'];			
			$schedule["grade_id"] = null;
			$schedule["createdOn"] = $dates;		
			$schedule["time"] = null;
			$result = $this->Schedule->save($schedule);

			if(isset($result['Schedule']['id'])){
				$sched_id=$result['Schedule']['id'];			
				$tutor_id=$result['Schedule']['tutor_id'];			
				if(!empty($result['Schedule']['user_id'])){
			    	$data['DemoChat']['demo_id'] = $sched_id;
		    		$data['DemoChat']['reply_from'] = $_REQUEST['user_id'];
		    		$data['DemoChat']['reply_to'] = $tutor_id;
		    		$data['DemoChat']['reply'] = 'Hello';
		    		$data['DemoChat']['reply_type'] = 'student';
		    		$data['DemoChat']['created'] = date('Y-m-d H:i:s');
		    		$data['DemoChat']['date'] = date('Y-m-d');
		    		$this->DemoChat->save($data);
		        	$type="#schedule";

                	$user_id = $_REQUEST['tutor_id'];
    				$userId = $_REQUEST['user_id'];
				    // Find tutor's email based on user ID
				    $tutoremail = $this->Tutor->find('first', array(
				        'conditions' => array('Tutor.id' => $user_id),
				        'fields' => array('Tutor.email')
				    ));
				    $useremail = $this->User->find('first', array(
				        'conditions' => array('User.id' => $userId),
				        'fields' => array('User.email')
				    ));

				    $tutorEmail = $tutoremail['Tutor']['email'];
				    $productName = $_REQUEST['product_type'];
				    $buyerEmail = $useremail['User']['email'];
				    $adminEmail = "support@homeworkguru.com";
				    $from = "support@homeworkguru.com";

				    // Define email subjects and messages
				    $subjectForTutor = "A buyer has initiated a conversation for your product '$productName'";
				    $subjectForAdmin = "A buyer has initiated a conversation for product '$productName'";
				    
				    $messageForTutor = "<table>
				        <tr>
				            <td>Hi there,<br><br>
				                We wanted to let you know that a buyer has initiated a conversation regarding your product '$productName'.<br>
				                Buyer Email: $buyerEmail<br>
				                Please check your dashboard for further details.<br>
				                Kind Regards,<br>
				                Homework Guru Team
				            </td>
				        </tr>
				    </table>";
				    
				    $messageForAdmin = "<table>
				        <tr>
				            <td>Hi Admin,<br><br>
				                A buyer has initiated a conversation regarding the product '$productName'.<br>
				                Buyer Email: $buyerEmail<br>
				                Please review the product details and the conversation initiation.<br>
				                Kind Regards,<br>
				                Homework Guru Team
				            </td>
				        </tr>
				    </table>";
				    
				    // Set headers for HTML email
				    $headers = "MIME-Version: 1.0" . "\r\n";
				    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
				    $headers .= "From: " . $from . "\r\n";
				    
				    // Send email to tutor
				    mail($tutorEmail, $subjectForTutor, $messageForTutor, $headers);
				    
				    // Send email to admin
				    mail($adminEmail, $subjectForAdmin, $messageForAdmin, $headers);
				    
		  			$this->redirect('/Users/chat?id='.$sched_id.'&tid='.$tutor_id);		  				
				}
				else{
				  $this->redirect('/Users/login');
				}
			}
		}	else {
			  $this->redirect('/Users/login');
		}
		
			
	}
	
	
	public function schedulejobchat(){ 
		Configure::write('debug', 1);
 		$this->loadModel('Tutor');
    	$this->loadModel('User');
    	$this->loadModel('Schedule');
		$this->loadModel('DemoChat');
		date_default_timezone_set("Asia/Kolkata");
		$date = new \DateTime();
		$dates= $date->format('Y-m-d H:i:s');		

		if(!empty($_REQUEST['user_id'])){
			$schedule["tutiondate"] = $dates ;
			$schedule["tutor_id"]   = $_REQUEST['tutor_id'];
			$schedule["user_id"] = $_REQUEST['user_id'];
			$schedule["message"] = 'Hello';
			$schedule["type"] = null;
			$schedule["topic"] =$_REQUEST['job_type'];			
			$schedule["grade_id"] = null;
			$schedule["createdOn"] = $dates;		
			$schedule["time"] = null;
			$result = $this->Schedule->save($schedule);

			if(isset($result['Schedule']['id'])){
				$sched_id=$result['Schedule']['id'];			
				$tutor_id=$result['Schedule']['tutor_id'];			
				if(!empty($result['Schedule']['user_id'])){
			    	$data['DemoChat']['demo_id'] = $sched_id;
		    		$data['DemoChat']['reply_from'] = $_REQUEST['user_id'];
		    		$data['DemoChat']['reply_to'] = $tutor_id;
		    		$data['DemoChat']['reply'] = 'Hello';
		    		$data['DemoChat']['reply_type'] = 'student';
		    		$data['DemoChat']['created'] = date('Y-m-d H:i:s');
		    		$data['DemoChat']['date'] = date('Y-m-d');
		    		$this->DemoChat->save($data);
		        	$type="#schedule";

		        	$user_id = $_REQUEST['tutor_id'];
    				$userId = $_REQUEST['user_id'];
				   $this->redirect('/Users/chat?id='.$sched_id.'&tid='.$tutor_id);
				}
				else{
				  $this->redirect('/Users/login');
				}
			}
		 }			
	}
	
	public function sendMail($mailDetail,$tutor){
		$to       = $mailDetail['to']; 
		$from     = $mailDetail['from']; 
		$subject  = $mailDetail['subject'];  
		$username = $mailDetail['name'];
		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
		$headers .= "From: ".$from . "\r\n" ."CC: jainatul888@gmail.com";
		$tutorName = $tutor["Tutor"]["name"];
		$tutoremail = $tutor["Tutor"]["email"];
		$userEmail	=	$mailDetail['email'];
		$usermobile =   $mailDetail['usermobile'];
		$mobHead = $mobValue = "";
		if($usermobile!=""){
			$mobHead = "<td style='border: 1px solid black;' >Student Mobile</td>";
			$mobValue = "<td style='border: 1px solid black;' >".$usermobile."</td>";
		}

		$txt = "<a href='http://www.homeworkguru.com/' style='text-align:center' ><img src='http://homeworkguru.com/img/logo2.png' class='img-responsive' alt='Homework Guru' title='Homework Guru' /></a><table style='border: 1px solid black;'><tr style='border: 1px solid black;'>
		<td style='border: 1px solid black;'>Student Name</td>
		<td style='border: 1px solid black;'>Student Mail</td>
		".$mobHead."
		<td style='border: 1px solid black;'>Tutor Name</td>
		<td style='border: 1px solid black;' >Tutor Mail</td>
		</tr>
		<tr style='border: 1px solid black;' >
		<td style='border: 1px solid black;' >".$username."</td>
		<td style='border: 1px solid black;' >".$userEmail."</td>
		".$mobValue."
		<td style='border: 1px solid black;' >".$tutorName."</td>
		<td style='border: 1px solid black;'>".$tutoremail."</td>
		</tr></table>";
		mail($to,$subject,$txt,$headers);
	}

	public function integration(){

	}

	public function myAccount(){
	  	
		$this->layout ='tutors';
		//Configure::write('debug', 0);
		$this->loadModel('City');
        $this->loadModel('CityProvince');
    	$this->loadModel('Country');
    	$this->loadModel('Job');
        $this->loadModel('IpLog');
        $this->loadModel('Locality');
 		
		$country_array = $this->Country->find("list",array("fields"=>array("country_id","country_name"),"order" =>array(
        'CASE 
            WHEN country_name = "India" THEN 1
            WHEN country_name = "United States Of America" THEN 2 
            WHEN country_name = "Canada" THEN 3 
            WHEN country_name = "United Arab Emirates" THEN 4
            WHEN country_name = "United Kingdom" THEN 5
            WHEN country_name = "Australia" THEN 6 
            ELSE 7 
         END')));
		$this->set('country_array', $country_array);
		
		$tutorsData = $this->Session->read('User');
	    $data =  $this->Session->read('requestdata');
        $job_id = $data['RequestTutor']['id'] ?? null;
       
		if(!empty($this->request->data)){
			$ip = $_SERVER['REMOTE_ADDR'];
			if (!$this->IpLog->findByIp($ip)) {
				$this->IpLog->save(['ip' => $ip]);
			}

			$exists	=	$this->Tutor->find('first',array('conditions'=>array('OR'=>array('email'=>$this->request->data['Tutor']['email'], 'phone'=>$this->request->data['Tutor']['phone'])), 'recursive' => -1 ));

			if(empty($exists)) {
				$saveData['Tutor']['password'] 	=   md5($this->request->data['Tutor']['password']);
				$saveData['Tutor']['status']	=	$this->request->data['Tutor']['status'] ?? 1;;
				$saveData['Tutor']['isActive']	=	0;
				$saveData['Tutor']['name']	    =   $this->request->data['Tutor']['firstname']." ".$this->request->data['Tutor']['lastname'] ;
				$saveData['Tutor']['email']		=   $this->request->data['Tutor']['email'];
				$saveData['Tutor']['phone']		=   $this->request->data['Tutor']['phone'];
				$saveData['Tutor']['country']	=   $this->request->data['Tutor']['country'];
				$saveData['Tutor']['state']		=   $this->request->data['Tutor']['state'];
				$saveData['Tutor']['city']	    =   $this->request->data['Tutor']['tutorcity'];
				$saveData['Tutor']['locality_id']    = $this->request->data['Tutor']['locality_id'] ?? null;
				//$saveData['Tutor']['tutor_city']	    =   $this->request->data['Tutor']['tutorcity'];
				//$saveData['Tutor']['tutor_locality']    = $this->request->data['Tutor']['tutor_locality'] ?? null;
				$saveData['Tutor']['pincode']	        = $this->request->data['Tutor']['pincode'];
				$saveData['Tutor']['institute_name']    = $this->request->data['Tutor']['institute_name'] ?? null;
				$saveData['Tutor']['institute_address'] =   $this->request->data['Tutor']['institute_address'] ?? null;
				//echo "<pre>";print_r($saveData);die;
				if(isset($tutorsData['Tutor']['id'])){
					$this->Tutor->id = $tutorsData['Tutor']['id'];
				} else {
					$this->Tutor->create();
				}

				$tutorResult = $this->Tutor->save($saveData);
				$tutor_id = $this->Tutor->id;

				 /* STATE NAME */
				$state = $this->City->find('first', [
					'conditions' => ['City.id' => $saveData['Tutor']['state']],
					'fields' => ['City.city'],
					'recursive' => -1
				]);

				/* CITY NAME */
				$city = $this->CityProvince->find('first', [
					'conditions' => ['CityProvince.id' => $saveData['Tutor']['city']],
					'fields' => ['CityProvince.province'],
					'recursive' => -1
				]);

				/* UPDATE EXTRA FIELDS */
				$this->Tutor->id = $tutor_id;
				$this->Tutor->save([
					'id'            => $tutor_id,
					'location_city' => $state['City']['city'] ?? '',
					'tutor_city'    => $city['CityProvince']['province'] ?? '',
					'Job_Id'        => $job_id
				]);

				$name       = $saveData['Tutor']['name'];
            	$userEmail  = $saveData['Tutor']['email'];

				$country = $this->Country->find('first', [
					'conditions' => ['country_id' => $saveData['Tutor']['country']],
					'fields' => ['country_name'],
					'recursive' => -1
				]);
				
				/* Locality LIST */
    			$locality = $this->Locality->find('first', [
    				'conditions' => ['id' => $saveData['Tutor']['locality_id']],
    				'fields'     => ['locality'],
    				'recursive' => -1
    			]);

				$country_name = $country['Country']['country_name'];
				$state_name   = $state['City']['city'] ?? '';
				$city_name    = $city['CityProvince']['province'] ?? '';
				$pincode      = $saveData['Tutor']['pincode'];
				$locality_name    = $locality['Locality']['locality'] ?? '';
								
				$to = $userEmail;
				$from = "support@homeworkguru.com";
				$subject = $name." Registered Successfully";
				$txt = "<table><tr><td>Hi $name,<br><br>We appreciate your interest in Homework Guru and the position of Online Tutor for which you applied.We are reviewing applications currently and expect to schedule interviews in the next couple of weeks.<br> Thank you, again, for your interest in our company. We do appreciate the time you invested in this application<br> Currently our experts are evaluating your request and will get back to you shortly.<br> Country: $country_name<br> State: $state_name<br> City: $city_name<br> In case you need any further support, you can directly email us<br> </td></tr><tr><td>Kind Regards,<br>Allen Paul</td></tr></table>";
				//$txt = "Name : ".$name." Email :".$userEmail." Mobile:".$mobile ;
				$headers = "MIME-Version: 1.0" . "\r\n";
				$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
				$headers .= "From: ".$to;
				//	mail($to,$subject,$txt,$headers);				
				$this->sendgridMails($to,$subject,$txt);			

				////////////////////mail to admin/////////////////////////
				$status = $saveData['Tutor']['status'] ?? 1;
				$a_type = ($status==2) ? "Institute" : "Tutor";
				$to = "support@homeworkguru.com";
				$from = "support@homeworkguru.com";
				$subject = "New ".$a_type." Registration";
				$txt = "<table><tr><td>Hi,<br> <br> New ".$a_type." Registered On Homework Guru.<br> Please find the details below<br>";
				if($status == 2) { 
					$txt = $txt."Institute Name: ". $saveData['Tutor']['institute_name']."<br>";
					$txt = $txt."Institute Address: ". $saveData['Tutor']['institute_address']."<br>";
					$txt = $txt."Owner Name: $name<br>Owner Email Id: $userEmail<br>Owner Phone Number: ".$saveData['Tutor']['phone']."<br>";
				}else {
				    $txt = $txt."Name: $name<br>Email Id: $userEmail<br>";
				}
				$txt = $txt."Country: $country_name<br>
            				State: $state_name<br>
            				City: $city_name<br>
            				Locality: $locality_name<br>
            				Pincode: $pincode<br>
            				Job Id: $job_id<br>";
				$txt = $txt."</td></tr><tr><td>Kind Regards,<br> Allen Paul</td> </tr></table>";
				
				//print_r($txt);die;
				//$txt = "Name : ".$name." Email :".$userEmail." Mobile:".$mobile ;
				$headers = "MIME-Version: 1.0" . "\r\n";
				$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
				$headers .= "From: ".$to;		
				mail($to,$subject,$txt,$headers);
				// mail("asfak.khang@gmail.com",$subject,$txt,$headers);
	    	
				if(isset($tutorsData['Tutor']['id'])){
					$tutorResult['Tutor']['id'] = $tutorsData['Tutor']['id'];
				}
				$this->Session->write('User',$tutorResult);

				$this->redirect('aboutme');
			}else{
				$this->Session->setFlash('Email or Mobile Number already Registered');
			}
		}
	

		if (!empty($tutorsData['Tutor']['id'])) {

            if ($this->request->is(array('post', 'put'))) {
                
                //echo "<pre>";print_r($this->request->data);die;

		        $tutorId = $tutorsData['Tutor']['id'];
		        $saveData = [
                    'Tutor' => [
                        'id'            => $tutorId,
                        'name'          => $this->request->data['Tutor']['firstname']." ".$this->request->data['Tutor']['lastname'],
                        'pincode'       => $this->request->data['Tutor']['pincode'] ?? '',
                        'country'       => $this->request->data['Tutor']['country'] ?? '',
                        'state'         => $this->request->data['Tutor']['state'] ?? '',
                        'city'          => $this->request->data['Tutor']['tutorcity'] ?? '',
                        //'tutor_locality'=> $this->request->data['Tutor']['tutor_locality'] ?? null,
                        'locality_id'=> $this->request->data['Tutor']['locality_id'] ?? null,
                        'institute_name'=> $this->request->data['Tutor']['institute_name'] ?? null,
                        'institute_address'=> $this->request->data['Tutor']['institute_address'] ?? null,
                    ]
                ];
//echo "<pre>";print_r($saveData);die;
                // Partial update (only these fields)
                $this->Tutor->id = $tutorId;
    
                if ($this->Tutor->save($saveData, false)) {
                    $this->Session->setFlash('Profile updated successfully');
                        //return $this->redirect('/tutors/myAccount');
                        return $this->redirect('aboutme');
                } else {
                    $this->Session->setFlash('Profile update failed');
                }
		    }

			$this->request->data =	$this->Tutor->find('first', [
				'conditions' => ['Tutor.id' => $tutorsData['Tutor']['id']],
				'recursive'  => -1
			]);
			 /* SPLIT NAME SAFELY */
			$nameArr = explode(' ', $this->request->data['Tutor']['name'], 2);
			$this->request->data['Tutor']['firstname'] = $nameArr[0] ?? '';
			$this->request->data['Tutor']['lastname']  = $nameArr[1] ?? '';
			
			$pincode = $this->request->data['Tutor']['pincode'] ?? '';
		 
			
			/* COUNTRY / STATE */
			$countryid = $this->request->data['Tutor']['country'];
			$stateid     = $this->request->data['Tutor']['state'];
			$cityid     = $this->request->data['Tutor']['city'];

			 /* CITY LIST */
			$citydata = $this->City->find('list', [
				'conditions' => ['country_id' => $countryid],
				'fields'     => ['City.city']
			]);

			/* CITY PROVINCE LIST */
			$cityprovincedata = $this->CityProvince->find('list', [
				'conditions' => ['city_id' => $cityid],
				'fields'     => ['CityProvince.province']
			]);
			
			/* Locality LIST */
			/*$localitydata = $this->Locality->find('list', [
				'conditions' => ['city_id' => $cityid],
				'fields'     => ['Locality.locality']
			]);*/
			
			$localitydata = $this->Locality->find('all', [
                'conditions' => ['Locality.city_id' => $cityid],
                'fields' => ['Locality.id', 'Locality.locality', 'Locality.pincode']
            ]);
            
            $options = [];
            $attributes = [];
            
            foreach ($localitydata as $row) {
                $id = $row['Locality']['id'];
                $options[$id] = $row['Locality']['locality'];
            
                $attributes[$id] = [
                    'data-pincode' => $row['Locality']['pincode']
                ];
            }
			//echo print_r($localitydata);die;	
			$this->set('citydata', $citydata);
			$this->set('countryid',$countryid); 
			$this->set('stateid',$stateid); 
			$this->set('cityprovincedata',$cityprovincedata); 
			$this->set('selectedcityid',$cityid); 
			$this->set('localitydata',$localitydata);
			$this->set('pincode',$pincode); 
		}
	}

	public function myservices(){
		$this->layout ='tutors';
		$this->loadModel('Locality');
		$this->loadModel('Board');
		$tutorsData = $this->Session->read('User');
		if(!isset($tutorsData['Tutor']) || empty($tutorsData['Tutor'])){
			$this->redirect('myAccount');
		}
		// Now search in the localities table using the city_id
        $localities = $this->Locality->find('all', array(
            'conditions' => array(
                'Locality.city_id' => $tutorsData['Tutor']['city']
            ),
            'fields' => array('locality') // Fetch the locality field
        ));
        $localitiesArr = array();
        foreach ($localities as $row) {
            $localitiesArr[] = $row['Locality']['locality'];
        }
        $this->set('localitiesArr',$localitiesArr); 
        
        // Now search in the localities table using the city_id
        $boards = $this->Board->find('all', array(
            'fields' => array('id, board_name') // Fetch the locality field
        ));
        $boardsArr = array();
        foreach ($boards as $bd) {
            $boardsArr[$bd['Board']['id']] = $bd['Board']['board_name'];
        }

        $this->set('boardsArr',$boardsArr); 

		if(!empty($this->request->data)){
		    //echo "<pre>"; print_r($this->request->data);die;
		    if ($tutorsData['Tutor']['status'] == 2 && (empty($this->request->data['Tutor']['tutor_locality']) || count($this->request->data['Tutor']['tutor_locality']) == 0) ) {
                $this->Session->setFlash('Please select at least one locality');
                return $this->redirect(['action' => 'myservices']);
            }

			$data = [];	
			$data['Tutor']['helpType']	    		=   $this->data['helpType'] ;
			$data['Tutor']['chargespriority']		=   $this->data['chargespriority'];
			$data['Tutor']['havPenTablet']			=   $this->data['writingType'];
			$data['Tutor']['sessionDelivery']	    =   implode(",",$this->data['Tutor']['sessionDelivery']);
			$data['Tutor']['technologyExperience']	    = implode(",",$this->data['Tutor']['technologyExperience']);
			$data['Tutor']['toolsAvailable']	    = implode(",",$this->data['Tutor']['toolsAvailable']);
			$data['Tutor']['writingType']	    = implode(",",$this->data['Tutor']['writingType']);
			$data['Tutor']['whiteboardExperience']	    =$this->data['whiteboardExperience'];
			$data['Tutor']['selectCurrency']		=   $this->data['currency'];
			$data['Tutor']['chargesPerHour']	    =   $this->data['Tutor']['chargesPerHour'];
			$data['Tutor']['chargesPerWord']	    =   $this->data['Tutor']['chargesPerWord'];	
			$data['Tutor']['job_location']	    		=   $this->data['job_location'] ;
			$data['Tutor']['distance_travel']	    		=   $this->data['Tutor']['distance_travel'] ;
			$data['Tutor']['tutor_locality']	    = implode(",",$this->data['Tutor']['tutor_locality']);
			$data['Tutor']['board_ids']	    = implode(",",$this->data['Tutor']['board_ids']);
			
			$this->Tutor->id = $tutorsData['Tutor']['id'];
			
			$updatedId = $this->Tutor->save($data);
			
			$tutor_id = $this->Tutor->id;
			$expertType = $this->data['Tutor']['expert_type'];
			$expertSubtype = $this->data['Tutor']['expert_subtype'];
											
			$sql = "UPDATE tutors SET expert_type = '$expertType', expert_subtype = '$expertSubtype' WHERE id = $tutor_id";
			$this->Tutor->query($sql);
			
		//	$this->Session->setFlash('Thankyou!!');
			$this->redirect('buy-subscription');
			
			
		}
		$country_id = $tutorsData['Tutor']['country'];
		$this->set('country_id',$country_id); 
		if(isset($tutorsData['Tutor']) || !empty($tutorsData['Tutor'])){
			$this->request->data	=	$this->Tutor->find('first',array('conditions'=>array('id'=>$tutorsData['Tutor']['id'])));
			
			$tutor_id = $this->request->data["Tutor"]["id"];
			$expert_type = $this->Tutor->find('first', array(
			    'conditions' => array(
			        'Tutor.id' => $tutor_id
			    ),
			    'fields' => array('Tutor.expert_type')
			));
			$this->set('expert_type',$expert_type); 

	     	$expert_subtype = $this->Tutor->find('first', array(
	     		  'conditions' => array(
			        'Tutor.id' => $tutor_id
			    ),
	    	'fields' => array('Tutor.expert_subtype')));	
	     	$this->set('expert_subtype',$expert_subtype); 		
		}
	}

	public function thankyou(){
		$this->layout ='tutors';
		$tutorsData = $this->Session->read('User');
	}
	
	public function aboutme(){
		$this->layout ='tutors';
		$this->loadModel('Institute');
		$this->loadModel('Country');
		$country_array = $this->Country->find("list",array("fields"=>array("country_id","country_name"),"order" =>array(
        'CASE 
            WHEN country_name = "India" THEN 1
            WHEN country_name = "United States Of America" THEN 2 
            WHEN country_name = "Canada" THEN 3 
            WHEN country_name = "United Arab Emirates" THEN 4
            WHEN country_name = "United Kingdom" THEN 5
            WHEN country_name = "Australia" THEN 6 
            ELSE 7 
         END')));
		$this->set('country_array', $country_array);
		$institute_array = $this->Institute->find("list",array("fields"=>array("id","institute")));
		$this->set('institute_array', $institute_array);
		$tutorsData = $this->Session->read('User');
		if(!isset($tutorsData['Tutor']) || empty($tutorsData['Tutor'])){
			$this->redirect('myAccount');
		}

		if(!empty($this->data)) {
		    $status = $tutorsData['Tutor']['status'];
			
			$tutorLabel = ($status==2) ? "Institute Logo" : 'Tutor Image';
			$imageResult = $this->_uploadImage(
                $this->request->data['Tutor']['tutorImage'],
                'img/images/tutorImage/',
                'tutorImage',
                $tutorLabel
            );
            
            if ($imageResult['status'] === false) {
                $this->Session->setFlash($imageResult['message']);
                return $this->redirect(['action' => 'aboutme']); // SAME PAGE, NO DATA SAVE
            }
            
            if (!empty($imageResult['file'])) {
                $data['Tutor']['tutorImage'] = $imageResult['file'];
            }


								
			$data['Tutor']['description']	    =   $this->data['Tutor']['description'];
			
			if($status == 2) {
			    $imageResult = $this->_uploadImage(
                    $this->request->data['Tutor']['instituteImage'],
                    'img/images/instituteImage/',
                    'instituteImage',
                    'Institute Picture'
                );
                
                if ($imageResult['status'] === false) {
                    $this->Session->setFlash($imageResult['message']);
                    return $this->redirect(['action' => 'aboutme']); // SAME PAGE, NO DATA SAVE
                }
                
                if (!empty($imageResult['file'])) {
                    $data['Tutor']['instituteImage'] = $imageResult['file'];
                }
                
                $imageResult = $this->_uploadImage(
                    $this->request->data['Tutor']['instituteAward'],
                    'img/images/instituteImage/',
                    'instituteAward',
                    'Institute award image'
                );
                
                if ($imageResult['status'] === false) {
                    $this->Session->setFlash($imageResult['message']);
                    return $this->redirect(['action' => 'aboutme']); // SAME PAGE, NO DATA SAVE
                }
                
                if (!empty($imageResult['file'])) {
                    $data['Tutor']['instituteAward'] = $imageResult['file'];
                }
                
                
			    $data['Tutor']['institute_year_of_incorporation']	=   $this->data['Tutor']['institute_year_of_incorporation'];
				$data['Tutor']['institute_total_years_operation']	=   $this->data['Tutor']['institute_total_years_operation'];
				$data['Tutor']['institute_total_branches']		    =   $this->data['Tutor']['institute_total_branches'];
				$data['Tutor']['institute_business_type']		    =   $this->data['Tutor']['institute_business_type'];
				$data['Tutor']['institute_instagram']	            =   $this->data['Tutor']['institute_instagram'];
				$data['Tutor']['institute_twitter']	    	        =   $this->data['Tutor']['institute_twitter'];
				$data['Tutor']['institute_facebook']	    	    =   $this->data['Tutor']['institute_facebook'];
				$data['Tutor']['institute_linkedin']	    	    =   $this->data['Tutor']['institute_linkedin'];
			} else {
			    $data['Tutor']['qualification']	    =   $this->data['Tutor']['qualification'];
				$data['Tutor']['passing_year']	    =   $this->data['passing_year'];
				$data['Tutor']['academicExp']		=   $this->data['Tutor']['academicExp'];
				$data['Tutor']['industryExp']		=   $this->data['Tutor']['industryExp'];
				$data['Tutor']['jobprofile']	    =   $this->data['Tutor']['jobprofile'];
				$data['Tutor']['course']	    	=   $this->data['Tutor']['course'];
				$data['Tutor']['country_education']	    	=   $this->data['Tutor']['country_education'];
				$data['Tutor']['university']	    	=   $this->data['Tutor']['university'];
			}
			//echo "<pre>";print_r($data);die;
			//$this->Tutor->id = $tutorsData['Tutor']['id'];
			$data['Tutor']['id'] = $tutorsData['Tutor']['id'];
			$updatedId = $this->Tutor->save($data);
			$this->redirect('mysubjects');				
						
			
		}
		$course =  array();
		if(isset($tutorsData['Tutor']) || !empty($tutorsData['Tutor'])){
			$this->request->data	=	$this->Tutor->find('first',array('conditions'=>array('id'=>$tutorsData['Tutor']['id'])));
			if($this->request->data["Tutor"]["qualification"]){
				$qualificationId = $this->request->data["Tutor"]["qualification"];
				if($qualificationId > 1){
					$course = $this->Course->find("list",array('conditions'=>array('courseType'=>$qualificationId),'fields'=>array('courseId','courseName')));
				}		
			}
		}
		$this->set('account_type',$tutorsData['Tutor']['status']);
		$this->set('course',$course);
	}
	
	
	/**
     * Reusable image upload with error message
     *
     * @return array ['status' => bool, 'file' => string|null, 'message' => string|null]
    */
    private function _uploadImage($file, $uploadDir, $fieldKey, $label)
    {
        if (empty($file) || empty($file['name'])) {
            return [
                'status' => true,
                'file'   => null,
                'field'  => $fieldKey
            ];
        }
    
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [
                'status'  => false,
                'field'   => $fieldKey,
                'message' => $label . ' upload error'
            ];
        }
    
        if (!@getimagesize($file['tmp_name'])) {
            return [
                'status'  => false,
                'field'   => $fieldKey,
                'message' => $label . ' is not a valid image'
            ];
        }
    
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png', 'webp'];
    
        if (!in_array($ext, $allowed)) {
            return [
                'status'  => false,
                'field'   => $fieldKey,
                'message' => $label . ' must be JPG, JPEG or PNG'
            ];
        }
    
        $safeName = preg_replace('/[^a-zA-Z0-9\._-]/', '_', $file['name']);
        $fileName = time() . '_' . $safeName;
        $fullPath = WWW_ROOT . $uploadDir . $fileName;
    
        if (!move_uploaded_file($file['tmp_name'], $fullPath)) {
            return [
                'status'  => false,
                'field'   => $fieldKey,
                'message' => 'Failed to upload ' . strtolower($label)
            ];
        }
    
        return [
            'status' => true,
            'file'   => $fileName,
            'field'  => $fieldKey
        ];
    }



	
	public function mysubjects(){
	$this->layout ='tutors';
			$this->loadModel('Stream');
			$this->loadModel('StreamSubjectMapping');
		$tutorsData = $this->Session->read('User');
		if(!isset($tutorsData['Tutor']) || empty($tutorsData['Tutor'])){
			$this->redirect('myAccount');
		}	
		if($this->data){
		//print_r($this->data);
	//	die;
			$data = $this->data;
			if(false && empty($sub)){
				$this->Session->setFlash('Please Choose correct Subject');
				$this->redirect('mysubjects');		
			}else{
				$tutor_id = $this->Tutor->id = $tutorsData['Tutor']['id'];
				$startTimeHour        = $this->data['Tutor']['startTimeHour'];
				$startTimeMin         = $this->data['Tutor']['startTimeMin'];
				$endTimeHour          = $this->data['Tutor']['endTimeHour'];
				$endTimeMin           = $this->data['Tutor']['endTimeMin'];
				$startTimeHour        = ($startTimeHour > 9 ) ? $startTimeHour : "0" . $startTimeHour;  
				$startTimeMin         = ($startTimeMin  > 9 ) ? $startTimeMin  : "0" . $startTimeMin; 
				$endTimeHour          = ($endTimeHour   > 9 ) ? $endTimeHour   : "0" . $endTimeHour ; 
				$endTimeMin           = ($endTimeMin    > 9 ) ? $endTimeMin    : "0" . $endTimeMin  ;	
				$data['Tutor']['startTime']			=	$startTimeHour .':'. $startTimeMin;
				$data['Tutor']['endTime']			=	$endTimeHour   .':'. $endTimeMin;
				$grades 							= $this->data['Tutor']['grade'];
				$data['Tutor']['department'] 		= $this->data['department'][0];
				$data['Tutor']['stream']			= $this->data['stream'][0];
			    $arr_depart = $this->data['department'];
				$filled_depart=array_filter($arr_depart);
				$data['Tutor']['department_list'] 	= implode(",", $filled_depart);
				$data['Tutor']['stream_list']		= implode(",", $this->data['stream']);
				$data['Tutor']['grade'] 			= implode(",", $grades);
				$data['Tutor']['delivery_language']	= implode(",", $this->data['delivery_language']);
				
				$updatedId 							= $this->Tutor->save($data);

				$this->Tutorgrade->deleteAll(array('tutor_id' => $tutor_id), false);
				foreach($grades as $grade){
					$gdata = array();
					$gdata["tutor_id"]=$tutor_id;
					$gdata["gradeId"]=$grade;
					$this->Tutorgrade->create();
					$this->Tutorgrade->save($gdata);
				}
				
				$this->Tutorsubject->deleteAll(array('tutor_id' => $tutor_id), false);
				
				foreach($this->data['subject'] as $subject){
				$this->Tutorsubject->query("INSERT INTO tutorsubjects (tutor_id, subject)
				VALUES ($tutor_id, '$subject')");
				}
				
				$this->redirect('myservices');
				}
				
			}
				

		$department = 1;
		if(isset($tutorsData['Tutor']) || !empty($tutorsData['Tutor'])){
			$this->request->data	=	$this->Tutor->find('first',array('conditions'=>array('id'=>$tutorsData['Tutor']['id'])));
			$startTimeArr = explode(":",$this->request->data['Tutor']["startTime"]);
			$endTimeArr = explode(":",$this->request->data['Tutor']["endTime"]);
			$this->request->data['Tutor']['startTimeHour']=(int)$startTimeArr[0]; 
			$this->request->data['Tutor']['startTimeMin'] =(int)$startTimeArr[1];   
			$this->request->data['Tutor']['endTimeHour']  =(int)$endTimeArr[0];    
			$this->request->data['Tutor']['endTimeMin']   =(int)$endTimeArr[1]; 
			$this->request->data['Tutor']['grade']   = explode(",",$this->request->data['Tutor']['grade']); 
			$department = $this->request->data["Tutor"]["department"]?$this->request->data["Tutor"]["department"] :1;
		}
		$departments 	= $this->Department->find("list");
		$dep_list = explode(',', $this->data["Tutor"]['department_list']);
		$selected_department = [];
		foreach ($dep_list as $key => $value) {
			$streams = $this->Stream->find("list",array('conditions'=>array('deptId'=>$value)));
			$selected_department[] = array(
				'department_id'=> $value,
				'stream' => $streams
			);
		}
		$str_list = explode(',', $this->data["Tutor"]['stream_list']);
		$str_department = [];
		foreach ($str_list as $key => $value) {
			$subjects = $this->Coresubject->find("list", array('fields'=>array('Coresubject.name', 'Coresubject.name'),'joins' => array(
        array(
            'table' => 'stream_subject_mappings',
            'alias' => 'SubjectJoin',
            'type' => 'INNER',
            'conditions' => array(
                'SubjectJoin.subjectId = Coresubject.id'
                
            )
        )
		),
		'conditions' => array(
			'SubjectJoin.streamId' => $value
		)));
	
		$str_department[] = array(
				'stream_id'=> $value,
				'subject' => $subjects
			);
		}
		$this->set("selected_department",$selected_department);
		$this->set("str_department",$str_department);
		$this->set("departments",$departments);
		$streams = $this->Stream->find("list",array('conditions'=>array('deptId'=>$department)));	
		$this->set("streams",$streams);
		$subjects = $this->Coresubject->find("list", array('fields'=>array('Coresubject.name', 'Coresubject.name'),'joins' => array(
        array(
            'table' => 'stream_subject_mappings',
            'alias' => 'SubjectJoin',
            'type' => 'INNER',
            'conditions' => array(
                'SubjectJoin.subjectId = Coresubject.id'
                
            )
        )
		),
		'conditions' => array(
			'SubjectJoin.streamId' => 1
		)));
		$this->set("subjects",$subjects);
		$selected_subject = $this->Tutorsubject->find("all",array('conditions'=>array('tutor_id'=>$tutorsData['Tutor']['id'])));	
		$k=0;$mys=array();
							while($k<(count($selected_subject)))  
							 {
								 array_push($mys,$selected_subject[$k]['Tutorsubject']['subject']);
						   
							 $k++;
							   }
		$this->set('mys', $mys);
	}

	public function getStream($dept, $selectedStream = null){
		//$this->layout ='ajax';
		$this->loadmodel('Stream');
		$streams = $this->Stream->find("list",array('conditions'=>array('deptId'=>$dept)));
		$stream_arr = [];
		$i = 0;
		$optionHtml = "";
        echo '<option value="">Select Stream</option>';
		foreach($streams as $k=>$v){
			// $optionHtml .= "<option value = $k >$v</option>";
            $selected = ($k == $selectedStream) ? ' selected="selected"' : '';
            echo '<option value="'.$k.'"'.$selected.'>'.$v.'</option>';
		}
		// echo $optionHtml;
		//die;
		exit;
	}

	public function login(){
	   //  Configure::write('debug', 1);
		$this->layout ='tutors';
		if($this->data){
			$tutors = $this->data["Tutor"];
			$password = md5($tutors["password"]);
		$tutorResult = $this->Tutor->find("first", array(
	    		"conditions" => array(
	        "password" => $password,
	        "OR" => array(
	            "email" => $tutors['username'],
	            "phone" => $tutors['username']
	        )
	    ),
	    "recursive" => -1 // This ensures only the Tutor model is queried
	));
	
	      

       
       
        
	
	        $redirecturl = $this->Session->read('redirectUrl');
		    if($redirecturl) {					 
				if(!empty($tutorResult)){
					$this->Session->write('User',$tutorResult);
					return $this->redirect($redirecturl);
		     	 	$this->Session->delete('redirectUrl');
				}		     	 
		    }
		    
			if(!empty($tutorResult)){
				$this->Session->write('User',$tutorResult);
			//	$this->redirect('aboutme');
			$this->redirect('dashboard?#currentsub');
			}else{
				$this->Session->setFlash('Please enter correct username or password');
			}
		}
		if(!empty($this->Session->read('User'))){
			//$this->redirect('aboutme');
			$this->redirect('dashboard?#currentsub');
		}
	}

	public function logout(){
		//$this->layout ='tutors';
		$this->Session->delete('User');
		$this->redirect('login');
	}

	public function changepassword(){
		$this->layout ='tutors';
		$tutorsData = $this->Session->read('User');
		if($this->data){
			if($tutorsData["Tutor"]["password"] != md5($this->data["Tutor"]["oldpassword"])){
				$this->Session->setFlash('Please Enter correct old password');
			}else{
				$data['Tutor']['password']	    =   md5($this->data['Tutor']['password']);
				if(isset($tutorsData['Tutor']['id'])){
					$this->Tutor->id = $tutorsData['Tutor']['id'];
				}
				$tutorResult        = $this->Tutor->save($data);
				$this->Session->setFlash('Your Password has been changed Successfully !! Please login again');
				$this->logout();
			}
			//print_r($this->data);exit;
		}
	}

	public function getCourse($qualificationId){
		$this->layout ='ajax';
		$streams = $this->Course->find("list",array('conditions'=>array('courseType'=>$qualificationId),'fields'=>array('courseId','courseName')));
		$stream_arr = [];
		$i = 0;
		$optionHtml = "";
		foreach($streams as $k=>$v){
			$optionHtml .= "<option value = $k >$v</option>";
		}
		echo $optionHtml;
		exit;
	}
    
    public function getCourseNew(){
		$this->layout ='ajax';
		$streams = $this->Course->find("list",array('fields'=>array('courseId','courseName')));
		$stream_arr = [];
		$i = 0;
		$optionHtml = "";
		foreach($streams as $k=>$v){
			$optionHtml .= "<option value = $k >$v</option>";
		}
		echo $optionHtml;
		exit;
	}

	public function updateImageOLD(){
	    //echo "<pre>";print_r($this->request->data);
		$file                 = $this->data['Tutor']['tutorImage'];
		$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
		//print_r($ext);die;
		$image 	            = addslashes($file['tmp_name']);
		$image_name           = time()."_".addslashes($file['name']);
		$image_size           = getimagesize($file['tmp_name']);
		$uploads_tutorImage   = 'img/images/tutorImage/';
		$image_name = str_replace(' ', '_', $image_name);
		$target_file          = $uploads_tutorImage . basename($image_name);
		$checkForFile = isset($this->data[Tutor]['tutorImage']['name']) && !empty($this->data[Tutor]['tutorImage']['name']);
		if (!in_array($ext, ['jpg', 'png', 'jpeg'])) {
            $this->Session->setFlash('Image File is not valid . Please try only jpeg, jpg & png image');
            echo "Image File is not valid . Please try only jpeg, jpg & png image";die;
		}else if ($checkForFile && $image_size==FALSE){
		  	$this->Session->setFlash('Image File is not valid . Please try again');
		}else{
		    
		  	if (move_uploaded_file($file['tmp_name'], $target_file)) {
			  	if(isset($file['name']) && !empty($file['name'])){
					$data['Tutor']['tutorImage']	=   $image_name;
			  	}
				$this->Tutor->id = $tutorsData['Tutor']['id'];
				if($this->Tutor->save($data)){
				    echo "Successfull uploaded";die; 
				    
				} else{
				    echo "failed";die;
				    
				}
			}
		}
	}
	
	
	public function updateImage() {

        $this->autoRender = false;
        $this->response->type('json');
   // print_r($this->request->data);die;
        if (empty($this->request->data['Tutor']['tutorImage'])) {
            return json_encode([
                'status' => 'error',
                'message' => 'No file received'
            ]);
        }
    
        $file = $this->request->data['Tutor']['tutorImage'];
        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
        if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
            return json_encode([
                'status' => 'error',
                'message' => 'Only JPG, JPEG & PNG images allowed'
            ]);
        }
    
        if (!getimagesize($file['tmp_name'])) {
            return json_encode([
                'status' => 'error',
                'message' => 'Invalid image file'
            ]);
        }
    
        $uploadDir = WWW_ROOT . 'img/images/tutorImage/';
        $imageName = time() . '_' . preg_replace('/\s+/', '_', $file['name']);
        $target    = $uploadDir . $imageName;
    
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            return json_encode([
                'status' => 'error',
                'message' => 'Upload failed'
            ]);
        }
    
        $this->Tutor->id = $this->data['Tutor']['id']; // or session tutor id
        $this->Tutor->saveField('tutorImage', $imageName);
    
        return json_encode([
            'status' => 'success',
            'message' => 'Image uploaded successfully',
            'image'   => "/img/images/tutorImage/".$imageName
        ]);
    }

 
	public function checksubject(){
		$subject = $_REQUEST["subject"];
		$sub = $this->Coresubject->find("first",array('conditions'=>array('name'=>$subject)));
		if(!empty($sub)){
			echo "1";
		}
		echo "0";
		exit;
	}
	
	public function forget(){
		$this->layout ='tutors';
		if($this->data){
			$tutors = $this->data["Tutor"];
			$username = $tutors['username'];		
			$tutorResult = $this->Tutor->find("first",array("conditions"=>array("OR"=>array("email"=>$tutors['username'],"phone"=>$tutors['username']))));
			$email=$tutorResult['Tutor']['email'];
			$a=$tutorResult['Tutor']['email']."|".$tutorResult['Tutor']['phone']."|".$tutorResult['Tutor']['id']."|".$tutorResult['Tutor']['name'];
			$link=base64_encode($a);
			$tutorResult['Tutor']['link']=$link;
			$this->Tutor->save($tutorResult);
			if(!empty($tutorResult)){
			    $this->set('email',$email);
				$this->redirect('forgetsendemail?email='.$email.'&link='.$link);
			}		
		}
	}

	public function forgetsendemail(){
	    	 Configure::write('debug', 1);
	  
		$a 		= base64_decode($_REQUEST['link']);
		$data 	= explode("|", $a);
		$tutoremail = $data[0];
		
     
		$link	= "https://homeworkguru.com/tutors/forgetpassword?code=".$_REQUEST['link'];
		//$to       = $tutoremail; 
		//$from     = "support@homeworkguru.com"; 
		//$subject  = "Reset Password";  
		$username = $data[3];
		/*$headers  = "From: $from\r\n"; 
	    $headers .= "Content-type: text/html\r\n";
		$tutorName = $data[3];*/
		
	/*	$logo = "<a href='https://www.homeworkguru.com/' style='text-align:center' ><img src='https://homeworkguru.com/img/logo2.png' class='img-responsive' alt='Homework Guru' title='Homework Guru' /></a>";
		$txt = $logo.'<h5>This email is sent for reset password by click on </h5><a href="'.$link.'" style="text-align:center" >'.$link.'</a><h5>link</h5>';
	  
	    
	    
/////////////new code strt////////////////////////	    
	    
	    	  
$mail = new PHPMailer();

//$mail->IsSMTP();
$mail->Host = "homeworkguru.com";
$mail->SMTPAuth = true;
$mail->SMTPSecure = "ssl";
$mail->Port = 587;
$mail->Username = "support@homeworkguru.com";
$mail->Password = "homeworkguru15@15987";

$mail->From = "support@homeworkguru.com";
$mail->FromName = "support@homeworkguru.com";
$mail->AddAddress($tutoremail);
//$mail->AddReplyTo("mail@mail.com");

$mail->IsHTML(true);

$mail->Subject = "Reset Password";
$mail->Body = $txt;
//$mail->AltBody = "This is the body in plain text for non-HTML mail clients";

if(!$mail->Send())
{

}

	    
	  */  
		
					$userEmail	=	$tutoremail;
						$logo = "<a href='https://www.homeworkguru.com/' style='text-align:center' ><img src='https://homeworkguru.com/img/home.png' class='img-responsive' alt='Homework Guru' title='Homework Guru' style='height:100px;width:150px;' /></a>";
		$txt = '<h5>This email is sent for reset password by click on </h5><a href="'.$link.'" style="text-align:center" >'.$link.'</a><h5>link</h5><p></p><p>....</p><h5>Kind regards,</h5>
<h5>Allen Paul</h5>
<h5>Homework Guru</h5>'.$logo;
                  
$subject= "Reset Password";
  
                   	
$this->testing($txt,$userEmail,$subject);     
/////////////new code end////////////////////////	    
	    
	      /* $to = "";
	    
         $subject = "This is subject";
         
         $message = "<b>This is HTML message.</b>";
         $message .= "<h1>This is headline.</h1>";
         
         $header = "From:support@homeworkguru.com \r\n";
         $header .= "MIME-Version: 1.0\r\n";
         $header .= "Content-type: text/html\r\n";
         
         $retval=mail ($to,$subject,$message,$header);
           if( $retval == true ) {
            echo "Message sent successfully...";
         }else {
            echo "Message could not be sent...";
         }
         die;*/
   
 /*		$email = new CakeEmail();
		$email->from(array("support@homeworkguru.com"=> "Homework Guru"));
		$email->to($tutoremail); 
		$email->emailFormat('html');
		$email->subject('Reset Password');
		$sent=$email->send($txt); 
		if(!$sent)
{
echo "Message could not be sent. <p>";
echo "Mailer Error: " . $email->ErrorInfo;
exit;
}
else{
echo "Message has been sent";
}

		//$mainFlag = mail($to,$subject,$txt,$headers);
*///////////old code//////////	
		$this->set('link',$link);
		$this->Session->setFlash('A link has been send to your registered email.Please reset your password');
		$this->redirect('forget');
	}

	public function forgetpassword($code=""){
		$this->layout ='tutors';	
	    if($this->data){
	        $a=base64_decode($_REQUEST['code']);
		    $data = explode("|", $a);
			pr($data);
		    $tutorResult = $this->Tutor->find("first",array("conditions"=>array("AND"=>array("email"=>$data[0],"phone"=>$data[1],"id"=>$data[2],"link"=>$_REQUEST['code']))));
			$tutorResult['Tutor']['link']="";
		    if(empty($tutorResult)){
			    $this->redirect('forget');
		    }
			$this->Session->setFlash('Your password has been reset succussfully. Please login now with new password');
			$tutorResult2 = [];
			$tutorResult2['Tutor']['password'] = md5($this->data['Tutor']['password']);
			 
	        $this->Tutor->id = $data[2];
			$res = $this->Tutor->save($tutorResult2);		
			$this->redirect('login');
		}

	}

	public function testing_fun(){
		$test = $this->Tutor->find("first",array('conditions'=>array('email'=>"testerinnzes@gmail.com")));
		//$test = $this->Tutor->find("first",array("conditions"=>array("AND"=>array("delivery_language"=>"test"))));
		print_r($test);
		die();
	}	

	public function getDeptStream($depid){
    	$this->loadModel('Stream');
    	$sarea=$this->Stream->find('all', array('conditions'=>array('deptId'=>$depid), 'fields'=>array('id', 'name')));
    	$op='<option value="">Select Stream</option>';
    	foreach($sarea as $data){
    		$op.='<option value="'.$data['Stream']['id'].'">'.$data['Stream']['name'].'</option>';
    	}
    	echo $op;die;
	 }
	
	public function getStreamSubject($streamid){
    	$this->loadModel('Stream');
    	$subjectsMap = $this->Stream_subject_mapping->find("all",array(
    	    'joins' => array(
				array(
					'table' => 'coresubjects', 
					'type' => 'INNER',
					'conditions' => array('coresubjects.id = Stream_subject_mapping.subjectId')				
				),
				array(
					'table' => 'streams', 
					'type' => 'INNER',
					'conditions' => array('streams.id = Stream_subject_mapping.streamId')				
				)
			),
			'conditions'=>array(
			    'Stream_subject_mapping.streamId' =>$streamid
			),
			'fields' => array('Stream_subject_mapping.id','coresubjects.name'),
			'order' => array('Stream_subject_mapping.id'=>'desc')));
					
    // $op='<option value="">Select Stream</option>';
    	// foreach($subjectsMap as $data){
    	// 	$op.='<option value="'.$data['coresubjects']['name'].'">'.$data['coresubjects']['name'].'</option>';
    	// }

    $op = '';
		foreach ($subjectsMap as $data) {
		    $op .= '<input type="checkbox" id="subject-0" name="subject[]" value="' . $data['coresubjects']['name'] . '"><span style= "padding: 0 10px">' . $data['coresubjects']['name'] . '</span></label><br>';
		}
    	echo $op;die;
	 }
	
	public function getStreamSubjectforadmin($streamid){
    	$this->loadModel('Stream');
    	$subjectsMap = $this->Stream_subject_mapping->find("all",array('joins' => array(
						array(
							'table' => 'coresubjects', 
							'type' => 'INNER',
							'conditions' => array('coresubjects.id = Stream_subject_mapping.subjectId')				
						),
						array(
							'table' => 'streams', 
							'type' => 'INNER',
							'conditions' => array('streams.id = Stream_subject_mapping.streamId')				
						)
					),'conditions'=>array('Stream_subject_mapping.streamId'
					=>$streamid),'fields' => array('Stream_subject_mapping.id','coresubjects.name')
					,'order' => array('Stream_subject_mapping.id'=>'desc')));
					
    	$op='<option value="">Select Stream</option>';
    	foreach($subjectsMap as $data){
    		$op.='<option value="'.$data['coresubjects']['name'].'">'.$data['coresubjects']['name'].'</option>';
    	}

    	echo $op;die;
 	}
	
	public function test(){
		$this->layout ='tutors';
		$this->loadModel('Department');
		$this->loadModel('Stream');
		$tutorsData = $this->Session->read('User');
		if(!isset($tutorsData['Tutor']) || empty($tutorsData['Tutor'])){
		$this->redirect('myAccount');
		}
		$department=$this->Department->find('list', array('fields'=>array('id', 'name')));
		$this->set('department', $department);
		$stream=$this->Stream->find('list', array('fields'=>array('id', 'name')));
		$this->set('stream', $stream);
		$dep_listt = $this->Tutor->find("all",array('conditions'=>array('id'=>$tutorsData['Tutor']['id']),'fields'=>'department_list'));
		$dep=explode(",",$dep_listt[0]['Tutor']['department_list']);
		$this->set('dep', $dep);
		$str_listt = $this->Tutor->find("all",array('conditions'=>array('id'=>$tutorsData['Tutor']['id']),'fields'=>'stream_list'));
		$str=explode(",",$str_listt[0]['Tutor']['stream_list']);
		$this->set('str', $str);
		$subject=$this->Coresubject->find('list', array('fields'=>array('name', 'name'),'joins' => array(
        array(
            'table' => 'stream_subject_mappings',
            'alias' => 'SubjectJoin',
            'type' => 'INNER',
            'conditions' => array(
                'SubjectJoin.subjectId = Coresubject.id'
                
            )
        )
    ),
    'conditions' => array(
        'SubjectJoin.streamId' => $str[0]
    )));
		$this->set('subject', $subject);
			$subject1=$this->Coresubject->find('list', array('fields'=>array('name', 'name'),'joins' => array(
        array(
            'table' => 'stream_subject_mappings',
            'alias' => 'SubjectJoin',
            'type' => 'INNER',
            'conditions' => array(
                'SubjectJoin.subjectId = Coresubject.id'
                
            )
        )
    ),
    'conditions' => array(
        'SubjectJoin.streamId' => $str[1]
    )));
		$this->set('subject1', $subject1);
			$subject2=$this->Coresubject->find('list', array('fields'=>array('name', 'name'),'joins' => array(
        array(
            'table' => 'stream_subject_mappings',
            'alias' => 'SubjectJoin',
            'type' => 'INNER',
            'conditions' => array(
                'SubjectJoin.subjectId = Coresubject.id'
                
            )
        )
    ),
    'conditions' => array(
        'SubjectJoin.streamId' => $str[2]
    )));
		$this->set('subject2', $subject2);
			$subject3=$this->Coresubject->find('list', array('fields'=>array('name', 'name'),'joins' => array(
        array(
            'table' => 'stream_subject_mappings',
            'alias' => 'SubjectJoin',
            'type' => 'INNER',
            'conditions' => array(
                'SubjectJoin.subjectId = Coresubject.id'
                
            )
        )
    ),
    'conditions' => array(
        'SubjectJoin.streamId' => $str[3]
    )));
		$this->set('subject3', $subject3);
			$subject4=$this->Coresubject->find('list', array('fields'=>array('name', 'name'),'joins' => array(
        array(
            'table' => 'stream_subject_mappings',
            'alias' => 'SubjectJoin',
            'type' => 'INNER',
            'conditions' => array(
                'SubjectJoin.subjectId = Coresubject.id'
                
            )
        )
    ),
    'conditions' => array(
        'SubjectJoin.streamId' => $str[4]
    )));
		$this->set('subject4', $subject4);
		$sub=$this->Tutorsubject->query("Select subject from tutorsubjects where tutor_id=".$tutorsData['Tutor']['id']." and type_id='subject_id'");
		$this->set('sub', $sub);
		$k=0;$mys=array();
						while($k<(count($sub)))  
                         {
							 array_push($mys,$sub[$k]['tutorsubjects']['subject']);
                       
						 $k++;
                           }
        $this->set('mys', $mys);
       // print_r($mys);
		$sub1=$this->Tutorsubject->query("Select subject from tutorsubjects where tutor_id=".$tutorsData['Tutor']['id']." and type_id='subject_id1'");
		$this->set('sub1', $sub1);
			$k=0;$mys1=array();
						while($k<(count($sub1)))  
                         {
							 array_push($mys1,$sub1[$k]['tutorsubjects']['subject']);
                       
						 $k++;
                           }
        $this->set('mys1', $mys1);
		$sub2=$this->Tutorsubject->query("Select subject from tutorsubjects where tutor_id=".$tutorsData['Tutor']['id']." and type_id='subject_id2'");
		$this->set('sub2', $sub2);
			$k=0;$mys2=array();
						while($k<(count($sub2)))  
                         {
							 array_push($mys2,$sub2[$k]['tutorsubjects']['subject']);
                       
						 $k++;
                           }
        $this->set('mys2', $mys2);
		$sub3=$this->Tutorsubject->query("Select subject from tutorsubjects where tutor_id=".$tutorsData['Tutor']['id']." and type_id='subject_id3'");
		$this->set('sub3', $sub3);
			$k=0;$mys3=array();
						while($k<(count($sub3)))  
                         {
							 array_push($mys3,$sub3[$k]['tutorsubjects']['subject']);
                       
						 $k++;
                           }
        $this->set('mys3', $mys3);
		$sub4=$this->Tutorsubject->query("Select subject from tutorsubjects where tutor_id=".$tutorsData['Tutor']['id']." and type_id='subject_id4'");
		$this->set('sub4', $sub4);
			$k=0;$mys4=array();
						while($k<(count($sub4)))  
                         {
							 array_push($mys4,$sub4[$k]['tutorsubjects']['subject']);
                       
						 $k++;
                           }
        $this->set('mys4', $mys4);
		
		if ($this->request->is('post')) {
		echo "<pre>";print_r($this->data);
	die;
		$dep=array($this->data['dept_id']);
		if(!empty($this->data['dept_id'])){
		$arr_department=implode(",", $dep);
		}
		if(!empty($this->data['dept_id1'])){
		array_push($dep,$this->data['dept_id1']);
		$arr_department=implode(",", $dep);
		}
		if(!empty($this->data['dept_id2'])){
		array_push($dep,$this->data['dept_id2']);
		$arr_department=implode(",", $dep);
		}
		if(!empty($this->data['dept_id3'])){
		array_push($dep,$this->data['dept_id3']);
		$arr_department=implode(",", $dep);
		}
		if(!empty($this->data['dept_id4'])){
		array_push($dep,$this->data['dept_id4']);
		$arr_department=implode(",", $dep);
		}
		$str=array($this->data['stream_id']);
		if(!empty($this->data['stream_id'])){
		$arr_stream=implode(",", $str);
		}
		if(!empty($this->data['stream_id1'])){
		array_push($str,$this->data['stream_id1']);
		$arr_stream=implode(",", $str);
		}
		if(!empty($this->data['stream_id2'])){
		array_push($str,$this->data['stream_id2']);
		$arr_stream=implode(",", $str);
		}
		if(!empty($this->data['stream_id3'])){
		array_push($str,$this->data['stream_id3']);
		$arr_stream=implode(",", $str);
		}
		if(!empty($this->data['stream_id4'])){
		array_push($str,$this->data['stream_id4']);
		$arr_stream=implode(",", $str);
		}
		
		$tutor_id = $this->Tutor->id = $tutorsData['Tutor']['id'];
		$startTimeHour        = $this->data['Tutor']['startTimeHour'];
		$startTimeMin         = $this->data['Tutor']['startTimeMin'];
		$endTimeHour          = $this->data['Tutor']['endTimeHour'];
		$endTimeMin           = $this->data['Tutor']['endTimeMin'];
		$startTimeHour        = ($startTimeHour > 9 ) ? $startTimeHour : "0" . $startTimeHour;  
		$startTimeMin         = ($startTimeMin  > 9 ) ? $startTimeMin  : "0" . $startTimeMin;
		$endTimeHour          = ($endTimeHour   > 9 ) ? $endTimeHour   : "0" . $endTimeHour ;
		$endTimeMin           = ($endTimeMin    > 9 ) ? $endTimeMin    : "0" . $endTimeMin  ;
		$data['Tutor']['startTime'] = $startTimeHour .':'. $startTimeMin;
		$data['Tutor']['endTime'] = $endTimeHour   .':'. $endTimeMin;
		$grades = $this->data['Tutor']['grade'];
		$data['Tutor']['department'] = $this->data['dept_id'];
		$data['Tutor']['stream'] = $this->data['stream_id'];
		$data['Tutor']['department_list'] = $arr_department;
		$data['Tutor']['stream_list'] = $arr_stream;
		$data['Tutor']['grade'] = implode(",", $grades);
		$data['Tutor']['delivery_language'] = implode(",", $this->data['delivery_language']);
		$subjects = $this->data['subject_id'];
		$subjects1 = $this->data['subject_id1'];
		$subjects2 = $this->data['subject_id2'];
		$subjects3 = $this->data['subject_id3'];
		$subjects4 = $this->data['subject_id4'];

		$updatedId = $this->Tutor->save($data);

		$this->Tutorgrade->deleteAll(array('tutor_id' => $tutor_id), false);
		foreach($grades as $grade){
		$gdata = array();
		$gdata["tutor_id"]=$tutor_id;
		$gdata["gradeId"]=$grade;
		$this->Tutorgrade->create();
		$this->Tutorgrade->save($gdata);
		
		}
		if(!empty($this->data['subject_id'])){
		$this->Tutorsubject->deleteAll(array('tutor_id' => $tutor_id), false);
		foreach($subjects as $subject){
		$this->Tutorsubject->query("INSERT INTO tutorsubjects (tutor_id, subject, type_id)
		VALUES ($tutor_id, '$subject', 'subject_id')");
		}
		}
		if(!empty($this->data['subject_id1'])){
		foreach($subjects1 as $subject){
		$this->Tutorsubject->query("INSERT INTO tutorsubjects (tutor_id, subject, type_id)
		VALUES ($tutor_id, '$subject', 'subject_id1')");
		}
		}
		if(!empty($this->data['subject_id2'])){
		foreach($subjects2 as $subject){
		$this->Tutorsubject->query("INSERT INTO tutorsubjects (tutor_id, subject, type_id)
		VALUES ($tutor_id, '$subject', 'subject_id2')");
		}
		}
		if(!empty($this->data['subject_id3'])){
		foreach($subjects3 as $subject){
		$this->Tutorsubject->query("INSERT INTO tutorsubjects (tutor_id, subject, type_id)
		VALUES ($tutor_id, '$subject', 'subject_id3')");
		}
		}
		if(!empty($this->data['subject_id4'])){
		foreach($subjects4 as $subject){
		$this->Tutorsubject->query("INSERT INTO tutorsubjects (tutor_id, subject, type_id)
		VALUES ($tutor_id, '$subject', 'subject_id4')");
		}
		}
		
		$this->redirect('myservices');
		}
		$department = 1;
		if(isset($tutorsData['Tutor']) || !empty($tutorsData['Tutor'])){
			$this->request->data	=	$this->Tutor->find('first',array('conditions'=>array('id'=>$tutorsData['Tutor']['id'])));
			$startTimeArr = explode(":",$this->request->data['Tutor']["startTime"]);
			$endTimeArr = explode(":",$this->request->data['Tutor']["endTime"]);
			$this->request->data['Tutor']['startTimeHour']=(int)$startTimeArr[0]; 
			$this->request->data['Tutor']['startTimeMin'] =(int)$startTimeArr[1];   
			$this->request->data['Tutor']['endTimeHour']  =(int)$endTimeArr[0];    
			$this->request->data['Tutor']['endTimeMin']   =(int)$endTimeArr[1]; 
			$this->request->data['Tutor']['grade']   = explode(",",$this->request->data['Tutor']['grade']); 
			$department = $this->request->data["Tutor"]["department"]?$this->request->data["Tutor"]["department"] :1;
		}
		$departments 	= $this->Department->find("list");
		$dep_list = explode(',', $this->data["Tutor"]['department_list']);
		$selected_department = [];
		foreach ($dep_list as $key => $value) {
			$streams = $this->Stream->find("list",array('conditions'=>array('deptId'=>$value)));
			$selected_department[] = array(
				'department_id'=> $value,
				'stream' => $streams
			);
		}
		/*echo "<pre>";
		print_r($selected_department);
		die();*/
		/*$subjects 		=  $this->Coresubject->find('list');

		$subjects = array_map(function($subjects){
			return '"'.$subjects.'"';
		}, $subjects);

		$subjects = implode(",",$subjects);
		$this->set("subjects",$subjects);*/
		/*$this->set("selected_department",$selected_department);
		
		$streams = $this->Stream->find("list",array('conditions'=>array('deptId'=>$department)));	
		$this->set("streams",$streams);*/
		
		$this->set("departments",$departments);
	}

	
	 public function getCity($aid){
    	$this->loadModel('City');
    	$sarea=$this->City->find('all', array('conditions'=>array('country_id'=>$aid), 'fields'=>array('id', 'city')));
    	$op='<option value="">Select State</option>';
    	foreach($sarea as $data){
    		$op.='<option value="'.$data['City']['id'].'">'.$data['City']['city'].'</option>';
    	}
    	echo $op;die;
	 }
	
	 public function getUniversity($aid){
    	$this->loadModel('Institute');
    	$sarea=$this->Institute->find('all', array('conditions'=>array('country_id'=>$aid), 'fields'=>array('id', 'institute')));
    	$op='<option value="">Select University</option>';
    	foreach($sarea as $data){
    		$op.='<option value="'.$data['Institute']['id'].'">'.$data['Institute']['institute'].'</option>';
    	}
    	echo $op;die;
	 }
	
//  Dashboard function start here

 public function dashboard(){
 
    $this->loadModel('Schedule');
    $this->loadModel('Subject');
    $this->loadModel('Lead');
    $this->loadModel('Thesis');
    $this->loadModel('Product');
    $this->loadModel('Order');
    $this->loadModel('RequestTutor');
    $this->loadModel('StreamSubjectMapping');
    $this->loadModel('Job');
    $this->loadModel('AppliedTutorJob');
    $this->layout ='dashboard';
	$tutorsData = $this->Session->read('User');
	     
    if(!isset($tutorsData['Tutor']) || empty($tutorsData['Tutor'])){
		$this->redirect('login');
	}
	
	if(isset($tutorsData['Tutor']) || !empty($tutorsData['Tutor'])){
		$tutors	=	$this->Tutor->find('first',array('fields'=>array('Tutor.*', 'Institute.institute'),'joins' => array(
        array(
            'table' => 'institutes',
            'alias' => 'Institute',
            'type' => 'LEFT',
            'conditions' => array(
                'Tutor.university = Institute.id'
                
            )
        )
    ),'conditions'=>array('Tutor.id'=>$tutorsData['Tutor']['id'])));
		$this->set("tutors",$tutors);

		$schedules=$this->Schedule->find('all', array('fields'=>array('User.fname','User.lname','User.lname','User.country', 'Schedule.*'),'joins' => array(
        array(
            'table' => 'users',
            'alias' => 'User',
            'type' => 'INNER',
            'conditions' => array(
                'Schedule.user_id = User.id'
                
            )
        )
    ),'conditions'=>array('Schedule.tutor_id'=>$tutorsData['Tutor']['id']),'order'=> 'Schedule.tutiondate desc'));
		$this->set("schedules",$schedules);	
	
		
			/*$questions = $this->Tutorsubject->find("all",array('joins' => array(
						array(
							'table' => 'subjects', 
							'type' => 'INNER',
							'conditions' => array('subjects.topics = Tutorsubject.subject')				
						)
					
					),'conditions'=>array('Tutorsubject.tutor_id'
					=>$tutorsData['Tutor']['id']),'fields' => array('Tutorsubject.*','subjects.*')
					,'order' => array('subjects.id'=>'desc')));
					$this->set("questions",$questions);*/	
			$tutor_id=$tutorsData['Tutor']['id'];		
			/*$streamid=$this->StreamSubjectMapping->query("select GROUP_CONCAT(DISTINCT(stream_subject_mappings.streamId)) from stream_subject_mappings where stream_subject_mappings.subjectId IN(SELECT coresubjects.id FROM coresubjects left join subjects on subjects.topics=coresubjects.name group by coresubjects.id)");
			$this->set("streamid",$streamid);	
			print_r($streamid);*/
			
			$search=$this->Tutor->query("select stream_list from tutors  where id=$tutor_id");
			$this->set("search",$search);	
			$find_search=$search[0]['tutors']['stream_list'];
		    
		 
            // 			$page = isset($this->request->query['page']) ? intval($this->request->query['page']) : 1;
            		    $url = $_SERVER['REQUEST_URI'];
            
            // Use parse_url to break the URL into components
            $parsed_url = parse_url($url);
            
            // Initialize the default page number
            $page = 1;
            
            // Check if the query part exists
            if (isset($parsed_url['query'])) {
                // Parse the query string into an associative array
                parse_str($parsed_url['query'], $query_params);
                
                // Extract the page number if it exists and ensure it's an integer
                if (isset($query_params['page'])) {
                    $page = intval($query_params['page']);
                }
            }
			$limit = 10;
			$offset = ($page - 1) * $limit;
			
            /* Tutor Job Search */
$searchSubject = !empty($this->request->query['subject'])
    ? trim($this->request->query['subject'])
    : '';

$searchCity = !empty($this->request->query['city'])
    ? trim($this->request->query['city'])
    : '';
$searchState = '';

if (!empty($searchCity) && strpos($searchCity, ',') !== false) {
    list($searchCity, $searchState) = array_map('trim', explode(',', $searchCity));
}

$this->set(compact(
    'searchSubject',
    'searchCity',
    'searchState'
));

/* Subject Dropdown */
$subjectList = $this->RequestTutor->query("
SELECT DISTINCT subject
FROM request_tutors
WHERE subject <> ''
ORDER BY subject ASC
");

$this->set('subjectList',$subjectList);

/* City Dropdown */
$cityList = $this->RequestTutor->query("
SELECT DISTINCT
    city_provinces.id,
    city_provinces.province,
    cities.id,
    cities.city
FROM request_tutors
INNER JOIN city_provinces
    ON city_provinces.id = request_tutors.city_pro_id
INNER JOIN cities
    ON cities.id = request_tutors.city
ORDER BY
    city_provinces.province,
    cities.city
");



$this->set('cityList',$cityList);

/* ==========================================================
 * Academic Job Search
 * ========================================================== */

$academicCategory = '';
$academicCity = '';

if (!empty($this->request->query['academic_category'])) {
    $academicCategory = trim($this->request->query['academic_category']);
}

if (!empty($this->request->query['academic_city'])) {
    $academicCity = trim($this->request->query['academic_city']);
}

$this->set(compact(
    'academicCategory',
    'academicCity'
));


$academicCategoryList = $this->RequestTutor->query("
SELECT DISTINCT
    job_category
FROM jobs
WHERE job_category <> ''
ORDER BY job_category ASC
");

$this->set('academicCategoryList', $academicCategoryList);


$academicCityList = $this->RequestTutor->query("
SELECT DISTINCT
    cp.id,
    cp.province AS city,
    c.city AS state
FROM jobs j

INNER JOIN city_provinces cp
    ON cp.id = j.city

INNER JOIN cities c
    ON c.id = cp.city_id

ORDER BY
    cp.province,
    c.city
");

$this->set('academicCityList', $academicCityList);

			if(!empty($find_search)){
			$streamidss=$this->StreamSubjectMapping->query("select GROUP_CONCAT(stream_subject_mappings.subjectId) as subjectid from stream_subject_mappings where stream_subject_mappings.subjectId IN(SELECT coresubjects.id FROM coresubjects left join subjects on subjects.topics=coresubjects.name group by coresubjects.id) AND stream_subject_mappings.streamId IN ($find_search)");
			$this->set("streamidss",$streamidss);	
			$subjects_id=$streamidss[0][0]['subjectid'];
			$questions = $this->Subject->query("select subjects.* from subjects left join coresubjects on coresubjects.name=subjects.topics left join streams on streams.name=subjects.topics where (coresubjects.id IN($subjects_id)) OR (streams.id IN($find_search)) order by subjects.id desc");
			$this->set("questions",$questions);	
	        $streamidss1=$this->StreamSubjectMapping->query("select GROUP_CONCAT(stream_subject_mappings.subjectId) as subjectid from stream_subject_mappings where stream_subject_mappings.subjectId IN(SELECT coresubjects.id FROM coresubjects left join leads on leads.subject=coresubjects.name group by coresubjects.id) AND stream_subject_mappings.streamId IN ($find_search)");
			$this->set("streamidss1",$streamidss1);	
			$subjects_id1=$streamidss1[0][0]['subjectid'];
			$leads = $this->Lead->query("select leads.* from leads left join coresubjects on coresubjects.name=leads.subject left join streams on streams.name=leads.subject where (coresubjects.id IN($subjects_id1)) OR (streams.id IN($find_search)) order by leads.leadid desc");
			
			$this->set("leads",$leads);	
			 $streamidss2=$this->StreamSubjectMapping->query("select GROUP_CONCAT(stream_subject_mappings.subjectId) as subjectid from stream_subject_mappings where stream_subject_mappings.subjectId IN(SELECT coresubjects.id FROM coresubjects left join theses on theses.topics=coresubjects.name group by coresubjects.id) AND stream_subject_mappings.streamId IN ($find_search)");
			$this->set("streamidss2",$streamidss2);	
			$subjects_id2=$streamidss2[0][0]['subjectid'];
			$thesess = $this->Thesis->query("select theses.* from theses left join coresubjects on coresubjects.name=theses.topics left join streams on streams.name=theses.topics where (coresubjects.id IN($subjects_id2)) OR (streams.id IN($find_search)) order by theses.id desc");
			
			$this->set("thesess",$thesess);	
			 $streamidss3=$this->StreamSubjectMapping->query("select GROUP_CONCAT(stream_subject_mappings.subjectId) as subjectid from stream_subject_mappings where stream_subject_mappings.subjectId IN(SELECT coresubjects.id FROM coresubjects left join request_tutors on request_tutors.subject=coresubjects.name group by coresubjects.id) AND stream_subject_mappings.streamId IN ($find_search)");
			$this->set("streamidss3",$streamidss3);	
			$subjects_id3=$streamidss3[0][0]['subjectid'];
			
            $where = " WHERE (
coresubjects.id IN ($subjects_id3)
OR streams.id IN ($find_search)
)";


if($searchSubject!=''){
    $where .= " AND request_tutors.subject='".addslashes($searchSubject)."'";
}

if($searchCity!=''){
    $where .= " AND request_tutors.city_pro_id IN(
        SELECT id
        FROM city_provinces
        WHERE province='".addslashes($searchCity)."'
    )";
}

if($searchState!=''){
    $where .= " AND request_tutors.city IN(
        SELECT id
        FROM cities
        WHERE city='".addslashes($searchState)."'
    )";
}

		  $query = "SELECT request_tutors.*
FROM request_tutors
LEFT JOIN coresubjects ON coresubjects.name=request_tutors.subject
LEFT JOIN streams ON streams.name=request_tutors.subject
".$where."
ORDER BY request_tutors.id DESC
LIMIT $limit OFFSET $offset";

            // Execute the query
            $request_tutors = $this->RequestTutor->query($query);
            $this->set('request_tutors', $request_tutors);
        
            // Get total count of records for pagination
            $count_query = "SELECT COUNT(*) AS total
FROM request_tutors
LEFT JOIN coresubjects ON coresubjects.name=request_tutors.subject
LEFT JOIN streams ON streams.name=request_tutors.subject
".$where;

            $count_result = $this->RequestTutor->query($count_query);
            $total_count = $count_result[0][0]['total'];
            $this->set('total_count', $total_count);
        
            // Calculate total number of pages
            $total_pages = ceil($total_count / $limit);
            // print_r($page);die;
            $this->set('total_pages', $total_pages);
            $this->set('current_page', $page);
			}
			
            else {


            $where = " WHERE 1 ";

if($searchSubject!=''){
    $where .= " AND subject='".addslashes($searchSubject)."'";
}

if($searchCity!=''){
    $where .= " AND city_pro_id IN(
        SELECT id
        FROM city_provinces
        WHERE province='".addslashes($searchCity)."'
    )";
}

if($searchState!=''){
    $where .= " AND city IN(
        SELECT id
        FROM cities
        WHERE city='".addslashes($searchState)."'
    )";
}

$query = "SELECT *
FROM request_tutors
".$where."
ORDER BY id DESC
LIMIT $limit OFFSET $offset";

    $request_tutors = $this->RequestTutor->query($query);
    $this->set('request_tutors', $request_tutors);

    $count_query = "SELECT COUNT(*) AS total
FROM request_tutors
".$where;

    $count_result = $this->RequestTutor->query($count_query);

    $total_count = $count_result[0][0]['total'];

    $this->set('total_count', $total_count);

    $total_pages = ceil($total_count / $limit);

    $this->set('total_pages', $total_pages);
    $this->set('current_page', $page);
}

			// get all product data start
			$tutor_products = $this->Product->find('all', array(
		    'conditions' => array(
		        'Product.user_id' => $tutorsData['Tutor']['id'],
		        'Product.is_deleted' => null
		    ),		
		    'fields' => ['Product.*'],  
            'order' => array('Product.id' => 'DESC')  
			));

			
			$this->set("tutor_products",$tutor_products);
			
			$tutor_orders = $this->Order->find('all', array(
	        'conditions' => array(
	            'Order.tutor_id' => $tutorsData['Tutor']['id'],
	            'Order.status' => 1
	        ),
	        'contain' => array('Product') // Include related Product data if Product is associated
	        ));			
            
			$this->set("tutor_orders",$tutor_orders);	
			
            $academicConditions = array();

if (!empty($academicCategory)) {
    $academicConditions['Job.job_category'] = $academicCategory;
}

if (!empty($academicCity)) {
    $academicConditions['Job.city'] = (int)$academicCity;
}

	$this->Paginator->settings = array(

    'conditions' => $academicConditions,

    "joins" => array(

        array(
            'table' => 'applied_tutor_job',
            'type' => 'LEFT',
            'conditions' => array(
                'applied_tutor_job.job_id = Job.id',
                'applied_tutor_job.tutor_id' => $tutorsData['Tutor']['id']
            )
        ),

        array(
    'table' => 'city_provinces',
    'alias' => 'CityProvince',
    'type' => 'LEFT',
    'conditions' => array(
        'CityProvince.id = Job.city'
    )
),

array(
    'table' => 'cities',
    'alias' => 'City',
    'type' => 'LEFT',
    'conditions' => array(
        'City.id = CityProvince.city_id'
    )
)

    ),

    "order" => "Job.id DESC",

    "fields"=>array(
    "Job.*",
    "applied_tutor_job.*",
    "City.city",
    "CityProvince.province"
),

    'limit' => 10

);

$academic_jobs = $this->Paginator->paginate('Job');
            $this->set('academic_jobs', $academic_jobs);
            $total_count1 = count($academic_jobs);
            $this->set('total_count1', $total_count1);
        
            // Calculate total number of pages
            $total_pages1 = ceil($total_count1 / $limit);
            $this->set('total_pages1', $total_pages1);
            $this->set('current_page1', $page);
		}

	 }

//  Dashboard function start end here
	
	
		public function testing($txt,$userEmail,$subject){
          
// 			$from = "support@homeworkguru.com";

// 		    $headers = "MIME-Version: 1.0" . "\r\n";
// 			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
// 			//$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
// 			$headers .= "From: ".$from;			
// 			mail($userEmail,$subject,$txt,$headers);
           	

   		    Configure::write('debug', 0);
	  
			$mail = new PHPMailer();

			//$mail->IsSMTP();
// 			$mail->Host = "homeworkguru.com";
// 			$mail->SMTPAuth = true;
// 			$mail->SMTPSecure = "ssl";
// 			$mail->Port = 587;
// 			$mail->Username = "homeworkguru03@gmail.com";
// 			$mail->Password = "Homeworkguru1234";

// 			$mail->From = "support@homeworkguru.com";
// 			$mail->FromName = "Homework Guru";
// 			$mail->AddAddress($userEmail);
// 			//$mail->AddReplyTo("mail@mail.com");

// 			$mail->IsHTML(true);

// 			$mail->Subject = $subject;
// 			$mail->Body = $txt;
// 			//$mail->AltBody = "This is the body in plain text for non-HTML mail clients";

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'writip@gmail.com';
    $mail->Password = 'Edunalysisw@15987';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;
    //print_r($userEmail);die;
    $mail->setFrom('writip@gmail.com', 'Mailer');
    //$mail->addAddress('$userEmail', 'Recipient');
    $mail->AddAddress($userEmail);
    //Content
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $txt;

    $mail->send();
			if(!$mail->Send())
			{
			echo "Message could not be sent. <p>";
			echo "Mailer Error: " . $mail->ErrorInfo;
			exit;
			}

			echo "Message has been sent";	
						
	}
	
	///////////////////////////chat///////////////////////////
	public function chat(){
		$this->layout='chat';
	}
	
	public function chatlist(){
		$this->layout='chat';
	}
	public function addChat(){
		$this->loadModel('DemoChat');
		$this->layout='chat';
		//print_r($this->data);die;
		$id=$this->data['Tutor']['demo_id'];
		$data['DemoChat']['demo_id'] = $this->data['Tutor']['demo_id'];
		$data['DemoChat']['reply_from'] = $this->data['Tutor']['reply_from'];
		$data['DemoChat']['reply_to'] = $this->data['Tutor']['reply_to'];
		$data['DemoChat']['reply'] = $this->data['Tutor']['msg'];
		$data['DemoChat']['reply_type'] = 'teacher';
		$data['DemoChat']['created'] = date('Y-m-d H:i:s');
		$data['DemoChat']['date'] = date('Y-m-d');
		$this->DemoChat->save($data);
		$lastId=$this->DemoChat->getInsertID();
		$this->DemoChat->query("update demo_chats set status=1 where id < $lastId and demo_id=$id and reply_type='student'");
		$this->redirect(array('controller'=>'Tutors','action'=>'chat?id='.$id));	
	}
	
	public function qchat(){
	    $this->layout='chat';
	}
	
	public function addQChat(){
		$this->loadModel('QuestionChat');
		$this->layout='chat';
	//	print_r($this->data);die;
		$id=$this->data['Tutor']['subject_id'];
		$data['QuestionChat']['subject_id'] = $this->data['Tutor']['subject_id'];
		$data['QuestionChat']['reply_from'] = $this->data['Tutor']['reply_from'];
		$data['QuestionChat']['reply_to'] = $this->data['Tutor']['reply_to'];
		$data['QuestionChat']['reply'] = $this->data['Tutor']['msg'];
		$data['QuestionChat']['reply_type'] = 'teacher';
		$data['QuestionChat']['created'] = date('Y-m-d H:i:s');
		$data['QuestionChat']['date'] = date('Y-m-d');
		$this->QuestionChat->save($data);
		$lastId=$this->QuestionChat->getInsertID();
		$this->QuestionChat->query("update question_chats set status=1 where id < $lastId and subject_id=$id and reply_type='student'");
		$this->redirect(array('controller'=>'Tutors','action'=>'qchat?id='.$id));	
	}
	
	public function echat(){
		$this->layout='chat';
	}
	
	public function addEChat(){
		$this->loadModel('EditingChat');
		$this->layout='chat';
	//	print_r($this->data);die;
		$id=$this->data['Tutor']['theses_id'];
		$data['EditingChat']['theses_id'] = $this->data['Tutor']['theses_id'];
		$data['EditingChat']['reply_from'] = $this->data['Tutor']['reply_from'];
		$data['EditingChat']['reply_to'] = $this->data['Tutor']['reply_to'];
		$data['EditingChat']['reply'] = $this->data['Tutor']['msg'];
		$data['EditingChat']['reply_type'] = 'teacher';
		$data['EditingChat']['created'] = date('Y-m-d H:i:s');
		$data['EditingChat']['date'] = date('Y-m-d');
		$this->EditingChat->save($data);
		$lastId=$this->EditingChat->getInsertID();
		$this->EditingChat->query("update editing_chats set status=1 where id < $lastId and theses_id=$id and reply_type='student'");
		$this->redirect(array('controller'=>'Tutors','action'=>'echat?id='.$id));	
	}
	
	public function rtchat(){
		$this->layout='chat';
	}
	
	public function addRtChat(){
		$this->loadModel('ReqtutorChat');
		$this->loadModel('User');
		$this->loadModel('Tutor');
		$this->layout='chat';
	//	print_r($this->data);die;
		$id=$this->data['Tutor']['req_tutor_id'];
		$tutor_id=  $this->data['Tutor']['reply_from'];
    $find = $this->ReqtutorChat->find('first', array(
        'conditions' => array('req_tutor_id' => $id,'reply_from' => $tutor_id)
    ));	
   if(count($find)==0){
       $job_id= $this->data['Tutor']['req_tutor_id'];
            $user_id =$this->data['Tutor']['reply_to'];
            $find_user = $this->User->find('first', array(
        'conditions' => array('id' => $user_id)
    ));	
    $user_email = $find_user['User']['email'];
    $user_name = $find_user['User']['fname'];
    $tutor_id =$this->data['Tutor']['reply_from'];
            $find_tutor = $this->Tutor->find('first', array(
        'conditions' => array('id' => $tutor_id)
    ));	
    $tutor_name = $find_tutor['Tutor']['name'];
    $tutor_qualification = $find_tutor['Tutor']['qualification'];
        $tutor_helpType = $find_tutor['Tutor']['helpType'];
    $higestQualification = array(2=>"Under Graduate",3=>"Graduate",4=>"Post Graduate",6=>"Doctrate",5=>"Post Graduate Diploma");
		$this->set('higestQualification',$higestQualification);		
     $qualification = $higestQualification[$tutor_qualification];
    if(($tutor_helpType == 1) || ($tutor_helpType ==3 )){
                            $helpType1 = $find_tutor["Tutor"]["chargesPerHour"]." per Hour";
                        }else{
                            $helpType1 =  $find_tutor["Tutor"]["chargesPerWord"]." per Word";
                        }
            $to=$user_email;
			$from = "support@homeworkguru.com";
			$subject = "Tutor has applied for Job";
			$txt = "<p>Dear ".$user_name.",
</p><p>A Tutor has applied on the job you posted on Homework Guru. Please find the details below :</p><p><b>Tutor Name :</b> ".$tutor_name."<br/><b>Qualification :</b> ".$qualification."</br><b>Price Per Hour/ Per Word :</b> ".$helpType1."</p><p>Please reply this email if you would like to connect with the tutor.</p><p>Thanks</p>";
			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

			$headers .= "From: ".$from;
			mail($to,$subject,$txt,$headers);
             $to="support@homeworkguru.com";
			$from = "support@homeworkguru.com";
			$subject = "Tutor has applied for Job";
			$txt = "<p>Dear Admin,
</p><p>A Tutor has applied on the job posted on Homework Guru. Please find the details below :- </p><p><b>JobId :</b> ".$job_id."<br/><b>Tutor Name :</b> ".$tutor_name."<br/><b>Qualification :</b> ".$qualification."</br></p><p>Please reply this email if you would like to connect with the tutor.</p><p>Thanks</p>";
			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

			$headers .= "From: ".$from;
			mail($to,$subject,$txt,$headers);
   }
    $data['ReqtutorChat']['req_tutor_id'] = $this->data['Tutor']['req_tutor_id'];
		$data['ReqtutorChat']['reply_from'] = $this->data['Tutor']['reply_from'];
		$data['ReqtutorChat']['reply_to'] = $this->data['Tutor']['reply_to'];
		$data['ReqtutorChat']['reply'] = $this->data['Tutor']['msg'];
		$data['ReqtutorChat']['reply_type'] = 'teacher';
		$data['ReqtutorChat']['created'] = date('Y-m-d H:i:s');
		$data['ReqtutorChat']['date'] = date('Y-m-d');
		$this->ReqtutorChat->save($data);
		$lastId=$this->ReqtutorChat->getInsertID();
		$this->ReqtutorChat->query("update reqtutor_chats set status=1 where id < $lastId and req_tutor_id=$id and reply_type='student'");
		$this->redirect(array('controller'=>'Tutors','action'=>'rtchat?id='.$id));	
	}
	
	
	//////////////////////////////////////////////////////////////
	
    public function getStreamSubjectId($streamid){
    	$this->loadModel('Stream');
    	$subjectsMap = $this->Stream_subject_mapping->find("all",array('joins' => array(
						array(
							'table' => 'coresubjects', 
							'type' => 'INNER',
							'conditions' => array('coresubjects.id = Stream_subject_mapping.subjectId')				
						),
						array(
							'table' => 'streams', 
							'type' => 'INNER',
							'conditions' => array('streams.id = Stream_subject_mapping.streamId')				
						)
					),'conditions'=>array('Stream_subject_mapping.streamId'
					=>$streamid),'fields' => array('Stream_subject_mapping.id','coresubjects.name','coresubjects.id')
					,'order' => array('Stream_subject_mapping.id'=>'desc')));
					
    	$op='<option value="">Select Subject</option>';
    	foreach($subjectsMap as $data){
    		$op.='<option value="'.$data['coresubjects']['id'].'">'.$data['coresubjects']['name'].'</option>';
    	}
    	echo $op;die;
	 }
	 
	 
	function generateHash($key, $txnid, $amount, $productinfo, $firstname, $email, $salt) {
	    // Create the string to be hashed
	   	$hash_string = $key . "|" . $txnid . "|" . $amount . "|" . $productinfo . "|" . $firstname . "|" . $email . "|||||||||||" . $salt;

	    // Generate the hash using SHA-512
	    $hash = hash('sha512', $hash_string);

	   
	    return $hash;
    }

  	public function mysubscription(){ //this is new
  	    ob_start();
	   	$this->layout ='tutors';
	   	$this->loadModel('TutorSubscription');
        $this->loadModel('Master');
        $this->loadModel('Country');
        $this->loadModel('City');
        $this->loadModel('CityProvince');
        $this->loadModel('Locality');
                //Paypal Code start//
	    Configure::write('debug', 0);
        
        
        //echo "<pre>"; print_r($tutorProfile)."<br>";
        
        if(isset($_REQUEST['mihpayid'])){
          //  echo "<pre>"; print_r($tutorProfile)."<br>";
          
          //echo explode('_', $_REQUEST['txnid'])[0]."<br>";
          
            $user_id = explode('_', $_REQUEST['txnid'])[0];
    	    $tutorProfile = $this->Tutor->find('first', array(
    				        'conditions' => array('Tutor.id' => $user_id)
    		    	    ));
    	    
        } else {
            $tutorProfile = $this->Session->read('User');  
            $user_id =  $tutorProfile['Tutor']['id'];
        }
        
        $invoiceNumber = '#Inv'.$user_id.date('Y').date('m').date('d');

		if(!isset($tutorProfile['Tutor']) || empty($tutorProfile['Tutor'])){
			$this->redirect('myAccount');
		}
		
		$status = $tutorProfile['Tutor']['status'];
	    
	    $userType = ($status==2) ? 'Institute' : 'Tutor';
	    
		$tutor_name = ($status==2) ? $tutorProfile['Tutor']['institute_name'] : $tutorProfile['Tutor']['name'];
	    $tutor_country_id = $tutorProfile['Tutor']['country'];
	    $tutor_city_id = $tutorProfile['Tutor']['city'];
	    
	    $locality_id = $tutorProfile['Tutor']['locality_id'];
	    
	    
	    
        $search_country=$this->Country->query("select country_name from countries  where country_id=$tutor_country_id");
	    $country_name = $search_country[0]['countries']['country_name'];
	    if($tutor_city_id != ''){
	        $search_city=$this->CityProvince->query("select province from city_provinces  where id=$tutor_city_id");
             $city_name = $search_city[0]['city_provinces']['province'];
	    } else {
	        $city_name = '';
	    }
	    
	    if($locality_id != ''){
	        $search_locality = $this->Locality->query("select locality from localities  where id=$locality_id");
            $locality_name = $search_locality[0]['localities']['locality'];
	    } else {
	        $locality_name = '';
	    }
	    
        $link	= "https://homeworkguru.com/tutors/login";


          ////////////////////////////////////////////////////////
	     ////////////// START PAYU CODE BY VIJAY ////////////////
	    ////////////////////////////////////////////////////////

        $payUkey =  "VrRQrc"; //"IBA6bg"; // Provided by PayU - 
		$salt 	 = "x1JtqcOFRbaHlqR8eoxpZlyLpBiBRlE1"; //"4gfAaBh8YxMpO7yMVighx0HA4RCYIpTA"; // Provided by PayU -  

		$txnid 	 = $tutorProfile['Tutor']['id'].'_'.time();// Unique transaction ID
		$amount 	 = "350.00"; // Transaction amount
		$productinfo = "Gold"; // Product information
		$firstname 	 = $tutorProfile['Tutor']['name']; // Customer's first name
		$tutorEmail  = $tutorProfile['Tutor']['email']; // Customer's email
		$phone 		 = $tutorProfile['Tutor']['phone']; // Customer's email
		

		// Generate the SHA-512 hash using the hash() function
 		$hash_value = $this->generateHash($payUkey, $txnid, $amount, $productinfo, $firstname, $tutorEmail, $salt); //die;

 		//Set all mandatory variables 
 		$this->set('key', $payUkey);
		$this->set('txnid', $txnid);
		$this->set('firstname', $firstname);
		$this->set('amount', $amount);
		$this->set('productinfo', $productinfo);
		$this->set('my_email', $tutorEmail);
		$this->set('phone', $phone);
		$this->set('salt', $salt);
		$this->set('hash_value', $hash_value);
		$this->set('surl', 'https://homeworkguru.com/tutors/buy-subscription');
		//$this->set('furl', 'https://homeworkguru.com/tutors/buy-subscription');
		//$this->set('surl', 'https://homeworkguru.com/tutors/payuSuccess');
		$this->set('furl', 'https://homeworkguru.com/tutors/payuFail');
		//$this->set('surl', 'https://grecko.xpertbytes.com/success.php');
		//$this->set('furl', 'https://grecko.xpertbytes.com/success.php');
		 
		// echo "<pre>"; print_r($_REQUEST); die('here');

 		//Check if status success 
	    if ($_REQUEST['mihpayid'] && $_REQUEST['status'] == 'success' && $_REQUEST['key'] == $payUkey && $_REQUEST['amount'] == $amount) {

	    	$mihpayid = $_REQUEST['mihpayid'];
		    $check = $this->TutorSubscription->query("select * from tutor_subscriptions where method='payu' and payment_id='$mihpayid'");
		    //Check for tutor_subscriptions if exists
		    if(count($check) == 0)
			{
				$receipt 		 = $this->Master->query("select receipts_no from masters where id=1");
	            $receipt_no 	 = $receipt[0]['masters']['receipts_no'];
	            $payment_id 	 = $_REQUEST['mihpayid'];
	            $order_id 		 = $_REQUEST['txnid'];
	            $tutor_id 		 = $tutorProfile['Tutor']['id'];
	            $email 			 = $tutorProfile['Tutor']['email'];
	            $price 			 = $_REQUEST['amount'];
	            $plan_type 		 = $_REQUEST['productinfo'];
	            $currency_type 	 = 'INR';
	            $method 		 = "payu";
	            $start_date 	 = date('Y-m-d');
	            $interval 		 = "+11 months";
	            $expiry_date 	 = date("Y-m-d", strtotime($start_date . $interval));
	            $data['TutorSubscription']['created'] = date('Y-m-d H:i:s');
		        $data['TutorSubscription']['receipt_no'] = $receipt_no;
		        $data['TutorSubscription']['tutor_id'] = $tutor_id;
		        $data['TutorSubscription']['subscription_plan'] = $plan_type;
		        $data['TutorSubscription']['price'] = $price;
		        $data['TutorSubscription']['start_date'] = $start_date;
		        $data['TutorSubscription']['expiry_date'] = $expiry_date;
		        $data['TutorSubscription']['payment_id'] = $payment_id;
		        $data['TutorSubscription']['method'] = $method;
		        $data['TutorSubscription']['email'] = $email;
		        $data['TutorSubscription']['currency_type'] = $currency_type;
		        $data['TutorSubscription']['order_id'] = $order_id;
			    $add = $this->TutorSubscription->save($data);

			    //START Once Subscription created
			    if($add)
		    	{

		    		$receipt_new = $receipt_no + 1;   
    		      	$this->Master->query("update masters set receipts_no = $receipt_new where id=1");
    		       	$this->Tutor->query("update tutors set subscription = 1 where id=$tutor_id");
    		        $expiry_date = date('d-m-Y',strtotime($expiry_date));
	   	     		$start_date = date('d-m-Y',strtotime($start_date));
	   	    		$to=$email;
					$from = "support@homeworkguru.com";
			

			
					$subjectss = "Thank you for your Premium Subscription";
					$txtss = "<p>Dear Expert,</p>
								<p>Thank you for subscribing to our Premium Membership. . <b>Your subscription is active till ".$expiry_date.".</b>
					            </p><p>You can now have full access to the following features:\n
					            <table><tr><td><b>1)</b>Reply to all Tutoring Request</td></tr>
					            <tr><td><b>2)</b>Bid for Active Question</td></tr>
					            <tr><td><b>3)</b>Bid for Active Editing Requests
					            </td></tr>
					            <tr><td><b>4)</b>Contact Active Leads with verified Phone Number and Email Address
					            </td></tr>
					            <tr><td><b>5)</b>Apply for all Active Jobs
					            </td></tr>
					            </table>
					            </p><p>Thank you again for your subscription. Hope you help many students in coming months.</p><br/><p>*Homework Guru is a marketing platform and by subscribing to a paid subscription we don't guarantee you students or jobs. We will maximize your exposure to as many students possible. 
					            </p\n<p>Thanks </p><br/><p>Team, </p>\n<p>Homework Guru</p>";
		            
					$headers = "MIME-Version: 1.0" . "\r\n";
					$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
					$headers .= "From: ".$from;
					mail($to,$subjectss,$txtss,$headers);

					//changes for tutor mail by vijay	
					$subject = "Homework Guru Gold Subscription Invoice";
			        $txt = "<p>Hi ".$tutor_name.",</p>
					        <p>We are pleased to inform that your Gold subscription is activated and is valid from ".$start_date." to ".$expiry_date.".</p>
					        <p>Please check your email registered with Homework Guru for the same. You can click here to login as a tutor: 
					        <a href='.$link.' style='text-align:center'>'.$link.'</a>.</p>
					        <p>We have attached your invoice should you need it in the future.</p>
					        <p>Thank you for shopping!</p>
					        <p>Team,<br />Homework Guru</p>";

					$options = new Options();
			        $options->set('isHtml5ParserEnabled', true);
			        $options->set('isRemoteEnabled', true);
			        
			        $dompdf = new Dompdf($options);

			        // HTML content for the PDF invoice
        			$html = '<head>
							    <meta charset="UTF-8">
							    <meta name="viewport" content="width=device-width, initial-scale=1.0">
							    <title>Invoice</title>
							    <style>
							        body {
							            font-family: Arial, sans-serif;
							            margin: 0;
							            padding: 0;
							            background-color: #f9f9f9;
							            color: #333;
							        }

							        .invoice-container {
							            width: 80%;
							            margin: 20px auto;
							            background: #fff;
							            padding: 20px;
							            border: 1px solid #ddd;
							            border-radius: 8px;
							            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
							        }

							        .invoice-header {
							            border-bottom: 2px solid #1e3799;
							            padding-bottom: 10px;
							            margin-bottom: 20px;
							        }

							        .invoice-header h1 {
							            color: #1e3799;
							        }

							        .invoice-header h3 {
							            margin: 0;
							            color: #f54291;
							        }

							        .invoice-details {
							            display: flex;
							            justify-content: space-between;
							            margin-bottom: 20px;
							        }

							        .invoice-details div {
							            width: 45%;
							        }

							        .invoice-details div p {
							            margin: 5px 0;
							        }

							        table {
							            width: 100%;
							            border-collapse: collapse;
							            margin-bottom: 20px;
							        }

							        table th, table td {
							            border: 1px solid #ddd;
							            padding: 10px;
							            text-align: left;
							        }

							        table th {
							            background-color: #f4f4f4;
							        }

							        .total {
							            text-align: right;
							            font-weight: bold;
							            color: #f54291;
							        }

							        .notes {
							            margin-top: 10px;
							            font-size: 0.9em;
							            color: #777;
							        }

							        .highlight {
							            color: #1e3799;
							        }

							        .text-right {
							            text-align: right;
							        }
							    </style>
							</head>
							<body>
							    <div class="invoice-container">
							        <div class="invoice-header">
							            <h1>M/S Homework Guru</h1>
							            <h3>Invoice</h3>
							            <p>Submitted on <span class="highlight">' . $start_date . '</span></p>
							        </div>

							        <div class="invoice-details">
							            <div>
							                <p><strong>Invoice for:</strong>'.$tutor_name.' - '.$userType.'</p>
							                <p><strong>Country:</strong>'.$country_name.'</p>
							                <p><strong>State:</strong>'.$city_name.'</p>
							               
							            </div>
							         </div>
							           <div class="invoice-details">
							            <div>
							                <p><strong>Payable to:</strong>'.$tutor_name.'</p>
							                <p><strong>GSTIN/TRN:</strong>07AMQPA0722K2Z5</p>
							                <p><strong>Invoice #:</strong>'.$invoiceNumber.'</p>
							                <p><strong>Order Date:</strong>' . $start_date . '</p>
							            </div>
							         </div>
							   

							        <table>
							            <thead>
							                <tr>
							                    <th>Description</th>
							                    <th class="text-right">Total Price</th>
							                </tr>
							            </thead>
							            <tbody>
							                <tr>
							                    <td>Gold Subscription</td>
							                    <td class="text-right">296.00</td>
							                </tr>
							                <tr>
							                    <td>GST</td>
							                    <td class="text-right">54.00(18%)</td>
							                </tr>
							                <tr>
							                    <td colspan="1" class="text-right">Subtotal</td>
							                    <td class="text-right">350.00</td>
							                </tr>
							                <tr>
							                    <td colspan="1" class="text-right">Adjustments</td>
							                    <td class="text-right">0.00</td>
							                </tr>
							            </tbody>
							            <tfoot>
							                <tr>
							                    <td colspan="1" class="total">Total</td>
							                    <td class="total">350.00</td>
							                </tr>
							            </tfoot>
							        </table>

							        <p class="notes"><strong>Notes:</strong> Thank you for your subscription. If you have any questions, please contact support.</p>
							    </div>
							</body>';
							        
			        $dompdf->loadHtml($html);
			        $dompdf->setPaper('A4', 'portrait');
			        $dompdf->render();
			        
			        // Save the PDF file to a temporary location
			        $pdfPath = 'files/invoice.pdf'; // Update this path as per your file structure
			        file_put_contents($pdfPath, $dompdf->output());
			        
			        // Set up PHPMailer
			        $mail = new PHPMailer(true);
			        try {
			            // SMTP configuration
			            $mail->isSMTP();
			            $mail->Host = 'smtp.gmail.com';
			            $mail->SMTPAuth = true;
			            $mail->Username = 'writip@gmail.com'; // Your email
			            $mail->Password = 'Edunalysisw@15987'; // Your email password or app password
			            $mail->SMTPSecure = 'tls';
			            $mail->Port = 587;
			        
			            // Email headers
			            $mail->setFrom('writip@gmail.com', 'Homework Guru');
			            $mail->addAddress($to); // Recipient email
			        
			            // Email content
			            $mail->isHTML(true);
			            $mail->Subject = $subject;
			            $mail->Body = $txt;
			        
			            // Attach the invoice PDF
			            $mail->addAttachment($pdfPath, 'Invoice.pdf');
			        
			            // Send the email
			            $mail->send();
			            echo "Message has been sent successfully!";
			        } catch (Exception $e) {
			            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
			        }
			        
			        // Optional: Delete the PDF after sending to save server space
			        if (file_exists($pdfPath)) {
			            unlink($pdfPath);
			        }

					
					$to="support@homeworkguru.com";
					$from = "support@homeworkguru.com";
					$subject = "New ".$userType." has bought a Premium Subscription";
					$txt = "<p>Dear Admin,</p>
							<p>
							    <table><tr><td><b>".$userType." Name :</b> ".$tutor_name."</td></tr>
							    <tr><td><b>Country :</b> ".$country_name."</td></tr>
							    <tr><td><b>City :</b> ".$city_name."</td></tr>";
					/*if($locality_name!='') {
					    $txt = $txt. "<tr><td><b>Locality :</b> ".$locality_name."</td></tr>";
					}*/
					
					$txt = $txt. "<tr><td><b>Subscription type :</b> ".$plan_type."</td></tr>
							    <tr><td><b>Valid Up To :</b> ".$start_date." to ".$expiry_date."</td></tr>
							    </table>
							</p>
							<p>Team, </p>\n<p>Homework Guru</p>";

					$headers = "MIME-Version: 1.0" . "\r\n";
					$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
					$headers .= "From: ".$from;
					mail($to,$subject,$txt,$headers);
										
					//send invoice mail to admin by vijay

			        $subjects = "New ".$userType." Homework Guru Gold Subscription Invoice";
					$txts = "<p>Dear Admin,</p>
					        <p>
					        	<table><tr><td><b>".$userType." Name :</b> ".$tutor_name."</td></tr>
						        <tr><td><b>Country :</b> ".$country_name."</td></tr>
						        <tr><td><b>City :</b> ".$city_name."</td></tr>";
				    /*if($locality_name!='') {
					    $txts = $txts. "<tr><td><b>Locality :</b> ".$locality_name."</td></tr>";
					}*/
					$txts = $txts. "<tr><td><b>Subscription type :</b> ".$plan_type."</td></tr>
						        <tr><td><b>Valid Up To :</b> ".$start_date." to ".$expiry_date."</td></tr>
						        </table>
						    </p>";

					$options = new Options();
			        $options->set('isHtml5ParserEnabled', true);
			        $options->set('isRemoteEnabled', true);
			        
			        $dompdf = new Dompdf($options);

			        // HTML content for the PDF invoice
        			$html = '<head>
							    <meta charset="UTF-8">
							    <meta name="viewport" content="width=device-width, initial-scale=1.0">
							    <title>Invoice</title>
							    <style>
							        body {
							            font-family: Arial, sans-serif;
							            margin: 0;
							            padding: 0;
							            background-color: #f9f9f9;
							            color: #333;
							        }

							        .invoice-container {
							            width: 80%;
							            margin: 20px auto;
							            background: #fff;
							            padding: 20px;
							            border: 1px solid #ddd;
							            border-radius: 8px;
							            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
							        }

							        .invoice-header {
							            border-bottom: 2px solid #1e3799;
							            padding-bottom: 10px;
							            margin-bottom: 20px;
							        }

							        .invoice-header h1 {
							            color: #1e3799;
							        }

							        .invoice-header h3 {
							            margin: 0;
							            color: #f54291;
							        }

							        .invoice-details {
							            display: flex;
							            justify-content: space-between;
							            margin-bottom: 20px;
							        }

							        .invoice-details div {
							            width: 45%;
							        }

							        .invoice-details div p {
							            margin: 5px 0;
							        }

							        table {
							            width: 100%;
							            border-collapse: collapse;
							            margin-bottom: 20px;
							        }

							        table th, table td {
							            border: 1px solid #ddd;
							            padding: 10px;
							            text-align: left;
							        }

							        table th {
							            background-color: #f4f4f4;
							        }

							        .total {
							            text-align: right;
							            font-weight: bold;
							            color: #f54291;
							        }

							        .notes {
							            margin-top: 10px;
							            font-size: 0.9em;
							            color: #777;
							        }

							        .highlight {
							            color: #1e3799;
							        }

							        .text-right {
							            text-align: right;
							        }
							    </style>
							</head>
							<body>
							    <div class="invoice-container">
							        <div class="invoice-header">
							            <h1>M/S Homework Guru</h1>
							            <h3>Invoice</h3>
							            <p>Submitted on <span class="highlight">' . $start_date . '</span></p>
							        </div>

							        <div class="invoice-details">
							            <div>
							                <p><strong>Invoice for:</strong>'.$tutor_name.' - '.$userType.'</p>
							                <p><strong>Country:</strong>'.$country_name.'</p>
							                <p><strong>State:</strong>'.$city_name.'</p>
							               
							            </div>
							         </div>
							           <div class="invoice-details">
							            <div>
							                <p><strong>Payable to:</strong>'.$tutor_name.'</p>
							                <p><strong>GSTIN/TRN:</strong>07AMQPA0722K2Z5</p>
							                <p><strong>Invoice #:</strong>'.$invoiceNumber.'</p>
							                <p><strong>Order Date:</strong>' . $start_date . '</p>
							            </div>
							         </div>
							   

							        <table>
							            <thead>
							                <tr>
							                    <th>Description</th>
							                    <th class="text-right">Total Price</th>
							                </tr>
							            </thead>
							            <tbody>
							                <tr>
							                    <td>Gold Subscription</td>
							                    <td class="text-right">296.00</td>
							                </tr>
							                <tr>
							                    <td>GST</td>
							                    <td class="text-right">54.00(18%)</td>
							                </tr>
							                <tr>
							                    <td colspan="1" class="text-right">Subtotal</td>
							                    <td class="text-right">350.00</td>
							                </tr>
							                <tr>
							                    <td colspan="1" class="text-right">Adjustments</td>
							                    <td class="text-right">0.00</td>
							                </tr>
							            </tbody>
							            <tfoot>
							                <tr>
							                    <td colspan="1" class="total">Total</td>
							                    <td class="total">350.00</td>
							                </tr>
							            </tfoot>
							        </table>

							        <p class="notes"><strong>Notes:</strong> Thank you for your subscription. If you have any questions, please contact support.</p>
							    </div>
							</body>';

					$dompdf->loadHtml($html);
			        $dompdf->setPaper('A4', 'portrait');
			        $dompdf->render();
			        
			        // Save the PDF file to a temporary location
			        $pdfPath = 'files/invoice.pdf'; // Update this path as per your file structure
			        file_put_contents($pdfPath, $dompdf->output());
			        
			        // Set up PHPMailer
			        $mail = new PHPMailer(true);
			        try {
			            // SMTP configuration
			            $mail->isSMTP();
			            $mail->Host = 'smtp.gmail.com';
			            $mail->SMTPAuth = true;
			            $mail->Username = 'writip@gmail.com'; // Your email
			            $mail->Password = 'Edunalysisw@15987'; // Your email password or app password
			            $mail->SMTPSecure = 'tls';
			            $mail->Port = 587;
			        
			            // Email headers
			            $mail->setFrom('writip@gmail.com', 'Homework Guru');
			            $mail->addAddress('support@homeworkguru.com'); // Recipient email
			        
			            // Email content
			            $mail->isHTML(true);
			            $mail->Subject = $subjects;
			            $mail->Body = $txts;
			        
			            // Attach the invoice PDF
			            $mail->addAttachment($pdfPath, 'Invoice.pdf');
			        
			            // Send the email
			            $mail->send();
			            echo "Message has been sent successfully!";
			        } catch (Exception $e) {
			            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
			        }
			        
			        // Optional: Delete the PDF after sending to save server space
			        if (file_exists($pdfPath)) {
			            unlink($pdfPath);
			        }// end
			        $this->redirect('/tutors/dashboard?msg=1');
			    	//$this->redirect('/tutors/dashboard?msg=1');
                    //header("Location : /tutors/dashboard?msg=1");
                    //ob_end_flush();
                    //exit;



		    		///Should be under this!

		    	}//End of if subscription created

			}
	    }




 		  /////////////////////////////////////////////
	     /////////////// END OF PAYU /////////////////
	    /////////////////////////////////////////////



        if(($_REQUEST['st']!="") && ($_REQUEST['tx']!="")){
            if(($_REQUEST['st']=="Completed") && ($_REQUEST['tx']!="")){
                if($_REQUEST['payment_status']=="Completed"){
                $paypal_payment_id = $_REQUEST['tx'];
                $check= $this->TutorSubscription->query("select * from tutor_subscriptions where method='Paypal' and payment_id='$paypal_payment_id'");
                    if(count($check) == 0){
                        $receipt = $this->Master->query("select receipts_no from masters where id=1");
                        $receipt_no = $receipt[0]['masters']['receipts_no'];
                        $paypal_order_id =$_REQUEST['item_number'];
                        $tutor_id=$tutorProfile['Tutor']['id'];
                        $email = $tutorProfile['Tutor']['email'];
                        $price = $_REQUEST['amt'];
                        $plan_type =  $_REQUEST['item_name'];
                        $currency_type = $_REQUEST['cc'];
                        $method = "Paypal";
                        $start_date = date('Y-m-d');
                        $interval = "+11 months";
                        $expiry_date = date("Y-m-d", strtotime($start_date . $interval));
                        $data['TutorSubscription']['created'] = date('Y-m-d H:i:s');
            	        $data['TutorSubscription']['receipt_no'] = $receipt_no;
            	        $data['TutorSubscription']['tutor_id'] = $tutor_id;
            	        $data['TutorSubscription']['subscription_plan'] = $plan_type;
            	        $data['TutorSubscription']['price'] = $price;
            	        $data['TutorSubscription']['start_date'] = $start_date;
            	        $data['TutorSubscription']['expiry_date'] = $expiry_date;
            	        $data['TutorSubscription']['payment_id'] = $paypal_payment_id;
            	        $data['TutorSubscription']['method'] = 'Paypal';
            	        $data['TutorSubscription']['email'] = $email;
            	        $data['TutorSubscription']['currency_type'] = $currency_type;
            	        $data['TutorSubscription']['order_id'] = $paypal_order_id;
            		    $add=$this->TutorSubscription->save($data);
            		    if($add){
                            $receipt_new = $receipt_no + 1;   
                            $this->Master->query("update masters set receipts_no = $receipt_new where id=1");
                            $this->Tutor->query("update tutors set subscription = 1 where id=$tutor_id");
                            $expiry_date = date('d-m-Y',strtotime($expiry_date));
                            $start_date = date('d-m-Y',strtotime($start_date));
                            $to=$email;
                			$from = "support@homeworkguru.com";
                			$subjectss = "Thank you for your Premium Subscription";
                            $txtss = "
                                <p>Dear Expert,
                                </p><p>Thank you for subscribing to our Premium Membership. . <b>Your subscription is active till ".$expiry_date.".</b>
                                </p><p>You can now have full access to the following features:\n
                                <table><tr><td><b>1)</b>Reply to all Tutoring Request</td></tr>
                                <tr><td><b>2)</b>Bid for Active Question</td></tr>
                                <tr><td><b>3)</b>Bid for Active Editing Requests
                                </td></tr>
                                <tr><td><b>4)</b>Contact Active Leads with verified Phone Number and Email Address
                                </td></tr>
                                <tr><td><b>5)</b>Apply for all Active Jobs
                                </td></tr>
                                </table>
                                </p><p>Thank you again for your subscription. Hope you help many students in coming months.</p><br/><p>*Homework Guru is a marketing platform and by subscribing to a paid subscription we don't guarantee you students or jobs. We will maximize your exposure to as many students possible. 
                                </p\n<p>Thanks </p><br/><p>Team, </p>\n<p>Homework Guru</p> 
                            ";
                    
                			$headers = "MIME-Version: 1.0" . "\r\n";
                			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                			$headers .= "From: ".$from;
                			mail($to,$subjectss,$txtss,$headers);
        
                            // 		changes for tutor mail by vijay	
                
                            $subject = "Homework Guru Gold Subscription Invoice";
                            $txt = "
                                <p>Hi ".$tutor_name.",</p>
                                <p>We are pleased to inform that your Gold subscription is activated and is valid from ".$start_date." to ".$expiry_date.".</p>
                                <p>Please check your email registered with Homework Guru for the same. You can click here to login as a tutor: 
                                <a href='.$link.' style='text-align:center'>'.$link.'</a>.</p>
                                <p>We have attached your invoice should you need it in the future.</p>
                                <p>Thank you for shopping!</p>
                                <p>Team,<br />Homework Guru</p>
                            ";
        
                            $options = new Options();
                            $options->set('isHtml5ParserEnabled', true);
                            $options->set('isRemoteEnabled', true);
                            
                            $dompdf = new Dompdf($options);
                
                            // HTML content for the PDF invoice
                            $html = '
                                    <head>
                                    <meta charset="UTF-8">
                                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                                    <title>Invoice</title>
                                    <style>
                                        body {
                                            font-family: Arial, sans-serif;
                                            margin: 0;
                                            padding: 0;
                                            background-color: #f9f9f9;
                                            color: #333;
                                        }
                                    
                                        .invoice-container {
                                            width: 80%;
                                            margin: 20px auto;
                                            background: #fff;
                                            padding: 20px;
                                            border: 1px solid #ddd;
                                            border-radius: 8px;
                                            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                                        }
                                    
                                        .invoice-header {
                                            border-bottom: 2px solid #1e3799;
                                            padding-bottom: 10px;
                                            margin-bottom: 20px;
                                        }
                                    
                                        .invoice-header h1 {
                                            color: #1e3799;
                                        }
                                    
                                        .invoice-header h3 {
                                            margin: 0;
                                            color: #f54291;
                                        }
                                    
                                        .invoice-details {
                                            display: flex;
                                            justify-content: space-between;
                                            margin-bottom: 20px;
                                        }
                                    
                                        .invoice-details div {
                                            width: 45%;
                                        }
                                    
                                        .invoice-details div p {
                                            margin: 5px 0;
                                        }
                                    
                                        table {
                                            width: 100%;
                                            border-collapse: collapse;
                                            margin-bottom: 20px;
                                        }
                                    
                                        table th, table td {
                                            border: 1px solid #ddd;
                                            padding: 10px;
                                            text-align: left;
                                        }
                                    
                                        table th {
                                            background-color: #f4f4f4;
                                        }
                                    
                                        .total {
                                            text-align: right;
                                            font-weight: bold;
                                            color: #f54291;
                                        }
                                    
                                        .notes {
                                            margin-top: 10px;
                                            font-size: 0.9em;
                                            color: #777;
                                        }
                                    
                                        .highlight {
                                            color: #1e3799;
                                        }
                                    
                                        .text-right {
                                            text-align: right;
                                        }
                                    </style>
                                    </head>
                                    <body>
                                    <div class="invoice-container">
                                        <div class="invoice-header">
                                            <h1>M/S Homework Guru</h1>
                                            <h3>Invoice</h3>
                                            <p>Submitted on <span class="highlight">' . $start_date . '</span></p>
                                        </div>
                                    
                                        <div class="invoice-details">
                                            <div>
                                                <p><strong>Invoice for:</strong>'.$tutor_name.' - '.$userType.'</p>
                                                <p><strong>Country:</strong>'.$country_name.'</p>
                                                <p><strong>State:</strong>'.$city_name.'</p>
                                               
                                            </div>
                                         </div>
                                           <div class="invoice-details">
                                            <div>
                                                <p><strong>Payable to:</strong>'.$tutor_name.'</p>
                                                <p><strong>GSTIN/TRN:</strong>07AMQPA0722K2Z5</p>
                                                <p><strong>Invoice #:</strong>'.$invoiceNumber.'</p>
                                                <p><strong>Order Date:</strong>' . $start_date . '</p>
                                            </div>
                                         </div>
                                    
                                    
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>Description</th>
                                                    <th class="text-right">Total Price</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Gold Subscription</td>
                                                    <td class="text-right">350.00</td>
                                                </tr>
                                                <tr>
                                                    <td>GST</td>
                                                    <td class="text-right">63.00</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="1" class="text-right">Subtotal</td>
                                                    <td class="text-right">413.00</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="1" class="text-right">Adjustments</td>
                                                    <td class="text-right">0.00</td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="1" class="total">Total</td>
                                                    <td class="total">413.00</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    
                                        <p class="notes"><strong>Notes:</strong> Thank you for your subscription. If you have any questions, please contact support.</p>
                                    </div>
                                    </body>
        
                            ';
                
                            $dompdf->loadHtml($html);
                            $dompdf->setPaper('A4', 'portrait');
                            $dompdf->render();
                            
                            // Save the PDF file to a temporary location
                            $pdfPath = 'files/invoice.pdf'; // Update this path as per your file structure
                            file_put_contents($pdfPath, $dompdf->output());
                
                            // Set up PHPMailer
                            $mail = new PHPMailer(true);
                            try {
                                // SMTP configuration
                                $mail->isSMTP();
                                $mail->Host = 'smtp.gmail.com';
                                $mail->SMTPAuth = true;
                                $mail->Username = 'writip@gmail.com'; // Your email
                                $mail->Password = 'Edunalysisw@15987'; // Your email password or app password
                                $mail->SMTPSecure = 'tls';
                                $mail->Port = 587;
                            
                                // Email headers
                                $mail->setFrom('writip@gmail.com', 'Homework Guru');
                                $mail->addAddress($to); // Recipient email
                            
                                // Email content
                                $mail->isHTML(true);
                                $mail->Subject = $subject;
                                $mail->Body = $txt;
                            
                                // Attach the invoice PDF
                                $mail->addAttachment($pdfPath, 'Invoice.pdf');
                            
                                // Send the email
                                $mail->send();
                                echo "Message has been sent successfully!";
                            } catch (Exception $e) {
                                echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                            }
                            
                            // Optional: Delete the PDF after sending to save server space
                            if (file_exists($pdfPath)) {
                                unlink($pdfPath);
                            }
        
                            $to="support@homeworkguru.com";
                            $from = "support@homeworkguru.com";
                            $subject = "New ".$userType." has bought a Premium Subscription";
                            $txt = "
                                    <p>Dear Admin,</p>
                                    <p>
                                        <table>
                                            <tr><td><b>".$userType." Name :</b> ".$tutor_name."</td></tr>
                                            <tr><td><b>Country :</b> ".$country_name."</td></tr>
                                            <tr><td><b>City :</b> ".$city_name."</td></tr>
                                            <tr><td><b>Subscription type :</b> ".$plan_type."</td></tr>
                                            <tr><td><b>Valid Up To :</b> ".$start_date." to ".$expiry_date."</td></tr>
                                        </table>
                                    </p>
                                    <p>Team, </p>\n<p>Homework Guru</p>
                            ";
                			$headers = "MIME-Version: 1.0" . "\r\n";
                			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                			$headers .= "From: ".$from;
                			mail($to,$subject,$txt,$headers);
        			
                            // send invoice mail to admin by vijay
        
                            $subjects = "New ".$userType." Homework Guru Gold Subscription Invoice";
                            $txts = "
                                <p>Dear Admin,</p>
                                <p>
                                <table>
                                    <tr><td><b>".$userType." Name :</b> ".$tutor_name."</td></tr>
                                    <tr><td><b>Country :</b> ".$country_name."</td></tr>
                                    <tr><td><b>City :</b> ".$city_name."</td></tr>
                                    <tr><td><b>Subscription type :</b> ".$plan_type."</td></tr>
                                    <tr><td><b>Valid Up To :</b> ".$start_date." to ".$expiry_date."</td></tr>
                                </table>
                                </p>
                            ";
        
                            $options = new Options();
                            $options->set('isHtml5ParserEnabled', true);
                            $options->set('isRemoteEnabled', true);
                            
                            $dompdf = new Dompdf($options);
                            
                            // HTML content for the PDF invoice
                            $html = '
                                    <head>
                                    <meta charset="UTF-8">
                                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                                    <title>Invoice</title>
                                    <style>
                                        body {
                                            font-family: Arial, sans-serif;
                                            margin: 0;
                                            padding: 0;
                                            background-color: #f9f9f9;
                                            color: #333;
                                        }
                                
                                        .invoice-container {
                                            width: 80%;
                                            margin: 20px auto;
                                            background: #fff;
                                            padding: 20px;
                                            border: 1px solid #ddd;
                                            border-radius: 8px;
                                            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                                        }
                                
                                        .invoice-header {
                                            border-bottom: 2px solid #1e3799;
                                            padding-bottom: 10px;
                                            margin-bottom: 20px;
                                        }
                                
                                        .invoice-header h1 {
                                            color: #1e3799;
                                        }
                                
                                        .invoice-header h3 {
                                            margin: 0;
                                            color: #f54291;
                                        }
                                
                                        .invoice-details {
                                            display: flex;
                                            justify-content: space-between;
                                            margin-bottom: 20px;
                                        }
                                
                                        .invoice-details div {
                                            width: 45%;
                                        }
                                
                                        .invoice-details div p {
                                            margin: 5px 0;
                                        }
                                
                                        table {
                                            width: 100%;
                                            border-collapse: collapse;
                                            margin-bottom: 20px;
                                        }
                                
                                        table th, table td {
                                            border: 1px solid #ddd;
                                            padding: 10px;
                                            text-align: left;
                                        }
                                
                                        table th {
                                            background-color: #f4f4f4;
                                        }
                                
                                        .total {
                                            text-align: right;
                                            font-weight: bold;
                                            color: #f54291;
                                        }
                                
                                        .notes {
                                            margin-top: 10px;
                                            font-size: 0.9em;
                                            color: #777;
                                        }
                                
                                        .highlight {
                                            color: #1e3799;
                                        }
                                
                                        .text-right {
                                            text-align: right;
                                        }
                                    </style>
                                </head>
                                <body>
                                    <div class="invoice-container">
                                        <div class="invoice-header">
                                            <h1>M/S Homework Guru</h1>
                                            <h3>Invoice</h3>
                                            <p>Submitted on <span class="highlight">' . $start_date . '</span></p>
                                        </div>
                                
                                        <div class="invoice-details">
                                            <div>
                                                <p><strong>Invoice for:</strong>'.$tutor_name.' - Tutor</p>
                                                <p><strong>Country:</strong>'.$country_name.'</p>
                                                <p><strong>State:</strong>'.$city_name.'</p>
                                               
                                            </div>
                                         </div>
                                           <div class="invoice-details">
                                            <div>
                                                <p><strong>Payable to:</strong>'.$tutor_name.'</p>
                                                <p><strong>GSTIN/TRN:</strong>07AMQPA0722K2Z5</p>
                                                <p><strong>Invoice #:</strong>'.$invoiceNumber.'</p>
                                                <p><strong>Order Date:</strong>' . $start_date . '</p>
                                            </div>
                                         </div>
                                   
                                
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>Description</th>
                                                    <th class="text-right">Total Price</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Gold Subscription</td>
                                                    <td class="text-right">350.00</td>
                                                </tr>
                                                <tr>
                                                    <td>GST</td>
                                                    <td class="text-right">63.00</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="1" class="text-right">Subtotal</td>
                                                    <td class="text-right">413.00</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="1" class="text-right">Adjustments</td>
                                                    <td class="text-right">0.00</td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="1" class="total">Total</td>
                                                    <td class="total">413.00</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                
                                        <p class="notes"><strong>Notes:</strong> Thank you for your subscription. If you have any questions, please contact support.</p>
                                    </div>
                                </body>
        
                            ';
                
                            $dompdf->loadHtml($html);
                            $dompdf->setPaper('A4', 'portrait');
                            $dompdf->render();
                            
                            // Save the PDF file to a temporary location
                            $pdfPath = 'files/invoice.pdf'; // Update this path as per your file structure
                            file_put_contents($pdfPath, $dompdf->output());
                
                            // Set up PHPMailer
                            $mail = new PHPMailer(true);
                            try {
                                // SMTP configuration
                                $mail->isSMTP();
                                $mail->Host = 'smtp.gmail.com';
                                $mail->SMTPAuth = true;
                                $mail->Username = 'writip@gmail.com'; // Your email
                                $mail->Password = 'Edunalysisw@15987'; // Your email password or app password
                                $mail->SMTPSecure = 'tls';
                                $mail->Port = 587;
                            
                                // Email headers
                                $mail->setFrom('writip@gmail.com', 'Homework Guru');
                                $mail->addAddress('support@homeworkguru.com'); // Recipient email
                            
                                // Email content
                                $mail->isHTML(true);
                                $mail->Subject = $subjects;
                                $mail->Body = $txts;
                            
                                // Attach the invoice PDF
                                $mail->addAttachment($pdfPath, 'Invoice.pdf');
                            
                                // Send the email
                                $mail->send();
                                echo "Message has been sent successfully!";
                            } catch (Exception $e) {
                                echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                            }
                            
                            // Optional: Delete the PDF after sending to save server space
                            if (file_exists($pdfPath)) {
                                unlink($pdfPath);
                            }
                            // end
            	            $this->redirect('/tutors/dashboard?msg=1');
        		            }
                        }
                }else{
                    $this->redirect('/tutors/dashboard?msg=2');
                }
            }
        }
        //RazorPay Code end//

        //RazorPay Code start//
    	if($this->data){
        $razorPayId = $_POST['razorpay_payment_id'];
        $ch = curl_init('https://api.razorpay.com/v1/payments/'.$razorPayId.'');
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
		curl_setopt($ch, CURLOPT_USERPWD, "rzp_live_SDkY0IjREQxw7S:NN00R5PfgjBaLkgCS0YIRrZX"); // Input your Razorpay Key Id and Secret Id here
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		$response = json_decode(curl_exec($ch));
		$response->status; // authorized
      if($response->status == 'authorized')
        {
            
            $razorpay_order_id = $this->data['product_id'];
            $razorpay_payment_id = $response->id;
            $email = $this->data['useremail'];
            $price = ($this->data['totalAmount']/100);
            $tutor_id = $this->data['tutor_id'];
            $receipt_no = $this->data['receipt_no'];
            $plan_type = $this->data['plan_type'];
            $currency_type = $this->data['currency_type'];
            $method = "Razorpay";
            $start_date = date('Y-m-d');
            $interval = "+11 months";
            $expiry_date = date("Y-m-d", strtotime($start_date . $interval));
            $data['TutorSubscription']['created'] = date('Y-m-d H:i:s');
	        $data['TutorSubscription']['receipt_no'] = $receipt_no;
	        $data['TutorSubscription']['tutor_id'] = $tutor_id;
	        $data['TutorSubscription']['subscription_plan'] = $plan_type;
	        $data['TutorSubscription']['price'] = $price;
	        $data['TutorSubscription']['start_date'] = $start_date;
	        $data['TutorSubscription']['expiry_date'] = $expiry_date;
	        $data['TutorSubscription']['payment_id'] = $razorpay_payment_id;
	        $data['TutorSubscription']['method'] = 'Razorpay';
	        $data['TutorSubscription']['email'] = $email;
	        $data['TutorSubscription']['currency_type'] = $currency_type;
	        $data['TutorSubscription']['order_id'] = $razorpay_order_id;
		    $add=$this->TutorSubscription->save($data);
		    if($add){
		      $receipt_new = $receipt_no + 1;   
		      $this->Master->query("update masters set receipts_no = $receipt_new where id=1");
		       $this->Tutor->query("update tutors set subscription = 1 where id=$tutor_id");
	   	    $expiry_date = date('d-m-Y',strtotime($expiry_date));
	   	     $start_date = date('d-m-Y',strtotime($start_date));
	   	    $to=$email;
			$from = "support@homeworkguru.com";
			$subjectt = "Thank you for your Premium Subscription";
			$txtt = "<p>Dear Expert,
            </p><p>Thank you for subscribing to our Premium Membership. . <b>Your subscription is active till ".$expiry_date.".</b>
            </p><p>You can now have full access to the following features:\n
            <table><tr><td><b>1)</b>Reply to all Tutoring Request</td></tr>
            <tr><td><b>2)</b>Bid for Active Question</td></tr>
            <tr><td><b>3)</b>Bid for Active Editing Requests
            </td></tr>
            <tr><td><b>4)</b>Contact Active Leads with verified Phone Number and Email Address
            </td></tr>
            <tr><td><b>5)</b>Apply for all Active Jobs
            </td></tr>
            </table>
            </p><p>Thank you again for your subscription. Hope you help many students in coming months.</p><br/><p>*Homework Guru is a marketing platform and by subscribing to a paid subscription we don't guarantee you students or jobs. We will maximize your exposure to as many students possible. 
            </p\n<p>Thanks </p><br/><p>Team, </p>\n<p>Homework Guru</p>";
			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
			$headers .= "From: ".$from;
			mail($to,$subjectt,$txtt,$headers);
			
			
			
// 			send mail tutor razorpay
        $subject = "Homework Guru Gold Subscription Invoice";
        $txt = "
                <p>Hi ".$tutor_name.",</p>
                <p>We are pleased to inform that your Gold subscription is activated and is valid from ".$start_date." to ".$expiry_date.".</p>
                <p>Please check your email registered with Homework Guru for the same. You can click here to login as a tutor: 
                <a href='.$link.' style='text-align:center'>'.$link.'</a>.</p>
                <p>We have attached your invoice should you need it in the future.</p>
                <p>Thank you for shopping!</p>
                <p>Team,<br />Homework Guru</p>";

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        
        // HTML content for the PDF invoice
        $html = '
                 <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Invoice</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f9f9f9; color: #333; }
                    .invoice-container { width: 80%; margin: 20px auto; background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
                    .invoice-header { border-bottom: 2px solid #1e3799; padding-bottom: 10px; margin-bottom: 20px; }
                    .invoice-header h1 { color: #1e3799; }
                    .invoice-header h3 { margin: 0; color: #f54291; }
                    .invoice-details { display: flex; justify-content: space-between; margin-bottom: 20px; }
                    .invoice-details div { width: 45%; }
                    .invoice-details div p { margin: 5px 0; }
                    table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                    table th, table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
                    table th { background-color: #f4f4f4; }
                    .total { text-align: right; font-weight: bold; color: #f54291; }
                    .notes { margin-top: 10px; font-size: 0.9em; color: #777; }
                    .highlight { color: #1e3799; }
                    .text-right { text-align: right; }
                </style>
            </head>
            <body>
                <div class="invoice-container">
                    <div class="invoice-header">
                        <h1>M/S Homework Guru</h1>
                        <h3>Invoice</h3>
                        <p>Submitted on <span class="highlight">' . $start_date . '</span></p>
                    </div>
                
                    <div class="invoice-details">
                        <div>
                            <p><strong>Invoice for:</strong>'.$tutor_name.' - Tutor</p>
                            <p><strong>Country:</strong>'.$country_name.'</p>
                            <p><strong>State:</strong>'.$city_name.'</p>
                        </div>
                    </div>
                    <div class="invoice-details">
                        <div>
                            <p><strong>Payable to:</strong>'.$tutor_name.'</p>
                            <p><strong>GSTIN/TRN:</strong>07AMQPA0722K2Z5</p>
                            <p><strong>Invoice #:</strong>'.$invoiceNumber.'</p>
                            <p><strong>Order Date:</strong>' . $start_date . '</p>
                        </div>
                    </div>
                
                
                    <table>
                       <thead>
                          <tr>
                             <th>Description</th>
                             <th class="text-right">Total Price</th>
                          </tr>
                       </thead>
                       <tbody>
                          <tr>
                             <td>Gold Subscription</td>
                             <td class="text-right">350.00</td>
                          </tr>
                          <tr>
                             <td>GST</td>
                             <td class="text-right">63.00</td>
                          </tr>
                          <tr>
                             <td colspan="1" class="text-right">Subtotal</td>
                             <td class="text-right">413.00</td>
                          </tr>
                          <tr>
                             <td colspan="1" class="text-right">Adjustments</td>
                             <td class="text-right">0.00</td>
                          </tr>
                       </tbody>
                       <tfoot>
                          <tr>
                             <td colspan="1" class="total">Total</td>
                             <td class="total">413.00</td>
                          </tr>
                       </tfoot>
                    </table>
                
                    <p class="notes"><strong>Notes:</strong> Thank you for your subscription. If you have any questions, please contact support.</p>
                </div>
            </body>
        ';
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        // Save the PDF file to a temporary location
        $pdfPath = 'files/invoice.pdf'; // Update this path as per your file structure
        file_put_contents($pdfPath, $dompdf->output());
        
        // Set up PHPMailer
        $mail = new PHPMailer(true);
        try {
            // SMTP configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'writip@gmail.com'; // Your email
            $mail->Password = 'Edunalysisw@15987'; // Your email password or app password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
        
            // Email headers
            $mail->setFrom('writip@gmail.com', 'Homework Guru');
            $mail->addAddress($to); // Recipient email
        
            // Email content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $txt;
        
            // Attach the invoice PDF
            $mail->addAttachment($pdfPath, 'Invoice.pdf');
        
            // Send the email
            $mail->send();
            echo "Message has been sent successfully!";
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
        
        // Optional: Delete the PDF after sending to save server space
        if (file_exists($pdfPath)) {
            unlink($pdfPath);
        }

// end
		 $subjects = "New ".$userType." Homework Guru Gold Subscription Invoice";
        $txts = "<p>Dear Admin,
        </p>
        <p><table><tr><td><b>".$userType." Name :</b> ".$tutor_name."</td></tr>
        <tr><td><b>Country :</b> ".$country_name."</td></tr>
        <tr><td><b>City :</b> ".$city_name."</td></tr>
        <tr><td><b>Subscription type :</b> ".$plan_type."</td></tr>
        <tr><td><b>Valid Up To :</b> ".$start_date." to ".$expiry_date."</td></tr>
        </table></p>";

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        
        // HTML content for the PDF invoice
        $html = '
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <title>Invoice</title>
                        <style>
                            body { font-family:Arial,sans-serif; margin:0; padding:0; background-color:#f9f9f9; color:#333 }
                            .invoice-container { width:80%; margin:20px auto; background:#fff; padding:20px; border:1px solid #ddd; border-radius:8px; box-shadow:0 4px 6px rgba(0,0,0,0.1) }
                            .invoice-header { border-bottom:2px solid #1e3799; padding-bottom:10px; margin-bottom:20px }
                            .invoice-header h1 { color:#1e3799 }
                            .invoice-header h3 { margin:0; color:#f54291 }
                            .invoice-details { display:flex; justify-content:space-between; margin-bottom:20px }
                            .invoice-details div { width:45% }
                            .invoice-details div p { margin:5px 0 }
                            table { width:100%; border-collapse:collapse; margin-bottom:20px }
                            table th,table td { border:1px solid #ddd; padding:10px; text-align:left }
                            table th { background-color:#f4f4f4 }
                            .total { text-align:right; font-weight:bold; color:#f54291 }
                            .notes { margin-top:10px; font-size:.9em; color:#777 }
                            .highlight { color:#1e3799 }
                            .text-right { text-align:right }
                        </style>
                    </head>
                    <body>
                       <div class="invoice-container">
                          <div class="invoice-header">
                             <h1>M/S Homework Guru</h1>
                             <h3>Invoice</h3>
                             <p>Submitted on <span class="highlight">' . $start_date . '</span></p>
                          </div>
                          <div class="invoice-details">
                             <div>
                                <p><strong>Invoice for:</strong>'.$tutor_name.' - '.$userType.'</p>
                                <p><strong>Country:</strong>'.$country_name.'</p>
                                <p><strong>State:</strong>'.$city_name.'</p>
                             </div>
                          </div>
                          <div class="invoice-details">
                             <div>
                                <p><strong>Payable to:</strong>'.$tutor_name.'</p>
                                <p><strong>GSTIN/TRN:</strong>07AMQPA0722K2Z5</p>
                                <p><strong>Invoice #:</strong>'.$invoiceNumber.'</p>
                                <p><strong>Order Date:</strong>' . $start_date . '</p>
                             </div>
                          </div>
                          <table>
                             <thead>
                                <tr>
                                   <th>Description</th>
                                   <th class="text-right">Total Price</th>
                                </tr>
                             </thead>
                             <tbody>
                                <tr>
                                   <td>Gold Subscription</td>
                                   <td class="text-right">350.00</td>
                                </tr>
                                <tr>
                                   <td>GST</td>
                                   <td class="text-right">63.00</td>
                                </tr>
                                <tr>
                                   <td colspan="1" class="text-right">Subtotal</td>
                                   <td class="text-right">413.00</td>
                                </tr>
                                <tr>
                                   <td colspan="1" class="text-right">Adjustments</td>
                                   <td class="text-right">0.00</td>
                                </tr>
                             </tbody>
                             <tfoot>
                                <tr>
                                   <td colspan="1" class="total">Total</td>
                                   <td class="total">413.00</td>
                                </tr>
                             </tfoot>
                          </table>
                          <p class="notes"><strong>Notes:</strong> Thank you for your subscription. If you have any questions, please contact support.</p>
                       </div>
                    </body>
                '; 
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        // Save the PDF file to a temporary location
        $pdfPath = 'files/invoice.pdf'; // Update this path as per your file structure
        file_put_contents($pdfPath, $dompdf->output());
        
        // Set up PHPMailer
        $mail = new PHPMailer(true);
        try {
            // SMTP configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'writip@gmail.com'; // Your email
            $mail->Password = 'Edunalysisw@15987'; // Your email password or app password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
        
            // Email headers
            $mail->setFrom('writip@gmail.com', 'Homework Guru');
            $mail->addAddress('support@homeworkguru.com'); // Recipient email
        
            // Email content
            $mail->isHTML(true);
            $mail->Subject = $subjects;
            $mail->Body = $txts;
        
            // Attach the invoice PDF
            $mail->addAttachment($pdfPath, 'Invoice.pdf');
        
            // Send the email
            $mail->send();
            echo "Message has been sent successfully!";
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
        
        // Optional: Delete the PDF after sending to save server space
        if (file_exists($pdfPath)) {
            unlink($pdfPath);
        }

	
			$to="support@homeworkguru.com";
			$from = "support@homeworkguru.com";
			$subject = "New ".$userType." has bought a Premium Subscription";
    		$txt = "<p>Dear Admin,</p>
                    <p>
                        <table>
                            <tr><td><b>".$userType." Name :</b> ".$tutor_name."</td></tr>
                            <tr><td><b>Country :</b> ".$country_name."</td></tr>
                            <tr><td><b>City :</b> ".$city_name."</td></tr>
                            <tr><td><b>Subscription type :</b> ".$plan_type."</td></tr>
                            <tr><td><b>Valid Up To :</b> ".$start_date." to ".$expiry_date."</td></tr>
                        </table>
                    </p>
                    <p>Team, </p>\n<p>Homework Guru</p>";
			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
			$headers .= "From: ".$from;
			mail($to,$subject,$txt,$headers);
			echo 1;//exit;
			header("Location : /tutors/dashboard?msg=1");
            ob_end_flush();
            exit;  
		   }
          } else {
            echo 2; //exit;
            header("Location : /tutors/dashboard?msg=2");
            ob_end_flush();
            exit;  
            }
     	}
     	        //RazorPay Code end//
     	        
      

 }
 
 
 public function mysubscriptiontwo(){ 
  	    ob_start();
	   	$this->layout ='tutors';
	   	$this->loadModel('TutorSubscription');
        $this->loadModel('Master');
        $this->loadModel('Country');
        $this->loadModel('City');
        
        //Paypal Code start//
	    Configure::write('debug', 0);
        
        
        //echo "<pre>"; print_r($tutorProfile)."<br>";
        
        if(isset($_REQUEST['mihpayid'])){
          //  echo "<pre>"; print_r($tutorProfile)."<br>";
          
          //echo explode('_', $_REQUEST['txnid'])[0]."<br>";
          
            $user_id = explode('_', $_REQUEST['txnid'])[0];
    	    $tutorProfile = $this->Tutor->find('first', array(
    				        'conditions' => array('Tutor.id' => $user_id)
    		    	    ));
    	    
        } else {
            $tutorProfile = $this->Session->read('User');  
            $user_id =  $tutorProfile['Tutor']['id'];
        }
        
        $invoiceNumber = '#Inv'.$user_id.date('Y').date('m').date('d');

		if(!isset($tutorProfile['Tutor']) || empty($tutorProfile['Tutor'])){
			$this->redirect('myAccount');
		}
		$tutor_name = $tutorProfile['Tutor']['name'];
	    $tutor_country_id = $tutorProfile['Tutor']['country'];
	    $tutor_city_id = $tutorProfile['Tutor']['city'];
        $search_country=$this->Country->query("select country_name from countries  where country_id=$tutor_country_id");
	    $country_name = $search_country[0]['countries']['country_name'];
	    $search_city=$this->City->query("select city from cities  where id=$tutor_city_id");
        $city_name = $search_city[0]['cities']['city'];
        $link	= "https://homeworkguru.com/tutors/login";


          ////////////////////////////////////////////////////////
	     ////////////// START PAYU CODE BY VIJAY ////////////////
	    ////////////////////////////////////////////////////////

        $payUkey =  "IBA6bg";//"VrRQrc"; //"IBA6bg"; // Provided by PayU - 
		$salt 	 = "4gfAaBh8YxMpO7yMVighx0HA4RCYIpTA";//"x1JtqcOFRbaHlqR8eoxpZlyLpBiBRlE1"; //"4gfAaBh8YxMpO7yMVighx0HA4RCYIpTA"; // Provided by PayU -  

		$txnid 	 = $tutorProfile['Tutor']['id'].'_'.time();// Unique transaction ID
		$amount 	 = "350.00"; // Transaction amount
		$productinfo = "Gold"; // Product information
		$firstname 	 = $tutorProfile['Tutor']['name']; // Customer's first name
		$tutorEmail  = $tutorProfile['Tutor']['email']; // Customer's email
		$phone 		 = $tutorProfile['Tutor']['phone']; // Customer's email
		

		// Generate the SHA-512 hash using the hash() function
 		$hash_value = $this->generateHash($payUkey, $txnid, $amount, $productinfo, $firstname, $tutorEmail, $salt); //die;

 		//Set all mandatory variables 
 		$this->set('key', $payUkey);
		$this->set('txnid', $txnid);
		$this->set('firstname', $firstname);
		$this->set('amount', $amount);
		$this->set('productinfo', $productinfo);
		$this->set('my_email', $tutorEmail);
		$this->set('phone', $phone);
		$this->set('salt', $salt);
		$this->set('hash_value', $hash_value);
		$this->set('surl', 'https://homeworkguru.com/tutors/buy-subscriptiontwo');
		$this->set('furl', 'https://homeworkguru.com/tutors/buy-subscriptiontwo');
		//$this->set('surl', 'https://grecko.xpertbytes.com/success.php');
		//$this->set('furl', 'https://grecko.xpertbytes.com/success.php');
		 
		// echo "<pre>"; print_r($_REQUEST); die('here');

 		//Check if status success 
	    if ($_REQUEST['mihpayid'] && $_REQUEST['status'] == 'success' && $_REQUEST['key'] == $payUkey && $_REQUEST['amount'] == $amount) {

	    	$mihpayid = $_REQUEST['mihpayid'];
		    $check = $this->TutorSubscription->query("select * from tutor_subscriptions where method='payu' and payment_id='$mihpayid'");
		    //Check for tutor_subscriptions if exists
		    if(count($check) == 0)
			{
				$receipt 		 = $this->Master->query("select receipts_no from masters where id=1");
	            $receipt_no 	 = $receipt[0]['masters']['receipts_no'];
	            $payment_id 	 = $_REQUEST['mihpayid'];
	            $order_id 		 = $_REQUEST['txnid'];
	            $tutor_id 		 = $tutorProfile['Tutor']['id'];
	            $email 			 = $tutorProfile['Tutor']['email'];
	            $price 			 = $_REQUEST['amount'];
	            $plan_type 		 = $_REQUEST['productinfo'];
	            $currency_type 	 = 'INR';
	            $method 		 = "payu";
	            $start_date 	 = date('Y-m-d');
	            $interval 		 = "+11 months";
	            $expiry_date 	 = date("Y-m-d", strtotime($start_date . $interval));
	            $data['TutorSubscription']['created'] = date('Y-m-d H:i:s');
		        $data['TutorSubscription']['receipt_no'] = $receipt_no;
		        $data['TutorSubscription']['tutor_id'] = $tutor_id;
		        $data['TutorSubscription']['subscription_plan'] = $plan_type;
		        $data['TutorSubscription']['price'] = $price;
		        $data['TutorSubscription']['start_date'] = $start_date;
		        $data['TutorSubscription']['expiry_date'] = $expiry_date;
		        $data['TutorSubscription']['payment_id'] = $payment_id;
		        $data['TutorSubscription']['method'] = $method;
		        $data['TutorSubscription']['email'] = $email;
		        $data['TutorSubscription']['currency_type'] = $currency_type;
		        $data['TutorSubscription']['order_id'] = $order_id;
			    $add = $this->TutorSubscription->save($data);

			    //START Once Subscription created
			    if($add)
		    	{

		    		$receipt_new = $receipt_no + 1;   
    		      	$this->Master->query("update masters set receipts_no = $receipt_new where id=1");
    		       	$this->Tutor->query("update tutors set subscription = 1 where id=$tutor_id");
    		        $expiry_date = date('d-m-Y',strtotime($expiry_date));
	   	     		$start_date = date('d-m-Y',strtotime($start_date));
	   	    		$to='devvijayverma09@gmail.com';//$email;
					$from = "support@homeworkguru.com";
			

			
					$subjectss = "Thank you for your Premium Subscription";
					$txtss = "<p>Dear Expert,</p>
								<p>Thank you for subscribing to our Premium Membership. . <b>Your subscription is active till ".$expiry_date.".</b>
					            </p><p>You can now have full access to the following features:\n
					            <table><tr><td><b>1)</b>Reply to all Tutoring Request</td></tr>
					            <tr><td><b>2)</b>Bid for Active Question</td></tr>
					            <tr><td><b>3)</b>Bid for Active Editing Requests
					            </td></tr>
					            <tr><td><b>4)</b>Contact Active Leads with verified Phone Number and Email Address
					            </td></tr>
					            <tr><td><b>5)</b>Apply for all Active Jobs
					            </td></tr>
					            </table>
					            </p><p>Thank you again for your subscription. Hope you help many students in coming months.</p><br/><p>*Homework Guru is a marketing platform and by subscribing to a paid subscription we don't guarantee you students or jobs. We will maximize your exposure to as many students possible. 
					            </p\n<p>Thanks </p><br/><p>Team, </p>\n<p>Homework Guru</p>";
		            
					$headers = "MIME-Version: 1.0" . "\r\n";
					$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
					$headers .= "From: ".$from;
					mail($to,$subjectss,$txtss,$headers);

					//changes for tutor mail by vijay	
					$subject = "Homework Guru Gold Subscription Invoice";
			        $txt = "<p>Hi ".$tutor_name.",</p>
					        <p>We are pleased to inform that your Gold subscription is activated and is valid from ".$start_date." to ".$expiry_date.".</p>
					        <p>Please check your email registered with Homework Guru for the same. You can click here to login as a tutor: 
					        <a href='.$link.' style='text-align:center'>'.$link.'</a>.</p>
					        <p>We have attached your invoice should you need it in the future.</p>
					        <p>Thank you for shopping!</p>
					        <p>Team,<br />Homework Guru</p>";

					$options = new Options();
			        $options->set('isHtml5ParserEnabled', true);
			        $options->set('isRemoteEnabled', true);
			        
			        $dompdf = new Dompdf($options);

			        // HTML content for the PDF invoice
        			$html = '<head>
							    <meta charset="UTF-8">
							    <meta name="viewport" content="width=device-width, initial-scale=1.0">
							    <title>Invoice</title>
							    <style>
							        body {
							            font-family: Arial, sans-serif;
							            margin: 0;
							            padding: 0;
							            background-color: #f9f9f9;
							            color: #333;
							        }

							        .invoice-container {
							            width: 80%;
							            margin: 20px auto;
							            background: #fff;
							            padding: 20px;
							            border: 1px solid #ddd;
							            border-radius: 8px;
							            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
							        }

							        .invoice-header {
							            border-bottom: 2px solid #1e3799;
							            padding-bottom: 10px;
							            margin-bottom: 20px;
							        }

							        .invoice-header h1 {
							            color: #1e3799;
							        }

							        .invoice-header h3 {
							            margin: 0;
							            color: #f54291;
							        }

							        .invoice-details {
							            display: flex;
							            justify-content: space-between;
							            margin-bottom: 20px;
							        }

							        .invoice-details div {
							            width: 45%;
							        }

							        .invoice-details div p {
							            margin: 5px 0;
							        }

							        table {
							            width: 100%;
							            border-collapse: collapse;
							            margin-bottom: 20px;
							        }

							        table th, table td {
							            border: 1px solid #ddd;
							            padding: 10px;
							            text-align: left;
							        }

							        table th {
							            background-color: #f4f4f4;
							        }

							        .total {
							            text-align: right;
							            font-weight: bold;
							            color: #f54291;
							        }

							        .notes {
							            margin-top: 10px;
							            font-size: 0.9em;
							            color: #777;
							        }

							        .highlight {
							            color: #1e3799;
							        }

							        .text-right {
							            text-align: right;
							        }
							    </style>
							</head>
							<body>
							    <div class="invoice-container">
							        <div class="invoice-header">
							            <h1>M/S Homework Guru</h1>
							            <h3>Invoice</h3>
							            <p>Submitted on <span class="highlight">' . $start_date . '</span></p>
							        </div>

							        <div class="invoice-details">
							            <div>
							                <p><strong>Invoice for:</strong>'.$tutor_name.' - Tutor</p>
							                <p><strong>Country:</strong>'.$country_name.'</p>
							                <p><strong>State:</strong>'.$city_name.'</p>
							               
							            </div>
							         </div>
							           <div class="invoice-details">
							            <div>
							                <p><strong>Payable to:</strong>'.$tutor_name.'</p>
							                <p><strong>GSTIN/TRN:</strong>07AMQPA0722K2Z5</p>
							                <p><strong>Invoice #:</strong>'.$invoiceNumber.'</p>
							                <p><strong>Order Date:</strong>' . $start_date . '</p>
							            </div>
							         </div>
							   

							        <table>
							            <thead>
							                <tr>
							                    <th>Description</th>
							                    <th class="text-right">Total Price</th>
							                </tr>
							            </thead>
							            <tbody>
							                <tr>
							                    <td>Gold Subscription</td>
							                    <td class="text-right">296.00</td>
							                </tr>
							                <tr>
							                    <td>GST</td>
							                    <td class="text-right">54.00(18%)</td>
							                </tr>
							                <tr>
							                    <td colspan="1" class="text-right">Subtotal</td>
							                    <td class="text-right">350.00</td>
							                </tr>
							                <tr>
							                    <td colspan="1" class="text-right">Adjustments</td>
							                    <td class="text-right">0.00</td>
							                </tr>
							            </tbody>
							            <tfoot>
							                <tr>
							                    <td colspan="1" class="total">Total</td>
							                    <td class="total">350.00</td>
							                </tr>
							            </tfoot>
							        </table>

							        <p class="notes"><strong>Notes:</strong> Thank you for your subscription. If you have any questions, please contact support.</p>
							    </div>
							</body>';
							        
			        $dompdf->loadHtml($html);
			        $dompdf->setPaper('A4', 'portrait');
			        $dompdf->render();
			        
			        // Save the PDF file to a temporary location
			        $pdfPath = 'files/invoice.pdf'; // Update this path as per your file structure
			        file_put_contents($pdfPath, $dompdf->output());
			        
			        // Set up PHPMailer
			        $mail = new PHPMailer(true);
			        try {
			            // SMTP configuration
			            $mail->isSMTP();
			            $mail->Host = 'smtp.gmail.com';
			            $mail->SMTPAuth = true;
			            $mail->Username = 'writip@gmail.com'; // Your email
			            $mail->Password = 'Edunalysisw@15987'; // Your email password or app password
			            $mail->SMTPSecure = 'tls';
			            $mail->Port = 587;
			        
			            // Email headers
			            $mail->setFrom('writip@gmail.com', 'Homework Guru');
			            $mail->addAddress($to); // Recipient email
			        
			            // Email content
			            $mail->isHTML(true);
			            $mail->Subject = $subject;
			            $mail->Body = $txt;
			        
			            // Attach the invoice PDF
			            $mail->addAttachment($pdfPath, 'Invoice.pdf');
			        
			            // Send the email
			            $mail->send();
			            echo "Message has been sent successfully!";
			        } catch (Exception $e) {
			            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
			        }
			        
			        // Optional: Delete the PDF after sending to save server space
			        if (file_exists($pdfPath)) {
			            unlink($pdfPath);
			        }

					
					$to="support@homeworkguru.com";
					$from = "support@homeworkguru.com";
					$subject = "New tutor has bought a Premium Subscription";
					$txt = "<p>Dear Admin,</p>
							<p>
							    <table><tr><td><b>Tutor Name :</b> ".$tutor_name."</td></tr>
							    <tr><td><b>Country :</b> ".$country_name."</td></tr>
							    <tr><td><b>City :</b> ".$city_name."</td></tr>
							    <tr><td><b>Subscription type :</b> ".$plan_type."</td></tr>
							    <tr><td><b>Valid Up To :</b> ".$start_date." to ".$expiry_date."</td></tr>
							    </table>
							</p>
							<p>Team, </p>\n<p>Homework Guru</p>";

					$headers = "MIME-Version: 1.0" . "\r\n";
					$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
					$headers .= "From: ".$from;
					mail($to,$subject,$txt,$headers);
										
					//send invoice mail to admin by vijay

			        $subjects = "New Tutor Homework Guru Gold Subscription Invoice";
					$txts = "<p>Dear Admin,</p>
					        <p>
					        	<table><tr><td><b>Tutor Name :</b> ".$tutor_name."</td></tr>
						        <tr><td><b>Country :</b> ".$country_name."</td></tr>
						        <tr><td><b>City :</b> ".$city_name."</td></tr>
						        <tr><td><b>Subscription type :</b> ".$plan_type."</td></tr>
						        <tr><td><b>Valid Up To :</b> ".$start_date." to ".$expiry_date."</td></tr>
						        </table>
						    </p>";

					$options = new Options();
			        $options->set('isHtml5ParserEnabled', true);
			        $options->set('isRemoteEnabled', true);
			        
			        $dompdf = new Dompdf($options);

			        // HTML content for the PDF invoice
        			$html = '<head>
							    <meta charset="UTF-8">
							    <meta name="viewport" content="width=device-width, initial-scale=1.0">
							    <title>Invoice</title>
							    <style>
							        body {
							            font-family: Arial, sans-serif;
							            margin: 0;
							            padding: 0;
							            background-color: #f9f9f9;
							            color: #333;
							        }

							        .invoice-container {
							            width: 80%;
							            margin: 20px auto;
							            background: #fff;
							            padding: 20px;
							            border: 1px solid #ddd;
							            border-radius: 8px;
							            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
							        }

							        .invoice-header {
							            border-bottom: 2px solid #1e3799;
							            padding-bottom: 10px;
							            margin-bottom: 20px;
							        }

							        .invoice-header h1 {
							            color: #1e3799;
							        }

							        .invoice-header h3 {
							            margin: 0;
							            color: #f54291;
							        }

							        .invoice-details {
							            display: flex;
							            justify-content: space-between;
							            margin-bottom: 20px;
							        }

							        .invoice-details div {
							            width: 45%;
							        }

							        .invoice-details div p {
							            margin: 5px 0;
							        }

							        table {
							            width: 100%;
							            border-collapse: collapse;
							            margin-bottom: 20px;
							        }

							        table th, table td {
							            border: 1px solid #ddd;
							            padding: 10px;
							            text-align: left;
							        }

							        table th {
							            background-color: #f4f4f4;
							        }

							        .total {
							            text-align: right;
							            font-weight: bold;
							            color: #f54291;
							        }

							        .notes {
							            margin-top: 10px;
							            font-size: 0.9em;
							            color: #777;
							        }

							        .highlight {
							            color: #1e3799;
							        }

							        .text-right {
							            text-align: right;
							        }
							    </style>
							</head>
							<body>
							    <div class="invoice-container">
							        <div class="invoice-header">
							            <h1>M/S Homework Guru</h1>
							            <h3>Invoice</h3>
							            <p>Submitted on <span class="highlight">' . $start_date . '</span></p>
							        </div>

							        <div class="invoice-details">
							            <div>
							                <p><strong>Invoice for:</strong>'.$tutor_name.' - Tutor</p>
							                <p><strong>Country:</strong>'.$country_name.'</p>
							                <p><strong>State:</strong>'.$city_name.'</p>
							               
							            </div>
							         </div>
							           <div class="invoice-details">
							            <div>
							                <p><strong>Payable to:</strong>'.$tutor_name.'</p>
							                <p><strong>GSTIN/TRN:</strong>07AMQPA0722K2Z5</p>
							                <p><strong>Invoice #:</strong>'.$invoiceNumber.'</p>
							                <p><strong>Order Date:</strong>' . $start_date . '</p>
							            </div>
							         </div>
							   

							        <table>
							            <thead>
							                <tr>
							                    <th>Description</th>
							                    <th class="text-right">Total Price</th>
							                </tr>
							            </thead>
							            <tbody>
							                <tr>
							                    <td>Gold Subscription</td>
							                    <td class="text-right">296.00</td>
							                </tr>
							                <tr>
							                    <td>GST</td>
							                    <td class="text-right">54.00(18%)</td>
							                </tr>
							                <tr>
							                    <td colspan="1" class="text-right">Subtotal</td>
							                    <td class="text-right">350.00</td>
							                </tr>
							                <tr>
							                    <td colspan="1" class="text-right">Adjustments</td>
							                    <td class="text-right">0.00</td>
							                </tr>
							            </tbody>
							            <tfoot>
							                <tr>
							                    <td colspan="1" class="total">Total</td>
							                    <td class="total">350.00</td>
							                </tr>
							            </tfoot>
							        </table>

							        <p class="notes"><strong>Notes:</strong> Thank you for your subscription. If you have any questions, please contact support.</p>
							    </div>
							</body>';

					$dompdf->loadHtml($html);
			        $dompdf->setPaper('A4', 'portrait');
			        $dompdf->render();
			        
			        // Save the PDF file to a temporary location
			        $pdfPath = 'files/invoice.pdf'; // Update this path as per your file structure
			        file_put_contents($pdfPath, $dompdf->output());
			        
			        // Set up PHPMailer
			        $mail = new PHPMailer(true);
			        try {
			            // SMTP configuration
			            $mail->isSMTP();
			            $mail->Host = 'smtp.gmail.com';
			            $mail->SMTPAuth = true;
			            $mail->Username = 'writip@gmail.com'; // Your email
			            $mail->Password = 'Edunalysisw@15987'; // Your email password or app password
			            $mail->SMTPSecure = 'tls';
			            $mail->Port = 587;
			        
			            // Email headers
			            $mail->setFrom('writip@gmail.com', 'Homework Guru');
			            $mail->addAddress('support@homeworkguru.com'); // Recipient email
			        
			            // Email content
			            $mail->isHTML(true);
			            $mail->Subject = $subjects;
			            $mail->Body = $txts;
			        
			            // Attach the invoice PDF
			            $mail->addAttachment($pdfPath, 'Invoice.pdf');
			        
			            // Send the email
			            $mail->send();
			            echo "Message has been sent successfully!";
			        } catch (Exception $e) {
			            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
			        }
			        
			        // Optional: Delete the PDF after sending to save server space
			        if (file_exists($pdfPath)) {
			            unlink($pdfPath);
			        }// end
			    	$this->redirect('/tutors/dashboard?msg=1');
                    //header("Location : /tutors/dashboard?msg=1");
                    //ob_end_flush();
                    //exit;



		    		///Should be under this!

		    	}//End of if subscription created

			}
	    }

 		  /////////////////////////////////////////////
	     /////////////// END OF PAYU /////////////////
	    /////////////////////////////////////////////

        if(($_REQUEST['st']!="") && ($_REQUEST['tx']!="")){
            if(($_REQUEST['st']=="Completed") && ($_REQUEST['tx']!="")){
                if($_REQUEST['payment_status']=="Completed"){
                $paypal_payment_id = $_REQUEST['tx'];
                $check= $this->TutorSubscription->query("select * from tutor_subscriptions where method='Paypal' and payment_id='$paypal_payment_id'");
                if(count($check) == 0){
                $receipt = $this->Master->query("select receipts_no from masters where id=1");
                $receipt_no = $receipt[0]['masters']['receipts_no'];
                $paypal_order_id =$_REQUEST['item_number'];
                $tutor_id=$tutorProfile['Tutor']['id'];
                $email = $tutorProfile['Tutor']['email'];
                $price = $_REQUEST['amt'];
                $plan_type =  $_REQUEST['item_name'];
                $currency_type = $_REQUEST['cc'];
                $method = "Paypal";
                $start_date = date('Y-m-d');
                $interval = "+11 months";
                $expiry_date = date("Y-m-d", strtotime($start_date . $interval));
                $data['TutorSubscription']['created'] = date('Y-m-d H:i:s');
    	        $data['TutorSubscription']['receipt_no'] = $receipt_no;
    	        $data['TutorSubscription']['tutor_id'] = $tutor_id;
    	        $data['TutorSubscription']['subscription_plan'] = $plan_type;
    	        $data['TutorSubscription']['price'] = $price;
    	        $data['TutorSubscription']['start_date'] = $start_date;
    	        $data['TutorSubscription']['expiry_date'] = $expiry_date;
    	        $data['TutorSubscription']['payment_id'] = $paypal_payment_id;
    	        $data['TutorSubscription']['method'] = 'Paypal';
    	        $data['TutorSubscription']['email'] = $email;
    	        $data['TutorSubscription']['currency_type'] = $currency_type;
    	        $data['TutorSubscription']['order_id'] = $paypal_order_id;
    		    $add=$this->TutorSubscription->save($data);
        		    if($add){
        		      $receipt_new = $receipt_no + 1;   
        		      $this->Master->query("update masters set receipts_no = $receipt_new where id=1");
        		       $this->Tutor->query("update tutors set subscription = 1 where id=$tutor_id");
        		        $expiry_date = date('d-m-Y',strtotime($expiry_date));
    	   	     $start_date = date('d-m-Y',strtotime($start_date));
    	   	    $to=$email;
    			$from = "support@homeworkguru.com";
    			$subjectss = "Thank you for your Premium Subscription";
    			$txtss = "
                			<p>Dear Expert,
                            </p><p>Thank you for subscribing to our Premium Membership. . <b>Your subscription is active till ".$expiry_date.".</b>
                            </p><p>You can now have full access to the following features:\n
                            <table><tr><td><b>1)</b>Reply to all Tutoring Request</td></tr>
                            <tr><td><b>2)</b>Bid for Active Question</td></tr>
                            <tr><td><b>3)</b>Bid for Active Editing Requests
                            </td></tr>
                            <tr><td><b>4)</b>Contact Active Leads with verified Phone Number and Email Address
                            </td></tr>
                            <tr><td><b>5)</b>Apply for all Active Jobs
                            </td></tr>
                            </table>
                            </p><p>Thank you again for your subscription. Hope you help many students in coming months.</p><br/><p>*Homework Guru is a marketing platform and by subscribing to a paid subscription we don't guarantee you students or jobs. We will maximize your exposure to as many students possible. 
                            </p\n<p>Thanks </p><br/><p>Team, </p>\n<p>Homework Guru</p>
                        ";
                
    			$headers = "MIME-Version: 1.0" . "\r\n";
    			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    			$headers .= "From: ".$from;
    			mail($to,$subjectss,$txtss,$headers);
    
                // 	changes for tutor mail by vijay	
    
                $subject = "Homework Guru Gold Subscription Invoice";
                $txt = "
                <p>Hi ".$tutor_name.",</p>
                <p>We are pleased to inform that your Gold subscription is activated and is valid from ".$start_date." to ".$expiry_date.".</p>
                <p>Please check your email registered with Homework Guru for the same. You can click here to login as a tutor: 
                <a href='.$link.' style='text-align:center'>'.$link.'</a>.</p>
                <p>We have attached your invoice should you need it in the future.</p>
                <p>Thank you for shopping!</p>
                <p>Team,<br />Homework Guru</p>";
        
                $options = new Options();
                $options->set('isHtml5ParserEnabled', true);
                $options->set('isRemoteEnabled', true);
                
                $dompdf = new Dompdf($options);
            
                // HTML content for the PDF invoice
                $html = '
                        <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <title>Invoice</title>
                        <style>
                            body {
                                font-family: Arial, sans-serif;
                                margin: 0;
                                padding: 0;
                                background-color: #f9f9f9;
                                color: #333;
                            }
                    
                            .invoice-container {
                                width: 80%;
                                margin: 20px auto;
                                background: #fff;
                                padding: 20px;
                                border: 1px solid #ddd;
                                border-radius: 8px;
                                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                            }
                    
                            .invoice-header {
                                border-bottom: 2px solid #1e3799;
                                padding-bottom: 10px;
                                margin-bottom: 20px;
                            }
                    
                            .invoice-header h1 {
                                color: #1e3799;
                            }
                    
                            .invoice-header h3 {
                                margin: 0;
                                color: #f54291;
                            }
                    
                            .invoice-details {
                                display: flex;
                                justify-content: space-between;
                                margin-bottom: 20px;
                            }
                    
                            .invoice-details div {
                                width: 45%;
                            }
                    
                            .invoice-details div p {
                                margin: 5px 0;
                            }
                    
                            table {
                                width: 100%;
                                border-collapse: collapse;
                                margin-bottom: 20px;
                            }
                    
                            table th, table td {
                                border: 1px solid #ddd;
                                padding: 10px;
                                text-align: left;
                            }
                    
                            table th {
                                background-color: #f4f4f4;
                            }
                    
                            .total {
                                text-align: right;
                                font-weight: bold;
                                color: #f54291;
                            }
                    
                            .notes {
                                margin-top: 10px;
                                font-size: 0.9em;
                                color: #777;
                            }
                    
                            .highlight {
                                color: #1e3799;
                            }
                    
                            .text-right {
                                text-align: right;
                            }
                        </style>
                    </head>
                    <body>
                        <div class="invoice-container">
                            <div class="invoice-header">
                                <h1>M/S Homework Guru</h1>
                                <h3>Invoice</h3>
                                <p>Submitted on <span class="highlight">' . $start_date . '</span></p>
                            </div>
                    
                            <div class="invoice-details">
                                <div>
                                    <p><strong>Invoice for:</strong>'.$tutor_name.' - Tutor</p>
                                    <p><strong>Country:</strong>'.$country_name.'</p>
                                    <p><strong>State:</strong>'.$city_name.'</p>
                                   
                                </div>
                             </div>
                               <div class="invoice-details">
                                <div>
                                    <p><strong>Payable to:</strong>'.$tutor_name.'</p>
                                    <p><strong>GSTIN/TRN:</strong>07AMQPA0722K2Z5</p>
                                    <p><strong>Invoice #:</strong>'.$invoiceNumber.'</p>
                                    <p><strong>Order Date:</strong>' . $start_date . '</p>
                                </div>
                             </div>
                       
                    
                            <table>
                                <thead>
                                    <tr>
                                        <th>Description</th>
                                        <th class="text-right">Total Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Gold Subscription</td>
                                        <td class="text-right">350.00</td>
                                    </tr>
                                    <tr>
                                        <td>GST</td>
                                        <td class="text-right">63.00</td>
                                    </tr>
                                    <tr>
                                        <td colspan="1" class="text-right">Subtotal</td>
                                        <td class="text-right">413.00</td>
                                    </tr>
                                    <tr>
                                        <td colspan="1" class="text-right">Adjustments</td>
                                        <td class="text-right">0.00</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="1" class="total">Total</td>
                                        <td class="total">413.00</td>
                                    </tr>
                                </tfoot>
                            </table>
                    
                            <p class="notes"><strong>Notes:</strong> Thank you for your subscription. If you have any questions, please contact support.</p>
                        </div>
                    </body>
                ';
            
                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();
                
                // Save the PDF file to a temporary location
                $pdfPath = 'files/invoice.pdf'; // Update this path as per your file structure
                file_put_contents($pdfPath, $dompdf->output());
                
                // Set up PHPMailer
                $mail = new PHPMailer(true);
                try {
                    // SMTP configuration
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'writip@gmail.com'; // Your email
                    $mail->Password = 'Edunalysisw@15987'; // Your email password or app password
                    $mail->SMTPSecure = 'tls';
                    $mail->Port = 587;
                
                    // Email headers
                    $mail->setFrom('writip@gmail.com', 'Homework Guru');
                    $mail->addAddress($to); // Recipient email
                
                    // Email content
                    $mail->isHTML(true);
                    $mail->Subject = $subject;
                    $mail->Body = $txt;
                
                    // Attach the invoice PDF
                    $mail->addAttachment($pdfPath, 'Invoice.pdf');
                
                    // Send the email
                    $mail->send();
                    echo "Message has been sent successfully!";
                } catch (Exception $e) {
                    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                }
                
                // Optional: Delete the PDF after sending to save server space
                if (file_exists($pdfPath)) {
                    unlink($pdfPath);
                }
    
    
    			$to="support@homeworkguru.com";
    			$from = "support@homeworkguru.com";
    			$subject = "New tutor has bought a Premium Subscription";
        		$txt = "<p>Dear Admin,</p>
                            <p>
                            <table><tr><td><b>Tutor Name :</b> ".$tutor_name."</td></tr>
                            <tr><td><b>Country :</b> ".$country_name."</td></tr>
                            <tr><td><b>City :</b> ".$city_name."</td></tr>
                            <tr><td><b>Subscription type :</b> ".$plan_type."</td></tr>
                            <tr><td><b>Valid Up To :</b> ".$start_date." to ".$expiry_date."</td></tr>
                            </table>
                            </p>
                          <p>Team, </p>\n<p>Homework Guru</p>
                ";
    			$headers = "MIME-Version: 1.0" . "\r\n";
    			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    			$headers .= "From: ".$from;
    			mail($to,$subject,$txt,$headers);
    			
                // 	send invoice mail to admin by vijay
        
                $subjects = "New Tutor Homework Guru Gold Subscription Invoice";
                $txts = "<p>Dear Admin,
                </p>
                <p><table><tr><td><b>Tutor Name :</b> ".$tutor_name."</td></tr>
                <tr><td><b>Country :</b> ".$country_name."</td></tr>
                <tr><td><b>City :</b> ".$city_name."</td></tr>
                <tr><td><b>Subscription type :</b> ".$plan_type."</td></tr>
                <tr><td><b>Valid Up To :</b> ".$start_date." to ".$expiry_date."</td></tr>
                </table></p>";
        
                $options = new Options();
                $options->set('isHtml5ParserEnabled', true);
                $options->set('isRemoteEnabled', true);
                
                $dompdf = new Dompdf($options);
                
                // HTML content for the PDF invoice
                $html = '
                        <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <title>Invoice</title>
                        <style>
                            body {
                                font-family: Arial, sans-serif;
                                margin: 0;
                                padding: 0;
                                background-color: #f9f9f9;
                                color: #333;
                            }
                    
                            .invoice-container {
                                width: 80%;
                                margin: 20px auto;
                                background: #fff;
                                padding: 20px;
                                border: 1px solid #ddd;
                                border-radius: 8px;
                                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                            }
                    
                            .invoice-header {
                                border-bottom: 2px solid #1e3799;
                                padding-bottom: 10px;
                                margin-bottom: 20px;
                            }
                    
                            .invoice-header h1 {
                                color: #1e3799;
                            }
                    
                            .invoice-header h3 {
                                margin: 0;
                                color: #f54291;
                            }
                    
                            .invoice-details {
                                display: flex;
                                justify-content: space-between;
                                margin-bottom: 20px;
                            }
                    
                            .invoice-details div {
                                width: 45%;
                            }
                    
                            .invoice-details div p {
                                margin: 5px 0;
                            }
                    
                            table {
                                width: 100%;
                                border-collapse: collapse;
                                margin-bottom: 20px;
                            }
                    
                            table th, table td {
                                border: 1px solid #ddd;
                                padding: 10px;
                                text-align: left;
                            }
                    
                            table th {
                                background-color: #f4f4f4;
                            }
                    
                            .total {
                                text-align: right;
                                font-weight: bold;
                                color: #f54291;
                            }
                    
                            .notes {
                                margin-top: 10px;
                                font-size: 0.9em;
                                color: #777;
                            }
                    
                            .highlight {
                                color: #1e3799;
                            }
                    
                            .text-right {
                                text-align: right;
                            }
                        </style>
                    </head>
                    <body>
                        <div class="invoice-container">
                            <div class="invoice-header">
                                <h1>M/S Homework Guru</h1>
                                <h3>Invoice</h3>
                                <p>Submitted on <span class="highlight">' . $start_date . '</span></p>
                            </div>
                    
                            <div class="invoice-details">
                                <div>
                                    <p><strong>Invoice for:</strong>'.$tutor_name.' - Tutor</p>
                                    <p><strong>Country:</strong>'.$country_name.'</p>
                                    <p><strong>State:</strong>'.$city_name.'</p>
                                   
                                </div>
                             </div>
                               <div class="invoice-details">
                                <div>
                                    <p><strong>Payable to:</strong>'.$tutor_name.'</p>
                                    <p><strong>GSTIN/TRN:</strong>07AMQPA0722K2Z5</p>
                                    <p><strong>Invoice #:</strong>'.$invoiceNumber.'</p>
                                    <p><strong>Order Date:</strong>' . $start_date . '</p>
                                </div>
                             </div>
                       
                    
                            <table>
                                <thead>
                                    <tr>
                                        <th>Description</th>
                                        <th class="text-right">Total Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Gold Subscription</td>
                                        <td class="text-right">350.00</td>
                                    </tr>
                                    <tr>
                                        <td>GST</td>
                                        <td class="text-right">63.00</td>
                                    </tr>
                                    <tr>
                                        <td colspan="1" class="text-right">Subtotal</td>
                                        <td class="text-right">413.00</td>
                                    </tr>
                                    <tr>
                                        <td colspan="1" class="text-right">Adjustments</td>
                                        <td class="text-right">0.00</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="1" class="total">Total</td>
                                        <td class="total">413.00</td>
                                    </tr>
                                </tfoot>
                            </table>
                    
                            <p class="notes"><strong>Notes:</strong> Thank you for your subscription. If you have any questions, please contact support.</p>
                        </div>
                    </body>
    
                ';
            
                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();
                
                // Save the PDF file to a temporary location
                $pdfPath = 'files/invoice.pdf'; // Update this path as per your file structure
                file_put_contents($pdfPath, $dompdf->output());
                
                // Set up PHPMailer
                $mail = new PHPMailer(true);
                try {
                    // SMTP configuration
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'writip@gmail.com'; // Your email
                    $mail->Password = 'Edunalysisw@15987'; // Your email password or app password
                    $mail->SMTPSecure = 'tls';
                    $mail->Port = 587;
                
                    // Email headers
                    $mail->setFrom('writip@gmail.com', 'Homework Guru');
                    $mail->addAddress('support@homeworkguru.com'); // Recipient email
                
                    // Email content
                    $mail->isHTML(true);
                    $mail->Subject = $subjects;
                    $mail->Body = $txts;
                
                    // Attach the invoice PDF
                    $mail->addAttachment($pdfPath, 'Invoice.pdf');
                
                    // Send the email
                    $mail->send();
                    echo "Message has been sent successfully!";
                } catch (Exception $e) {
                    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                }
                
                // Optional: Delete the PDF after sending to save server space
                if (file_exists($pdfPath)) {
                    unlink($pdfPath);
                }
                // end
        	    $this->redirect('/tutors/dashboard?msg=1');
    
    		            }
                    }
                }else{
                    $this->redirect('/tutors/dashboard?msg=2');
    
                }
            }
            }
            //RazorPay Code end//
    
            //RazorPay Code start//
        	if($this->data){
                $razorPayId = $_POST['razorpay_payment_id'];
                $ch = curl_init('https://api.razorpay.com/v1/payments/'.$razorPayId.'');
        		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        		curl_setopt($ch, CURLOPT_USERPWD, "rzp_live_SDkY0IjREQxw7S:NN00R5PfgjBaLkgCS0YIRrZX"); // Input your Razorpay Key Id and Secret Id here
        		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        		$response = json_decode(curl_exec($ch));
        		$response->status; // authorized
                if($response->status == 'authorized') {
                    $razorpay_order_id = $this->data['product_id'];
                    $razorpay_payment_id = $response->id;
                    $email = $this->data['useremail'];
                    $price = ($this->data['totalAmount']/100);
                    $tutor_id = $this->data['tutor_id'];
                    $receipt_no = $this->data['receipt_no'];
                    $plan_type = $this->data['plan_type'];
                    $currency_type = $this->data['currency_type'];
                    $method = "Razorpay";
                    $start_date = date('Y-m-d');
                    $interval = "+11 months";
                    $expiry_date = date("Y-m-d", strtotime($start_date . $interval));
                    $data['TutorSubscription']['created'] = date('Y-m-d H:i:s');
        	        $data['TutorSubscription']['receipt_no'] = $receipt_no;
        	        $data['TutorSubscription']['tutor_id'] = $tutor_id;
        	        $data['TutorSubscription']['subscription_plan'] = $plan_type;
        	        $data['TutorSubscription']['price'] = $price;
        	        $data['TutorSubscription']['start_date'] = $start_date;
        	        $data['TutorSubscription']['expiry_date'] = $expiry_date;
        	        $data['TutorSubscription']['payment_id'] = $razorpay_payment_id;
        	        $data['TutorSubscription']['method'] = 'Razorpay';
        	        $data['TutorSubscription']['email'] = $email;
        	        $data['TutorSubscription']['currency_type'] = $currency_type;
        	        $data['TutorSubscription']['order_id'] = $razorpay_order_id;
        		    $add=$this->TutorSubscription->save($data);
        		    if($add){
                        $receipt_new = $receipt_no + 1;   
                        $this->Master->query("update masters set receipts_no = $receipt_new where id=1");
                        $this->Tutor->query("update tutors set subscription = 1 where id=$tutor_id");
                        $expiry_date = date('d-m-Y',strtotime($expiry_date));
                        $start_date = date('d-m-Y',strtotime($start_date));
                        $to=$email;
                        $from = "support@homeworkguru.com";
                        $subjectt = "Thank you for your Premium Subscription";
                        $txtt = "
                            <p>Dear Expert,
                            </p><p>Thank you for subscribing to our Premium Membership. . <b>Your subscription is active till ".$expiry_date.".</b>
                            </p><p>You can now have full access to the following features:\n
                            <table><tr><td><b>1)</b>Reply to all Tutoring Request</td></tr>
                            <tr><td><b>2)</b>Bid for Active Question</td></tr>
                            <tr><td><b>3)</b>Bid for Active Editing Requests
                            </td></tr>
                            <tr><td><b>4)</b>Contact Active Leads with verified Phone Number and Email Address
                            </td></tr>
                            <tr><td><b>5)</b>Apply for all Active Jobs
                            </td></tr>
                            </table>
                            </p><p>Thank you again for your subscription. Hope you help many students in coming months.</p><br/><p>*Homework Guru is a marketing platform and by subscribing to a paid subscription we don't guarantee you students or jobs. We will maximize your exposure to as many students possible. 
                            </p\n<p>Thanks </p><br/><p>Team, </p>\n<p>Homework Guru</p>
                        ";
            			$headers = "MIME-Version: 1.0" . "\r\n";
            			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            			$headers .= "From: ".$from;
            			mail($to,$subjectt,$txtt,$headers);
        			
        			
        			
                        // 	send mail tutor razorpay
                        $subject = "Homework Guru Gold Subscription Invoice";
                        $txt = "
                        <p>Hi ".$tutor_name.",</p>
                        <p>We are pleased to inform that your Gold subscription is activated and is valid from ".$start_date." to ".$expiry_date.".</p>
                        <p>Please check your email registered with Homework Guru for the same. You can click here to login as a tutor: 
                        <a href='.$link.' style='text-align:center'>'.$link.'</a>.</p>
                        <p>We have attached your invoice should you need it in the future.</p>
                        <p>Thank you for shopping!</p>
                        <p>Team,<br />Homework Guru</p>";
                
                        $options = new Options();
                        $options->set('isHtml5ParserEnabled', true);
                        $options->set('isRemoteEnabled', true);
                        
                        $dompdf = new Dompdf($options);
                
                        // HTML content for the PDF invoice
                        $html = '
                            <head>
                            <meta charset="UTF-8">
                            <meta name="viewport" content="width=device-width, initial-scale=1.0">
                            <title>Invoice</title>
                            <style>
                                body {
                                    font-family: Arial, sans-serif;
                                    margin: 0;
                                    padding: 0;
                                    background-color: #f9f9f9;
                                    color: #333;
                                }
                        
                                .invoice-container {
                                    width: 80%;
                                    margin: 20px auto;
                                    background: #fff;
                                    padding: 20px;
                                    border: 1px solid #ddd;
                                    border-radius: 8px;
                                    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                                }
                        
                                .invoice-header {
                                    border-bottom: 2px solid #1e3799;
                                    padding-bottom: 10px;
                                    margin-bottom: 20px;
                                }
                        
                                .invoice-header h1 {
                                    color: #1e3799;
                                }
                        
                                .invoice-header h3 {
                                    margin: 0;
                                    color: #f54291;
                                }
                        
                                .invoice-details {
                                    display: flex;
                                    justify-content: space-between;
                                    margin-bottom: 20px;
                                }
                        
                                .invoice-details div {
                                    width: 45%;
                                }
                        
                                .invoice-details div p {
                                    margin: 5px 0;
                                }
                        
                                table {
                                    width: 100%;
                                    border-collapse: collapse;
                                    margin-bottom: 20px;
                                }
                        
                                table th, table td {
                                    border: 1px solid #ddd;
                                    padding: 10px;
                                    text-align: left;
                                }
                        
                                table th {
                                    background-color: #f4f4f4;
                                }
                        
                                .total {
                                    text-align: right;
                                    font-weight: bold;
                                    color: #f54291;
                                }
                        
                                .notes {
                                    margin-top: 10px;
                                    font-size: 0.9em;
                                    color: #777;
                                }
                        
                                .highlight {
                                    color: #1e3799;
                                }
                        
                                .text-right {
                                    text-align: right;
                                }
                            </style>
                        </head>
                        <body>
                            <div class="invoice-container">
                                <div class="invoice-header">
                                    <h1>M/S Homework Guru</h1>
                                    <h3>Invoice</h3>
                                    <p>Submitted on <span class="highlight">' . $start_date . '</span></p>
                                </div>
                        
                                <div class="invoice-details">
                                    <div>
                                        <p><strong>Invoice for:</strong>'.$tutor_name.' - Tutor</p>
                                        <p><strong>Country:</strong>'.$country_name.'</p>
                                        <p><strong>State:</strong>'.$city_name.'</p>
                                       
                                    </div>
                                 </div>
                                   <div class="invoice-details">
                                    <div>
                                        <p><strong>Payable to:</strong>'.$tutor_name.'</p>
                                        <p><strong>GSTIN/TRN:</strong>07AMQPA0722K2Z5</p>
                                        <p><strong>Invoice #:</strong>'.$invoiceNumber.'</p>
                                        <p><strong>Order Date:</strong>' . $start_date . '</p>
                                    </div>
                                 </div>
                           
                        
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Description</th>
                                            <th class="text-right">Total Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Gold Subscription</td>
                                            <td class="text-right">350.00</td>
                                        </tr>
                                        <tr>
                                            <td>GST</td>
                                            <td class="text-right">63.00</td>
                                        </tr>
                                        <tr>
                                            <td colspan="1" class="text-right">Subtotal</td>
                                            <td class="text-right">413.00</td>
                                        </tr>
                                        <tr>
                                            <td colspan="1" class="text-right">Adjustments</td>
                                            <td class="text-right">0.00</td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="1" class="total">Total</td>
                                            <td class="total">413.00</td>
                                        </tr>
                                    </tfoot>
                                </table>
                        
                                <p class="notes"><strong>Notes:</strong> Thank you for your subscription. If you have any questions, please contact support.</p>
                            </div>
                        </body>
                
                        ';
                
                        $dompdf->loadHtml($html);
                        $dompdf->setPaper('A4', 'portrait');
                        $dompdf->render();
                        
                        // Save the PDF file to a temporary location
                        $pdfPath = 'files/invoice.pdf'; // Update this path as per your file structure
                        file_put_contents($pdfPath, $dompdf->output());
                
                        // Set up PHPMailer
                        $mail = new PHPMailer(true);
                        try {
                            // SMTP configuration
                            $mail->isSMTP();
                            $mail->Host = 'smtp.gmail.com';
                            $mail->SMTPAuth = true;
                            $mail->Username = 'writip@gmail.com'; // Your email
                            $mail->Password = 'Edunalysisw@15987'; // Your email password or app password
                            $mail->SMTPSecure = 'tls';
                            $mail->Port = 587;
                        
                            // Email headers
                            $mail->setFrom('writip@gmail.com', 'Homework Guru');
                            $mail->addAddress($to); // Recipient email
                        
                            // Email content
                            $mail->isHTML(true);
                            $mail->Subject = $subject;
                            $mail->Body = $txt;
                        
                            // Attach the invoice PDF
                            $mail->addAttachment($pdfPath, 'Invoice.pdf');
                        
                            // Send the email
                            $mail->send();
                            echo "Message has been sent successfully!";
                        } catch (Exception $e) {
                            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                        }
                        
                        // Optional: Delete the PDF after sending to save server space
                        if (file_exists($pdfPath)) {
                            unlink($pdfPath);
                        }
        
                        // end
        		 $subjects = "New Tutor Homework Guru Gold Subscription Invoice";
                $txts = "<p>Dear Admin,
                </p>
                <p><table><tr><td><b>Tutor Name :</b> ".$tutor_name."</td></tr>
                <tr><td><b>Country :</b> ".$country_name."</td></tr>
                <tr><td><b>City :</b> ".$city_name."</td></tr>
                <tr><td><b>Subscription type :</b> ".$plan_type."</td></tr>
                <tr><td><b>Valid Up To :</b> ".$start_date." to ".$expiry_date."</td></tr>
                </table></p>";
        
                $options = new Options();
                $options->set('isHtml5ParserEnabled', true);
                $options->set('isRemoteEnabled', true);
                
                $dompdf = new Dompdf($options);
                
                // HTML content for the PDF invoice
                $html = '
             <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Invoice</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    margin: 0;
                    padding: 0;
                    background-color: #f9f9f9;
                    color: #333;
                }
        
                .invoice-container {
                    width: 80%;
                    margin: 20px auto;
                    background: #fff;
                    padding: 20px;
                    border: 1px solid #ddd;
                    border-radius: 8px;
                    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                }
        
                .invoice-header {
                    border-bottom: 2px solid #1e3799;
                    padding-bottom: 10px;
                    margin-bottom: 20px;
                }
        
                .invoice-header h1 {
                    color: #1e3799;
                }
        
                .invoice-header h3 {
                    margin: 0;
                    color: #f54291;
                }
        
                .invoice-details {
                    display: flex;
                    justify-content: space-between;
                    margin-bottom: 20px;
                }
        
                .invoice-details div {
                    width: 45%;
                }
        
                .invoice-details div p {
                    margin: 5px 0;
                }
        
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 20px;
                }
        
                table th, table td {
                    border: 1px solid #ddd;
                    padding: 10px;
                    text-align: left;
                }
        
                table th {
                    background-color: #f4f4f4;
                }
        
                .total {
                    text-align: right;
                    font-weight: bold;
                    color: #f54291;
                }
        
                .notes {
                    margin-top: 10px;
                    font-size: 0.9em;
                    color: #777;
                }
        
                .highlight {
                    color: #1e3799;
                }
        
                .text-right {
                    text-align: right;
                }
            </style>
        </head>
        <body>
            <div class="invoice-container">
                <div class="invoice-header">
                    <h1>M/S Homework Guru</h1>
                    <h3>Invoice</h3>
                    <p>Submitted on <span class="highlight">' . $start_date . '</span></p>
                </div>
        
                <div class="invoice-details">
                    <div>
                        <p><strong>Invoice for:</strong>'.$tutor_name.' - Tutor</p>
                        <p><strong>Country:</strong>'.$country_name.'</p>
                        <p><strong>State:</strong>'.$city_name.'</p>
                       
                    </div>
                 </div>
                   <div class="invoice-details">
                    <div>
                        <p><strong>Payable to:</strong>'.$tutor_name.'</p>
                        <p><strong>GSTIN/TRN:</strong>07AMQPA0722K2Z5</p>
                        <p><strong>Invoice #:</strong>'.$invoiceNumber.'</p>
                        <p><strong>Order Date:</strong>' . $start_date . '</p>
                    </div>
                 </div>
           
        
                <table>
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th class="text-right">Total Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Gold Subscription</td>
                            <td class="text-right">350.00</td>
                        </tr>
                        <tr>
                            <td>GST</td>
                            <td class="text-right">63.00</td>
                        </tr>
                        <tr>
                            <td colspan="1" class="text-right">Subtotal</td>
                            <td class="text-right">413.00</td>
                        </tr>
                        <tr>
                            <td colspan="1" class="text-right">Adjustments</td>
                            <td class="text-right">0.00</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="1" class="total">Total</td>
                            <td class="total">413.00</td>
                        </tr>
                    </tfoot>
                </table>
        
                <p class="notes"><strong>Notes:</strong> Thank you for your subscription. If you have any questions, please contact support.</p>
            </div>
        </body>
        
                ';
                
                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();
                
                // Save the PDF file to a temporary location
                $pdfPath = 'files/invoice.pdf'; // Update this path as per your file structure
                file_put_contents($pdfPath, $dompdf->output());
                
                // Set up PHPMailer
                $mail = new PHPMailer(true);
                try {
                    // SMTP configuration
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'writip@gmail.com'; // Your email
                    $mail->Password = 'Edunalysisw@15987'; // Your email password or app password
                    $mail->SMTPSecure = 'tls';
                    $mail->Port = 587;
                
                    // Email headers
                    $mail->setFrom('writip@gmail.com', 'Homework Guru');
                    $mail->addAddress('support@homeworkguru.com'); // Recipient email
                
                    // Email content
                    $mail->isHTML(true);
                    $mail->Subject = $subjects;
                    $mail->Body = $txts;
                
                    // Attach the invoice PDF
                    $mail->addAttachment($pdfPath, 'Invoice.pdf');
                
                    // Send the email
                    $mail->send();
                    echo "Message has been sent successfully!";
                } catch (Exception $e) {
                    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                }
                
                // Optional: Delete the PDF after sending to save server space
                if (file_exists($pdfPath)) {
                    unlink($pdfPath);
                }
        
        	
        			$to="support@homeworkguru.com";
        			$from = "support@homeworkguru.com";
        			$subject = "New tutor has bought a Premium Subscription";
            			$txt = "<p>Dear Admin,
            </p>
            <p>
            <table><tr><td><b>Tutor Name :</b> ".$tutor_name."</td></tr>
            <tr><td><b>Country :</b> ".$country_name."</td></tr>
            <tr><td><b>City :</b> ".$city_name."</td></tr>
            <tr><td><b>Subscription type :</b> ".$plan_type."</td></tr>
            <tr><td><b>Valid Up To :</b> ".$start_date." to ".$expiry_date."</td></tr>
            </table>
            </p>
          <p>Team, </p>\n<p>Homework Guru</p>";
        			$headers = "MIME-Version: 1.0" . "\r\n";
        			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        			$headers .= "From: ".$from;
        			mail($to,$subject,$txt,$headers);
        			echo 1;//exit;
        			header("Location : /tutors/dashboard?msg=1");
                    ob_end_flush();
                    exit;  
        		   }
                } else {
                    echo 2; //exit;
                    header("Location : /tutors/dashboard?msg=2");
                    ob_end_flush();
                    exit;  
                }
     	}
     	        //RazorPay Code end//
 }//End of mysubscription Two
	 
	 
	 public function mysubscriptionone(){ //it was old
	   	$this->layout ='tutors';
	   	$this->loadModel('TutorSubscription');
        $this->loadModel('Master');
         $this->loadModel('Country');
          $this->loadModel('City');
                //Paypal Code start//
	    Configure::write('debug', 0);
        $tutorProfile = $this->Session->read('User');
		if(!isset($tutorProfile['Tutor']) || empty($tutorProfile['Tutor'])){
			$this->redirect('myAccount');
		}
		$tutor_name = $tutorProfile['Tutor']['name'];
	    $tutor_country_id = $tutorProfile['Tutor']['country'];
	    $tutor_city_id = $tutorProfile['Tutor']['city'];
        $search_country=$this->Country->query("select country_name from countries  where country_id=$tutor_country_id");
	    $country_name = $search_country[0]['countries']['country_name'];
	    $search_city=$this->City->query("select city from cities  where id=$tutor_city_id");
        $city_name = $search_city[0]['cities']['city'];
        $link	= "https://homeworkguru.com/tutors/login";
        if(($_REQUEST['st']!="") && ($_REQUEST['tx']!="")){
        if(($_REQUEST['st']=="Completed") && ($_REQUEST['tx']!="")){
            if($_REQUEST['payment_status']=="Completed"){
            $paypal_payment_id = $_REQUEST['tx'];
            $check= $this->TutorSubscription->query("select * from tutor_subscriptions where method='Paypal' and payment_id='$paypal_payment_id'");
            if(count($check) == 0){
            $receipt = $this->Master->query("select receipts_no from masters where id=1");
            $receipt_no = $receipt[0]['masters']['receipts_no'];
            $paypal_order_id =$_REQUEST['item_number'];
            $tutor_id=$tutorProfile['Tutor']['id'];
            $email = $tutorProfile['Tutor']['email'];
            $price = $_REQUEST['amt'];
            $plan_type =  $_REQUEST['item_name'];
            $currency_type = $_REQUEST['cc'];
            $method = "Paypal";
            $start_date = date('Y-m-d');
            $interval = "+11 months";
            $expiry_date = date("Y-m-d", strtotime($start_date . $interval));
            $data['TutorSubscription']['created'] = date('Y-m-d H:i:s');
	        $data['TutorSubscription']['receipt_no'] = $receipt_no;
	        $data['TutorSubscription']['tutor_id'] = $tutor_id;
	        $data['TutorSubscription']['subscription_plan'] = $plan_type;
	        $data['TutorSubscription']['price'] = $price;
	        $data['TutorSubscription']['start_date'] = $start_date;
	        $data['TutorSubscription']['expiry_date'] = $expiry_date;
	        $data['TutorSubscription']['payment_id'] = $paypal_payment_id;
	        $data['TutorSubscription']['method'] = 'Paypal';
	        $data['TutorSubscription']['email'] = $email;
	        $data['TutorSubscription']['currency_type'] = $currency_type;
	        $data['TutorSubscription']['order_id'] = $paypal_order_id;
		    $add=$this->TutorSubscription->save($data);
    		    if($add){
    		      $receipt_new = $receipt_no + 1;   
    		      $this->Master->query("update masters set receipts_no = $receipt_new where id=1");
    		       $this->Tutor->query("update tutors set subscription = 1 where id=$tutor_id");
    		        $expiry_date = date('d-m-Y',strtotime($expiry_date));
	   	     $start_date = date('d-m-Y',strtotime($start_date));
	   	    $to=$email;
			$from = "support@homeworkguru.com";
			

			
			$subjectss = "Thank you for your Premium Subscription";
			$txtss = "<p>Dear Expert,
            </p><p>Thank you for subscribing to our Premium Membership. . <b>Your subscription is active till ".$expiry_date.".</b>
            </p><p>You can now have full access to the following features:\n
            <table><tr><td><b>1)</b>Reply to all Tutoring Request</td></tr>
            <tr><td><b>2)</b>Bid for Active Question</td></tr>
            <tr><td><b>3)</b>Bid for Active Editing Requests
            </td></tr>
            <tr><td><b>4)</b>Contact Active Leads with verified Phone Number and Email Address
            </td></tr>
            <tr><td><b>5)</b>Apply for all Active Jobs
            </td></tr>
            </table>
            </p><p>Thank you again for your subscription. Hope you help many students in coming months.</p><br/><p>*Homework Guru is a marketing platform and by subscribing to a paid subscription we don't guarantee you students or jobs. We will maximize your exposure to as many students possible. 
            </p\n<p>Thanks </p><br/><p>Team, </p>\n<p>Homework Guru</p>";
            
			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
			$headers .= "From: ".$from;
			mail($to,$subjectss,$txtss,$headers);

            // 		changes for tutor mail by vijay	

        $subject = "Homework Guru Gold Subscription Invoice";
        $txt = "
        <p>Hi ".$tutor_name.",</p>
        <p>We are pleased to inform that your Gold subscription is activated and is valid from ".$start_date." to ".$expiry_date.".</p>
        <p>Please check your email registered with Homework Guru for the same. You can click here to login as a tutor: 
        <a href='.$link.' style='text-align:center'>'.$link.'</a>.</p>
        <p>We have attached your invoice should you need it in the future.</p>
        <p>Thank you for shopping!</p>
        <p>Team,<br />Homework Guru</p>";

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        
        // HTML content for the PDF invoice
        $html = '
     <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
            color: #333;
        }

        .invoice-container {
            width: 80%;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .invoice-header {
            border-bottom: 2px solid #1e3799;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .invoice-header h1 {
            color: #1e3799;
        }

        .invoice-header h3 {
            margin: 0;
            color: #f54291;
        }

        .invoice-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .invoice-details div {
            width: 45%;
        }

        .invoice-details div p {
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        table th {
            background-color: #f4f4f4;
        }

        .total {
            text-align: right;
            font-weight: bold;
            color: #f54291;
        }

        .notes {
            margin-top: 10px;
            font-size: 0.9em;
            color: #777;
        }

        .highlight {
            color: #1e3799;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <h1>M/S Homework Guru</h1>
            <h3>Invoice</h3>
            <p>Submitted on <span class="highlight">' . $start_date . '</span></p>
        </div>

        <div class="invoice-details">
            <div>
                <p><strong>Invoice for:</strong>'.$tutor_name.' - Tutor</p>
                <p><strong>Country:</strong>'.$country_name.'</p>
                <p><strong>State:</strong>'.$city_name.'</p>
               
            </div>
         </div>
           <div class="invoice-details">
            <div>
                <p><strong>Payable to:</strong>'.$tutor_name.'</p>
                <p><strong>GSTIN/TRN:</strong>07AMQPA0722K2Z5</p>
                <p><strong>Invoice #:</strong>'.$paypal_order_id.'</p>
                <p><strong>Order Date:</strong>' . $start_date . '</p>
            </div>
         </div>
   

        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Total Price</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Gold Subscription</td>
                    <td class="text-right">350.00</td>
                </tr>
                <tr>
                    <td>GST</td>
                    <td class="text-right">63.00</td>
                </tr>
                <tr>
                    <td colspan="1" class="text-right">Subtotal</td>
                    <td class="text-right">413.00</td>
                </tr>
                <tr>
                    <td colspan="1" class="text-right">Adjustments</td>
                    <td class="text-right">0.00</td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="1" class="total">Total</td>
                    <td class="total">413.00</td>
                </tr>
            </tfoot>
        </table>

        <p class="notes"><strong>Notes:</strong> Thank you for your subscription. If you have any questions, please contact support.</p>
    </div>
</body>

        ';
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        // Save the PDF file to a temporary location
        $pdfPath = 'files/invoice.pdf'; // Update this path as per your file structure
        file_put_contents($pdfPath, $dompdf->output());
        
        // Set up PHPMailer
        $mail = new PHPMailer(true);
        try {
            // SMTP configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'writip@gmail.com'; // Your email
            $mail->Password = 'Edunalysisw@15987'; // Your email password or app password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
        
            // Email headers
            $mail->setFrom('writip@gmail.com', 'Homework Guru');
            $mail->addAddress($to); // Recipient email
        
            // Email content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $txt;
        
            // Attach the invoice PDF
            $mail->addAttachment($pdfPath, 'Invoice.pdf');
        
            // Send the email
            $mail->send();
            echo "Message has been sent successfully!";
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
        
        // Optional: Delete the PDF after sending to save server space
        if (file_exists($pdfPath)) {
            unlink($pdfPath);
        }


			
			
			
			$to="support@homeworkguru.com";
			$from = "support@homeworkguru.com";
			$subject = "New tutor has bought a Premium Subscription";
    			$txt = "<p>Dear Admin,
    </p>
    <p>
    <table><tr><td><b>Tutor Name :</b> ".$tutor_name."</td></tr>
    <tr><td><b>Country :</b> ".$country_name."</td></tr>
    <tr><td><b>City :</b> ".$city_name."</td></tr>
    <tr><td><b>Subscription type :</b> ".$plan_type."</td></tr>
    <tr><td><b>Valid Up To :</b> ".$start_date." to ".$expiry_date."</td></tr>
    </table>
    </p>
  <p>Team, </p>\n<p>Homework Guru</p>";
			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
			$headers .= "From: ".$from;
			mail($to,$subject,$txt,$headers);
			
// 			send invoice mail to admin by vijay

         $subjects = "New Tutor Homework Guru Gold Subscription Invoice";
        $txts = "<p>Dear Admin,
        </p>
        <p><table><tr><td><b>Tutor Name :</b> ".$tutor_name."</td></tr>
        <tr><td><b>Country :</b> ".$country_name."</td></tr>
        <tr><td><b>City :</b> ".$city_name."</td></tr>
        <tr><td><b>Subscription type :</b> ".$plan_type."</td></tr>
        <tr><td><b>Valid Up To :</b> ".$start_date." to ".$expiry_date."</td></tr>
        </table></p>";

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        
        // HTML content for the PDF invoice
        $html = '
     <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
            color: #333;
        }

        .invoice-container {
            width: 80%;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .invoice-header {
            border-bottom: 2px solid #1e3799;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .invoice-header h1 {
            color: #1e3799;
        }

        .invoice-header h3 {
            margin: 0;
            color: #f54291;
        }

        .invoice-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .invoice-details div {
            width: 45%;
        }

        .invoice-details div p {
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        table th {
            background-color: #f4f4f4;
        }

        .total {
            text-align: right;
            font-weight: bold;
            color: #f54291;
        }

        .notes {
            margin-top: 10px;
            font-size: 0.9em;
            color: #777;
        }

        .highlight {
            color: #1e3799;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <h1>M/S Homework Guru</h1>
            <h3>Invoice</h3>
            <p>Submitted on <span class="highlight">' . $start_date . '</span></p>
        </div>

        <div class="invoice-details">
            <div>
                <p><strong>Invoice for:</strong>'.$tutor_name.' - Tutor</p>
                <p><strong>Country:</strong>'.$country_name.'</p>
                <p><strong>State:</strong>'.$city_name.'</p>
               
            </div>
         </div>
           <div class="invoice-details">
            <div>
                <p><strong>Payable to:</strong>'.$tutor_name.'</p>
                <p><strong>GSTIN/TRN:</strong>07AMQPA0722K2Z5</p>
                <p><strong>Invoice #:</strong>'.$paypal_order_id.'</p>
                <p><strong>Order Date:</strong>' . $start_date . '</p>
            </div>
         </div>
   

        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Total Price</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Gold Subscription</td>
                    <td class="text-right">350.00</td>
                </tr>
                <tr>
                    <td>GST</td>
                    <td class="text-right">63.00</td>
                </tr>
                <tr>
                    <td colspan="1" class="text-right">Subtotal</td>
                    <td class="text-right">413.00</td>
                </tr>
                <tr>
                    <td colspan="1" class="text-right">Adjustments</td>
                    <td class="text-right">0.00</td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="1" class="total">Total</td>
                    <td class="total">413.00</td>
                </tr>
            </tfoot>
        </table>

        <p class="notes"><strong>Notes:</strong> Thank you for your subscription. If you have any questions, please contact support.</p>
    </div>
</body>

        ';
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        // Save the PDF file to a temporary location
        $pdfPath = 'files/invoice.pdf'; // Update this path as per your file structure
        file_put_contents($pdfPath, $dompdf->output());
        
        // Set up PHPMailer
        $mail = new PHPMailer(true);
        try {
            // SMTP configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'writip@gmail.com'; // Your email
            $mail->Password = 'Edunalysisw@15987'; // Your email password or app password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
        
            // Email headers
            $mail->setFrom('writip@gmail.com', 'Homework Guru');
            $mail->addAddress('support@homeworkguru.com'); // Recipient email
        
            // Email content
            $mail->isHTML(true);
            $mail->Subject = $subjects;
            $mail->Body = $txts;
        
            // Attach the invoice PDF
            $mail->addAttachment($pdfPath, 'Invoice.pdf');
        
            // Send the email
            $mail->send();
            echo "Message has been sent successfully!";
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
        
        // Optional: Delete the PDF after sending to save server space
        if (file_exists($pdfPath)) {
            unlink($pdfPath);
        }


// end
    	$this->redirect('/tutors/dashboard?msg=1');

		            }
                }
            }else{
           $this->redirect('/tutors/dashboard?msg=2');
            }
        }
        }
        //RazorPay Code end//

        //RazorPay Code start//
    	if($this->data){
        $razorPayId = $_POST['razorpay_payment_id'];
        $ch = curl_init('https://api.razorpay.com/v1/payments/'.$razorPayId.'');
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
		curl_setopt($ch, CURLOPT_USERPWD, "rzp_live_SDkY0IjREQxw7S:NN00R5PfgjBaLkgCS0YIRrZX"); // Input your Razorpay Key Id and Secret Id here
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		$response = json_decode(curl_exec($ch));
		$response->status; // authorized
      if($response->status == 'authorized')
        {
            
            $razorpay_order_id = $this->data['product_id'];
            $razorpay_payment_id = $response->id;
            $email = $this->data['useremail'];
            $price = ($this->data['totalAmount']/100);
            $tutor_id = $this->data['tutor_id'];
            $receipt_no = $this->data['receipt_no'];
            $plan_type = $this->data['plan_type'];
            $currency_type = $this->data['currency_type'];
            $method = "Razorpay";
            $start_date = date('Y-m-d');
            $interval = "+11 months";
            $expiry_date = date("Y-m-d", strtotime($start_date . $interval));
            $data['TutorSubscription']['created'] = date('Y-m-d H:i:s');
	        $data['TutorSubscription']['receipt_no'] = $receipt_no;
	        $data['TutorSubscription']['tutor_id'] = $tutor_id;
	        $data['TutorSubscription']['subscription_plan'] = $plan_type;
	        $data['TutorSubscription']['price'] = $price;
	        $data['TutorSubscription']['start_date'] = $start_date;
	        $data['TutorSubscription']['expiry_date'] = $expiry_date;
	        $data['TutorSubscription']['payment_id'] = $razorpay_payment_id;
	        $data['TutorSubscription']['method'] = 'Razorpay';
	        $data['TutorSubscription']['email'] = $email;
	        $data['TutorSubscription']['currency_type'] = $currency_type;
	        $data['TutorSubscription']['order_id'] = $razorpay_order_id;
		    $add=$this->TutorSubscription->save($data);
		    if($add){
		      $receipt_new = $receipt_no + 1;   
		      $this->Master->query("update masters set receipts_no = $receipt_new where id=1");
		       $this->Tutor->query("update tutors set subscription = 1 where id=$tutor_id");
	   	    $expiry_date = date('d-m-Y',strtotime($expiry_date));
	   	     $start_date = date('d-m-Y',strtotime($start_date));
	   	    $to=$email;
			$from = "support@homeworkguru.com";
			$subjectt = "Thank you for your Premium Subscription";
			$txtt = "<p>Dear Expert,
            </p><p>Thank you for subscribing to our Premium Membership. . <b>Your subscription is active till ".$expiry_date.".</b>
            </p><p>You can now have full access to the following features:\n
            <table><tr><td><b>1)</b>Reply to all Tutoring Request</td></tr>
            <tr><td><b>2)</b>Bid for Active Question</td></tr>
            <tr><td><b>3)</b>Bid for Active Editing Requests
            </td></tr>
            <tr><td><b>4)</b>Contact Active Leads with verified Phone Number and Email Address
            </td></tr>
            <tr><td><b>5)</b>Apply for all Active Jobs
            </td></tr>
            </table>
            </p><p>Thank you again for your subscription. Hope you help many students in coming months.</p><br/><p>*Homework Guru is a marketing platform and by subscribing to a paid subscription we don't guarantee you students or jobs. We will maximize your exposure to as many students possible. 
            </p\n<p>Thanks </p><br/><p>Team, </p>\n<p>Homework Guru</p>";
			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
			$headers .= "From: ".$from;
			mail($to,$subjectt,$txtt,$headers);
			
			
			
// 			send mail tutor razorpay
        $subject = "Homework Guru Gold Subscription Invoice";
        $txt = "
        <p>Hi ".$tutor_name.",</p>
        <p>We are pleased to inform that your Gold subscription is activated and is valid from ".$start_date." to ".$expiry_date.".</p>
        <p>Please check your email registered with Homework Guru for the same. You can click here to login as a tutor: 
        <a href='.$link.' style='text-align:center'>'.$link.'</a>.</p>
        <p>We have attached your invoice should you need it in the future.</p>
        <p>Thank you for shopping!</p>
        <p>Team,<br />Homework Guru</p>";

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        
        // HTML content for the PDF invoice
        $html = '
     <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
            color: #333;
        }

        .invoice-container {
            width: 80%;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .invoice-header {
            border-bottom: 2px solid #1e3799;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .invoice-header h1 {
            color: #1e3799;
        }

        .invoice-header h3 {
            margin: 0;
            color: #f54291;
        }

        .invoice-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .invoice-details div {
            width: 45%;
        }

        .invoice-details div p {
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        table th {
            background-color: #f4f4f4;
        }

        .total {
            text-align: right;
            font-weight: bold;
            color: #f54291;
        }

        .notes {
            margin-top: 10px;
            font-size: 0.9em;
            color: #777;
        }

        .highlight {
            color: #1e3799;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <h1>M/S Homework Guru</h1>
            <h3>Invoice</h3>
            <p>Submitted on <span class="highlight">' . $start_date . '</span></p>
        </div>

        <div class="invoice-details">
            <div>
                <p><strong>Invoice for:</strong>'.$tutor_name.' - Tutor</p>
                <p><strong>Country:</strong>'.$country_name.'</p>
                <p><strong>State:</strong>'.$city_name.'</p>
               
            </div>
         </div>
           <div class="invoice-details">
            <div>
                <p><strong>Payable to:</strong>'.$tutor_name.'</p>
                <p><strong>GSTIN/TRN:</strong>07AMQPA0722K2Z5</p>
                <p><strong>Invoice #:</strong>'.$razorPayId.'</p>
                <p><strong>Order Date:</strong>' . $start_date . '</p>
            </div>
         </div>
   

        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Total Price</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Gold Subscription</td>
                    <td class="text-right">350.00</td>
                </tr>
                <tr>
                    <td>GST</td>
                    <td class="text-right">63.00</td>
                </tr>
                <tr>
                    <td colspan="1" class="text-right">Subtotal</td>
                    <td class="text-right">413.00</td>
                </tr>
                <tr>
                    <td colspan="1" class="text-right">Adjustments</td>
                    <td class="text-right">0.00</td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="1" class="total">Total</td>
                    <td class="total">413.00</td>
                </tr>
            </tfoot>
        </table>

        <p class="notes"><strong>Notes:</strong> Thank you for your subscription. If you have any questions, please contact support.</p>
    </div>
</body>

        ';
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        // Save the PDF file to a temporary location
        $pdfPath = 'files/invoice.pdf'; // Update this path as per your file structure
        file_put_contents($pdfPath, $dompdf->output());
        
        // Set up PHPMailer
        $mail = new PHPMailer(true);
        try {
            // SMTP configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'writip@gmail.com'; // Your email
            $mail->Password = 'Edunalysisw@15987'; // Your email password or app password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
        
            // Email headers
            $mail->setFrom('writip@gmail.com', 'Homework Guru');
            $mail->addAddress($to); // Recipient email
        
            // Email content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $txt;
        
            // Attach the invoice PDF
            $mail->addAttachment($pdfPath, 'Invoice.pdf');
        
            // Send the email
            $mail->send();
            echo "Message has been sent successfully!";
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
        
        // Optional: Delete the PDF after sending to save server space
        if (file_exists($pdfPath)) {
            unlink($pdfPath);
        }

// end
		 $subjects = "New Tutor Homework Guru Gold Subscription Invoice";
        $txts = "<p>Dear Admin,
        </p>
        <p><table><tr><td><b>Tutor Name :</b> ".$tutor_name."</td></tr>
        <tr><td><b>Country :</b> ".$country_name."</td></tr>
        <tr><td><b>City :</b> ".$city_name."</td></tr>
        <tr><td><b>Subscription type :</b> ".$plan_type."</td></tr>
        <tr><td><b>Valid Up To :</b> ".$start_date." to ".$expiry_date."</td></tr>
        </table></p>";

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        
        // HTML content for the PDF invoice
        $html = '
     <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
            color: #333;
        }

        .invoice-container {
            width: 80%;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .invoice-header {
            border-bottom: 2px solid #1e3799;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .invoice-header h1 {
            color: #1e3799;
        }

        .invoice-header h3 {
            margin: 0;
            color: #f54291;
        }

        .invoice-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .invoice-details div {
            width: 45%;
        }

        .invoice-details div p {
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        table th {
            background-color: #f4f4f4;
        }

        .total {
            text-align: right;
            font-weight: bold;
            color: #f54291;
        }

        .notes {
            margin-top: 10px;
            font-size: 0.9em;
            color: #777;
        }

        .highlight {
            color: #1e3799;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <h1>M/S Homework Guru</h1>
            <h3>Invoice</h3>
            <p>Submitted on <span class="highlight">' . $start_date . '</span></p>
        </div>

        <div class="invoice-details">
            <div>
                <p><strong>Invoice for:</strong>'.$tutor_name.' - Tutor</p>
                <p><strong>Country:</strong>'.$country_name.'</p>
                <p><strong>State:</strong>'.$city_name.'</p>
               
            </div>
         </div>
           <div class="invoice-details">
            <div>
                <p><strong>Payable to:</strong>'.$tutor_name.'</p>
                <p><strong>GSTIN/TRN:</strong>07AMQPA0722K2Z5</p>
                <p><strong>Invoice #:</strong>'.$razorPayId.'</p>
                <p><strong>Order Date:</strong>' . $start_date . '</p>
            </div>
         </div>
   

        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Total Price</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Gold Subscription</td>
                    <td class="text-right">350.00</td>
                </tr>
                <tr>
                    <td>GST</td>
                    <td class="text-right">63.00</td>
                </tr>
                <tr>
                    <td colspan="1" class="text-right">Subtotal</td>
                    <td class="text-right">413.00</td>
                </tr>
                <tr>
                    <td colspan="1" class="text-right">Adjustments</td>
                    <td class="text-right">0.00</td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="1" class="total">Total</td>
                    <td class="total">413.00</td>
                </tr>
            </tfoot>
        </table>

        <p class="notes"><strong>Notes:</strong> Thank you for your subscription. If you have any questions, please contact support.</p>
    </div>
</body>

        ';
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        // Save the PDF file to a temporary location
        $pdfPath = 'files/invoice.pdf'; // Update this path as per your file structure
        file_put_contents($pdfPath, $dompdf->output());
        
        // Set up PHPMailer
        $mail = new PHPMailer(true);
        try {
            // SMTP configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'writip@gmail.com'; // Your email
            $mail->Password = 'Edunalysisw@15987'; // Your email password or app password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
        
            // Email headers
            $mail->setFrom('writip@gmail.com', 'Homework Guru');
            $mail->addAddress('support@homeworkguru.com'); // Recipient email
        
            // Email content
            $mail->isHTML(true);
            $mail->Subject = $subjects;
            $mail->Body = $txts;
        
            // Attach the invoice PDF
            $mail->addAttachment($pdfPath, 'Invoice.pdf');
        
            // Send the email
            $mail->send();
            echo "Message has been sent successfully!";
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
        
        // Optional: Delete the PDF after sending to save server space
        if (file_exists($pdfPath)) {
            unlink($pdfPath);
        }

	
			$to="support@homeworkguru.com";
			$from = "support@homeworkguru.com";
			$subject = "New tutor has bought a Premium Subscription";
    			$txt = "<p>Dear Admin,
    </p>
    <p>
    <table><tr><td><b>Tutor Name :</b> ".$tutor_name."</td></tr>
    <tr><td><b>Country :</b> ".$country_name."</td></tr>
    <tr><td><b>City :</b> ".$city_name."</td></tr>
    <tr><td><b>Subscription type :</b> ".$plan_type."</td></tr>
    <tr><td><b>Valid Up To :</b> ".$start_date." to ".$expiry_date."</td></tr>
    </table>
    </p>
  <p>Team, </p>\n<p>Homework Guru</p>";
			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
			$headers .= "From: ".$from;
			mail($to,$subject,$txt,$headers);
			echo 1;exit;
		   }
          } else {
            echo 2; exit;
            }
     	}
     	        //RazorPay Code end//

 }
	
    public function buyBasics(){
	    $this->layout ='tutors';
	     $this->loadModel('TutorBasic');
	    Configure::write('debug', 0);
        $tutorProfile = $this->Session->read('User');
	      $data['TutorBasic']['date'] = date('Y-m-d');
	        $data['TutorBasic']['tutor_id'] = $tutorProfile['Tutor']['id'];
		    $this->TutorBasic->save($data);
		    echo 1;exit;
	}
	
	public function pay(){
	    $this->layout ='tutors';
	}
	
	
	public function deleteTutor(){

		Configure::write('debug', 0);
		$data = [];
		$this->loadModel('Tutor');
		$tutor = $this->Session->read('User');
     	$tutor_id = $tutor['Tutor']['id'];
     	$tutorPassword = $tutor['Tutor']['password'];
     	$tutor_password = md5($this->request->data['password']);
         if ($tutor_password=== $tutorPassword) {   
			   $this->Tutor->delete($tutor_id);
                                        
          	$logo = "<a href='https://www.homeworkguru.com/' style='text-align:center' ><img src='https://homeworkguru.com/img/home.png' class='img-responsive' alt='Homework Guru' title='Homework Guru' style='height:100px;width:150px;' /></a>";
				$txt = '<h5>This email is sent that your account has been deleted. </h5><h5>link</h5><p></p><p>....</p><h5>Kind regards,</h5>
					<h5>Allen Paul</h5>
					<h5>Homework Guru</h5>'.$logo;
       		$userEmail=$tutor['Tutor']['email'];
       		$subject="Tutor Profile Deleted.";
	  
				 $mail = new PHPMailer();
			    $mail->isSMTP();
			    $mail->Host = 'smtp.gmail.com';
			    $mail->SMTPAuth = true;
			    $mail->Username = 'writip@gmail.com';
			    $mail->Password = 'Edunalysisw@15987';
			    $mail->SMTPSecure = 'tls';
			    $mail->Port = 587;
			    $mail->setFrom('writip@gmail.com', 'Mailer');
			    $mail->AddAddress($userEmail);
			    $mail->isHTML(true);
			    $mail->Subject = $subject;
			    $mail->Body    = $txt;
			    $mail->send();
				// if(!$mail->Send())
				// {
				//    echo "Message could not be sent. <p>";
				//    echo "Mailer Error: " . $mail->ErrorInfo;
				//    exit;
				// }

	   		// echo "Message has been sent";	
            $this->Session->delete('User');
				$data['success'] = true;
          	$data['message'] = 'Tutor profile deleted successfully.';
			
         } else {
             $data['error'] = false;
             $data['message'] = 'Password verification failed.';
         }
          
      $this->response->body(json_encode($data));
 		return $this->response;     
  }		
	
	
	public function sendEmailToTutor(){
		 	Configure::write('debug', 1);
			$data = [];
			$this->loadModel('Tutor');
			$tutor = $this->Session->read('User');
	     	$tutor_id = $tutor['Tutor']['id'];
            	
			$tutoridd = base64_encode($tutor_id);
            $token = md5(uniqid(mt_rand(), true));// Generate a random token
            $addtoken =  $tutoridd."|".$token;
			        
			$tutor_data = $this->Tutor->find('first', array(
			    'conditions' => array(
			        'Tutor.id' => $tutor_id
			    ),
			    'fields' => array('Tutor.id', 'Tutor.verification_token') // Specify the fields you need
			));

			// If the tutor record is found
		    if ($tutor_data) {
			     // Save the updated tutor record
				$sql = "UPDATE tutors SET  verification_token = '$addtoken' WHERE id = $tutor_id";
				$this->Tutor->query($sql);
			
			

			$userEmail = $tutor['Tutor']['email'];
	  		$subject = "Verification Your Email Address";
	  		$link = "https://homeworkguru.com/tutors/verifytoken?code=".$addtoken;
	  	
	  		$txt = '<p>Dear Expert,</p>
	  		<p>You have created Homework Guru Account</p>
	  		<h5>You can verify your email address by clicking on the link below</h5><a href="'.$link.'" style="text-align:center" >'.$link.'</a><h5>link</h5><p></p><p>....</p><h5>Kind regards,</h5>
			<h5>Allen Paul</h5>
			<h5>Homework Guru</h5>';

	  
			 $mail = new PHPMailer();
		    $mail->isSMTP();
		    $mail->Host = 'smtp.gmail.com';
		    $mail->SMTPAuth = true;
		    $mail->Username = 'writip@gmail.com';
		    $mail->Password = 'Edunalysisw@15987';
		    $mail->SMTPSecure = 'tls';
		    $mail->Port = 587;
		    $mail->setFrom('writip@gmail.com', 'Mailer');
		    $mail->AddAddress($userEmail);
		    $mail->isHTML(true);
		    $mail->Subject = $subject;
		    $mail->Body    = $txt;
		    $mail->send();

			$data['success'] = true;
      	    $data['message'] = 'Verification email send successfully.';
			
           
            $this->response->body(json_encode($data));
 		   return $this->response; 
	    }
	     $data['success'] = false;
         $data['message'] = 'verification email failed.';
         $this->response->body(json_encode($data));
 		 return $this->response; 
	}


	public function verifytoken($code=""){
		Configure::write('debug', 1);
		$this->loadModel('Tutor');
        $token=$_REQUEST['code'];
	    $data = explode("|", $token);
	    $tutor_id=base64_decode($data[0]);
	    $tokensss = $data[1];
	   // print_r($tokensss);die;
	    $tutor_verification = $this->Tutor->find('first', array(
	    'conditions' => array(
	        'Tutor.id' => $tutor_id
	    ),
	    'fields' => array('Tutor.verification_token')
		 ));
		 $xyz = $tutor_verification['Tutor']['verification_token'];
		  $data1 = explode("|", $xyz);
		 	// 	print_r($data1[1]);die;
	   // if(empty($tutor_verification)){
		  //  $this->redirect('dashboard');
	   // }
		if($tokensss == $data1[1]){
            $sql = "UPDATE tutors SET  verification_token = 'verified' WHERE id = $tutor_id";
			$this->Tutor->query($sql);
		    $tutor = $this->Tutor->find('first', array(
    	    'conditions' => array(
    	        'Tutor.id' => $tutor_id
    	    ),
		 ));
	     
            $this->Session->write('User',$tutor);
    	    $this->redirect('dashboard');
    	 
		}
		
	}
	
	public function getproductStreamSubject($streamid,$sendfrom=null){
    	$this->loadModel('Stream');
    	$subjectsMap = $this->Stream_subject_mapping->find("all",array('joins' => array(
			array(
				'table' => 'coresubjects', 
				'type' => 'INNER',
				'conditions' => array('coresubjects.id = Stream_subject_mapping.subjectId')
			),
			array(
				'table' => 'streams', 
				'type' => 'INNER',
				'conditions' => array('streams.id = Stream_subject_mapping.streamId')	
			)
			),'conditions'=>array('Stream_subject_mapping.streamId'
			=>$streamid),'fields' => array('Stream_subject_mapping.id','coresubjects.name')
			,'order' => array('Stream_subject_mapping.id'=>'desc')));

    	if($sendfrom == 'default'){

    		$options = [];
		    foreach ($subjectsMap as $data) {
		        $subjectName = $data['coresubjects']['name'];
		     
		        $options[] = [
		            'name' => htmlspecialchars($subjectName, ENT_QUOTES, 'UTF-8'),
		            
		        ];
		    }
		     echo json_encode($options);
    	} else {
    		$options = '';
		    foreach ($subjectsMap as $data) {
			   $options.='<option  value="'.$data['coresubjects']['name'].'">'.$data['coresubjects']['name'].'</option>';
			}
			 echo $options;
    	}

		die;
 	}
	
	
	public function applyNowjob(){
	// Configure::write('debug', 1);
	$this->loadModel('RequestTutor');
	$tutor_id = $_REQUEST['tutor_id'];
	$id = $_REQUEST['id'];
	$tutor_email = $_REQUEST['email'];
	$subject = $_REQUEST['subject'];
	$currency = $_REQUEST['currency'];
	$amount = $_REQUEST['amount'];
	$title = $_REQUEST['title'];

	if(!empty($tutor_id)){

    	$JobTitle = $title;
    	$JobSubject = $subject;
    	$currency = $currency;
    	$amount = $amount;
	 	$toExpert = $tutor_email;
	    $toAdmin = "support@homeworkguru.com";
	    $from = "support@homeworkguru.com";

	    // Define email subjects and messages
	    $subjectForExpert = "Thank You for Your Application";
	    $subjectForAdmin = " New Tutor Application for Job";
	    
	    $messageForExpert = "<table>
	         <tr>
        	<td>Hi Tutor,<br><br>
            Thank you for applying for the position of '$JobTitle' with subject '$JobSubject'. We have received your application and will review it shortly.<br>
            If you have any questions, feel free to reach out to us.<br>
            Kind Regards,<br>
            Homework Guru Team
        </td>
    </tr>
	    </table>";
	    
	    $messageForAdmin = "<table>
	        <tr>
           <td>Hi Admin,<br><br>
            A new tutor has applied for the position of '$JobTitle'. Here are the details:<br>
            - Tutor Email: $tutor_email<br>
            - Subject: $JobSubject<br>            
            - Amount : $currency.''.$amount<br>            
            Please review the application as soon as possible.<br>
            Kind Regards,<br>
            Homework Guru Team
        </td>
	        </tr>
	    </table>";
	    
	    // Set headers for HTML email
	    $headers = "MIME-Version: 1.0" . "\r\n";
	    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
	    $headers .= "From: " . $from . "\r\n";
	    
	    // Send email to expert
	    mail($toExpert, $subjectForExpert, $messageForExpert, $headers);
	    
	    // Send email to admin
	    mail($toAdmin, $subjectForAdmin, $messageForAdmin, $headers);
	    
    //	$sql = "UPDATE request_tutors SET  status = 'applied' WHERE id = $id";
	//	$this->Tutor->query($sql);
	
    	$this->Tutor->query("INSERT INTO applied_job (tutor_id, request_tutor_id)
				VALUES ('$tutor_id', '$id')");
		
	
    	return $this->redirect('/tutors/dashboard?msg=5');

	}
}

public function online(){
	  Configure::write('debug', 0);
    $this->loadModel('City');
     $this->loadModel('CityProvince');
     $this->loadModel('Locality');
    $this->loadModel('Tutor');
 // echo "<pre>";  print_r($this->request->params);die;
		if(isset($this->request->params["term"]) && !empty($this->request->params["term"])){
			$term = $this->request->params["term"];
			$termsArray = explode("-",$term);
    	$typo=$termsArray[1];
	    $this->set('typo',$typo);
			$subjectDetail = array();	 
				if(count($termsArray)>0){
					$subjectDetail['subject']=str_replace("_"," ",$termsArray[2]);
					//$subjectDetail['grades']=$termsArray[4];
          $city=$termsArray[4];                
          $substring = "_";
          if (strpos($city, $substring) !== false) {
         		$city_value=str_replace("_"," ",$city);
         		        

          } else {
          	$city_value = $city;
          }
					$this->Session->delete('Subject');
				  $this->Session->write('Subject',$subjectDetail);
				}
		}else if($this->data){
		    
			$this->Session->delete('Subject');
			$this->Session->write('Subject',$this->data['Subject']);
			$subjectDetail = $this->Session->read('Subject'); 


		}
		 
        $city_province = $this->CityProvince->find('first', array(
            'conditions' => array(
                'CityProvince.province LIKE' => '%' . $city_value . '%'
            ),
            'fields' => array('CityProvince.id')
        ));
	  
        if (!empty($city_province)) {
        $cityprovince_id = $city_province['CityProvince']['id'];
  
        // Now search in the localities table using the city_id
        $localities = $this->Locality->find('all', array(
            'conditions' => array(
                'Locality.city_id' => $cityprovince_id
            ),
            'fields' => array('Locality.locality') // Fetch the locality field
        ));
        	$this->set('localities',$localities); 
    
        }
        
		//$grade   = $subjectDetail['grades'];
		$subject = $subjectDetail['subject'];
		$this->Tutor->bindModel(
			array('hasMany' => 
				array(
				
					'Tutorsubject',
					array('className' => 'Tutorsubject',
						'foreignKey'=>false,
						'conditions' => array('tutorsubjects.tutor_id = Tutor.id')
					)
				)
			)
		);
		if($subject == ''){
			$whereArr = array("Tutor.tutor_city"=>$city_value,"Tutor.city !=" =>'');
		}else{
				 
				if($termsArray[1] == "stream"){	
			    $termsArray[2]=str_replace("_"," ",$termsArray[2]);
			    $sub_str=$termsArray[2];
			    $this->set('sub_str',$sub_str);
				$streams = $this->Stream->find("first",array('conditions'=>array('name'=>$termsArray[2])));
				$str=$streams["Stream"]["id"];
				
				$whereArr = array("TRIM(Tutor.tutor_city)"=>$city_value,'FIND_IN_SET('.$str.',stream_list)');
			
				$this->set('selectedSubjectStream',"stream-".$streams["Stream"]["id"]);
				$this->set('subject',$termsArray[2]);
				$join = array(
					array(
						'table' => 'tutorgrades', 
						'type' => 'INNER',
						'conditions' => array('tutorgrades.tutor_id = Tutor.id')
					)
				);
		   	} 
		  }
	   	$tutors = $this->Tutor->find("all",
			array(
				"joins"		=> $join,
				"order"		=>"id DESC",
				"conditions"=>$whereArr,
				"fields" => array("DISTINCT Tutor.id", "Tutor.*")
			
			)
		);
		//	print_r($tutors);die;
		   //changes done for profile url	
   	    $tutor_id = $tutors[0]['Tutor']['id'];
		$expert_type = $this->Tutor->find('first', array(
		    'conditions' => array(
		        'Tutor.id' => $tutor_id
		    ),
		    'fields' => array('Tutor.expert_type')
		));
		$this->set('expert_type',$expert_type); 

     	$expert_subtype = $this->Tutor->find('first', array(
     		  'conditions' => array(
		        'Tutor.id' => $tutor_id
		    ),
    	'fields' => array('Tutor.expert_subtype')));	
     	$this->set('expert_subtype',$expert_subtype); 
     	//end
     	// start to get country name and pincode
		$city_id = $tutors[0]['Tutor']['city'];
		$locationcity_id = $tutors[0]['Tutor']['location_city'];
		$country_id = $tutors[0]['Tutor']['country'];
		$pincode = $tutors[0]['Tutor']['pincode'];

		$city_name = $this->City->find('first', array(
		    'conditions' => array(
		        'City.id' => $city_id
		    ),
		    'fields' => array('City.city')
		));

		$country_name = $this->Country->find('first', array(
		    'conditions' => array(
		        'Country.country_id' => $country_id
		    ),
		    'fields' => array('Country.country_name')
		));
		$this->set('city_name',$city_name);
		$this->set('country_name',$country_name);
		$this->set('pincode',$pincode);
		// end 
		
		$this->set('tutors',$tutors);
		//$this->set('grade',$grade);
		$this->set('higestQualification',$higestQualification);
		$course = $this->Course->find("list",array('fields'=>array('courseId','courseName')));
        $this->set('course',$course);
		$subjects = $this->Coresubject->find('list');
		$streams  = $this->Stream->find("list");
		$subjectsWithPrefix = array(""=>"Subject");
		foreach ($subjects as $key => $value) {
			$subjectsWithPrefix[ "subject-" . $key] = $value;
		}
		$streamsWithPrefix = array();
		foreach ($streams as $key => $value) {
			$streamsWithPrefix[ "stream-" . $key] = $value;
		}
	//	$subjectAndStream = array_merge($subjectsWithPrefix,$streamsWithPrefix);
		$subjectAndStream = $streamsWithPrefix;
		$this->set("subjectAndStream",$subjectAndStream);
		$this->set('page','list');
			$city_array = $this->CityProvince->find("list",array("fields"=>array("province","province")));
			$this->set('city_array', $city_array);
	
	//	print_r($city_array);die;
	//	$this->set('city_array', $uniqueCityArray);
				$this->set('city_value', $city_value);
				$this->layout ='tutors';
				//echo $this->request->params["term"]."ssss";exit;
	}
	
	public function viewLocalTutors(){
	  //print_r(123);die;
	  Configure::write('debug', 0);
	  	$this->layout ='tutors';
	  		$tutors = $this->Tutor->find('first', array(
		    'conditions' => array(
		        'Tutor.id' => 100440
		    ),
		    'fields' => array('Tutor.*')
		));
		$this->set('tutors',$tutors); 
	}
	
	public function tutor(){
	    $this->loadModel('Locality');
    	$this->loadModel('CityProvince');
        $this->loadModel('Tutor');

		$searchInput 	= $this->data['Subject']['subject'];
		$searchCity 	= $this->data['Subject']['city'];
		$searchLocality = $this->data['Subject']['locality'];
		$searchInputArr = explode("-",$searchInput);
        $title = '';
        $fetch_city = '';
        $fetch_locality = '';
        $get_city = '';

		if($searchInputArr[0] == "stream"){
			$stream = $this->Stream->find("first",array('conditions'=>array('id'=>$searchInputArr[1])));
			$stream_str=$stream["Stream"]["name"];
			$fetch_stream=str_replace(" ","_",$stream_str);
			$cities = $this->CityProvince->find("first",array('conditions'=>array('id'=>$searchCity)));
            $get_city = ltrim($cities['CityProvince']['province']);
            $fetch_city=str_replace(" ","_",$get_city);
		   	$title = "tutor-stream-".$fetch_stream;
		}

        /*
        * Get locality name
        */
        if (!empty($searchLocality)) {
            $localities = $this->Locality->find("first",array('conditions'=>array('id'=>$searchLocality)));
            $get_locality = ltrim($localities['Locality']['locality']);
            $fetch_locality=str_replace(" ","_",$get_locality);
        }

        // Student name
        if ($this->Session->read('user_id')) {
            $userEmail	=	$this->Session->read('email');
            $studentName = $this->Session->read('username');
        } else {
            $studentName = 'Guest Student';
        }

        // Subject / Stream
        $subjectName = $stream_str;

        // City
        $cityName = $get_city;

        // Locality
        $localityName = !empty($get_locality)
            ? $get_locality
            : 'Online';

        /*
        * Find tutors according to selected stream/subject
        *
        * If your department_list stores Stream IDs,
        * use the selected stream ID here.
        */
        $stream_id = (int)$searchInputArr[1];
        $search = array();
        if ($stream_id > 0) {
            $search = $this->Tutor->query(
                "SELECT email
                FROM tutors
                WHERE FIND_IN_SET(
                    $stream_id,
                    stream_list
                )"
            );
        }

        if ($this->Session->read('user_id')) {
            /////////////////////////////////SEND EMAIL TO USER/STUDENT START//////////////////////////////////////
            $logo = "<a href='https://www.homeworkguru.com/' style='text-align:center' ><img src='https://homeworkguru.com/img/home.png' class='img-responsive' alt='Homework Guru' title='Homework Guru' style='height:100px;width:150px;' /></a>";
            $txt ='<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

            <!-- start coded_template: id:27240644869 path:/Corona Email.html -->
            <html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
            <head>
                <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="viewport" content="width=device-width, initial-scale=1.0 ">
                <meta name="format-detection" content="telephone=no">

                <!--[if !mso]>

            <!-->
                <link href="https://fonts.googleapis.com/css?family=Montserrat:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

                <!--<![endif]-->
                <style type="text/css">
                body {
                    margin: 0 auto;
                    padding: 0;
                    -webkit-text-size-adjust: 100% !important;
                    -ms-text-size-adjust: 100% !important;
                    -webkit-font-smoothing: antialiased !important;
                }
                img {
                    border: 0 !important;
                    outline: none !important;
                }
                p {
                    Margin: 0px !important;
                    Padding: 0px !important;
                }
                table {
                    border-collapse: collapse;
                    mso-table-lspace: 0px;
                    mso-table-rspace: 0px;
                }
                td,
                a,
                span {
                    border-collapse: collapse;
                    mso-line-height-rule: exactly;
                    
                }
                .ExternalClass * {
                    line-height: 100%;
                }
                .em_defaultlink a {
                    color: inherit !important;
                    text-decoration: none !important;
                }
                .em_g_img+div {
                    display: none;
                }
                a[x-apple-data-detectors],
                u+.em_body a,
                #MessageViewBody a {
                    color: inherit !important;
                    text-decoration: none !important;
                    font-size: inherit !important;
                    font-family: inherit !important;
                    font-weight: inherit !important;
                    line-height: inherit !important;
                }
                @media only screen and (max-width:667px) {
                    .em_main_table {
                    width: 100% !important;
                    }
                    .em_wrapper {
                    width: 100% !important;
                    }
                    .em_hide {
                    display: none !important;
                    }
                    .em_full_img img {
                    width: 100% !important;
                    height: auto !important;
                    }
                    .em_center {
                    text-align: center !important;
                    }
                    .em_side10 {
                    width: 10px !important;
                    }
                    .em_aside10 {
                    padding: 0px 10px !important;
                    }
                    .em_side15 {
                    width: 15px !important;
                    }
                    .em_aside15 {
                    padding: 0px 15px !important;
                    }
                    .em_ptop {
                    padding-top: 20px !important;
                    }
                    .em_pbottom {
                    padding-bottom: 20px !important;
                    }
                    .em_h20 {
                    height: 20px !important;
                    font-size: 1px !important;
                    line-height: 1px !important;
                    }
                    .em_h30 {
                    height: 30px !important;
                    }
                    .em_mob_block {
                    display: block !important;
                    }
                    .em_hauto {
                    height: auto !important;
                    }
                    .em_clear {
                    clear: both !important;
                    width: 100% !important;
                    display: block !important;
                    }
                    u+.em_body .em_full_wrap {
                    width: 100% !important;
                    width: 100vw !important;
                    }
                    .em_font37 {
                    font-size: 30px !important;
                    line-height: 34px !important;
                    }
                }
                @media screen and (max-width: 480px) {
                    .em_font37 {
                    font-size: 20px !important;
                    line-height: 24px !important;
                    }
                    .em_sky_w {
                    width: 10% !important;
                    height: auto !important;
                    }
                    .em_sky_w img {
                    width: 10% !important;
                    height: auto !important;
                    }
                    .em_font18 {
                    font-size: 14px !important;
                    line-height: 24px !important;
                    }
                }
                </style>
                <meta name="generator" content="HubSpot">
            
                <meta name="x-apple-disable-message-reformatting">
                <meta name="robots" content="noindex,follow">
            </head>
            <body class="em_body" style="margin:0px auto; padding:0px;" bgcolor="#ffffff">

                <!-- == Header Section == -->
            
                <!-- == //Header Section == -->

                <!-- == Body Section == -->
                
                <table width="100%" border="0" cellspacing="0" cellpadding="0" class="em_full_wrap" bgcolor="#ffffff" style="table-layout:fixed;">
                <tbody>
                    <tr>
                    <td align="center" valign="top">
                        <table align="center" width="750" border="0" cellspacing="0" cellpadding="0" class="em_main_table" style="width:750px; table-layout:fixed;">
                        <tbody>
                            <tr>
                            <td valign="top" align="center">
                                <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                                <tbody>
                                    <tr>
                                    <td valign="top" align="center" style="padding:0px 70px;" class="em_aside15">
                                        <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                                        <tbody>
                                        <tr>
                                    <td valign="top" align="center" style="padding:0px 60px;" class="em_aside15">
                                        <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                                        <tbody>
                                            <tr>
                                            <td valign="top" align="center" class="em_defaultlink em_font18" style="font-size:25px; line-height:28px; color:#000000; font-weight:1000; font-family:  Montserrat, Arial, sans-serif; padding:13px 0px; background-color:#29B2E2">Homework Guru</td>
                                            </tr>
                                        </tbody>
                                        </table>
                                    </td>
                                    </tr>
                                            <tr>
                                            <td valign="top" align="left" class="em_defaultlink em_font18 em_ptop" style="font-size:14px; line-height:28px; color:#7E7A7A;font-weight:300; padding-top:58px;font-family:Verdana, Calibri, Tahoma, Serif;"><span style="font-weight:600;color:black;font-size:18px;">Hey  '.$studentName.',</span><br>
                                                <br>
                                            Thank you for submitting your assignment. <br>
                                            
                                                Currently our experts are
            reviewing your files and will get back to you shortly.<br>
                                                
                                                In case you need any further support, you can directly email us&nbsp;at<br class="em_hide">
                                                <span style="font-weight:600;"><a href="mailto:hello@uplers.com" style="text-decoration:none; color:#000000;" data-hs-link-id="0" target="_blank">support@homeworkguru.com</a></span></td>
                                            </tr>
                                            <tr>
                                            <td valign="top" align="left" class="em_defaultlink em_ptop em_pbottom em_font18" style="font-size:16px; line-height:28px; color:#7E7A7A; font-family:Verdana, Calibri, Tahoma, Serif; font-weight:200; padding-top:35px; padding-bottom:72px;">Kind Regards,<br>
                                                <span style="font-weight:600;">Allen Paul</span></td>
                                            </tr>
                                        </tbody>
                                        </table>
                                    </td>
                                    </tr>
                                
                                    <tr>
                                    <td>
                                    <hr>
                                    </td>
                                    </tr>
                                    <tr>
                                    <td valign="top" align="center" style="padding:0px 60px;" class="em_aside15">
                                        <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                                        <tbody>
                                            <tr>
                                            <td valign="top" align="center" class="em_defaultlink em_font18" style="font-size:12px; line-height:28px; color:#000000; font-weight:500; font-family: Montserrat, Arial, sans-serif; padding:13px 0px;"><a href="https://www.homeworkguru.com/" target="_blank" style="color:#000000; text-decoration:none;" data-hs-link-id="0">Online Tutoring</a> &nbsp;&nbsp;|&nbsp;&nbsp; <a href="https://www.homeworkguru.com/" target="_blank" style="color:#000000; text-decoration:none;" data-hs-link-id="0">Homework Help</a> <span class="em_hide">&nbsp;&nbsp;|&nbsp;&nbsp;</span><span class="em_mob_block"></span> <a href="https://www.homeworkguru.com/" target="_blank" style="color:#000000; text-decoration:none;" data-hs-link-id="0">Thesis Help</a> &nbsp;&nbsp;|&nbsp;&nbsp; <a href="https://www.homeworkguru.com/" target="_blank" style="color:#000000; text-decoration:none;" data-hs-link-id="0">Admission Help</a></td>
                                            </tr>
                                        </tbody>
                                        </table>
                                    </td>
                                    </tr>
                                </tbody>
                                </table>
                            </td>
                            </tr>
                        </tbody>
                        </table>
                    </td>
                    </tr>
                </tbody>
                </table>

                <!-- == //Body Section == -->

                <!-- == Footer Section == -->
                <table width="100%" border="0" cellspacing="0" cellpadding="0" class="em_full_wrap" bgcolor="#ffffff" style="table-layout:fixed;">
                <tbody>
                    <tr>
                    <td align="center" valign="top">
                        <table align="center" width="750" border="0" cellspacing="0" cellpadding="0" class="em_main_table" style="width:750px; table-layout:fixed; background-color:#efefef;" bgcolor="#efefef">
                        <tbody>
                            <tr>
                            <td valign="top" align="center" style="padding:0px 70px;" class="em_aside15">
                                <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                                <tbody>
                                    <tr>
                                    <td valign="top" align="center" style="padding-top:52px;" class="em_ptop">
                                        <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                                        <tbody>
                                            <tr>
                                            <td valign="top" align="center">
                                                <table width="477" border="0" cellspacing="0" cellpadding="0" align="left" style="width:477px;" class="em_wrapper">
                                                <tbody>
                                                    <tr>
                                                    <td valign="top" align="center">
                                                        <table width="477" border="0" cellspacing="0" cellpadding="0" align="center" style="width:477px;" class="em_wrapper">
                                                        <tbody>
                                                            <tr>
                                                            <td valign="top" align="center">
                                                                <table width="467" border="0" cellspacing="0" cellpadding="0" align="center" style="width:467px;" class="em_wrapper">
                                                                <tbody>
                                                                    <tr>
                                                                    <td valign="top" align="center">
                                                                        <table border="0" cellspacing="0" cellpadding="0" align="left" class="em_wrapper">
                                                                        <tbody>
                                                                            <tr>
                                                                            <td valign="top" align="center" width="127" style="width:127px;"><a href="" target="_blank" style="text-decoration:none;" data-hs-link-id="1"><img src="https://homeworkguru.com/img/home.png" width="120" height="100" alt="Homework Guru" border="0" style="display:block; font-size:20px; line-height:24px; color:#000000; font-family:Arial, sans-serif; max-width:127px;" srcset="" sizes="(max-width: 127px) 100vw, 127px"></a></td>
                                                                            </tr>
                                                                        </tbody>
                                                                        </table>
                                                                    </td>
                                                                    </tr>
                                                                    <tr>
                                                                    <td valign="top" align="left" class="em_defaultlink em_center" style="font-size:12px; line-height:18px; color:#000000; font-family: '."Montserrat".';, Arial, sans-serif; padding-top:21px;">© Copyright 2020 Homework Guru. All&nbsp;rights&nbsp;reserved.&nbsp;<a href="#" target="_blank" style="text-decoration:underline; color:#000000;" data-hs-link-id="0"></a></td>
                                                                    </tr>
                                                                </tbody>
                                                                </table>
                                                            </td>
                                                            <td width="10" style="widt10px;" class="em_hide">&nbsp;</td>
                                                            </tr>
                                                        </tbody>
                                                        </table>
                                                    </td>
                                                    </tr>
                                                </tbody>
                                                </table>

                                                <!--[if gte mso 9]></td><td valign="top"><![endif]-->
                                            
                                            </td>
                                            </tr>
                                        </tbody>
                                        </table>
                                    </td>
                                    </tr>
                                    <tr>
                                    <td height="60" style="height:60px;" class="em_h20">&nbsp;</td>
                                    </tr>
                                </tbody>
                                </table>
                            </td>
                            </tr>
                        
                        
                        </tbody>
                        </table>
                    </td>
                    </tr>
                </tbody>
                </table>

            </body>
            </html>
            ';
            $subject= "Thank you for asking us a question";
            $this->testing($txt,$userEmail,$subject); 
            /////////////////////////////////SEND EMAIL TO USER/STUDENT END////////////////////////////////////////
        }

        ///////////////////////////////////////MAIL TO ADMIN START////////////////////////////////////////////////////////
        $logo = "<a href='https://www.homeworkguru.com/' style='text-align:center' ><img src='https://homeworkguru.com/img/home.png' class='img-responsive' alt='Homework Guru' title='Homework Guru' style='height:100px;width:150px;' /></a>";
        $txt ='<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

        <!-- start coded_template: id:27240644869 path:/Corona Email.html -->
        <html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0 ">
            <meta name="format-detection" content="telephone=no">

            <!--[if !mso]>

        <!-->
            <link href="https://fonts.googleapis.com/css?family=Montserrat:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

            <!--<![endif]-->
            <style type="text/css">
            body {
                margin: 0 auto;
                padding: 0;
                -webkit-text-size-adjust: 100% !important;
                -ms-text-size-adjust: 100% !important;
                -webkit-font-smoothing: antialiased !important;
            }
            img {
                border: 0 !important;
                outline: none !important;
            }
            p {
                Margin: 0px !important;
                Padding: 0px !important;
            }
            table {
                border-collapse: collapse;
                mso-table-lspace: 0px;
                mso-table-rspace: 0px;
            }
            td,
            a,
            span {
                border-collapse: collapse;
                mso-line-height-rule: exactly;
                
            }
            .ExternalClass * {
                line-height: 100%;
            }
            .em_defaultlink a {
                color: inherit !important;
                text-decoration: none !important;
            }
            .em_g_img+div {
                display: none;
            }
            a[x-apple-data-detectors],
            u+.em_body a,
            #MessageViewBody a {
                color: inherit !important;
                text-decoration: none !important;
                font-size: inherit !important;
                font-family: inherit !important;
                font-weight: inherit !important;
                line-height: inherit !important;
            }
            @media only screen and (max-width:667px) {
                .em_main_table {
                width: 100% !important;
                }
                .em_wrapper {
                width: 100% !important;
                }
                .em_hide {
                display: none !important;
                }
                .em_full_img img {
                width: 100% !important;
                height: auto !important;
                }
                .em_center {
                text-align: center !important;
                }
                .em_side10 {
                width: 10px !important;
                }
                .em_aside10 {
                padding: 0px 10px !important;
                }
                .em_side15 {
                width: 15px !important;
                }
                .em_aside15 {
                padding: 0px 15px !important;
                }
                .em_ptop {
                padding-top: 20px !important;
                }
                .em_pbottom {
                padding-bottom: 20px !important;
                }
                .em_h20 {
                height: 20px !important;
                font-size: 1px !important;
                line-height: 1px !important;
                }
                .em_h30 {
                height: 30px !important;
                }
                .em_mob_block {
                display: block !important;
                }
                .em_hauto {
                height: auto !important;
                }
                .em_clear {
                clear: both !important;
                width: 100% !important;
                display: block !important;
                }
                u+.em_body .em_full_wrap {
                width: 100% !important;
                width: 100vw !important;
                }
                .em_font37 {
                font-size: 30px !important;
                line-height: 34px !important;
                }
            }
            @media screen and (max-width: 480px) {
                .em_font37 {
                font-size: 20px !important;
                line-height: 24px !important;
                }
                .em_sky_w {
                width: 10% !important;
                height: auto !important;
                }
                .em_sky_w img {
                width: 10% !important;
                height: auto !important;
                }
                .em_font18 {
                font-size: 14px !important;
                line-height: 24px !important;
                }
            }
            </style>
            <meta name="generator" content="HubSpot">
        
            <meta name="x-apple-disable-message-reformatting">
            <meta name="robots" content="noindex,follow">
        </head>
        <body class="em_body" style="margin:0px auto; padding:0px;" bgcolor="#ffffff">

            <!-- == Header Section == -->
        
            <!-- == //Header Section == -->

            <!-- == Body Section == -->
            
            <table width="100%" border="0" cellspacing="0" cellpadding="0" class="em_full_wrap" bgcolor="#ffffff" style="table-layout:fixed;">
            <tbody>
                <tr>
                <td align="center" valign="top">
                    <table align="center" width="750" border="0" cellspacing="0" cellpadding="0" class="em_main_table" style="width:750px; table-layout:fixed;">
                    <tbody>
                        <tr>
                        <td valign="top" align="center">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                            <tbody>
                                <tr>
                                <td valign="top" align="center" style="padding:0px 70px;" class="em_aside15">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                                    <tbody>
                                    <tr>
                                <td valign="top" align="center" style="padding:0px 60px;" class="em_aside15">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                                    <tbody>
                                        <tr>
                                        <td valign="top" align="center" class="em_defaultlink em_font18" style="font-size:25px; line-height:28px; color:#000000; font-weight:1000; font-family:  Montserrat, Arial, sans-serif; padding:13px 0px; background-color:#29B2E2">Homework Guru</td>
                                        </tr>
                                    </tbody>
                                    </table>
                                </td>
                                </tr>
                                        <tr>
                                        <td valign="top" align="left" class="em_defaultlink em_font18 em_ptop" style="font-size:14px; line-height:28px; color:#7E7A7A;font-weight:300; padding-top:58px;font-family:Verdana, Calibri, Tahoma, Serif;"><span style="font-weight:600;color:black;font-size:18px;">Hi,</span><br>
                                            <br>
                                        New Assignment Uploaded On Homework Guru.<br>
                                        
                                        Please find the details below<br>
                                        Student Name: '.$studentName.'<br>
                                        Subject / Stream: '.$subjectName.'<br>
                                        City: '.$cityName.'<br>
                                        Locality: '.$localityName.'<br>
                                            
                                            </td>
                                        </tr>
                                        <tr>
                                        <td valign="top" align="left" class="em_defaultlink em_ptop em_pbottom em_font18" style="font-size:16px; line-height:28px; color:#7E7A7A; font-family:Verdana, Calibri, Tahoma, Serif; font-weight:200; padding-top:35px; padding-bottom:72px;">Kind Regards,<br>
                                            <span style="font-weight:600;">Allen Paul</span></td>
                                        </tr>
                                    </tbody>
                                    </table>
                                </td>
                                </tr>
                            
                                <tr>
                                <td>
                                <hr>
                                </td>
                                </tr>
                                <tr>
                                <td valign="top" align="center" style="padding:0px 60px;" class="em_aside15">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                                    <tbody>
                                        <tr>
                                        <td valign="top" align="center" class="em_defaultlink em_font18" style="font-size:12px; line-height:28px; color:#000000; font-weight:500; font-family: Montserrat, Arial, sans-serif; padding:13px 0px;"><a href="https://www.homeworkguru.com/" target="_blank" style="color:#000000; text-decoration:none;" data-hs-link-id="0">Online Tutoring</a> &nbsp;&nbsp;|&nbsp;&nbsp; <a href="https://www.homeworkguru.com/" target="_blank" style="color:#000000; text-decoration:none;" data-hs-link-id="0">Homework Help</a> <span class="em_hide">&nbsp;&nbsp;|&nbsp;&nbsp;</span><span class="em_mob_block"></span> <a href="https://www.homeworkguru.com/" target="_blank" style="color:#000000; text-decoration:none;" data-hs-link-id="0">Thesis Help</a> &nbsp;&nbsp;|&nbsp;&nbsp; <a href="https://www.homeworkguru.com/" target="_blank" style="color:#000000; text-decoration:none;" data-hs-link-id="0">Admission Help</a></td>
                                        </tr>
                                    </tbody>
                                    </table>
                                </td>
                                </tr>
                            </tbody>
                            </table>
                        </td>
                        </tr>
                    </tbody>
                    </table>
                </td>
                </tr>
            </tbody>
            </table>

            <!-- == //Body Section == -->

            <!-- == Footer Section == -->
            <table width="100%" border="0" cellspacing="0" cellpadding="0" class="em_full_wrap" bgcolor="#ffffff" style="table-layout:fixed;">
            <tbody>
                <tr>
                <td align="center" valign="top">
                    <table align="center" width="750" border="0" cellspacing="0" cellpadding="0" class="em_main_table" style="width:750px; table-layout:fixed; background-color:#efefef;" bgcolor="#efefef">
                    <tbody>
                        <tr>
                        <td valign="top" align="center" style="padding:0px 70px;" class="em_aside15">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                            <tbody>
                                <tr>
                                <td valign="top" align="center" style="padding-top:52px;" class="em_ptop">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
                                    <tbody>
                                        <tr>
                                        <td valign="top" align="center">
                                            <table width="477" border="0" cellspacing="0" cellpadding="0" align="left" style="width:477px;" class="em_wrapper">
                                            <tbody>
                                                <tr>
                                                <td valign="top" align="center">
                                                    <table width="477" border="0" cellspacing="0" cellpadding="0" align="center" style="width:477px;" class="em_wrapper">
                                                    <tbody>
                                                        <tr>
                                                        <td valign="top" align="center">
                                                            <table width="467" border="0" cellspacing="0" cellpadding="0" align="center" style="width:467px;" class="em_wrapper">
                                                            <tbody>
                                                                <tr>
                                                                <td valign="top" align="center">
                                                                    <table border="0" cellspacing="0" cellpadding="0" align="left" class="em_wrapper">
                                                                    <tbody>
                                                                        <tr>
                                                                        <td valign="top" align="center" width="127" style="width:127px;"><a href="" target="_blank" style="text-decoration:none;" data-hs-link-id="1"><img src="https://homeworkguru.com/img/home.png" width="120" height="100" alt="Homework Guru" border="0" style="display:block; font-size:20px; line-height:24px; color:#000000; font-family:Arial, sans-serif; max-width:127px;" srcset="" sizes="(max-width: 127px) 100vw, 127px"></a></td>
                                                                        </tr>
                                                                    </tbody>
                                                                    </table>
                                                                </td>
                                                                </tr>
                                                                <tr>
                                                                <td valign="top" align="left" class="em_defaultlink em_center" style="font-size:12px; line-height:18px; color:#000000; font-family: '."Montserrat".';, Arial, sans-serif; padding-top:21px;">© Copyright 2020 Homework Guru. All&nbsp;rights&nbsp;reserved.&nbsp;<a href="#" target="_blank" style="text-decoration:underline; color:#000000;" data-hs-link-id="0"></a></td>
                                                                </tr>
                                                            </tbody>
                                                            </table>
                                                        </td>
                                                        <td width="10" style="widt10px;" class="em_hide">&nbsp;</td>
                                                        </tr>
                                                    </tbody>
                                                    </table>
                                                </td>
                                                </tr>
                                            </tbody>
                                            </table>

                                            <!--[if gte mso 9]></td><td valign="top"><![endif]-->
                                        
                                        </td>
                                        </tr>
                                    </tbody>
                                    </table>
                                </td>
                                </tr>
                                <tr>
                                <td height="60" style="height:60px;" class="em_h20">&nbsp;</td>
                                </tr>
                            </tbody>
                            </table>
                        </td>
                        </tr>
                    
                    
                    </tbody>
                    </table>
                </td>
                </tr>
            </tbody>
            </table>

        </body>
        </html>';
        $subject= "New Question Asked";
        $userEmail="support@homeworkguru.com";
        $this->testing($txt,$userEmail,$subject);  
        ///////////////////////////////////////MAIL TO ADMIN END////////////////////////////////////////////////////////

        ////////////////////SEND EMAIL TO TUTORS Start/////////////////////////

        /*
        * Email subject
        */
        $subjectForTutor = "New Tutor Request";

        /*
        * Email message
        */
        $messageForTutor = "
            <table>
                <tr>
                    <td>
                        Hi,<br><br>

                        A student is looking for a tutor.
                        Please find the details below:<br><br>

                        - Student Name: $studentName <br>
                        - Subject / Stream: $subjectName <br>
                        - City: $cityName <br>
                        - Locality: $localityName <br><br>

                        Please click here to login and view the student request:<br>

                        https://www.homeworkguru.com/tutors/login

                        <br><br>

                        Kind Regards,<br>
                        Homework Guru Admin
                    </td>
                </tr>
            </table>
        ";

        /*
        * Send email to matching tutors
        */
        if (!empty($search)) {

            foreach ($search as $ss) {

                if (!empty($ss['tutors']['email'])) {

                    $toTutor = trim(
                        $ss['tutors']['email']
                    );

                    $this->testing(
                        $messageForTutor,
                        $toTutor,
                        $subjectForTutor
                    );
                }
            }
        }
        ////////////////////SEND EMAIL TO TUTORS END/////////////////////////

		if(!empty($searchLocality)){
		  
		  $tutorurl = $title."-in-".$fetch_city."-in-".$fetch_locality;   
		  $this->redirect('/tutors/locals/'.$tutorurl);
		}else{
		  $tutorurl = $title."-in-".$fetch_city;   
		  $this->redirect('/tutors/online/'.$tutorurl);
		} 
	
	} 
	
	public function locals(){
	  Configure::write('debug', 0);
    $this->loadModel('City');
     $this->loadModel('CityProvince');
     $this->loadModel('Locality');
    $this->loadModel('Tutor');
 //echo "<pre>";  print_r($this->request->params);die;
		if(isset($this->request->params["pass"][0]) && !empty($this->request->params["pass"][0])){
			$term = $this->request->params["pass"][0];
			$termsArray = explode("-",$term);
    	$typo=$termsArray[1];
	    $this->set('typo',$typo);
			$subjectDetail = array();	 
				if(count($termsArray)>0){
					$subjectDetail['subject']=str_replace("_"," ",$termsArray[2]);
					//$subjectDetail['grades']=$termsArray[4];
          $city=$termsArray[4];    
          $locality=$termsArray[6];                

          $substring = "_";
           if (strpos($city, $substring) !== false) {
         		$city_value=str_replace("_"," ",$city);
         		        

          } else {
          	$city_value = $city;
          }
          if (strpos($locality, $substring) !== false) {
         		$locality_value=str_replace("_"," ",$locality);
         		        

          } else {
          	$locality_value = $locality;
          }
					$this->Session->delete('Subject');
				  $this->Session->write('Subject',$subjectDetail);
				}
		}else if($this->data){
		    
			$this->Session->delete('Subject');
			$this->Session->write('Subject',$this->data['Subject']);
			$subjectDetail = $this->Session->read('Subject'); 


		}
		 
       $city_province = $this->CityProvince->find('first', array(
            'conditions' => array(
                'CityProvince.province LIKE' => '%' . $city_value . '%'
            ),
            'fields' => array('CityProvince.id')
        ));
	  
   
        $cityprovince_id = $city_province['CityProvince']['id'];
//  print_r($cityprovince_id);die;
        // Now search in the localities table using the city_id
        $localities = $this->Locality->find('all', array(
            'conditions' => array(
                'Locality.city_id' => $cityprovince_id
            ),
            'fields' => array('Locality.locality') // Fetch the locality field
        ));
        	$this->set('localities',$localities); 
        
		//$grade   = $subjectDetail['grades'];
		$subject = $subjectDetail['subject'];
		$this->Tutor->bindModel(
			array('hasMany' => 
				array(
				
					'Tutorsubject',
					array('className' => 'Tutorsubject',
						'foreignKey'=>false,
						'conditions' => array('tutorsubjects.tutor_id = Tutor.id')
					)
				)
			)
		);
		if($subject == ''){
			$whereArr = array("Tutor.tutor_city"=>$city_value,"Tutor.city !=" =>'');
		}else{
				 
				if($termsArray[1] == "stream"){	
			    $termsArray[2]=str_replace("_"," ",$termsArray[2]);
			    $sub_str=$termsArray[2];
			    $this->set('sub_str',$sub_str);
				$streams = $this->Stream->find("first",array('conditions'=>array('name'=>$termsArray[2])));
				$str=$streams["Stream"]["id"];
				
			$whereArr = [
			    'Tutor.tutor_city' => $city_value,
	"FIND_IN_SET(REPLACE('$locality_value', ' ', ''), REPLACE(Tutor.tutor_locality, ' ', ''))",
    "FIND_IN_SET('$str', Tutor.stream_list)"
];
			
				$this->set('selectedSubjectStream',"stream-".$streams["Stream"]["id"]);
				$this->set('subject',$termsArray[2]);
				$join = array(
					array(
						'table' => 'tutorgrades', 
						'type' => 'INNER',
						'conditions' => array('tutorgrades.tutor_id = Tutor.id')
					)
				);
		   	} 
		  }
	   	$tutors = $this->Tutor->find("all",
			array(
				"joins"		=> $join,
				"order"		=>"id DESC",
				"conditions"=>$whereArr,
				"fields" => array("DISTINCT Tutor.id", "Tutor.*")
			
			)
		);
			//echo "<pre>";print_r($tutors);die;
		   //changes done for profile url	
   	    $tutor_id = $tutors[0]['Tutor']['id'];
		$expert_type = $this->Tutor->find('first', array(
		    'conditions' => array(
		        'Tutor.id' => $tutor_id
		    ),
		    'fields' => array('Tutor.expert_type')
		));
		$this->set('expert_type',$expert_type); 

     	$expert_subtype = $this->Tutor->find('first', array(
     		  'conditions' => array(
		        'Tutor.id' => $tutor_id
		    ),
    	'fields' => array('Tutor.expert_subtype')));	
     	$this->set('expert_subtype',$expert_subtype); 
     	//end
     	// start to get country name and pincode
		$city_id = $tutors[0]['Tutor']['city'];
		$locationcity_id = $tutors[0]['Tutor']['location_city'];
		$country_id = $tutors[0]['Tutor']['country'];
		$pincode = $tutors[0]['Tutor']['pincode'];

		$city_name = $this->City->find('first', array(
		    'conditions' => array(
		        'City.id' => $city_id
		    ),
		    'fields' => array('City.city')
		));

		$country_name = $this->Country->find('first', array(
		    'conditions' => array(
		        'Country.country_id' => $country_id
		    ),
		    'fields' => array('Country.country_name')
		));
		$this->set('city_name',$city_name);
		$this->set('country_name',$country_name);
		$this->set('pincode',$pincode);
		// end 
		
		$this->set('tutors',$tutors);
		//$this->set('grade',$grade);
		$this->set('higestQualification',$higestQualification);
		$course = $this->Course->find("list",array('fields'=>array('courseId','courseName')));
        $this->set('course',$course);
		$subjects = $this->Coresubject->find('list');
		$streams  = $this->Stream->find("list");
		$subjectsWithPrefix = array(""=>"Subject");
		foreach ($subjects as $key => $value) {
			$subjectsWithPrefix[ "subject-" . $key] = $value;
		}
		$streamsWithPrefix = array();
		foreach ($streams as $key => $value) {
			$streamsWithPrefix[ "stream-" . $key] = $value;
		}
	//	$subjectAndStream = array_merge($subjectsWithPrefix,$streamsWithPrefix);
		$subjectAndStream = $streamsWithPrefix;
		$this->set("subjectAndStream",$subjectAndStream);
		$this->set('page','list');
			$city_array = $this->CityProvince->find("list",array("fields"=>array("province","province")));
			$this->set('city_array', $city_array);
	
				$this->set('locality_value', $locality_value);
				$this->set('city_value', $city_value);
				$this->layout ='local_tutors';
				//echo $this->request->params["term"]."ssss";exit;
	}
	
	public function payuSuccess(){
        $this->redirect('/tutors/buy-subscription');
	}
	public function payuFail(){
        $this->redirect('/tutors/buy-subscription');
	}
	

}


?>