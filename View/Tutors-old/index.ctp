
<?php
//echo "<pre>";print_r($tutors);
if(!empty($tutors)){
foreach($tutors as $tutor){
  //echo "<pre>";print_r($tutor);exit;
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
  $charges   = ($tutor['charges']!="")?" &#8377;".$tutor['charges']."/Hour":"";
  $qualification = $higestQualification[$tutor['qualification']];
if($qualification == ""){
  $qualification = $degree[$tutor['qualification']];
}
  
  $tutorImage = $tutor['tutorImage']?$tutor['tutorImage']:"tutorDefault.jpeg";
  $tutorDescrption = $tutor['description'];
  if($tutorDescrption==""){
    $tutorDescrption = "<p>Hey I am ".$tutorName." Done my ".$qualification.".<p>";
    $tutorDescrption .= "<p>Having Skills to guide ".$tgrades."<p>";
    $tutorDescrption .= "<p>With Subject : ".$tsubjects."<p>" ;
  }
?>
<div class="tutorListingBox">
<span class="successmessage" id="scheduleSuccess<?php echo $tutorId; ?>"></span>   
<div class="tutorBox container-fluid" >
   
      <div class="tutorHeadBox row" >
         <div class="fl expertSide">
         <div class="expD fl" ><?php echo $tutor['name']; ?></div>
         <div class="expD fl expertHQualification" ><span>Highest Qualification :</span><?php echo $qualification; ?></div>
         <div class="expD expertRate  fl" ><?php echo $charges; ?></div>
         <div class="expD expertTime  fr" ><span>Available Time: </span><?php echo $time; ?></div>
         </div>
      </div>
      <div class="tutorDetailBox row">  
      <div class="fl expertImg expD" ><?php echo $this->Html->image("images/tutorImage/".$tutorImage, array('class'=>'imgtutor','alt' => 'Expert')); ?></div>
         <div class="fl expertSideBelow">
         <div class="expertQualification  fl" ><?php echo $tutorDescrption; ?></div>
         </div>
         <div class="expD expertTime shTimeBtn" >
         <input type="button" onclick="myFunction('<?php echo $tutorId;?>','<?php echo $startTime;?>','<?php echo $endTime;?>')" class='btn btn-primary btn-lg' value= "Schedule a class">
         <div class="g-signin2" data-onsuccess="onSignIn">GOOGLE</div>
         <input />
         </div>
        </div>
   </div>
</div>  
 <?php 
}
}
else{ ?>
<div class="noTutor" >
No Tutor Available For This Course
</div>
<?php 
}
echo $this->element('schedulePopUp');
?>
