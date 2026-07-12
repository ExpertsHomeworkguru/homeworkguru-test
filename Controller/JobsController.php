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

/**
 * Static content controller
 *
 * Override this controller by placing a copy in controllers directory of an application
 *
 * @package       app.Controller
 * @link http://book.cakephp.org/2.0/en/controllers/pages-controller.html
 */
 
class JobsController extends AppController {

/**
 * Controller name
 *
 * @var string
 */
	var $helpers=array('Html','Js','Form','Ajax','Session');
	var $name = 'Jobs';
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
   public function admin_addJobs() {
		$this->layout  =  "adminDefault";
		$this->loadModel('Job');
		$this->loadModel('Pagesubject');
    	$this->loadModel('Country');
        $this->loadModel('City');
        $this->loadModel('CityProvince');
        $this->loadModel('Locality');
          $this->loadModel('Department');
        $country = $this->Country->find('list', array('fields'=>array('country_id', 'country_name')));
        $this->set(compact('country'));
    //	Configure::write('debug', 2);
    	$departments 	= $this->Department->find("list");
    	$this->set("departments",$departments);
    	if(!empty($this->data)){
    	//echo "<pre>";print_r($this->data);
    	$uploads_dir = 'jobs';
    	$JobData = $this->data;
    	$JobData['Job']['createdAt'] = Date('Y-m-d H:i:s');
    	$JobData['Job']['language'] = implode(',', $this->data['language']);
    	$JobData['Job']['perks_benefits'] = implode(',', $this->data['Job']['perks_benefits']);
    	$JobData['Job']['subject'] = implode(',', $this->data['subject']);
    	$JobData['Job']['country_id'] = $this->data['Job']['country_id'];
        if(!empty($this->data['Job']['logo']))
    	 {
    		$tmp_name = $this->data['Job']['logo']["tmp_name"];
    		$names 	=	$this->data['Job']['logo']["name"];
    		$names = str_replace(' ', '-', $names);
    		move_uploaded_file($tmp_name, "$uploads_dir/$names");
    		$JobData['Job']['logo'] = $names;
    		}else{
    		$JobData['Job']['logo'] = '';
    		}
    		$this->Job->save($JobData);
    		 $this->redirect('viewJobs');
    	}	
     	    
  }
  public function admin_viewJobs(){
		$this->layout  =  "adminDefault";
		$this->loadModel('Country');
		$this->loadModel('CityProvince');
		$this->loadModel('Job');
		$this->loadModel('Course');
        $this->loadModel('City');
        $this->loadModel('Locality');
		@$this->paginate = array(
			  'fields' => array(
			 	'Job.*',
				'Country.*',
				'City.*',
				'Department.*',
				'Course.*',
				'Locality.*',
				'State.*'
			  ),
			
			   'joins' => array(array(
							'table' => 'localities', 
							'type' => 'INNER',
							'alias' => 'Locality',
							'conditions' => array('Locality.id = Job.locality')				
						),
			array(
							'table' => 'cities', 
							'type' => 'INNER',
							'alias' => 'State',
							'conditions' => array('State.id = Job.state')				
						),
							array(
							'table' => 'city_provinces', 
							'type' => 'INNER',
							'alias' => 'City',
							'conditions' => array('City.id = Job.city')				
						),
							array(
							'table' => 'countries', 
							'type' => 'INNER',
								'alias' => 'Country',
							'conditions' => array('Country.country_id = City.country_id')				
						),
				array(
				'type' => 'LEFT',
				'table' => 'departments',
				'alias' => 'Department',
				'conditions' => '(Department.id = Job.department)'),
				array(
				'type' => 'LEFT',
				'table' => 'courses',
				'alias' => 'Course',
				'conditions' => '(Course.courseId = Job.course)')
			  ),
				'order' => 'Job.id DESC',
				'limit'=>15
			);
    
		$pageData	=	 $this->paginate('Job');
		$this->set('page',$pageData);
        //print_r($pageData);die;
	
  }
  
  public function index($slug = null)
{
    Configure::write('debug', 0);

    $this->layout = "home";

    $this->loadModel('Country');
    $this->loadModel('City');
    $this->loadModel('Locality');
    $this->loadModel('Job');
    $this->loadModel('Department');

    App::uses('SeoUtility','Lib');

    $jobCategory = "";
    if(!empty($this->request->query['job_category'])){
        $jobCategory = trim($this->request->query['job_category']);
    }

    $title_for_layout = "Academic Jobs | School Jobs | College Jobs | Homework Guru";
    $this->set('title_for_layout',$title_for_layout);


    $jobCategoryList = $this->Job->query("
        SELECT DISTINCT job_category
        FROM jobs
        WHERE job_category <> ''
        ORDER BY job_category ASC
    ");

    $cityList = $this->Job->query("
        SELECT DISTINCT
            cities.id,
            cities.city
        FROM jobs
        INNER JOIN cities
            ON cities.id = jobs.state
        ORDER BY cities.city ASC
    ");

    $this->set('jobCategoryList',$jobCategoryList);
    $this->set('cityList',$cityList);

    /*
    |--------------------------------------------------------------------------
    | Slug Maps
    |--------------------------------------------------------------------------
    */

    $categoryMap = SeoUtility::buildMap(
        $jobCategoryList,
        'jobs',
        'job_category'
    );

    $cityMap = SeoUtility::buildMap(
        $cityList,
        'cities',
        'city'
    );

    $searchCategory = "";
    $searchCity = "";

    if(!empty($slug)){

        if(strpos($slug,'-jobs-in-') !== false){

            list($categorySlug,$citySlug) = explode(
                '-jobs-in-',
                $slug
            );

            if(isset($categoryMap[$categorySlug])){
                $searchCategory = $categoryMap[$categorySlug];
            }

            if(isset($cityMap[$citySlug])){
                $searchCity = $cityMap[$citySlug];
            }

        }else{

            $keyword = str_replace('-jobs','',$slug);

            if(isset($categoryMap[$keyword])){
                $searchCategory = $categoryMap[$keyword];
            }

            if(isset($cityMap[$keyword])){
                $searchCity = $cityMap[$keyword];
            }

        }

    }

    $this->set('searchCategory',$searchCategory);
    $this->set('searchCity',$searchCity);

    /*
    |--------------------------------------------------------------------------
    | Conditions
    |--------------------------------------------------------------------------
    */

    $conditions = array();

    if(!empty($jobCategory)){
        $conditions['Job.job_category'] = $jobCategory;
    }

    if(!empty($searchCategory)){
        $conditions['Job.job_category'] = $searchCategory;
    }

    if(!empty($searchCity)){
        $conditions['City.city'] = $searchCity;
    }

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */

    $this->paginate = array(

        'fields'=>array(
            'Job.*',
            'Department.name',
            'Country.*',
            'City.*',
            'CityProvince.*',
            'Localities.*'
        ),

        'joins'=>array(

            array(
                'type'=>'INNER',
                'table'=>'cities',
                'alias'=>'City',
                'conditions'=>'City.id = Job.state'
            ),

            array(
                'type'=>'INNER',
                'table'=>'countries',
                'alias'=>'Country',
                'conditions'=>'Country.country_id = City.country_id'
            ),

            array(
                'type'=>'INNER',
                'table'=>'city_provinces',
                'alias'=>'CityProvince',
                'conditions'=>'CityProvince.id = Job.city'
            ),

            array(
                'type'=>'INNER',
                'table'=>'localities',
                'alias'=>'Localities',
                'conditions'=>'Localities.id = Job.locality'
            ),

            array(
                'type'=>'LEFT',
                'table'=>'departments',
                'alias'=>'Department',
                'conditions'=>'Department.id = Job.department'
            )

        ),

        'conditions'=>$conditions,

        'order'=>array(
            'Job.id'=>'DESC'
        ),

        'limit'=>15

    );

    $pageData = $this->paginate('Job');

    $this->set('page',$pageData);
}
  
  public function admin_deleteJob($id=NULL) {
		$this->layout  =  "adminDefault";
		$this->loadModel('Job');
        Configure::write('debug', 0);
		$this->Job->delete($id);
		$this->redirect('/admin/Jobs/viewJobs');
	}
  
  public function viewJob($id){
	   	$this->layout  =  "studentJobHome";
		$this->loadModel('Country');
		$this->loadModel('City');
		$this->loadModel('CityProvince');
		$this->loadModel('Job');
		$this->loadModel('Grade');
		$this->loadModel('User');
		$this->loadModel('Course');
		Configure::write('debug', 0);
        $jobData	=	$this->Job->find('first',array(
		    'fields' => array(
				'Job.*',
				'Country.*',
				'City.*',
				'CityProvince.*',
				'Localities.*',
				'Course.*'
				
			  ),
			 
			   'joins' => array(array(
				'type' => 'LEFT',
				'table' => 'countries',
				'alias' => 'Country',
				'conditions' => '(Country.country_id = Job.country_id)'),
				array(
				'type' => 'LEFT',
				'table' => 'cities',
				'alias' => 'City',
				'conditions' => '(City.id = Job.state)'),
				array(
				'type' => 'LEFT',
				'table' => 'city_provinces',
				'alias' => 'CityProvince',
				'conditions' => '(CityProvince.id = Job.city)'),
				array(
				'type' => 'LEFT',
				'table' => 'localities',
				'alias' => 'Localities',
				'conditions' => '(Localities.id = Job.locality)'),
					array(
				'type' => 'LEFT',
				'table' => 'courses',
				'alias' => 'Course',
				'conditions' => '(Course.courseId = Job.course)')
			  ),
		    'conditions'=>array('Job.id'=>$id)));
		    
		   	$this->Session->write('jobdata',$jobData);
		
		$this->set('jobData',$jobData);
	//	print_r($jobData);die;
	   	$title_for_layout=$jobData['Job']['job_title'];
  }

    ///////////For Employee Job start//////////////
	
  /*  public function applyJob(){
    // Configure::write('debug', 1);
	$this->loadModel('Job');
	$this->loadModel('Employee');

	$job_id = $_REQUEST['id'];
	$emp_id = $this->Session->read('emp_id');
	       
	$check = 	$this->Job->query("Select * from applied_employee_job where emp_id=$emp_id and job_id= $job_id");
                
    if(count($check) == 0){
	 $empData = $this->Employee->find('first', array('conditions' =>
                array('Employee.id' => $emp_id)));
     $jobData = $this->Job->find('first', array('conditions' =>
                array('Job.id' => $job_id)));
    $emp_email = $empData['Employee']['email'];
    $emp_name = $empData['Employee']['username'];
    $JobTitle = $jobData['Job']['job_title'];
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
            Thank you for applying for the position of '$JobTitle'. We have received your application and will review it shortly.<br>
            If you have any questions, feel free to reach out to us.<br>
            Kind Regards,<br>
            Homework Guru Team
        </td>
    </tr>
	    </table>";
	    
	    $messageForAdmin = "<table>
	        <tr>
           <td>Hi Admin,<br><br>
            A new employee has applied for the position of '$JobTitle'. Here are the details:<br>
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
	    
	    // Send email to employee
	    mail($toEmployee, $subjectForEmployee, $messageForEmployee, $headers);
	    
	    // Send email to admin
	    mail($toAdmin, $subjectForAdmin, $messageForAdmin, $headers);
    	return $this->redirect('/employees/mydashboard#jobsapplied');
     } else {
           $this->Session->setFlash(
            'You have already applied to this Job!!', 
            'default', 
            array('class' => 'alert alert-danger')
        );
        $this->redirect($this->referer());

     }
    
    }
    */
    ///////////For Employee Job end//////////////
    
    public function applyJob(){
    // Configure::write('debug', 1);
	$this->loadModel('Job');
	$this->loadModel('Tutor');

	$job_id = $_REQUEST['id'];
	$user = $this->Session->read('User');
	$tutor_id = $user['Tutor']['id'];
	       
	$check = 	$this->Job->query("Select * from applied_tutor_job where tutor_id=$tutor_id and job_id= $job_id");
                
    if(count($check) == 0){
  $today = date('Y-m-d');

$searchsubscription = $this->Tutor->query("
    SELECT *
    FROM tutor_subscriptions
    WHERE tutor_id = '$tutor_id'
      AND expiry_date >= '$today'
    ORDER BY id DESC
    LIMIT 1
");

    if(!empty($searchsubscription)){
	 $tutorData = $this->Tutor->find('first', array('conditions' =>
                array('Tutor.id' => $tutor_id)));
     $jobData = $this->Job->find('first', array('conditions' =>
                array('Job.id' => $job_id)));
    $tutor_email = $tutorData['Tutor']['email'];
    $tutor_name = $tutorData['Tutor']['name'];
    $JobTitle = $jobData['Job']['job_title'];
	$this->Job->query("INSERT INTO applied_tutor_job (tutor_id, job_id)
				VALUES ('$tutor_id', '$job_id')");
	 	$toTutor = $tutor_email;
	    $toAdmin = "support@homeworkguru.com";
	    $from = "support@homeworkguru.com";

	    // Define email subjects and messages
	    $subjectForTutor = "Thank You for Your Application";
	    $subjectForAdmin = " New Academic Job Application";
	    
	    $messageForTutor = "<table>
	         <tr>
        	<td>Hi User,<br><br>
            Thank you for applying for the position of '$JobTitle'. We have received your application and will review it shortly.<br>
            If you have any questions, feel free to reach out to us.<br>
            Kind Regards,<br>
            Homework Guru Team
        </td>
    </tr>
	    </table>";
	    
	    $messageForAdmin = "<table>
	        <tr>
           <td>Hi Admin,<br><br>
            A new employee has applied for the position of '$JobTitle'. Here are the details:<br>
            - Job ID: $job_id<br>
            - Employee Name: $tutor_name<br>
            - Employee Email: $tutor_email<br>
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
	    
	    // Send email to tutor
	    mail($toTutor, $subjectForTutor, $messageForTutor, $headers);
	    
	    // Send email to admin
	    mail($toAdmin, $subjectForAdmin, $messageForAdmin, $headers);
    	return $this->redirect('/tutors/dashboard#academicJobs');
        } else {
           $this->Session->setFlash(
            'A subscription plan is required to Apply for this Job!!', 
            'default', 
            array('class' => 'alert alert-danger')
        );
        $this->redirect($this->referer());

     }
     } else {
           $this->Session->setFlash(
            'You have already applied to this Job!!', 
            'default', 
            array('class' => 'alert alert-danger')
        );
        $this->redirect($this->referer());

     }
    
    }
    
     public function admin_viewAppliedJobs(){
		$this->layout  =  "adminDefault";
		$this->loadModel('Country');
		$this->loadModel('CityProvince');
		$this->loadModel('Job');
		$this->loadModel('Course');
		$this->loadModel('AppliedEmployeeJob');
		$this->loadModel('Employee');
//Configure::write('debug', 1);
		@$this->paginate = array(
			  'fields' => array(
			 	'Job.*',
			    'Country.*',
			     'City.*',
				'Department.*',
				'Course.*',
				'applied_employee_job.*',
				'Employee.*'
			  ),
			 
			   'joins' => array(
			     array(
				'type' => 'INNER',
				'table' => 'applied_employee_job',
				'conditions' => '(applied_employee_job.job_id = Job.id)'),
				array(
				'type' => 'LEFT',
				'table' => 'employees',
				'alias' => 'Employee',
				'conditions' => '(Employee.id = applied_employee_job.emp_id)'), 
			     array(
				'type' => 'LEFT',
				'table' => 'countries',
				'alias' => 'Country',
				'conditions' => '(Country.country_id = CONVERT(Employee.country USING utf8mb4) COLLATE utf8mb4_general_ci)'),
				array(
				'type' => 'LEFT',
				'table' => 'cities',
				'alias' => 'City',
				'conditions' => '(City.id = Employee.state)'),
				array(
				'type' => 'LEFT',
				'table' => 'departments',
				'alias' => 'Department',
				'conditions' => '(Department.id = Job.department)'),
				array(
				'type' => 'LEFT',
				'table' => 'courses',
				'alias' => 'Course',
				'conditions' => '(Course.courseId = Job.course)'),
					
			  ),
				'order' => 'applied_employee_job.id DESC',
				'limit'=>15
			);
    
		$pageData	=	 $this->paginate('Job');
		$this->set('page',$pageData);
      //  print_r($pageData);die;
	
  }
}