<?php 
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
  $pass_to_contact = array('tutorId' => $tutorId,'startTime'=>$startTime,'endTime'=>$endTime);
  $tutor['charges'] = $tutor['charges']?$tutor['charges']:200;
  if($tutor['chargespriority'] == 2 && $tutor['chargesPerWord']){
    $charges =   $tutor['chargesPerWord']." Per Word";
  }else{    
    $charges =   $tutor['chargesPerHour']?$tutor['chargesPerHour']:$tutor['charges'];
    $charges .= " Per Hour";
  }
  $charges   = " &#8377;".$charges;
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
            <?php echo $this->Html->image("images/tutorImage/".$tutorImage,array('class'=>'img-fluid','alt' => 'Expert')); ?></div>
          <div class="bd-highlight">
            <div class="pro-details">
              <h2><?php echo $tutorName; ?></h2>
              <small><?php echo $qualification; ?></small>
              <div class="exp"><span><i class="fal fa-briefcase"></i></span><?php echo $time; ?></div>
              <div class="location"><span><i class="fal fa-map-marker-alt"></i></span><?php echo $location;?></div>
            </div>
          </div>
          <div class="ml-auto pro-info-header bd-highlight">
              <!-- <div class="star-rating"><span class="star"></span><span class="star"></span><span class="star"></span><span class="star half"></span><span class="star empty"></span></div>
              <ul class="courses-info">
                <li><span><i class="fal fa-user"></i></span>31</li>
                <li><span><i class="fal fa-heart"></i></span>10</li>
              </ul> -->
              <div class="clearfix pt-3">
                <button type="button" class="btn btn-outline-primary btn-sm btn-radius mr-2 disabled">  <?php echo $charges;?></button>
                <button type="button" class="btn btn-outline-primary btn-sm btn-radius disabled">1st Class FREE!</button>
              </div>
              <div class="clearfix pt-4">
                <!-- <button type="button" class="btn btn-primary btn-sm btn-radius mr-2">Schedule a demo</button> -->
                <!-- <button type="button" class="btn btn-primary btn-sm btn-radius" id="buyHourId"  >Buy Hours</button> -->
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
        <!-- <div class="box-detail clearfix">
          <h2 class="heading-24">Key Skills</h2>
          <div class="task-tags"> <span title="adobe photoshop ">adobe photoshop </span><span title="dreamweaver">dreamweaver</span><span title="responsive designing">responsive designing</span><span title="div">div</span><span title="css3">css3</span><span title="html5">html5</span><span title="illustrator">illustrator</span><span title="bootstrap">bootstrap</span><span title="jquery">jquery</span><span title="javascript">javascript</span><span title="sketch design">sketch design</span><span title="material design">material design</span><span title="scss/sass">scss/sass</span><span title="adobe xd design">adobe xd design</span><span title="progressive web apps">progressive web apps</span><span title="photoshop">photoshop</span><span title="wireframing">wireframing</span><span title="zeplin">zeplin</span><span title="Android/iOS Mobile App Design">Android/iOS Mobile App Design</span></div>
        </div> -->
        <div class="box-detail clearfix">
          <h4 class="heading-24">Teaches</h4>
          <div class="task-tags"> 
          <?php 
          foreach($tutorsubject as $tsubject) { 
            echo "<span>".$tsubject["subject"]."</span>";
             } ?>    
            </div>
        </div>
        <div class="box-detail clearfix">
          <h4 class="heading-24">Help Type</h4>
          <div class="task-tags"> 
          <?php if($tutor["helpType"] == 1){
            $helpType = "Online Tutoring - &#8377; ".$tutor["chargesPerHour"]." per Hour";
          }else{
            $helpType = "Thesis / Research Paper Help - &#8377; ".$tutor["chargesPerWord"]." per Word";
          }?>
          <span><?php echo $helpType ; ?></span> 
          </div>
        </div>
        <div class="box-detail clearfix">
          <h2 class="heading-24">Education</h2>
          <div class="clearfix"> <span class="heading-16 clearfix">
          <small class="gray-color clearfix"> <?php echo $qualification.":".$courseName; ?></small></span> 
          </div>
          <!-- <div class="clearfix"> <span class="heading-16 clearfix">MCA - Computers</span> <small class="gray-color clearfix">Maharshi Dayanand University (MDU), Rohtak</small> <small class="clearfix">2016 (Full Time)</small> </div>
          <div class="pt-3 clearfix"> <span class="heading-16 clearfix">B.A - Arts&Humanities</span> <small class="gray-color clearfix">Maharshi Dayanand University (MDU), Rohtak</small> <small class="clearfix">2016 (Full Time)</small> </div> -->
        </div>
        <div class="box-detail clearfix">
          <h2 class="heading-24">Grade</h2>
          <div class="task-tags">
          <?php  foreach($tutorGrade as $grade) {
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
              echo "<span>Industry Experience : ".$tutor["industryExp"]." Years</span>";              
             ?>          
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
          <?php $sessionDelivery = explode(",",$tutor["sessionDelivery"]); ?>
          <?php if(in_array(1,$sessionDelivery)) echo "<span>Skype</span>"; ?>
          <?php if(in_array(2,$sessionDelivery)) echo "<span>Zoom</span>"; ?>
          <?php if(in_array(3,$sessionDelivery)) echo "<span>Google Hangouts</span>"; ?>
          <?php if(in_array(4,$sessionDelivery)) echo "<span>Email</span>"; ?>
          
          </div>
        </div>


          <!-- <div class="clearfix"> <span class="heading-16 clearfix">MCA - Computers</span> <small class="gray-color clearfix">Maharshi Dayanand University (MDU), Rohtak</small> <small class="clearfix">2016 (Full Time)</small> </div>
          <div class="pt-3 clearfix"> <span class="heading-16 clearfix">B.A - Arts&Humanities</span> <small class="gray-color clearfix">Maharshi Dayanand University (MDU), Rohtak</small> <small class="clearfix">2016 (Full Time)</small> </div> -->
         

        <!-- <div class="box-detail clearfix">
          <h3 class="heading-24">Desired Career Profile</h3>
          <div class="row">
            <div class="col-md-6">
              <div class="clearfix"> <small class="gray-color clearfix">Industry</small>
                <p class="clearfix">IT-Software/Software Services</p>
              </div>
              <div class="pt-3 clearfix"> <small class="gray-color clearfix">Role</small>
                <p class="clearfix">User Experience Designer</p>
              </div>
              <div class="pt-3 clearfix"> <small class="gray-color clearfix">Employment Type</small>
                <p class="clearfix">Full Time</p>
              </div>
            </div>
            <div class="col-md-6">
              <div class="clearfix"> <small class="gray-color clearfix">Functional Area</small>
                <p class="clearfix">Web / Graphic Design / Visualiser</p>
              </div>
              <div class="pt-3 clearfix"> <small class="gray-color clearfix">Job Type</small>
                <p class="clearfix">Permanent</p>
              </div>
              <div class="pt-3 clearfix"> <small class="gray-color clearfix">Desired Shift/Location</small>
                <p class="clearfix">Day / Gurgaon</p>
              </div>
            </div>
          </div>
        </div> -->
        <!-- <div class="box-detail opening clearfix">
          <div class="ribbon"> <span class="open">Now Open</span> </div>
          <h3 class="heading-24">Opening Hours</h3>
          <div class="row">
            <div class="col-md-6">
              <ul>
                <li>Monday <span>9 AM - 5 PM</span></li>
                <li>Tuesday <span>9 AM - 5 PM</span></li>
                <li>Wednesday <span>9 AM - 5 PM</span></li>
                <li>Thursday <span>9 AM - 5 PM</span></li>
              </ul>
            </div>
            <div class="col-md-6">
              <ul>
                <li>Friday <span>9 AM - 5 PM</span></li>
                <li>Saturday <span>9 AM - 5 PM</span></li>
                <li>Sunday <span>Closed</span></li>
              </ul>
            </div>
          </div>
        </div> -->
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
        <!-- <div class="box-detail clearfix">
          <h4 class="heading-24">Prior Online Teaching Experience </h4>
          <div class="task-tags"> <span>Yes</span> <span>No</span> </div>
        </div>
        <div class="box-detail clearfix">
          <h4 class="heading-24">Uses Pen Tablet</h4>
          <div class="task-tags"> <span>Yes</span> <span>No</span> </div>
        </div>
        <div class="box-detail clearfix">
          <h5 class="heading-24">Session Delivered Through</h5>
          <div class="task-tags"> <span>Skype</span> <span>Zoom</span> <span>Google Hangouts</span> <span>Whiteboard</span> <span>Email</span> </div>
        </div> -->
      </aside>
    </div>
    <!-- /row --> 
  </div>
  <!-- /container --> 
  
  <!-- similar teachers start here -->
  <?php //include('inc/similarteachers.php') ?> 