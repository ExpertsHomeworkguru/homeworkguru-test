
<?php echo $this->Html->css('select2.min.css');?>
<?php echo $this->Html->script('select2.min.js');?>

<section class=" home-slide home-slide-three d-flex align-items-center">
    <div class="container">
        <div class="row ">
            <div class="col-md-6 d-flex align-items-center">
                <div class="section-banner-three aos aos-init aos-animate" data-aos="fade-up">
                    <div class="hometwo-slide-text ">
                        <h1>All Grades All Subjects <br>Any Topic</h1>
                        <p>Choose from 10,000+ Learning Products and Services</p>
                    </div>
                        <style>
                            .card-body {
                                flex: 1 1 auto;
                                padding: 0rem 0rem;
                            }

                            .row {
                                --bs-gutter-x: 0rem;
                            }

                            .tab-content {
                                padding-top: 8px;
                            }

                            .btn-secondary {
                                color: #fff;
                                background-color: #fd7e14;
                                border-color: #FFB54A;
                            }

                            .btn-secondary:hover {
                                color: #fff;
                                background-color: #FFB54A;
                                border-color: #fd7e14;
                            }
                        </style>
                        <style>                                             
                            .select2 {                                          
                                display: block;
                                width: 100% !important;
                                padding: 0.375rem 0.75rem;
                                font-size: 1rem;
                                font-weight: 400;
                                line-height: 1.5;
                                color: #212529;
                                background-color: #fff;
                                background-clip: padding-box;
                                border: 1px solid #ced4da;
                                -webkit-appearance: none;
                                -moz-appearance: none;
                                appearance: none;
                                border-radius: 0.25rem;
                                transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
                            }
                                
                            .select2-container--default .select2-selection--single {
                                background-color: #fff;
                                border: none;
                                border-radius: 4px;
                            }

                            .select2-container--default .select2-selection--single .select2-selection__arrow {
                                height: 26px;
                                position: absolute;
                                top: 8px;
                                right: 10px;
                                width: 20px;
                            }
                            @media (max-width: 991.98px) {
                                .trending-courses .product{ 
                                    min-height: 0px !important;
                                }
                            }

                            @media (max-width: 1199px) {
                                .trending-courses-three .product{
                                    min-height: 0px !important;
                                }
                            }
                        </style>
                      
                        <div class="card-body">
                            <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified">
                                <li class="nav-item"><a class="nav-link active" href="#solid-rounded-justified-tab1"
                                data-bs-toggle="tab">Find Products</a></li>
                                <li class="nav-item"><a class="nav-link " href="#solid-rounded-justified-tab2"
                                data-bs-toggle="tab">Find Services</a></li>
                            </ul>
                                <div class="tab-content">         
                                    <style>
                                        .how {
                                            flex: 0 0 558px;
                                            margin-right: 12px;
                                            position: relative;
                                            width: 573px;
                                        }

                                        .form-group {
                                            margin-bottom: 0rem;
                                        }
                                    </style>
                                    <div class="tab-pane show active" id="solid-rounded-justified-tab1">
                                        <?php  /*$user_id  ='';
                                                $url=''; 
                                            if($this->session->read('user_id')){ 
                                                $user_id=   $this->session->read('user_id');    
                                              $url='index';
                                              $controller = "Tutors";
                                                }else{
                                              $controller = "Users";
                                                $url='index';
                                            } */
                                        $url='viewProductListing';
                                        $controller = "Users";       
                                        echo $this->form->create(null, array('url' => array('controller' => $controller, 'action' => $url),'enctype'=>"multipart/form-data", 'id' => 'dynamicForm'));?>                 
                                        <form action="#">
                                            <div class="row">
                                                <div class="col-xl-12">
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">    
                                                            <?php $Product = array(
                                                                'sell courses' => 'Courses',
                                                                'notes' => 'Notes',
                                                                'research paper' => 'Research paper',
                                                                'presentation' => 'Presentation'
                                                            );?>  
                                                            <?php 
                                                            echo $this->Form->select('Product.type', $Product, array(
                                                                    'id'=>'enterSubject2',
                                                                    'class' => 'form-control',
                                                                    'empty' => false,
                                                                    'placeholder' => 'Select Product'
                                                                )
                                                            ); 
                                                            ?>
                                                       
                                                        </div>
                                                    </div>
                                                     
                                                </div>
                                                 
                                            </div>
                                            <div class="col-xl-12 p-1">                         
                                                <?php   echo $this->form->button('Search Products
                                                    ',array('class'=>'btn btn-secondary btn-lg btn-block','id'=>'submitProduct'));?>
                                            </div>                                                              <?php echo $this->form->end(); ?>     
                                    </div> 
                                    <div class="tab-pane show " id="solid-rounded-justified-tab2">
                                        <?php 
                                        $url='viewServiceListing';
                                        $controller = "Users";       
                                        echo $this->form->create(null, array('url' => array('controller' => $controller, 'action' => $url),'enctype'=>"multipart/form-data", 'id' => 'dynamicForm'));?>                 
                                        <form action="#">
                                            <div class="row">
                                                <div class="col-xl-12">
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">    
                                                           
                                                        <?= 
                                                          $this->Form->select(
                                                                "category_id", // Change from "sub_category" to "sub_category"
                                                                $helpsArray, // Dynamic options from database
                                                                [
                                                                    "id" => "categoryId",
                                                                    "label" => false,
                                                                    "class" => "form-control",
                                                                    "empty" => "Select a Category (Optional)"
                                                                ]
                                                          ); 
                                                        ?>
                                                       
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">    
                                                            <?php 
                                                            $helpsArray1 = array(
                                                                '' => 'Select sub category'
                                                            );
                                                            ?>

                                                            
                                                            <?= 
                                                              $this->Form->select(
                                                                    "sub_category_id", // Change from "sub_category" to "sub_category"
                                                                    $helpsArray1, // Dynamic options from database
                                                                    [
                                                                        "id" => "subCategory",
                                                                        "label" => false,
                                                                        "class" => "form-control",
                                                                        "empty" => "Select a Sub Category (Optional)"
                                                                    ]
                                                              ); 
                                                            ?>
                                                       
                                                        </div>
                                                    </div>
                                                     
                                                </div>
                                                 
                                            </div>
                                            <div class="col-xl-12 p-1">                         
                                                <?php   echo $this->form->button('Search Services
                                                    ',array('class'=>'btn btn-secondary btn-lg btn-block','id'=>'submitService'));?>
                                            </div>                                    <?php echo $this->form->end(); ?>     
                                    </div>                                   
                                </div>
                            </div>




                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="object-slide-img aos " data-aos="fade-up">
                            <img src="<?php echo $this->Html->url('/'); ?>assets/img/object-4.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="most-popular course-categories-three">
            <div class="container">
                <div class="section-header h-three text-center aos " data-aos="fade-up">
                    <h2>Course Categories</h2>
                    <p class="sub-title">Find all the experts you need to help you with your courses.</p>
                </div>
                <div class="popular-categories aos pt-3" data-aos="fade-up">
                    <div class="row">
                        <div class="col-lg-2 col-md-4">
                            <a href="#">
                                <div class="sub-categories bg-design align-items-center">
                                    <div class="course-bg">
                                        <img src="<?php echo $this->Html->url('/'); ?>assets/img/course-bg.png" alt="">
                                    </div>
                                    <div class="categories-img d-flex justify-content-center align-items-center">
                                        <img src="<?php echo $this->Html->url('/'); ?>img/icons/Mathematics.png" alt="">
                                    </div>
                                    <div class="categories-text text-center">
                                        <h4>Mathematics </h4>
                                        <p class="course-count"></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <a href="#">
                                <div class="sub-categories bg-development align-items-center">
                                    <div class="categories-img d-flex justify-content-center align-items-center">
                                        <img src="<?php echo $this->Html->url('/'); ?>img/icons/Engineering.png" alt="">
                                    </div>
                                    <div class="categories-text text-center">
                                        <h4>Engineering </h4>
                                        <p class="course-count"></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <a href="#">
                                <div class="sub-categories bg-software align-items-center">
                                    <div class="categories-img d-flex justify-content-center align-items-center">
                                        <img src="<?php echo $this->Html->url('/'); ?>img/icons/Management.png" alt="">
                                    </div>
                                    <div class="categories-text text-center">
                                        <h4>Management </h4>
                                        <p class="course-count"></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <a href="#">
                                <div class="sub-categories bg-business align-items-center">
                                    <div class="categories-img d-flex justify-content-center align-items-center">
                                        <img src="<?php echo $this->Html->url('/'); ?>img/icons/Commerce.png" alt="">
                                    </div>
                                    <div class="categories-text text-center">
                                        <h4>Commerce </h4>
                                        <p class="course-count"></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <a href="#">
                                <div class="sub-categories bg-marketing align-items-center">
                                    <div class="categories-img d-flex justify-content-center align-items-center">
                                        <img src="<?php echo $this->Html->url('/'); ?>img/icons/Statistics.png" alt="">
                                    </div>
                                    <div class="categories-text text-center">
                                        <h4>Statistics </h4>
                                        <p class="course-count"></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <a href="#">
                                <div class="sub-categories bg-photography align-items-center">
                                    <div class="course-develop-bg">
                                        <img src="<?php echo $this->Html->url('/'); ?>assets/img/course-develop-bg.png" alt="">
                                    </div>
                                    <div class="categories-img d-flex justify-content-center align-items-center">
                                        <img src="<?php echo $this->Html->url('/'); ?>img/icons/Humanities.png" alt="">
                                    </div>
                                    <div class="categories-text text-center">
                                        <h4>Humanities </h4>
                                        <p class="course-count"></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <a href="#">
                                <div class="sub-categories bg-design align-items-center">
                                    <div class="categories-img d-flex justify-content-center align-items-center">
                                        <img src="<?php echo $this->Html->url('/'); ?>img/icons/Medical.png" alt="">
                                    </div>
                                    <div class="categories-text text-center">
                                        <h4>Medical</h4>
                                        <p class="course-count"></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <a href="#">
                                <div class="sub-categories bg-photography align-items-center">
                                    <div class="categories-img d-flex justify-content-center align-items-center">
                                        <img src="<?php echo $this->Html->url('/'); ?>img/icons/Science.png" alt="">
                                    </div>
                                    <div class="categories-text text-center">
                                        <h4>Science </h4>
                                        <p class="course-count"></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <a href="#">
                                <div class="sub-categories bg-software align-items-center">
                                    <div class="categories-img d-flex justify-content-center align-items-center">
                                        <img src="<?php echo $this->Html->url('/'); ?>img/icons/Law.png" alt="">
                                    </div>
                                    <div class="categories-text text-center">
                                        <h4>Law </h4>
                                        <p class="course-count"></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <a href="#">
                                <div class="sub-categories bg-development align-items-center">
                                    <div class="categories-img d-flex justify-content-center align-items-center">
                                        <img src="<?php echo $this->Html->url('/'); ?>img/icons/Language.png" alt="">
                                    </div>
                                    <div class="categories-text text-center">
                                        <h4>Language </h4>
                                        <p class="course-count"></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <a href="#">
                                <div class="sub-categories bg-business align-items-center">
                                    <div class="categories-img d-flex justify-content-center align-items-center">
                                        <img src="<?php echo $this->Html->url('/'); ?>img/icons/Data Analytics.png" alt="" >
                                    </div>
                                    <div class="categories-text text-center">
                                        <h4>Data Analysis</h4>
                                        <p class="course-count"></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <a href="#">
                                <div class="sub-categories bg-marketing align-items-center">
                                    <div class="categories-img d-flex justify-content-center align-items-center">
                                        <img src="<?php echo $this->Html->url('/'); ?>img/icons/Exam.png" alt="">
                                    </div>
                                    <div class="categories-text text-center">
                                        <h4>Test Prep</h4>
                                        <p class="course-count"></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <!--<div class="explore-more text-center aos " data-aos="fade-up">-->
                <!--    <a href="#" class="btn bg-explore">Show All Categories</a>-->
                <!--</div>-->
            </div>
        </section>

        <style>
            .serv {
                padding: 10px;
            }
        </style>

        <section class="section trending-courses trending-courses-three">
            <div class="container">
                <div class="section-header h-three text-center aos " data-aos="fade-up">
                    <h2>Product Category</h2>
                    <p class="sub-title">Products that help you with your Courses.</p>
                </div>
                <div class="course-two-all aos " data-aos="fade-up">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 serv">
                            <div class="course-box">
                                <div class="popular-three-bg">
                                    <img src="<?php echo $this->Html->url('/'); ?>assets/img/popular-bg.png" alt="">
                                </div>
                                <div class="product">
                                    <div class="product-img">
                                        <a href="#">
                                            <img class="img-fluid" alt="" src="<?php echo $this->Html->url('/'); ?>img/services/new/1.jpg">
                                        </a>
                                        <div class="course-info ">
                                            <div class="rating rating-star">
                                                <i class="fas fa-star filled"></i>
                                                <span class="d-inline-block average-rating rate-point ">4.4<span
                                                        class="rate-star-point">(15)</span></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product-content">
                                        <h3 class="title" style="text-align:center;"><a href="#">Courses</a></h3>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 serv">
                            <div class="course-box">
                                <div class="product">
                                    <div class="product-img">
                                        <a href="#">
                                            <img class="img-fluid" alt="" src="<?php echo $this->Html->url('/'); ?>img/services/new/2.jpg">
                                        </a>
                                        <div class="course-info ">
                                            <div class="rating rating-star">
                                                <i class="fas fa-star filled"></i>
                                                <span class="d-inline-block average-rating rate-point ">4.3<span
                                                        class="rate-star-point">(21)</span></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product-content">
                                        <h3 class="title" style="text-align:center;"><a href="#">Notes </a></h3>
                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 serv">
                            <div class="course-box">
                                <div class="course-bg">
                                    <img src="<?php echo $this->Html->url('/'); ?>assets/img/course-bg.png" alt="">
                                </div>
                                <div class="product">
                                    <div class="product-img">
                                        <a href="#">
                                            <img class="img-fluid" alt="" src="<?php echo $this->Html->url('/'); ?>img/services/new/4.jpg">
                                        </a>
                                        <div class="course-info ">
                                            <div class="rating rating-star">
                                                <i class="fas fa-star filled"></i>
                                                <span class="d-inline-block average-rating rate-point ">2.5<span
                                                        class="rate-star-point">(14)</span></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product-content">
                                        <h3 class="title" style="text-align:center;"><a href="#">Question Bank</a></h3>
                                      
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 serv">
                            <div class="course-box">
                                <div class="product">
                                    <div class="product-img">
                                        <a href="#">
                                            <img class="img-fluid" alt="" src="<?php echo $this->Html->url('/'); ?>img/services/new/3.jpg">
                                        </a>
                                        <div class="course-info ">
                                            <div class="rating rating-star">
                                                <i class="fas fa-star filled"></i>
                                                <span class="d-inline-block average-rating rate-point ">3.4<span
                                                        class="rate-star-point">(17)</span></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product-content">
                                        <h3 class="title" style="text-align:center;"><a href="#">Presentation
</a></h3>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 serv">
                            <div class="course-box">
                                <div class="product">
                                    <div class="product-img">
                                        <a href="#">
                                            <img class="img-fluid" alt="" src="<?php echo $this->Html->url('/'); ?>img/services/new/6.jpg">
                                        </a>
                                        <div class="course-info ">
                                            <div class="rating rating-star">
                                                <i class="fas fa-star filled"></i>
                                                <span class="d-inline-block average-rating rate-point ">4.2<span
                                                        class="rate-star-point">(15)</span></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product-content">
                                        <h3 class="title" style="text-align:center;"><a href="#">Poster
</a></h3>
                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 serv">
                            <div class="course-box">
                                <div class="product">
                                    <div class="product-img">
                                        <a href="#">
                                            <img class="img-fluid" alt="" src="<?php echo $this->Html->url('/'); ?>img/services/new/5.jpg">
                                        </a>
                                        <div class="course-info ">
                                            <div class="rating rating-star">
                                                <i class="fas fa-star filled"></i>
                                                <span class="d-inline-block average-rating rate-point ">4.3<span
                                                        class="rate-star-point">(12)</span></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product-content">
                                        <h3 class="title" style="text-align:center;"><a href="#" >Laboratory Reports</a>
                                        </h3>
                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
               <!-- <div class="explore-more text-center aos " data-aos="fade-up">
                    <a href="#" class="btn bg-explore">View All Courses</a>
                </div>-->
            </div>
        </section>


        <section class="featured-instructor featured-instructor-three">
            <div class="container">
                <div class="section-header h-three text-center aos " data-aos="fade-up">
                    <h2>Our Best Academic Experts</h2>
                    <p class="sub-title">Learn from the best academic talent on our secure flexible and cost-effective platform.</p>
                </div>
                <div class="featured-instructor-head aos " data-aos="fade-up">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 serv">
                            <div class="large-team">
                                <div class="student-img">
                                    <a href="<?php echo $this->Html->url('/'); ?>tutors/profile/tutor-284"><img src="<?php echo $this->Html->url('/'); ?>img/services/1.jpg" alt=""></a>
                                </div>
                                <div class="team-name text-center">
                                    <h4>
                                        <a href="<?php echo $this->Html->url('/'); ?>tutors/profile/tutor-284">Natasha Benjamin</a>
                                    </h4>
                                    <span class="designation">Master of Business Administration (MBA)</span>
                                    <div class="view-student-three">
                                        <ul class="view-student-three-list justify-content-center">
                                            <!--<li><i class="fas fa-users"></i></li>-->
                                            <!--<li>50 Students</li>-->
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 serv">
                            <div class="large-team">
                                <div class="student-img">
                                    <a href="<?php echo $this->Html->url('/'); ?>tutors/profile/tutor-4112"><img src="<?php echo $this->Html->url('/'); ?>img/services/2.jpg" alt=""></a>
                                </div>
                                <div class="team-name text-center">
                                    <h4>
                                        <a href="<?php echo $this->Html->url('/'); ?>tutors/profile/tutor-4112">Wessel van Oostrum</a>
                                    </h4>
                                    <span class="designation">Master of Science (MSc)
</span>
                                    <div class="view-student-three">
                                        <ul class="view-student-three-list justify-content-center">
                                            <!--<li><i class="fas fa-users"></i></li>-->
                                            <!--<li>50 Students</li>-->
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 serv">
                            <div class="large-team">
                                <div class="student-img">
                                    <a href="<?php echo $this->Html->url('/'); ?>tutors/profile/tutor-2732"><img src="<?php echo $this->Html->url('/'); ?>img/services/3.jpg" alt=""></a>
                                </div>
                                <div class="team-name text-center">
                                    <h4>
                                        <a href="<?php echo $this->Html->url('/'); ?>tutors/profile/tutor-2732">Vamsi Krishna Gujjala </a>
                                    </h4>
                                    <span class="designation">Master of Technology - (MTech)
</span>
                                    <div class="view-student-three">
                                        <ul class="view-student-three-list justify-content-center">
                                            <!--<li><i class="fas fa-users"></i></li>-->
                                            <!--<li>50 Students</li>-->
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 serv">
                            <div class="large-team">
                                <div class="student-img">
                                    <a href="<?php echo $this->Html->url('/'); ?>tutors/profile/tutor-3058"><img src="<?php echo $this->Html->url('/'); ?>img/services/5.jfif" alt=""></a>
                                </div>
                                <div class="team-name text-center">
                                    <h4>
                                        <a href="<?php echo $this->Html->url('/'); ?>tutors/profile/tutor-3058">Vaibhav Attree</a>
                                    </h4>
                                    <span class="designation">Master of Business Administration (MBA)
</span>
                                    <div class="view-student-three">
                                        <ul class="view-student-three-list justify-content-center">
                                            <!--<li><i class="fas fa-users"></i></li>-->
                                            <!--<li>50 Students</li>-->
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="share-knowledge-three">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 d-flex align-items-center ">
                        <div class="knowledge-img-three aos " data-aos="fade-up">
                            <img src="<?php echo $this->Html->url('/'); ?>assets/img/join-3.png" alt="">
                        </div>
                    </div>
                    <div class="col-md-6 d-flex align-items-center">
                        <div class="join-us-all aos " data-aos="fade-up">
                            <div class="join-us-heading">
                               <h2>Want to share your knowledge? </h2><br><h3>Join us as a tutor, trainer, academic experts and mentors </h3>
                                <p>Our Learning platform makes connecting with students (and earning extra income!) simple, convenient, and flexible.</p>
                            </div>
                            <div class="join-two-face">
                                <!--<div class="row">
                                    <div class="col-lg-6 col-md-12 serv">
                                        <div class="best-course-three">
                                            <h4>Best Courses</h4>
                                            <p>Courses for all levels cover technical skills, creative techniques,
                                                business strategies, and more. We have collected all of the necessary
                                                effective study.</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12 serv">
                                        <div class="best-course-three">
                                            <h4>Top rated Instructors</h4>
                                            <p>Courses for all levels cover technical skills, creative techniques,
                                                business strategies, and more. We have collected all of the necessary
                                                effective study.</p>
                                            <div class="popular-three-bg">
                                                <img src="<?php echo $this->Html->url('/'); ?>assets/img/popular-bg.png" alt="">
                                            </div>
                                        </div>
                                    </div>
                                </div>-->
                                <div class="explore-more ">
                                    <a href="<?php echo $this->Html->url('/Tutors/myAccount'); ?>" class="btn bg-explore">Sign Up Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="testimonial-two student-say-about testimonial-section">
            <div class="container">
                <div class="section-header h-three text-center aos " data-aos="fade-up">
                    <h2>We Value Our Students, <br>let’s Hear from them</h2>
                </div>
                <div class="move-student">
                    <ul class="student-item">
                        <li class="student-list">
                            <div class="student-list" data-toggle="tab">
                                <img src="<?php echo $this->Html->url('/'); ?>assets/img/user/user.jpg" alt="">
                            </div>
                        </li>
                        <li class="student-list">
                            <div class="student-list" data-toggle="tab">
                                <img src="<?php echo $this->Html->url('/'); ?>assets/img/user/user1.jpg" alt="">
                            </div>
                        </li>
                        <li class="student-list">
                            <div class="student-list" data-toggle="tab">
                                <img src="<?php echo $this->Html->url('/'); ?>assets/img/user/user2.jpg" alt="">
                            </div>
                        </li>
                        <li class="student-list">
                            <div class="student-list" data-toggle="tab">
                                <img src="<?php echo $this->Html->url('/'); ?>assets/img/user/user3.jpg" alt="">
                            </div>
                        </li>
                        <li class="student-list">
                            <div class="student-list" data-toggle="tab">
                                <img src="<?php echo $this->Html->url('/'); ?>assets/img/user/user4.jpg" alt="">
                            </div>
                        </li>
                        <li class="student-list">
                            <div class="student-list" data-toggle="tab">
                                <img src="<?php echo $this->Html->url('/'); ?>assets/img/user/user5.jpg" alt="">
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-12 col-md-12 text-center d-flex justify-content-center pt-4">
                    <div id="myCarousel" class="carousel slide student-slide-testimoni aos " data-aos="fade-up"
                        data-bs-interval="5000" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item testi-item say-us active" data-color="#fb9c9a"
                                data-img="img/testimonial/1.png">
                                <div class="student-group">
                                    <div class="student-about-img">
                                        <img src="<?php echo $this->Html->url('/'); ?>img/services/maria.jpg" alt="">
                                    </div>
                                    <h3>Maria Koshi</h3>
                                    <span>University of Pennsylvania</span>
                                    <p class="say-text">My experience with Homework Guru  has been wonderful. 
                                        After enrolling my child in Homework Guru , I feel she is become very clear with the basic concepts. 
                                        She enjoys solving more of workbooks, tab activities and puzzle cards. Special thanks to the tutor for her endless efforts.</p>
                                    <div class="rating">
                                        <i class="fa fa-star filled"></i>
                                        <i class="fa fa-star filled"></i>
                                        <i class="fa fa-star filled"></i>
                                        <i class="fa fa-star filled"></i>
                                        <i class="fa fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item testi-item say-us" data-color="#fbd39a"
                                data-img="img/testimonial/2.png">
                                <div class="student-group">
                                    <div class="student-about-img">
                                        <img src="<?php echo $this->Html->url('/'); ?>img/services/hannah.jpg" alt="">
                                    </div>
                                    <h3>Hannah Schmitt</h3>
                                    <span>University of Stirling</span>
                                    <p class="say-text">The tutors are qualified and understands the needs of of the assignment and deliver it on time with finest quality. 
                                        They provide genuine service. It is really very helpful especially for a university student where we already have so much work to do, it does our assignment and the quality is very good.</p>
                                    <div class="rating">
                                        <i class="fa fa-star filled"></i>
                                        <i class="fa fa-star filled"></i>
                                        <i class="fa fa-star filled"></i>
                                        <i class="fa fa-star filled"></i>
                                        <i class="fa fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item testi-item say-us" data-color="#9ab0fb"
                                data-img="img/testimonial/3.png">
                                <div class="student-group">
                                    <div class="student-about-img">
                                        <img src="<?php echo $this->Html->url('/'); ?>img/services/alan.jpg" alt="">
                                    </div>
                                    <h3>Alan Banks </h3>
                                    <span>UNSW Sydney</span>
                                    <p class="say-text">Homework Guru is overall a very good Learning Platform. They are very flexible and understanding, and most lecturers are very talented.</p>
                                    <div class="rating">
                                        <i class="fa fa-star filled"></i>
                                        <i class="fa fa-star filled"></i>
                                        <i class="fa fa-star filled"></i>
                                        <i class="fa fa-star filled"></i>
                                        <i class="fa fa-star"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev student-testimonial-prev" type="button"
                            data-bs-target="#myCarousel" data-bs-slide="prev">
                            <i class="fa fa-angle-left" aria-hidden="true"></i>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next student-testimonial-next" type="button"
                            data-bs-target="#myCarousel" data-bs-slide="next">
                            <i class="fa fa-angle-right" aria-hidden="true"></i>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>


        <section class="new-course new-course-three">
            <div class="container">
                <div class="new-course-background">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 d-flex align-items-end">
                            <div class="new-course-img aos " data-aos="fade-up">
                                <img src="<?php echo $this->Html->url('/'); ?>assets/img/stay-turn.png" alt="new course">
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 d-flex align-items-center">
                            <div class="every-new-course aos " data-aos="fade-up">
                                <div class="new-course-text">
                                    <h1>Stay tuned!</h1>
                                    <p class="page-sub-text ">Get the latest articles and business updates that you need
                                        to know, you’ll even get special recommendations weekly.</p>
                                </div>
                                <div class="course-mail">
                                    <form action="#">
                                        <div class="input-group mb-3 subscribe-form">
                                            <input type="text" class="form-control course-text-bg"
                                                placeholder="Enter your mail">
                                            <a href="#" class="btn bg-course-subscribe">
                                                Subscribe
                                            </a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
<script>

    $(document).ready(function() {
        $('#enterSubject1').select2();
        $('#enterSubject2').select2();
        $('#enterSubject3').select2();
        $('#city').select2();
    });

    $(document).ready(function() {
        $('#submitProduct').click(function(e) {            
            var selectedValue = $('#enterSubject2').val(); 
            if (selectedValue) {
                // Decode the URI component
                var decodedValue = decodeURIComponent(selectedValue);
                
                // Check if the decoded value contains spaces
                if (decodedValue.indexOf(' ') !== -1) {
                    // Replace spaces with dashes
                    var formattedValue = decodedValue.replace(/\s+/g, '-');
                } else {
                    // No spaces, use the original decoded value
                    var formattedValue = decodedValue;
                }
            }          
            if (selectedValue === "") {               
                e.preventDefault();
                alert('Please select a product before searching.');
            } else {
                $('#dynamicForm').attr('action', 'users/viewProductListing/' + formattedValue);
                $('#dynamicForm').submit();
            }
        });
        
        
        $(document).ready(function() {

            $('#submitService').click(function(e) {
                e.preventDefault();
        
                var categoryText = $('#categoryId option:selected').text();
                var subCategoryText = $('#subCategory option:selected').text();
        
                if ($('#categoryId').val() == "") {
                    alert('Please select category');
                    return false;
                }
        
                // Convert to slug
                function makeSlug(text) {
                    return text.toLowerCase()
                               .replace(/&/g, 'and')
                               .replace(/\s+/g, '-')
                               .replace(/[^\w\-]+/g, '');
                }
        
                var categorySlug = makeSlug(categoryText);
                var finalUrl = 'users/viewServiceListing/' + categorySlug;
        
                if ($('#subCategory').val() != "") {
                    var subSlug = makeSlug(subCategoryText);
                    finalUrl += '/' + subSlug;
                }
        
                $('#dynamicForm').attr('action', finalUrl);
                $('#dynamicForm').submit();
            });
        
        });
    });


    //Render Subcategory
    $(document).ready(function(){

        $("#categoryId").change(function(){
          var categoryId = $(this).val();
          if (categoryId) {

            jQuery.ajax({
                url: "<?= $this->Html->url('/users/fetchSubCategories/');?>"+categoryId, 
                success: function(result){ 
                  //console.log(result);                   
                  jQuery('#subCategory').html(result);
                }
            });
          
          }
        });

    });

</script>