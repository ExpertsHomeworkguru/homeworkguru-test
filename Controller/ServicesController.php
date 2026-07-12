<?php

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
App::uses('AppController', 'Controller');

/**
 * Static content controller
 *
 * Override this controller by placing a copy in controllers directory of an application
 *
 * @package       app.Controller
 * @link http://book.cakephp.org/2.0/en/controllers/pages-controller.html
 */
class ServicesController extends AppController {

/**
 * Controller name
 *
 * @var string
 */
 	var $name = 'Services';
	var $helpers=array('Html','Ajax','Form','Javascript');
	var $components = array('RequestHandler','Email');

		 
	
	

/**
 * This controller does not use a model
 *
 * @var array
 */
	var $uses =array('Thesis','User','Page','Transaction','Course','City','Help');
	//var $uses =array('Thesis','User','Page','Transaction','Coresubject','Department','Stream','Course','Stream_subject_mapping');
	
        
public function index() {
		$this->layout ='home';
		$this->loadModel('Coresubject');
		$this->loadModel('Stream');
		$this->loadModel('Tutor');
    	$this->loadModel('Grade');
    	   			Configure::write ( 'debug', 0 );

		$subjects = $this->Coresubject->find('list');
		$streams  = $this->Stream->find("list");
		
		$subjectsWithPrefix = array(""=>"Subject");
		foreach ($subjects as $key => $value) {
			$subjectsWithPrefix[$value] = $value;
		}
		$streamsWithPrefix = array();
		foreach ($streams as $key => $value) {
			$streamsWithPrefix[$value] = $value;
		}

	    $subjectAndStream = array_merge($subjectsWithPrefix,$streamsWithPrefix);
		$this->set("subjectAndStream",$subjectAndStream);
		$course_type	=	array('1'=>'Class I - X','2'=>'Class XI - XII','3'=>'Bachelors','4'=>'Masters','5'=>'Post Graduate Diploma','6'=>'PhD');	 
		//$this->set('course_type', $course_type);
		$typesOfHelp	=	$this->Help->find('list',array('fields'=>array('help_name')));
		$this->set(compact('typesOfHelp','course_type'));
		if($this->Session->read('user_id')){
				if(!empty($this->data)){
					//echo "<pre>";print_r($this->data);exit;
				
					$data['Thesis']				=	$this->data['Thesis'];
					$data['Thesis']['status']		=	1;
					$data['Thesis']['user_id']		=	$this->Session->read('user_id');
					$uploads_dir = 'uploads';
					$allFiles	='';
					//echo "<pre>";print_r($this->data);exit;
					foreach($this->data['Thesis']['file'] as $files){
							if ($files['error'] == 0) {
							$tmp_name = $files["tmp_name"];
							$names 	=	$files["name"];
							$names	=	explode(".",$names);
							$name		=	$names[0]."_".time().".".$names[1];
							//echo $uploads_dir."/".$name;exit;
							move_uploaded_file($tmp_name, "$uploads_dir/$name");
							$allFiles	.=	$name."#";
					
							}
							
					
					}
					$data['Thesis']['file']	=	substr($allFiles,0,-1);
					
					$email = new CakeEmail();
					$name		=	$this->Session->read('username');
					$userEmail	=	$this->Session->read('email');
					//$email->from(array($userEmail=> $name));
					//$email->to('support@homeworkguru.com');
					//$email->subject('New Assignment Upload');
					//$email->send('My message'); // or use a template etc
				
					$this->Thesis->save($data);
			///////////////////////////////////MAIL TO TUTORS START////////////////////////////////////////////////////////////
			 $plagiarism = array(1=>"Less 10%",2=>"10% - 25%",3=>"Not Applicable");
			$name		=	$this->Session->read('username');
			$topic = $this->data['Thesis']['topics'];
			$grade = $this->data['Thesis']['grade'];
			$plagiarism = $plagiarism[$this->data['Thesis']['Plagiarism']];
			$service =  $typesOfHelp[$this->data['Thesis']['TypesOfHelp']];
    	    $title = $this->data['Thesis']['title'];
            

					$gradId = $this->Grade->find('first', array(
	    		       'conditions' =>
                array('Grade.id' => $grade)));	
                $gradeName=$gradId['Grade']['name'];
        $stream = $this->Stream->find('first', array(
	    		       'conditions' =>
                array('Stream.name' => $topic)));	
                $stream_id=$stream['Stream']['id'];
        		$search=$this->Tutor->query("SELECT email FROM tutors WHERE FIND_IN_SET($stream_id, stream_list);");
			$this->set("search",$search);

	    $from = "support@homeworkguru.com";

	    // Define email subjects and messages
	    $subjectForTutor = "A Student Has Requested An Editing Service";
	    $messageForTutor = "<table>
	        <tr>
           <td>Hi,<br><br>
            A student has request you an editing service . Please find the details below<br>
              -Student Name: $name <br>
              -Course: $topic <br>
              -Grade: $gradeName <br>
              -Plagiarism: $plagiarism <br>
              -Service Selected: $service <br>
              -Title: $title <br><br>
              Please click here to login and reply to the student :<br>  
              https://www.homeworkguru.com/tutors/login <br><br>
            Kind Regards,<br>
            Homework Guru Admin
        </td>
	        </tr>
	    </table>";
	    // Set headers for HTML email
	    $headers = "MIME-Version: 1.0" . "\r\n";
	    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
	    $headers .= "From: " . $from . "\r\n";
	    if(!empty($search)){
	    foreach($search as $ss){
			    $toTutor = $ss['tutors']['email'];
			      // Send email to tutor
	            //mail($toTutor, $subjectForTutor, $messageForTutor, $headers);
	            $this->sendgridMails($toTutor, $subjectForTutor, $messageForTutor);
			}
	  
        }
///////////////////////////////////////MAIL TO TUTORS END////////////////////////////////////////////////////////
					$type="#thesis";
					$this->redirect('/users/mydashboard?type='.$type);
				//	$this->redirect('/users/myAccount');
					
					
				}
		}else{			
				if(!empty($this->data)){
		
					$uploads_dir = 'uploads';
					$allFiles	='';
					foreach($this->data['Thesis']['file'] as $files){
							if ($files['error'] == 0) {
							$tmp_name = $files["tmp_name"];
							$names 	=	$files["name"];
							$names	=	explode(".",$names);
							$name		=	$names[0]."_".time().".".$names[1];
							move_uploaded_file($tmp_name, "$uploads_dir/$name");
							$allFiles	.=	$name."#";					
							$filename	=	substr($allFiles,0,-1);
							$this->Session->write('Thesis',$this->data['Thesis']);
							$this->Session->write('Thesisfilename',$filename);
							}
							$this->Session->write('Thesis',$this->data['Thesis']);
							$this->redirect('/users/login');
					}
					$this->Session->write('Thesis',$this->data['Thesis']);
					$this->redirect('/users/login');
				}
		}
	
	}
	public function home() {
		$this->layout ='home';
		
		$this->set('title_for_layout','India\'s No.1 Project and Thesis Help Platform');
		$this->set('keywords_for_layout','Homework Help, Assignment help, Online Tutors,Biology Homework Help, Statistics Homework Help, Finance Homework Help, Economics Homework Help, Accounting Homework Help');
		$this->set('meta_description','Find answers to all your homework questions and assignments at homeworkguru.com.Meet the best homeworkhelp experts available to help you 24X7.We have experts for various subjects like finance, management, engineering, statistics, economics, accounting.');
		$course_type	=	array('1'=>'Class I - X','2'=>'Class XI - XII','3'=>'Bachelors','4'=>'Masters','5'=>'Post Graduate Diploma','6'=>'PhD');	 
		$this->set('course_type', $course_type);
		
		$typesOfHelp	=	$this->Help->find('list',array('fields'=>array('help_name')));

		//pr($typesOfHelp);
		$this->set('typesOfHelp', $typesOfHelp);
		
		if ( $this->RequestHandler->isAjax() ) {
   			Configure::write ( 'debug', 0 );
   			$this->autoRender=false;
			$users=$this->User->find('all',array('conditions'=>array('User.username LIKE'=>'%'.$_GET['term'].'%')));
				$i=0;
				foreach($users as $user){
					$response[$i]['value']=$user['User']['username'];
					$response[$i]['label']="<img class=\"avatar\" width=\"24\" height=\"24\" src=".$user['User']['profile_pictures']."/><span class=\"username\">".$user['User']['username']."</span>";
				$i++;
				}
			echo json_encode($response);
		}
		$this->render('index');
		
	}

}
