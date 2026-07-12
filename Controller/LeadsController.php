<?php
ob_start();

require '../Config/smtp/PHPMailerAutoload.php';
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
 
class LeadsController extends AppController {

/**
 * Controller name
 *
 * @var string
 */
	var $helpers=array('Html','Js','Form','Ajax','Session');
	var $name = 'Leads';
	var $components=array('Session','RequestHandler','Email');
	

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
public function index(){
	
	//$this->layout ='responsive';
///////new code//////
	$this->layout ='leads';
///////new code//////
	$this->loadModel('City');
$this->loadModel('Country');
$this->loadModel('Coresubject');
$this->loadModel('Stream');
$this->loadModel('Help');
$this->loadModel('CityProvince');
$this->loadModel('Tutor');

	if(!empty($this->data)){
//	print_r($this->data);die;
	/*if($this->data['name'] == "" || $this->data['email'] == "" || $this->data['mobile'] == ""){
		$errormessage = "Please enter all details";
		$this->Session->setFlash($errormessage,'default',array('class' => 'errormessage'));
	}else{*/
		$leadData = $this->data;
		$leadData['Lead']['createdAt'] = Date('Y-m-d H:i:s');
		$leadData['Lead']['name'] = $this->data['Lead']['fname'].' '.$this->data['Lead']['lname'];
	/*	if($leadData['Lead']['mobile'] && strlen($leadData['Lead']['mobile']) > 12){
			$errormessage = "Please enter valid Mobile number";
			$this->Session->setFlash($errormessage,'default',array('class' => 'errormessage'));
		} else{*/
		//print_r($leadData);die;
		$ids =  $this->Lead->save($leadData);
		$lead_id=$this->Lead->getLastInsertId();
		if($this->Lead->id){
			$details=$this->Lead->query("Select leads.*,countries.country_name,cities.city,helps.help_name,grades.name from leads left join countries on countries.country_id=leads.country left join cities on cities.id=leads.city left join city_provinces on city_provinces.id=leads.city_pro_id left join helps on helps.id=leads.services left join grades on grades.id=leads.grade where leadId=".$lead_id."");
			
			$name		=	$details[0]['leads']['name'];
			$userEmail	=	$details[0]['leads']['email'];
			$mobile	=	$details[0]['leads']['mobile'];
			$country	=	$details[0]['countries']['country_name'];
			$city	=	$details[0]['cities']['city'];
			$city_pro	=	$details[0]['city_provinces']['province'];
		//	$location	=	$details[0]['leads']['location'];
			$description	=	$details[0]['leads']['description'];
			$subject_detail	=	$details[0]['leads']['subject'];
			$grade	=	$details[0]['grades']['name'];

			
			$to = "support@homeworkguru.com";
			$subject = $name." Registered Successfully";
			$txt = "<table><tr>
			<td>Name</td>
			<td>EMail</td>
			<td>Mobile</td>
			<td>Country</td>
			<td>City</td>
			<td>City Province</td>
			<td>Description</td>
			<td>Subject</td>
			<td>Grade</td>
			</tr>
			<tr>
			<td>".$name."</td>
			<td>".$userEmail."</td>
			<td>".$mobile."</td>
			<td>".$country."</td>
			<td>".$city."</td>
			<td>".$city_pro."</td>
			<td>".$description."</td>
			<td>".$subject_detail."</td>
			<td>".$grade."</td>
			</tr></table>";
			//$txt = "Name : ".$name." Email :".$userEmail." Mobile:".$mobile ;
			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

			$headers .= "From: ".$userEmail;
			
			mail($to,$subject,$txt,$headers);
 	echo "<script>alert('Thank you for contacting us. A Homework Guru mentor will get back to you shortly. ')</script>";
			//$this->Session->setFlash('Thank you for contacting us.  We will get back to you shortly.','default',array('class' => 'successmessage'));
			$this->data = array();
			///////////////////////////////////MAIL TO TUTORS START////////////////////////////////////////////////////////////
       $stream = $this->Stream->find('first', array(
	    		       'conditions' =>
                array('Stream.name' => $subject_detail)));	
                $stream_id=$stream['Stream']['id'];
        		$search=$this->Tutor->query("SELECT email FROM tutors WHERE FIND_IN_SET($stream_id, stream_list);");
			$this->set("search",$search);

	    $from = "support@homeworkguru.com";

	    // Define email subjects and messages
	    $subjectForTutor = "A Student Has Requested Your Help";
	    $messageForTutor = "<table>
	        <tr>
           <td>Hi,<br><br>
            A student has requested your help. Please find the details below<br>
              -Student Name: $name <br>
              -Course: $subject_detail <br>
              -Grade: $grade <br>
              <br>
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
		
		}		 
		

	
		
	}
	
	$country_array = $this->Country->find("list",array("fields"=>array("country_id","country_name")));
		$this->set('country_array', $country_array);
		$city_array = $this->City->find("list",array("fields"=>array("id","city")));
		$this->set('city_array', $city_array);
			$city_pro_array = $this->CityProvince->find("list",array("fields"=>array("id","province")));
		$this->set('city_pro_array', $city_pro_array);
	$subjects = $this->Coresubject->find('list');
		$streams  = $this->Stream->find("list");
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
		$typesOfHelp	=	$this->Help->find('list',array('fields'=>array('help_name'), 'order' => 'id DESC'));
		$this->set(compact('typesOfHelp','course_type'));
		
	/*$country_array = array("93" => "Afghanistan", "355" => "Albania", "213" => "Algeria", "1-684" => "American Samoa", "376" => "Andorra", "244" => "Angola", "1-264" => "Anguilla", "672" => "Antarctica", "1-268" => "Antigua and Barbuda", "54" => "Argentina", "374" => "Armenia", "297" => "Aruba", "61" => "Australia", "43" => "Austria", "994" => "Azerbaijan", "1-242" => "Bahamas", "973" => "Bahrain", "880" => "Bangladesh", "1-246" => "Barbados", "375" => "Belarus", "32" => "Belgium", "501" => "Belize", "229" => "Benin", "1-441" => "Bermuda", "975" => "Bhutan", "591" => "Bolivia", "387" => "Bosnia and Herzegovina", "267" => "Botswana", "55" => "Brazil", "246" => "British Indian Ocean Territory", "1-284" => "British Virgin Islands", "673" => "Brunei", "359" => "Bulgaria", "226" => "Burkina Faso", "257" => "Burundi", "855" => "Cambodia", "237" => "Cameroon", "1" => "Canada", "238" => "Cape Verde", "1-345" => "Cayman Islands", "236" => "Central African Republic", "235" => "Chad", "56" => "Chile", "86" => "China", "61" => "Christmas Island", "61" => "Cocos Islands", "57" => "Colombia", "269" => "Comoros", "682" => "Cook Islands", "506" => "Costa Rica", "385" => "Croatia", "53" => "Cuba", "599" => "Curacao", "357" => "Cyprus", "420" => "Czech Republic", "243" => "Democratic Republic of the Congo", "45" => "Denmark", "253" => "Djibouti", "1-767" => "Dominica", "1-809", " 1-829", " 1-849" => "Dominican Republic", "670" => "East Timor", "593" => "Ecuador", "20" => "Egypt", "503" => "El Salvador", "240" => "Equatorial Guinea", "291" => "Eritrea", "372" => "Estonia", "251" => "Ethiopia", "500" => "Falkland Islands", "298" => "Faroe Islands", "679" => "Fiji", "358" => "Finland", "33" => "France", "689" => "French Polynesia", "241" => "Gabon", "220" => "Gambia", "995" => "Georgia", "49" => "Germany", "233" => "Ghana", "350" => "Gibraltar", "30" => "Greece", "299" => "Greenland", "1-473" => "Grenada", "1-671" => "Guam", "502" => "Guatemala", "44-1481" => "Guernsey", "224" => "Guinea", "245" => "Guinea-Bissau", "592" => "Guyana", "509" => "Haiti", "504" => "Honduras", "852" => "Hong Kong", "36" => "Hungary", "354" => "Iceland", "91" => "India", "62" => "Indonesia", "98" => "Iran", "964" => "Iraq", "353" => "Ireland", "44-1624" => "Isle of Man", "972" => "Israel", "39" => "Italy", "225" => "Ivory Coast", "1-876" => "Jamaica", "81" => "Japan", "44-1534" => "Jersey", "962" => "Jordan", "7" => "Kazakhstan", "254" => "Kenya", "686" => "Kiribati", "383" => "Kosovo", "965" => "Kuwait", "996" => "Kyrgyzstan", "856" => "Laos", "371" => "Latvia", "961" => "Lebanon", "266" => "Lesotho", "231" => "Liberia", "218" => "Libya", "423" => "Liechtenstein", "370" => "Lithuania", "352" => "Luxembourg", "853" => "Macau", "389" => "Macedonia", "261" => "Madagascar", "265" => "Malawi", "60" => "Malaysia", "960" => "Maldives", "223" => "Mali", "356" => "Malta", "692" => "Marshall Islands", "222" => "Mauritania", "230" => "Mauritius", "262" => "Mayotte", "52" => "Mexico", "691" => "Micronesia", "373" => "Moldova", "377" => "Monaco", "976" => "Mongolia", "382" => "Montenegro", "1-664" => "Montserrat", "212" => "Morocco", "258" => "Mozambique", "95" => "Myanmar", "264" => "Namibia", "674" => "Nauru", "977" => "Nepal", "31" => "Netherlands", "599" => "Netherlands Antilles", "687" => "New Caledonia", "64" => "", "505" => "Nicaragua", "227" => "Niger", "234" => "Nigeria", "683" => "Niue", "850" => "North Korea", "1-670" => "Northern Mariana Islands", "47" => "Norway", "968" => "Oman", "92" => "Pakistan", "680" => "Palau", "970" => "Palestine", "507" => "Panama", "675" => "Papua New Guinea", "595" => "Paraguay", "51" => "Peru", "63" => "Philippines", "64" => "Pitcairn", "48" => "Poland", "351" => "Portugal", "1-787", " 1-939" => "Puerto Rico", "974" => "Qatar", "242" => "Republic of the Congo", "262" => "Reunion", "40" => "Romania", "7" => "Russia", "250" => "Rwanda", "590" => "Saint Barthelemy", "290" => "Saint Helena", "1-869" => "Saint Kitts and Nevis", "1-758" => "Saint Lucia", "590" => "Saint Martin", "508" => "Saint Pierre and Miquelon", "1-784" => "Saint Vincent and the Grenadines", "685" => "Samoa", "378" => "San Marino", "239" => "Sao Tome and Principe", "966" => "Saudi Arabia", "221" => "Senegal", "381" => "Serbia", "248" => "Seychelles", "232" => "Sierra Leone", "65" => "Singapore", "1-721" => "Sint Maarten", "421" => "Slovakia", "386" => "Slovenia", "677" => "Solomon Islands", "252" => "Somalia", "27" => "South Africa", "82" => "South Korea", "211" => "South Sudan", "34" => "Spain", "94" => "Sri Lanka", "249" => "Sudan", "597" => "Suriname", "47" => "Svalbard and Jan Mayen", "268" => "Swaziland", "46" => "Sweden", "41" => "Switzerland", "963" => "Syria", "886" => "Taiwan", "992" => "Tajikistan", "255" => "Tanzania", "66" => "Thailand", "228" => "Togo", "690" => "Tokelau", "676" => "Tonga", "1-868" => "Trinidad and Tobago", "216" => "Tunisia", "90" => "Turkey", "993" => "Turkmenistan", "1-649" => "Turks and Caicos Islands", "688" => "Tuvalu", "1-340" => "U.S. Virgin Islands", "256" => "Uganda", "380" => "Ukraine", "971" => "United Arab Emirates", "44" => "United Kingdom", "1" => "United States", "598" => "Uruguay", "998" => "Uzbekistan", "678" => "Vanuatu", "379" => "Vatican", "58" => "Venezuela", "84" => "Vietnam", "681" => "Wallis and Futuna", "212" => "Western Sahara", "967" => "Yemen", "260" => "Zambia", "263" => "Zimbabwe");
        $this->set('country_array', $country_array);*/
} 	 
function customQuery(){
	$sql= 'update pages set category = 4 where id IN (91,92,93,94,95,96,97,98,99,100,101,102,103,104,105,106,107,108,109,110,111,112);';
	$data = $this->Page->query($sql);	 
	exit;
}

 	public function admin_addPage() {
		 $this->layout  =  "adminDefault";

	 	if(!empty($this->data)){
			 $this->Page->save($this->data);
			 $this->redirect('/admin/pages/viewPage');
		 }
		 $pageCategory = array(1=>"Thesis Help",2=>"Homework Help",3=>"Online Tutoring",4=>"Exam Preparations",5=>"Admission Help",6=>"Research Paper Help");
		$this->set('pageCategory',$pageCategory);
	}
	
	function pageDetails($id=NULL){
		$this->layout ='home';
		//echo "df";die;
		$pageData=$this->Page->find('first',array('conditions'=>array('status'=>1,'name'=>str_replace("-"," ",$id))));
		$this->set('title_for_layout',$pageData['Page']['meta_title']);
		$this->set('keywords_for_layout',$pageData['Page']['meta_title']);
		$this->set('meta_description',$pageData['Page']['description']);
			#pr($this->data);
		$msg	='';
				
		if(!empty($this->data)){
			
				$data['Tutor']['email']				=	$this->data['Tutor']['email'];
				$data['Tutor']['grade']				=	implode(",",$this->data['Tutor']['grade']);
				$data['Tutor']['name']				=	$this->data['Tutor']['name'];
				$data['Tutor']['subject']			=	$this->data['Tutor']['subject'];
				$data['Tutor']['agree']				=	$this->data['Tutor']['agree'];
				$data['Tutor']['phone']				=	$this->data['Tutor']['phone'];
				$data['Tutor']['country']			=	$this->data['Tutor']['country'];
				$data['Tutor']['timezone']			=	$this->data['Tutor']['timezone'];
				$data['Tutor']['qualification']		=	$this->data['Tutor']['qualification'];
				$data['Tutor']['type1']				=	$this->data['type'];
				//$data['Tutor']['type2']				=	$this->data['type2'];
				
				$data['Tutor']['status']			=	1;
				$data['Tutor']['user_id']			=	$this->Session->read('user_id');
				$uploads_dir = 'resume';
				$filename	='';
				$resumeName	='';
				
				if ($this->data['Tutor']['file']['error'] == 0 && !empty($this->data['Tutor']['file'])) {
					$tmp_name = $this->data['Tutor']['file']["tmp_name"];
					$filename 	=	$this->data['Tutor']['file']["name"];
					$names	=	explode(".",$filename);
					$resumeName		=	$names[0]."_".time().".".$names[1];
							
					move_uploaded_file($tmp_name, "$uploads_dir/$resumeName");
				}
				$email = new CakeEmail();
				$name		=	$this->Session->read('username');
				$userEmail	=	$this->Session->read('email');
                                
//                                 /exit;
                               // echo  $data['Tutor']['email'];exit;
				$email->from(array($data['Tutor']['email']=> $data['Tutor']['name']));
				$email->to('support@homeworkguru.com');
				$email->subject('New Resume Upload');
				//$email->send('My message'); // or use a template etc
				$data['Tutor']['file']				=	$resumeName;
			//echo "adasd333";exit;
			//	pr($data);exit;
				$this->Tutor->save($data);
				#$this->Session->setFlash(__('Thanks for submit your resume.'));
				$msg	=	'Thank for your submission.Our academic team will get back to you with further details.';
                                //echo "Test";exit;
                                echo "<script>alert('Thank you for your job application.We will get back to you shortly');</script>";
                                $this->render('career');
				
		}
		$this->set('msg',$msg);
		$this->set('pageId',$id);
		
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
		}

	}
	
	public function admin_viewPage() {
		$this->layout  =  "adminDefault";
		$this->loadModel('Page');

		$this->paginate = array(
				'order' => 'id desc',
        'limit' => 10
    	);
    
		$pageData	=	 $this->paginate('Page');
		#pr($pageData);
		$this->set('page',$pageData);
	
	}
	public function admin_viewTutors() {
		$this->layout  =  "adminDefault";
		$this->loadModel('Tutor');

		$this->paginate = array(
				'order' => 'id desc',
        'limit' => 10
    	);
    
		$pageData	=	 $this->paginate();
		#pr($pageData);
		
		$this->set('page',$pageData);
	
	}
	public function admin_editPage($id=NULL) {
		$this->layout  =  "adminDefault";
		$pageData	=	 $this->Page->find('first',array('conditions'=>array('id'=>$id)));
		$this->set('page',$pageData);
		if(!empty($this->data)){
			$this->Page->save($this->data);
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
				'User.email',
				'Subject.*',
			  ),
			  'joins' => array(
				'type' => 'INNER JOIN',
				'table' => 'users',
				'alias' => 'User',
				'conditions' => 'ON (User.id = Subject.user_id)'
			  ),
				'order' => 'User.id DESC',
				'limit'=>20
			);
    
		$pageData	=	 $this->paginate('Subject');
		
		$this->set('page',$pageData);
	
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
	
	
	//////////////////////////////new code start/////////////////////////
	
	public function admin_viewLead() {
		$this->layout  =  "adminDefault";
		$this->loadModel('Country');
		$this->loadModel('City');
		$this->loadModel('Help');
		$this->loadModel('Grade');

		@$this->paginate = array(
			  'fields' => array(
				'Lead.name',
				'Lead.email',
				'Lead.mobile',
				'Lead.subject',
				'Lead.createdAt',
				'Lead.description',
				'Country.*',
				'City.*',
				'Grade.*'
			  ),
			 
			   'joins' => array(array(
				'type' => 'LEFT',
				'table' => 'countries',
				'alias' => 'Country',
				'conditions' => '(Country.country_id = Lead.country)'),
				array(
				'type' => 'LEFT',
				'table' => 'cities',
				'alias' => 'City',
				'conditions' => '(City.id = Lead.city)'),
					array(
				'type' => 'LEFT',
				'table' => 'grades',
				'alias' => 'Grade',
				'conditions' => '(Grade.id = Lead.grade)')
			  ),
				'order' => 'Lead.leadId DESC',
				'limit'=>15
			);
    
		$pageData	=	 $this->paginate('Lead');
		
		$this->set('page',$pageData);
	//print_r($pageData);die;
	}
	
	
	
	
	
	//////////////////////////////new code end/////////////////////////
	public function sendmail3(){
echo "hisadsa";exit;
	}
	public function sendmail(){
//	Configure::write('debug', 2);
$to="monika.gms23@gmail.com";
$subject="hi support mail homework";
$msg="hello monika";
$mail = new PHPMailer(); 
	$mail->SMTPDebug  = 3;
	$mail->IsSMTP(); 
	$mail->SMTPAuth = true; 
	$mail->SMTPSecure = 'tls'; 
	$mail->Host = "smtp.gmail.com";
	$mail->Port = 587; 
	$mail->IsHTML(true);
	$mail->CharSet = 'UTF-8';
	$mail->Username = "support@homeworkguru.com";
	$mail->Password = "homeworkguru15@15987";
	$mail->SetFrom("support@homeworkguru.com");
	$mail->Subject = $subject;
	$mail->Body =$msg;
	$mail->AddAddress($to);
	$mail->SMTPOptions=array('ssl'=>array(
		'verify_peer'=>false,
		'verify_peer_name'=>false,
		'allow_self_signed'=>false
	));
	if(!$mail->Send()){
		echo $mail->ErrorInfo;
	}else{
		return 'Sent';
	}
}


	
}
