
<?php echo $this->Html->css('select2.min.css');?>
<?php echo $this->Html->script('select2.min.js');?>
<?php echo  '<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCzgKheZU3K3p1009nu6shlvaO4-qwivSA&libraries=places"></script>'; ?>

<script>
      function initialize() {
        var autocomplete = new google.maps.places.Autocomplete(document.getElementById('job_location'));

        autocomplete.addListener('place_changed', function() {
          var place = autocomplete.getPlace();
        
        });

       
      }
        function initialize1() {
        var autocomplete = new google.maps.places.Autocomplete(document.getElementById('job_location1'));

        autocomplete.addListener('place_changed', function() {
          var place = autocomplete.getPlace();
       
        });

       
      }
    </script>
        <section class=" home-slide home-slide-three d-flex align-items-center">
            <div class="container">
                <div class="row ">
                    <div class="col-md-6 d-flex align-items-center">
                        <div class="section-banner-three aos aos-init aos-animate" data-aos="fade-up">
                            <div class="hometwo-slide-text ">
                                <h1>All Grades-All Subjects <br>Any Topic</h1>
                                <p> Choose from 10,000 Tutors, Trainers, Mentors and Academic Experts</p>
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
                            
                            /* Extra small devices (phones, 600px and down) */
@media only screen and (max-width: 600px) {
    
    #leadmain{
        display: none;
    }
}

/* Small devices (portrait tablets and large phones, 600px and up) */
/* Medium devices (landscape tablets, 768px and up) */
@media only screen and (min-width: 768px) {
    
    #leadmain{
        display: none;
    }
}

@media only screen and (max-width: 768px) {
    #leadmain{
        display: none;
    }

    #leadtwo{
        display: block;
    }
    
}

/* Large devices (laptops/desktops, 992px and up) */
@media only screen and (min-width: 992px) {

    #leadmain{
        display: block;
    }

    #leadtwo{
        display: none;
    }
}

/* Extra large devices (large laptops and desktops, 1200px and up) */
@media only screen and (min-width: 1200px) {

    #leadmain{
        display: block;
    }

    #leadtwo{
        display: none;
    }
}
													</style>

                            <div id="leadmain" class="card-body">
                                <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified">
                                    <!--<li class="nav-item"><a class="nav-link active" href="#solid-rounded-justified-tab1"-->
                                    <!--        data-bs-toggle="tab">Ask a Question</a></li>-->
                                    <!--<li class="nav-item"><a class="nav-link" href="#solid-rounded-justified-tab2"-->
                                    <!--        data-bs-toggle="tab">Find a Tutor</a></li>-->
                                    <li class="nav-item"><a class="nav-link active"
                                            data-bs-toggle="tab" style="background-color:#FFB54A;">REQUEST A CALLBACK</a></li>
                                </ul>
                            <?php echo $this->Session->flash(); ?>   
                                     <div class="tab-content">
                                    <div class="tab-pane show active" id="solid-rounded-justified-tab1">
                                        <form 
                                            enctype="multipart/form-data" id="User/indexForm" method="post"
                                            accept-charset="utf-8">
                                            <div style="display:none;"><input type="hidden" name="_method" value="POST">
                                            </div>
                                            <div class="row">
                                                <div class="col-xl-6">
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                            <input name="data[Lead][fname]" id="fname"
                                                                placeholder="First Name" class="form-control" value=""
                                                                type="text" required>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                             <?php echo $this->Form->select('Lead.country', $country_array, array(
    'empty' => 'Select Country', 
    'class' => 'form-control',
    'onchange'=>'getCity(this.value)'
    )
); ?>
                                                            

                                                           
                                                            <!-- <input name="data[Subject][date]" id="date"
                                                                placeholder="Deadline" class="form-control" value=""
                                                                date-format="yyyy-mm-dd"
                                                                onfocus="(this.type=&#39;date&#39;)" type="text"> -->

                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                            <?php echo $this->Form->select('Lead.city_pro_id', $city_pro_array, array(
    'empty' => 'Select City/Province', 
    'required' =>true,
    'id' => 'cityprovincedata',
    'class' => 'form-control')
); ?>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                            <input name="data[Lead][email]" id="email"
                                                                placeholder="Email Address" class="form-control" value=""
                                                                type="email" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                            <?php echo $this->Form->select('Lead.subject', $subjectAndStream1, array(
    'empty' => 'Subject or Stream', 
	'id'=>'enterSubject1',
    'class' => 'form-control')
); ?>
                                                        </div>
                                                    </div>
                                                   
                                                </div>
                                                <div class="col-xl-6">
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                            <input name="data[Lead][lname]" class="form-control"
                                                                placeholder="Last Name" value="" type="text"
                                                                id="lname">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                              <?php echo $this->Form->select('Lead.city', $city_array, array(
    'empty' => 'Select City', 
    'id' => 'citydata',
    'class' => 'form-control',
    'onchange'=>'getCityProvince(this.value)'
    )
); ?>
                                                        </div>
                                                    </div>
                                                     <!--<div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                              <?php echo $this->Form->text('Lead.location',array(
    'required' =>true,
    'id' => 'job_location',
    'class' => 'form-control',
    'placeholder' => 'Enter Location',
    'onKeyUp' =>'initialize()'
    )
); ?>
                                                        </div>
                                                    </div>-->
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                            <input name="data[Lead][mobile]" class="form-control"
                                                                placeholder="Phone Number" type="text"
                                                                id="mobile" maxlength="10" minlength="10" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <div class="col-xl-12 p-1">
                                                            <?php echo $this->Form->select('Lead.grade', $grades, array(
    'empty' => 'Select Grade', 
    'class' => 'form-control')
); ?>
															
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-12 p-1">
 <textarea rows="4" cols="5" class="form-control"
                                                                placeholder="Description" name="data[Lead][description]"></textarea>
                                                 <?php /*echo $this->Form->select('Lead.services', $typesOfHelp, array(
    'empty' => 'Select Service', 
    'class' => 'form-control')
); */?>
                                            </div>
                                            <div class="col-xl-12 p-1">

                                                <button class="btn btn-secondary btn-lg btn-block p1" id="submit"
                                                    onclick="return validateUplodForm();" type="submit">SUBMIT</button>
                                            </div>
                                        </form>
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

                                </div>
                            </div>
                            
                            <div id="leadtwo" class="card-body">
    <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified">
        <!--<li class="nav-item"><a class="nav-link active" href="#solid-rounded-justified-tab1"-->
        <!--        data-bs-toggle="tab">Ask a Question</a></li>-->
        <!--<li class="nav-item"><a class="nav-link" href="#solid-rounded-justified-tab2"-->
        <!--        data-bs-toggle="tab">Find a Tutor</a></li>-->
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab">REQUEST A CALLBACK</a></li>
    </ul>
    <?php echo $this->Session->flash(); ?>
    <div class="tab-content">
        <div class="tab-pane show active" id="solid-rounded-justified-tab1">
            <form enctype="multipart/form-data" id="User/indexForm" method="post" accept-charset="utf-8">
                <div style="display:none;"><input type="hidden" name="_method" value="POST">
                </div>
                <div class="row">
                    <div class="col-xl-6">
                        <div class="form-group row">
                            <div class="col-xl-12 p-1">
                                <input name="data[Lead][fname]" id="fname" placeholder="First Name" class="form-control"
                                    value="" type="text" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-xl-12 p-1">
                                <input name="data[Lead][lname]" class="form-control" placeholder="Last Name" value=""
                                    type="text" id="lname">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-xl-12 p-1">
                                <?php echo $this->Form->select('Lead.country', $country_array, array(
'empty' => 'Select Country', 
'class' => 'form-control',
'onchange'=>'getCitymob(this.value)'
)
); ?>



                                <!-- <input name="data[Subject][date]" id="date"
                                    placeholder="Deadline" class="form-control" value=""
                                    date-format="yyyy-mm-dd"
                                    onfocus="(this.type=&#39;date&#39;)" type="text"> -->

                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-xl-12 p-1">
                                <?php echo $this->Form->select('Lead.city', $city_array, array(
'empty' => 'Select City', 
'id' => 'citydata1',
'class' => 'form-control',
'onchange'=>'getCityProvincemob(this.value)')); ?>
                            </div>
                        </div>
                <div class="form-group row">
                            <div class="col-xl-12 p-1">
                               <?php echo $this->Form->select('Lead.city_pro_id', $city_pro_array, array(
    'empty' => 'Select City/Province', 
    'required' =>true,
    'id' => 'cityprovincedata1',
    'class' => 'form-control')
); ?>
                            </div>
                        </div>
                                 
                       <!--<div class="form-group row">
                            <div class="col-xl-12 p-1">
                                <?php echo $this->Form->text('Lead.location',array(
    'required' =>true,
    'id' => 'job_location1',
    'class' => 'form-control',
    'placeholder' => 'Enter Location',
    'onKeyUp' =>'initialize1()'
    )
); ?>
                            </div>
                        </div>-->    

                    </div>
                    <div class="col-xl-6">
                        <div class="form-group row">
                            <div class="col-xl-12 p-1">
                                <input name="data[Lead][email]" id="email" placeholder="Email Address"
                                    class="form-control" value="" type="email" required>
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <div class="col-xl-12 p-1">
                                <input name="data[Lead][mobile]" class="form-control" placeholder="Phone Number"
                                    type="text" id="mobile" maxlength="10" minlength="10" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-xl-12 p-1">
                                <?php echo $this->Form->select('Lead.subject', $subjectAndStream1, array(
'empty' => 'Subject or Stream', 
'id'=>'enterSubject2',
'class' => 'form-control')
); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-xl-12 p-1">
                                <?php echo $this->Form->select('Lead.grade', $grades, array(
'empty' => 'Select Grade', 
'class' => 'form-control')
); ?>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-12 p-1">
  <textarea rows="4" cols="5" class="form-control"
                                                                placeholder="Description" name="data[Lead][description]"></textarea>
                    <?php /*echo $this->Form->select('Lead.services', $typesOfHelp, array(
'empty' => 'Select Service', 
'class' => 'form-control')
); */ ?>
                </div>
                <div class="col-xl-12 p-1">

                    <button class="btn btn-secondary btn-lg btn-block p1" id="submit"
                        onclick="return validateUplodForm();" type="submit">SUBMIT</button>
                </div>
            </form>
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
                            <a href="search.html">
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
                            <a href="search.html">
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
                            <a href="search.html">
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
                            <a href="search.html">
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
                            <a href="search.html">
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
                            <a href="search.html">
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
                            <a href="search.html">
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
                            <a href="search.html">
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
                            <a href="search.html">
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
                            <a href="search.html">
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
                            <a href="search.html">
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
                <!--    <a href="search.html" class="btn bg-explore">Show All Categories</a>-->
                <!--</div>-->
            </div>
        </section>

        <style>
            .serv {
                padding: 10px;
            }
        </style>

     

      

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
<script>
function getCity(aid){
if(aid!=''){
	 $.ajax({ type: 'POST',
	    //dataType: "json",
	 url: "<?= $this->Html->url('/tutors/getCity/');?>"+aid, 
	// data: formData, 
	 success: function(data,textStatus,xhr)
	 { 
	
		$("#citydata").html(data);
		
	 	
	 },
	  error: function(xhr,textStatus,error)
	  { 
	  alert(textStatus);
	   } 
	});	
}
}

function getCitymob(aid){
if(aid!=''){
	 $.ajax({ type: 'POST',
	    //dataType: "json",
	 url: "<?= $this->Html->url('/tutors/getCity/');?>"+aid, 
	// data: formData, 
	 success: function(data,textStatus,xhr)
	 { 
	
		$("#citydata1").html(data);
		
	 	
	 },
	  error: function(xhr,textStatus,error)
	  { 
	  alert(textStatus);
	   } 
	});	
}
}
function getCityProvince(aid){
if(aid!=''){
	 $.ajax({ type: 'POST',
	    //dataType: "json",
	 url: "<?= $this->Html->url('/users/getCityProvince/');?>"+aid, 
	// data: formData, 
	 success: function(data,textStatus,xhr)
	 { 
	
		$("#cityprovincedata").html(data);
		
	 	
	 },
	  error: function(xhr,textStatus,error)
	  { 
	  alert(textStatus);
	   } 
	});	
}
}
function getCityProvincemob(aid){
if(aid!=''){
	 $.ajax({ type: 'POST',
	    //dataType: "json",
	 url: "<?= $this->Html->url('/users/getCityProvince/');?>"+aid, 
	// data: formData, 
	 success: function(data,textStatus,xhr)
	 { 
	
		$("#cityprovincedata1").html(data);
		
	 	
	 },
	  error: function(xhr,textStatus,error)
	  { 
	  alert(textStatus);
	   } 
	});	
}
}
</script>



		<script>
$(document).ready(function() {
    $('#enterSubject1').select2();
     $('#enterSubject2').select2();
  
});
</script>