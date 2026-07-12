<?php 
	$term = $this->request->params['pass'][0];
		$termsArray = explode("-",$term);
		//echo "<pre>";print_r($termsArray);
		
		$type=$termsArray[2];
		$topic=$termsArray[3];
		if($termsArray[4]=='grade'){
		$grade_id=$termsArray[5];	
		}
		else{
		$grade_id=$termsArray[6];
		}
		
    $subjectDetail = $this->Session->read('Subject'); 
    $subject = $subjectDetail['subject'];
    $grade = $subjectDetail['grades'];
    $gradeText = "grade";
    if($grade > 12){
        $grade = $grades[$grade];
        $gradeText = "course-degree";
    }
    $tutorurl = "tutor-subject-".$subject."-".$gradeText."-".$grade; 

    $tutorGrade = $tutor['Tutorgrade'];
    $tutorsubject = $tutor['Tutorsubject'];
    $tutor = $tutor['Tutor'];

    $tgrades = array();
    foreach($tutorGrade as $tgrade){
        $tgrades[] = $grades[$tgrade["gradeId"]];
    }
    $tgrades = array_unique($tgrades);
    $tgrades = implode(", ",$tgrades);
    $tsubjects = array();

    foreach($tutorsubject as $tsubject){
        $tsubjects[] = $tsubject["subject"];
    }
    $tsubjects = array_unique($tsubjects);
    $tsubjects = implode(", ",$tsubjects);

    $tutorId = $tutor['id'];
    $tutorName = $tutor['name'];
    $email = $tutor['email'];
    $mobile = $tutor['phone'];
    $startTime = $tutor['startTime']?substr($tutor['startTime'],0,5):"";
    $endTime   = $tutor['endTime']?substr($tutor['endTime'],0,5):"";
    $time = "";
    if($startTime !="" && $endTime!=""){
        $time =$startTime."-".$endTime;
    }else{
        $time ="09:00-20:00";
    }
$pass_to_contact = array('tutorId' => $tutorId,'startTime'=>$startTime,'endTime'=>$endTime,'type'=>$type,'topic'=>$topic,'grade_id'=>$grade_id);  
  $tutor['charges'] = $tutor['charges']?$tutor['charges']:200;
    if($tutor['chargespriority'] == 2 && $tutor['chargesPerWord']){
        $charges =   $tutor['chargesPerWord']." Per Word";
    }else{    
        $charges =   $tutor['chargesPerHour']?$tutor['chargesPerHour']:$tutor['charges'];
        $charges .= " Per Hour";
    }
    $qualification = $higestQualification[$tutor['qualification']];

    $tutorImage = $tutor['tutorImage']?$tutor['tutorImage']:"tutorDefault.jpeg";
    $tutorDescrption = $tutor['description'];
    if($tutorDescrption==""){
        $tutorDescrption = "<p>Hey I am ".$tutorName." Done my ".$qualification.".<p>";
        $tutorDescrption .= "<p>Having Skills to guide ".$tgrades."<p>";
        $tutorDescrption .= "<p>With Subject : ".$tsubjects."<p>" ;
    }
    $location   = ($tutor['city']!="")?$tutor['city']:"";
    $courseName = $tutor['course']?$course[$tutor['course']] : ""; 
    $currency = array(
        'USD' => 'USD <i class="fa fa-dollar-sign"></i>',
        'CAD' => 'CAD <i class="fa fa-dollar-sign"></i>',
        'Pound' => '<i class="fa fa-pound-sign"></i>',
        'Euro' => '<i class="fa fa-euro-sign"></i>',
        'INR' => '<i class="fa fa-rupee-sign"></i>'
    );
    $charges = (!empty($tutor['selectCurrency']))?$currency[$tutor['selectCurrency']].' '.$charges:'<i class="fa fa-rupee-sign"></i> '.$charges;
 //echo "<pre>"; print_r($tutor["havPenTablet"]);exit;
?>
    <section class="breadcrumb-backgroundColor profile-header">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><?php echo $this->Html->link('Home', array('controller' => 'users', 'action' => 'home'));?></li>
                            <li class="breadcrumb-item"><?php echo $this->Html->link('Tutors', array('controller' => 'tutors', 'action' =>'online',$tutorurl));?></li>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo $tutorName; ?></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <div class="container">
            <div class=" wrapper-container clearfix">
                <div class="row d-flex proRow">
                    <div class="profile-avatar bd-highlight">
                        <div class="verified-badge"></div>
                        <?php echo $this->Html->image("images/tutorImage/".$tutorImage,array('class'=>'img-fluid','alt' => 'Expert')); ?>
                    </div>
                    <div class="bd-highlight">
                        <div class="pro-details">
                            <h2><?php echo $tutorName; ?></h2>
                            <small><?php echo $courseName; ?></small>
                            <div class="exp"><span><i class="fal fa-briefcase"></i></span><?php echo $time; ?></div>
                            <div class="location"><span><i class="fal fa-map-marker-alt"></i></span><?php echo $location;?></div>
                        </div>
                    </div>
                    <div class="ml-auto pro-info-header bd-highlight">
                        <div class="clearfix pt-3">
                            <button type="button" class="btn btn-outline-primary btn-sm btn-radius mr-2 disabled">  <?php echo $charges;?></button>
                            <button type="button" class="btn btn-outline-primary btn-sm btn-radius disabled">1st Class FREE!</button>
                        </div>
                        <div class="clearfix pt-4"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
  <!-- /results -->
  
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-8">
                <div class="box-detail clearfix">
                    <h2 class="heading-24">About Me</h2>
                    <p class="text-justify"><?php echo $tutorDescrption; ?></p>
                </div>
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Language OF Delivery</h2>
                    <div class="task-tags"> 
                        <?php
                        $language = explode(',', $tutor['delivery_language']);
                        foreach ($language as $lang) { ?>
                            <span><?= $lang; ?></span>  
                        <?php } ?>
                    </div>
                </div>
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Teaches</h2>
                    <div class="task-tags"> 
                    <?php
                        foreach($selected_department as $department) { 
                            echo "<span>".$department["stream"]."</span>";
                        }
                        /*if(count($tutorsubject)>0){
                            foreach($tutorsubject as $tsubject) { 
                                echo "<span>".$tsubject["subject"]."</span>";
                            }    
                        }else{
                            echo "<span>".$subject."</span>";
                        }*/
                    ?>    
                    </div>
                </div>
                 <div class="box-detail clearfix">
                    <h2 class="heading-24">My Topics</h2>
                    <div class="task-tags"> 
                     <?php  
                        foreach($sub as $subs) {
                          
                                echo "<span>".$subs['Tutorsubject']['subject']."</span>";
                            
                        } ?>
				
                    </div>
                </div>
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Help Type</h2>
                    <div class="task-tags"> 
                    <?php 
                        $symbol = (!empty($tutor['selectCurrency']))?$currency[$tutor['selectCurrency']]:'<i class="fal fa-rupee-sign"></i>';
                        if($tutor["helpType"] == 1){
                            $helpType = "Online Tutoring - ".$symbol.$tutor["chargesPerHour"]." per Hour";
                        }else{
                            $helpType = "Thesis / Research Paper Help - ".$symbol.$tutor["chargesPerWord"]." per Word";
                        } ?>
                        <span><?php echo $helpType ; ?></span> 
                    </div>
                </div>
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Education</h2>
                    <div class="task-tags"> 
                        <span><?= $qualification; ?></span>
                        <span>Passing Year: <?= $tutor['passing_year']; ?></span>
                        <span><?= $courseName; ?></span>
                    </div>
                </div>
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Grade</h2>
                    <div class="task-tags">
                    <?php  
                        foreach($tutorGrade as $grade) {
                            if($grades[$grade['gradeId']] != "" ){
                                echo "<span>".$grades[$grade['gradeId']]."</span>";
                            }
                        } ?>
                    </div>
                </div>
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Experience</h2>
                    <div class="task-tags">
                    <?php  
                        echo "<span>Academic Experience : ".$tutor["academicExp"]." Years</span>";
                        echo "<span>Industry Experience : ".$tutor["industryExp"]." Years</span>"; ?>          
                    </div>
                    <div class="task-tags">
                    <?php  
                        echo "<span>Job Profile  : ".$tutor["jobprofile"]."</span>";
                    ?>          
                    </div>
                </div>
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Session Delivered Through</h2>
                    <div class="task-tags">
                    <?php 
                        $sessionDelivery = explode(",",$tutor["sessionDelivery"]);
                        if(in_array(1,$sessionDelivery)) echo "<span>Skype</span>"; 
                        if(in_array(2,$sessionDelivery)) echo "<span>Zoom</span>";
                        if(in_array(3,$sessionDelivery)) echo "<span>Google Hangouts</span>";
                        if(in_array(4,$sessionDelivery)) echo "<span>Email</span>"; ?>
                    </div>
                </div>
                <div class="box-detail clearfix">
                    <h2 class="heading-24">Pen Tablet Available</h2>
                    <div class="task-tags">
                    <?php 
                        if($tutor["havPenTablet"] == 1) echo "<span>YES</span>"; 
                        if($tutor["havPenTablet"] == 2) echo "<span>NO</span>"; ?>
                    </div>
                </div>
            </div>
              <!-- /col -->
              
            <aside class="col-lg-4">
                <div class="contactForm  successmessage" ></div>
                <div class="box-detail contactForm" id='contactFormMain'>          
                    <?php echo $this->element('inc/contact',$pass_to_contact);?>
                </div>
                <ul class="share-buttons">
                    <li><a class="fb-share" href="#0"><i class="fab fa-facebook-f"></i> Share</a></li>
                    <li><a class="twitter-share" href="#0"><i class="fab fa-twitter"></i> Tweet</a></li>
                    <li><a class="gplus-share" href="#0"><i class="fab fa-linkedin-in"></i> Share</a></li>
                </ul>
            </aside>
        </div>
        <!-- /row --> 
    </div>
    <!-- /container --> 
<!-- similar teachers start here -->
<?php //include('inc/similarteachers.php') ?> 