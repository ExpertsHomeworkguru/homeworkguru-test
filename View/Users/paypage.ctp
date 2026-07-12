
<?php echo $this->Html->css('select2.min.css');?>
<?php echo $this->Html->script('select2.min.js');?>
<style>

</style>
        <section class=" home-slide home-slide-three d-flex align-items-center">
            <div class="container">
                <div class="row ">
                    <div class="col-md-6 d-flex align-items-center">
                        <div class="section-banner-three aos aos-init aos-animate" data-aos="fade-up">
                            <div class="hometwo-slide-text ">
                                <h1>All Grades All Subjects <br>Any Topic</h1>
                                <p>Choose from 10,000+ Academic Experts</p>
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

                            <div class="card-body">
                                <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified">
                                    <li class="nav-item"><a class="nav-link active" href="#solid-rounded-justified-tab1"
                                            data-bs-toggle="tab">Ask a Question</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#solid-rounded-justified-tab2"
                                            data-bs-toggle="tab">Find a Tutor</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#solid-rounded-justified-tab3"
                                            data-bs-toggle="tab">Editing Services</a></li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane show active" id="solid-rounded-justified-tab1">
  <?php   echo $this->form->create('User', array('action' => '/index','enctype'=>"multipart/form-data"));?>
                                            <div class="row">
                                                <div class="col-xl-6">
                                                    <!-- <div class="form-group row">
														<div class="col-xl-12 p-1">
															<select class="form-control select2 " name="customer"
																id="customer">
																<option>Option 1</option>
																<option>Option 2</option>
																<option>Option 3</option>

															</select>
														</div>
													</div> -->
													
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

                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                          
																
			 <?php echo $this->Form->select('Subject.topics', $subjectAndStream1, array(
    'empty' => 'Subject or Stream', 
	'id'=>'enterSubject1',
    'class' => 'form-control')
); ?>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                            <?php echo $this->Form->select('Subject.grade', $grades, array(
    'empty' => 'Select Grade', 
    'class' => 'form-control')
); ?>
																  
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="row">
                                                            <div class="col-md-6 p-1">
                                                                <div class="form-group">
                                                                  <?php   echo $this->form->text('Subject.date',array('id'=>'date', 'placeholder'=>'Deadline','class'=>'form-control','value'=>'', 'date-format'=>'yyyy-mm-dd','onfocus'=>"(this.type='date')"));?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 p-1">
                                                                <div class="form-group">
                                                                 <select id="Hours" class="form-control" name="data[Subject][time]">
                  <option value="" selected="selected">Time</option>
                  <option value="0 am">0 am</option>
                  <option value="1 am">1 am</option>
                  <option value="2 am">2 am</option>
                  <option value="3 am">3 am</option>
                  <option value="4 am">4 am</option>
                  <option value="5 am">5 am</option>
                  <option value="6 am">6 am</option>
                  <option value="7 am">7 am</option>
                  <option value="8 am">8 am</option>
                  <option value="9 am">9 am</option>
                  <option value="10 am">10 am</option>
                  <option value="11 am">11 am</option>
                  <option value="12 pm">12 pm</option>
                  <option value="1 pm">1 pm</option>
                  <option value="2 pm">2 pm</option>
                  <option value="3 pm">3 pm</option>
                  <option value="4 pm">4 pm</option>
                  <option value="5 pm">5 pm</option>
                  <option value="6 pm">6 pm</option>
                  <option value="7 pm">7 pm</option>
                  <option value="8 pm">8 pm</option>
                  <option value="9 pm">9 pm</option>
                  <option value="10 pm">10 pm</option>
                  <option value="11 pm">11 pm</option>
                </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <div class="col-xl-12">
                                                            <input style="padding: 16px 16px;" class="form-control"
                                                                type="file" name="data[Subject][file][]">
																 
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="col-xl-6">
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                         <?php   echo $this->form->text('Subject.title',array('class'=>'form-control','placeholder'=>'Title', 'value'=>''));?>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                            <textarea rows="6" cols="5" class="form-control"
                                                                placeholder="Details" name="data[Subject][details]"></textarea>
																 
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-12 p-1">
                                               
													 <?php   echo $this->form->button('Get Answer',array('class'=>'btn btn-secondary btn-lg btn-block p1','id'=>'submit',
				 'onclick'=>'return validateUplodForm();'));?>
                                            </div>
                                       <?php   echo $this->form->end();?>

                                    </div>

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

                                    <div class="tab-pane" id="solid-rounded-justified-tab2">

                               <?php  $user_id 	='';
	   		  $url=''; 
	   	if($this->session->read('user_id')){ 
			$user_id=	$this->session->read('user_id');
      //$url='getPackeg';
      $url='index';
      $controller = "Tutors";
		}else{
      $controller = "Users";
			$url='index';
    } 
    $url='tutor';
    $controller = "Tutors";
	   
	    echo $this->form->create(null, array('url' => array('controller' => $controller, 'action' => $url),'enctype'=>"multipart/form-data"));?>
                                        <!-- <div class="card-body how"> -->
                                            <form action="#">
                                                <div class="row">
                                                    <div class="col-xl-12">
                                                        <div class="form-group row">
                                                            <div class="col-xl-12 p-1">
                                                                 
			  <?php echo $this->Form->select('Subject.subject', $subjectAndStream, array(
    'empty' => 'Subject or Stream',
    	'id'=>'enterSubject2',
    'class' => 'form-control')
); ?>
         		 <?php   echo $this->form->hidden('Subject.formtype',array('class'=>'inptbx iconbx fl','value'=>'p'));?>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <div class="col-xl-12 p-1">
<?php echo $this->Form->select('Subject.grades', $grades, array(
    'empty' => 'Select Grade', 
    'class' => 'form-control')
); ?>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <!-- <div class="col-xl-6">
														<div class="form-group row">
															<div class="col-xl-12 p-1">
																<input type="text" class="form-control">
															</div>
														</div>
														<div class="form-group row">
															<div class="col-xl-12 p-1">
																<textarea rows="6" cols="5" class="form-control"
																	placeholder="Details"></textarea>
															</div>
														</div>
													</div> -->
                                                </div>
                                                <div class="col-xl-12 p-1">
                                                    
														 <?php   echo $this->form->button('Connect',array('class'=>'btn btn-secondary btn-lg btn-block','id'=>'submitConnect','onclick'=>'return validateConnect();'));?>
                                                </div>
                                           <?php   echo $this->form->end(); ?>
                                        <!-- </div> -->


                                    </div>
                                    <div class="tab-pane" id="solid-rounded-justified-tab3">
      <!-- <div class="card-body how"> -->
                                        <?php   echo $this->form->create('Services', array('action' => '/index','enctype'=>"multipart/form-data"));?>
                                            <div class="row">
                                                <div class="col-xl-6">
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                         	
<?php echo $this->Form->select('Thesis.topics', $subjectAndStream2, array('empty' => 'Subject or Stream','class' => 'form-control',	'id'=>'enterSubject3')); ?>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                           
  <?php echo $this->Form->select('Thesis.grade', $grades, array(
    'empty' => 'Select Grade', 
    'class' => 'form-control')
); ?>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                            <?php
              $plagiarism = array(1=>"Less 10%",2=>"10% - 25%",3=>"Not Applicable");
	 				  echo $this->Form->select('Thesis.Plagiarism', $plagiarism, array(
    'empty' => 'Plagiarism %', 
    'class' => 'form-control')
); ?>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <div class="col-xl-12">
                                                            <input style="padding: 16px 16px;" class="form-control"
                                                                type="file" name="data[Thesis][file][]">
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="col-xl-6">
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                           <?php   echo $this->form->text('Thesis.title',array('class'=>'form-control','placeholder'=>'Title', 'value'=>''));?>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                           
							  <?php echo $this->Form->select('Thesis.TypesOfHelp', $typesOfHelp, array(
    'empty' => 'Select Service', 
    'class' => 'form-control')
); ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12">
                                                        <div class="row">
                                                            <div class="col-md-6 p-1">
                                                                <div class="form-group">
                                                              <?php echo $this->form->text('Thesis.date',array('id'=>'date', 'placeholder'=>'Deadline','class'=>'form-control','value'=>'', 'date-format'=>'yyyy-mm-dd','onfocus'=>"(this.type='date')"));    	?>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 p-1">
                                                                <div class="form-group">
                                                                     <select id="Hours" class="form-control" name="data[Thesis][time]">
                  <option value="" selected="selected">Time</option>
                  <option value="0">0 am</option>
                  <option value="1">1 am</option>
                  <option value="2">2 am</option>
                  <option value="3">3 am</option>
                  <option value="4">4 am</option>
                  <option value="5">5 am</option>
                  <option value="6">6 am</option>
                  <option value="7">7 am</option>
                  <option value="8">8 am</option>
                  <option value="9">9 am</option>
                  <option value="10">10 am</option>
                  <option value="11">11 am</option>
                  <option value="12">12 pm</option>
                  <option value="13">1 pm</option>
                  <option value="14">2 pm</option>
                  <option value="15">3 pm</option>
                  <option value="16">4 pm</option>
                  <option value="17">5 pm</option>
                  <option value="18">6 pm</option>
                  <option value="19">7 pm</option>
                  <option value="20">8 pm</option>
                  <option value="21">9 pm</option>
                  <option value="22">10 pm</option>
                  <option value="23">11 pm</option>
                </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                          
																 <?php   echo $this->form->button('Get Help',array('class'=>'btn btn-secondary btn-lg btn-block p1','id'=>'submit'
		,'onclick'=>'return validateHelp();'));?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        <?php   echo $this->form->end();?>
                                        <!-- </div> -->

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
                                        <img src="<?php echo $this->Html->url('/'); ?>img/icons/Data Analytics.png" alt="" style="height:81px;width:81px;">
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
                    <h2>Best Editing Services</h2>
                    <p class="sub-title">Experts and Services that help you with your Research Paper, Essay, Thesis and
Dissertations.</p>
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
                                        <h3 class="title" style="text-align:center;"><a href="#">Editing</a></h3>
                                        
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
                                        <h3 class="title" style="text-align:center;"><a href="#">Formatting </a></h3>
                                       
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
                                        <h3 class="title" style="text-align:center;"><a href="#">Translations </a></h3>
                                      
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
                                        <h3 class="title" style="text-align:center;"><a href="#">Statistical Analysis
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
                                        <h3 class="title" style="text-align:center;"><a href="#">Publication Support</a></h3>
                                       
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
                                        <h3 class="title" style="text-align:center;"><a href="#" >Illustrations</a>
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


      <!--css-->

        <style>
            .pricing-box {
                /* -webkit-box-shadow: 0px 5px 30px -10px rgba(0, 0, 0, 0.1);
          box-shadow: 0px 5px 30px -10px rgba(0, 0, 0, 0.1); */
                padding: 35px 50px;
                border-radius: 20px;
                position: relative;
                margin: 20px;
                border: 2px solid black;
                transition: transform 0.3s ease;
                background-color: white;
            }

            .pricing-box:hover {
                /* Your styles for .pricing-box when hovered */
                transform: scale(1.02);
                /* Scale the div up by 10% */
                /* You can add more styles like changing text color, adding shadows, etc. */
            }

            

            .pricing-box .plan {
                font-size: 34px;
            }

            .pricing-badge {
                position: absolute;
                top: 0;
                z-index: 999;
                right: 0;
                width: 100%;
                display: block;
                font-size: 15px;
                padding: 0;
                overflow: hidden;
                height: 100px;
            }

            .pricing-badge .badge {
                float: right;
                -webkit-transform: rotate(45deg);
                transform: rotate(45deg);
                right: -67px;
                top: 17px;
                position: relative;
                text-align: center;
                width: 200px;
                font-size: 13px;
                margin: 0;
                padding: 7px 10px;
                font-weight: 500;
                color: #ffffff;
                background: #fb7179;
            }

            .mb-2,
            .my-2 {
                margin-bottom: .5rem !important;
            }

            p {
                line-height: 1.7;
            }

            .plan-name {
                font-size: 35px;
            }

            .plan-banefits {
                font-size: 20px;
                font-weight: 500;
            }
            /* Custom styles for the carousel controls */
    .carousel-control-prev, .carousel-control-next {
      background-color: white; /* White background */
      border: none; /* Remove border */
      border-radius: 50%; /* Make it a circle */
      width: 40px; /* Adjust the size as needed */
      height: 40px; /* Adjust the size as needed */
      line-height: 40px; /* Center the icon vertically */
      color: black; /* Black icon color */
      border-radius: 25px;
      position: absolute; /* Position the buttons absolutely */
      top: 50%; /* Center vertically */
      transform: translateY(-50%); /* Center vertically */
    }

    /* Custom styles for the carousel control icons */
    .carousel-control-prev-icon, .carousel-control-next-icon {
      background-color: black; /* Black background for the icon */
      color: white; /* White icon color */
      border-radius: 25px;
    }
        </style>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
            integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
            crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!--css-->
        <section class="section testimonial-two" id="pricing">
            <div class="container">
                <div class="section-header h-three text-center aos aos-init" data-aos="fade-up">
                    <h2>Best Pricing Package</h2>
                </div>
                <div class="row pt-4"></div>
                <div class="move-student">
                    <ul class="student-item">
                        <li class="student-list">
                            <div class="student-list" data-toggle="tab">
                                <img src="./Online Tutoring, Homework Help, Exam Preparations _ Homework Guru_files/user.jpg"
                                    alt="">
                            </div>
                        </li>
                        <li class="student-list">
                            <div class="student-list" data-toggle="tab">
                                <img src="./Online Tutoring, Homework Help, Exam Preparations _ Homework Guru_files/user1.jpg"
                                    alt="">
                            </div>
                        </li>
                        <li class="student-list">
                            <div class="student-list" data-toggle="tab">
                                <img src="./Online Tutoring, Homework Help, Exam Preparations _ Homework Guru_files/user2.jpg"
                                    alt="">
                            </div>
                        </li>
                        <li class="student-list">
                            <div class="student-list" data-toggle="tab">
                                <img src="./Online Tutoring, Homework Help, Exam Preparations _ Homework Guru_files/user3.jpg"
                                    alt="">
                            </div>
                        </li>
                        <li class="student-list">
                            <div class="student-list" data-toggle="tab">
                                <img src="./Online Tutoring, Homework Help, Exam Preparations _ Homework Guru_files/user4.jpg"
                                    alt="">
                            </div>
                        </li>
                        <li class="student-list">
                            <div class="student-list" data-toggle="tab">
                                <img src="./Online Tutoring, Homework Help, Exam Preparations _ Homework Guru_files/user5.jpg"
                                    alt="">
                            </div>
                        </li>
                    </ul>
                </div>
        <div id="carouselExampleInterval" class="carousel slide" >
            <div class="carousel-inner">
              <div class="carousel-item active" >
                <div class="col-lg-4 mx-auto">
                    <div class="pricing-box mt-4">
                        <i class="mdi mdi-account h1"></i>
                        <h4 class="plan-name text-primary" style="text-align:center;">Basic</h4>

                        <div class="mt-2 pt-2">
                            <p class="mb-2 plan-banefits">Benefits</p>

                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Basic Profile</p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Disabled Direct Chat</p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Hidden Phone Number and Email Address</p>

                        
                        </div>

                        <!-- <p class="mt-4 pt-2 text-muted">
                            <a href=""><i class="fa-solid fa-dollar-sign"></i></a>
                            <a href=""><i class="fa-solid fa-indian-rupee-sign"></i></i></a>
                        </p> -->

                        <form class="mt-4 pt-2 text-muted" action="">
                            <select class="form-select" aria-label="Default select example">
                                <option selected>Switch Currency</option>
                                <option value="1">₹ Indian Rupee</option>
                                <option value="2">$ US Dollar</option>
                                <option value="3">$ Canadian Dollar</option>
                                <option value="3">د.إ UAE Dirham</option>
                            </select>
                        </form>

                        <div class="pricing-plan mt-4 pt-2">
                            <h4 class="text-muted"><s> $0.00</s> <span class="plan pl-3 text-dark">Free</span>
                            </h4>
                            <p class="text-muted mb-0">Always</p>
                        </div>


                        <div class="mt-4 pt-3">
                            <a href="" class="btn btn-primary btn-lg btn-rounded">Purchase Now</a>
                        </div>
                    </div>
                </div>
              </div>
              <div class="carousel-item" >
                <div class="col-lg-4 mx-auto">
                    <div class="pricing-box mt-4">
                        <!-- <div class="pricing-badge">
                            <span class="badge">Featured</span>
                        </div> -->

                        <i class="mdi mdi-account-multiple h1 text-primary"></i>
                        <h4 class="plan-name text-primary" style="text-align:center;">Silver</h4>


                        <div class="mt-2 pt-2">
                            <p class="mb-2 plan-banefits">Benefits</p>

                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Basic Profile</p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Disabled Direct Chat</p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Hidden Phone Number and Email Address</p>

                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Premium Tick Icon</p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Receive Direct Messages From Students</p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Bid and Answer Unlimited Questions without paying any commission
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Unlimited Online Tutoring Leads With Direct Contact Detail of the student
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Direct Leads From Homework Guru Editing Service
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Apply to unlimited Jobs
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Direct Access to Leads From Homework Guru Leads With Phone Number and Email
                                Address
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Top Placement in the search result
                            </p>

                            <p class="mb-2"><i class="fa-solid fa-xmark" style="color: #dc3545;"></i>
                                Direct Leads From Homework Guru Editing Service
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-xmark" style="color: #dc3545;"></i>
                                Profile Insights and Creation by Expert
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-xmark" style="color: #dc3545;"></i>
                                1 Tutor Resume , Linkedin Profile Makeover
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-xmark" style="color: #dc3545;"></i>
                                Monthly Newsletter
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-xmark" style="color: #dc3545;"></i>
                                Monthly Kindle Book Mention
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-xmark" style="color: #dc3545;"></i>
                                Youtube Interview
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-xmark" style="color: #dc3545;"></i>
                                Free Webinar Access
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-xmark" style="color: #dc3545;"></i>
                                Facebook | Insta | Twitter | Linkedin marketing on Homework Guru official
                                page
                            </p>

                        </div>

                        <!-- <p class="mt-4 pt-2 text-muted">Semper urna veal tempus pharetra elit habisse platea
                            dictumst.
                        </p> -->

                        <form class="mt-4 pt-2 text-muted" action="">
                            <select class="form-select" aria-label="Default select example">
                                <option selected>Switch Currency</option>
                                <option value="1">₹ Indian Rupee</option>
                                <option value="2">$ US Dollar</option>
                                <option value="3">$ Canadian Dollar</option>
                                <option value="3">د.إ UAE Dirham</option>
                            </select>
                        </form>

                        <div class="pricing-plan mt-4 pt-2">
                            <h4 class="text-muted"><s> $19.99</s> <span class="plan pl-3 text-dark">$15.00 </span>
                            </h4>
                            <p class="text-muted mb-0">Per Year</p>
                        </div>

                        <div class="mt-4 pt-3">
                            <a href="" class="btn btn-primary btn-lg btn-rounded">Purchase Now</a>
                        </div>
                    </div>
                </div>
              </div>
              <div class="carousel-item">
                <div class="col-lg-4 mx-auto">
                    <div class="pricing-box mt-4">

                        <div class="pricing-badge">
                            <span class="badge">Featured</span>
                        </div>

                        <i class="mdi mdi-account-multiple-plus h1"></i>
                        <h4 class="plan-name text-primary" style="text-align:center;">Gold</h4>


                        <div class="mt-2 pt-2">
                            <p class="mb-2 plan-banefits">Benefits</p>

                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Basic Profile</p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Disabled Direct Chat</p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Hidden Phone Number and Email Address</p>

                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Premium Tick Icon</p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Receive Direct Messages From Students</p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Bid and Answer Unlimited Questions without paying any commission
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Unlimited Online Tutoring Leads With Direct Contact Detail of the student
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Direct Leads From Homework Guru Editing Service
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Apply to unlimited Jobs
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Direct Access to Leads From Homework Guru Leads With Phone Number and Email
                                Address
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Top Placement in the search result
                            </p>

                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Direct Leads From Homework Guru Editing Service
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Profile Insights and Creation by Expert
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                1 Tutor Resume , Linkedin Profile Makeover
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Monthly Newsletter
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Monthly Kindle Book Mention
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Youtube Interview
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Free Webinar Access
                            </p>
                            <p class="mb-2"><i class="fa-solid fa-check" style="color: #198754;"></i>
                                Facebook | Insta | Twitter | Linkedin marketing on Homework Guru official
                                page
                            </p>


                        </div>

                        <!-- <p class="mt-4 pt-2 text-muted">Semper urna veal tempus pharetra elit habisse platea
                            dictumst.
                        </p> -->

                        <form class="mt-4 pt-2 text-muted" action="">
                            <select class="form-select" aria-label="Default select example">
                                <option selected>Switch Currency</option>
                                <option value="1">₹ Indian Rupee</option>
                                <option value="2">$ US Dollar</option>
                                <option value="3">$ Canadian Dollar</option>
                                <option value="3">د.إ UAE Dirham</option>
                            </select>
                        </form>

                        <div class="pricing-plan mt-4 pt-2">
                            <h4 class="text-muted"><s> $39.99</s> <span class="plan pl-3 text-dark">$25.00 </span>
                            </h4>
                            <p class="text-muted mb-0">Per Year</p>
                        </div>

                        <div class="mt-4 pt-3">
                            <a href="" class="btn btn-primary btn-lg btn-rounded">Purchase Now</a>
                        </div>
                    </div>
                </div>
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </section>
        </div>
    </div>

        <!--Pricing Table-->
<!--<div id="carouselExample" class="carousel slide">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="..." class="d-block w-100" alt="hello">
    </div>
    <div class="carousel-item">
      <img src="..." class="d-block w-100" alt="hiii">
    </div>
    <div class="carousel-item">
      <img src="..." class="d-block w-100" alt="hlwwwww">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>-->

        <!--Pricing Table-->


        <!-- CSS -->

        <style>
            .paypage {
                background-color: #e6ebf4
            }

            .paypage .card {
                border: none;
                border-radius: 8px;
                box-shadow: 5px 6px 6px 2px #e9ecef
            }

            .paypage .heading {
                font-size: 23px;
                font-weight: 00
            }

            .paypage .text {
                font-size: 16px;
                font-weight: 500;
                color: #b1b6bd
            }

            .paypage .pricing {
                border: 2px solid #304FFE;
                background-color: #f2f5ff
            }

            .paypage .business {
                font-size: 20px;
                font-weight: 500
            }

            .paypage .plan {
                color: #aba4a4
            }

            .paypage .dollar {
                font-size: 16px;
                color: #6b6b6f
            }

            .paypage .amount {
                font-size: 35px;
                font-weight: 500
            }

            .paypage .year {
                font-size: 15px;
                color: #6b6b6f;
                margin-top: 8px
            }

            .paypage .detail {
                font-size: 22px;
                font-weight: 500
            }

            .paypage .cvv {
                height: 44px;
                width: 73px;
                border: 2px solid #eee
            }

            .paypage .cvv:focus {
                box-shadow: none;
                border: 2px solid #304FFE
            }

            .paypage .email-text {
                height: 55px;
                border: 2px solid #eee
            }

            .paypage .email-text:focus {
                box-shadow: none;
                border: 2px solid #304FFE
            }

            .paypage .payment-button {
                height: 70px;
                font-size: 20px
            }

            .paypage .ml-4 {
                margin-left: 10px;
            }
        </style>

        <!-- CSS -->

        <!-- pay page -->

        <section class="section paypage">
            <div class="container mt-5 mb-5 d-flex justify-content-center">
                <div class="card mt-5 p-5">
                    <div>
                        <h4 class="heading">Subscription Checkout</h4>
                        <p class="text">Please make the payment to start enjoying all the features of our premium plan
                            as
                            soon as possible</p>
                    </div>
                    <div class="pricing p-3 rounded mt-4 d-flex justify-content-between">
                        <div class="images d-flex flex-row align-items-center"> 
                            <!-- <img src="https://i.imgur.com/S17BrTx.png" class="rounded" width="60"> -->
                            <div class="d-flex flex-column ml-4"> <span class="business">Gold</span> <span
                                    class="plan">CHANGE PLAN</span> </div>
                        </div> <!--pricing table-->
                        <div class="d-flex flex-row align-items-center"> <sup class="dollar font-weight-bold">$</sup>
                            <span class="amount ml-1 mr-1">25</span> <span class="year font-weight-bold">/
                                year</span>
                        </div> <!-- /pricing table-->
                    </div>

                    <!-- <div class="row mt-3">
                        <div class="col-lg-6 m-2">
                            <button class="btn btn-primary btn-block payment-button">Proceed to payment <i
                                    class="fa fa-long-arrow-right"></i></button>
                        </div>
                        <div class="col-lg-6 m-2">
                            <button class="btn btn-primary btn-block payment-button">Proceed to payment <i
                                    class="fa fa-long-arrow-right"></i></button>
                        </div>
                    </div> -->

                    <div class="mt-3">
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary btn-lg" type="button">Pay With RazorPay <i
                                class="fa fa-long-arrow-right"></i></button>
                            <button class="btn btn-primary btn-lg" type="button">Pay With PayPal <i
                                class="fa fa-long-arrow-right"></i></button>
                          </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- pay page -->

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
});
</script>