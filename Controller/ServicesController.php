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
		$this->loadModel('Department');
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

		/*
		* ============================================================
		* LOGGED-IN STUDENT
		* ============================================================
		*/
		if($this->Session->read('user_id')){
			if(!empty($this->data)){
				//echo "<pre>";print_r($this->data);exit;
			
				$data['Thesis']				=	$this->data['Thesis'];
				$data['Thesis']['status']	=	1;
				$data['Thesis']['user_id']	=	$this->Session->read('user_id');
				$uploads_dir = 'uploads';
				$allFiles = '';
				//echo "<pre>";print_r($this->data);exit;
				foreach($this->data['Thesis']['file'] as $files){
					if ($files['error'] == 0) {
						$tmp_name = $files["tmp_name"];
						$names 	=	$files["name"];
						$names	=	explode(".",$names);
						$name	=	$names[0]."_".time().".".$names[1];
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

			
				/*
				* Save Thesis
				*/
				$this->Thesis->save($data);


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
				/////////////////////////////////SEND EMAIL TO USER/STUDENT END////////////////////////////////////////

				/////////////////////////////////// SEND EMAIL TO TUTORS START////////////////////////////////////////////////////////////
				$plagiarism = array(1=>"Less 10%",2=>"10% - 25%",3=>"Not Applicable");
		
				// Student name
				$name = $this->Session->read('username');
				
				// Course / Department
				$topic = $this->data['Thesis']['topics'];
				$department = $this->Department->find('first', array(
					'conditions' => array(
						'Department.id' => $topic
					),
					'fields' => array(
						'Department.id',
						'Department.name'
					),
					'recursive' => -1
				));
				$topicName = !empty($department)
					? $department['Department']['name']
					: $topic;

				$grade = $this->data['Thesis']['grade'];
				$gradId = $this->Grade->find('first', array(
						'conditions' =>
					array('Grade.id' => $grade)));	
				$gradeName = !empty($gradId) ? $gradId['Grade']['name'] : '';

				// Plagiarism
				$plagiarism = '';
				if (
					!empty($this->data['Thesis']['Plagiarism']) &&
					isset($plagiarism[$this->data['Thesis']['Plagiarism']])
				) {
					$plagiarism = $plagiarism[$this->data['Thesis']['Plagiarism']];
				}

				// Service
				$service = '';
				if (
					!empty($this->data['Thesis']['TypesOfHelp']) &&
					isset($typesOfHelp[$this->data['Thesis']['TypesOfHelp']])
				) {
					$service = $typesOfHelp[$this->data['Thesis']['TypesOfHelp']];
				}

				// Title
				$title = !empty($this->data['Thesis']['title'])
					? $this->data['Thesis']['title']
					: '';
					
				/*
				* Find tutors by department
				*/
				$department_id = (int)$topic;
				if ($department_id > 0) {
					$search=$this->Tutor->query("SELECT email FROM tutors WHERE FIND_IN_SET($department_id, department_list)");
				}
				$this->set("search",$search);

				$from = "support@homeworkguru.com";

				// Define email subjects and messages
				$subjectForTutor = "A Student Has Requested An Editing Service";
				$messageForTutor = "<table>
					<tr>
				<td>Hi,<br><br>
					A student has request you an editing service . Please find the details below<br>
					-Student Name: $name <br>
					-Course: $topicName <br>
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
				// if(!empty($search)){
				// 	foreach($search as $ss){
				// 	    $toTutor = $ss['tutors']['email'];
				// 	      // Send email to tutor
				//         //mail($toTutor, $subjectForTutor, $messageForTutor, $headers);
				//         $this->sendgridMails($toTutor, $subjectForTutor, $messageForTutor);
				// 	}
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
												Student Name: '.$name.'<br>
												Email Id: '.$userEmail.'<br>
												Course: '.$topicName.'<br>
												Grade: '.$gradeName.'<br>
												Plagiarism: '.$plagiarism.'<br>
												Service Selected: '.$service.'<br>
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
				$userEmail="support@homeworkguru.com";
				$this->testing($txt,$userEmail,$subject);  
				///////////////////////////////////////MAIL TO ADMIN END////////////////////////////////////////////////////////

				/*
				* Redirect logged-in student
				*/
				$type="#thesis";
				$this->redirect('/users/mydashboard?type='.$type);
				//$this->redirect('/users/myAccount');
			}

		/*
		* ============================================================
		* NON-LOGGED-IN STUDENT
		* ============================================================
		*/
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
					// $this->redirect('/users/login');
				}
				$this->Session->write('Thesis',$this->data['Thesis']);

				/////////////////////////////////// SEND EMAIL TO TUTORS START////////////////////////////////////////////////////////////
				$plagiarism = array(1=>"Less 10%",2=>"10% - 25%",3=>"Not Applicable");
		
				// Student name
				$name = 'Guest Student';
				
				// Course / Department
				$topic = $this->data['Thesis']['topics'];
				$department = $this->Department->find('first', array(
					'conditions' => array(
						'Department.id' => $topic
					),
					'fields' => array(
						'Department.id',
						'Department.name'
					),
					'recursive' => -1
				));
				$topicName = !empty($department)
					? $department['Department']['name']
					: $topic;

				$grade = $this->data['Thesis']['grade'];
				$gradId = $this->Grade->find('first', array(
						'conditions' =>
					array('Grade.id' => $grade)));	
				$gradeName = !empty($gradId) ? $gradId['Grade']['name'] : '';

				// Plagiarism
				$plagiarism = '';
				if (
					!empty($this->data['Thesis']['Plagiarism']) &&
					isset($plagiarism[$this->data['Thesis']['Plagiarism']])
				) {
					$plagiarism = $plagiarism[$this->data['Thesis']['Plagiarism']];
				}

				// Service
				$service = '';
				if (
					!empty($this->data['Thesis']['TypesOfHelp']) &&
					isset($typesOfHelp[$this->data['Thesis']['TypesOfHelp']])
				) {
					$service = $typesOfHelp[$this->data['Thesis']['TypesOfHelp']];
				}

				// Title
				$title = !empty($this->data['Thesis']['title'])
					? $this->data['Thesis']['title']
					: '';
					
				/*
				* Find tutors by department
				*/
				$department_id = (int)$topic;
				if ($department_id > 0) {
					$search=$this->Tutor->query("SELECT email FROM tutors WHERE FIND_IN_SET($department_id, department_list)");
				}
				$this->set("search",$search);

				$from = "support@homeworkguru.com";

				// Define email subjects and messages
				$subjectForTutor = "A Student Has Requested An Editing Service";
				$messageForTutor = "<table>
					<tr>
				<td>Hi,<br><br>
					A student has request you an editing service . Please find the details below<br>
					-Student Name: $name <br>
					-Course: $topicName <br>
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
												Student Name: '.$name.'<br>
												Course: '.$topicName.'<br>
												Grade: '.$gradeName.'<br>
												Plagiarism: '.$plagiarism.'<br>
												Service Selected: '.$service.'<br>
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
				$userEmail="support@homeworkguru.com";
				$this->testing($txt,$userEmail,$subject);  
				///////////////////////////////////////MAIL TO ADMIN END////////////////////////////////////////////////////////
				/*
				* Redirect guest to login
				*/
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
}
