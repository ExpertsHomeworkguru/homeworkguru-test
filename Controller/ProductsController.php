<?php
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
class ProductsController extends AppController {

/**
 * Controller name
 *
 * @var string
 */
  var $name = 'Products';
  var $helpers=array('Html','Ajax','Form','Javascript');
  var $components = array('RequestHandler','Email');

     
  
  

/**
 * This controller does not use a model
 *
 * @var array
 */
  var $uses =array('Subject','Thesis','User','Page','Transaction','Coresubject','Department','Stream','Course','Stream_subject_mapping','Help','Product');

/**
 * Displays a view
 *
 * @param mixed What page to display
 * @return void
 */
 
 public function product(){
    $this->layout ='product';
    $this->loadModel('Help');
	$this->loadModel('Department');
	    
    $helps = $this->Help->find('all',array('order'=>'id desc'));
	$departments = $this->Department->find('list', array(
		'fields' => array('Department.id', 'Department.name')
	));

    $helpsArray = [];
    foreach ($helps as $help) {
        $helpsArray[$help['Help']['id']] = $help['Help']['help_name'];
    }

    $this->set('helpsArray', $helpsArray);
	$this->set('departments', $departments);

    $this->render('product');
 }
 
 	public function tutor_product(){
		
		// Configure::write('debug', 2);	
		$this->layout ='tutor_product';	
		$this->loadModel('Department');
		$this->loadModel('Coresubject');
		$this->loadModel('Stream');
		$this->loadModel('Tutorsubject');
		$this->loadModel('Tutor');
		$this->loadModel('Product');
		$this->loadModel('Help');
	    
	    $helps = $this->Help->find('all',array('order'=>'id desc'));

	    $helpsArray = [];
	    foreach ($helps as $help) {
	        $helpsArray[$help['Help']['id']] = $help['Help']['help_name'];
	    }
	    
	    //echo "<pre>";print_r($helpsArray);die;

	    $this->set('helpsArray', $helpsArray);
		
	 	$title_for_layout="Sell Product";
	 	$this->set('title_for_layout', $title_for_layout);
	 	 	$tutorsData = $this->Session->read('User');
		//print_r($tutorsData['Tutor']['id']);die;
		
		$courseFormats = array(
			'Live classes'       => 'Live classes',
			'Recorded videos'    => 'Recorded videos',
			'Hybrid'             => 'Hybrid',
			'One-on-one sessions'=> 'One-on-one sessions',
			'Group classes'      => 'Group classes',
		);
		$this->set('courseFormats', $courseFormats);
		
		
// 		$mailData = array(
// 							'mail_for'      => 'admin',
// 							'serviceType'   => 'Product',
// 							'title'         => 'This is test title',
// 							'price'         => '$20',
// 							'listedBy'      => 'Tom Logan',
// 							'email_subject' => 'This is jst a test email!',
// 							'mail_to'       => 'sachinc224@gmail.com'

// 						);

	//	$this->mail_structure($mailData);
	 	 	

		if(!empty($this->data)){
			if ($this->data['post_type'] == 'service') {
				$post_type = 'service';

				//Mail to Admin
			 	$mailData = array(
							'mail_for'      => 'Admin',
							'serviceType'   => 'Service',
							'title'         => $this->data['service_title'],
							'price'         => $this->data['currency'][0].$this->data['service_price'],
							'listedBy'      => $tutorsData['Tutor']['name'],
							'email_subject' => 'New Service added!',
							'mail_to'       => 'homeworkguru03@gmail.com'//$tutorsData['Tutor']['email']

						);

			 	$this->mail_structure($mailData);
			 	//End of mail to admin

			 	//Mail to Tutor
			 	$mailDataTutor = array(
							'mail_for'      => 'Tutor',
							'serviceType'   => 'Service',
							'title'         => $this->data['service_title'],
							'price'         => $this->data['currency'][0].$this->data['service_price'],
							'listedBy'      => $tutorsData['Tutor']['name'],
							'email_subject' => 'New Service added!',
							'mail_to'       => $tutorsData['Tutor']['email']

						);

			 	$this->mail_structure($mailDataTutor);
			 	//End of mail to Tutor

			} else {
				$post_type = 'product';

				//Mail to Admin
			 	$mailData = array(
							'mail_for'      => 'Admin',
							'serviceType'   => 'Product',
							'title'         => $this->data['course_title'],
							'price'         => $this->data['currency'][0].$this->data['amount'],
							'listedBy'      => $tutorsData['Tutor']['name'],
							'email_subject' => 'New Product added!',
							'mail_to'       => 'homeworkguru03@gmail.com'//$tutorsData['Tutor']['email']

						);

			 	$this->mail_structure($mailData);
			 	//End of mail to admin

			 	//Mail to Tutor
			 	$mailData = array(
							'mail_for'      => 'Tutor',
							'serviceType'   => 'Product',
							'title'         => $this->data['course_title'],
							'price'         => $this->data['currency'][0].$this->data['amount'],
							'listedBy'      => $tutorsData['Tutor']['name'],
							'email_subject' => 'New Product added!',
							'mail_to'       => $tutorsData['Tutor']['email']

						);

			 	$this->mail_structure($mailData);
			 	//End of mail to Tutor

			}
			
		//	die('Oops!');
			
// 			if ($this->data['post_type'] == 'service') {
// 				$post_type = 'service';
// 			} else {
// 				$post_type = 'product';
// 			}

			//Start of Create Porduct
			if ($this->data['post_type'] == 'product') {
				//echo "<pre>"; print_r($this->data); die('INSIDE PRODUCT');
				$RequestData['post_type'] = $post_type;
				$RequestData['user_id'] = $tutorsData['Tutor']['id'];
				// $RequestData['product_type'] = $this->data['product_type'];
				$RequestData['product_title'] = $this->data['course_title'];
				$RequestData['product_subtitle'] = $this->data['course_subtitle'];
				$RequestData['course_level']     = $this->data['course_level'];
				$RequestData['product_department'] = $this->data['department'][0];
				$RequestData['product_stream'] = $this->data['stream'][0];
				$RequestData['product_subject'] = implode(",", $this->data['subject']);			
				$RequestData['product_grade'] = $this->data['grade'];
				$RequestData['product_language'] = implode(",", $this->data['language']);
				$RequestData['product_detail'] = $this->data['course_detail'];
				$RequestData['course_format']  = $this->data['course_format'];
				$RequestData['product_currency'] = $this->data['currency'][0];
				$RequestData['product_price'] = $this->data['amount'];
				$RequestData['product_termscondition'] = $this->data['terms'];
				$RequestData['total_hours']        = $this->data['total_hours'];
				$RequestData['number_of_classes']  = $this->data['number_of_classes'];
				$RequestData['start_date']         = $this->data['start_date'];
				// $RequestData['end_date']           = $this->data['end_date'];
				$RequestData['product_rights'] = isset($this->data['course_hold_copyright']) ? 1 : 0;
				$RequestData['public_domain_work'] = isset($this->data['course_public_domain']) ? 1 : 0;
				$file                 = $this->data['Product']['product_tumbnail'];
				$image 	            = addslashes($file['tmp_name']);
				$image_name           = time()."_".addslashes($file['name']);
				// $image_size           = getimagesize($file['tmp_name']);
				// $uploads_tutorImage   = 'img/images/productImage/';
				$uploads_tutorImage = WWW_ROOT . 'img' . DS . 'images' . DS . 'productImage' . DS;
				$image_name = str_replace(' ', '_', $image_name);
				$target_file          = $uploads_tutorImage . basename($image_name);
				$checkForFile = isset($this->data['Product']['product_tumbnail']['name']) && !empty($this->data['Product']['product_tumbnail']['name']);
					
				// if ($checkForFile && $image_size==FALSE){
				// 	$this->Session->setFlash('Image File is not valid . Please try again');
			  	// } else {							
				// 	if(isset($file['name']) && !empty($file['name'])){
			    // 		move_uploaded_file($file['tmp_name'], $uploads_tutorImage . $image_name);
				// 		$RequestData['product_thumbnail'] =   $image_name;
				// 	}
				// 	// if(!empty($this->data['Product']['product_file'])){
				// 	// 	$uploads_dir = 'files';
				// 	// 	$tmp_name = $this->data['Product']['product_file']["tmp_name"];
				// 	// 	$names 	=	$this->data['Product']['product_file']["name"];
				// 	//     move_uploaded_file($tmp_name, "$uploads_dir/$names");
				// 	// 	$RequestData['product_file'] = $names;
				// 	// } else {
				// 	// 	$RequestData['product_file'] = '';
				// 	// }
										
				// }

				if ($checkForFile) {
					$imageInfo = @getimagesize($file['tmp_name']);
					if ($imageInfo === false) {
						$this->Session->setFlash('Invalid image.');
						return;
					}
					move_uploaded_file($file['tmp_name'], $uploads_tutorImage . $image_name);
					$RequestData['product_thumbnail'] = $image_name;
				}

				$RequestData['created_at'] = date('Y-m-d H:i:s');
				// echo "<pre>"; print_r($RequestData);die;
			 	$this->Product->save($RequestData);
			 	$this->redirect('/tutors/dashboard#tutorproducts');
			}//End of create product

			//Start of Create Service
			if ($this->data['post_type'] == 'service') {
				//echo "<pre>"; print_r($this->data); die('INSIDE SERVICE');
				$RequestData1['post_type'] = $post_type;
				$RequestData1['user_id'] = $tutorsData['Tutor']['id'];
				$RequestData1['product_department'] = $this->data['department'][0];
				$RequestData1['product_stream'] = $this->data['stream'][0];
				$RequestData1['product_subject'] = implode(",", $this->data['subject']);			
				$RequestData1['product_grade'] = $this->data['grade'][0];
				$RequestData1['product_language'] = implode(",", $this->data['language']);
				
				$RequestData1['product_title'] = $this->data['service_title'];
				$RequestData1['product_detail'] = $this->data['service_description'];
				$RequestData1['product_currency'] = $this->data['currency'][0];
				$RequestData1['product_price'] = $this->data['service_price'];

				$RequestData1['product_rights'] = isset($this->data['hold_the_copyrights']) ? 1 : 0;
				$RequestData1['public_domain_work'] = isset($this->data['public_domain_work']) ? 1 : 0;
				$RequestData1['product_termscondition'] = $this->data['terms'];

				//Start Upload Files
        		$file                 = $this->data['service_thumbnail'];
				$image 	              = addslashes($file['tmp_name']);
				$image_name           = time()."_".addslashes($file['name']);
				$image_size           = getimagesize($file['tmp_name']);
				$uploads_serviceImage   = 'img/images/productImage/';
				$image_name = str_replace(' ', '_', $image_name);
				$target_file          = $uploads_serviceImage . basename($image_name);
				$checkForFile = isset($this->data['service_thumbnail']['name']) && !empty($this->data['service_thumbnail']['name']);
					
				if ($checkForFile && $image_size==FALSE){
					$this->Session->setFlash('Image File is not valid . Please try again');
			  	} else {							
					if(isset($file['name']) && !empty($file['name'])){
			    		move_uploaded_file($file['tmp_name'], "$uploads_serviceImage/$image_name");
					}										
				}
				//End Upload File

				$RequestData1['product_thumbnail'] =   $image_name;

				$RequestData1['public_domain_work'] =   isset($this->data['public_domain_work']) ? 1 : 0;

				$RequestData1['duration_of_service'] =   $this->data['duration_of_service'];

				$RequestData1['category_id'] =   $this->data['category_id'];

				$RequestData1['sub_category_id'] =   $this->data['sub_category_id'];

				$RequestData1['created_at'] = Date('Y-m-d H:i:s');
				
				//echo "<pre>"; print_r($RequestData1); die('INSIDE SERVICE');
				$this->Product->save($RequestData1);
			 	$this->redirect('/tutors/dashboard#tutorproducts');


				// $service_title = $this->data['service_title'];
				// $hold_the_copyrights = isset($this->data['hold_the_copyrights']) ? 1 : 0;
				// $public_domain_work = isset($this->data['public_domain_work']) ? 1 : 0;
 			// 	$duration_of_service = $this->data['duration_of_service'];
 			// 	$currency = implode('|', $this->data['currency']);
				// $service_price = $this->data['service_price'];
				// $service_price = $this->data['service_price'];				
			 //    $terms = isset($this->data['terms']) ? 1 : 0;
			 //    $category_id = $this->data['category_id'];
				// $sub_category_id = $this->data['sub_category_id'];
				// $service_description = $this->data['service_description'];
				
				// //Start Upload Files
    //     		$file                 = $this->data['service_thumbnail'];
				// $image 	              = addslashes($file['tmp_name']);
				// $image_name           = time()."_".addslashes($file['name']);
				// $image_size           = getimagesize($file['tmp_name']);
				// $uploads_serviceImage   = 'img/images/productImage/';
				// $image_name = str_replace(' ', '_', $image_name);
				// $target_file          = $uploads_serviceImage . basename($image_name);
				// $checkForFile = isset($this->data['service_thumbnail']['name']) && !empty($this->data['service_thumbnail']['name']);
					
				// if ($checkForFile && $image_size==FALSE){
				// 	$this->Session->setFlash('Image File is not valid . Please try again');
			 //  	} else {							
				// 	if(isset($file['name']) && !empty($file['name'])){
			 //    		move_uploaded_file($file['tmp_name'], "$uploads_serviceImage/$image_name");
				// 	}										
				// }
				// //End Upload File

				// $created_by = 17660;//$tutorsData['Tutor']['id'];
				// $created_at = Date('Y-m-d H:i:s');
				// $updated_at = Date('Y-m-d H:i:s');

				// $this->Product->query("INSERT INTO services (service_title, hold_the_copyrights, public_domain_work, duration_of_service, currency, service_price, terms, category_id, sub_category_id, service_description, service_thumbnail, 'created_by', created_at, updated_at)
				// VALUES ('$service_title', '$hold_the_copyrights', '$public_domain_work', '$duration_of_service', '$currency', '$service_price', '$terms', '$category_id', '$sub_category_id', '$service_description', '$service_thumbnail', '$created_by', '$created_at', '$updated_at')");

				// $this->redirect('/tutors/dashboard#tutorproducts');

			}//End of Create Service

			//Email Notifications
			
			//1. Email to Admin - When a product is listed
			


			//2. Email to Tutor listing the product

		}//End of post Data

		$departments 	= $this->Department->find("list");
		$dep_list = explode(',', $this->data["Tutor"]['department_list']);

		$selected_department = [];
		foreach ($dep_list as $key => $value) {
			$streams = $this->Stream->find("list",array('conditions'=>array('deptId'=>$value)));
			$selected_department[] = array(
				'department_id'=> $value,
				'stream' => $streams
			);
		}//End foreach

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
		}//End foreach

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
		$k=0;
		$mys=array();
		while($k<(count($selected_subject)))  
	 	{
		 	array_push($mys,$selected_subject[$k]['Tutorsubject']['subject']);
	   		$k++;
		}
		$this->set('mys', $mys);
			
	} //End of the function 
	 	
	public function view_product($id){
		//Configure::write('debug', 1);	
		$this->layout ='view_product';	
		$this->loadModel('Product');
		$this->loadModel('Department');
		$this->loadModel('Stream');
		$this->loadModel('Grade');
		
		$tutorsData = $this->Session->read('User');

		$tutor_products = $this->Product->find('all', array(
			    'conditions' => array(
			        'Product.id' => $id
			    )		    
				));
		$product_department_id = $tutor_products[0]['Product']['product_department'];
		$department = $this->Department->find('first', array(
			    'conditions' => array(
			        'Department.id' => $product_department_id 
			    ),'fields' => array('Department.name')		    
				));
		$product_stream_id = $tutor_products[0]['Product']['product_stream'];
		$stream = $this->Stream->find('first', array(
			    'conditions' => array(
			        'Stream.id' => $product_stream_id 
			    ),'fields' => array('Stream.name')		    
				));

		$product_grade_id = $tutor_products[0]['Product']['product_grade'];
		$grade = $this->Grade->find('first', array(
			    'conditions' => array(
			        'Grade.id' => $product_grade_id 
			    ),'fields' => array('Grade.name')		    
				));

		
		//print_r($grade);die;	
		$this->set("tutor_products",$tutor_products);
		$this->set("department",$department);
		$this->set("stream",$stream);
		$this->set("grade",$grade);
		

	}

	public function edit_product($id){
		// Configure::write('debug', 1);	
		$this->layout ='edit_product';	
		$this->loadModel('Product');
		$this->loadModel('Department');
		$this->loadModel('Stream');
		$this->loadModel('Grade');
		$this->loadModel('Coresubject');
		$this->loadModel('Tutorsubject');
		$this->loadModel('Tutor');
		
		$tutorsData = $this->Session->read('User');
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
			$courseFormats = array(
				'Live classes'       => 'Live classes',
				'Recorded videos'    => 'Recorded videos',
				'Hybrid'             => 'Hybrid',
				'One-on-one sessions'=> 'One-on-one sessions',
				'Group classes'      => 'Group classes',
			);
			$this->set('courseFormats', $courseFormats);
			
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
		

		$tutor_products = $this->Product->find('all', array(
			    'conditions' => array(
			        'Product.id' => $id
			    )		    
				));
		$product_department_id = $tutor_products[0]['Product']['product_department'];
		$department = $this->Department->find('first', array(
			    'conditions' => array(
			        'Department.id' => $product_department_id 
			    ),'fields' => array('Department.name')		    
				));
		
		$product_stream_id = $tutor_products[0]['Product']['product_stream'];
		$stream = $this->Stream->find('first', array(
			    'conditions' => array(
			        'Stream.id' => $product_stream_id 
			    ),'fields' => array('Stream.name')		    
				));

		$product_grade_id = $tutor_products[0]['Product']['product_grade'];
		$grade = $this->Grade->find('first', array(
			    'conditions' => array(
			        'Grade.id' => $product_grade_id 
			    ),'fields' => array('Grade.name')		    
				));
		//print_r($tutor_products);die;	
		$this->set("tutor_products",$tutor_products);
		$this->set("department",$department);
		$this->set("stream",$stream);
		$this->set("grade",$grade);

		if(!empty($this->data)){
			
			$RequestData['id'] = $id;
			$RequestData['user_id'] = $tutorsData['Tutor']['id'];
			// $RequestData['product_type'] = $this->data['product_type'];
			$RequestData['product_title'] = $this->data['course_title'];
			$RequestData['product_subtitle'] = $this->data['course_subtitle'];
			$RequestData['course_level']     = $this->data['course_level'];
			$RequestData['product_department'] = $this->data['department'][0];
			$RequestData['product_stream'] = $this->data['stream'];
			$RequestData['product_subject'] = implode(",", $this->data['subject']);			
			$RequestData['product_grade'] = $this->data['grade'];
			$RequestData['product_language'] = implode(",", $this->data['language']);
			$RequestData['product_detail'] = $this->data['course_detail'];
			$RequestData['course_format']  = $this->data['course_format'];
			$RequestData['product_rights'] = isset($this->data['course_hold_copyright']) ? 1 : 0;
			$RequestData['public_domain_work'] = isset($this->data['course_public_domain']) ? 1 : 0;
			$RequestData['product_currency'] = $this->data['currency'][0];
			$RequestData['product_price'] = $this->data['amount'];
			$RequestData['product_termscondition'] = $this->data['terms'];
			$RequestData['total_hours']        = $this->data['total_hours'];
			$RequestData['number_of_classes']  = $this->data['number_of_classes'];
			$RequestData['start_date']         = $this->data['start_date'];
			// $RequestData['end_date']           = $this->data['end_date'];

			$file                 = $this->data['Product']['product_tumbnail'];
			$image 	            = addslashes($file['tmp_name']);
			$image_name           = time()."_".addslashes($file['name']);
			$image_size           = getimagesize($file['tmp_name']);
			$uploads_tutorImage   = 'img/images/productImage/';
			$image_name = str_replace(' ', '_', $image_name);
			$target_file          = $uploads_tutorImage . basename($image_name);
			$checkForFile = isset($this->data['Product']['product_tumbnail']['name']) && !empty($this->data['Product']['product_tumbnail']['name']);
				
			if ($checkForFile && $image_size==FALSE){
				$this->Session->setFlash('Image File is not valid . Please try again');
		  	} else {							
				if(isset($file['name']) && !empty($file['name'])){
		    		move_uploaded_file($file['tmp_name'], "$uploads_tutorImage/$image_name");
					$RequestData['product_thumbnail'] =   $image_name;
				}

				if(!empty($this->data['Product']['product_file'])){
					$uploads_dir = 'files';
					$tmp_name = $this->data['Product']['product_file']["tmp_name"];
					$names 	=	$this->data['Product']['product_file']["name"];
				    move_uploaded_file($tmp_name, "$uploads_dir/$names");
					$RequestData['product_file'] = $names;
				} else {
					$RequestData['product_file'] = '';
				}
									
			}
			$RequestData['created_at'] = Date('Y-m-d H:i:s');
			//print_r($RequestData);die;
		 	$this->Product->save($RequestData);

		 	$this->redirect('/tutors/dashboard?msg=success');
		}
		

	}

	public function delete_product($id){
		$this->layout ='delete_product';
		$this->loadModel('Product');	

		$data['id'] = $id;
		$data['is_deleted'] = Date('Y-m-d H:i:s');

		$this->Product->save($data);
		$this->redirect('/tutors/dashboard?msg=delete');
	}
	
	public function view_service($id){
	    //die('HEY');
		//Configure::write('debug', 1);	
		$this->layout ='view_service';	
		$this->loadModel('Product');
		$this->loadModel('Department');
		$this->loadModel('Stream');
		$this->loadModel('Grade');
		
		$tutorsData = $this->Session->read('User');

		$tutor_products = $this->Product->find('all', array(
			    'conditions' => array(
			        'Product.id' => $id
			    )		    
				));

		$subCategory = $tutor_products[0]['Product']['sub_category_id']; 
		$categoryId = $tutor_products[0]['Product']['category_id']; 

		$helps = $this->Help->find('all',array('order'=>'id desc'));

	    $helpsArray = [];
	    foreach ($helps as $help) {
	        $helpsArray[$help['Help']['id']] = $help['Help']['help_name'];
	    }

	    $this->set('helpsArray', $helpsArray);

		$subCategories = $this->Help->query("SELECT * FROM service_subcategory WHERE category_id = $categoryId");

		$sub_categories = [];
	    foreach ($subCategories as $sub_category) {
	        $sub_categories[$sub_category['service_subcategory']['id']] = $sub_category['service_subcategory']['subcategory_name'];
	    }

		//print_r($sub_categories); die;
		
	   	$product_department_id = $tutor_products[0]['Product']['product_department'];
		$department = $this->Department->find('first', array(
			    'conditions' => array(
			        'Department.id' => $product_department_id 
			    ),'fields' => array('Department.name')		    
				));
		$product_stream_id = $tutor_products[0]['Product']['product_stream'];
		$stream = $this->Stream->find('first', array(
			    'conditions' => array(
			        'Stream.id' => $product_stream_id 
			    ),'fields' => array('Stream.name')		    
				));

		$product_grade_id = $tutor_products[0]['Product']['product_grade'];
		$grade = $this->Grade->find('first', array(
			    'conditions' => array(
			        'Grade.id' => $product_grade_id 
			    ),'fields' => array('Grade.name')		    
				));

		
		//print_r($department);die;
		$this->set("department",$department);
		$this->set("stream",$stream);
		$this->set("grade",$grade);
	   	$this->set("subCategories",$sub_categories);
		$this->set("tutor_products",$tutor_products);
		

	}

	public function edit_service($id){
	    
		// Configure::write('debug', 1);	
		$this->layout ='edit_service';	
		$this->loadModel('Product');
		$this->loadModel('Department');
		$this->loadModel('Stream');
		$this->loadModel('Grade');
		$this->loadModel('Coresubject');
		$this->loadModel('Tutorsubject');
		$this->loadModel('Tutor');
		
		$tutorsData = $this->Session->read('User');
		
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
					
		$tutor_products = $this->Product->find('all', array(
			    'conditions' => array(
			        'Product.id' => $id
			    )		    
				));
        
        $product_department_id = $tutor_products[0]['Product']['product_department'];
		$department = $this->Department->find('first', array(
			    'conditions' => array(
			        'Department.id' => $product_department_id 
			    ),'fields' => array('Department.name')		    
				));
		
		$product_stream_id = $tutor_products[0]['Product']['product_stream'];
		$stream = $this->Stream->find('first', array(
			    'conditions' => array(
			        'Stream.id' => $product_stream_id 
			    ),'fields' => array('Stream.name')		    
				));

		$product_grade_id = $tutor_products[0]['Product']['product_grade'];
		$grade = $this->Grade->find('first', array(
			    'conditions' => array(
			        'Grade.id' => $product_grade_id 
			    ),'fields' => array('Grade.name')		    
				));
		//print_r($tutor_products);die;	
		$this->set("tutor_products",$tutor_products);
		$this->set("department",$department);
		$this->set("stream",$stream);
		$this->set("grade",$grade);
		
		
		$subCategory = $tutor_products[0]['Product']['sub_category_id']; 
		$categoryId = $tutor_products[0]['Product']['category_id']; 

		$helps = $this->Help->find('all',array('order'=>'id desc'));

	    $helpsArray = [];
	    foreach ($helps as $help) {
	        $helpsArray[$help['Help']['id']] = $help['Help']['help_name'];
	    }

	    $this->set('helpsArray', $helpsArray);

		$subCategories = $this->Help->query("SELECT * FROM service_subcategory WHERE category_id = $categoryId");

		$sub_categories = [];
	    foreach ($subCategories as $sub_category) {
	        $sub_categories[$sub_category['service_subcategory']['id']] = $sub_category['service_subcategory']['subcategory_name'];
	    }

		//print_r($sub_categories); die;
		
	   	$this->set("subCategories",$sub_categories);
		$this->set("tutor_products",$tutor_products);

	
		if(!empty($this->data)){

			//echo "<pre>"; print_r($this->data['grade']); 
			
			$RequestData['id'] = $id;
			$RequestData['post_type'] = 'service';
			$RequestData['user_id'] = $tutorsData['Tutor']['id'];
			
			$RequestData['product_department'] = $this->data['department'][0];
			$RequestData['product_stream'] = $this->data['stream'][0];
			$RequestData['product_subject'] = implode(",", $this->data['subject']);			
			$RequestData['product_grade'] = $this->data['grade'];
			$RequestData['product_language'] = implode(",", $this->data['language']);
			
			$RequestData['product_title'] = $this->data['service_title'];
			$RequestData['product_detail'] = $this->data['service_description'];
			$RequestData['product_currency'] = $this->data['currency'][0];
			$RequestData['product_price'] = $this->data['service_price'];

			$RequestData['product_rights'] = isset($this->data['hold_the_copyrights']) ? 1 : 0;
			$RequestData['public_domain_work'] = isset($this->data['public_domain_work']) ? 1 : 0;
			$RequestData['product_termscondition'] = $this->data['terms'];

			//Start Upload Files
			if ($this->data['service_thumbnail']['name'] != '') {
				$file                 = $this->data['service_thumbnail'];
				$image 	              = addslashes($file['tmp_name']);
				$image_name           = time()."_".addslashes($file['name']);
				$image_size           = getimagesize($file['tmp_name']);
				$uploads_serviceImage   = 'img/images/productImage/';
				$image_name = str_replace(' ', '_', $image_name);
				$target_file          = $uploads_serviceImage . basename($image_name);
				$checkForFile = isset($this->data['service_thumbnail']['name']) && !empty($this->data['service_thumbnail']['name']);
					
				if ($checkForFile && $image_size==FALSE){
					$this->Session->setFlash('Image File is not valid . Please try again');
			  	} else {							
					if(isset($file['name']) && !empty($file['name'])){
			    		move_uploaded_file($file['tmp_name'], "$uploads_serviceImage/$image_name");
					}										
				}

				$RequestData['product_thumbnail'] =   $image_name;
			}
    		
			//End Upload File

			
			$RequestData['public_domain_work'] =   isset($this->data['public_domain_work']) ? 1 : 0;
			$RequestData['duration_of_service'] =   $this->data['duration_of_service'];
			$RequestData['category_id'] =   $this->data['category_id'];
			$RequestData['sub_category_id'] =   $this->data['sub_category_id'];
			$RequestData['updated_at'] = Date('Y-m-d H:i:s');

			$this->Product->save($RequestData);
		 	$this->redirect('/tutors/dashboard?msg=success');

		} //End of if post data
		

	}

	public function delete_service($id){
	    
		$this->layout ='delete_product';
		$this->loadModel('Product');	

		$data['id'] = $id;
		$data['is_deleted'] = Date('Y-m-d H:i:s');

		$this->Product->save($data);
		$this->redirect('/tutors/dashboard?msg=delete');
		
	}//End of the function
	
	
	public function mail_structure( $mailData ){

		$mail_for    	= $mailData['mail_for'];
		$serviceType 	= $mailData['serviceType'];
		$title 		 	= $mailData['title'];
		$price 		 	= $mailData['price'];
		$listedBy 	 	= $mailData['listedBy'];
		$email_subject 	= $mailData['email_subject'];
		$mail_to 	 	= $mailData['mail_to'];
						

		//if ( $mailData['mail_for'] == 'admin' ) {
			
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
			                                  <td valign="top" align="left" class="em_defaultlink em_font18 em_ptop" style="font-size:14px; line-height:28px; color:#7E7A7A;font-weight:300; padding-top:58px;font-family:Verdana, Calibri, Tahoma, Serif;"><span style="font-weight:600;color:black;font-size:18px;">Hi '.$mail_for.',</span><br>
			                                    <br>
			                                   A service is listed on Homework Guru.
			                                   <br> 
			                                   Please find below the details:
			                                   <br>
			                                   1. Service Type: '.$serviceType.'
			                                   <br>
			                                   2. Title: '.$title.'
			                                   <br>
			                                   3. Price: '.$price.'
			                                   <br>
			                                   4. Listed by: '.$listedBy.'
			                                   <br>
			                                   <br>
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


			$subject 	= $email_subject; // $mailData['email_subject'];
			$userEmail 	= $mail_to; //$mailData['mail_to'];

 
			$mail = new PHPMailer();

			$mail->isSMTP();
		    $mail->Host = 'smtp.gmail.com';
		    $mail->SMTPAuth = true;
		    $mail->Username = 'homeworkguru03@gmail.com';
		    $mail->Password = 'wnsh ilny zmlv jvgr';
		    $mail->SMTPSecure = 'tls';
		    $mail->Port = 587;
		    //print_r($userEmail);die;
		    $mail->setFrom('homeworkguru03@gmail.com', 'Mailer');
		    //$mail->addAddress('$userEmail', 'Recipient');
		    $mail->AddAddress($userEmail);
		    //Content
		    $mail->isHTML(true);
		    $mail->Subject = $subject;
		    $mail->Body    = $txt;

		    if($mail->send())
		    {
		    	echo "Message has been sent";
		    } else {
		    	echo "Message could not be sent. <p>";
				echo "Mailer Error: " . $mail->ErrorInfo;
				exit;
		    }

			

			

		//}

	}
    
    
 
 
}
 ?>