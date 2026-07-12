<?php

ob_start();

App::uses('AppController', 'Controller','CakeEmail');

class TutorsController extends AppController {
	/**
	* Controller name
	* @var string
	*/
	var $helpers=array('Html','Js','Form','Ajax','Session');
	var $name = 'Tutors';
	var $components=array('Session','RequestHandler','Email');
	/**
	* This controller does not use a modelmy
	* @var array
	*/
	var $uses = array('Tutor','Schedule','Tutorgrade','Tutorsubject','Country','Coresubject','Department','Stream','Course','Stream_subject_mapping');

	/**
	 * Displays a view
	 * @param mixed What page to display
	 * @return void
	 */

	public function profile($tutorProfileId){
		$tutorProfileArray = explode("-",$tutorProfileId);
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
				
		$this->set('tutor',$tutors);
		$this->set('page','single');
		$course = $this->Course->find("list",array('fields'=>array('courseId','courseName')));
		$this->set('course',$course);
		$this->set('selected_department',$selected_department);	
		$sub=$this->Tutorsubject->find('all', array('conditions'=>array('tutor_id'=>$tutorId)));
		$this->set('sub', $sub);
		$this->layout ='tutors';
	}

	public function tutor(){
		$searchInput 	= $this->data['Subject']['subject'];
		$searchInputArr = explode("-",$searchInput);
		
		if($searchInputArr[0] == "stream"){
			$stream = $this->Stream->find("first",array('conditions'=>array('id'=>$searchInputArr[1])));
			$title = "tutor-stream-".$stream["Stream"]["name"];
		}else{
			$subject = $this->Coresubject->find("first",array('conditions'=>array('id'=>$searchInputArr[1])));
			$title = "tutor-subject-".$subject["Coresubject"]["name"];
		}
		// $subject =$this->data['Subject']['subject'];
		$grade =$this->data['Subject']['grades'];
		$grades = array(
			13 =>"Graduate",
			14 =>"PostGraduate",
			15 =>"PHD",
			16 =>"ProfessionalTraining"
		);
		$gradeText = "grade";
		if($grade > 12){
			$grade = $grades[$grade];
			$gradeText = "course";
		}
		$tutorurl = $title."-".$gradeText."-".$grade; 
		$this->redirect('/tutors/online/'.$tutorurl);
	}

	public function online(){
		if(isset($this->request->params["term"]) && !empty($this->request->params["term"])){
			$term = $this->request->params["term"];
			$termsArray = explode("-",$term);
			$subjectDetail = array();	 
			if(count($termsArray)>0){
				$subjectDetail['subject']=$termsArray[2];
				$subjectDetail['grades']=$termsArray[4];
				$grades = array("Graduate"=>13,"PostGraduate"=>14,"PHD"=>15,"ProfessionalTraining"=>16);
				if($grades[$subjectDetail['grades']] > 0){
					$subjectDetail['grades'] = $grades[$subjectDetail['grades']];
				}
				$this->Session->delete('Subject');
			    $this->Session->write('Subject',$subjectDetail);
			}
		} else if($this->data){
			$this->Session->delete('Subject');
			$this->Session->write('Subject',$this->data['Subject']);
			$subjectDetail = $this->Session->read('Subject'); 
		}

		$grade   = $subjectDetail['grades'];
		$subject = $subjectDetail['subject'];
		$this->Tutor->bindModel(
			array('hasMany' => 
				array(
					'Tutorgrade',
					array('className' => 'Tutorgrade',
						'foreignKey'=>false,
						'conditions' => array('Tutorgrade.tutorId = Tutor.id')
					),
					'Tutorsubject',
					array('className' => 'Tutorsubject',
						'foreignKey'=>false,
						'conditions' => array('Tutorgrade.tutor_id = Tutor.id')
					)
				)
			)
		);
		
		$whereArr = array("tutorgrades.gradeId"=>$grade,"tutorsubjects.subject LIKE "=>"%".$subject."%");
		if($termsArray[1] == "stream"){			
			$streams = $this->Stream->find("first",array('conditions'=>array('name'=>$termsArray[2])));
			$str=$streams["Stream"]["id"];
			$whereArr = array("tutorgrades.gradeId"=>$grade,'FIND_IN_SET('.$str.',stream_list)');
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
			$join = array(
				array(
					'table' => 'tutorgrades', 
					'type' => 'INNER',
					'conditions' => array('tutorgrades.tutor_id = Tutor.id')
				),
				array(
					'table' => 'tutorsubjects', 
					'type' => 'INNER',
					'conditions' => array('tutorsubjects.tutor_id = Tutor.id')
				)
			);
	   	}   

	   	$tutors = $this->Tutor->find("all",
			array(
				"joins"		=> $join,
				"order"		=>"id DESC",
				"conditions"=>$whereArr
			)
		);
		$this->set('tutors',$tutors);
		$this->set('grade',$grade);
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
		$this->layout ='tutors';
		//echo $this->request->params["term"]."ssss";exit;
	}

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
		if($this->Session->read('username') && !empty($this->Session->read('username'))){
			$username = $this->Session->read('username');
		}else if($_REQUEST['username']){
			$username = $_REQUEST['username'];
		} 
		if($this->Session->read('email') && !empty($this->Session->read('email'))){
			$email = $this->Session->read('email');
		}else if (isset($_REQUEST['useremail'])){
			$email = $_REQUEST['useremail']; 
		} 
		$usermobile = "";
		if(isset($_REQUEST['usermobile'])){
			$usermobile = $_REQUEST['usermobile'];
		}	
		$schedule["tutiondate"] = $_REQUEST['tutiondate'] ;
		$schedule["tutor_id"]   = $_REQUEST['tutorId']  ;
		$schedule["user_id"] = $this->Session->read('user_id');
		$startTimeHour = ($_REQUEST['startTimeHour'] > 9 )?$_REQUEST['startTimeHour']:"0".$_REQUEST['startTimeHour'];
		$startTimeMin = ($_REQUEST['startTimeMin'] > 9 )?$_REQUEST['startTimeMin']:"0".$_REQUEST['startTimeMin'];
		$schedule["tutiontime"] = $startTimeHour.":".$startTimeMin;
		$result = $this->Schedule->save($schedule);
		if(isset($result['Schedule']['id'])){
			$tutor = $this->Tutor->find("first",array("conditions"=>array("id"=>$schedule["tutor_id"])));
			$tutor_name= $tutor["Tutor"]["name"];
			$mailDetail = array();
			$mailDetail['to']="support@homeworkguru.com";
			$mailDetail['subject']= $username." Wants to Connect with ".$tutor_name;
			$mailDetail['from']   ="support@homeworkguru.com";
			$mailDetail['name']	  =	$username;
			$mailDetail['email']	  =	$email;
			$mailDetail['usermobile']	  =	$usermobile;
			$this->sendMail($mailDetail,$tutor);
			echo $result['Schedule']['id'];exit;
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
		$country_array = $this->Country->find("list",array("fields"=>array("country_name")));
		$this->set('country_array', $country_array);
		$tutorsData = $this->Session->read('User');
		if(!empty($this->data)){
			$userData	=	$this->Tutor->find('first',array('conditions'=>array('OR'=>array('email'=>$this->data['Tutor']['email'], 'phone'=>$this->data['Tutor']['phone']))));
			if(empty($userData) || !empty($tutorsData)){ //		
				$data['Tutor']['password'] 	=   md5($this->data['Tutor']['password']);
				$data['Tutor']['status']	=	1;
				$data['Tutor']['isActive']	=	0;
				$data['Tutor']['name']	    =   $this->data['Tutor']['firstname']." ".$this->data['Tutor']['lastname'] ;
				$data['Tutor']['email']		=   $this->data['Tutor']['email'];
				$data['Tutor']['phone']		=   $this->data['Tutor']['phone'];
				$data['Tutor']['country']	=   $this->data['Tutor']['country'];
				$data['Tutor']['state']		=   $this->data['Tutor']['state'];
				$data['Tutor']['city']	    =   $this->data['Tutor']['city'];
				if(isset($tutorsData['Tutor']['id'])){
					$this->Tutor->id = $tutorsData['Tutor']['id'];
				}
				$tutorResult        = $this->Tutor->save($data);	
				
				if(isset($tutorsData['Tutor']['id'])){
					$tutorResult['Tutor']['id'] = $tutorsData['Tutor']['id'];
				}
				$this->Session->write('User',$tutorResult);
				$this->redirect('aboutme');
			}else{
				$this->Session->setFlash('Email or Mobile Number already Registered');
			}
		}

		if(isset($tutorsData['Tutor']) || !empty($tutorsData['Tutor'])){
			$this->request->data	=	$this->Tutor->find('first',array('conditions'=>array('id'=>$tutorsData['Tutor']['id'])));
			$name   = $this->request->data["Tutor"]["name"]; 
			$name_arr = explode(" ",$name);
			$this->request->data["Tutor"]["firstname"] = $name_arr[0];
			$this->request->data["Tutor"]["lastname"] = $name_arr[1];		
		}
	}

	public function myservices(){
		$this->layout ='tutors';
		$tutorsData = $this->Session->read('User');
		if(!isset($tutorsData['Tutor']) || empty($tutorsData['Tutor'])){
			$this->redirect('myAccount');
		}
		if(!empty($this->data)){
			$data = [];	
			$data['Tutor']['helpType']	    		=   $this->data['helpType'] ;
			$data['Tutor']['chargespriority']		=   $this->data['chargespriority'];
			$data['Tutor']['havPenTablet']			=   $this->data['havPenTablet'];
			$data['Tutor']['sessionDelivery']	    =   implode(",",$this->data['Tutor']['sessionDelivery']);
			$data['Tutor']['selectCurrency']		=   $this->data['currency'];
			$data['Tutor']['chargesPerHour']	    =   $this->data['Tutor']['chargesPerHour'];
			$data['Tutor']['chargesPerWord']	    =   $this->data['Tutor']['chargesPerWord'];		
			$this->Tutor->id = $tutorsData['Tutor']['id'];
			$updatedId = $this->Tutor->save($data);
			$this->Session->setFlash('Thankyou!!');
			$this->redirect('thankyou');
		}
		if(isset($tutorsData['Tutor']) || !empty($tutorsData['Tutor'])){
			$this->request->data	=	$this->Tutor->find('first',array('conditions'=>array('id'=>$tutorsData['Tutor']['id'])));		
		}
	}

	public function thankyou(){
		$this->layout ='tutors';
		$tutorsData = $this->Session->read('User');
	}

	public function aboutme(){
		$this->layout ='tutors';
		$tutorsData = $this->Session->read('User');
		if(!isset($tutorsData['Tutor']) || empty($tutorsData['Tutor'])){
			$this->redirect('myAccount');
		}

		if(!empty($this->data)){
			//print_r($this->request->data);
			//die;
			$uploads_dir 		  = 'resume';
			if ($this->data['Tutor']['tutorResume']['error'] == 0 && !empty($this->data['Tutor']['tutorResume'])) {
				$tmp_name        =  $this->data['Tutor']['tutorResume']["tmp_name"];
				$filename 	     =	$this->data['Tutor']['tutorResume']["name"];
				$names	         =	explode(".",$filename);
				$resumeName	     =	$names[0]."_".time().".".$names[1];							
				move_uploaded_file($tmp_name, "$uploads_dir/$resumeName");
				$data['Tutor']['file']				=	$resumeName;
			}
			$file                 = $this->data[Tutor]['tutorImage'];
			$image 	            = addslashes($file['tmp_name']);
			$image_name           = time()."_".addslashes($file['name']);
			$image_size           = getimagesize($file['tmp_name']);
			$uploads_tutorImage   = 'img/images/tutorImage/';
			$image_name = str_replace(' ', '_', $image_name);
			$target_file          = $uploads_tutorImage . basename($image_name);
			$checkForFile = isset($this->data[Tutor]['tutorImage']['name']) && !empty($this->data[Tutor]['tutorImage']['name']);
			echo $checkForFile;
			if ($checkForFile && $image_size==FALSE){
				$this->Session->setFlash('Image File is not valid . Please try again');
		  	}else{			
				/*if ($checkForFile && !move_uploaded_file($file['tmp_name'], $target_file)) {
					$this->Session->setFlash('Sorry, there was an error uploading your file. Please try again');
			  	} else {*/
					if(isset($file['name']) && !empty($file['name'])){
						$data['Tutor']['tutorImage']	=   $image_name;
					}				
					$data['Tutor']['description']	    =   $this->data['Tutor']['description'];
					$data['Tutor']['qualification']	    =   $this->data['Tutor']['qualification'];
					$data['Tutor']['passing_year']	    =   $this->data['passing_year'];
					$data['Tutor']['academicExp']		=   $this->data['Tutor']['academicExp'];
					$data['Tutor']['industryExp']		=   $this->data['Tutor']['industryExp'];
					$data['Tutor']['jobprofile']	    =   $this->data['Tutor']['jobprofile'];
					$data['Tutor']['course']	    	=   $this->data['Tutor']['course'];
					$this->Tutor->id = $tutorsData['Tutor']['id'];
					$updatedId = $this->Tutor->save($data);
					$this->redirect('mysubjects');				
				//}			
			}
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
		$this->set('course',$course);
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

	public function getStream($dept){
		//$this->layout ='ajax';
		$this->loadmodel('Stream');
		$streams = $this->Stream->find("list",array('conditions'=>array('deptId'=>$dept)));
		$stream_arr = [];
		$i = 0;
		$optionHtml = "";
		foreach($streams as $k=>$v){
			$optionHtml .= "<option value = $k >$v</option>";
		}
		echo $optionHtml;
		//die;
		exit;
	}

	public function login(){
		$this->layout ='tutors';
		if($this->data){
			$tutors = $this->data["Tutor"];
			$password = md5($tutors["password"]);
			$tutorResult = $this->Tutor->find("first",array("conditions"=>array("AND"=>array("password"=>$password,"OR"=>array("email"=>$tutors['username'],"phone"=>$tutors['username'])))));
			if(!empty($tutorResult)){
				$this->Session->write('User',$tutorResult);
				$this->redirect('aboutme');
			}else{
				$this->Session->setFlash('Please enter correct username or password');
			}
		}
		if(!empty($this->Session->read('User'))){
			$this->redirect('aboutme');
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

	public function updateImage(){
		$file                 = $this->data['Tutor']['tutorImage'];
		$image 	            = addslashes($file['tmp_name']);
		$image_name           = time()."_".addslashes($file['name']);
		$image_size           = getimagesize($file['tmp_name']);
		$uploads_tutorImage   = 'img/images/tutorImage/';
		$image_name = str_replace(' ', '_', $image_name);
		$target_file          = $uploads_tutorImage . basename($image_name);
		$checkForFile = isset($this->data[Tutor]['tutorImage']['name']) && !empty($this->data[Tutor]['tutorImage']['name']);
		if ($checkForFile && $image_size==FALSE){
		  	$this->Session->setFlash('Image File is not valid . Please try again');
		}else{			
		  	if (move_uploaded_file($file['tmp_name'], $target_file)) {
			  	if(isset($file['name']) && !empty($file['name'])){
					$data['Tutor']['tutorImage']	=   $image_name;
			  	}
				$this->Tutor->id = $tutorsData['Tutor']['id'];
				$updatedId = $this->Tutor->save($data);
			}
		}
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
		$a 		= base64_decode($_REQUEST['link']);
		$data 	= explode("|", $a);
		$tutoremail = $data[0];
		$link	= "https://www.homeworkguru.com/tutors/forgetpassword?code=".$_REQUEST['link'];
		//$to       = $tutoremail; 
		//$from     = "support@homeworkguru.com"; 
		//$subject  = "Reset Password";  
		$username = $data[3];
		/*$headers  = "From: $from\r\n"; 
	    $headers .= "Content-type: text/html\r\n";
		$tutorName = $data[3];*/
		
		$logo = "<a href='https://www.homeworkguru.com/' style='text-align:center' ><img src='https://homeworkguru.com/img/logo2.png' class='img-responsive' alt='Homework Guru' title='Homework Guru' /></a>";
		$txt = $logo.'<h5>This email is sent for reset password by click on </h5><a href="'.$link.'" style="text-align:center" >'.$link.'</a><h5>link</h5>';
		$email = new CakeEmail();
		$email->from(array("support@homeworkguru.com"=> "Homework Guru"));
		$email->to($tutoremail); 
		$email->emailFormat('html');
		$email->subject('Reset Password');
		$email->send($txt); 
		//$mainFlag = mail($to,$subject,$txt,$headers);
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

	
	
	
	
	
	
	
	
	
	
}


