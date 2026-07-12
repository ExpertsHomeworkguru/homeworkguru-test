<?php //$con = mysqli_connect("localhost", "root","", "homework"); 
require_once APP . 'Vendor/connection.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="utf-8">
<title></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">



<link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/css/bootstrap.min.css">

<link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/plugins/fontawesome/css/fontawesome.min.css">
<link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/plugins/fontawesome/css/all.min.css">
<link href="/favicon.ico" type="image/x-icon" rel="icon"/><link href="/favicon.ico" type="image/x-icon" rel="shortcut icon"/></head>

<link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/css/style.css">
<style>
    h1 {
        color:green;
       }
   .badge {
        position: relative;
        top: -20px;
        left: -25px;
        border: 1px solid black;
        border-radius: 50%;
       }
    button {
        margin:5px;
       }
</style>
</head>
<body>

<!-- Button to Open the Modal -->


<div class="main-wrapper">

<div class="breadcrumb-bar">
<div class="container-fluid">
<div class="row align-items-center">
<div class="col-md-12 col-12">
<nav aria-label="breadcrumb" class="page-breadcrumb">

</nav>
<h2 class="breadcrumb-title">My Dashboard(Employee)</h2>
</div>
</div>
</div>
</div>


<div class="content">
<div class="container-fluid">
<div class="row">
<div class="col-md-5 col-lg-4 col-xl-3 theiaStickySidebar">

<div class="profile-sidebar">

<div class="user-widget">
<div class="pro-avatar">
 <?php $userImage=$empData['Employee']['photo'];

            if($userImage){
              
               echo $this->Html->image('employeephoto/'.$userImage, array('width' => '100px','height' => '100px','alt'=>'aswq','style'=>'border-radius:35px;')); 
            }else{
				echo 'JD';
			}            
            ?>
</div>
<!-- Button trigger modal -->
<a class="edit-link" data-bs-toggle="modal" href="#add_time_slot"><i class="fa fa-plus-circle"></i> Add Pic</a>
 <?php $resume=$empData['Employee']['resume'];
            if($resume == ''){
echo '</br><a class="edit-link" data-bs-toggle="modal" href="#add_resume"><i class="fa fa-plus-circle"></i> Upload Resume</a>';	
} else { ?>

</br><a class="edit-link" target="_blank" href="<?php echo $this->Html->url('/employeeresume/'.$resume); ?>"><i class="fa fa-eye"></i> View Resume</a>
<?php } ?>

<div class="user-info-cont">
<h3 class="usr-name"><?php echo $empData['Employee']['fname']; ?></h3>
<p class="mentor-type"><?php 
			$country=$empData['Employee']['country'];
			$result1 = mysqli_query($con, "SELECT country_name  FROM countries where country_id='$country'");
						
								 $row1 = mysqli_fetch_array($result1);
							
								echo $row1['country_name'];
								 ?></p>
<p class="mentor-type">Mobile: <?php echo $empData['Employee']['phone']; ?></p>
<?php	$emp_id	=	$this->Session->read('emp_id'); ?>
</div>
</br>

</div>

</br>
<div class="custom-sidebar-nav">
<ul>
<li><a href="#jobsapplied" class=""><i class="fas fa-briefcase"></i>Jobs Applied <span></span></a></li>
<li><a href="/academic-jobs" class=""><i class="fas fa-briefcase"></i>Available Jobs <span></span></a></li>
</ul>
  
</div>
</br>
 
</div>

</div>
<div class="col-md-7 col-lg-8 col-xl-9">


<div class="row">
<div class="col-md-12">
<h4 class="mb-4"></h4>
<div class="card card-table">
    

    
    
<!-- applied job list -->

<div class="card-body"  id="jobsapplied" style="display:none">
	<div class="table-responsive">
		<table class="table table-hover table-center mb-0">
			<thead>
				<tr>
				    <th class="text-center">Job Title</th>
					<th class="text-center">Job TYPE</th>
					<th class="text-center">Employment Type</th>
					<th class="text-center">AMOUNT</th>
					<th class="text-center">APPLIED ON</th>
				</tr> 
			</thead>
			<tbody>
			    	<?php $sno=1;
			    	if(!empty($appliedJob)){
		foreach($appliedJob as $job){
			$image=$job['Job']['logo'];
			$job_id=$job['Job']['id'];
			?>
<tr>
<td>
<h2 class="table-avatar">
<?php if(!empty($image)){?>
<a href="#" class="avatar avatar-sm me-2"><img class="avatar-img rounded-circle" src="<?php echo $this->Html->url('/jobs/'.$image); ?>" alt="User Image"></a>
<?php }else{ ?>
<a href="#" class="avatar avatar-sm me-2"><img class="avatar-img rounded-circle" src="<?php echo $this->Html->url('/'); ?>img/placeholder.png" alt="User Image"></a>
<?php 	
}?>
<a href="<?php echo $this->Html->url('/academic-jobs/'.$job_id); ?>"><?php echo $job['Job']['job_title'];?><span><span class="__cf_email__" ></span></span></a>
</h2>
 </td>
<td class="text-center"><?php echo $job['Job']['job_type'];?>
</td>
<td class="text-center"><?php echo $job['Job']['employment_type'];?>
</td>
<td class="text-center"><?php echo $job['Job']['currency'].' '.$job['Job']['amount'];?>
<td class="text-center"><?php echo date('d-m-Y',strtotime($job['applied_employee_job']['applied_at']));?> <i class="fas fa-check" style="color: green; background: #caedf0; border-radius: 50%; padding: 10px; font-weight: bold;"></i>

</td>

</td>
                </tr>
                <?php $sno++; } 
                }
	
	    			 else{ ?>
	                    	<tr>
								<td class="center" colspan="6">No Jobs Applied</td>
							</tr>
							
					
								<?php }
							 ?>
					</tbody>
</table>
</div>
</div>


<!-- appliedjob list end  -->








</div>
</div>
</div>
</div>
</div>
</div>
</div>
<style>

.card-body:target{

display:block !important;

}
.modal {
  background: rgba(0, 0, 0, 0.5); 
}
.modal-backdrop {
  display: none;
}
</style>


</div>

<div class="modal fade custom-modal" id="add_time_slot">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Add Profile Photo</h5>
<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span>
</button>
</div>
<div class="modal-body">
<?php   echo $this->form->create('Employee', array('action' => 'profilepic','id'=>"formAboutMe","enctype"=>"multipart/form-data"));?>
           <div class="hours-info">
<div class="row form-row hours-cont">
<div class="col-12 col-md-10">
<div class="row form-row">
<div class="col-12 col-md-6">
<div class="form-group">
<label>Profile Pic</label>
<input type="file" id="photo" name="photo">
<input type="hidden" id="empid" name="empid" value="<?php echo $emp_id; ?>">

</div>
</div>

</div>
</div>
</div>
</div>

<div class="submit-section text-center">
<button type="submit" class="btn btn-primary btn-sm submit-btn">Add</button>
</div>
</form>
</div>
</div>
</div>
</div>
<!--Resume-->
<div class="modal fade custom-modal" id="add_resume">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Add Resume</h5>
<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span>
</button>
</div>
<div class="modal-body">
<?php   echo $this->form->create('Employee', array('action' => 'addResume','id'=>"formMyResume","enctype"=>"multipart/form-data"));?>
           <div class="hours-info">
<div class="row form-row hours-cont">
<div class="col-12 col-md-10">
<div class="row form-row">
<div class="col-12 col-md-6">
<div class="form-group">
<label>Profile Pic</label>
<input type="file" id="resume" name="resume">
<input type="hidden" id="empid" name="empid" value="<?php echo $emp_id; ?>">

</div>
</div>

</div>
</div>
</div>
</div>

<div class="submit-section text-center">
<button type="submit" class="btn btn-primary btn-sm submit-btn">Add</button>
</div>
</form>
</div>
</div>
</div>
</div>
<!--Resume End-->


<script data-cfasync="false" src="https://mentoring-html.dreamguystech.com/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="<?php echo $this->Html->url('/'); ?>assets/js/jquery-3.6.0.min.js"></script>

<script src="<?php echo $this->Html->url('/'); ?>assets/js/bootstrap.bundle.min.js"></script>

<script src="<?php echo $this->Html->url('/'); ?>assets/plugins/theia-sticky-sidebar/ResizeSensor.js"></script>
<script src="<?php echo $this->Html->url('/'); ?>assets/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js"></script>

<script src="<?php echo $this->Html->url('/'); ?>assets/js/script.js"></script>
<script>
$(document).ready(function(){
   
  	setInterval(function(){
	    $("#group1").load(location.href+" #group1>*"); 
    }, 20000);
  
});
   
</script>
</body>
</html>