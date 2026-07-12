<?php
/**
 * Routes configuration
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different urls to chosen controllers and their actions (functions).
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
 * @package       app.Config
 * @since         CakePHP(tm) v 0.2.9
 * @license       MIT License (http://www.opensource.org/licenses/mit-license.php)
 */
/**
 * Here, we are connecting '/' (base path) to controller called 'Pages',
 * its action called 'display', and we pass a param to select the view file
 * to use (in this case, /app/View/Pages/home.ctp)...
 */
	Router::connect('/', array('controller' => 'users', 'action' => 'home', 'home'));
	
	Router::connect(
    '/admin/users/forgot-password',
    array('admin' => true, 'controller' => 'users', 'action' => 'forgot_password')
    );
    
    Router::connect(
        '/admin/users/reset-password/*',
        array('admin' => true, 'controller' => 'users', 'action' => 'reset_password')
    );


	Router::connect('/leads', array('controller' => 'leads', 'action' => 'index', 'index'));
		Router::connect('/find-experts', array('controller' => 'RequestTutors', 'action' => 'index', 'index'));
		
			// start product 

	
	Router::connect('/marketplace', array('controller' => 'products', 'action' => 'product', 'product'));

//	crud
	Router::connect('/sell-products', array('controller' => 'products', 'action' => 'tutor_product', 'tutor_product'));

	Router::connect('/view-products/:id', array('controller' => 'products', 'action' => 'view_product', 'view_product'),	array(
							'pass' => array( 'id')
						));
	Router::connect('/edit-products/:id', array('controller' => 'products', 'action' => 'edit_product', 'edit_product'),	array(
							'pass' => array( 'id')
						));
	Router::connect('/delete-products/:id', array('controller' => 'products', 'action' => 'delete_product', 'delete_product'),	array(
							'pass' => array( 'id')
						));
//	crud end
	
	Router::connect('/tutor-products', array('controller' => 'users', 'action' => 'viewProductListing', 'viewProductListing'));

	Router::connect('/tutor-products/:term', 
						array('controller' => 'users', 'action' => 'viewproduct'),
						array(
							'pass' => array( 'term')
						)
						);
    
    //Start Service
	Router::connect('/view-services/:id', array('controller' => 'products', 'action' => 'view_service', 'view_service'),	array(
							'pass' => array( 'id')
						));
	Router::connect('/edit-services/:id', array('controller' => 'products', 'action' => 'edit_service', 'edit_service'),	array(
							'pass' => array( 'id')
						));
	Router::connect('/delete-services/:id', array('controller' => 'products', 'action' => 'delete_service', 'delete_service'),	array(
							'pass' => array( 'id')
						));
	
	Router::connect('/tutor-services', array('controller' => 'users', 'action' => 'viewServiceListing', 'viewServiceListing'));

	Router::connect('/tutor-services/:term', 
						array('controller' => 'users', 'action' => 'viewservice'),
						array(
							'pass' => array( 'term')
						)
						);
	
	//End Service
	
//	end
			
		Router::connect('/tutor-jobs', array('controller' => 'RequestTutors', 'action' => 'viewJobListing', 'viewJobListing'));
		Router::connect(
    '/tutor-jobs/:slug',
    array(
        'controller' => 'RequestTutors',
        'action' => 'viewJobListing'
    ),
    array(
        'pass' => array('slug'),
        'slug' => '[^/]+-tutor-jobs(?:-in-[^/]+)?'
    )
);	
		
		Router::connect('/tutors/buy-subscription', array('controller' => 'Tutors', 'action' => 'mysubscription', 'mysubscription'));
			Router::connect('/tutors/buy-subscriptionone', array('controller' => 'Tutors', 'action' => 'mysubscriptionone', 'mysubscriptionone'));
			Router::connect('/tutors/buy-subscriptiontwo', array('controller' => 'Tutors', 'action' => 'mysubscriptiontwo', 'mysubscriptiontwo'));
		Router::connect('/tutor-jobs/:term', 
						array('controller' => 'RequestTutors', 'action' => 'viewJob'),
						array(
							'pass' => array( 'term')
						)
						);
		Router::connect('/academic-jobs', array('controller' => 'Jobs', 'action' => 'index', 'index'));	
		Router::connect('/academic-jobs/:term', 
						array('controller' => 'Jobs', 'action' => 'viewJob'),
						array(
							'pass' => array( 'term')
						)
						);

		Router::connect(
    '/:slug',
    array(
        'controller' => 'Jobs',
        'action' => 'index'
    ),
    array(
        'pass' => array('slug'),
        'slug' => '.*-jobs(?:-in-.*)?'
    )
);
/**
 * ...and connect the rest of 'Pages' controller's urls.
 */
	Router::connect('/tutors/online/:term', array('controller' => 'tutors', 'action' => 'online',));

	Router::connect('/:term', 
						array('controller' => 'pages', 'action' => 'pageDetails'),
						array(
							'pass' => array( 'term')
						)
						);
		Router::connect('/:param1',
    array('controller'=>'pages', 'action'=>'pageDetails'),
    array('pass' => array('param1')));
	#Router::connect('/pages/*', array('controller' => 'pages', 'action' => 'display'));
	Router::connect('/admin/', array('controller' => 'users', 'action' => 'admin_login'));
	
    	Router::connect('/users/editLocality/:id', array('controller' => 'users', 'action' => 'editLocality'),	array(
							'pass' => array( 'id')
						));
						
		Router::connect('/users/deleteLocality/:id', array('controller' => 'users', 'action' => 'deleteLocality'),	array(
							'pass' => array( 'id')
						));
						
    	Router::connect('/users/deleteCityprovince/:id', array('controller' => 'users', 'action' => 'deleteCityprovince'),	array(
							'pass' => array( 'id')
					));
    
		Router::connect('/local-tutors/:local', 
						array('controller' => 'Tutors', 'action' => 'viewLocalTutors'),
						array(
							'pass' => array( 'local')
						)
						);
/**
 * Load all plugin routes. See the CakePlugin documentation on
 * how to customize the loading of plugin routes.
 */
	CakePlugin::routes();

/**
 * Load the CakePHP default routes. Only remove this if you do not want to use
 * the built-in default routes.
 */
	require CAKE . 'Config' . DS . 'routes.php';