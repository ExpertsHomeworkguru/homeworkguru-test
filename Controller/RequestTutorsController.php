<?php
ob_start();

require_once APP . 'Config/class.phpmailer.php';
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
App::uses('SeoUtility', 'Lib');
/**
 * Static content controller
 *
 * Override this controller by placing a copy in controllers directory of an application
 *
 * @package       app.Controller
 * @link http://book.cakephp.org/2.0/en/controllers/pages-controller.html
 */
 
class RequestTutorsController extends AppController {

/**
 * Controller name
 *
 * @var string
 */
	var $helpers=array('Html','Js','Form','Ajax','Session');
	var $name = 'RequestTutors';
	var $components=array('Session','RequestHandler','Email');
	

/**
 * This controller does not use a model
 *
 * @var array
 */
	var $uses =array('RequestTutor','Stream');


/**
 * Displays a view
 *
 * @param mixed What page to display
 * @return void
 */
	public function index(){
	    
	Configure::write('debug', 0);

	$this->layout ='requesttutor';
	$this->loadModel('RequestTutor');
	$this->loadModel('City');
	$this->loadModel('CityProvince');
	$this->loadModel('Country');
	$this->loadModel('Coresubject');
	$this->loadModel('Stream');
	$this->loadModel('Help');
	$this->loadModel('Board');

	 $title_for_layout="Request a Tutor";
	 $this->set('title_for_layout', $title_for_layout);
	if(!empty($this->data)){
	//print_r($this->data);die;
		$uploads_dir = 'requesttutor';
		$RequestData = $this->data;
		$RequestData['RequestTutor']['createdAt'] = Date('Y-m-d H:i:s');
		$RequestData['RequestTutor']['language'] = implode(',', $this->data['language']);
		if(!empty($this->data['RequestTutor']['document']))
		{
		    
			$tmp_name = $this->data['RequestTutor']['document']["tmp_name"];
			$names 	=	$this->data['RequestTutor']['document']["name"];
		
		    move_uploaded_file($tmp_name, "$uploads_dir/$names");
	
			$RequestData['RequestTutor']['document'] = $names;
		}else{
		$RequestData['RequestTutor']['document'] = '';
		}
		//echo "<pre>";print_r($RequestData);die;
		
		if($this->Session->read('user_id')){
		$RequestData['RequestTutor']['user_id'] = $this->Session->read('user_id');
		$ids =  $this->RequestTutor->save($RequestData);
		$req_tutor_id=$this->RequestTutor->getLastInsertId();
		if($this->RequestTutor->id){
			$details=$this->RequestTutor->query("Select request_tutors.*,users.email,users.username,countries.country_name,cities.city,city_provinces.province,grades.name as grade_name, boards.board_name from request_tutors left join countries on countries.country_id=request_tutors.country left join cities on cities.id=request_tutors.city left join city_provinces on city_provinces.id=request_tutors.city_pro_id left join grades on grades.id=request_tutors.grade left join users on users.id=request_tutors.user_id left join boards on boards.id=request_tutors.board_id where request_tutors.id=$req_tutor_id");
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
			$grade	=	$details[0]['grades']['grade_name'];
			$board	=	$details[0]['boards']['board_name'];
			$country	=	$details[0]['countries']['country_name'];
			$city	=	$details[0]['cities']['city'];
			$city_pro	=	$details[0]['city_provinces']['province'];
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
			<td>Name: </td><td>".$name."</td></tr>
			<tr><td>Email: </td><td>".$email."</td></tr>
			<tr><td>Subject: </td><td>".$subject_name."</td></tr>
			<tr><td>Grade: </td><td>".$grade."</td></tr>
			<tr><td>Board: </td><td>".$board."</td></tr>
			<tr><td>Country: </td><td>".$country."</td></tr>
			<tr><td>City: </td><td>".$city."</td></tr>
			<tr><td>Job Title: </td><td>".$job_title."</td></tr>
			<tr><td>Job Description: </td><td>".$job_description."</td></tr>
			<tr><td>Expert Type: </td><td>".$expert_type."</td></tr>
			<tr><td>Deadline: </td><td>".$deadline."</td></tr>
			<tr><td>Language: </td><td>".$language."</td></tr>
			<tr><td>Currency: </td><td>".$currency."</td></tr>
			<tr><td>Amount: </td><td>".$amount."</td></tr>
			<tr><td>Price Type: </td><td>".$price_type."</td>
			</tr>
		</table>";
			//$txt = "Name : ".$name." Email :".$userEmail." Mobile:".$mobile ;
			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

			$headers .= "From: ".$email;
			
			mail($to,$subject,$txt,$headers);
				echo "<script>alert('Thank you for posting your requirement, an expert will connect with you shortly.');
			
			</script>";
				$this->redirect(array("controller" => "users",
                       "action" => "mydashboard?type=#requestTutor"));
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
</p><p>A student has requested a tutor on the platform. Please find the details below :- </p><p><b>Student Name :</b> ".$name."<p/><p><b>Subject :</b> ".$subject_req."</p><p><b>Grade :</b> ".$grade."</p><p><b>Board:</b>".$board."</b></p><p><b>Job Title :</b> ".$job_title."</p><p><b>Job Deadline :</b> ".$deadline."</p><p>Please login to your account (https://homeworkguru.com/tutors/login ) and apply for the job.</p><p>Thanks</p>";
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
		

		}else{
					$this->Session->delete('RequestTutor');
					$this->Session->write('RequestTutor',$RequestData);
					$this->Session->setFlash(__('Please login to proceed'));
				$this->redirect(array("controller" => "users",
                       "action" => "signup"));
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

	    $subjectAndStream1 = array_merge($subjectsWithPrefix1,$streamsWithPrefix1);
		$this->set("subjectAndStream1",$subjectAndStream1);	
		
		$board_array = $this->Board->find("list",array("fields"=>array("id","board_name")));
		$this->set('board_array', $board_array);
		
} 
 	
	//////////////////////////////new code start/////////////////////////
	
	public function admin_viewRequest() {
		$this->layout  =  "adminDefault";
		$this->loadModel('Country');
		$this->loadModel('City');
		$this->loadModel('RequestTutor');
		$this->loadModel('Grade');
		$this->loadModel('User');

		@$this->paginate = array(
			  'fields' => array(
				'User.fname',
				'User.lname',
				'RequestTutor.subject',
				'Grade.name',
				'RequestTutor.job_title',
				'RequestTutor.job_description',
				'RequestTutor.createdAt',
				'Country.*',
				'City.*',
				
			  ),
			 
			   'joins' => array(array(
				'type' => 'LEFT',
				'table' => 'countries',
				'alias' => 'Country',
				'conditions' => '(Country.country_id = RequestTutor.country)'),
				array(
				'type' => 'LEFT',
				'table' => 'cities',
				'alias' => 'City',
				'conditions' => '(City.id = RequestTutor.city)'),
					array(
				'type' => 'LEFT',
				'table' => 'grades',
				'alias' => 'Grade',
				'conditions' => '(Grade.id = RequestTutor.grade)'),
				array(
				'type' => 'LEFT',
				'table' => 'users',
				'alias' => 'User',
				'conditions' => '(User.id = RequestTutor.user_id)')
			  ),
				'order' => 'RequestTutor.id DESC',
				'limit'=>15
			);
    
		$pageData	=	 $this->paginate('RequestTutor');
		
		$this->set('page',$pageData);
	//print_r($pageData);die;
	}
	
	
	public function admin_view_jobs(){
	    echo 1;
	}
	
	/////////////////////////////////////////////////////////////////////////
	/* public function viewJobListing(){
	   	$this->layout  =  "home";
		$this->loadModel('Country');
		$this->loadModel('City');
		$this->loadModel('RequestTutor');
		$this->loadModel('Grade');
		$this->loadModel('User');
        
		@$this->paginate = array(
			  'fields' => array(
				'User.fname',
				'User.lname',
				'User.photo',
				'RequestTutor.subject',
				'Grade.name',
				'RequestTutor.job_title',
				'RequestTutor.job_description',
				'RequestTutor.createdAt',
				'RequestTutor.currency',
				'RequestTutor.amount',
				'RequestTutor.id',
				'Country.*',
				'City.*',
				'CityProvince.*'
				
			  ),
			 
			   'joins' => array(array(
				'type' => 'LEFT',
				'table' => 'countries',
				'alias' => 'Country',
				'conditions' => '(Country.country_id = RequestTutor.country)'),
				array(
				'type' => 'LEFT',
				'table' => 'cities',
				'alias' => 'City',
				'conditions' => '(City.id = RequestTutor.city)'),
				array(
				'type' => 'LEFT',
				'table' => 'city_provinces',
				'alias' => 'CityProvince',
				'conditions' => '(CityProvince.id = RequestTutor.city_pro_id)'),
					array(
				'type' => 'LEFT',
				'table' => 'grades',
				'alias' => 'Grade',
				'conditions' => '(Grade.id = RequestTutor.grade)'),
				array(
				'type' => 'LEFT',
				'table' => 'users',
				'alias' => 'User',
				'conditions' => '(User.id = RequestTutor.user_id)')
			  ),
				'order' => 'RequestTutor.id DESC',
				'limit'=>15
			);
    
		$pageData	=	 $this->paginate('RequestTutor');
		
		$this->set('page',$pageData);
		//print_r($pageData);die;
	} */
	
public function viewJobListing($slug = null)
{

    $this->layout = "home";

    $this->loadModel('Country');
    $this->loadModel('City');
    $this->loadModel('RequestTutor');
    $this->loadModel('Grade');
    $this->loadModel('User');
    $subjectList = $this->RequestTutor->query("
        SELECT DISTINCT subject
        FROM request_tutors
        WHERE subject <> ''
        ORDER BY subject ASC
    ");

    $cityList = $this->RequestTutor->query("
    SELECT DISTINCT
        city_provinces.id,
        city_provinces.province AS city,
        cities.city AS state
    FROM request_tutors

    INNER JOIN city_provinces
        ON city_provinces.id = request_tutors.city_pro_id

    INNER JOIN cities
        ON cities.id = request_tutors.city

    ORDER BY
        city_provinces.province ASC,
        cities.city ASC
");

    $this->set('subjectList', $subjectList);
    $this->set('cityList', $cityList);

    $subjectMap = SeoUtility::buildMap(
        $subjectList,
        'request_tutors',
        'subject'
    );

   $cityMap = array();

foreach ($cityList as $city) {

    $cityName  = trim($city['city_provinces']['city']);
    $stateName = trim($city['cities']['state']);

    $citySlugKey = SeoUtility::slug($cityName . '-' . $stateName);

    $cityMap[$citySlugKey] = array(
        'city'  => $cityName,
        'state' => $stateName
    );
}

$searchSubject = '';
$searchCity = '';
$searchState = '';

if (!empty($slug)) {

    if (strpos($slug, '-tutor-jobs-in-') !== false) {

        list($subjectSlug, $citySlugKey) = explode(
            '-tutor-jobs-in-',
            $slug
        );

        if (isset($subjectMap[$subjectSlug])) {
            $searchSubject = $subjectMap[$subjectSlug];
        }

        if (isset($cityMap[$citySlugKey])) {
		$searchCity  = $cityMap[$citySlugKey]['city'];
$searchState = $cityMap[$citySlugKey]['state'];
        }

    } else {

        $keyword = str_replace(
            '-tutor-jobs',
            '',
            $slug
        );

        if (isset($subjectMap[$keyword])) {

            $searchSubject = $subjectMap[$keyword];

        } elseif (isset($cityMap[$keyword])) {

            $searchCity = $cityMap[$keyword]['city'] . ', ' . $cityMap[$keyword]['state'];

        }

    }

}
    $this->set('searchSubject', $searchSubject);
    $this->set('searchCity', $searchCity);
	$this->set('searchState', $searchState);

	if (!empty($searchSubject) && !empty($searchCity)) {

    $this->set(
        'title_for_layout',
        $searchSubject . " Tutor Jobs in " . $searchCity . " | HomeworkGuru"
    );

    $this->set(
        'meta_description',
        "Apply for the latest ".$searchSubject." tutor jobs in ".$searchCity.". Find online and home tutoring jobs posted by students on HomeworkGuru."
    );

    $this->set(
        'keywords_for_layout',
        strtolower($searchSubject).", ".$searchSubject." tutor jobs, tutor jobs in ".$searchCity
    );

}
elseif(!empty($searchSubject)){

    $this->set(
        'title_for_layout',
        $searchSubject." Tutor Jobs | HomeworkGuru"
    );

    $this->set(
        'meta_description',
        "Browse the latest ".$searchSubject." tutor jobs available on HomeworkGuru."
    );

    $this->set(
        'keywords_for_layout',
        strtolower($searchSubject).", tutor jobs"
    );

}
elseif(!empty($searchCity)){

    $this->set(
        'title_for_layout',
        "Tutor Jobs in ".$searchCity." | HomeworkGuru"
    );

    $this->set(
        'meta_description',
        "Find tutor jobs in ".$searchCity." posted by students."
    );

    $this->set(
        'keywords_for_layout',
        "tutor jobs in ".strtolower($searchCity)
    );

}
else{

    $this->set(
        'title_for_layout',
        "Tutor Jobs | HomeworkGuru"
    );

    $this->set(
        'meta_description',
        "Browse the latest tutor jobs available on HomeworkGuru."
    );

    $this->set(
        'keywords_for_layout',
        "tutor jobs"
    );

}

    $conditions = array();

    if (!empty($searchSubject)) {
        $conditions['RequestTutor.subject'] = $searchSubject;
    }

    if (!empty($searchCity)) {

    $conditions['CityProvince.province'] = $searchCity;
    $conditions['City.city'] = $searchState;
	}

    $this->paginate = array(

        'fields' => array(

            'User.fname',
            'User.lname',
            'User.photo',

            'RequestTutor.subject',
            'RequestTutor.job_title',
            'RequestTutor.job_description',
            'RequestTutor.createdAt',
            'RequestTutor.currency',
            'RequestTutor.amount',
            'RequestTutor.id',

            'Grade.name',

            'Country.*',
            'City.*',
            'CityProvince.*'

        ),

        'joins' => array(

            array(
                'type' => 'LEFT',
                'table' => 'countries',
                'alias' => 'Country',
                'conditions' => 'Country.country_id = RequestTutor.country'
            ),

            array(
                'type' => 'LEFT',
                'table' => 'cities',
                'alias' => 'City',
                'conditions' => 'City.id = RequestTutor.city'
            ),

            array(
                'type' => 'LEFT',
                'table' => 'city_provinces',
                'alias' => 'CityProvince',
                'conditions' => 'CityProvince.id = RequestTutor.city_pro_id'
            ),

            array(
                'type' => 'LEFT',
                'table' => 'grades',
                'alias' => 'Grade',
                'conditions' => 'Grade.id = RequestTutor.grade'
            ),

            array(
                'type' => 'LEFT',
                'table' => 'users',
                'alias' => 'User',
                'conditions' => 'User.id = RequestTutor.user_id'
            )

        ),

        'conditions' => $conditions,

        'order' => array(
            'RequestTutor.id' => 'DESC'
        ),

        'limit' => 15

    );

    $pageData = $this->paginate('RequestTutor');

    $this->set('page', $pageData);
}
	
	////////////////////////////////////////////////////////////////////////////
		public function viewJob($id){
		    
	   	$this->layout  =  "requestTutorHome";
		$this->loadModel('Country');
		$this->loadModel('City');
		$this->loadModel('CityProvince');
		$this->loadModel('RequestTutor');
		$this->loadModel('Grade');
		$this->loadModel('User');
		$this->loadModel('Locality');
		$this->loadModel('Board');
		
		

		$country=$this->Country->query("SELECT GROUP_CONCAT(CONCAT('\"', country_name, '\"')) as country from countries");
		$this->set('country',$country);
	    $c_names=$this->Country->query("Select country_name from countries");
	   
		$requestData	=	$this->RequestTutor->find('first',array(
		    'fields' => array(
				'User.fname',
				'User.lname',
				'User.photo',
				'RequestTutor.subject',
				'Grade.name',
				'RequestTutor.*',
				'Country.*',
				'City.*',
				'CityProvince.*',
				'Locality.*',
				'Board.*',
				
			  ),
			 
			   'joins' => array(array(
				'type' => 'LEFT',
				'table' => 'countries',
				'alias' => 'Country',
				'conditions' => '(Country.country_id = RequestTutor.country)'),
				array(
				'type' => 'LEFT',
				'table' => 'cities',
				'alias' => 'City',
				'conditions' => '(City.id = RequestTutor.city)'),
				array(
				'type' => 'LEFT',
				'table' => 'city_provinces',
				'alias' => 'CityProvince',
				'conditions' => '(CityProvince.id = RequestTutor.city_pro_id)'),
					array(
				'type' => 'LEFT',
				'table' => 'grades',
				'alias' => 'Grade',
				'conditions' => '(Grade.id = RequestTutor.grade)'),
				array(
				'type' => 'LEFT',
				'table' => 'users',
				'alias' => 'User',
				'conditions' => '(User.id = RequestTutor.user_id)'),
				array(
                'type' => 'LEFT',
                'table' => 'localities',
                'alias' => 'Locality',
                'conditions' => '(Locality.id = RequestTutor.job_location)'),
                array(
                'type' => 'LEFT',
                'table' => 'boards',
                'alias' => 'Board',
                'conditions' => '(Board.id = RequestTutor.board_id)'),
			  ),
			  
			   
		    'conditions'=>array('RequestTutor.id'=>$id)));
		    
		   	$this->Session->write('requestdata',$requestData);
		   	
		   	//echo "<pre>";print_r($requestData);die;

		  //  $requestTutorId = $this->request->getSession()->read('request_tutor_id');

			//print_r($requestData['RequestTutor']['id']);die;
		
		$this->set('requestData',$requestData);
	   	$title_for_layout=$requestData['RequestTutor']['job_title'];
		}
		
		
		
		
	///////////////////////////////////////////////////////////////////////////////
	//////////////////////////////new code end/////////////////////////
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