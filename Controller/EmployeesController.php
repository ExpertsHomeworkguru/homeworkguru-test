<?php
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
 * @since         CakePHP(tm) v 0.2.9F
 * @license       MIT License (http://www.opensource.org/licenses/mit-license.php)
 */
App::uses('AppController', 'Controller', 'CakeEmail', 'Network/Email');

/**
 * Static content controller
 *
 * Override this controller by placing a copy in controllers directory of an application
 *
 * @package       app.Controller
 * @link http://book.cakephp.org/2.0/en/controllers/pages-controller.html
 */
class EmployeesController extends AppController {

/**
 * Controller name
 *
 * @var string
 */
 	var $name = 'Employees';
	var $helpers=array('Html','Ajax','Form','Javascript');
	var $components = array('RequestHandler','Email');

		 
	
	

/** 	
 * This controller does not use a model
 *
 * @var array
 */
	var $uses =array('Subject','Thesis','User','Page','Transaction','Coresubject','Department','Stream','Course','Stream_subject_mapping','Help','Product','Order');

/**
 * Displays a view
 *
 * @param mixed What page to display
 * @return void
 */
 public function signup() {
		$this->layout ='elogin';
	    $this->loadModel('Country');
		$this->loadModel('Job');
		$this->loadModel('Employee');
        Configure::write('debug', 0);
        $country_array = $this->Country->find("list",array("fields"=>array("country_id","country_name")));
		$this->set('country_array', $country_array);
        $job_id = $data['RequestTutor']['id'];
        if(!empty($this->data)){
          //  print_r($this->data);die;
			$recemail=	$this->data['Employee']['email'];
			$data['Employee']['password'] 	= md5($this->data['Employee']['password']);
			$data['Employee']['confirmpassword'] 	= md5($this->data['Employee']['confirmpassword']);
			$data['Employee']['status']		=	1;
			$data['Employee']['username']	=$this->data['Employee']['fname'];
			$data['Employee']['email']		=$this->data['Employee']['email'];
			$data['Employee']['fname']		=$this->data['Employee']['fname'];
			$data['Employee']['mname']		=$this->data['Employee']['mname'];
			$data['Employee']['lname']		=$this->data['Employee']['lname'];
			$data['Employee']['phone']		=$this->data['Employee']['phone'];
            $data['Employee']['country']		=$this->data['Employee']['country'];
			$data['Employee']['state']		=$this->data['Employee']['state'];
			
			$this->Employee->save($data);
			$empData	=	$this->Employee->find('first',array('order'=>'id DESC'));

			$this->Session->write('emp_id',$empData['Employee']['id']);
			$this->Session->write('username',$empData['Employee']['username']);
			$this->Session->write('email',$empData['Employee']['email']);
				$jobdata = $this->Session->read('jobdata');
				if(!empty($jobdata)){
					$emp_id=$this->Session->read('emp_id');
					$emp_email = $this->Session->read('email');
					$emp_name = $this->Session->read('username');
					$job_id = $jobdata['Job']['id'];
					$job_title = $jobdata['Job']['job_title'];
					$this->Job->query("INSERT INTO applied_employee_job (emp_id, job_id)
				VALUES ('$emp_id', '$job_id')");
    		$toEmployee = $emp_email;
    	    $toAdmin = "support@homeworkguru.com";
    	    $from = "support@homeworkguru.com";
    
    	    // Define email subjects and messages
    	    $subjectForEmployee = "Thank You for Your Application";
    	    $subjectForAdmin = " New Academic Job Application";
    	    
    	    $messageForEmployee = "<table>
    	        <tr>
            	<td>Hi User,<br><br>
                Thank you for applying for the position of  '$job_title'. We have received your application and will review it shortly.<br>
                If you have any questions, feel free to reach out to us.<br>
                Kind Regards,<br>
                Homework Guru Team
            </td>
            </tr>
	        </table>";
	       $messageForAdmin = "<table>
	        <tr>
           <td>Hi Admin,<br><br>
            A new student has applied for the position of  '$job_title'. Here are the details:<br>
             - Job ID: $job_id<br>
            - Employee Name: $emp_name<br>
            - Employee Email: $emp_email<br>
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
	    mail($toStudent, $subjectForEmployee, $messageForEmployee, $headers);
	    
	    // Send email to admin
	    mail($toAdmin, $subjectForAdmin, $messageForAdmin, $headers);
		$this->redirect('mydashboard#jobsapplied');
			}
		$this->redirect('mydashboard#jobsapplied');


    	}
	}
	
  public function login() {
        //Configure::write('debug',2);
        $this->layout = 'empLogin';
        $this->loadModel('Employee');
     if (!empty($this->data)) {
		
            $empData = $this->Employee->find('first', array('conditions' =>
                array('Employee.email' => $this->data['Employee']['email'],
                    'Employee.password' => md5($this->data['Employee']['password']),
                    'Employee.status' => 1),
                'fields' => array('id', 'username', 'email','phone','country'), 'order' => array('username' => 'asc')));

            if (empty($empData)) {
               $this->Flash->success('Please check username and password.');
            } else {
                $this->Session->write('emp_id', $empData['Employee']['id']);
                $this->Session->write('username', $empData['Employee']['username']);
                $this->Session->write('email', $empData['Employee']['email']);
        
        	  $this->redirect('mydashboard#jobsapplied');		
        	  $this->set('page', 'login');
            }
        }
        
       /* $to = "test-5262uair2@srv1.mail-tester.com";        // Recipient's email address
$subject = "Test Email from PHP";     // Email subject
$message = "This is a test email sent using PHP's mail() function."; // Email body
$headers = "From: support@homeworkguru.com"; // Sender's email

if (mail($to, $subject, $message, $headers)) {
    echo "Email sent successfully.";
} else {
    echo "Email sending failed.";
}*/
       
	 }
	  
 	function mydashboard(){
		$this->layout ='empDashboard';
        $this->loadModel('Job');
         $this->loadModel('Employee');
	   //Configure::write('debug',1);
	$empid=$this->Session->read('emp_id');
	$this->set('empid',$empid);
		$this->paginate = array(
				'conditions' => array('emp_id' => $this->Session->read('emp_id')),
				'limit' => 10,
				'order' => array(
					'id' => 'desc'
				)
			);	
		$empData	=	$this->Employee->find('first',array('conditions'=>
													array('id'=>$empid),'order'=>'id desc'));
			
		
		$this->set('empData',$empData);

      	$appliedJob = $this->Job->find("all",
			array(
				"joins"		=> array(
				
				array(
					'table' => 'applied_employee_job', 
					'type' => 'LEFT',
					'conditions' => array('applied_employee_job.job_id = Job.id')
				)
			),
				"order"		=>"Job.id DESC",
				"conditions"=> array("applied_employee_job.emp_id"=>$this->Session->read('emp_id')),
				"fields"=>array("Job.*","applied_employee_job.*")
			)
		);
		$this->set('appliedJob',$appliedJob);
		 if(!$this->Session->check('emp_id')){
             $this->redirect('login');
        }
	}
	
	
 public function profilepic(){
		$this->loadModel('Employee');
	//	Configure::write('debug',1);
		$empid=$this->data['empid'];
		$tmp_name = $_FILES["photo"]["tmp_name"];
		$uploads_dir = 'img/employeephoto';
							$names 	=	$_FILES["photo"]["name"];
							$names	=	explode(".",$names);
							$name		=	$names[0]."_".time().".".$names[1];
							move_uploaded_file($tmp_name, "$uploads_dir/$name");
			$this->User->query("update employees set photo='$name' where id=$empid");	
		$this->redirect('/employees/mydashboard');
	}
	
	public function addResume(){
		$this->loadModel('Employee');
		//echo "hi";
		$empid=$this->data['empid'];
		$tmp_name = $_FILES["resume"]["tmp_name"];
		$uploads_dir = 'employeeresume/';
							$names 	=	$_FILES["resume"]["name"];
							$names	=	explode(".",$names);
							$name		=	$names[0]."_".time().".".$names[1];
							move_uploaded_file($tmp_name, "$uploads_dir/$name");
			$this->User->query("update employees set resume='$name' where id=$empid");	
		$this->redirect('/employees/mydashboard');
	}
	
 public function logout() {
		$this->Session->setFlash('Signout successfully');
		$this->Session->destroy();
		$this->redirect('/');
	}
 
}