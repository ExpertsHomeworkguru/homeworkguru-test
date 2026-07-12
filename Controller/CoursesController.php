<?php
ob_start();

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
 
class CoursesController extends AppController {

/**
 * Controller name
 *
 * @var string
 */
	var $helpers=array('Html','Js','Form','Ajax','Session');
	var $name = 'Leads';
	var $components=array('Session','RequestHandler');
	

/**
 * This controller does not use a model
 *
 * @var array
 */
	var $uses =array('Lead');


/**
 * Displays a view
 *
 * @param mixed What page to display
 * @return void
 */

	public function sendmail3(){
echo "hisadsa";exit;
	}
	public function sendmail(){
	Configure::write('debug', 2);


require_once '../Config/phpmailer/src/Exception.php';
require_once '../Config/phpmailer/src/PHPMailer.php';
require_once '../Config/phpmailer/src/SMTP.php';

//require 'vendor/autoload.php';

$mail = new PHPMailer\PHPMailer\PHPMailer();

try {
	$mail->SMTPDebug = 2;									
	$mail->isSMTP();											
	$mail->Host	 = 'smtp.gmail.com;';					
	$mail->SMTPAuth = true;							
	$mail->Username = 'experts@homeworkguru.com';				
	$mail->Password = 'Experts@15987';						
	$mail->SMTPSecure = 'tls';							
	$mail->Port	 = 587;

	$mail->setFrom('experts@homeworkguru.com', 'Name');		
	$mail->addAddress('monika.prajapati23@gmail.com');
	
	
	$mail->isHTML(true);								
	$mail->Subject = 'Subject';
	$mail->Body = 'HTML message body in <b>bold</b> ';
	$mail->AltBody = 'Body in plain text for non-HTML mail clients';
	$mail->send();
	echo "Mail has been sent successfully!";
} catch (Exception $e) {
	echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
}


	
}
