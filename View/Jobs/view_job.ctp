</br>
<style>
        .details {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            color: gray;
            margin: 10px 0;
        }
      
    </style>
<?php
 $higestQualification = array('2'=>'Under Graduate','3'=>'Graduate','4'=>'Post Graduate','6'=>'Doctrate');
     $qualification = $higestQualification[$jobData['Job']['qualification']];
    
?>
<div class="container">
<div class="row justify-content-center">
<div class="col-xl-10">

<div class="card">
<div class="card-body">
<div class="mentor-widget">
<div class="user-info-left align-items-center">
<div class="mentor-img d-flex flex-wrap justify-content-center">
   
<div class="pro-avatar"> <div class="mentor-img">
<?php
$id = $jobData['Job']['id'];
if(!empty($jobData['Job']['logo'])){ 
$photo=$jobData['Job']['logo'];
?>
<img src="<?php echo 'https://www.homeworkguru.com/jobs/'.$photo; ?>" class="img-fluid" alt="User Image" style="height:130px;width:160px;">
<?php }else{ ?>
<img src="https://www.homeworkguru.com/assets/img/user/jobs.jpg" class="img-fluid" alt="User Image" style="height:130px;width:160px;">

<?php } ?>
</div></div>
<div class="rating text-center">
<i class="fas fa-star filled"></i>
<i class="fas fa-star filled"></i>
<i class="fas fa-star filled"></i>
 <i class="fas fa-star filled"></i>
<i class="fas fa-star"></i>
</div>



</div>
<div class="user-info-cont">
<h1><span class="usr-name"><?php echo ucfirst($jobData['Job']['job_title']);?></span></h1>
<h3><span class="badge bg-danger ">
<?php echo ucfirst($jobData['Job']['organisation']);?> </span></h3>  
<div class="mentor-action">
<p class="user-location m-0"><i class="fas fa-map-marker-alt"></i> <?php echo ucfirst($jobData['CityProvince']['province']);?>, <?php echo ucfirst($jobData['City']['city']);?>, <?php echo ucfirst($jobData['Country']['country_name']);?></p>
</div>
</div>
</div>
<div class="user-info-right d-flex align-items-end flex-wrap">
<div class="hireme-btn text-center">
<span class="hire-rate"></span>
<?php $user = $this->Session->read('User');
       $tutor_id = $user['Tutor']['id'];
if(isset($tutor_id)){
?>
<a class="blue-btn-radius" href="<?php echo $this->Html->url('/Jobs/applyJob?id='.$id); ?>">Apply Now</a>
<?php }else{ ?>

<a class="blue-btn-radius" href="<?php echo $this->Html->url('/tutors/myAccount?jobApply=1'); ?>">Apply Now</a>
<?php } ?>
</div>

</div>
</div>
<?php if ($this->Session->check('Message.flash')): ?>
    <div class="flash-message">
        <?php echo $this->Session->flash(); ?>
    </div>

    <script>
        // Auto-hide the alert after 5 seconds
        setTimeout(function() {
            $(".alert").fadeOut(500, function() { $(this).remove(); });
        }, 5000);
    </script>
<?php endif; ?>
</div>
</div>


<div class="card">
<div class="card-body custom-border-card pb-0">

<div class="widget about-widget custom-about mb-0">
<h4 class="widget-title">Details</h4>
 <div class="details">
            <span>&#9200; <strong>POSTED DATE</strong><br><?php echo date('d-m-Y',strtotime($jobData['Job']['createdAt']));?></span>
            <span>&#128181; <strong>CTC (Amount)</strong><br> <?php 
            if($jobData['Job']['amount'] != 0){
                echo $jobData['Job']['currency'].' '.$jobData['Job']['amount'];
                if($jobData['Job']['max_amount'] > 0){
                    echo ' - '.$jobData['Job']['max_amount'];
                }
                echo ' PER '.$jobData['Job']['base_salary_unit'];
            }
            ?></span>
            <span>&#128188; <strong>EXPERIENCE</strong><br><?php echo $jobData['Job']['experience_yrs'];?> year(s)</span>
            <span>&#8987; <strong>APPLY BY</strong><br><?php echo date('d-m-Y',strtotime($jobData['Job']['deadline']));?></span>
        </div>
     
<hr />

</div>

</div>
</div>
<div class="card">
<div class="card-body custom-border-card pb-0">

<div class="widget about-widget custom-about mb-0">
<h4 class="widget-title">Organisation Info</h4>
<hr />
<p><h5>Website : <a href="<?php echo $jobData['Job']['org_website'];?>" tab="_blank" style="color:blue;"><?php echo ucfirst($jobData['Job']['org_website']);?></a></h5></p>
<p><h5>About : <?php echo ucfirst($jobData['Job']['org_about']);?></h5></p>
</div>

</div>
</div>
<div class="card">
<div class="card-body custom-border-card pb-0">

<div class="widget about-widget custom-about mb-0">
<h4 class="widget-title">Job Description</h4>
<hr />
<p><?php echo ucfirst($jobData['Job']['job_description']);?></p>
</div>

</div>
</div>
<div class="card">
<div class="card-body custom-border-card pb-0">

<div class="widget education-widget mb-0">
<h4 class="widget-title">Job Info</h4>
<hr />
<div class="experience-box">
<ul class="experience-list profile-custom-list">
<li>
<div class="experience-content">
<div class="timeline-content">
<span>No. of Vacancy</span>
<div class="row-result"><?php echo $jobData['Job']['no_of_vacancy'];

?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Job Type</span>
<div class="row-result"><?php echo ucfirst($jobData['Job']['job_type']);?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Employment Type</span>
<div class="row-result"><?php echo ucfirst($jobData['Job']['employment_type']);?></div>
</div>
</div>
</li>

<li>
<div class="experience-content">
<div class="timeline-content">
<span>Language of Communication</span>
<div class="row-result"><?php echo $jobData['Job']['language'];?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Perks and Benefits</span>
<div class="row-result"><?php echo $jobData['Job']['perks_benefits'];?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Skills</span>
<div class="row-result"><?php echo $jobData['Job']['subject'];?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Job Category</span>
<div class="row-result"><?php echo ucfirst($jobData['Job']['job_category']);?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Qualification</span>
<div class="row-result"><?php echo ucfirst($qualification);?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Course</span>
<div class="row-result"><?php echo ucfirst($jobData['Course']['courseName']);?></div>
</div>
</div>
</li>
</ul>
</div>
</div>

</div>
</div>



</div>
</div>
</div>


