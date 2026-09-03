<?php
require_once APP . 'Config/class.phpmailer.php';
require_once APP . 'Config/config.php';

require_once APP . 'Config/razorpay-php/Razorpay.php';
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;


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
//App::uses('AppController', 'Controller', 'CakeEmail', 'Network/Email');

App::uses('AppController', 'Controller');         // Base controller
App::uses('CakeEmail', 'Network/Email'); 

/**
 * Static content controller
 *
 * Override this controller by placing a copy in controllers directory of an application
 *
 * @package       app.Controller
 * @link http://book.cakephp.org/2.0/en/controllers/pages-controller.html
 */
class UsersController extends AppController {

/**
 * Controller name
 *
 * @var string
 */
 	var $name = 'Users';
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
 
	public function admin_login() {
		$this->layout ='admin_login';
		
		if(!empty($this->data)){
			
			$userData	=	$this->User->find('first',array('conditions'=>
													array('User.email'=>$this->data['User']['email'],
														  'User.password'=>md5($this->data['User']['password']),
														  'User.status'=>2),
													'fields'=>array('id','username','status'),									'order'=>array('username'=>'asc')));
			
			
			if(empty($userData)){
				$this->Session->setFlash(__('Please check username and password.'));
			}else{
				$this->Session->write('user_id',$userData['User']['id']);
				$this->Session->write('username',$userData['User']['username']);
				$this->Session->write('status',$userData['User']['status']);
				$this->redirect('/admin/users/index');
			}													
		}
		
	}
	
	
	
	
	
	
	function admin_addSubject(){
		$this->layout ='adminDefault';
		$departmentId = 1;
		if($this->data){
			$data = $this->data['User'];
			$subjectIds = $data['subject']?$data['subject']:[];
			if($data['subjectname']){
				$subjectName = $data['subjectname'];
				$subInfo = $this->Coresubject->find('first',array("conditions"=>array("name"=>$subjectName)));
				if(!empty($subInfo)){
					$subId = $subInfo['Coresubject']['id'];	
				}else{
					$subInfo = $this->Coresubject->save(array("name"=>$subjectName));
					$subId = $subInfo['Coresubject']['id'];
				}
				array_push($subjectIds,$subId);
			}
			if($data['stream']){
					$streamId = $data['stream'];
					$departmentId = $data['department'];
					foreach($subjectIds as $subjectId){
						$this->Stream_subject_mapping->create();
						$stream_subject_mapping = $this->Stream_subject_mapping->save(array("streamId"=>$streamId,"subjectId"=>$subjectId));
					}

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
					=>$streamId),'fields' => array('Stream_subject_mapping.id','coresubjects.id','coresubjects.name','streams.id','streams.name')
					,'order' => array('Stream_subject_mapping.id'=>'desc')));

					$deptDetails = $this->Department->find('first',array('id'=>$departmentId));
					$deptName = $deptDetails['Department']['name'];
					$this->set(compact('subjectsMap','deptName'));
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

	function admin_index(){
	$this->layout ='adminDefault';
	#pr($this->Session->read());
	$status	=	'';
	$user_id	=	$this->Session->read('user_id');
	$status	=	$this->Session->read('status');
		if(!$user_id || $status !=2){
			$this->redirect('/admin/users/login');
		}
	}
	
	 function  admin_logout(){
	  
	    $this->layout  =  "adminDefault";
		$this->Session->destroy();
		$this->redirect('/admin/users/login');
	   }
	
	
	public function index() { 
	  Configure::write('debug',0);
    $this->loadModel('Country');
    $this->loadModel('Grade');
    $this->loadModel('Streams');
    $this->loadModel('Tutor');
    $this->loadModel('QuestionChat');
    date_default_timezone_set("Asia/Kolkata");
		$date = new \DateTime();
		//$date->setTimezone(new \DateTimeZone('+0800')); //GMT
		$dates= $date->format('Y-m-d H:i:s');

    /*
		* ============================================================
		* LOGGED-IN STUDENT
		* ============================================================
		*/
		if($this->Session->read('user_id')){
      if(!empty($this->data)){
        //print_r($this->data);
        //die;
        $data['Subject']	=	$this->data['Subject'];
        $data['Subject']['status']		=	1;
        $data['Subject']['newtime']		=	$this->data['Subject']['time'];
        $data['Subject']['created']		=	$dates;
        $data['Subject']['user_id']		=	$this->Session->read('user_id');
        $uploads_dir = 'uploads';
        $allFiles	='';
        foreach($this->data['Subject']['file'] as $files){
          if ($files['error'] == 0) {
            $tmp_name = $files["tmp_name"];
            $names 	=	$files["name"];
            $names	=	explode(".",$names);
            $name		=	$names[0]."_".time().".".$names[1];
            move_uploaded_file($tmp_name, "$uploads_dir/$name");
            $allFiles	.=	$name."#";
          }
        }
        $data['Subject']['file']	=	substr($allFiles,0,-1);
        
        //$email = new CakeEmail();
        $name		=	$this->Session->read('username');
        $userEmail	=	$this->Session->read('email');
        $userId	=	$this->Session->read('user_id');
        //$this->newMail($name,$subject,$userEmail,$txt);	
        //$email->from(array($userEmail=> $name));
        //$email->to('support@homeworkguru.com');
        //$email->subject('New Assignment Upload');
        //$email->send('My message'); // or use a template etc
        ////////////////////mail to user/////////////////////////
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
                                          <td valign="top" align="left" class="em_defaultlink em_font18 em_ptop" style="font-size:14px; line-height:28px; color:#7E7A7A;font-weight:300; padding-top:58px;font-family:Verdana, Calibri, Tahoma, Serif;"><span style="font-weight:600;color:black;font-size:18px;">Hey  '.$name.',</span><br>
                                            <br>
                                            Thank you for submitting your assignment. <br>
                                          
                                            Currently our experts are reviewing your files and will get back to you shortly.<br>
                                            
                                            In case you need any further support, you can directly email us&nbsp;at<br class="em_hide">
                                            <span style="font-weight:600;"><a href="mailto:hello@uplers.com" style="text-decoration:none; color:#000000;" data-hs-link-id="0" target="_blank">support@homeworkguru.com</a></span>
                                          </td>
                                        </tr>
                                        <tr>
                                          <td valign="top" align="left" class="em_defaultlink em_ptop em_pbottom em_font18" style="font-size:16px; line-height:28px; color:#7E7A7A; font-family:Verdana, Calibri, Tahoma, Serif; font-weight:200; padding-top:35px; padding-bottom:72px;">Kind Regards,<br>
                                            <span style="font-weight:600;">Allen Paul</span>
                                          </td>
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
        //echo $txt;die;
        $this->testing($txt,$userEmail,$subject); 	  
	    	////////////////////mail to user end/////////////////////////
	    		
	    	////////////////////mail to admin/////////////////////////
	    	$userData = $this->User->find('first', array(
	    		      'conditions' =>
                array('User.id' => $userId,
                    'User.status' => 1)));	
                   
        $mobile=$userData['User']['phone']; 
        $country=$userData['User']['country']; 
        $countryId = $this->Country->find('first', array(
	    		       'conditions' =>
                array('Country.country_id' => $country)));
        //print_r($userData);                    
                                 
        $countryName=$countryId['Country']['country_name'];
        $topic=	$this->data['Subject']['topics'];
        $title=	$this->data['Subject']['title'];
        $grade=	$this->data['Subject']['grade'];
        if(!empty($this->data['Subject']['date'])){
        $deadline_date= date('d-m-Y', strtotime($this->data['Subject']['date']));
        }
        else{
          $deadline_date= 'N/A';   
        }
        $deadline_time= $this->data['Subject']['time'];
        $gradId = $this->Grade->find('first', array(
	    		       'conditions' =>
                array('Grade.id' => $grade)));	
        $gradeName=$gradId['Grade']['name'];
                 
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
                                          Topic: '.$topic.'<br>
                                          Grade: '.$gradeName.'<br>
                                          Subject: '.$topic.'<br>
                                          Title: '.$title.'<br>
                                            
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
        // echo $txt;die;
        $userEmail="support@homeworkguru.com";
        $this->testing($txt,$userEmail,$subject); 	
        ////////////////////mail to admin end/////////////////////////
	    						
				$result=$this->Subject->save($data);
	      ////////////////////////////////////MAIL TO TUTORS START////////////////////////////////////////////////////////////
        // $stream = $this->Stream->find('first', array(
	    	// 	       'conditions' =>
        //         array('Stream.name' => $topic)));	
        //         $stream_id=$stream['Stream']['id'];
        $department_id = (int)$topic;
        $search=$this->Tutor->query("SELECT email FROM tutors WHERE FIND_IN_SET($department_id, department_list);");
        $this->set("search",$search);

	      $from = "support@homeworkguru.com";

        // Define email subjects and messages
        $subjectForTutor = "A Student Has Asked You A Question";
        $messageForTutor = "<table>
            <tr>
            <td>Hi,<br><br>
              A student has asked you a question . Please find the details below<br>
                -Student Name: $name <br>
                -Course: $topic <br>
                -Grade: $gradeName <br>
                -Deadline Date: $deadline_date <br>
                -Deadline Time: $deadline_time <br>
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
        // if(!empty($search)){
        //   foreach($search as $ss){
        //       $toTutor = $ss['tutors']['email'];
        //         // Send email to tutor
        //           //mail($toTutor, $subjectForTutor, $messageForTutor, $headers);
        //           $this->sendgridMails($toTutor, $subjectForTutor, $messageForTutor);
        //   }
        // }
        if (!empty($search)) {
          foreach ($search as $ss) {
            if (!empty($ss['tutors']['email'])) {
              $toTutor = trim($ss['tutors']['email']);

              $this->testing(
                  $messageForTutor,
                  $toTutor,
                  $subjectForTutor
              );
            }
          }
        }
        ///////////////////////////////////////MAIL TO TUTORS END////////////////////////////////////////////////////////
        $type="#question";
        $this->redirect('mydashboard?type='.$type);
				//	$this->redirect('myAccount');
					
			}
		}else{
      /*
      * ============================================================
      * NON-LOGGED-IN STUDENT
      * ============================================================
      */
      $uploads_dir = 'uploads';
      $allFiles	='';
      //echo "<pre>";print_r($this->data);exit;
      foreach($this->data['Subject']['file'] as $files){
        if ($files['error'] == 0) {
          $tmp_name = $files["tmp_name"];
          $names 	=	$files["name"];
          $names	=	explode(".",$names);
          $name		=	$names[0]."_".time().".".$names[1];
          move_uploaded_file($tmp_name, "$uploads_dir/$name");
          $allFiles	.=	$name."#";
        }
      }
      $filename	=	substr($allFiles,0,-1);
      //echo "<pre>";print_r($this->data);die;
      $this->Session->delete('Subject');
      $this->Session->write('Subject',$this->data['Subject']);
      $this->Session->write('filename',$filename);
      #pr($this->data['Subject']);pr($this->Session->read());exit;
      $this->Session->setFlash(__('Please login to proceed'));
      $this->Session->write('Payment.subject',$this->data['Subject']['subject']);
      $this->Session->write('Payment.grade',$this->data['Subject']['grades']);
                                              
      ////////////////////Mail to admin Start/////////////////////////      
      $name = 'Guest Student';           
      $topic=	$this->data['Subject']['topics'];
      $title=	$this->data['Subject']['title'];
      $grade=	$this->data['Subject']['grade'];
      if(!empty($this->data['Subject']['date'])){
        $deadline_date= date('d-m-Y', strtotime($this->data['Subject']['date']));
      }
      else{
        $deadline_date= 'N/A';   
      }
      $deadline_time= $this->data['Subject']['time'];
      $gradId = $this->Grade->find('first', array(
                'conditions' =>
              array('Grade.id' => $grade)));	
      $gradeName=$gradId['Grade']['name'];
                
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
                                        Topic: '.$topic.'<br>
                                        Grade: '.$gradeName.'<br>
                                        Subject: '.$topic.'<br>
                                        Title: '.$title.'<br>
                                          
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
      // echo $txt;die;
      $userEmail="support@homeworkguru.com";
      $this->testing($txt,$userEmail,$subject); 	
      ////////////////////mail to admin end/////////////////////////
      
      ////////////////////////////////////MAIL TO TUTORS START////////////////////////////////////////////////
      $department_id = (int)$topic;
      $search=$this->Tutor->query("SELECT email FROM tutors WHERE FIND_IN_SET($department_id, department_list);");
      $this->set("search",$search);
      $from = "support@homeworkguru.com";

      // Define email subjects and messages
      $subjectForTutor = "A Student Has Asked You A Question";
      $messageForTutor = "<table>
          <tr>
          <td>Hi,<br><br>
            A student has asked you a question . Please find the details below<br>
              -Student Name: $name <br>
              -Course: $topic <br>
              -Grade: $gradeName <br>
              -Deadline Date: $deadline_date <br>
              -Deadline Time: $deadline_time <br>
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
      
      if (!empty($search)) {
        foreach ($search as $ss) {
          if (!empty($ss['tutors']['email'])) {
            $toTutor = trim($ss['tutors']['email']);
            $this->testing(
                $messageForTutor,
                $toTutor,
                $subjectForTutor
            );
          }
        }
      }
      ///////////////////////////////////////MAIL TO TUTORS END////////////////////////////////////////////////////////

      $this->redirect('login');
		}
	}
	
       public function login() {
            Configure::write('debug',0);
        $this->layout = 'login';
		$this->loadModel('Schedule');
		$this->loadModel('Tutor');
			$this->loadModel('Stream');
			$this->loadModel('Country');
			$this->loadModel('DemoChat');
		
        #pr($this->Session->read('Payment'));
        	$this->loadModel('RequestTutor');
        $payment = '';
        $country_array = array("93" => "Afghanistan", "355" => "Albania", "213" => "Algeria", "1-684" => "American Samoa", "376" => "Andorra", "244" => "Angola", "1-264" => "Anguilla", "672" => "Antarctica", "1-268" => "Antigua and Barbuda", "54" => "Argentina", "374" => "Armenia", "297" => "Aruba", "61" => "Australia", "43" => "Austria", "994" => "Azerbaijan", "1-242" => "Bahamas", "973" => "Bahrain", "880" => "Bangladesh", "1-246" => "Barbados", "375" => "Belarus", "32" => "Belgium", "501" => "Belize", "229" => "Benin", "1-441" => "Bermuda", "975" => "Bhutan", "591" => "Bolivia", "387" => "Bosnia and Herzegovina", "267" => "Botswana", "55" => "Brazil", "246" => "British Indian Ocean Territory", "1-284" => "British Virgin Islands", "673" => "Brunei", "359" => "Bulgaria", "226" => "Burkina Faso", "257" => "Burundi", "855" => "Cambodia", "237" => "Cameroon", "1" => "Canada", "238" => "Cape Verde", "1-345" => "Cayman Islands", "236" => "Central African Republic", "235" => "Chad", "56" => "Chile", "86" => "China", "61" => "Christmas Island", "61" => "Cocos Islands", "57" => "Colombia", "269" => "Comoros", "682" => "Cook Islands", "506" => "Costa Rica", "385" => "Croatia", "53" => "Cuba", "599" => "Curacao", "357" => "Cyprus", "420" => "Czech Republic", "243" => "Democratic Republic of the Congo", "45" => "Denmark", "253" => "Djibouti", "1-767" => "Dominica", "1-809", " 1-829", " 1-849" => "Dominican Republic", "670" => "East Timor", "593" => "Ecuador", "20" => "Egypt", "503" => "El Salvador", "240" => "Equatorial Guinea", "291" => "Eritrea", "372" => "Estonia", "251" => "Ethiopia", "500" => "Falkland Islands", "298" => "Faroe Islands", "679" => "Fiji", "358" => "Finland", "33" => "France", "689" => "French Polynesia", "241" => "Gabon", "220" => "Gambia", "995" => "Georgia", "49" => "Germany", "233" => "Ghana", "350" => "Gibraltar", "30" => "Greece", "299" => "Greenland", "1-473" => "Grenada", "1-671" => "Guam", "502" => "Guatemala", "44-1481" => "Guernsey", "224" => "Guinea", "245" => "Guinea-Bissau", "592" => "Guyana", "509" => "Haiti", "504" => "Honduras", "852" => "Hong Kong", "36" => "Hungary", "354" => "Iceland", "91" => "India", "62" => "Indonesia", "98" => "Iran", "964" => "Iraq", "353" => "Ireland", "44-1624" => "Isle of Man", "972" => "Israel", "39" => "Italy", "225" => "Ivory Coast", "1-876" => "Jamaica", "81" => "Japan", "44-1534" => "Jersey", "962" => "Jordan", "7" => "Kazakhstan", "254" => "Kenya", "686" => "Kiribati", "383" => "Kosovo", "965" => "Kuwait", "996" => "Kyrgyzstan", "856" => "Laos", "371" => "Latvia", "961" => "Lebanon", "266" => "Lesotho", "231" => "Liberia", "218" => "Libya", "423" => "Liechtenstein", "370" => "Lithuania", "352" => "Luxembourg", "853" => "Macau", "389" => "Macedonia", "261" => "Madagascar", "265" => "Malawi", "60" => "Malaysia", "960" => "Maldives", "223" => "Mali", "356" => "Malta", "692" => "Marshall Islands", "222" => "Mauritania", "230" => "Mauritius", "262" => "Mayotte", "52" => "Mexico", "691" => "Micronesia", "373" => "Moldova", "377" => "Monaco", "976" => "Mongolia", "382" => "Montenegro", "1-664" => "Montserrat", "212" => "Morocco", "258" => "Mozambique", "95" => "Myanmar", "264" => "Namibia", "674" => "Nauru", "977" => "Nepal", "31" => "Netherlands", "599" => "Netherlands Antilles", "687" => "New Caledonia", "64" => "", "505" => "Nicaragua", "227" => "Niger", "234" => "Nigeria", "683" => "Niue", "850" => "North Korea", "1-670" => "Northern Mariana Islands", "47" => "Norway", "968" => "Oman", "92" => "Pakistan", "680" => "Palau", "970" => "Palestine", "507" => "Panama", "675" => "Papua New Guinea", "595" => "Paraguay", "51" => "Peru", "63" => "Philippines", "64" => "Pitcairn", "48" => "Poland", "351" => "Portugal", "1-787", " 1-939" => "Puerto Rico", "974" => "Qatar", "242" => "Republic of the Congo", "262" => "Reunion", "40" => "Romania", "7" => "Russia", "250" => "Rwanda", "590" => "Saint Barthelemy", "290" => "Saint Helena", "1-869" => "Saint Kitts and Nevis", "1-758" => "Saint Lucia", "590" => "Saint Martin", "508" => "Saint Pierre and Miquelon", "1-784" => "Saint Vincent and the Grenadines", "685" => "Samoa", "378" => "San Marino", "239" => "Sao Tome and Principe", "966" => "Saudi Arabia", "221" => "Senegal", "381" => "Serbia", "248" => "Seychelles", "232" => "Sierra Leone", "65" => "Singapore", "1-721" => "Sint Maarten", "421" => "Slovakia", "386" => "Slovenia", "677" => "Solomon Islands", "252" => "Somalia", "27" => "South Africa", "82" => "South Korea", "211" => "South Sudan", "34" => "Spain", "94" => "Sri Lanka", "249" => "Sudan", "597" => "Suriname", "47" => "Svalbard and Jan Mayen", "268" => "Swaziland", "46" => "Sweden", "41" => "Switzerland", "963" => "Syria", "886" => "Taiwan", "992" => "Tajikistan", "255" => "Tanzania", "66" => "Thailand", "228" => "Togo", "690" => "Tokelau", "676" => "Tonga", "1-868" => "Trinidad and Tobago", "216" => "Tunisia", "90" => "Turkey", "993" => "Turkmenistan", "1-649" => "Turks and Caicos Islands", "688" => "Tuvalu", "1-340" => "U.S. Virgin Islands", "256" => "Uganda", "380" => "Ukraine", "971" => "United Arab Emirates", "44" => "United Kingdom", "1" => "United States", "598" => "Uruguay", "998" => "Uzbekistan", "678" => "Vanuatu", "379" => "Vatican", "58" => "Venezuela", "84" => "Vietnam", "681" => "Wallis and Futuna", "212" => "Western Sahara", "967" => "Yemen", "260" => "Zambia", "263" => "Zimbabwe");
        $this->set('country_array', $country_array);
        if (!empty($this->data)) {
		
            $userData = $this->User->find('first', array('conditions' =>
                array('User.email' => $this->data['User']['email'],
                    'User.password' => md5($this->data['User']['password']),
                    'User.status' => 1),
                'fields' => array('id', 'username', 'email','phone','country'), 'order' => array('username' => 'asc')));

			//echo "<pre>";print_r($userData);exit;
            if (empty($userData)) {
                if(!empty($this->data['User']['sched_id'])){
			    $sched_id=$this->data['User']['sched_id'];
			    $this->Flash->success('Please check username and password.');
			    $this->redirect('login?id='.$sched_id);
			     
                }
               $this->Flash->success('Please check username and password.');
            } else {
                
                $redirecturl = $this->Session->read('redirectUrl');
                if($redirecturl) {           
                    if(!empty($userData)){
                      $this->Session->write('User',$userData);
                      $user_id = $this->Session->write('user_id', $userData['User']['id']);

                       $this->set('user_id', $user_id);
                      return $this->redirect($redirecturl);
                    $this->Session->delete('redirectUrl');
                    }          
                }
			
                $this->Session->write('user_id', $userData['User']['id']);
                $this->Session->write('username', $userData['User']['username']);
                $this->Session->write('email', $userData['User']['email']);
                $payment = $this->Session->read('Payment.subject');
                 $requestTutor = $this->Session->read('RequestTutor');
				if(!empty($requestTutor)){
					$requestTutor['RequestTutor']['user_id']= $this->Session->read('user_id');
					$ids =  $this->RequestTutor->save($requestTutor);
				$req_tutor_id=$this->RequestTutor->getLastInsertId();
				if($this->RequestTutor->id){
					$details=$this->RequestTutor->query("Select request_tutors.*,users.email,users.username,countries.country_name,cities.city,grades.name from request_tutors left join countries on countries.country_id=request_tutors.country left join cities on cities.id=request_tutors.city left join grades on grades.id=request_tutors.grade left join users on users.id=request_tutors.user_id where request_tutors.id=$req_tutor_id");
					//echo "<pre>";print_r($details);die;
					$from="support@homeworkguru.com";
					$to = $details[0]['users']['email'];
					$subject = "Thank you for requesting a tutor";
					$txt = "Thank you for requesting a tutor. We will connect with you shortly.";
					$headers = "MIME-Version: 1.0" . "\r\n";
					$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

					$headers .= "From: ".$from;
					
					mail($to,$subject,$txt,$headers);
					$name		=	$details[0]['users']['username'];
					$email		=	$details[0]['users']['email'];
					$subject_name	=	$details[0]['request_tutors']['subject'];
					$grade	=	$details[0]['grades']['name'];
					$country	=	$details[0]['countries']['country_name'];
					$city	=	$details[0]['cities']['city'];
					$job_title	=	$details[0]['request_tutors']['job_title'];
					$job_description	=	$details[0]['request_tutors']['job_description'];
					$expert_type	=	$details[0]['request_tutors']['expert_type'];
					$deadline	=	$details[0]['request_tutors']['deadline'];
					$language	=	$details[0]['request_tutors']['language'];
					$currency	=	$details[0]['request_tutors']['currency'];
					$amount	=	$details[0]['request_tutors']['amount'];
					$price_type	=	$details[0]['request_tutors']['price_type'];
					
					$to = "support@homeworkguru.com";
					$subject = " A new tutor has been requested";
					$txt = "<table><tr>
					<td>Name</td>
					<td>Email</td>
					<td>Subject</td>
					<td>Grade</td>
					<td>Country</td>
					<td>City</td>
					<td>Job Title</td>
					<td>Job Description</td>
					<td>Expert Type</td>
					<td>Deadline</td>
					<td>Language</td>
					<td>Currency</td>
					<td>Amount</td>
					<td>Price Type</td>
					</tr>
					<tr>
					<td>".$name."</td>
					<td>".$email."</td>
					<td>".$subject_name."</td>
					<td>".$grade."</td>
					<td>".$country."</td>
					<td>".$city."</td>
					<td>".$job_title."</td>
					<td>".$job_description."</td>
					<td>".$expert_type."</td>
					<td>".$deadline."</td>
					<td>".$language."</td>
					<td>".$currency."</td>
					<td>".$amount."</td>
					<td>".$price_type."</td>
					</tr></table>";
					//$txt = "Name : ".$name." Email :".$userEmail." Mobile:".$mobile ;
					$headers = "MIME-Version: 1.0" . "\r\n";
					$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

					$headers .= "From: ".$email;
					
					mail($to,$subject,$txt,$headers);
						echo "<script>alert('Thank you for posting your requirement, an expert will connect with you shortly.')</script>";
					$type="#requestTutor";
					$this->redirect('mydashboard?type='.$type);
						/////////////tutor mails starts//////////////////////
				$subject_req= $this->data['RequestTutor']['subject'];
	$str=$this->Stream->query("Select id from streams where name= '$subject_req'");
	$str_id=$str[0]['streams']['id'];
	if(!empty($str_id)){
	$emails=$this->Tutor->query("Select email,name from tutors where stream_list IN ($str_id)");
    if(!empty($emails)){
        foreach($emails as $email){
            $eid=$email['tutors']['email'];
            $tname=$email['tutors']['name'];
             $to=$eid;
			$from = "support@homeworkguru.com";
			$subject = "Student has Requested for Tutor";
			$txt = "<p>Dear ".$tname.",
</p><p>A student has requested a tutor on the platform. Please find the details below :- </p><p><b>Student Name :</b> ".$name."<p/><p><b>Subject :</b> ".$subject_req."</p><p><b>Grade :</b> ".$grade."</p><p><b>Job Title :</b> ".$job_title."</p><p><b>Job Deadline :</b> ".$deadline."</p><p>Please login to your account (https://homeworkguru.com/tutors/login ) and apply for the job.</p><p>Thanks</p>";
			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

			$headers .= "From: ".$from;
		//	mail($to,$subject,$txt,$headers);
		$this->sendgridMails($to,$subject,$txt);
        }
    }
	}
	////////////////////////tutor mails end///////////////////////////
				
					}
		}
					if(!empty($this->data['User']['sched_id'])){
			$sched_id=$this->data['User']['sched_id'];
			
			$schedule = $this->Schedule->find("all",array("conditions"=>array("id"=>$sched_id)));
			$tutor_id=$schedule[0]['Schedule']['tutor_id'];
			$user_id=$userData['User']['id'];
			$this->Schedule->id=$sched_id;
			$this->Schedule->saveField("user_id",$user_id);
			$this->Schedule->query("update schedules set user_id=$user_id where id=$sched_id");
			$data['DemoChat']['demo_id'] = $sched_id;
		$data['DemoChat']['reply_from'] =  $user_id;
		$data['DemoChat']['reply_to'] = $tutor_id;
		$data['DemoChat']['reply'] = $schedule[0]['Schedule']['message'];
		$data['DemoChat']['reply_type'] = 'student';
		$data['DemoChat']['created'] = date('Y-m-d H:i:s');
		$data['DemoChat']['date'] = date('Y-m-d');
		
		$this->DemoChat->save($data);
			$tutor = $this->Tutor->find("first",array("conditions"=>array("id"=>$tutor_id)));
			$tutor_name= $tutor["Tutor"]["name"];
			//////////////////////////mail to user start////////////////////////////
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
        $this->testing($txt,$userEmail,$subject); 	 
        //////////////////////////mail to user End//////////////////////////////////////
         	////////////////////mail to admin/////////////////////////
            	
                    $mobile=$userData['User']['phone']; 
                      $country=$userData['User']['country'];
                      
                    $countryId = $this->Country->find('first', array(
	    		       'conditions' =>
                array('Country.country_id' => $country)));
                                 //   print_r($userData);                    
                                 
                     $countryName=$countryId['Country']['country_name'];
                      $tutoId = $this->Tutor->find('first', array(
	    		       'conditions' =>
                array('Tutor.id' => $tutor_id)));	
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
			/*$mailDetail = array();
			$mailDetail['to']="support@homeworkguru.com";
			$mailDetail['subject']= $this->data['User']['fname']." Wants to Connect with ".$tutor_name;
			$mailDetail['from']   ="support@homeworkguru.com";
			$mailDetail['name']	  =	$this->data['User']['fname'];
			$mailDetail['email']	  =	$this->data['User']['email'];
			$mailDetail['usermobile']	  =	$this->data['User']['phone'];
			$this->sendMail($mailDetail,$tutor);*/
		//	echo "hi";	print_r($sched_id);die;
			$type="#schedule";
			$this->redirect('mydashboard?type='.$type);
		//	$this->redirect('myAccount');
			}
                #pr($this->Session->read());
                if (!empty($payment)) {
					//$this->redirect('getPackeg');
					$this->redirect('/tutors');
					//echo "teasds";exit;
                } else {
				//	$this->redirect('/');
				
                    $this->redirect('afterRefererUpload');
                }
            }
        }
        $this->set('page', 'login');
    }
    public function getPackeg() {
		$this->layout ='login';
		#pr($this->data);
		if(!empty($this->data)){
			$this->set('subject',$this->data['Subject']['subject']);
			$this->set('grade',$this->data['Subject']['grades']);
		}else{
			$this->set('subject',$this->Session->read('Payment.subject'));
			$this->set('grade',$this->Session->read('Payment.grade'));
		}
	}
	public function buyNow() {
		$this->layout ='login';
		$this->Session->delete('Payment');
		$this->Session->delete('Subject');
		#pr($this->Session->read('Payment.grade'));
		pr($this->data);
		$this->autoRender = false;
		
	}

	public function forgotPassword() {
		$this->layout ='login';
		$this->set('page','forgot');
		
		
		$userData	=	$this->User->find('first',array('conditions'=>
													array('User.email'=>$this->data['User']['email'],
														  'User.phone'=>$this->data['User']['phone'],
														  'User.status'=>1),
													'fields'=>array('id','username','email'),									'order'=>array('username'=>'asc')));
			
		if(!empty($userData)){
		
				$characters = 'abcdefghijklmnopqrstuvwxyz0123456789';
				$string = '';
				$random_string_length = 5;
				 for ($i = 0; $i < $random_string_length; $i++) {
					  $string .= $characters[rand(0, strlen($characters) - 1)];
				 }
			$name 		=	$userData['User']['username'];
			$message	.="Dear $name,\n\n";
			$message	.="Please find your new password $string .\n\n";
			$message	.="http://www.homeworkguru.com/users/login \n\n";
			$message	.="Regards,\n";
			$message	.="Team Homeworkguru\n";
			
			$to 		=	$userData['User']['email'];
			#$to 		=	'singh.varun1985@gmail.com';
			$from 		=	"support@homeworkguru.com";
			$cc			=	'';
			$subject	=	'Forgot Password';
			$this->sendEmail($to,$name,$from,$cc,$subject,$message);
			$data	= [];
			$data['User']['id']					=	$userData['User']['id'];	
			$data['User']['password']			=	md5($string);
			$data['User']['confirmpassword']	=	md5($string);	
			
			$this->User->save($data);
			$this->Session->setFlash(__('Your password successfully send your registered Email Id.'));
			$this->redirect('login');
		}
			$this->Session->setFlash(__('Please check email id or mobile number.'));
			$this->render('login');
	}

  public function afterRefererUpload(){
    $this->loadModel('Country');
    $this->loadModel('Grade');
    $this->loadModel('Help');
    $this->loadModel('Stream');
    $this->loadModel('Tutor');
	  Configure::write('debug',0);
    date_default_timezone_set("Asia/Kolkata");
		$date = new \DateTime();
		//$date->setTimezone(new \DateTimeZone('+0800')); //GMT
		$dates= $date->format('Y-m-d H:i:s');
		$subject_data =   $this->Session->read('Subject');
		$thesis_data =   $this->Session->read('Thesis');
		$type="#question";
		$userId=$this->Session->read('user_id');
		
		if(isset($thesis_data) && !empty($thesis_data)){
			if(!empty($thesis_data['file'][0]['name'])){
        //$thesis_data["file"] = $this->Session->read('Thesisfilename');
        $thesis_data["file"] = $thesis_data['file'][0]['name'];
			}
			else{
				$thesis_data["file"] = '';
			}
			$thesis_data['status']		=	1;
			$thesis_data['user_id']		=	$this->Session->read('user_id');
			$this->Thesis->save($thesis_data);
			///////////////////////////////////MAIL TO TUTORS START////////////////////////////////////////////////////////////
      $plagiarism = array(1=>"Less 10%",2=>"10% - 25%",3=>"Not Applicable");
      $typesOfHelp	=	$this->Help->find('list',array('fields'=>array('help_name')));
      $this->set(compact('typesOfHelp'));
			$name		=	$this->Session->read('username');
			$topic = $thesis_data['topics'];
			$grade = $thesis_data['grade'];
			$plagiarism = $plagiarism[$thesis_data['Plagiarism']];
			$service =  $typesOfHelp[$thesis_data['TypesOfHelp']];
      $title = $thesis_data['title'];
    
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
              // mail($toTutor, $subjectForTutor, $messageForTutor, $headers);
              $this->sendgridMails($toTutor, $subjectForTutor, $messageForTutor);
        }
      }
      ///////////////////////////////////////MAIL TO TUTORS END////////////////////////////////////////////////////////
			$type="#thesis";
		}
		if(isset($subject_data) && !empty($subject_data)){
			$data['Subject']				=	$this->Session->read('Subject');
			$data['Subject']['status']		=	1;
			$data['Subject']['user_id']		=	$this->Session->read('user_id');
			$data['Subject']['newtime']		=	$this->Session->read('Subject.time');

			$data['Subject']['created']		=	$dates;

			if(!empty($this->Session->read('filename'))){
			  $data['Subject']['file']	=$this->Session->read('filename');
			}
			else{
			  $data['Subject']['file']	='';	
			}
		
			//isset($this->Session->read('filename'))?($this->Session->read('filename')):'';
	
			$this->Subject->save($data);
			/////////////////mail to user start//////////////////////////////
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
                                        <td valign="top" align="left" class="em_defaultlink em_font18 em_ptop" style="font-size:14px; line-height:28px; color:#7E7A7A;font-weight:300; padding-top:58px;font-family:Verdana, Calibri, Tahoma, Serif;"><span style="font-weight:600;color:black;font-size:18px;">Hey  '.$name.',</span><br>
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
      ////////////////////mail to user end/////////////////////////
	    		
	    ////////////////////mail to admin/////////////////////////
      $userData = $this->User->find('first', array(
          'conditions' =>
        array('User.id' => $userId,
            'User.status' => 1)));	
            
      $mobile=$userData['User']['phone']; 
      $country=$userData['User']['country']; 
      $countryId = $this->Country->find('first', array(
          'conditions' =>
        array('Country.country_id' => $country)));
                        
      $countryName=$countryId['Country']['country_name'];
            
      $topic=	$subject_data['topics'];
      $title=	$subject_data['title'];
      $grade=    $subject_data['grade'];
      if(!empty($subject_data['date'])){
        $deadline_date= date('d-m-Y', strtotime($subject_data['date']));
      }
      else {
        $deadline_date = 'N/A';   
      }
      $deadline_time= $subject_data['time'];
      $gradId = $this->Grade->find('first', array(
          'conditions' =>
        array('Grade.id' => $grade)));	
      $gradeName=$gradId['Grade']['name'];
                     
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
                                        Topic: '.$topic.'<br>
                                        Grade: '.$gradeName.'<br>
                                        Subject: '.$topic.'<br>
                                        Title: '.$title.'<br>
                                          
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
      // echo $txt;die;
      $userEmail="support@homeworkguru.com";
      $this->testing($txt,$userEmail,$subject); 	
      ////////////////////mail to admin end/////////////////////////

	    ////////////////////////////////////MAIL TO TUTORS START////////////////////////////////////////////////////////////
      $stream = $this->Stream->find('first', array(
	    		       'conditions' =>
                array('Stream.name' => $topic)));	
                $stream_id=$stream['Stream']['id'];
        		$search=$this->Tutor->query("SELECT email FROM tutors WHERE FIND_IN_SET($stream_id, stream_list);");
			$this->set("search",$search);

	    $from = "support@homeworkguru.com";

	    // Define email subjects and messages
	    $subjectForTutor = "A Student Has Asked You A Question";
	    $messageForTutor = "<table>
	        <tr>
           <td>Hi,<br><br>
            A student has asked you a question . Please find the details below<br>
              -Student Name: $name <br>
              -Course: $topic <br>
              -Grade: $gradeName <br>
              -Deadline Date: $deadline_date <br>
              -Deadline Time: $deadline_time <br>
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




        $type="#question";
        /*	$email = new CakeEmail();
          #pr($this->Session->read());
          $name		=	$this->Session->read('username');
          $userEmail	=	$this->Session->read('email');
          $email->from(array("support@homeworkguru.com"=> "HomeworkGuru"));
          $email->to('support@homeworkguru.com'); 
          $email->emailFormat('html'); 
          $email->subject('New Assignment Uploaded ');
          $email->send('<div align="center"><img src"http://homeworkguru.com/img/logo2.png" /></div><br/><p>An Assignment has been uploaded by <h3>'.$name.'<h3></p>'); // or use a template etc //email commented because not working.
          $this->Session->delete('Subject');
        /*	$email2 = new CakeEmail();
        $email2->from(array("support@homeworkguru.com"=> "Homework Guru"));
        $email2->to($userEmail); 
        $email2->emailFormat('html'); 
        $email2->subject('Thank you for uploading your assignment.');
        $html_student ="<html><div align='center'><img src='http://homeworkguru.com/img/logo2.png' /></div><br/><h3>Hi ".$name."</h3><p>Thank you for submitting your assignment. Currently our experts are reviewing your question and will get back to you shortly. 
        </p><br/><br/><br/>...<div>
        <p>Kind Regards,<br/>
        Allen Paul<br/>
        Homework Guru<br/>
        http://www.homeworkguru.com/</p></div></html>";	*/
      }	
			$user_id=$this->Session->read('user_id');
			$this->set("user_id",$user_id);
			
      $this->redirect('mydashboard?type='.$type);
      //	$this->redirect('myAccount');
      
  }
	function sendEmail($to,$name,$from,$cc,$subject,$message){
	
		$email = new CakeEmail();
		$email->from(array($from=> $name));
		$email->to($to);
		$email->subject($subject);
		$email->send($message); // or use a template etc
	}
	
	
	public function myAccount() {
		$this->layout ='mydashboard';
		$this->loadModel('Schedule');
		$this->loadModel('Tutor');
		$this->loadModel('Grade');
		#pr($this->Session->read());
	
		$this->paginate = array(
				'conditions' => array('user_id' => $this->Session->read('user_id')),
				'limit' => 10,
				'order' => array(
					'id' => 'desc'
				)
			);	
		$this->set('subjects',$this->paginate( $this->Subject ));

		$this->set('thesiss',$this->paginate( $this->Thesis ));
		
		$userData	=	$this->User->find('first',array('conditions'=>
													array('id'=>$this->Session->read('user_id')),'order'=>'id desc'));
			
		
		$this->set('user',$userData);
		$transaction = $this->Transaction->find('all',array('limit'=>10,'conditions'=>array("AND"=>array("user_id"=>$this->Session->read('user_id'),'status'=>0)),'fields'=>array('Transaction.*')));
		$join = array(
				array(
					'table' => 'tutors', 
					'type' => 'INNER',
					'conditions' => array('tutors.id = Schedule.tutor_id')
				),
				array(
					'table' => 'grades', 
					'type' => 'LEFT',
					'conditions' => array('grades.id = Schedule.grade_id')
				)
			);
		$whereArr = array("Schedule.user_id"=>$this->Session->read('user_id'));
		$schedule = $this->Schedule->find("all",
			array(
				"joins"		=> $join,
				"order"		=>"Schedule.id DESC",
				"conditions"=>$whereArr,
				"fields"=>array("Schedule.*","tutors.*","grades.*")
			)
		);
		$this->set('schedule',$schedule);
		//echo "<pre>";print_r($schedule);
		//die;
		$courseData	=	$this->Course->find('list',array('fields'=>array('courseId','courseName')));
		$typesOfHelp	=	$this->Help->find('list',array('fields'=>array('help_name')));
		$this->set(compact('transaction','courseData','typesOfHelp'));
	}
	public function logout() {
		$this->Session->setFlash('Signout successfully');
		$this->Session->destroy();
		$this->redirect('/');
	}

  public function signup() {
		$this->layout ='login';
    $this->loadModel('Schedule');
    $this->loadModel('Country');
    $this->loadModel('RequestTutor');

    $this->loadModel('Country');
    $this->loadModel('CityProvince');
    $this->loadModel('Locality');

    $country_array = $this->Country->find("list",array("fields"=>array("country_id","country_name")));
		$this->set('country_array', $country_array);
		//$data =  $this->Session->read('jobdata');
		//print_r($data);die;
    // $job_id = $data['RequestTutor']['id'];
    if(!empty($this->data)){
			$recemail=	$this->data['User']['email'];
			$data['User']['password'] 	= md5($this->data['User']['password']);
			$data['User']['confirmpassword'] 	= md5($this->data['User']['confirmpassword']);
			$data['User']['status']		=	1;
			$data['User']['username']	=$this->data['User']['fname'];
			$data['User']['email']		=$this->data['User']['email'];
			$data['User']['fname']		=$this->data['User']['fname'];
			$data['User']['mname']		=$this->data['User']['mname'];
			$data['User']['lname']		=$this->data['User']['lname'];
			$data['User']['phone']		=$this->data['User']['phone'];
      $data['User']['country']		=$this->data['User']['country'];
			$data['User']['currency']		=$this->data['currency'];
			
			$this->User->save($data);
			$userData	=	$this->User->find('first',array('order'=>'id DESC'));


      $searchCountry = $this->data['User']['country'];
      $searchCity    = $this->data['User']['city'];
      $searchLocality = $this->data['User']['locality'];
      // Start: Fetch country and city:
      $country = $this->Country->find('first', array(
          'conditions' => array(
              'Country.country_id' => $searchCountry
          ),
          'fields' => array('Country.country_name')
      ));

      $countryName = !empty($country)
          ? $country['Country']['country_name']
          : '';

      $city = $this->CityProvince->find('first', array(
          'conditions' => array(
              'CityProvince.id' => $searchCity
          ),
          'fields' => array('CityProvince.province')
      ));

      $cityName = !empty($city)
          ? $city['CityProvince']['province']
          : '';
      // END: Fetch country and city:
			
      /*$mail = new PHPMailer();

      //$mail->IsSMTP();
      $mail->Host = "homeworkguru.com";
      $mail->SMTPAuth = true;
      $mail->SMTPSecure = "ssl";
      $mail->Port = 587;
      $mail->Username = "support@homeworkguru.com";
      $mail->Password = "homeworkguru15@15987";

      $mail->From = "support@homeworkguru.com";
      $mail->FromName = "homework";
      $mail->AddAddress($recemail);
      //$mail->AddReplyTo("mail@mail.com");

      $mail->IsHTML(true);

      $mail->Subject = "Register hello user";
      $mail->Body = "Test Mail<b>in bold!</b>";
      //$mail->AltBody = "This is the body in plain text for non-HTML mail clients";

      if(!$mail->Send())
      {
      //echo "Message could not be sent. <p>";
      //echo "Mailer Error: " . $mail->ErrorInfo;
      //exit;
      }

      //echo "Message has been sent";
      */
            
		
			if(!empty($this->data['User']['sched_id'])){
        $sched_id=$this->data['User']['sched_id'];
        
        $schedule = $this->Schedule->find("all",array("conditions"=>array("id"=>$sched_id)));
        $tutor_id=$schedule[0]['Schedule']['tutor_id'];
        $user_id=$userData['User']['id'];
        $this->Schedule->id=$sched_id;
        $this->Schedule->saveField("user_id",$user_id);
        
        //$this->Schedule->updateAll(array('Schedule.user_id'=>$user_id),array('Schedule.id'=> $sched_id));
        $this->Schedule->query("update schedules set user_id=$user_id where id=$sched_id");
        $tutor = $this->Tutor->find("first",array("conditions"=>array("id"=>$tutor_id)));
        $tutor_name= $tutor["Tutor"]["name"];
        /*$mailDetail = array();
        $mailDetail['to']="support@homeworkguru.com";
        $mailDetail['subject']= $this->data['User']['fname']." Wants to Connect with ".$tutor_name;
        $mailDetail['from']   ="support@homeworkguru.com";
        $mailDetail['name']	  =	$this->data['User']['fname'];
        $mailDetail['email']	  =	$this->data['User']['email'];
        $mailDetail['usermobile']	  =	$this->data['User']['phone'];
        $this->sendMail($mailDetail,$tutor);*/
			
			}
			$this->Session->write('user_id',$userData['User']['id']);
			$this->Session->write('username',$userData['User']['username']);
			$this->Session->write('email',$userData['User']['email']);
			
      $requestTutor = $this->Session->read('RequestTutor');
      if(!empty($requestTutor)){
        $user_id=$userData['User']['id'];
        $requestTutor['RequestTutor']['user_id']= $user_id;
        $ids =  $this->RequestTutor->save($requestTutor);
				$req_tutor_id=$this->RequestTutor->getLastInsertId();
				if($this->RequestTutor->id){
					$details=$this->RequestTutor->query("Select request_tutors.*,users.email,users.username,countries.country_name,cities.city,grades.name from request_tutors left join countries on countries.country_id=request_tutors.country left join cities on cities.id=request_tutors.city left join grades on grades.id=request_tutors.grade left join users on users.id=request_tutors.user_id where request_tutors.id=$req_tutor_id");
					//echo "<pre>";print_r($details);die;
					$from="support@homeworkguru.com";
					$to = $details[0]['users']['email'];
					$subject = "Thank you for requesting a tutor";
					$txt = "Thank you for requesting a tutor. We will connect with you shortly.";
					$headers = "MIME-Version: 1.0" . "\r\n";
					$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

					$headers .= "From: ".$from;
					
					mail($to,$subject,$txt,$headers);
					$name		=	$details[0]['users']['username'];
					$email		=	$details[0]['users']['email'];
					$subject_name	=	$details[0]['request_tutors']['subject'];
					$grade	=	$details[0]['grades']['name'];
					$country	=	$details[0]['countries']['country_name'];
					$city	=	$details[0]['cities']['city'];
					$job_title	=	$details[0]['request_tutors']['job_title'];
					$job_description	=	$details[0]['request_tutors']['job_description'];
					$expert_type	=	$details[0]['request_tutors']['expert_type'];
					$deadline	=	$details[0]['request_tutors']['deadline'];
					$language	=	$details[0]['request_tutors']['language'];
					$currency	=	$details[0]['request_tutors']['currency'];
					$amount	=	$details[0]['request_tutors']['amount'];
					$price_type	=	$details[0]['request_tutors']['price_type'];
					
					$to = "support@homeworkguru.com";
					$subject = " A new tutor has been requested";
					$txt = "<table><tr>
					<td>Name</td>
					<td>Email</td>
					<td>Subject</td>
					<td>Grade</td>
					<td>Country</td>
					<td>City</td>
					<td>Job Title</td>
					<td>Job Description</td>
					<td>Expert Type</td>
					<td>Deadline</td>
					<td>Language</td>
					<td>Currency</td>
					<td>Amount</td>
					<td>Price Type</td>
					</tr>
					<tr>
					<td>".$name."</td>
					<td>".$email."</td>
					<td>".$subject_name."</td>
					<td>".$grade."</td>
					<td>".$country."</td>
					<td>".$city."</td>
					<td>".$job_title."</td>
					<td>".$job_description."</td>
					<td>".$expert_type."</td>
					<td>".$deadline."</td>
					<td>".$language."</td>
					<td>".$currency."</td>
					<td>".$amount."</td>
					<td>".$price_type."</td>
					</tr></table>";
					//$txt = "Name : ".$name." Email :".$userEmail." Mobile:".$mobile ;
					$headers = "MIME-Version: 1.0" . "\r\n";
					$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

					$headers .= "From: ".$email;
					
					mail($to,$subject,$txt,$headers);
					echo "<script>alert('Thank you for posting your requirement, an expert will connect with you shortly.')</script>";
					$type="#requestTutor";
					$this->redirect('mydashboard?type='.$type);
				}
		  }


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
                      <td valign="top" align="left" class="em_defaultlink em_font18 em_ptop" style="font-size:14px; line-height:28px; color:#7E7A7A;font-weight:300; padding-top:58px;font-family:Verdana, Calibri, Tahoma, Serif;"><span style="font-weight:600;color:black;font-size:18px;">Hey  '.$this->data['User']['fname'].',</span><br>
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
      // $this->testing($txt,$recemail,$subject); 
      /////////////////////////////////SEND EMAIL TO USER/STUDENT END////////////////////////////////////////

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
                      Student First Name: '.$this->data['User']['fname'].'<br>
                      Student Last Name: '.$this->data['User']['lname'].'<br>
                      Email Id: '.$recemail.'<br>
                      Phone: '.$this->data['User']['phone'].'<br>
                      Country: '.$countryName.'<br>
                      City: '.$cityName.'<br>
                        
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
      // echo $txt;die;
      $this->testing($txt,$userEmail,$subject);  
      ///////////////////////////////////////MAIL TO ADMIN END////////////////////////////////////////////////////////

			$payment	=	$this->Session->read('Payment.subject');
			if(!empty($payment)){
				$this->redirect('getPackeg');
			}else{				
        if(!empty($this->data['User']['sched_id'])){
			    $type="#schedule";
			    $this->redirect('mydashboard?type='.$type);
			   // $this->redirect('myAccount');
			  }
        echo "<script>alert('Thankyou! You have been Registered successfully');</script>";
    
        $this->redirect('afterRefererUpload');
        // $this->redirect('myAccount');
		  }	
    }/*else{
        $this->render('login');
        $this->redirect('/');
      }*/
  }
	
	public function editProfile() {
		$this->layout ='login';
			 $this->loadModel('Help');
         
		$userData	=	$this->User->find('first',array('conditions'=>
													array('id'=>$this->Session->read('user_id')),'order'=>'id desc'));
			
		$this->set('user',$userData);
		
		
		if(!empty($this->data)){
			#$data['User']['password'] 	= md5($this->data['User']['password']);
			#$data['User']['confirmpassword'] 	= md5($this->data['User']['confirmpassword']);
			$data['User']['status']		=	1;
			$data['User']['id']		=	$this->data['User']['id'];;
			$data['User']['username']	=$this->data['User']['fname'];
			$data['User']['email']		=$this->data['User']['email'];
			$data['User']['fname']		=$this->data['User']['fname'];
			$data['User']['mname']		=$this->data['User']['mname'];
			$data['User']['lname']		=$this->data['User']['lname'];
			$data['User']['phone']		=$this->data['User']['phone'];
			$this->User->save($data);
			$this->Session->setFlash('Edit successfully');
			$this->redirect('mydashboard');
		}
		
	}
	
	
	
		
	public function home() {
		$this->layout ='home';
		$this->loadModel('City');
		$this->loadModel('CityProvince');
		$this->loadModel('Tutor');
		$this->set('title_for_layout','Learn From Home | Teach At Home - Homework Guru');
		$this->set('keywords_for_layout','Homework Help, Assignment help, Online Tutors,Biology Homework Help, Statistics Homework Help, Finance Homework Help, Economics Homework Help, Accounting Homework Help');
		$this->set('meta_description','Find Tutors, Trainers, Academic Experts and Mentors. Connect to a tutor in 60 seconds, 24x7. Choose from 10,000+ Academic Experts.');
		 $meta_title = "Homework Guru provides 24/7, tutors, trainers, academic experts and mentors for learners from K–12 through college, graduate school, continuing education, and career- Powered by AI.";
    $this->set('meta_title',$meta_title);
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
        //old code//
	   // $subjectAndStream = array_merge($subjectsWithPrefix,$streamsWithPrefix);
	   //new code//
	   $subjectAndStream = $streamsWithPrefix;
		$this->set("subjectAndStream",$subjectAndStream);
		$subjectsWithPrefix1 = array(""=>"Subject");
		foreach ($subjects as $key => $value) {
			$subjectsWithPrefix1[$value] = $value;
		}
		$streamsWithPrefix1 = array();
		foreach ($streams as $key => $value) {
			$streamsWithPrefix1[$value] = $value;
		}

	   // $subjectAndStream1 = array_merge($subjectsWithPrefix1,$streamsWithPrefix1);
	   $subjectAndStream1 = $streamsWithPrefix1;
		$this->set("subjectAndStream1",$subjectAndStream1);
    $departments = $this->Department->find("list");
    $this->set("departments",$departments);
		$subjectsWithPrefix2 = array(""=>"Subject");
		foreach ($subjects as $key => $value) {
			$subjectsWithPrefix2[$value] = $value;
		}
		$streamsWithPrefix2 = array();
		foreach ($streams as $key => $value) {
			$streamsWithPrefix2[$value] = $value;
		}

	   // $subjectAndStream2 = array_merge($subjectsWithPrefix2,$streamsWithPrefix2);
	   $subjectAndStream2 = $streamsWithPrefix2;
		$this->set("subjectAndStream2",$subjectAndStream2);
		//print_r($subjectAndStream2);die;
		$typesOfHelp	=	$this->Help->find('list',array('fields'=>array('help_name'), 'order' => 'id DESC'));
		$this->set(compact('typesOfHelp','course_type'));
	    //	$city_array = $this->City->find("list",array("fields"=>array("city","city")));
	//	$this->set('city_array', $city_array);
	
	$city_array = $this->CityProvince->find("list",array("fields"=>array("id","province")));
	$this->set('city_array', $city_array);
	
	//print_r($groupedResults);die;
		$this->render('index');
		
	}
	public function downloadAssignment($id=NULL,$filename=NULL) {
		
		$this->layout  =  false;
		$this->loadModel('Subject');
		#$pageData	=	$this->Subject->find('first',array('conditions'=>array('id'=>$id)));
		$name	=	$filename;		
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
	
	function userTransaction(){
		
		$data['Transaction']['amount']	=	$this->data['price'];
		$data['Transaction']['subject']	=	$this->data['subject'];
		$data['Transaction']['grade']	=	$this->data['grades'];
		$data['Transaction']['user_id']	=	$this->Session->read('user_id');
		$this->Transaction->save($data);
		$this->autoRender =	false;
	}
	public function admin_getStream($dept){
		$this->layout ='ajax';
		$streams = $this->Stream->find("list",array('conditions'=>array('deptId'=>$dept)));
		$stream_arr = [];
		$i = 0;
		$optionHtml = "<option>My Stream</option>";
		foreach($streams as $k=>$v){
			$optionHtml .= "<option value = $k >$v</option>";
		}
		echo $optionHtml;
		exit;
		
	}
	public function admin_getSubject($streamId){
		$this->layout ='ajax';
		$dept = $this->Stream->find("all",array('conditions'=>array('Stream.id'=>$streamId),'fields'=>'departments.name','joins'=> array( array(
			'table' => 'departments', 
			'type' => 'INNER',
			'conditions' => array('departments.id = Stream.deptId')				
		))));
		$subjects = $this->Stream_subject_mapping->find("all",array('joins' => array(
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
		=>$streamId),'fields' => array('Stream_subject_mapping.id','coresubjects.id','coresubjects.name','streams.id','streams.name'),'order' => array('Stream_subject_mapping.id'=>'desc')
		));
		$streamName = $subjects[0]["streams"]['name'];
		$department = $dept[0]["departments"]["name"];
		$this->set("subjects",$subjects);
		$this->set("department",$department);
		$this->set("streamName",$streamName);

		//exit; 	
	}
	public function admin_unmappedSubject($subjectMappingId){
		$this->Stream_subject_mapping->delete($subjectMappingId);
		echo 1 ;
		exit;
	}
	public function fetchCourse($courseId){
		$courseData	=	$this->Course->find('all',array('conditions'=>
		array('Course.courseType'=>$courseId),'order'=>array('courseId'=>'asc')));
		$course_html = "";
		foreach($courseData as $course){
			$course_html.="<option value=".$course["Course"]["courseId"]." >".$course["Course"]["courseName"]."</option>";
		}
		echo $course_html;
exit;
	}
	
	
	public function testing($txt,$userEmail,$subject){
	   Configure::write('debug', 0);
	  
$mail = new PHPMailer();

//$mail->IsSMTP();
$mail->Host = "homeworkguru.com";
$mail->SMTPAuth = true;
$mail->SMTPSecure = "ssl";
$mail->Port = 587;
$mail->Username = "support@homeworkguru.com";
$mail->Password = "homeworkguru15@15987";

$mail->From = "support@homeworkguru.com";
$mail->FromName = "Homework Guru";
$mail->AddAddress($userEmail);
//$mail->AddReplyTo("mail@mail.com");

$mail->IsHTML(true);

$mail->Subject = $subject;
$mail->Body = $txt;
//$mail->AltBody = "This is the body in plain text for non-HTML mail clients";

if(!$mail->Send())
{
echo "Message could not be sent. <p>";
echo "Mailer Error: " . $mail->ErrorInfo;
exit;
}

echo "Message has been sent";

		

	}
	
	
	public function sendmail()
    {    
        $email         = new CakeEmail();
        $email_to      = 'monika.prajapati23@gmail.com';
        $email_msg     = 'hi user';
        $email_subject = 'ggg';
        
        $email->to($email_to);
        $email->subject($email_subject);
        $mail_status = @$email->send($email_msg);
     
        if (!$mail_status) {
            return FALSE;
        }
        return TRUE;
    }
    
    	
	function admin_addInstitute(){
		$this->layout ='adminDefault';
		$this->loadModel('Country');
		$this->loadModel('Institute');
		$country = $this->Country->find('list', array('fields'=>array('country_id', 'country_name')));
		$this->set(compact('country'));
		
		if($this->data){
			$in=$this->data['User']['institute'];
			$country_id=$this->data['User']['country_id'];
			$insData=array();
			$insData1=array();
			$insData=explode(',',$in);
			$insData1=explode(',',$in);
			foreach($insData as $ins){
			$schedule = $this->Institute->find("all",array("conditions"=>array("institute"=>$ins,'country_id'=>$country_id)));
			$insData=$schedule[0]['Institute']['institute'];
			if(!empty($insData)){
				//$this->Session->setFlash('Data insert failed '.$insData.' institute already exist!');
				// $this->Flash->flash('The Stock Details has been saved');
				 //return $this->redirect(['action' => 'addInstitute']);
			}
			else{
				$this->Institute->query("Insert into institutes (country_id,institute) values('$country_id','$ins')");	
			}
			
			}
			
			/*foreach($insData1 as $ins1){
			
			$this->Institute->query("Insert into institutes (country_id,institute) values('$country_id','$ins1')");
			
			}*/
			if($country_id){
			
			$institutesMap = $this->Institute->find("all",array('joins' => array(
						array(
							'table' => 'countries', 
							'type' => 'INNER',
							'conditions' => array('countries.country_id = Institute.country_id')				
						)
					),'conditions'=>array('Institute.country_id'
					=>$country_id),'fields' => array('Institute.id','Institute.institute','countries.country_name')
					,'order' => array('Institute.id'=>'desc')));
			$this->set(compact('institutesMap'));
			}
		}
		
	}
	
	public function admin_getInstitute($country_id){
		
		$this->layout ='ajax';
		$this->loadModel('Institute');
		$this->loadModel('Country');

		$institutesMap = $this->Institute->find("all",array('joins' => array(
						array(
							'table' => 'countries', 
							'type' => 'INNER',
							'conditions' => array('countries.country_id = Institute.country_id')				
						)
					),'conditions'=>array('Institute.country_id'
					=>$country_id),'fields' => array('Institute.id','Institute.institute','countries.country_name')
					,'order' => array('Institute.id'=>'desc')));
					
			$this->set(compact('institutesMap'));
			//echo $institutesMap;
			$data.="<div id='subjectMap'>";

    if(isset($institutesMap) && !empty($institutesMap)){ 
        $data.="<div class='streamsSubject'>
            <table>
                <tr>
                    <th>Country</th>
                    <th>Institutes</th>
                    <th>Action</td>
                </tr>";
          
              
                foreach($institutesMap as $institute){
                 $id=$institute['Institute']['id'];
                        $data.="<tr><td><label class='streamName'>".$institute['countries']['country_name']."</label></td><td><label class='subjectName'>".$institute['Institute']['institute']."</label></td>
                            <td><span class='deleteSubject'><button class='subject-delete-btn' onclick='unmappedInstitute(this,".$id.")'>Delete</button></span> </td>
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
	
	
	public function admin_unmappedInstitute($instituteMappingId){
	  //  echo $instituteMappingId;die;
		$this->loadModel('Institute');
		$this->Institute->delete($instituteMappingId);
		echo 1 ;
		exit;
	}
	
		public function admin_deleteInstitute($instituteMappingId){
	   // echo $instituteMappingId;die;
		$this->loadModel('Institute');
		$this->Institute->delete($instituteMappingId);
		echo 1 ;
		exit;
	}
	
	function admin_addCity(){
		$this->layout ='adminDefault';
		$this->loadModel('Country');
		$this->loadModel('City');
		$country = $this->Country->find('list', array('fields'=>array('country_id', 'country_name')));
		$this->set(compact('country'));
		
		if($this->data){
			
			$cit=$this->data['User']['city'];
			$country_id=$this->data['User']['country_id'];
			$cityData=array();
			$cityData1=array();
			$cityData=explode(',',$cit);
			$cityData1=explode(',',$cit);
			foreach($cityData as $city){
			$schedule = $this->City->find("all",array("conditions"=>array("city"=>$city,'country_id'=>$country_id)));
			$cityData=$schedule[0]['City']['city'];
			if(!empty($cityData)){
				//$this->Session->setFlash('Data insert failed '.$cityData.' city already exist!');
				// $this->Flash->flash('The Stock Details has been saved');
				// return $this->redirect(['action' => 'addCity']);
			}
			else{
			$this->City->query("Insert into cities (country_id,city) values('$country_id','$city')");	
			}
			
			}
			/*foreach($cityData1 as $city1){
			
			$this->City->query("Insert into cities (country_id,city) values('$country_id','$city1')");
			
			}*/
			if($country_id){
			
			$cityMap = $this->City->find("all",array('joins' => array(
						array(
							'table' => 'countries', 
							'type' => 'INNER',
							'conditions' => array('countries.country_id = City.country_id')				
						)
					),'conditions'=>array('City.country_id'
					=>$country_id),'fields' => array('City.id','City.city','countries.country_name')
					,'order' => array('City.id'=>'desc')));
			$this->set(compact('cityMap'));
			}
		}
		
	}
	
		public function admin_getCity($country_id){
		
		$this->layout ='ajax';
		$this->loadModel('City');
		$this->loadModel('Country');

		$cityMap = $this->City->find("all",array('joins' => array(
						array(
							'table' => 'countries', 
							'type' => 'INNER',
							'conditions' => array('countries.country_id = City.country_id')				
						)
					),'conditions'=>array('City.country_id'
					=>$country_id),'fields' => array('City.id','City.city','countries.country_name')
					,'order' => array('City.id'=>'desc')));
					
			$this->set(compact('cityMap'));
			//echo $institutesMap;
			$data.="<div id='subjectMap'>";

    if(isset($cityMap) && !empty($cityMap)){ 
        $data.="<div class='streamsSubject'>
            <table>
                <tr>
                    <th>Country</th>
                    <th>Institutes</th>
                    <th>Action</td>
                </tr>";
          
            
                foreach($cityMap as $city){
                  $cityId= $city['City']['id'];
                        $data.="<tr><td><label class='streamName'>".$city['countries']['country_name']."</label></td><td><label class='subjectName'>".$city['City']['city']."</label></td>
                            <td><span class='deleteSubject'><button class='subject-delete-btn' onclick='unmappedCity(this,".$cityId.")'>Delete</button></span> </td>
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
	
	
	public function admin_unmappedCity($cityMappingId){
		$this->loadModel('City');
		$this->loadModel('CityProvince');
		$this->City->delete($cityMappingId);
		echo 1 ;
		exit;
	}
	
	function mydashboard(){
		$this->layout ='mydashboard';
		$this->loadModel('Schedule');
		$this->loadModel('Tutor');
		$this->loadModel('Grade');
		$this->loadModel('RequestTutor');
	    $this->loadModel('Product');
        $this->loadModel('Order');
        $this->loadModel('Job');
	//  Configure::write('debug',1);

		#pr($this->Session->read());
	$userid=$this->Session->read('user_id');
	$this->set('userid',$userid);
	
		$this->paginate = array(
				'conditions' => array('user_id' => $this->Session->read('user_id')),
				'limit' => 10,
				'order' => array(
					'id' => 'desc'
				)
			);	
		$this->set('subjects',$this->paginate( $this->Subject ));

		$this->set('thesiss',$this->paginate( $this->Thesis ));
		
		$userData	=	$this->User->find('first',array('conditions'=>
													array('id'=>$userid),'order'=>'id desc'));
			
		
		$this->set('userData',$userData);

		$transaction = $this->Transaction->find('all',array('limit'=>10,'conditions'=>array("AND"=>array("user_id"=>$this->Session->read('user_id'),'status'=>0)),'fields'=>array('Transaction.*')));
		$join = array(
				array(
					'table' => 'tutors', 
					'type' => 'INNER',
					'conditions' => array('tutors.id = Schedule.tutor_id')
				),
				array(
					'table' => 'grades', 
					'type' => 'LEFT',
					'conditions' => array('grades.id = Schedule.grade_id')
				)
			);
		$whereArr = array("Schedule.user_id"=>$this->Session->read('user_id'));
		$schedule = $this->Schedule->find("all",
			array(
				"joins"		=> $join,
				"order"		=>"Schedule.id DESC",
				"conditions"=>$whereArr,
				"fields"=>array("Schedule.*","tutors.*","grades.*")
			)
		);
		$this->set('schedule',$schedule);
			$join = array(
				
				array(
					'table' => 'grades', 
					'type' => 'LEFT',
					'conditions' => array('grades.id = RequestTutor.grade')
				)
			);
		$whereArr = array("RequestTutor.user_id"=>$this->Session->read('user_id'));
		$requestTutor = $this->RequestTutor->find("all",
			array(
				"joins"		=> $join,
				"order"		=>"RequestTutor.id DESC",
				"conditions"=>$whereArr,
				"fields"=>array("RequestTutor.*","grades.*")
			)
		);
		$this->set('requestTutor',$requestTutor);
		
	//	echo "<pre>";print_r($requestTutor);
	//	die;
		$courseData	=	$this->Course->find('list',array('fields'=>array('courseId','courseName')));
		$typesOfHelp	=	$this->Help->find('list',array('fields'=>array('help_name')));
		
		$userId = $this->Session->read('user_id');

     $user_orders = $this->Order->find('all', array(
        'conditions' => array(
            'Order.user_id' =>$userId

        ),        
      ));
      /*	$appliedJob = $this->Job->find("all",
			array(
				"joins"		=> array(
				
				array(
					'table' => 'applied_student_job', 
					'type' => 'LEFT',
					'conditions' => array('applied_student_job.job_id = Job.id')
				)
			),
				"order"		=>"Job.id DESC",
				"conditions"=> array("applied_student_job.user_id"=>$this->Session->read('user_id')),
				"fields"=>array("Job.*","applied_student_job.*")
			)
		);
		$this->set('appliedJob',$appliedJob);*/
		$this->set(compact('transaction','courseData','typesOfHelp','user_orders'));
	}
	
	function admin_addServices(){
		$this->layout ='adminDefault';
		$this->loadModel('Help');
	    //	$helps = $this->Help->find('all',array('order'=>'id desc'));

        $helps =  $this->Help->find(
                    "all",
                    array(
                      "order"=>"id desc",
                      "conditions"=>array(
                                      "is_deleted"=>0
                                    )
                    )
              );

		$this->set(compact('helps'));
		
		if($this->data){
			$data['Help']['help_name']		=	$this->data['User']['help_name'];
			$this->Help->save($data);
			$this->redirect('/admin/users/addServices');
		}
	}
	
	function admin_addSubCategories(){
	    
        $this->layout ='adminDefault';
        $this->loadModel('Help');
        $helps = $this->Help->find('all',array('order'=>'id desc'));
    
        $helpsArray = [];
        foreach ($helps as $help) {
            $helpsArray[$help['Help']['id']] = $help['Help']['help_name'];
        }
    
        $subCategories = $this->Help->query("SELECT * FROM service_subcategory INNER JOIN helps ON service_subcategory.category_id = helps.id WHERE helps.is_deleted = 0 AND service_subcategory.is_deleted = 0");
        //print_r($subCategories);
    
        $this->set(compact('helps', 'helpsArray','subCategories'));
        
        if($this->data){
            //echo "<pre>"; print_r($this->data); die;
          $category_id = $this->data['User']['category_id'];
          $subcategory_name = $this->data['User']['sub_category'];
    
          $this->Help->query("Insert into service_subcategory (category_id,subcategory_name) values('$category_id','$subcategory_name')"); 
    
          $this->redirect('/admin/users/addSubCategories');
        }
    
    }
    
    function fetchSubCategories($category_id){
    
        $this->loadModel('Help');
        
        $subCategories = $this->Help->query("SELECT * FROM service_subcategory WHERE category_id = $category_id AND is_deleted = 0");
    
        if (!empty($subCategories)) {
          
          $options = '';
          $options.='<option  value="">Select sub category</option>';
          foreach ($subCategories as $data) {
             $options.='<option  value="'.$data['service_subcategory']['id'].'">'.$data['service_subcategory']['subcategory_name'].'</option>';
          }
    
        } else {
           $options.='<option  value="">No sub-category found</option>';
        }
        
        echo $options;
    
        exit;
    }

    public function admin_unmappedSubCategory($serviceId){
    
        $this->loadModel('Help');
        // $this->Help->query("DELETE FROM service_subcategory WHERE id = $serviceId");
    
        $this->Help->query("
            UPDATE service_subcategory 
            SET is_deleted = 1 
            WHERE id = $serviceId
        ");
    
        echo 1 ;
        exit;
    }
	
	public function admin_unmappedServices($serviceId){
		$this->loadModel('Help');
			$this->loadModel('Pageservice');
		$find = $this->Help->find("all",array("conditions"=>array("id"=>$serviceId)));
			$servData=$find[0]['Help']['help_name'];
		$this->Help->delete($serviceId);
		$this->Pageservice->deleteAll(array('services' => $servData));

		echo 1 ;
		exit;
	}
	
	public function profilepic(){
		$this->loadModel('User');
		//echo "hi";
		$userid=$this->data['userid'];
		$tmp_name = $_FILES["photo"]["tmp_name"];
		$uploads_dir = 'img/userphoto';
							$names 	=	$_FILES["photo"]["name"];
							$names	=	explode(".",$names);
							$name		=	$names[0]."_".time().".".$names[1];
							move_uploaded_file($tmp_name, "$uploads_dir/$name");
			$this->User->query("update users set photo='$name' where id=$userid");	
		$this->redirect('/users/mydashboard?type=#question');
	}
	
	public function addResume(){
		$this->loadModel('User');
		//echo "hi";
		$userid=$this->data['userid'];
		$tmp_name = $_FILES["resume"]["tmp_name"];
		$uploads_dir = 'studentresume/';
							$names 	=	$_FILES["resume"]["name"];
							$names	=	explode(".",$names);
							$name		=	$names[0]."_".time().".".$names[1];
							move_uploaded_file($tmp_name, "$uploads_dir/$name");
			$this->User->query("update users set resume='$name' where id=$userid");	
		$this->redirect('/users/mydashboard?type=#question');
	}
	
	function admin_addKeywords(){
		$this->layout ='adminDefault';
		$this->loadModel('Keyword');
		$keywords = $this->Keyword->find('all',array('order'=>'id desc'));
		$this->set(compact('keywords'));
		
		if($this->data){
			$data['Keyword']['keyword']		=	$this->data['User']['keyword'];
			$this->Keyword->save($data);
			$this->redirect('/admin/users/addKeywords');
		}
	}
	public function admin_unmappedkeywords($keywordId){
		$this->loadModel('Keyword');
			$this->loadModel('Pagekeyword');
		$find = $this->Keyword->find("all",array("conditions"=>array("id"=>$keywordId)));
			$keyData=$find[0]['Keyword']['keyword'];
		$this->Keyword->delete($keywordId);
		$this->Pagekeyword->deleteAll(array('keywords' => $keyData));

		echo 1 ;
		exit;
	}
	
	
		
	function admin_addCityProvince(){
		$this->layout ='adminDefault';
		$this->loadModel('Country');
		$this->loadModel('City');
			$this->loadModel('CityProvince');
		$country = $this->Country->find('list', array('fields'=>array('country_id', 'country_name')));
		$this->set(compact('country'));
		
		if($this->data){
		
			$cit=$this->data['User']['city_pro'];
			$country_id=$this->data['User']['country_id'];
			$city_id=$this->data['User']['city_id'];
			$pincode=$this->data['User']['pincode'];
		
			$cityProData=array();
			$cityProData=explode(',',$cit);
		    $citydata = array_filter(array_map('trim', $cityProData));
		    if($citydata){
			    foreach($citydata as $citypro){
// 			$schedule = $this->CityProvince->find("all",array("conditions"=>array("province"=>$citypro,'country_id'=>$country_id,'city_id'=>$city_id)));
// 			$cityPData=$schedule[0]['CityProvince']['province'];

             $this->CityProvince->query("Insert into city_provinces (country_id,city_id,province) values('$country_id',$city_id,'$citypro')"); 
			    }
		    }
// 			if(!empty($cityPData)){
// 			     $this->CityProvince->query("UPDATE city_provinces SET pincode = '$pincode' WHERE city_id = $city_id");
			
// 			}
// 			else{
// 			                      $this->CityProvince->query("Insert into city_provinces (country_id,city_id,province) values('$country_id',$city_id,'$citypro')"); 	
// 			}
			
			
		
		  //  if($city_id){
		  //       $this->CityProvince->query("UPDATE city_provinces SET pincode = '$pincode' WHERE city_id = $city_id");
		  //  }
		   

			if($country_id){
			    
			
			
			$cityMap = $this->CityProvince->find("all",array('joins' => array(
						array(
							'table' => 'countries', 
							'type' => 'INNER',
							'conditions' => array('countries.country_id = CityProvince.country_id')				
						),
						array(
							'table' => 'cities', 
							'type' => 'INNER',
							'conditions' => array('cities.id = CityProvince.city_id')				
						)
					),'conditions'=>array('CityProvince.country_id'
					=>$country_id,'CityProvince.city_id'
					=>$city_id),'fields' => array('CityProvince.id','CityProvince.province','countries.country_name','cities.city','CityProvince.pincode')
					,'order' => array('CityProvince.id'=>'desc')));
			$this->set(compact('cityMap'));
			}
		}
		
	}
	
	public function admin_getCityProvince($city_id){

		$this->layout ='ajax';
		$this->loadModel('City');
		$this->loadModel('Country');
        $this->loadModel('CityProvince');

     
		$cityMap = $this->CityProvince->find("all",array('joins' => array(
						array(
							'table' => 'countries', 
							'type' => 'INNER',
							'conditions' => array('countries.country_id = CityProvince.country_id')				
						),
						array(
							'table' => 'cities', 
							'type' => 'INNER',
							'conditions' => array('cities.id = CityProvince.city_id')				
						)
					),'conditions'=>array('CityProvince.city_id'
					=>$city_id),'fields' => array('CityProvince.id','CityProvince.province','countries.country_name','cities.city')
					,'order' => array('CityProvince.id'=>'desc')));
			$this->set(compact('cityMap'));
				//	print_r($cityMap);die;
			$data.="<div id='subjectMap'>";

    if(isset($cityMap) && !empty($cityMap)){ 
        $data.="<div class='streamsSubject'>
            <table>
                <tr>
                    <th>Country</th>
                    <th>City</th>
                     <th>Province</th>
               
                    <th>Action</td>
                </tr>";
          
              
                foreach($cityMap as $city){
                   $cityId= $city['CityProvince']['id'];
                        $data.="<tr><td><label class='streamName'>".$city['countries']['country_name']."</label></td><td><label class='subjectName'>".$city['cities']['city']."</label></td>
                        <td><label class='subjectName'>".$city['CityProvince']['province']."</label></td>
                       
                            <td><span class='editSubject'><a href='/users/deleteCityprovince/$cityId' class='subject-delete-btn'>Delete
                 					</a></span> </td>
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
	
	
		public function admin_getCityProvinces($tutorcity_id){

		$this->layout ='ajax';
		$this->loadModel('City');
		$this->loadModel('Country');
        $this->loadModel('CityProvince');
        $this->loadModel('Locality');

     
		$cityMap = $this->Locality->find("all",array('joins' => array(
						array(
							'table' => 'cities', 
							'type' => 'INNER',
							'conditions' => array('cities.id = Locality.state_id')				
						),
							array(
							'table' => 'city_provinces', 
							'type' => 'INNER',
							'conditions' => array('city_provinces.id = Locality.city_id')				
						),
							array(
							'table' => 'countries', 
							'type' => 'INNER',
							'conditions' => array('countries.country_id = cities.country_id')				
						)
					),'conditions'=>array('Locality.city_id'
					=>$tutorcity_id),'fields' => array('Locality.id','city_provinces.province','countries.country_name','cities.city','Locality.locality','Locality.pincode','Locality.latitude', 'Locality.longitude')
					,'order' => array('Locality.id'=>'desc')));
			$this->set(compact('cityMap'));
				//	print_r($cityMap);die;
			$data.="<div id='subjectMap'>";

    if(isset($cityMap) && !empty($cityMap)){ 
        $data.="<div class='streamsSubject'>
            <table style='width:70%'>
                <tr>
                    <th>Country</th>
                    <th>City</th>
                     <th>Province</th>
                    <th>Locality</th>
                    <th>Pincode</th>
                    <th>Latitude</th>
                    <th>Longitude</th>
                    <th>Action</th>
                </tr>";
          
              
                foreach($cityMap as $city){
                  $cityId= $city['Locality']['id'];
                        $data.="<tr>
                        <td><label class='streamName'>".$city['countries']['country_name']."</label></td>
                        <td><label class='subjectName'>".$city['cities']['city']."</label></td>
                        <td><label class='subjectName'>".$city['city_provinces']['province']."</label></td>
                        <td><label class='subjectName'>".$city['Locality']['locality']."</label></td>
                        <td><label class='subjectName'>".$city['Locality']['pincode']."</label></td>
                        <td><label class='subjectName'>".$city['Locality']['latitude']."</label></td>
                        <td><label class='subjectName'>".$city['Locality']['longitude']."</label></td>
                      
                          <td>
                            <span class='editSubject'>
                                 <a href='/users/editLocality/$cityId'  class='subject-delete-btn'>Edit</a>
                            </span> &nbsp;
                              <span class='editSubject'>
                                    <a href='/users/deleteLocality/$cityId' class='subject-delete-btn'>Delete
                 					</a>
             					</span>
                        </td>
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
	
	public function admin_addLocality(){
	   // Configure::write('debug',1);
    $this->layout ='adminDefault';
    $this->loadModel('Country');
    $this->loadModel('City');
    $this->loadModel('CityProvince');
    $this->loadModel('Locality');
    $country = $this->Country->find('list', array('fields'=>array('country_id', 'country_name')));
    $this->set(compact('country'));
    
    if($this->data){
    //echo "<pre>"; print_r($this->data);die;
      $tutorcity_id=$this->data['User']['tutorcity'];
      $country_id=$this->data['User']['country_id'];
      $city_id=$this->data['User']['city_id'];
      $pincode=0;
      $locality=$this->data['User']['locality'];
      $localityProData=array();
      $localityProData=explode(',',$locality);
         $localityProData = array_filter(array_map('trim', $localityProData));

        // Join localities into a single string
        //$localitiesString = implode(',', $localityProData);
    
        if($localityProData){
      
            foreach ($localityProData as $locality) {
            //print_r($locality);die;
            $getdata = $this->getZipLatLong($country_id,$city_id,$tutorcity_id,$locality);
            
            $lat = $long = null;
            if(!empty($getdata['latitude'])) {
                $lat = $getdata['latitude'];
                $long = $getdata['longitude'];
                $pincode = $getdata['pincode'];
            }
            //Make sure to properly escape your variables to prevent SQL injection
            $this->Locality->query("INSERT INTO localities (country_id, state_id, city_id, locality, pincode, latitude, longitude) VALUES ('$country_id', '$city_id', '$tutorcity_id', '$locality', '$pincode', '$lat', '$long')");
            }
        }

      $cityMap = $this->Locality->find("all",array('joins' => array(
            array(
              'table' => 'countries', 
              'type' => 'INNER',
              'conditions' => array('countries.country_id =Locality.country_id')       
            ),
            array(
              'table' => 'cities', 
              'type' => 'INNER',
              'conditions' => array('cities.id = Locality.state_id')       
            ),
               array(
              'table' => 'city_provinces', 
              'type' => 'INNER',
              'conditions' => array('city_provinces.id = Locality.city_id')       
            )
          ),'conditions'=>array('Locality.country_id'
          =>$country_id,'Locality.state_id'=>$city_id,'Locality.city_id'
          =>$tutorcity_id),'fields' => array('Locality.id','city_provinces.province','countries.country_name','cities.city','Locality.locality')
          ,'order' => array('Locality.id'=>'desc')));
         
      $this->set(compact('cityMap'));
    
    }
    
  }
  
  public function admin_addLatLong(){
     // Configure::write('debug',1);
    $this->layout ='adminDefault';
    $this->loadModel('Country');
    $this->loadModel('City');
    $this->loadModel('CityProvince');
    $this->loadModel('Locality');
    $country = $this->Country->find('list', array('fields'=>array('country_id', 'country_name')));
    $this->set(compact('country'));
    
    $cityMap = $this->Locality->query('SELECT 
                      latitude_longitude.id,
                      city_provinces.province,
                      countries.country_name,
                      cities.city,
                      latitude_longitude.latitude,
                      latitude_longitude.longitude
                  FROM latitude_longitude
                  INNER JOIN countries 
                      ON countries.country_id = latitude_longitude.country_id
                  INNER JOIN cities 
                      ON cities.id = latitude_longitude.state_id
                  INNER JOIN city_provinces 
                      ON city_provinces.id = latitude_longitude.city_id
                  
                  ORDER BY 
                      latitude_longitude.id DESC');

    $this->set(compact('cityMap'));

    if($this->data){
    
      $tutorcity_id = $this->data['User']['tutorcity'];
      $country_id   = $this->data['User']['country_id'];
      $city_id      = $this->data['User']['city_id'];
      $latitude     = $this->data['User']['latitude'];
      $longitude     = $this->data['User']['longitude'];

      $this->Locality->query("INSERT INTO latitude_longitude (country_id, state_id, city_id, latitude, longitude) VALUES ('$country_id', '$city_id', '$tutorcity_id', '$latitude', '$longitude')");

      

      $cityMap = $this->Locality->find("all",array('joins' => array(
            array(
              'table' => 'countries', 
              'type' => 'INNER',
              'conditions' => array('countries.country_id =Locality.country_id')       
            ),
            array(
              'table' => 'cities', 
              'type' => 'INNER',
              'conditions' => array('cities.id = Locality.state_id')       
            ),
               array(
              'table' => 'city_provinces', 
              'type' => 'INNER',
              'conditions' => array('city_provinces.id = Locality.city_id')       
            )
          ),'conditions'=>array('Locality.country_id'
          =>$country_id,'Locality.state_id'=>$city_id,'Locality.city_id'
          =>$tutorcity_id),'fields' => array('Locality.id','city_provinces.province','countries.country_name','cities.city','Locality.locality')
          ,'order' => array('Locality.id'=>'desc')));
         
      $this->set(compact('cityMap'));
    
    } //End of if condition 
    
  } //End of the function
  
  
   public function admin_unmappedCityProvince($cityMappingId){
    $this->loadModel('CityProvince');
    $this->CityProvince->delete($cityMappingId);
    echo 1 ;
    exit;
  }
  
	public function deleteLocality($id){
	    // Configure::write('debug', 1);
	   
      $this->layout ='adminDefault';
    
		$this->loadModel('Locality');
		$this->Locality->delete($id);
		
	    return $this->redirect('../admin/users/addLocality');
	
	}
	
		public function deleteCityprovince($id){
	    //Configure::write('debug', 1);
	   
        $this->layout ='adminDefault';
    
		$this->loadModel('CityProvince');
		$this->CityProvince->delete($id);
		
	    return $this->redirect('../admin/users/addCityProvince');
	
	}
	
		public function editLocality($id){
	    //Configure::write('debug', 1);
	   
        $this->layout ='adminDefault';
	    $this->loadModel('Locality');
        $locality_id = $id; 
        
    	$locality = $this->Locality->find('all', array(
			    'conditions' => array(
			        'Locality.id' => $id
	        )		    
		));
	
        $this->set('locality', $locality);
     
	}
	
	public function updateLocality(){
	   // Configure::write('debug', 1);
	
        $this->layout ='adminDefault';
	    $this->loadModel('Locality');
       
        if($this->data){
            $locality_id=$this->data['User']['id'];
            $locality=$this->data['User']['locality'];
            $pincode=$this->data['User']['pincode'];
            $latitude=$this->data['User']['latitude'];
            $longitude=$this->data['User']['longitude'];
            //$pincode=0;
            $localityProData=array();
            $localityProData=explode(',',$locality);
            $localityProData = array_filter(array_map('trim', $localityProData));
    
            // Join localities into a single string
            $localitiesString = implode(',', $localityProData);
        
            if($localityProData){
               $this->Locality->query("UPDATE localities SET locality = '$localitiesString', pincode = '$pincode', latitude = '$latitude', longitude = '$longitude' WHERE id = $locality_id");
            }
         return $this->redirect('/users/editLocality/' . $locality_id . '?msg=success');

        }
	}
	
	
	 public function getCityProvince($aid){
    	$this->loadModel('CityProvince');
    	$sarea=$this->CityProvince->find('all', array('conditions'=>array('city_id'=>$aid), 'fields'=>array('id', 'province')));
    	$op='<option value="">Select City/Province</option>';
    	foreach($sarea as $data){
    		$op.='<option value="'.$data['CityProvince']['id'].'">'.$data['CityProvince']['province'].'</option>';
    	}
    	echo $op;die;
	 }
	 
	  public function getLocality($aid){
    	$this->loadModel('Locality');
    	$sarea=$this->Locality->find('all', array('conditions'=>array('city_id'=>$aid), 'fields'=>array('id', 'locality','pincode')));
    	$op='<option value="">Select Locality</option>';
    	foreach($sarea as $data){
    		$op.='<option value="'.$data['Locality']['id'].'" data-pincode ="'.$data['Locality']['pincode'].'">'.$data['Locality']['locality'].'</option>';
    	}
    	echo $op;die;
	 }
	///////////////////////////////////////////////////////////////////////////////////////
	public function template(){
		$this->layout='template';
	}
    ///////////////////////////////////////////////////////////////chat//////////////////////
    ////////////////////////////////////////////////////////////////////////////////////////	
	public function chat(){
		$this->layout='chat';
	}
	
	public function addChat(){
		$this->loadModel('DemoChat');
		$this->layout='chat';
		//print_r($this->data);die;
		$id=$this->data['User']['demo_id'];
		$tutor_id =  $this->data['User']['reply_from'];
		$data['DemoChat']['demo_id'] = $this->data['User']['demo_id'];
		$data['DemoChat']['reply_from'] = $this->data['User']['reply_from'];
		$data['DemoChat']['reply_to'] = $this->data['User']['reply_to'];
		$data['DemoChat']['reply'] = $this->data['User']['msg'];
		$data['DemoChat']['reply_type'] = 'student';
		$data['DemoChat']['created'] = date('Y-m-d H:i:s');
		$data['DemoChat']['date'] = date('Y-m-d');
		$this->DemoChat->save($data);
		$lastId=$this->DemoChat->getInsertID();
		$this->DemoChat->query("update demo_chats set status=1 where id < $lastId and demo_id=$id and reply_type='teacher'");
		$this->redirect(array('controller'=>'Users','action'=>'chat?id='.$id.'&tid='.$tutor_id));	
	}
	
		public function qchat(){
		$this->layout='chat';
	}
	
	public function addQChat(){
		$this->loadModel('QuestionChat');
		$this->layout='chat';
		//print_r($this->data);die;
		$id=$this->data['User']['subject_id'];
		$tutor_id=$this->data['User']['reply_to'];
		$data['QuestionChat']['subject_id'] = $this->data['User']['subject_id'];
		$data['QuestionChat']['reply_from'] = $this->data['User']['reply_from'];
		$data['QuestionChat']['reply_to'] = $this->data['User']['reply_to'];
		$data['QuestionChat']['reply'] = $this->data['User']['msg'];
		$data['QuestionChat']['reply_type'] = 'student';
		$data['QuestionChat']['created'] = date('Y-m-d H:i:s');
		$data['QuestionChat']['date'] = date('Y-m-d');
		$this->QuestionChat->save($data);
		$lastId=$this->QuestionChat->getInsertID();
		$this->QuestionChat->query("update question_chats set status=1 where id < $lastId and subject_id=$id and reply_type='teacher'");
		$this->redirect(array('controller'=>'Users','action'=>'qchat?id='.$id.'&tid='.$tutor_id));	
	}
	
    	public function echat(){
		$this->layout='chat';
	}
	
	public function echat2(){
		$this->layout='chat';
	}
	
	public function addEChat(){
		$this->loadModel('EditingChat');
		$this->layout='chat';
		//print_r($this->data);die;
		$id=$this->data['User']['theses_id'];
		$tutor_id=$this->data['User']['reply_to'];
		$data['EditingChat']['theses_id'] = $this->data['User']['theses_id'];
		$data['EditingChat']['reply_from'] = $this->data['User']['reply_from'];
		$data['EditingChat']['reply_to'] = $this->data['User']['reply_to'];
		$data['EditingChat']['reply'] = $this->data['User']['msg'];
		$data['EditingChat']['reply_type'] = 'student';
		$data['EditingChat']['created'] = date('Y-m-d H:i:s');
		$data['EditingChat']['date'] = date('Y-m-d');
		$this->EditingChat->save($data);
		$lastId=$this->EditingChat->getInsertID();
		$this->EditingChat->query("update editing_chats set status=1 where id < $lastId and theses_id=$id and reply_type='teacher'");
		$this->redirect(array('controller'=>'Users','action'=>'echat?id='.$id.'&tid='.$tutor_id));	
	}
	
    	public function rtchat(){
		$this->layout='chat';
	}
	
	public function addRtChat(){
		$this->loadModel('ReqtutorChat');
		$this->layout='chat';
		//print_r($this->data);die;
		$id=$this->data['User']['req_tutor_id'];
		$tutor_id=$this->data['User']['reply_to'];
		$data['ReqtutorChat']['req_tutor_id'] = $this->data['User']['req_tutor_id'];
		$data['ReqtutorChat']['reply_from'] = $this->data['User']['reply_from'];
		$data['ReqtutorChat']['reply_to'] = $this->data['User']['reply_to'];
		$data['ReqtutorChat']['reply'] = $this->data['User']['msg'];
		$data['ReqtutorChat']['reply_type'] = 'student';
		$data['ReqtutorChat']['created'] = date('Y-m-d H:i:s');
		$data['ReqtutorChat']['date'] = date('Y-m-d');
		$this->ReqtutorChat->save($data);
		$lastId=$this->ReqtutorChat->getInsertID();
		$this->ReqtutorChat->query("update reqtutor_chats set status=1 where id < $lastId and req_tutor_id=$id and reply_type='teacher'");
		$this->redirect(array('controller'=>'Users','action'=>'rtchat?id='.$id.'&tid='.$tutor_id));	
	}
	
    
   public function viewProductListing($formattedValue) {
   // Configure::write('debug', 1);
    $this->layout ='product';
    $this->loadModel('Product');
    $this->loadModel('Tutor');
    $this->loadModel('Department');
    
    $searchInput  = $this->data['Product']['type'];
    $user_id=$this->Session->read('user_id');
    $departmentId = $formattedValue;
    $product_data = $this->Product->find('all', array(
        'conditions'=>array(
            'Product.product_department' => $departmentId,
            'Product.post_type' => 'product'
        ),
        'order' => array('Product.id' => 'DESC')
    ));
    $department = $this->Department->find('first', array(
        'conditions' => array(
            'Department.id' => $departmentId
        )
    ));
    
    // Initialize an array to hold tutor data
    $tutors = array();

    // Check if there are products and retrieve tutor data
    if (!empty($product_data)) {
        foreach ($product_data as $product) {
            $userId = $product['Product']['user_id'];
            $tutor = $this->Tutor->find('first', array(
                'conditions' => array('Tutor.id' => $userId)
            ));
            // Add the tutor data to the product data
            $product['Tutor'] = $tutor['Tutor'];
            $tutors[] = $product;
        }
    }

    // Set the combined data for the view
    $this->set('product_data', $tutors);
    $this->set('user_id', $user_id);
    // $this->set('category_name', ucfirst($selectedValue));
    $this->set('category_name', $department['Department']['name']);
    $this->render('viewProductListing');
   
          
  } //End of the function

  public function viewproduct($id){
    //Configure::write('debug', 2);
    $this->layout  =  "requestTutorProduct";
    $this->loadModel('Product');
    $this->loadModel('Department');
    $this->loadModel('Stream');
    $this->loadModel('Grade');
      
    $products = $this->Product->find('first', array(
        'conditions' => array('Product.id' => $id)
    ));

    $product_department_id = $products['Product']['product_department'];
    $department = $this->Department->find('first', array(
          'conditions' => array(
              'Department.id' => $product_department_id 
          ),'fields' => array('Department.name')        
        ));


    $product_stream_id = $products['Product']['product_stream'];
    $stream = $this->Stream->find('first', array(
          'conditions' => array(
              'Stream.id' => $product_stream_id 
          ),'fields' => array('Stream.name')        
        ));
    $product_grade_id = $products['Product']['product_grade'];
    $grade = $this->Grade->find('first', array(
          'conditions' => array(
              'Grade.id' => $product_grade_id 
          ),'fields' => array('Grade.name')       
        ));
    // print_r($grade['Grade']['name']);die;
    $user_id=$this->Session->read('user_id');
    
    
    //Start structured data
    $s_data_type  = 'Product';
    $s_data_name  = $products['Product']['product_title'];
    $s_data_image = 'https://homeworkguru.com/img/images/productImage/'.$products['Product']['product_thumbnail']; //Need full path
    $s_data_url   = 'https://www.homeworkguru.com/tutor-products/'.$products['Product']['id'];
    $s_data_description     = $products['Product']['product_detail'];
     
    //Get tutor name
    $tutorProfile = $this->Tutor->find('first', array(
                    'conditions' => array('Tutor.id' => $products['Product']['user_id'])
                  ));

    $s_data_seller_name = !empty($tutorProfile['Tutor']['institute_name']) ? $tutorProfile['Tutor']['institute_name'] : $tutorProfile['Tutor']['name'];

    $s_data_offer_currency  = $products['Product']['product_currency'];
    $s_data_offer_price  = $products['Product']['product_price'];

    $structuredData = array(
                        's_data_type'           => $s_data_type,
                        's_data_name'           => $s_data_name,
                        's_data_image'          => $s_data_image,
                        's_data_url'            => $s_data_url,
                        's_data_description'    => $s_data_description,
                        's_data_seller_type'    => 'Organization',
                        's_data_seller_name'    => $s_data_seller_name,
                        's_data_offer_currency' => $s_data_offer_currency,
                        's_data_offer_price'    => $s_data_offer_price

                      );
   
    $this->set("structuredData",$structuredData);
    //end of structured data
    $this->set("department",$department);
    $this->set("stream",$stream);
    $this->set("grade",$grade);
    $this->set('products', $products);
    $this->set('user_id', $user_id);
    $meta_description = 'Find the best ✔ Qualified ✔ Experienced ✔ Trusted '.$products["Product"]["product_type"].' products. Get ✔reviews ✔ratings ✔contact details of '.$products['Product']['product_subject'].' Teachers at Homework Guru.';
    $this->set('meta_description', $meta_description);

    // echo $id;die;
    
   
    
  }
  
  public function viewservice($id){

    //Configure::write('debug', 2);
    $this->layout  =  "requestTutorService";
    $this->loadModel('Product');
    $this->loadModel('Department');
    $this->loadModel('Stream');
    $this->loadModel('Grade');
      
    $products = $this->Product->find('first', array(
        'conditions' => array('Product.id' => $id)
    ));

    $product_department_id = $products['Product']['product_department'];
    $department = $this->Department->find('first', array(
          'conditions' => array(
              'Department.id' => $product_department_id 
          ),'fields' => array('Department.name')        
        ));


    $product_stream_id = $products['Product']['product_stream'];
    $stream = $this->Stream->find('first', array(
          'conditions' => array(
              'Stream.id' => $product_stream_id 
          ),'fields' => array('Stream.name')        
        ));
    $product_grade_id = $products['Product']['product_grade'];
    $grade = $this->Grade->find('first', array(
          'conditions' => array(
              'Grade.id' => $product_grade_id 
          ),'fields' => array('Grade.name')       
        ));
    //print_r($produts['Products']['product_subjects']);die;
    $user_id=$this->Session->read('user_id');
    
    //Start structured data
    $s_data_type  = 'Product';
    $s_data_name  = $products['Product']['product_title'];
    $s_data_image = 'https://homeworkguru.com/img/images/productImage/'.$products['Product']['product_thumbnail']; //Need full path
    $s_data_url   = 'https://www.homeworkguru.com/tutor-services/'.$products['Product']['id'];
    $s_data_description     = $products['Product']['product_detail'];
     
    //Get tutor name
    $tutorProfile = $this->Tutor->find('first', array(
                    'conditions' => array('Tutor.id' => $products['Product']['user_id'])
                  ));

    $s_data_seller_name = !empty($tutorProfile['Tutor']['institute_name']) ? $tutorProfile['Tutor']['institute_name'] : $tutorProfile['Tutor']['name'];

    $s_data_offer_currency  = $products['Product']['product_currency'];
    $s_data_offer_price  = $products['Product']['product_price'];

    $structuredData = array(
                        's_data_type'           => $s_data_type,
                        's_data_name'           => $s_data_name,
                        's_data_image'          => $s_data_image,
                        's_data_url'            => $s_data_url,
                        's_data_description'    => $s_data_description,
                        's_data_seller_type'    => 'Organization',
                        's_data_seller_name'    => $s_data_seller_name,
                        's_data_offer_currency' => $s_data_offer_currency,
                        's_data_offer_price'    => $s_data_offer_price

                      );
   
    $this->set("structuredData",$structuredData);
    //end of structured data 
    
    $this->set("title_for_layout",$s_data_name);
    $this->set("department",$department);
    $this->set("stream",$stream);
    $this->set("grade",$grade);
    $this->set('products', $products);
    $this->set('user_id', $user_id);
    $meta_description = 'Find the best ✔ Qualified ✔ Experienced ✔ Trusted '.$products['Product']['product_subject'].' services. Get ✔reviews ✔ratings ✔contact details of Teachers at Homework Guru.';
    $this->set('meta_description', $meta_description);
//print_r($meta_description);die;
    // echo $id;die;
    
   
    
  } //End of the function
  
  public function viewServiceListing($category_slug = null,$subcategory_slug = null) {
   // Configure::write('debug', 1);
    $this->layout ='product';
    $this->loadModel('Product');
    $this->loadModel('Tutor');
    $this->loadModel('Help');

    //if (isset($this->data)) {
    //  $category_id = $this->data['category_id'];
    //  $sub_category_id = $this->data['sub_category_id'];
    //} else {
      $category_id = "";
      $sub_category_id = "";
        
        /* Slug ko text me convert karo */
        if (!empty($category_slug)) {
            $category_name = str_replace('-', ' ', $category_slug);

            $category = $this->Help->find('first', [
                'conditions' => [
                    'LOWER(Help.help_name)' => strtolower($category_name)
                ],
                'fields' => ['Help.id', 'Help.help_name']
            ]);
        
            if (!empty($category)) {
                $category_id = $category['Help']['id'];
                $category_name = $category['Help']['help_name'];
            }
        }

        if (!empty($subcategory_slug) && !empty($category_id)) {
            $sub_name = strtolower(str_replace('-', ' ', $subcategory_slug));
        
            $subCategories = $this->Help->query("
                SELECT service_subcategory.id, service_subcategory.subcategory_name
                FROM service_subcategory 
                INNER JOIN helps 
                    ON service_subcategory.category_id = helps.id 
                WHERE service_subcategory.category_id = ?
                AND LOWER(service_subcategory.subcategory_name) = ?
                AND helps.is_deleted = 0 
                AND service_subcategory.is_deleted = 0
                LIMIT 1
            ", [$category_id, $sub_name]);
        
            if (!empty($subCategories)) {
                $sub_category_id = $subCategories[0]['service_subcategory']['id'];
                $sub_category_name = $subCategories[0]['service_subcategory']['subcategory_name'];
            }
        }

    //}
    
    
   // $searchInput  = $this->data['Product']['type'];
    $user_id=$this->Session->read('user_id');
   // $selectedValue = str_replace('-', ' ', $formattedValue); 

    if ( $category_id != '' && $sub_category_id == '') {

      $product_data = $this->Product->find('all', array(
          'conditions' => array(
                            // 'Product.is_verified' => 1,
                            'Product.post_type' => 'service',
                            'Product.category_id' => $category_id
                          ),
                          'order' => array(
                              'Product.id' => 'DESC'
                          )
      ));
    } else if ($category_id != '' && $sub_category_id != '') {

      $product_data = $this->Product->find('all', array(
          'conditions' => array(
                            // 'Product.is_verified' => 1,
                            'Product.post_type' => 'service',
                            'Product.category_id' => $category_id,
                            'Product.sub_category_id' => $sub_category_id
                          ),
                          'order' => array(
                              'Product.id' => 'DESC'
                          )
      ));

    } else {

      $product_data = $this->Product->find('all', array(
          'conditions' => array(
                            // 'Product.is_verified' => 1,
                            'Product.post_type' => 'service'
                          ),
                          'order' => array(
                              'Product.id' => 'DESC'
                          )
      ));

    }
    
    
    // Initialize an array to hold tutor data
    $tutors = array();

    // Check if there are products and retrieve tutor data
    if (!empty($product_data)) {
        foreach ($product_data as $product) {
            $userId = $product['Product']['user_id'];
            $tutor = $this->Tutor->find('first', array(
                'conditions' => array('Tutor.id' => $userId)
            ));
            // Add the tutor data to the product data
            $product['Tutor'] = $tutor['Tutor'];
            $tutors[] = $product;
        }
    }

    // Set the combined data for the view
    $this->set('category_name', $category_name);
    $this->set('sub_category_name', $sub_category_name);
    $this->set('product_data', $tutors);
    $this->set('user_id', $user_id);
    $this->render('viewServiceListing');
   
  }//End of the function
 
    public function setusersessionlogin() {
    $this->layout ='requestTutorProduct';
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
  
 
 public function viewproductpayment(){
     Configure::write('debug', 2);
   // $this->layout  =  "requestTutorProduct";
    $this->loadModel('Product');
    $this->loadModel('Order');
    // $order = $this->Order->find("all");
    // print_r($order);die;
    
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
            // $email = $this->data['useremail'];
            //$email = 'pooja1701sharma@gmail.com';
            $price = ($this->data['totalAmount']/100);
            $tutor_id = $this->data['tutor_id'];
            $user_id = $this->data['user_id']; 
           
            $currency_type = $this->data['currency_type'];
            $method = "Razorpay";
            
            $data['Order']['created_at'] = date('Y-m-d H:i:s');
	        $data['Order']['user_id'] = $user_id;
	        $data['Order']['tutor_id'] = $tutor_id;
	        $data['Order']['product_price'] = $price;
	        $data['Order']['transaction_id'] = $razorpay_payment_id;
	        $data['Order']['method'] = 'Razorpay';
	        $data['Order']['email'] = null;
	        $data['Order']['currency_type'] = $currency_type;
	        $data['Order']['product_id'] = $razorpay_order_id;
	        
		    $add=$this->Order->save($data);
        	}

        
    }
 }
    
    //////////////////////////////////chat////////////////////////////
    
     public function paypage() {
        	$this->layout='home'; 
     }
     
      public function getLocalityAll($city){
    	$this->loadModel('Locality');
    	$this->loadModel('CityProvince');
    //	$cities = $this->CityProvince->find("first",array('conditions'=>array('id'=>$city)));
    	$sarea=$this->Locality->find('all', array('conditions'=>array('city_id'=>$city), 'fields'=>array('id', 'locality')));
    	$op='<option value="">Select Locality</option>';
    	foreach($sarea as $data){
    		$op.='<option value="'.$data['Locality']['id'].'">'.$data['Locality']['locality'].'</option>';
    	}
    	echo $op;die;
	 }
	 
	 public function admin_forgot_password() {

        $this->layout = 'forgot_password';
        $err_msg = $suss_msg = "";
        if ($this->request->is('post')) {
            // Fixed email (as per your requirement)
            // $email2 = 'asfak.khang@gmail.com';
            $email = 'support@homeworkguru.com';
            $post_email = $this->request->data('User.email');
            // Find user
            $user = $this->User->findByEmail($post_email);

            if (empty($user)) {
                $this->set("err_msg","This email is not associated with any user. Please try a registered email address.");
                return $this->render('admin_forgot_password');
            }

            // Generate secure token
            $token = $this->generateToken(40);
            $expire = date('Y-m-d H:i:s', strtotime('+10 minutes'));
            // Save token
            //$this->User->id = $user['User']['id'];
            //$this->User->saveField('reset_token', $token);
            //$this->User->saveField('reset_token_expire', $expire);

            $this->User->id = $user['User']['id'];
            $this->User->save([
                'reset_token' => $token,
                'reset_token_expire' => $expire
            ], false);
            

            // Reset password link
            $resetLink = Router::url(array(
                'admin' => true,
                'controller' => 'users',
                'action' => 'reset_password',
                $token
            ), true);

            // Send mail
            //$this->sendResetPasswordEmail($email, $resetLink);
            $txt = "For $post_email Click the link below to reset your password. For security reasons, the link will expire in 10 minutes. <br>
                       <a href='$resetLink'>$resetLink</a>";
            $message = $this->sendEmailForPassword($txt,$email,'Password Reset Request');
            // $this->sendEmailForPassword($txt,$email2,'Password Reset Request');
            if($message) {
                $this->set("suss_msg", "A password reset link has been sent to your email address. Please check your inbox.");
            } else { 
                $this->set("err_msg", "Failed to send the password reset email. Kindly try again later or contact support.");
            }
            return $this->render('admin_forgot_password');
        }
    }
    
    function generateToken($length = 40) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $token = '';
        for ($i = 0; $i < $length; $i++) {
            $token .= $characters[rand(0, strlen($characters) - 1)];
        }
        return $token;
    }

    /**
     * Admin Reset Password Page
     */
    public function admin_reset_password($token = null) {
        $this->layout = 'reset_password';
        $err_msg = $suss_msg = "";
        if (!$token) {
            $this->set("err_msg","Invalid token.");
            return $this->render('admin_reset_password');
        }

        $user = $this->User->findByResetToken($token);

        if (empty($user)) {
            $this->set("err_msg","Password reset token is invalid token or expired. Please try again.");
            return $this->render('admin_reset_password');
        }

        // Check expiry
        if (strtotime($user['User']['reset_token_expire']) < time()) {
            $this->set("err_msg","Password reset token expired. Please try again.");
            return $this->render('admin_reset_password');
            //return $this->redirect(array('admin' => true, 'action' => 'forgot_password'));
        }

        if ($this->request->is('post')) {

            $password = $this->request->data['User']['password'];
            $confirm  = $this->request->data['User']['confirm_password'];

            if ($password !== $confirm) {
                $this->set("err_msg","Passwords do not match.");
                return $this->render('admin_reset_password');
            }

            // Update password AuthComponent::password($password)
            //$password = Security::hash($this->data['User']['password'], 'sha1', true);
            $password = Security::hash($this->data['User']['password'], 'md5', false);
            $this->User->id = $user['User']['id'];
            $this->User->saveField('password', $password);
            $this->User->saveField('confirmpassword', $password);

            // Clear token
            $this->User->saveField('reset_token', null);
            $this->User->saveField('reset_token_expire', null);

            // Send success email
            $txt = "Your password has been changed successfully.";
            $this->sendEmailForPassword($txt,"support@homeworkguru.com",'Password has been changed');
            // $this->sendEmailForPassword($txt,"asfak.khang@gmail.com",'Password has been changed');

            $this->set("suss_msg","Your password has been successfully reset. Redirecting in 5 seconds...");
            $this->set('token', $token);
            $this->response->header('Refresh: 5; url=' . Router::url(array(
                'controller' => 'users',
                'action' => 'login',
                'admin' => true
            ), true));
            return $this->render('admin_reset_password');
        }

        $this->set('token', $token);
    }

    
    /**
     * Email – Password Successfully Changed
     */
    public function sendEmailForPassword($txt,$userEmail,$subject){
	    $mail = new PHPMailer();
        //$mail->IsSMTP();
        $mail->Host = "homeworkguru.com";
        $mail->SMTPAuth = true;
        $mail->SMTPSecure = "ssl";
        $mail->Port = 587;
        $mail->Username = "support@homeworkguru.com";
        $mail->Password = "homeworkguru15@15987";
        
        $mail->From = "support@homeworkguru.com";
        $mail->FromName = "Homework Guru";
        $mail->AddAddress($userEmail);
        //$mail->AddReplyTo("mail@mail.com");
        
        $mail->IsHTML(true);
        
        $mail->Subject = $subject;
        $mail->Body = $txt;
        //$mail->AltBody = "This is the body in plain text for non-HTML mail clients";
        
        if(!$mail->Send()) {
            return false;
        }
        return true;
	}
    
    function admin_addBoards(){
		$this->layout ='adminDefault';
		$this->loadModel('Board');

        $helps =  $this->Board->find(
                    "all",
                    array(
                      "order"=>"id desc",
                      "conditions"=>array(
                                      "is_deleted"=>0
                                    )
                    )
              );

		$this->set(compact('helps'));
		
		if($this->data){
			$data['Board']['board_name']		=	$this->data['User']['board_name'];
			$this->Board->save($data);
			$this->redirect('/admin/users/addBoards');
		}
	}
	
	public function admin_deleteBoard($boardId){
		$this->loadModel('Board');
		$this->Board->delete($boardId);
		echo 1 ;
		exit;
	}
	
	
	/**
     * Admin function to update lat, long and pincode
     * URL: /admin/user/update_geo?limit=10
     */
    public function admin_updateGeo() {
        die;
        $this->loadModel('Locality');
        $limit = isset($this->request->query['limit']) ? (int)$this->request->query['limit'] : 10;
        
        // Fetch locations with state_id=2 and pincode=0
        $locations = $this->Locality->find('all', array(
            'fields' => array(
                'Locality.*',
                'Country.country_name',
                'State.city',
                'City.province'
            ),
            'joins' => array(
                array(
                    'table' => 'countries',
                    'alias' => 'Country',
                    'type' => 'LEFT',
                    'conditions' => array(
                        'Locality.country_id = Country.country_id'
                    )
                ),
                array(
                    'table' => 'cities',
                    'alias' => 'State',  // alias matches join
                    'type' => 'LEFT',
                    'conditions' => array(
                        'Locality.state_id = State.id'
                    )
                ),
                array(
                    'table' => 'city_provinces',
                    'alias' => 'City',   // alias matches join
                    'type' => 'LEFT',
                    'conditions' => array(
                        'Locality.city_id = City.id'
                    )
                )
            ),
            'conditions' => array(
                //'Locality.id' =>9897,       
                //1,4,5,7,8,9,10,11,12,14,16,32
                //'Locality.state_id' => 45,
                //'Locality.city_id' => 1234,
                //'Locality.country_id' => 1,
                'Locality.latitude IS NULL',
                'Locality.pincode' => 0
            ),
            'limit' => $limit
        ));

        //echo "<pre>";print_r($locations);
        $apiKey = 'AIzaSyASlhQAb9HYgIBmKtWxGtMiQvoq7kNGL_s';

        $updatedCount = 0;
        $updatedWithPincodeCount = 0;
        foreach ($locations as $loc) {

            $locality_id = trim($loc['Locality']['id']);
            $locality = trim($loc['Locality']['locality']);
            $city = trim($loc['City']['province']);
            $state = trim($loc['State']['city']);
            $country = $loc['Country']['country_name'];
            
            $fullAddress = urlencode($locality.", ".$city.", ".$state.", ".$country);
            
            $url = "https://maps.googleapis.com/maps/api/geocode/json?address={$fullAddress}&key={$apiKey}";

            $response = file_get_contents($url);
            $data = json_decode($response, true);
           
//echo "<pre>";print_r($data);die;
            if (!empty($data['results'][0])) {
                $lat = $data['results'][0]['geometry']['location']['lat'];
                $lng = $data['results'][0]['geometry']['location']['lng'];

                $pincode = null;
                foreach ($data['results'][0]['address_components'] as $component) {
                    if (in_array('postal_code', $component['types'])) {
                        $pincode = $component['long_name'];
                        break;
                    }
                }

                // Prepare data for update
                $updateData = array(
                    'Locality' => array(
                        'id' => $locality_id,
                        'latitude' => floatval($lat),
                        'longitude' => floatval($lng)
                    )
                );

                if ($pincode) {
                    $updateData['Locality']['pincode'] = $pincode;
                }
echo "<pre>";print_r($updateData);
                // Save to DB
                if ($this->Locality->save($updateData, false)) {
                    $updatedCount++;
                    if($pincode){
                        $updatedWithPincodeCount++;
                    }
                } else {
                    //echo "<pre>";
                    echo "Failed to save: \n";
                    //print_r($updateData);
                    //print_r($this->Locality->validationErrors);
                    //echo "</pre>";
                }
            }
        }

        echo "$updatedCount locations updated successfully.\n";
        echo "$updatedWithPincodeCount locations updated successfully with pincode.\n";
        die;
    }
    
    
    /**
     * Admin function to update lat, long and pincode
     * URL: /admin/user/update_pincode?limit=10
     */
    public function admin_updatePincode() {
        die;
        $this->loadModel('Locality');
        $limit = isset($this->request->query['limit']) ? (int)$this->request->query['limit'] : 10;
        
        // Fetch locations with state_id=2 and pincode=0
        $locations = $this->Locality->find('all', array(
            'conditions' => array(
                //'Locality.country_id' => 91,
                'Locality.pincode' => 0,
                'NOT' => array(
                    'Locality.latitude' => null
                )
            ),
            'order' => array(
                'Locality.id' => 'ASC'
            ),
            'limit' => $limit
        ));

        //echo "<pre>";print_r($locations);die;
        $apiKey = 'AIzaSyASlhQAb9HYgIBmKtWxGtMiQvoq7kNGL_s';

        $updatedCount = 0;
        foreach ($locations as $loc) {

            $locality_id = trim($loc['Locality']['id']);
            $lat = trim($loc['Locality']['latitude']);
            $long = trim($loc['Locality']['longitude']);
            
            
            $fullAddress = $lat.",".$long;
            
            $url = "https://maps.googleapis.com/maps/api/geocode/json?address={$fullAddress}&key={$apiKey}";

            $response = file_get_contents($url);
            $data = json_decode($response, true);
           
//cho "<pre>";print_r($data);die;
            if (!empty($data['results'][0])) {
                $pincode = null;
                foreach ($data['results'][0]['address_components'] as $component) {
                    if (in_array('postal_code', $component['types'])) {
                        $pincode = $component['long_name'];
                        break;
                    }
                }

                if ($pincode) {
                    $updateData = array(
                        'Locality' => array(
                            'id' => $locality_id,
                            'pincode' => $pincode
                        )
                    );
                    echo "<pre>";print_r($updateData);
                    if ($this->Locality->save($updateData, false)) {
                        $updatedCount++;
                    }
                }

            }
        }

        echo "$updatedCount locations updated successfully.\n";
        die;
    }
    
    
    // it is only for echat2.ctp for login student's R & D purpuse
    public function fetchChat()
    {
        
        $this->autoRender = false;
        $this->loadModel('Thesis');
        // CakePHP 2.x POST data
        $thesis_id = isset($this->request->data['thesis_id']) 
            ? $this->request->data['thesis_id'] : null;
    
        $tutor_id = isset($this->request->data['tutor_id']) 
            ? $this->request->data['tutor_id'] : null;
    
        $student_id = (int)$this->Thesis->field('user_id', [
            'Thesis.id' => $thesis_id
        ]);
    
        if (empty($thesis_id) || empty($tutor_id) || empty($student_id)) {
            echo json_encode([]);
            exit;
        }
    
        $this->loadModel('EditingChat');
        $this->loadModel('Tutor'); 
    
        $chats = $this->EditingChat->find('all', [
            'conditions' => [
                'EditingChat.theses_id' => $thesis_id,
                'OR' => [
                    [
                        'EditingChat.reply_from' => $student_id,
                        'EditingChat.reply_to'   => $tutor_id
                    ],
                    [
                        'EditingChat.reply_from' => $tutor_id,
                        'EditingChat.reply_to'   => $student_id
                    ]
                ]
            ],
            'order' => ['EditingChat.id' => 'ASC'],
            'fields' => [
                'EditingChat.id',
                'EditingChat.reply',
                'EditingChat.reply_type',
                'EditingChat.reply_date'
            ],
            'recursive' => -1
        ]);
        
        
        $tutor = $this->Tutor->find('first', [
            'conditions' => ['Tutor.id' => $tutor_id],
            'fields' => ['Tutor.id', 'Tutor.name', 'Tutor.tutorImage'],
            'recursive' => -1
        ]);
        
        $response = [
            'tutor' => [
                'id'    => $tutor['Tutor']['id'],
                'name'  => $tutor['Tutor']['name'],
                'image' => $tutor['Tutor']['tutorImage']
            ],
            'chats' => array_map(function ($row) {
                return $row['EditingChat'];
            }, $chats)
        ];

        // Mark tutor messages as read
        $this->EditingChat->updateAll(
            ['EditingChat.status' => 1],
            [
                'EditingChat.theses_id' => $thesis_id,
                'EditingChat.reply_from' => $tutor_id,
                'EditingChat.reply_to' => $student_id,
                'EditingChat.status' => 0
            ]
        );
    
        echo json_encode($response);
        exit;
    }

    public function getZipLatLong($country_id, $state_id, $city_id, $locality)
    {
        $this->loadModel('CityProvince');
    
        // Default return (sanity)
        $returnData = [
            'latitude'  => null,
            'longitude' => null,
            'pincode'   => 0
        ];
    
        // Fetch address parts
        $addressData = $this->CityProvince->find('first', [
            'conditions' => [
                'CityProvince.id'         => $city_id,
                'CityProvince.country_id' => $country_id,
                'CityProvince.city_id'    => $state_id
            ],
            'fields' => [
                'Country.country_name',
                'City.city',
                'CityProvince.province'
            ],
            'joins' => [
                [
                    'table' => 'countries',
                    'alias' => 'Country',
                    'type'  => 'INNER',
                    'conditions' => ['Country.country_id = CityProvince.country_id']
                ],
                [
                    'table' => 'cities',
                    'alias' => 'City',
                    'type'  => 'INNER',
                    'conditions' => ['City.id = CityProvince.city_id']
                ]
            ],
            'recursive' => -1
        ]);
    
        // Safety check (DB fail)
        if (empty($addressData)) {
            return $returnData;
        }
    
        $city    = $addressData['CityProvince']['province'] ?? '';
        $state   = $addressData['City']['city'] ?? '';
        $country = $addressData['Country']['country_name'] ?? '';
        
        if (empty($country) || empty($state) || empty($city)) {
            return $returnData;
        }
        
        $fullAddress = urlencode(trim($locality . ', ' . $city . ', ' . $state . ', ' . $country));
    
        $apiKey = 'AIzaSyASlhQAb9HYgIBmKtWxGtMiQvoq7kNGL_s';
        $url = "https://maps.googleapis.com/maps/api/geocode/json?address={$fullAddress}&key={$apiKey}";
    
        // Safer API call
        $context = stream_context_create([
            'http' => [
                'timeout' => 5
            ]
        ]);
    
        $response = @file_get_contents($url, false, $context);
    
        if ($response === false) {
            return $returnData;
        }
    
        $geoData = json_decode($response, true);
    
        if (
            empty($geoData['results'][0]['geometry']['location'])
        ) {
            return $returnData;
        }
    
        // Lat / Long
        $location = $geoData['results'][0]['geometry']['location'];
        $returnData['latitude']  = isset($location['lat']) ? (float)$location['lat'] : null;
        $returnData['longitude'] = isset($location['lng']) ? (float)$location['lng'] : null;
    
        // Pincode
        if (!empty($geoData['results'][0]['address_components'])) {
            foreach ($geoData['results'][0]['address_components'] as $component) {
                if (!empty($component['types']) && in_array('postal_code', $component['types'])) {
                    $returnData['pincode'] = (int)$component['long_name'];
                    break;
                }
            }
        }
    
        return $returnData;
    }

}
//////////////////////////////////////////////