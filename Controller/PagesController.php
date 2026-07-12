<?php
ob_start();
require_once APP . 'Config/class.phpmailer.php';
require_once APP . 'Config/config.php';

/**
 * Static content controller.
 
 *
 * This file will render views from views/pages/
 *
 * PHP 5
 *
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @package       app.Controller
 * @since         CakePHP(tm) v 0.2.9
 * @license       MIT License (http://www.opensource.org/licenses/mit-license.php)
 */
App::uses('AppController', 'Controller','CakeEmail');

/**
 * Static content controller
 *
 * Override this controller by placing a copy in controllers directory of an application
 *
 * @package       app.Controller
 * @link http://book.cakephp.org/2.0/en/controllers/pages-controller.html
 */
 
class PagesController extends AppController {

/**
 * Controller name
 *
 * @var string
 */
	var $helpers=array('Html','Js','Form','Ajax','Session');
	var $name = 'Pages';
	var $components=array('Session','RequestHandler','Email');
	

/**
 * This controller does not use a model
 *
 * @var array
 */
	var $uses =array('Tutor','Thesis','User','Page','Subject','Tutorgrade','Tutorsubject','Coresubject','Course','Help','Stream','Department','Product');


/**
 * Displays a view
 *
 * @param mixed What page to display
 * @return void
 */
 	 
function customQuery(){
	$sql= 'update pages set category = 4 where id IN (91,92,93,94,95,96,97,98,99,100,101,102,103,104,105,106,107,108,109,110,111,112);';
	$data = $this->Page->query($sql);	 
	exit;
}

 	public function admin_addPage() {
		 $this->layout  =  "adminDefault";
		 	$this->loadModel('Pagesubject');
		 	$this->loadModel('Help');
		 	$this->loadModel('Keyword');
		 	$this->loadModel('Pagekeyword');
		 	$this->loadModel('Pageservice');
		$departments 	= $this->Department->find("list");
		$this->set("departments",$departments);
		$keywords 	= $this->Keyword->find("list",array('fields'=>array('id','keyword')));
		$this->set("keywords",$keywords);
		$helps 	= $this->Help->find("list",array('fields'=>array('id','help_name')));
		$this->set("helps",$helps);
		
		$department = 1;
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
	 	if(!empty($this->data)){
			//print_r($this->data);die;
			$grades = implode(",", $this->data['Page']['grade_id']);
			$this->data['Page']['grade']=$grades;
			
			 $this->Page->save($this->data);
			 $leadId=$this->Page->getLastInsertId();
			 $this->Pagesubject->deleteAll(array('page_id' => $lead_id), false);
				foreach($this->data['subject'] as $subject){
				$this->Pagesubject->query("INSERT INTO pagesubjects (page_id, subject)
				VALUES ($leadId, '$subject')");
				}
			 foreach($this->data['helps'] as $service){
				$this->Pageservice->query("INSERT INTO pageservices (page_id, services)
				VALUES ($leadId, '$service')");
				}
				foreach($this->data['keywords'] as $keyword){
				$this->Pagekeyword->query("INSERT INTO pagekeywords (page_id, keywords)
				VALUES ($leadId, '$keyword')");
				}
			 $this->redirect('/admin/pages/viewPage');
		 }
		 $pageCategory = array(1=>"Thesis Help",2=>"Homework Help",3=>"Online Tutoring",4=>"Exam Preparations",5=>"Admission Help",6=>"Research Paper Help");
		$this->set('pageCategory',$pageCategory);
	}
	
	function pageDetails($id=NULL){
	    //echo "123--> ";print_r($id);die;
		$this->layout ='homenew';
		$this->loadModel('Pagesubject');
		$this->loadModel('Page');
		$this->loadModel('Stream');
		$this->loadModel('Pageservice');
		$this->loadModel('Department');
		$this->loadModel('Pagekeyword');
		$this->loadModel('Country');
			$this->loadModel('Question');
			$this->loadModel('StreamSubjectMapping');
			$this->loadModel('Coresubject');
			//	Configure::write('debug', 2);


            // code added new 
            $tutorsData = $this->Session->read('User');
		$tutor_id_set = $tutorsData["Tutor"]["id"];
		$tutor_id_name = $tutorsData["Tutor"]["name"];

		
// 		print_r($tutorsData["Tutor"]["id"]);die;
		if(!empty($tutor_id_set)){
		   
			$this->Session->write('tutor_id',$tutor_id_set);
			
			$tutor_stream_id = $tutorsData["Tutor"]["stream"];
			//print_r($tutor_stream_id);die;
			$stream_name=$this->Stream->find('all',array('conditions'=>array('id'=>$tutor_stream_id)));
			
// 			$subject_name=$this->Tutorsubject->find('all',array('conditions'=>array('tutor_id'=>$tutor_id_set)));
// 			$subjectNames = array();
// 				// Iterate through the results to extract subject names
// 				foreach ($subject_name as $record) {
// 					// Access the subject field in each record and add it to the $subjectNames array
// 					$subjectNames[] = $record['Tutorsubject']['subject'];
// 				}			
		
		    $pageData=$this->Page->find('first',array('conditions'=>array('status'=>1,'name'=>str_replace("-"," ",$id))));
			$question_name = $pageData['Page']['name'];

			$questioncommentcount = $this->Page->find('first', [
			        'conditions' => ['name' => $question_name ],
			        'fields' => ['comment_count']
		    ]);

			$page_idsss = array();

			$page_ids = $this->Page->find('all', [
			    'conditions' => ['stream' => $tutor_stream_id],
			    'fields' => ['id']
			]);
			//print_r($page_ids);die;
			foreach ($page_ids as $page_id) {
				$page_idsss[] = $page_id['Page']['id'];
			}

                 $content = $this->Page->find('all', [
			        'conditions' => ['id' => $page_idsss],
			        'fields' => ['id', 'name', 'content','comment_count']
			    ]);
			    
		    $streams = $this->Stream->find("list");	
			$this->set("streams",$streams);
			
		//	print_r($page_idsss);die;			
	        $this->set('stream_name',$stream_name);
			$this->set('content',$content);
			$this->set('tutor_id_set',$tutor_id_set);
			$this->set('tutor_id_name',$tutor_id_name);
			$this->set('questioncommentcount',$questioncommentcount);
		



		}
            // end
		$pageData=$this->Page->find('first',array('conditions'=>array('status'=>1,'name'=>str_replace("-"," ",$id))));
			//	print_r($id);

		$question_name = $pageData['Page']['name'];

		$questioncommentcount = $this->Page->find('first', [
		        'conditions' => ['name' => $question_name ],
		        'fields' => ['comment_count']
	    ]);
    	$this->set('questioncommentcount',$questioncommentcount);
    	
    	
		//department name for keyword
		$department=$this->Question->find('all',array('conditions'=>array('question'=>$pageData['Page']['meta_title'])));
		$dep_id = $department[0]['Question']['dep_id'];
		$department_name=$this->Department->find('list',array('conditions'=>array('id'=>$dep_id)));
		$this->set('keywords_for_layout',$department_name);
		//end 

       $ids=$pageData['Page']['id'];
		$this->set('title_for_layout',$pageData['Page']['meta_title']);
		$keywords=$this->Pagekeyword->find('all',array('conditions'=>array('page_id'=>$ids)));
		$keywords_for_layout = $keywords[0]['Pagekeyword']['keywords'];
		$this->set('keywords_for_layout',$keywords_for_layout);

	
	//	$this->set('keywords_for_layout',$pageData['Page']['meta_title']);
		$this->set('meta_description',$pageData['Page']['description']);
		$this->set('pageCategory',$pageData['Page']['category']);
		$this->set('pageName',$pageData['Page']['name']);
	
		$subjects = $this->Coresubject->find('list');
		$streams  = $this->Stream->find("list");
		$sub=$this->Pagesubject->find('all',array('conditions'=>array('page_id'=>$ids)));
		$this->set("sub",$sub);
	
		$services=$this->Pageservice->find('all',array('conditions'=>array('page_id'=>$ids)));
		$this->set("services",$services);
		$keywords=$this->Pagekeyword->find('all',array('conditions'=>array('page_id'=>$ids)));
		$this->set("keywords",$keywords);
		$subjectsWithPrefix1 = array(""=>" Select Subject");
		foreach ($subjects as $key => $value) {
			$subjectsWithPrefix1[$value] = $value;
		}
		$streamsWithPrefix1 = array();
		foreach ($streams as $key => $value) {
			$streamsWithPrefix1[$value] = $value;
		}

	    $subjectAndStream1 = array_merge($subjectsWithPrefix1,$streamsWithPrefix1);
		$this->set("subjectAndStream1",$subjectAndStream1);
		
		
		$country_data=$pageData['Page']['country'];
       if(!empty($country_data)){
        $country_id[]=explode(",",$pageData['Page']['country']);
			$k=0;$mm=array();
							while($k<(count($country_id)))  
							 {
								 array_push($mm,$country_id[$k]);
						   
							 $k++;
							   }
		 $idAll = "'" . implode ( "', '", $mm[0] ) . "'";
		$countries = $this->Country->query("select country_name from countries where country_id IN($idAll)");	
	   }
	   else{
		   $countries='';
	   }
		
		$this->set('countries', $countries);
		 if(!empty($sub)){
			$k=0;$mm1=array();
							while($k<(count($sub)))  
							 {
								 array_push($mm1,$sub[$k]['Pagesubject']['subject']);
						  
							 $k++;
							   }
							   
		 $idAll1 = "'" . implode ( "', '", $mm1 ) . "'";
		
		$subb_id = $this->Coresubject->query("select GROUP_CONCAT(id) as id from coresubjects where name IN($idAll1)");	
	   }
	   else{
		   $sub='';
	   }
	$this->set('subb_id', $subb_id);
	$subb_id_det=$subb_id[0][0]['id'];
	if(!empty($subb_id_det)){
    $ques_add = $this->Question->query("select question from questions where subject_id IN($subb_id_det)");	
	$this->set('ques_add', $ques_add);
	}
		$msg	='';
		
			if(!empty($this->data)){
				$uploads_dir 		  = 'resume';
				$uploads_tutorImage   = 'img/images/tutorImage';
				$filename	          = ''; $resumeName	='';
				$startTimeHour        = $this->data['Tutor']['startTimeHour'];
				$startTimeMin         = $this->data['Tutor']['startTimeMin'];
				$endTimeHour          = $this->data['Tutor']['endTimeHour'];
				$endTimeMin           = $this->data['Tutor']['endTimeMin'];
				$startTimeHour        = ($startTimeHour > 9 ) ?$startTimeHour:"0".$startTimeHour;  
				$startTimeMin         = ($startTimeMin  > 9 ) ?$startTimeMin :"0".$startTimeMin; 
				$endTimeHour          = ($endTimeHour   > 9 ) ?$endTimeHour  :"0".$endTimeHour ; 
				$endTimeMin           = ($endTimeMin    > 9 ) ?$endTimeMin   :"0".$endTimeMin  ;
				$imageName 			  = "";
				
				
				if ($this->data['Tutor']['file']['error'] == 0 && !empty($this->data['Tutor']['file'])) {
					$tmp_name        =  $this->data['Tutor']['file']["tmp_name"];
					$filename 	     =	$this->data['Tutor']['file']["name"];
					$names	         =	explode(".",$filename);
					$resumeName	     =	$names[0]."_".time().".".$names[1];							
					move_uploaded_file($tmp_name, "$uploads_dir/$resumeName");
				}
				
				if ($this->data['Tutor']['tutorImage']['error'] == 0 && !empty($this->data['Tutor']['tutorImage'])) {
					$tmp_name        =  $this->data['Tutor']['tutorImage']["tmp_name"];
					$filename 	     =	$this->data['Tutor']['tutorImage']["name"];
					$names	         =	explode(".",$filename);
					$imageName	     =	$names[0]."_".time().".".$names[1]; 
					if(in_array($names[1],array("png","jpg","jpeg"))){
						$res = move_uploaded_file($tmp_name, "$uploads_tutorImage/$imageName");
					} else{
						$this->Session->setFlash("Please Upload Image Only in png or jpg format");
					}
				}



				$data['Tutor']['email']				=	$this->data['Tutor']['email'];
				$data['Tutor']['grade']				=	implode(",",$this->data['Tutor']['grade']);
				$data['Tutor']['name']				=	$this->data['Tutor']['name'];
				$data['Tutor']['subject']			=	$this->data['Tutor']['subject'];
				$data['Tutor']['agree']				=	$this->data['Tutor']['agree'];
				$data['Tutor']['phone']				=	$this->data['Tutor']['phone'];
				$data['Tutor']['country']			=	$this->data['Tutor']['country'];
				$data['Tutor']['timezone']			=   $this->data['Tutor']['timezone'];
				$data['Tutor']['qualification']		=	$this->data['Tutor']['qualification'];
				$data['Tutor']['degree']		=	$this->data['Tutor']['degree'];
				
				$data['Tutor']['type1']				=	$this->data['type'];				
				$data['Tutor']['status']			=	0;
				$data['Tutor']['user_id']			=	$this->Session->read('user_id');
				$data['Tutor']['charges']			=	$this->data['Tutor']['charges'];
				$data['Tutor']['description']		=	$this->data['Tutor']['description'];
				$data['Tutor']['tutorImage']		=	$this->data['Tutor']['tutorImage'];
				$data['Tutor']['startTime']			=	$startTimeHour .':'. $startTimeMin;
				$data['Tutor']['endTime']			=	$endTimeHour   .':'. $endTimeMin;
				$data['Tutor']['tutorImage']		=	$imageName;
				$data['Tutor']['file']				=	$resumeName;

				$email      = new CakeEmail();
				$name		=	$this->Session->read('username');
				$userEmail	=	$this->Session->read('email');
				$email->from(array($data['Tutor']['email']=> $data['Tutor']['name']));
				$email->to('support@homeworkguru.com');
				$email->subject('New Resume Upload');
				$tutorId = $this->Tutor->save($data);
				if($tutorId > 0){
					$this->saveTutorGrades($tutorId,$this->data['Tutor']);
				}
				
				#$this->Session->setFlash(__('Thanks for submit your resume.'));
				$msg	=	'Thank for your submission.Our academic team will get back to you with further details.';
                echo    "<script>alert('Thank you for your job application.We will get back to you shortly');</script>";
                $this->render('career');
				
		}
		$this->set('msg',$msg);
		$this->set('pageId',$id);
		$subjects =  $this->Coresubject->find('list');
		$subjects = array_map(function($subjects){
			return '"'.$subjects.'"';
		}, $subjects);
		$subjects = implode(",",$subjects);
		$this->set("subjects",$subjects);
        
		
		if($id =="Careers"){
			$this->render('career');
		}elseif($id =="sitemap"){
			
			$pageData	=	 $this->Page->find('all',array('conditions'=>array('status'=>1)));
			
			$this->set('title_for_layout',$pageData['Page']['meta_title']);
			$this->set('keywords_for_layout',$pageData['Page']['meta_title']);
			$this->set('meta_description',$pageData['Page']['description']);
			$this->set('pageData',$pageData);	
			$this->render('sitemap');
		}else{
		
			$this->set('pageData',$pageData);
		
        $find_search=$pageData['Page']['stream'];
        if(!empty($find_search)){
			$streamidss=$this->StreamSubjectMapping->query("select GROUP_CONCAT(stream_subject_mappings.subjectId) as subjectid from stream_subject_mappings where stream_subject_mappings.subjectId IN(SELECT coresubjects.id FROM coresubjects left join subjects on subjects.topics=coresubjects.name group by coresubjects.id) AND stream_subject_mappings.streamId IN ($find_search)");
			$this->set("streamidss",$streamidss);	
			$subjects_id=$streamidss[0][0]['subjectid'];
		
			$questions = $this->Subject->query("select subjects.title from subjects left join coresubjects on coresubjects.name=subjects.topics left join streams on streams.name=subjects.topics where (coresubjects.id IN($subjects_id)) OR (streams.id IN($find_search)) order by subjects.id desc");
			$this->set("questions",$questions);	
				//echo "<pre>";print_r($questions);
        	//die;
			$searchs=$this->Tutor->query("SELECT * from tutors where FIND_IN_SET($find_search, stream_list) order by id desc limit 9");
			$this->set("searchs",$searchs);
        }
		}
	}
	private function saveTutorGrades($tutorsId,$tutorData){
		$grades   = $tutorData['grade'];
		$tutorId  = $tutorsId['Tutor']['id'];
		$subjects = explode(",",$tutorData['subject']); 
		foreach($grades as $grade){
			$gdata = array();
			$gdata["tutor_id"]=$tutorId;
			$gdata["gradeId"]=$grade;
			$this->Tutorgrade->create();
			$this->Tutorgrade->save($gdata);
		}
		foreach($subjects as $subject){
			$sdata = array();
			$sdata["tutor_id"]=$tutorId;
			$sdata["subject"]=$subject;
			$this->Tutorsubject->create();
			$this->Tutorsubject->save($sdata);
		}
	}
	public function admin_viewPage() {
		$this->layout  =  "adminDefault";
		$this->loadModel('Page');

	if(!empty($this->data)){
		$search=$this->data['search'];	
		$this->paginate = array(
		'conditions' => array('name LIKE' => $search.'%'),
				'order' => 'id desc',
        		'limit' => 20
    	);
    	$pageData	=	 $this->paginate('Page');
		#pr($pageData);
		//$pageData = $this->Page->find("all");
		$this->set('page',$pageData);
		
			}else{
		$this->paginate = array(
						'order' => 'id desc',
						'limit' => 20
				);
			}
		$pageData	=	 $this->paginate('Page');
		#pr($pageData);
		//$pageData = $this->Page->find("all");
		$this->set('page',$pageData);
		
	
	
	}
	public function admin_viewTutors($status=1) {
	   
		$this->layout  =  "adminDefault";
		$this->loadModel('Tutor');
		$this->loadModel('Country');
		$country_array = $this->Country->find("list",array("fields"=>array("country_name")));
		$course_array = $this->Course->find("list",array("fields"=>array("courseId","courseName")));
		//echo "<pre	>";	print_r($course_array);exit;
			$this->Tutor->bindModel(
			array('hasMany' => 
					array(
					  'Tutorsubject',
						array('className' => 'Tutorsubject',
							'foreignKey'=>false,
							'conditions' => array('Tutorgrade.tutor_id = Tutor.id')
						)
						)
					)
				);
				


		$this->paginate = array(
		    'conditions' => array('status' => $status),
			'order' => 'id desc',
            'limit' => 10
    	);
    
		$page	=	 $this->paginate();

		$streams = $this->Stream->find("list");
		$departments = $this->Department->find("list");
		$tutorIds = array();

		foreach ($page as $tutor) {
    		if (isset($tutor['Tutor']['id'])) {
        		$tutorIds[] = $tutor['Tutor']['id'];
    		}
		}
	
		$tutorData = $this->Tutor->find('all', array(
    		'conditions' => array('Tutor.id' => $tutorIds),
    		'fields' => array('Tutor.id', 'Tutor.pincode') // Adjust fields as needed
		));	

		$pincodeData = array();
	    foreach ($tutorData as $data) {
	        $pincodeData[$data['Tutor']['id']] = $data['Tutor']['pincode'];
	    }

		$this->set(compact('page','country_array','course_array','streams','departments','pincodeData'));
	
	}
	public function admin_editPage($id=NULL) {
		$this->layout  =  "adminDefault";
		$this->loadModel('Pagesubject');
		$this->loadModel('Pageservice');
		$this->loadModel('Pagekeyword');
		$this->loadModel('Department');
		$this->loadModel('Stream');
		$this->loadModel('Keyword');
			$this->loadModel('Help');
		$this->loadModel('Coresubject');
		$this->loadModel('Subject');
		$this->loadModel('StreamSubjectMapping');
			$this->loadModel('Grade');
			$this->loadModel('Country');
			$departments 	= $this->Department->find("list");
		$this->set("departments",$departments);
		$department = 1;
		$streams = $this->Stream->find("list");	
		$this->set("streams",$streams);
		$country_array = $this->Country->find("list",array("fields"=>array("country_id","country_name")));
		$this->set('country_array', $country_array);
			$keyword_array = $this->Keyword->find("list",array("fields"=>array("keyword","keyword")));
		$this->set('keyword_array', $keyword_array);
		$service_array = $this->Help->find("list",array("fields"=>array("help_name","help_name")));
		$this->set('service_array', $service_array);
			$courses = $this->Course->find("list",array('fields'=>array('courseId','courseName')));
				$this->set("courses",$courses);
				
			$selected_subject = $this->Pagesubject->find("all",array('conditions'=>array('page_id'=>$id)));	
		$k=0;$mys=array();
							while($k<(count($selected_subject)))  
							 {
								 array_push($mys,$selected_subject[$k]['Pagesubject']['subject']);
						   
							 $k++;
							   }
		$this->set('mys', $mys);
		
		$selected_service = $this->Pageservice->find("all",array('conditions'=>array('page_id'=>$id)));	
		$k=0;$myservice=array();
							while($k<(count($selected_service)))  
							 {
								 array_push($myservice,$selected_service[$k]['Pageservice']['services']);
						   
							 $k++;
							   }
		$this->set('myservice', $myservice);
		$selected_keyword = $this->Pagekeyword->find("all",array('conditions'=>array('page_id'=>$id)));	
		$k=0;$mykeyword=array();
							while($k<(count($selected_keyword)))  
							 {
								 array_push($mykeyword,$selected_keyword[$k]['Pagekeyword']['keywords']);
						   
							 $k++;
							   }
		$this->set('mykeyword', $mykeyword);
	//	print_r($mykeyword);die;
		$pageData	=	 $this->Page->find('first',array('conditions'=>array('id'=>$id)));
		$this->set('page',$pageData);
		  $find_search=$pageData['Page']['stream'];
        if(!empty($find_search)){
			$streamidss=$this->StreamSubjectMapping->query("select GROUP_CONCAT(stream_subject_mappings.subjectId) as subjectid from stream_subject_mappings where stream_subject_mappings.subjectId IN(SELECT coresubjects.id FROM coresubjects left join subjects on subjects.topics=coresubjects.name group by coresubjects.id) AND stream_subject_mappings.streamId IN ($find_search)");
			$this->set("streamidss",$streamidss);	
			$subjects_id=$streamidss[0][0]['subjectid'];
		
			$questions = $this->Subject->query("select subjects.title from subjects left join coresubjects on coresubjects.name=subjects.topics left join streams on streams.name=subjects.topics where (coresubjects.id IN($subjects_id)) OR (streams.id IN($find_search)) order by subjects.id desc");
			$this->set("questions",$questions);
			foreach($questions as $k=>$v){
				$val=$v['subjects']['title'];
				$optionHtml .= "<p>$val</p>";
			}
			 $this->set('optionHtml',$optionHtml);
		}
	/*	$grades=$pageData['Page']['grade'];
         
		$gradesss = $this->Grade->query("select * from grades where id IN($grades)");	
		$k=0;$grad=array();
							while($k<(count($gradesss)))  
							 {
								 array_push($grad,$gradesss[$k]['grades']['name']);
						   
							 $k++;
							   }
		$this->set('grad', $grad);*/
	
		if(!empty($this->data)){
		   
			$id=$this->data['Page']['id'];
			
			 	$country = implode(",", $this->data['countrys']);
			$grades = implode(",", $this->data['Page']['grade_id']);
			 	$grades = implode(",", $this->data['Page']['grade_id']);
			$this->data['Page']['grade']=$grades;
		
			 $this->Page->save($this->data);
			 	$this->Page->query("update pages set grade='$grades' where id=$id");
			 	$this->Page->query("update pages set country='$country' where id=$id");
			 $this->Pagesubject->deleteAll(array('page_id' => $id), false);
				foreach($this->data['subject'] as $subject){
				$this->Pagesubject->query("INSERT INTO pagesubjects (page_id, subject)
				VALUES ($id, '$subject')");
				}
			 $this->Pageservice->deleteAll(array('page_id' => $id), false);
				foreach($this->data['helps'] as $service){
				$this->Pageservice->query("INSERT INTO pageservices (page_id, services)
				VALUES ($id, '$service')");
				}
			 $this->Pagekeyword->deleteAll(array('page_id' => $id), false);
				foreach($this->data['keywords'] as $keyword){
				$this->Pagekeyword->query("INSERT INTO pagekeywords(page_id, keywords)
				VALUES ($id, '$keyword')");
				}
			$this->redirect('/admin/pages/viewPage');
		}
		$pageCategory = array(1=>"Thesis Help",2=>"Homework Help",3=>"Online Tutoring",4=>"Exam Preparations",5=>"Admission Help",6=>"Research Paper Help");
		$this->set('pageCategory',$pageCategory);
	}
	public function admin_editTutor($id=NULL) {
		$this->layout  =  "adminDefault";
		$pageData	=	 $this->Tutor->find('first',array('conditions'=>array('id'=>$id)));
		$this->set('page',$pageData);
		if(!empty($this->data)){
			$this->Tutor->save($this->data);
			$this->redirect('/admin/pages/viewTutor');
		}

	}
	
	public function admin_deletePage($id=NULL) {
		$this->layout  =  "adminDefault";
		$this->Page->delete($id);
		$this->redirect('/admin/pages/viewPage');
	}

	public function admin_deleteTutor($id=NULL) {
		$this->layout  =  "adminDefault";
		$this->Tutor->delete($id);
		$this->redirect('/admin/pages/viewTutors');
	}
	public function admin_enablePage($id = null,$sId=null) {
		$this->layout  =  "adminDefault";
		
		if($sId == 0){
		  $data['Page']['status'] = 0;
		}
		else{
		   $data['Page']['status'] = 1;
		}
		$this->Page->id = $id;
		$this->Page->save($data);
		$this->redirect('/admin/pages/viewPage');
	}

	public function admin_enableTutor($id = null,$sId=null) {
		$this->layout  =  "adminDefault";
		
		if($sId == 0){
		  $data['Tutor']['status'] = 0;
		}
		else{
		   $data['Tutor']['status'] = 1;
		}
		$this->Tutor->id = $id;
		$this->Tutor->save($data);
		$this->redirect('/admin/pages/viewTutors');
	}


	public function admin_viewAssinment() {
		$this->layout  =  "adminDefault";
		$this->loadModel('Subject');

		@$this->paginate = array(
			  'fields' => array(
				'User.username',
				'User.fname',
				'User.lname',
				'User.id',
				'User.country',
				'User.currency',
				'User.email',
				'Subject.*',
			  ),
			  'joins' => array(
				'type' => 'INNER JOIN',
				'table' => 'users',
				'alias' => 'User',
				'conditions' => 'ON (User.id = Subject.user_id)'
			  ),
				'order' => 'Subject.id DESC',
				'limit'=>20
			);
    
		$pageData	=	 $this->paginate('Subject');
		
		$this->set('page',$pageData);
	
	}

	public function admin_viewhelp() {
		$this->layout  =  "adminDefault";
		$this->loadModel('Thesis');

		@$this->paginate = array(
			  'fields' => array(
				'User.username',
				'User.fname',
				'User.lname',
				'User.email',
				'Thesis.*',
			  ),
			  'joins' => array(
				'type' => 'INNER JOIN',
				'table' => 'users',
				'alias' => 'User',
				'conditions' => 'ON (User.id = Thesis.user_id)'
			  ),
				'order' => 'User.id DESC',
				'limit'=>20
			);
    
		$pageData	=	 $this->paginate('Thesis');
		
		$this->set('page',$pageData);
		$courseData	=	$this->Course->find('list',array('fields'=>array('courseId','courseName')));
		$typesOfHelp	=	$this->Help->find('list',array('fields'=>array('help_name')));
		$grade	=	array('1'=>'Class I - X','2'=>'Class XI - XII','3'=>'Bachelors','4'=>'Masters','5'=>'Post Graduate Diploma','6'=>'PhD');

		$this->set(compact('courseData','typesOfHelp','grade'));
	}
	
	public function admin_editAssignment($id=NULL) {
		$this->layout  =  "adminDefault";
		$pageData	=	 $this->Subject->find('first',array('conditions'=>array('id'=>$id)));
		$this->set('page',$pageData);		
		if(!empty($this->data)){
			$this->Subject->save($this->data);
			$this->redirect('/admin/pages/viewAssinment');
		}

	}
	
	public function admin_enableAssignment($id = null,$sId=null) {
		$this->layout  =  "adminDefault";
		
		if($sId == 0){
		  $data['Subject']['status'] = 0;
		}
		else{
		   $data['Subject']['status'] = 1;
		}
		$this->Subject->id = $id;
		$this->Subject->save($data);
		$this->redirect('/admin/pages/viewAssinment');
	}
	
	public function admin_deleteAssignment($id) {
		$this->layout  =  "adminDefault";
               // echo $id;
                $this->Subject->id = $id;
                $this->Subject->delete();
		$this->redirect('/admin/pages/viewAssinment');
	}
	
	public function admin_downloadAssignment($id=NULL) {
		
		$this->layout  =  false;
		$this->loadModel('Subject');

		$pageData	=	$this->Subject->find('first',array('conditions'=>array('id'=>$id)));
		$name	=	$pageData['Subject']['file'];		
		#$file	=	APP . 'uploads' . DS.$name;
		$file	=	'uploads' . DS.$name;
		$mime_type='text/plain';	
		
		if(!is_readable($file)) die('File not found or inaccessible!');
 				 $size = filesize($file);
				 $name = rawurldecode($name);
				 
				 /* MIME type check*/
				 $known_mime_types=array(
					"pdf" => "application/pdf",
					"txt" => "text/plain",
					"doc" => "application/msword",
					"xls" => "application/vnd.ms-excel",
					 );
				 
				 if($mime_type==''){
					 $file_extension = strtolower(substr(strrchr($file,"."),1));
					 if(array_key_exists($file_extension, $known_mime_types)){
						$mime_type=$known_mime_types[$file_extension];
					 } else {
						$mime_type="application/force-download";
					 };
				 };
				 
				 //turn off output buffering to decrease cpu usage
				 @ob_end_clean(); 
				 
				 // required for IE Only
				 if(ini_get('zlib.output_compression'))
				 ini_set('zlib.output_compression', 'Off'); 
				  
				 header('Content-Type: ' . $mime_type);
				 header('Content-Disposition: attachment; filename="'.$name.'"');
				 header("Content-Transfer-Encoding: binary");
				 header('Accept-Ranges: bytes'); 
				 /*non-cacheable */
				 header("Cache-control: private");
				 header('Pragma: private');
				 header("Expires: Tue, 15 May 1984 12:00:00 GMT");
				 
				 // multipart-download and download resuming support
				 if(isset($_SERVER['HTTP_RANGE']))
				 {
					list($a, $range) = explode("=",$_SERVER['HTTP_RANGE'],2);
					list($range) = explode(",",$range,2);
					list($range, $range_end) = explode("-", $range);
					$range=intval($range);
					if(!$range_end) {
						$range_end=$size-1;
					} else {
						$range_end=intval($range_end);
					}
				
					$new_length = $range_end-$range+1;
					header("HTTP/1.1 206 Partial Content");
					header("Content-Length: $new_length");
					header("Content-Range: bytes $range-$range_end/$size");
				 } else {
					$new_length=$size;
					header("Content-Length: ".$size);
				 }
				 
				 /* Will output the file itself */
				 $chunksize = 1*(1024*1024); //you may want to change this
				 $bytes_send = 0;
				 if ($file = fopen($file, 'r'))
				 {
					if(isset($_SERVER['HTTP_RANGE']))
					fseek($file, $range);
				 
					while(!feof($file) && 
						(!connection_aborted()) && 
						($bytes_send<$new_length)
						  )
					{
						$buffer = fread($file, $chunksize);
						print($buffer); //echo($buffer); // can also possible
						flush();
						$bytes_send += strlen($buffer);
					}
				 fclose($file);
				 } else{
				 //If no permissiion
				 die('Error - can not open file.');
				 //die
				die();
				}
				
		$this->autoRender =	false;
       
	}

	public function admin_downloadTutor($id=NULL) {
		
		$this->layout  =  false;
		$this->loadModel('Tutor');

		$pageData	=	$this->Tutor->find('first',array('conditions'=>array('id'=>$id)));
		$name	=	$pageData['Tutor']['file'];		
		#$file	=	APP . 'uploads' . DS.$name;
		$file	=	'resume' . DS.$name;
		$mime_type='text/plain';	
		
		if(!is_readable($file)) die('File not found or inaccessible!');
 				 $size = filesize($file);
				 $name = rawurldecode($name);
				 
				 /* MIME type check*/
				 $known_mime_types=array(
					"pdf" => "application/pdf",
					"txt" => "text/plain",
					"doc" => "application/msword",
					"xls" => "application/vnd.ms-excel",
					 );
				 
				 if($mime_type==''){
					 $file_extension = strtolower(substr(strrchr($file,"."),1));
					 if(array_key_exists($file_extension, $known_mime_types)){
						$mime_type=$known_mime_types[$file_extension];
					 } else {
						$mime_type="application/force-download";
					 };
				 };
				 
				 //turn off output buffering to decrease cpu usage
				 @ob_end_clean(); 
				 
				 // required for IE Only
				 if(ini_get('zlib.output_compression'))
				 ini_set('zlib.output_compression', 'Off'); 
				  
				 header('Content-Type: ' . $mime_type);
				 header('Content-Disposition: attachment; filename="'.$name.'"');
				 header("Content-Transfer-Encoding: binary");
				 header('Accept-Ranges: bytes'); 
				 /*non-cacheable */
				 header("Cache-control: private");
				 header('Pragma: private');
				 header("Expires: Tue, 15 May 1984 12:00:00 GMT");
				 
				 // multipart-download and download resuming support
				 if(isset($_SERVER['HTTP_RANGE']))
				 {
					list($a, $range) = explode("=",$_SERVER['HTTP_RANGE'],2);
					list($range) = explode(",",$range,2);
					list($range, $range_end) = explode("-", $range);
					$range=intval($range);
					if(!$range_end) {
						$range_end=$size-1;
					} else {
						$range_end=intval($range_end);
					}
				
					$new_length = $range_end-$range+1;
					header("HTTP/1.1 206 Partial Content");
					header("Content-Length: $new_length");
					header("Content-Range: bytes $range-$range_end/$size");
				 } else {
					$new_length=$size;
					header("Content-Length: ".$size);
				 }
				 
				 /* Will output the file itself */
				 $chunksize = 1*(1024*1024); //you may want to change this
				 $bytes_send = 0;
				 if ($file = fopen($file, 'r'))
				 {
					if(isset($_SERVER['HTTP_RANGE']))
					fseek($file, $range);
				 
					while(!feof($file) && 
						(!connection_aborted()) && 
						($bytes_send<$new_length)
						  )
					{
						$buffer = fread($file, $chunksize);
						print($buffer); //echo($buffer); // can also possible
						flush();
						$bytes_send += strlen($buffer);
					}
				 fclose($file);
				 } else{
				 //If no permissiion
				 die('Error - can not open file.');
				 //die
				die();
				}
				
		$this->autoRender =	false;
       
	}
	public function sendmail3(){
echo "hisadsa";exit;
	}
	public function sendmail(){
	Configure::write('debug', 2);
	$email2 = new CakeEmail();
	echo "start";//exit;
	$name = "atul jain";
	$userEmail = "jainatul888@gmail.com";
		$email2->from(array("support@homeworkguru.com"=> "atuljain"));
		$email2->to($userEmail); 
		$email2->emailFormat('html'); 
		$email2->subject('Thank you for uploading your assignment.');
		$email2->filePaths  = array('../webroot/uploads/');
		$email2->attachments =array("Issues-192018_1538248599.docx");


		$html_student ="<html><div align='center'><img src='http://homeworkguru.com/img/logo2.png' /></div><br/><h1>Hi ".$name."</h1><p>Thank you for submitting your assignment. Currently our experts are reviewing your question and will get back to you shortly. 
		</p></html>";
		$email2->send($html_student); 
	
echo "done";exit;
}

    ////////////////////////////////my code new start///////////////////////////////////
    public function admin_viewTutorsNew($status=1) {
        //Configure::write('debug', 1);
        $this->loadModel('CityProvince');
		$this->layout  =  "adminDefault";
		
        $subjects = $this->Coresubject->find('list');
        $streams  = $this->Stream->find('list');
        $departments  = $this->Department->find('list');
	    
	    // Prepare subjects and streams with prefixes
	    $subjectsWithPrefix = array(""=>"Subject");
	    foreach ($subjects as $key => $value) {
	        $subjectsWithPrefix["subject-" . $key] = $value;
	    }
	    $streamsWithPrefix = array();
	    foreach ($streams as $key => $value) {
	        $streamsWithPrefix["stream-" . $key] = $value;
	    }
	    $departmentsWithPrefix = array();
	    foreach ($departments as $key => $value) {
	        $departmentsWithPrefix["department-" . $key] = $value;
	    }
	  //  $subjectAndStream = array_merge($subjectsWithPrefix, $streamsWithPrefix,$departmentsWithPrefix);
	   $subjectAndStream = $streamsWithPrefix;
    	   //print_r($subjectAndStream);die;
		    $this->set("subjectAndStream", $subjectAndStream);
		    $this->set('status',$status);
		    
		    // Prepare subjects and streams without prefixes
		    $subjectsWithPrefix1 = array(""=>"Subject");
		    foreach ($subjects as $key => $value) {
		        $subjectsWithPrefix1[$value] = $value;
		    }
		    $streamsWithPrefix1 = array();
		    foreach ($streams as $key => $value) {
		        $streamsWithPrefix1[$value] = $value;
		    }
		    $subjectAndStream1 = array_merge($subjectsWithPrefix1, $streamsWithPrefix1);
	
		    $this->set("subjectAndStream1", $subjectAndStream1);
		    
		    // Prepare subjects and streams (potentially with errors in original)
		    $subjectsWithPrefix2 = array(""=>"Subject");
		    foreach ($subjects as $key => $value) {
		        $subjectsWithPrefix2[$value] = $value;
		    }
		    $streamsWithPrefix2 = array();
		    foreach ($streams as $key => $value) {
		        $streamsWithPrefix2[$value] = $value;
		    }
		    $subjectAndStream2 = array_merge($subjectsWithPrefix2, $streamsWithPrefix2);
		    $this->set("subjectAndStream2", $subjectAndStream2);
		    
		    // Fetch and set types of help
		    $typesOfHelp = $this->Help->find('list', array(
		        'fields' => array('help_name'), 
		        'order' => 'id DESC'
		    ));
		    $this->set(compact('typesOfHelp'));
		    
	       // $cities  = $this->CityProvince->find('list');
    	   // $states  = $this->City->find('list');
    
    	   // $cityArray = array(""=>"city");
    		  //  foreach ($cities as $key => $value) {
    		  //      $cityArray["city-" . $key] = $value;
    		  //  }
            // 	$stateArray = array();
    		  //  foreach ($states as $key => $value) {
    		  //      $stateArray["state-" . $key] = $value;
    		  //  }
    
            // 	  $stateAndCity = array_merge($cities, $states);
            // 	  print_r($stateAndCity);die;
	  
		    // Fetch and filter city array
		  // 	$cityArray = $this->Tutor->find('list', array(
    // 'fields' => array('Tutor.location_city', 'Tutor.location_city'),
    //   'order' => 'location_city asc' 
    //     ));
        //old code start
        /*	$stateArray = $this->Tutor->find('list', array(
		    'fields' => array('Tutor.location_city', 'Tutor.location_city'),
		       'order' => 'Tutor.location_city asc' 
		        ));

		   	$cityArray = $this->Tutor->find('list', array(
		    'fields' => array('Tutor.tutor_city', 'Tutor.tutor_city'),
		       'order' => 'Tutor.tutor_city asc' 
		        ));

		   	$mergedArray = array_merge($stateArray, $cityArray);
		   //	print_r($mergedArray);die;
            $uniqueCityArray = array_unique(array_map('trim', array_map('strtoupper', $mergedArray)), SORT_STRING);

		$trimmedArray = array_map('trim', array_keys($uniqueCityArray));

		// Combine the trimmed keys with the original values to create a new array
		$uniqueCityArray = array_combine($trimmedArray, $uniqueCityArray);

		function removeEntriesWithQuestionMark($array) {
		    // Create a new array to hold the filtered results
		    $filteredArray = [];
		    
		    // Loop through each element in the array
		    foreach ($array as $key => $value) {
		        // Check if the value does not contain '?'
		         if (!preg_match('/^\d/', $value)) {
                // Add the item to the filtered array
                $filteredArray[$key] = $value;
            }
		    }
	    
			    // Return the filtered array
			    return $filteredArray;
		}

		// Apply the function to filter the array
		$filteredArray = removeEntriesWithQuestionMark($uniqueCityArray);
        
      
	  
	//	$this->set('city_array', $filteredArray);
	
	    $myCityDetails = $this->Tutorsubject->query("Select id,province from city_provinces order by province asc");

        
        	//$myCity = $myCityDetails[0]['city_provinces']['province'];
        $filteredArrayNew = [];
      	foreach ($myCityDetails as $cityValue) {

	        $filteredArrayNew[$cityValue['city_provinces']['id']] = $cityValue['city_provinces']['province'];
        } 

	  	//echo "<pre>"; print_r($filteredArrayNew); die;

		$this->set('city_array', $filteredArrayNew); */
	//	old code end
		$city_array = $this->CityProvince->find("list",array("fields"=>array("province","province")));
	$this->set('city_array', $city_array);
	}
	
	public function admin_tutor(){
	    //echo "<pre>"; print_r($this->data);die;
		$searchInput 	= $this->data['Subject']['subject'];
		$searchCity 	= $this->data['Subject']['city'];
        $status = $this->data['status'];
		$get_city = ltrim($searchCity);
	  	$fetch_city=str_replace(" ","_",$get_city);
		$searchInputArr = explode("-",$searchInput);
		if($searchInputArr[0] == "stream"){
		
			$stream = $this->Stream->find("first",array('conditions'=>array('id'=>$searchInputArr[1])));
			$stream_str=$stream["Stream"]["name"];
			$fetch_stream=str_replace(" ","_",$stream_str);
		
		  $title = "tutor-stream-".$fetch_stream;
		}else{
		      
			$subject = $this->Coresubject->find("first",array('conditions'=>array('id'=>$searchInputArr[1])));
			
			$sub_str=$subject["Coresubject"]["name"];
			$fetch_subject=str_replace(" ","_",$sub_str);
		
			//old////$title = "tutor-subject-".$subject["Coresubject"]["name"];
			$title = "tutor-subject-".$fetch_subject;
			
		}
	
       //$tutorurl = $title."-in-".$fetch_city;
       
      // $tutorurl = $searchCity.'-'.$searchInputArr[1];
      $param = ($status==2) ? '/2' : '';
      
       $tutorurl = "tutor-stream-".$fetch_stream."-in-".$fetch_city.$param;
	
	 return $this->redirect(['action' => 'online/'.$tutorurl]);

	}
	
/*	public function admin_online(){
	   // Configure::write('debug', 1);
		$this->layout  =  "adminDefault";
        $this->loadModel('City');
	    $this->loadModel('Country');
	    $this->loadModel('Tutor');
	   print_r($this->request->params);die;
		if(isset($this->request->params['pass'][0]) && !empty($this->request->params['pass'][0])){
			$term = $this->request->params['pass'][0];
			$termsArray = explode("-",$term);
    		$typo=$termsArray[1];
    	//	print_r($typo);die;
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
							'conditions' => array('Tutorgrade.tutor_id = Tutor.id')
						)
					)
				)
			);
		if($subject == ''){
		 
			$whereArr = array(
                'OR' => array(
                    'Tutor.location_city' => $city_value,
                    'Tutor.tutor_city' => $city_value
                ),
              
            );

		}else{
				//$whereArr = array("tutorsubjects.subject LIKE "=>"%".$subject."%","Tutor.location_city"=>$city_value,"Tutor.city !=" =>'');
				$whereArr = array(
                    'tutorsubjects.subject LIKE' => '%' . $subject . '%',
                    'OR' => array(
                        'Tutor.location_city' => $city_value,
                        'Tutor.tutor_city' => $city_value
                    ),
                   
                );
                $join = array(
    						array(
    							'table' => 'tutorsubjects', 
    							'type' => 'INNER',
    							'conditions' => array('tutorsubjects.tutor_id = Tutor.id')
    						)
    					);
              
				if($termsArray[1] == "stream"){	
				  
			    $termsArray[2]=str_replace("_"," ",$termsArray[2]);
			    $sub_str=$termsArray[2];
			    $this->set('sub_str',$sub_str);
					$streams = $this->Stream->find("first",array('conditions'=>array('name'=>$termsArray[2])));
					$str=$streams["Stream"]["id"];
                    $whereArr = array(
					    'Tutor.stream LIKE' => '%' . $str . '%',
					    'OR' => array(
					        'Tutor.location_city' => $city_value,
					        'Tutor.tutor_city' => $city_value
					    )
					);
				// 	$whereArr = array("tutorgrades.gradeId"=>$grade,"Tutor.location_city"=>$city_value,'FIND_IN_SET('.$str.',stream_list)');
					$this->set('selectedSubjectStream',"stream-".$streams["Stream"]["id"]);
					$this->set('subject',$termsArray[2]);
				// 	$join = array(
				// 		array(
				// 			'table' => 'tutorgrades', 
				// 			'type' => 'INNER',
				// 			'conditions' => array('tutorgrades.tutor_id = Tutor.id')
				// 		)
				// 	);
		   	}
		   	else{
		 
					$coreSubjects = $this->Coresubject->find("first",array('conditions'=>array('name'=>$termsArray[2])));
				    $this->set('selectedSubjectStream',"subject-".$coreSubjects["Coresubject"]["id"]);
						$this->set('subject',$termsArray[2]);
					
					$join = array(
						array(
							'table' => 'tutorsubjects', 
							'type' => 'INNER',
							'conditions' => array('tutorsubjects.tutor_id = Tutor.id')
						)
					);
		   	}   
		}
            
        if(isset($this->request->params['pass'][0]) && !empty($this->request->params['pass'][0])){
			$term = $this->request->params['pass'][0];
			$termsArray1 = explode("-",$term);
    		$city_id 	= $termsArray1[0];
    		//echo "<br><hr><br>";
    		$subject_id = $termsArray1[1];

    		if ($city_id != '' && $subject_id != '') {
    			$whereArr = array();
    			$whereArr = array(
					    'Tutor.stream' => $subject_id,
					    'OR' => array(
					        'Tutor.city' => $city_id
					    )
					);
    		}
    		
    	}
    	
 	   	    $tutors = $this->Tutor->find('all',
 			array(
 				'joins'		=> $join,
 				'order'		=>'id DESC',
 				'conditions'=>$whereArr,
 				'limit' => 10,
 			    'group' => 'Tutor.id'
 			)
 			);
     		
			$this->set('tutors',$tutors);
		   // print_r($tutors);die;
		
            // $currentPage = 1;
            // $perPage = 10; // Same as your limit
            // $totalPages = ceil($totalTutors / $perPage);
            // 	$this->set('totalTutors',$totalTutors);
            // 	$this->set('currentPage',$currentPage);
            // 	$this->set('totalPages',$totalPages);
        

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
			
			$this->set('city_value', $city_value);

	}*/
	
	
public function admin_viewSchedule() {
		$this->layout  =  "adminDefault";
		$this->loadModel('Schedule');
		$this->loadModel('Tutor');
		$this->loadModel('User');

		@$this->paginate = array(
			  'fields' => array(
				'User.username',
				'User.fname',
				'User.lname',
				'User.email',
				'Tutor.name',
				'Grade.name',
				'Schedule.*',
				
			  ),
			  'joins' => array(array(
				'type' => 'INNER',
				'table' => 'users',
				'alias' => 'User',
				'conditions' => '(User.id = Schedule.user_id)'),
				array(
				'type' => 'INNER',
				'table' => 'tutors',
				'alias' => 'Tutor',
				'conditions' => '(Tutor.id = Schedule.tutor_id)'),
					array(
				'type' => 'LEFT',
				'table' => 'grades',
				'alias' => 'Grade',
				'conditions' => '(Grade.id = Schedule.grade_id)')
			  ),
				'order' => 'Schedule.id DESC',
				'limit'=>20
			);
    
		$pageData	=	 $this->paginate('Schedule');
		
		$this->set('page',$pageData);
	
}

	public function getQuestion($streamid){
			//$this->layout ='ajax';
			$this->loadmodel('StreamSubjectMapping');
			$this->loadmodel('Subject');
		/*	$streams = $this->Stream->find("list",array('conditions'=>array('deptId'=>$dept)));
			$stream_arr = [];
			$i = 0;
			$optionHtml = "";
			foreach($streams as $k=>$v){
				$optionHtml .= "<option value = $k >$v</option>";
			}
			echo $optionHtml;
			//die;
			exit;
			*/
			
			$streamidss=$this->StreamSubjectMapping->query("select GROUP_CONCAT(stream_subject_mappings.subjectId) as subjectid from stream_subject_mappings where stream_subject_mappings.subjectId IN(SELECT coresubjects.id FROM coresubjects left join subjects on subjects.topics=coresubjects.name group by coresubjects.id) AND stream_subject_mappings.streamId IN ($streamid)");
			$this->set("streamidss",$streamidss);	
			$subjects_id=$streamidss[0][0]['subjectid'];
		
			$questions = $this->Subject->query("select subjects.title from subjects left join coresubjects on coresubjects.name=subjects.topics left join streams on streams.name=subjects.topics where (coresubjects.id IN($subjects_id)) OR (streams.id IN($streamid)) order by subjects.id desc");
			$this->set("questions",$questions);	
			foreach($questions as $k=>$v){
				$val=$v['subjects']['title'];
				$optionHtml .= "<p>$val</p>";
			}
			echo $optionHtml;
			exit;
			//print_r($questions);die;
		}
    
    public	function admin_addQuestion(){
		$this->layout ='adminDefault';
		$departmentId = 1;
		$this->loadModel('Question');
		$this->loadModel('Page');
        //	Configure::write('debug', 2);
		if($this->data){
		
		        $subject_id		=   $this->data['subject'];
				$dep_id		=   $this->data['Page']['dep_id'];
				$stream_id	=   $this->data['Page']['stream_id'];
				$ques		=   $this->data['Page']['question'];
		
			$quesData=array();
			$quesData=explode(',',$ques);
			foreach($quesData as $ques){
			$find = $this->Question->find("all",array("conditions"=>array("question"=>$ques,'dep_id'=>$dep_id,'stream_id'=>$stream_id,'subject_id'=>$subject_id)));
			$quesDData=$find[0]['Question']['question'];
			if(!empty($quesDData)){
				
			}
			else{
				$this->Question->query("Insert into questions (dep_id,stream_id,subject_id,question) values($dep_id,$stream_id,$subject_id,'$ques')");
				$this->Page->query("Insert into pages (department,stream,name,title,url,meta_title,status) values($dep_id,$stream_id,'$ques','$ques','$ques','$ques',1)");

			}
			
			}
			if($this->data['Page']['stream_id']){
					$questionsMap = $this->Question->find("all",array('joins' => array(
						array(
							'table' => 'coresubjects', 
							'type' => 'INNER',
							'conditions' => array('coresubjects.id = Question.subject_id')				
						),
						array(
							'table' => 'streams', 
							'type' => 'INNER',
							'conditions' => array('streams.id = Question.stream_id')				
						)
					),'conditions'=>array('Question.stream_id'
					=>$stream_id,'Question.subject_id'
					=>$subject_id),'fields' => array('Question.*','streams.id','streams.name','coresubjects.name')
					,'order' => array('Question.id'=>'desc')));
                    $departmentId=$this->data['Page']['dep_id'];
					$deptDetails = $this->Department->find('first',array('id'=>$departmentId));
					$deptName = $deptDetails['Department']['name'];
					$this->set(compact('questionsMap','deptName'));
				//	print_r($subjectsMap);die;
			}			
			
		}
		$this->set(compact('departmentId','streamId'));
		$departments = $this->Department->find("list");
		$subjects =  $this->Coresubject->find('list');
		$this->set("subjects",$subjects);
		$this->set("departments",$departments);		
		$streams = $this->Stream->find("list",array('conditions'=>array('deptId'=>$departmentId)));	
		$this->set("streams",$streams);
	}
	

	
		public function admin_getQuestion($subject){
			Configure::write('debug', 0);
		$this->layout ='ajax';
		$this->loadModel('Question');
	
//	print_r($sub);die;
		$questionsMap = $this->Question->find("all",array('joins' => array(
						array(
							'table' => 'coresubjects', 
							'type' => 'INNER',
							'conditions' => array('coresubjects.id = Question.subject_id')				
						),
						array(
							'table' => 'streams', 
							'type' => 'INNER',
							'conditions' => array('streams.id = Question.stream_id')				
						)
					),'conditions'=>array('Question.subject_id'
					=>$subject),'order' => array('Question.id'=>'desc'),'fields' => array('Question.*','coresubjects.*','streams.*')));
					
			$this->set(compact('questionsMap'));
			//echo $institutesMap;
			$data.="<div id='questionsMap'>";

    if(isset($questionsMap) && !empty($questionsMap)){ 
        $data.="<div class='streamsSubject'>
            <table>
                <tr>
                    <th>Stream</th>
                    <th>Subject</th>
                    <th>Question</th>
                    <th>Action</td>
                </tr>";
          
              
                foreach($questionsMap as $question){
                 
                        $data.="<tr><td><label class='subjectName'>".$question['streams']['name']."</label></td>
                        <td><label class='subjectName'>".$question['coresubjects']['name']."</label></td>
                        <td><label class='subjectName'>".$question['Question']['question']."</label></td>
                            <td><span class='deleteSubject'><button class='subject-delete-btn' onclick='unmappedQuestion(this,".$question['Question']['id'].")'>Delete</button></span> </td>
                        </tr>";
               
                } 
            $data.="</table>
        </div>";
    } 
$data.="</div>";

					echo $data;
					exit;
			//return $institutesMap;
	}
	
		public function admin_unmappedQuestion($questionId){
		$this->loadModel('Question');
		$this->Question->delete($questionId);
		echo 1 ;
		exit;
	}
    ////////////////////////////my code new end////////////////////////
    
    public function admin_viewPremiumTutors($status=1) {
		$this->layout  =  "adminDefault";
		$this->loadModel('Tutor');
		$this->loadModel('TutorSubscription');
	    @$this->paginate = array(
			  'fields' => array(
				'TutorSubscription.*',
				'Tutor.name'
			  ),
			  'conditions' => array('Tutor.status' => $status),
			 
			   'joins' => array(array(
				'type' => 'INNER',
				'table' => 'tutors',
				'alias' => 'Tutor',
				'conditions' => '(Tutor.id = TutorSubscription.tutor_id)')
			  ),
				'order' => 'TutorSubscription.id DESC',
				'limit'=>15
			);
    
		$pageData	=	 $this->paginate('TutorSubscription');
		
		$this->set('pageData',$pageData);

	}
	
	public function getSubjectQuestion(){
		$this->layout ='homenew';
	    $this->loadModel('Stream');
	    $this->loadModel('Page');
		$this->loadModel('Question');
		$tutorsData = $this->Session->read('User');
		$tutor_id = $tutorsData["Tutor"]["id"];	
	//	Configure::write('debug', 2);
	    	$selectedValue = $_POST['selectedValue'];
	    	
		if(!empty($tutor_id)){
          
	        $stream_id=$this->Stream->find('first',array('conditions'=>array('name'=>$selectedValue)));
			$tutor_stream_id = $stream_id['Stream']['id'];
		
			$page_idsss = array();

			$page_ids = $this->Page->find('all', [
			    'conditions' => ['stream' => $tutor_stream_id],
			    'fields' => ['id']
			]);
			//print_r($page_ids);die;
			foreach ($page_ids as $page_id) {
				$page_idsss[] = $page_id['Page']['id'];
			}

			$content = $this->Page->find('all', [
		        'conditions' => ['id' => $page_idsss],
		        'fields' => ['id', 'name', 'content','comment_count']
		    ]);

		    foreach ($content as &$page) {
    	
    		$page['Page']['content'] = htmlspecialchars($page['Page']['content'], ENT_QUOTES, 'UTF-8');
				}

		if ($content) {
            $data['success'] = true;
            $data['message'] = 'Subject Questions Added';
           
		    $data['content'] = $content;
            $this->response->body(json_encode($data));
        } else {
            $data['success'] = false;
            $data['message'] = 'No questions exist for this subject !';
            $this->response->body(json_encode($data));
        }
        $this->response->type('json');
        return $this->response;
		}
		
	}
	

	public function saveComment(){
	//	Configure::write('debug', 2);
		$this->layout ='homenew';
		$this->loadModel('Page');
		$textContent = $_POST['textContent'];
        $questionss = $_POST['questionss'];
        
		$tutorsData = $this->Session->read('User');
		$tutor_id = $tutorsData["Tutor"]["id"];
       
// 		$removequestion = str_replace('p>', '', $questionss);
// 		$removecomment = str_replace('<p>', '', $textContent);
// 		$removetag = str_replace('<', '', $removecomment);

		$Question_id = $this->Page->find('first', [
			'conditions' => ['name' => $questionss],
			'fields' => ['id']
		]);	
       
		$commentQuestionid = $Question_id['Page']['id'];
     
		if($textContent){
			$sql = "INSERT INTO question_answers (question_id, tutor_id, comment, created_at)
        	VALUES (:question_id, :tutor_id, :comment, NOW())";
			$params = [
				'question_id' => $commentQuestionid,
				'comment' => $textContent,
				'tutor_id' => $tutor_id

			];		
			
			$this->Tutor->query($sql, $params);
		
			$data['success'] = true;
			$data['message'] = 'Comment Added';		
			$this->response->body(json_encode($data));
			return $this->response; 
		}else{
			$data['error'] = false;
			$data['message'] = 'Comment Not Added';		
			$this->response->body(json_encode($data));
		}
	}
	
	public function getstreamname() {
		$this->loadModel('Stream');
		$this->layout ='homenew';
        $selectedValue = $_POST['selectedValue'];
		$stream=$this->Stream->find('first',array('conditions'=>array('id'=>$selectedValue)));
		$stream_name = $stream['Stream']['name'];
		if($stream_name){
			$data['success'] = true;
		    $data['content'] = $stream_name;
		    $this->response->body(json_encode($data));
		} else {
		 	$data['error'] = false;
		    $data['message'] = 'No stream found !';
		    $this->response->body(json_encode($data));
		}
		$this->response->type('json');
		return $this->response;
	}
	
	public function setsessionlogin() {
		$this->layout ='homenew';
		//Configure::write('debug', 2);
	  	$url = $_POST['redirecturl'];		
		$session = $this->Session->write('redirectUrl',$url);
		if($session){
			$data['success'] = true;
		    $data['content'] = $session;
		    $this->response->body(json_encode($data));
		}
		$this->response->type('json');
		return $this->response;					
	}
	
	public function admin_viewProducts() {
	    
		//Configure::write('debug', 2);
		$this->layout  =  "adminDefault";
		$this->loadModel('Product');	
		$product = $this->Product->find('all');
		$this->paginate = array(
		'order' => 'id desc',
        'limit' => 10,
        'conditions' => ['Product.post_type' => 'product']
    	);    
		$page	=	 $this->paginate('Product');
		$this->set(compact('page'));
		
	}//End of the function
	
	public function admin_viewServices() {
	    
		//Configure::write('debug', 2);
		$this->layout  =  "adminDefault";
		$this->loadModel('Product');	
		$product = $this->Product->find('all');
		$this->paginate = array(
		'order' => 'id desc',
        'limit' => 10,
        'conditions' => ['Product.post_type' => 'service']
    	);    
		$page	=	 $this->paginate('Product');
		$this->set(compact('page'));
		
	}//End of the function
	
	public function admin_viewOrders() {
		//Configure::write('debug', 1);
		$this->layout  =  "adminDefault";
		$this->loadModel('Product');	
		$this->loadModel('Order');	
    	 $this->paginate = array(
        'Order' => array(
            'order' => 'Order.id DESC',
            'limit' => 10,
            'contain' => array('Product') // Include related Product data
        )
    );    

		$page	=	 $this->paginate('Order');
		$this->set(compact('page'));	
	}

	public function adminapproveproducts($id) {
		$this->loadModel('Product');
		$this->loadModel('Tutor');
    	$product = $this->Product->findById($id);

    	$product['Product']['is_verified'] = 1;
    	$this->Product->save($product);

        $user_id = $product['Product']['user_id'];
    	$tutoremail = $this->Tutor->find('first', array(
		    'conditions' => array(
		        'Tutor.id' => $user_id
		    ),
		    'fields' => array('Tutor.email')
			));
    	$email = $tutoremail['Tutor']['email'];
    	$productName = $product['Product']['product_type'];
    	$productStatus = "Approved";
	 	$toExpert = $email;
	    $toAdmin = "support@homeworkguru.com";
	    $from = "support@homeworkguru.com";

	    // Define email subjects and messages
	    $subjectForExpert = "Your product '$productName' has been $productStatus";
	    $subjectForAdmin = "Product '$productName' has been $productStatus";
	    
	    $messageForExpert = "<table>
	        <tr>
	            <td>Hi there,<br><br>
	                We wanted to inform you that your product '<strong>$productName</strong>' has been'<strong>$productStatus</strong>'.<br>
	                Thank you for your contribution to Homework Guru. If you have any questions, feel free to reach out to us.<br>
	                Kind Regards,<br>
	                Homework Guru Team
	            </td>
	        </tr>
	    </table>";
	    
	    $messageForAdmin = "<table>
	        <tr>
	            <td>Hi Admin,<br><br>
	                The product '<strong>$productName</strong>' has been'<strong>$productStatus</strong>'.<br>
	                Please review the product as per the status update.<br>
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
	   // $this->testing($messageForExpert,$toExpert,$subjectForExpert);
	    // Send email to admin
	    mail($toAdmin, $subjectForAdmin, $messageForAdmin, $headers);
	    
    	return $this->redirect('/admin/pages/viewProducts');
    }

    public function adminrejectproducts($id) {
		$this->loadModel('Product');
		$this->loadModel('Tutor');
    	$product = $this->Product->findById($id);

    	$product['Product']['is_verified'] = 2;
    	$this->Product->save($product);

        $user_id = $product['Product']['user_id'];
    	$tutoremail = $this->Tutor->find('first', array(
		    'conditions' => array(
		        'Tutor.id' => $user_id
		    ),
		    'fields' => array('Tutor.email')
			));
    	$email = $tutoremail['Tutor']['email'];
    	$productName = $product['Product']['product_type'];
    	$productStatus = "Rejected";
	 	$toExpert = $email;
	    $toAdmin = "support@homeworkguru.com";
	    $from = "support@homeworkguru.com";

	    // Define email subjects and messages
	    $subjectForExpert = "Your product '$productName' has been $productStatus";
	    $subjectForAdmin = "Product '$productName' has been $productStatus";
	    
	    $messageForExpert = "<table>
	        <tr>
	            <td>Hi there,<br><br>
	                We wanted to inform you that your product '<strong>$productName</strong>' has been'<strong>$productStatus</strong>'.<br>
	                Thank you for your contribution to Homework Guru. If you have any questions, feel free to reach out to us.<br>
	                Kind Regards,<br>
	                Homework Guru Team
	            </td>
	        </tr>
	    </table>";
	    
	    $messageForAdmin = "<table>
	        <tr>
	            <td>Hi Admin,<br><br>
	                The product '<strong>$productName</strong>' has been'<strong>$productStatus</strong>'.<br>
	                Please review the product as per the status update.<br>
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
	    
    	return $this->redirect('/admin/pages/viewProducts');
    }
    
    
    public function admin_addJobs() {
		 $this->layout  =  "adminDefault";
		 	$this->loadModel('Pagesubject');
		 	//	Configure::write('debug', 2);
	/*	$departments 	= $this->Department->find("list");
		$this->set("departments",$departments);
		$department = 1;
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
	 	if(!empty($this->data)){
			//print_r($this->data);die;
			$grades = implode(",", $this->data['Page']['grade_id']);
			$this->data['Page']['grade']=$grades;
			
			 $this->Page->save($this->data);
			 $leadId=$this->Page->getLastInsertId();
			 $this->Pagesubject->deleteAll(array('page_id' => $lead_id), false);
				foreach($this->data['subject'] as $subject){
				$this->Pagesubject->query("INSERT INTO pagesubjects (page_id, subject)
				VALUES ($leadId, '$subject')");
				}
			 foreach($this->data['helps'] as $service){
				$this->Pageservice->query("INSERT INTO pageservices (page_id, services)
				VALUES ($leadId, '$service')");
				}
				foreach($this->data['keywords'] as $keyword){
				$this->Pagekeyword->query("INSERT INTO pagekeywords (page_id, keywords)
				VALUES ($leadId, '$keyword')");
				}
			 $this->redirect('/admin/pages/viewPage');
		 }
		 $pageCategory = array(1=>"Thesis Help",2=>"Homework Help",3=>"Online Tutoring",4=>"Exam Preparations",5=>"Admission Help",6=>"Research Paper Help");
		$this->set('pageCategory',$pageCategory);*/
	}
	
	public function admin_online(){
	   // Configure::write('debug', 1);
		$this->layout  =  "adminDefault";
        $this->loadModel('CityProvince');
	    $this->loadModel('Country');
	    $this->loadModel('Tutor');
	    $this->loadModel('Course');
	     $this->loadModel('Coresubject');
	    $this->loadModel('City');


	 //echo "<pre>"; print_r($this->request->params);die;
	    if(isset($this->request->params["pass"][0]) && !empty($this->request->params["pass"][0])){
			$term = $this->request->params["pass"][0];
			$status = $this->request->params["pass"][1] ?? 1;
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
		$whereArr = array();
		if($subject == ''){
			//$whereArr = array("Tutor.tutor_city"=>$city_value,"Tutor.city !=" =>'');
			$whereArr["Tutor.tutor_city"] = $city_value;
            $whereArr["Tutor.city !="] = '';
		}else{
				 
				if($termsArray[1] == "stream"){	
			    $termsArray[2]=str_replace("_"," ",$termsArray[2]);
			    $sub_str=$termsArray[2];
			    $this->set('sub_str',$sub_str);
				$streams = $this->Stream->find("first",array('conditions'=>array('name'=>$termsArray[2])));
				$str=$streams["Stream"]["id"];
				
				//$whereArr = array("TRIM(Tutor.tutor_city)"=>$city_value,'FIND_IN_SET('.$str.',stream_list)');
				$whereArr['TRIM(Tutor.tutor_city)'] = $city_value;
                $whereArr[] = "FIND_IN_SET($str, Tutor.stream_list)";
			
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

		
		//$whereArr = array('Tutor.status' => $status);
		$whereArr['Tutor.status'] = $status;
		
	  @$this->paginate = array(
    'fields' => array("DISTINCT Tutor.id", "Tutor.*"),
    'joins' => $join,
    'conditions' => $whereArr,
    'order' => array('Tutor.id' => 'DESC'),
    'group' => 'Tutor.id',
    'limit' => 15
        );
         $tutors = $this->paginate('Tutor');
		$this->set('tutors',$tutors);
		$this->set('status',$status);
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
				//echo $this->request->params["term"]."ssss";exit;
	}


	
}
