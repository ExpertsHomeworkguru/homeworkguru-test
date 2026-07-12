</br>


<div class="container">
<div class="row justify-content-center">
<div class="col-xl-10">

<div class="card">
<div class="card-body">
<div class="mentor-widget">
<div class="user-info-left align-items-center">
<div class="mentor-img d-flex flex-wrap justify-content-center">
   
<div class="pro-avatar"> <div class="mentor-img">
<?php if(!empty($requestData['User']['photo'])){ 
$photo=$requestData['User']['photo'];
?>
<img src="<?php echo 'https://www.homeworkguru.com/img/userphoto/'.$photo; ?>" class="img-fluid" alt="User Image" style="height:130px;width:160px;">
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
<div class="mentor-details m-0">
<p class="user-location m-0"><i class="fas fa-map-marker-alt"></i><?php echo ucfirst($requestData['CityProvince']['province']);?>, <?php echo ucfirst($requestData['City']['city']);?>, <?php echo ucfirst($requestData['Country']['country_name']);?></p>

</div>
</div>
<div class="user-info-cont">
<h4 class="usr-name"><?php echo ucfirst($requestData['User']['fname']);?></h4>
<p class="mentor-type"><?php //echo ucfirst($requestData['RequestTutor']['subject']);?><?php //echo ucfirst($requestData['Grade']['name']);?></p>
<div class="mentor-action">
<p class="mentor-type social-title">Contact Me</p>

<a href="mailto:support@homeworkguru.com" class="btn-blue">
<i class="fas fa-envelope"></i>
</a>
<a href="https://www.homeworkguru.com/leads" class="btn-blue" data-toggle="modal" data-target="#voice_call">
<i class="fas fa-phone-alt"></i>
</a>
</div>
</div>
</div>
<div class="user-info-right d-flex align-items-end flex-wrap">
<div class="hireme-btn text-center">
<span class="hire-rate"><?php echo ucfirst($requestData['RequestTutor']['currency']);?> <?php echo $requestData['RequestTutor']['amount'];?> <?php echo $requestData['RequestTutor']['price_type'];?></span>
<?php $tutorProfile = $this->Session->read('User');
if(isset($tutorProfile)){
?>
<a class="blue-btn-radius" href="<?php echo $this->Html->url('/tutors/dashboard#applyJob'); ?>">Apply Now</a>
<?php }else{ ?>
<a class="blue-btn-radius" href="<?php echo $this->Html->url('/tutors/myAccount?jobApply=1'); ?>">Apply Now</a>
<?php } ?>
</div>
</div>
</div>
</div>
</div>


<div class="card">
<div class="card-body custom-border-card pb-0">

<div class="widget about-widget custom-about mb-0">
<h4 class="widget-title">Job Title</h4>
<hr />
<p><?php echo ucfirst($requestData['RequestTutor']['job_title']);?></p>
</div>

</div>
</div>
<div class="card">
<div class="card-body custom-border-card pb-0">

<div class="widget about-widget custom-about mb-0">
<h4 class="widget-title">Job Description</h4>
<hr />
<p><?php echo ucfirst($requestData['RequestTutor']['job_description']);?></p>
</div>

</div>
</div>
<div class="card">
<div class="card-body custom-border-card pb-0">

<div class="widget education-widget mb-0">
<h4 class="widget-title">Details</h4>
<hr />
<div class="experience-box">
<ul class="experience-list profile-custom-list">
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Posted On</span>
<div class="row-result"><?php $date=date('d-m-Y',strtotime($requestData['RequestTutor']['createdAt']));
echo $date;
?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Expert Type</span>
<div class="row-result"><?php echo ucfirst($requestData['RequestTutor']['expert_type']);?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Deadline</span>
<div class="row-result"><?php echo date('d-m-Y',strtotime($requestData['RequestTutor']['deadline']));?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Budget</span>
<div class="row-result"><?php echo ucfirst($requestData['RequestTutor']['currency']);?><?php echo $requestData['RequestTutor']['amount'];?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>No. of Experts(needed)</span>
<div class="row-result"><?php echo $requestData['RequestTutor']['no_of_expert'];?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Job Type</span>
<div class="row-result"><?php echo ucfirst($requestData['RequestTutor']['job_type']);?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Language of Communication</span>
<div class="row-result"><?php echo $requestData['RequestTutor']['language'];?></div>
</div>
</div>
</li>
</ul>
</div>
</div>

</div>
</div>
<div class="card">
<div class="card-body custom-border-card pb-0">

<div class="widget experience-widget mb-0">
<h4 class="widget-title">Qualification</h4>
<hr />
<div class="experience-box">
<ul class="experience-list profile-custom-list">
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Subject</span>
<div class="row-result"><?php echo ucfirst($requestData['RequestTutor']['subject']);?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Grade</span>
<div class="row-result"><?php echo ucfirst($requestData['Grade']['name']);?></div>
</div>
</div>
</li>
<?php if(!empty($requestData['Board']['board_name'])) { ?>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Board</span>
<div class="row-result"><?php echo $requestData['Board']['board_name'];?></div>
</div>
</div>
</li>
<?php } ?>
</ul>
</div>
</div>

</div>
</div>
<div class="card">
<div class="card-body pb-1 custom-border-card">

<div class="widget awards-widget m-0">
<h4 class="widget-title">Location</h4>
<hr />
<div class="experience-box">
<ul class="experience-list profile-custom-list">
<li>
<div class="experience-content">
<div class="timeline-content">
<span>City</span>
<div class="row-result"><?php echo ucfirst($requestData['CityProvince']['province']);?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>State</span>
<div class="row-result"><?php echo ucfirst($requestData['City']['city']);?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Country</span>
<div class="row-result"><?php echo ucfirst($requestData['Country']['country_name']);?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Location</span>
<div class="row-result"><?php echo $requestData['Locality']['locality'];?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Postal Code</span>
<div class="row-result"><?php echo $requestData['RequestTutor']['postal_code'];?></div>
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


