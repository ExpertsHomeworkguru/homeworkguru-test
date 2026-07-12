<?php

if(!empty($tutors)){
    $totalCount = count($tutors); 
}?>
    <!-- searchform start here -->
    <?php echo $this->element('inc/searchform',array('totalCount' => $totalCount,'grade'=>$grade,
    'subject'=>$subject,'subjectAndStream'=>$subjectAndStream));?>
    <!-- searchform end here -->

    <div class="container mt-5">
        <div class="row">
        <?php
            if(!empty($tutors)){
                $totalCount = count($tutors);
                foreach($tutors as $tutor){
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

                    $tutor['Tutor'];
                    //$charges   = ($tutor['charges']!="")?" &#8377;".$tutor['charges']."/Hour":"200/Hour";

                    $tutor['charges'] = $tutor['charges']?$tutor['charges']:200;
                    if($tutor['chargespriority'] == 2){
                        $charges =   $tutor['chargesPerWord']." Per Word";
                    }else{
                        $charges =   $tutor['chargesPerHour']?$tutor['chargesPerHour']:$tutor['charges'];
                        $charges .= " Per Hour";
                    }
                    $charges   = $charges;
                    $qualification = $tutor['course']?$course[$tutor['course']]:"";

                    $tutorImage = $tutor['tutorImage']?$tutor['tutorImage']:"tutorDefault.jpeg";
                    $tutorDescrption = $tutor['description'];
                    if($tutorDescrption==""){
                        $tutorDescrption = "<p>Hey I am ".$tutorName." Done my ".$qualification.".<p>";
                        $tutorDescrption .= "<p>Having Skills to guide ".$tgrades."<p>";
                        $tutorDescrption .= "<p>With Subject : ".$tsubjects."<p>" ;
                    }
                    $location   = ($tutor['city']!="")?$tutor['city']:"";
                    $name = str_replace(' ', '-', $tutor['name']); 

                    $gradesMap = array(13=>"Graduate",14=>"PostGraduate",15=>"PHD",16=>"ProfessionalTraining");
        	        $gradeText = "grade";
                	if($grade > 12){
                		$grade = $gradesMap[$grade];
                		$gradeText = "course-degree";
                	}
                	$tutorProfileUrl = "tutor-".$tutorId."-subject-".$subject."-".$gradeText."-".$grade."-".$name; 
                    $currency = array(
                        'USD' => 'USD <i class="fa fa-dollar-sign"></i>',
                        'CAD' => 'CAD <i class="fa fa-dollar-sign"></i>',
                        'Pound' => '<i class="fa fa-pound-sign"></i>',
                        'Euro' => '<i class="fa fa-euro-sign"></i>',
                        'INR' => '<i class="fa fa-rupee-sign"></i>'
                    );
                    ?>
                    <div class="col-xl-4 col-lg-6 col-md-6"> 
                        <a href="<?php echo Router::url(array('controller'=>'tutors', 'action'=>'profile',$tutorProfileUrl))?>" >
                            <div class="gridview card box-shadow">
                                <figure> 
                                    <span class="verified"></span> 
                                    <?php echo $this->Html->image("images/tutorImage/".$tutorImage,array('class'=>'img-fluid','alt' => 'Expert')); ?>
                                </figure>
                                <div class="card-body wrapper text-center">
                                    <h3 class="card-title"><?php echo $tutor['name']; ?></h3>
                                    <small><?php echo $qualification; ?></small> 
                                    <!-- <p class="card-text">---</p> --> 
                                </div>
                                <div class="card-footer courses-content d-flex justify-content-between align-items-center bg-white"> 
                                    <small class="exp"><span><i class="fal fa-briefcase"></i></span> <?php echo $time; ?></small> 
                                    <small class="wallet"><span> <?= (!empty($tutor['selectCurrency']))?$currency[$tutor['selectCurrency']]:'<i class="fal fa-rupee-sign"></i>'; ?></span> <?php echo $charges; ?></small> 
                                </div>
                                <div class="card-footer courses-content d-flex justify-content-between align-items-center bg-white">
                                    <small class="location"><span><i class="fal fa-map-marker-alt"></i></span> <?php echo $location; ?></small>
                                    <small class="location"><span><!-- <i class="fa fa-handshake"></i> --></span> <?php echo ($tutor['helpType'] == 1)?'Online Tutoring':'Academic Writing'; ?></small> 
                                </div>
                                <div class="card-footer light-blue d-flex justify-content-between align-items-center"> 
                                  <!-- <span class="badge badge-pill badge-info">Coaching Center</span> -->
                                    <!-- <div class="score"><span class="black">Superb<em class="gray-color">350 Reviews</em></span></div> -->
                                </div>
                            </div>
                        </a>
                    </div>
                  <!-- /strip grid -->
                <!-- /row -->
                <?php 
                }
            } else { ?>
                <div class="noTutor" >
                    No Tutor Available For This Course
                </div>
            <?php 
            } ?>   
        </div>
    </div>
<!-- /container --> 

<!-- top categories start here -->  
<?php //echo $this->element('inc/topcategories');?>
<!-- top categories end here -->