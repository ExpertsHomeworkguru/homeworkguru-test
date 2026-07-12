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
<h2 class="breadcrumb-title">My Dashboard</h2>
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
 <?php $userImage=$userData['User']['photo'];

            if($userImage){
              
               echo $this->Html->image('userphoto/'.$userImage, array('width' => '100px','height' => '100px','alt'=>'aswq','style'=>'border-radius:35px;')); 
            }else{
				echo 'JD';
			}            
            ?>
</div>
<!-- Button trigger modal -->
<a class="edit-link" data-bs-toggle="modal" href="#add_time_slot"><i class="fa fa-plus-circle"></i> Add Pic</a>
 <?php $resume=$userData['User']['resume'];
            if($resume == ''){
echo '</br><a class="edit-link" data-bs-toggle="modal" href="#add_resume"><i class="fa fa-plus-circle"></i> Upload Resume</a>';	
} else { ?>

</br><a class="edit-link" target="_blank" href="<?php echo $this->Html->url('/studentresume/'.$resume); ?>"><i class="fa fa-eye"></i> View Resume</a>
<?php } ?>


<!--<div class="rating">
<i class="fas fa-star filled"></i>
<i class="fas fa-star filled"></i>
<i class="fas fa-star filled"></i>
<i class="fas fa-star filled"></i>
<i class="fas fa-star"></i>
</div>-->
<div class="user-info-cont">
<h3 class="usr-name"><?php echo $userData['User']['fname']; ?></h3>
<p class="mentor-type"><?php 
			$country=$userData['User']['country'];
			$result1 = mysqli_query($con, "SELECT country_name  FROM countries where country_id='$country'");
						
								 $row1 = mysqli_fetch_array($result1);
							
								echo $row1['country_name'];
								 ?></p>
<p class="mentor-type">Mobile: <?php echo $userData['User']['phone']; ?></p>

</div>
</br>
<span id="group1">
                 <a href="#notify" class="btn btn-success">
                  <i class="fas fa-bell"></i>
                 </a><?php 
			$user_id	=	$this->Session->read('user_id');
	
				 $rs1 = mysqli_query($con, "SELECT count(id) as count FROM demo_chats where reply_to=$user_id and status=0 and reply_type='teacher'"); 
								 $rw1 = mysqli_fetch_array($rs1);
								 if(!empty($rw1)){
								$count1=$rw1['count'];
								 }else {
								$count1=0;
								 }
						 $rs2 = mysqli_query($con, "SELECT count(id) as count FROM editing_chats where reply_to=$user_id and status=0 and reply_type='teacher'"); 
								 $rw2 = mysqli_fetch_array($rs2);
								 if(!empty($rw2)){
								$count2=$rw2['count'];
								 }else {
								$count2=0;
								 }
						 $rs3 = mysqli_query($con, "SELECT count(id) as count FROM question_chats where reply_to=$user_id and status=0 and reply_type='teacher'"); 
								 $rw3 = mysqli_fetch_array($rs3);
								 if(!empty($rw3)){
								$count3=$rw3['count'];
								 }else {
								$count3=0;
								 }
							 $rs4 = mysqli_query($con, "SELECT count(id) as count FROM reqtutor_chats where reply_to=$user_id and status=0 and reply_type='teacher'"); 
								 $rw4 = mysqli_fetch_array($rs4);
								 if(!empty($rw4)){
								$count4=$rw4['count'];
								 }else {
								$count4=0;
								 }
							$count = $count1 + $count2 + $count3 + $count4;
						//	print_r($count);die;
							if($count>0){
								?>
                 <span class="badge badge-light" style="color:red;font-size:15px;"><b><?php echo $count; ?></b></span>
						<?php 	} ?>
							
               </span>
</div>
<!--<div class="progress-bar-custom">
<h6>Complete your profiles ></h6>
<div class="pro-progress">
<div class="tooltip-toggle" tabindex="0"></div>
<div class="tooltip">80%</div>
</div>
</div>-->
</br>
<div class="custom-sidebar-nav">
<ul>
<li><a href="#question" class=""><i class="fas fa-wallet"></i>Question & Answer <span></span></a></li>
<li><a href="#schedule"><i class="fas fa-hourglass-start"></i>Online Tutoring Demo  <span></span></a></li>
<li><a href="#products" class=""><i class="fa fa-clipboard-list"></i>My Products <span></span></a></li>

<li><a href="/" class=""><i class="fas fa-search"></i>Search Expert <span></span></a></li>
<li><a href="#thesis"><i class="fas fa-eye"></i>Editing Services <span></span></a></li>
<li><a href="#requestTutor"><i class="fas fa-search"></i>My Requirements <span></span></a></li>

</ul>
  
</div>
</br>
 
</div>

</div>
<div class="col-md-7 col-lg-8 col-xl-9">
<!--<span style="color:red;font-size:14px;"><b> Thank you for your Job Application with Homework Guru. We are glad to know that you would like to work with us. We will soon be contacting you for further discussions.</b></span></br></br>-->

<div class="row">
<div class="col-md-12">
<h4 class="mb-4"></h4>
<div class="card card-table">
    
<div class="card-body" id="notify" style="display:none">
<div class="table-responsive">
<table class="table table-hover table-center mb-0">
<thead>
<tr>
<th>Chat Type</th>
<th>Message Count</th>
</tr>
</thead>
<tbody>
<tr>
<td>Tutor Request Chat</td>
<td><span class="pending"><?=$count1;?></span></td>
</tr>
<tr>
<td>Question Chat</td>
 <td><span class="pending"><?=$count3;?></span></td>
</tr>
<tr>
<td>Editing Chat</td>
 <td><span class="pending"><?=$count2;?></span></td>
</tr>
<tr>
<td>Job Chat</td>
 <td><span class="pending"><?=$count4;?></span></td>
</tr>

</tbody>
</table>
</div>
</div>
    
    
    
    
<div class="card-body"  id="question" style="display:none">
<div class="table-responsive">
<table class="table table-hover table-center mb-0">
<thead>
<tr>

<th>TOPIC</th>
<th>GRADE</th>
<th class="text-center">DUE DATE</th>
<th class="text-center">DUE TIME</th>
<th class="text-center">POSTED ON</th>
<th class="text-center">FILES ATTACHED</th>
<th class="text-center">Tutor Requested(Chat)</th>
</tr>
</thead>
<tbody>
  <?php $sno=1; $grade	=	array('1'=>'Sophomore','2'=>'Junior','3'=>'Senior','4'=>'College','5'=>'University','6'=>'Graduation','7'=>'Doctoral Program/Dphil');
	if(!empty($subjects)){
		foreach($subjects as $subject){ ?> 
<tr>
<td>
<h2 class="table-avatar">
<?php echo $subject['Subject']['topics'];?>
</h2>
 </td>
<td><?php 
			$grade_id=$subject['Subject']['grade'];
			$result2 = mysqli_query($con, "SELECT * FROM grades where id=$grade_id");
								
								 $row2 = mysqli_fetch_array($result2);
								echo  $row2['name'];
								 ?></td>

<td class="text-center"><?php echo date("d-M-Y",strtotime($subject['Subject']['date']));?> </td>
<td class="text-center">
<?php echo $subject['Subject']['newtime'];?>
</td>
<td class="text-center"><span class="pending"><?php echo date("d-M-Y H:i:s",strtotime($subject['Subject']['created']));?></span></td>
<td class="text-center"><?php $fileName	=explode("#",$subject['Subject']['file']);	 for($j=0;$j<count($fileName);$j++){?>
			<b><?php if($fileName[$j] ==''){echo "NA";}else{ echo $this->html->link('Download Assignment','/users/downloadAssignment/'.$subject['Subject']['id'].'/'.$fileName[$j],array('title'=>'Download Assignment ('.$fileName[$j].')'));}?></b>
			<?php }?>
</td>
<td><?php 
			$subject_id=$subject['Subject']['id'];
		
			$res2 = mysqli_query($con, "SELECT * FROM question_chats where subject_id=$subject_id and reply_type='teacher' group by reply_from");
		
							while ($roww = mysqli_fetch_array($res2))  
{                           $tutor_id=$roww['reply_from'];
								 ?>
							
    <a href="<?php echo $this->Html->url('/Users/qchat?id='.$subject_id.'&tid='.$tutor_id); ?>" style="height:30px;width:30px;">
               <span id="group">
                 <button type="button" class="btn btn-primary">
                  <i class="fas fa-sms"></i></a>
					
              <?php } ?>   
              
</td>
</tr>
<?php $sno++;}?>
	<?php }else{?>
	
                    <tr>
						<td class="center" colspan="6">No List Found</td>
					</tr>
                    <?php } ?>   
</tbody>
</table>
</div>
</div>

<div class="card-body"  id="schedule" style="display:none">
<div class="table-responsive">
<table class="table table-hover table-center mb-0">
<thead>
<tr>

<th>TUTOR CONTACTED</th>
<th>TOPIC</th>

<th class="text-center">DEMO DATE</th>

<th class="text-center">MESSAGE</th>

    
</tr>
</thead>
<tbody>
  <?php $sno=1; $grades	=	array('1'=>'Sophomore','2'=>'Junior','3'=>'Senior','4'=>'College','5'=>'University','6'=>'Graduation','7'=>'Doctoral Program/Dphil');
  		$plans	=	array('10.00'=>'1 Hour Plan','20.00'=>'5 Hour Plan','30.00'=>'10 Hour Plan','40.00'=>'50 Hour Plan');
	if(!empty($schedule)){
		foreach($schedule as $trans){
			$image=$trans['tutors']['tutorImage'];
			$sched_id=$trans['Schedule']['id'];
			?>
<tr>
<td>
<h2 class="table-avatar">
<?php if(!empty($image)){?>
<a href="#" class="avatar avatar-sm me-2"><img class="avatar-img rounded-circle" src="<?php echo $this->Html->url('/img/images/tutorImage/'.$image); ?>" alt="User Image"></a>
<?php }else{ ?>
<a href="#" class="avatar avatar-sm me-2"><img class="avatar-img rounded-circle" src="<?php echo $this->Html->url('/'); ?>img/placeholder.png" alt="User Image"></a>
<?php 	
}?>
<a href="profile.html"><?php echo $trans['tutors']['name'];?><span><span class="__cf_email__" ></span></span></a>
</h2>
 </td>
<td><?php echo $trans['Schedule']['topic'];?></td>

<!--<td class="text-center"><?php// echo $trans['grades']['name'];?></td>-->
<td class="text-center">
<?php echo date('d-m-Y',strtotime($trans['Schedule']['tutiondate']));?>
</td>
<!--<td class="text-center"><span class="pending"><?php //echo $trans['Schedule']['time'];?></span></td>-->
<td class="text-center"><?php echo $trans['Schedule']['message'];?>
</td>
<?php $id=$trans['Schedule']['id'];
$tutor_id =  $trans['tutors']['id'];
?>
<td class="text-center"><!--<a href="<?php echo $this->Html->url('/Users/chat?id='.$id); ?>">View Chat<span><span class="__cf_email__" ></span></span></a>-->
               <!-- Wrapping the icon and badge -->
			   <a href="<?php echo $this->Html->url('/Users/chat?id='.$id.'&tid='.$tutor_id); ?>" style="height:70px;width:90px;">
               <span id="group">
                 <button type="button" class="btn btn-primary">
                  <i class="fas fa-sms"></i>
                 </button><?php $result2 = mysqli_query($con, "SELECT count(id) as count FROM demo_chats where demo_id=$sched_id and status=0 and reply_type='teacher'"); 
								 $row2 = mysqli_fetch_array($result2);
								$count=$row2['count'];
						
							if($count>0){
								?>
                 <span class="badge badge-light" style="color:red;font-size:15px;"><b><?php echo $count; ?></b></span>
						<?php 	} ?>
							
               </span></a>
</td>
</tr>
<?php $sno++;}?>
	<?php }else{?>
	
                    <tr>
						<td class="center" colspan="6">No List Found</td>
					</tr>
                    <?php } ?>  
</tbody>
</table>
</div>
</div>


<!-- order list -->

<div class="card-body"  id="products" style="display:none">
	<div class="table-responsive">
		<table class="table table-hover table-center mb-0">
			<thead>
				<tr>
				    <th class="text-center">TUTOR CONTACTED</th>
					<th class="text-center">PRODUCT TYPE</th>
					<!--<th class="text-center">PRODUCT NAME</th>-->
					<th class="text-center">DATE</th>
					<th class="text-center">MESSAGE</th>
				</tr> 
			</thead>
			<tbody>
			    	<?php $sno=1;
			    	if(!empty($schedule)){
		foreach($schedule as $trans){
			$image=$trans['tutors']['tutorImage'];
			$sched_id=$trans['Schedule']['id'];
			?>
<tr>
<td>
<h2 class="table-avatar">
<?php if(!empty($image)){?>
<a href="#" class="avatar avatar-sm me-2"><img class="avatar-img rounded-circle" src="<?php echo $this->Html->url('/img/images/tutorImage/'.$image); ?>" alt="User Image"></a>
<?php }else{ ?>
<a href="#" class="avatar avatar-sm me-2"><img class="avatar-img rounded-circle" src="<?php echo $this->Html->url('/'); ?>img/placeholder.png" alt="User Image"></a>
<?php 	
}?>
<a href="profile.html"><?php echo $trans['tutors']['name'];?><span><span class="__cf_email__" ></span></span></a>
</h2>
 </td>
<td><?php echo $trans['Schedule']['topic'];?></td>



<td class="text-center">
<?php echo date('d-m-Y',strtotime($trans['Schedule']['tutiondate']));?>
</td>

<td class="text-center"><?php echo $trans['Schedule']['message'];?>
</td>
<?php $id=$trans['Schedule']['id'];
$tutor_id =  $trans['tutors']['id'];
?>
<td class="text-center"><!--<a href="<?php echo $this->Html->url('/Users/chat?id='.$id); ?>">View Chat<span><span class="__cf_email__" ></span></span></a>-->
               <!-- Wrapping the icon and badge -->
			   <a href="<?php echo $this->Html->url('/Users/chat?id='.$id.'&tid='.$tutor_id); ?>" style="height:70px;width:90px;">
               <span id="group">
                 <button type="button" class="btn btn-primary">
                  <i class="fas fa-sms"></i>
                 </button><?php $result2 = mysqli_query($con, "SELECT count(id) as count FROM demo_chats where demo_id=$sched_id and status=0 and reply_type='teacher'"); 
								 $row2 = mysqli_fetch_array($result2);
								$count=$row2['count'];
						
							if($count>0){
								?>
                 <span class="badge badge-light" style="color:red;font-size:15px;"><b><?php echo $count; ?></b></span>
						<?php 	} ?>
							
               </span></a>
                </td>
                </tr>
                <?php $sno++; } 
                }
	
	    			 else{ ?>
	                    	<tr>
								<td class="center" colspan="6">No Products</td>
							</tr>
							
					
								<?php }
							 ?>
					</tbody>
</table>
</div>
</div>


<!-- order list end  -->


<div class="card-body"  id="thesis" style="display:none">
<div class="table-responsive">
<table class="table table-hover table-center mb-0">
<thead>
<tr>

<th>TOPIC</th>
<th>GRADE</th>
<th>SERVICE</th>

<th class="text-center">TYPE OF HELP</th>
<th class="text-center">DUE DATE</th>
<th class="text-center">POSTED ON</th>
<th class="text-center">FILES ATTACHED</th>
<th class="text-center">CHAT(TUTOR REQUESTED)</th>
</tr>
 
</thead>
<tbody>
 <?php $sno=1; $course_type	=	array('1'=>'Class I - X','2'=>'Class XI - XII','3'=>'Bachelors','4'=>'Masters','5'=>'Post Graduate Diploma','6'=>'PhD');
	
  if(!empty($thesiss)){
		foreach($thesiss as $thesis){?>
<tr>
<td>
<h2 class="table-avatar">
<?php echo $thesis['Thesis']['topics'];?>
</h2>
 </td>
<td><span><?php 
			$grade_id=$thesis['Thesis']['grade'];
			
			$result3 = mysqli_query($con, "SELECT * FROM grades where id=$grade_id");
								
								 $row3 = mysqli_fetch_array($result3);
								echo  $row3['name'];
								 ?></span>
			</td>
<td class="text-center">
<span></span><?php echo $thesis['Thesis']['title'];?>
</td>

<td class="text-center">
<?php echo $typesOfHelp[$thesis['Thesis']['TypesOfHelp']];?>
</td>
<td class="text-center"><?php echo date("d-M-Y",strtotime($thesis['Thesis']['date']));?> <?php echo $thesis['Thesis']['time'];?></td>
<td class="text-center"><span class="pending"><?php echo date("d-M-Y",strtotime($thesis['Thesis']['created']));?></span></td>
<td class="text-center">	<?php $fileName	=explode("#",$thesis['Thesis']['file']);	 for($j=0;$j<count($fileName);$j++){?>
			<b><?php if($fileName[$j] ==''){echo "NA";}else{ echo $this->html->link('Download Assignment','/users/downloadAssignment/'.$thesis['Thesis']['id'].'/'.$fileName[$j],array('title'=>'Download Assignment ('.$fileName[$j].')'));}?></b>
			<?php }?>
</td>
<td><?php 
			$theses_id=$thesis['Thesis']['id'];
		
			$res2 = mysqli_query($con, "SELECT * FROM editing_chats where theses_id=$theses_id and reply_type='teacher' group by reply_from");
		
							while ($roww = mysqli_fetch_array($res2))  
{                           $tutor_id=$roww['reply_from'];
								 ?>
							
    <a href="<?php echo $this->Html->url('/Users/echat?id='.$theses_id.'&tid='.$tutor_id); ?>" style="height:30px;width:30px;">
               <span id="group">
                 <button type="button" class="btn btn-primary">
                  <i class="fas fa-sms"></i></a>
              <?php } ?>   
              
</td>
</tr>
<?php $sno++;}?>
	<?php }else{?>
	
                    <tr>
						<td class="center" colspan="6">No List Found</td>
					</tr>
                    <?php } ?>
</tbody>
</table>
</div>
</div>


<div class="card-body"  id="requestTutor" style="display:none">
<div class="table-responsive">
<table class="table table-hover table-center mb-0">
<thead>
<tr>

<th>JOB TITLE</br>(click to view)</th>
<th>DESCRIPTION</th>
<th>SUBJECT</th>
<th>GRADE</th>
<th class="text-center">TYPE OF EXPERT</th>
<th class="text-center">DEADLINE</th>
<th class="text-center">JOB TYPE</th>
<th class="text-center">NO. OF EXPERT</th>
<th class="text-center">CURRENCY</th>
<th class="text-center">AMOUNT</th>
<th class="text-center">PRICE TYPE</th>
<th class="text-center">LANGUAGE</th>
<th class="text-center">CHAT(TUTOR REQUESTED)</th>
<th class="text-center">FILES ATTACHED</th>
</tr>
 
</thead>
<tbody>
 <?php $sno=1; $course_type	=	array('1'=>'Class I - X','2'=>'Class XI - XII','3'=>'Bachelors','4'=>'Masters','5'=>'Post Graduate Diploma','6'=>'PhD');
	
  if(!empty($requestTutor)){
		foreach($requestTutor as $req){
		$id=$req['RequestTutor']['id'];
		?>
<tr>
<td>
<h2 class="table-avatar"><a href="<?php echo $this->Html->url('/tutor-jobs/'.$id); ?>">
<?php echo $req['RequestTutor']['job_title'];?></a>
</h2>
 </td>
 <td>
<h2 class="table-avatar">
<?php $string= $req['RequestTutor']['job_description'];
$string_fetch = substr($string,0,30);
echo $string_fetch.'....';
?>
</h2>
 </td>
  <td>
<h2 class="table-avatar">
<?php echo $req['RequestTutor']['subject'];?>
</h2>
 </td>
<td><span><?php echo $req['grades']['name'];?>
</span>
			</td>
<td class="text-center">
<span class="pending"><?php echo $req['RequestTutor']['expert_type'];?>
</span>
</td>
<td class="text-center"><?php echo date("d-M-Y",strtotime($req['RequestTutor']['deadline']));?></td>
<td class="text-center">
<span></span><?php echo $req['RequestTutor']['job_type'];?>

</td>
<td class="text-center">
<span></span><?php echo $req['RequestTutor']['no_of_expert'];?>

</td>
<td class="text-center">
<span></span><?php echo $req['RequestTutor']['currency'];?>

</td>
<td class="text-center">
<span></span><?php echo $req['RequestTutor']['amount'];?>

</td>
<td class="text-center">
<span></span><?php echo $req['RequestTutor']['price_type'];?>

</td>
<td class="text-center">
<span></span><?php echo $req['RequestTutor']['language'];?>

</td>
<td><?php 
			$reqtutor_id=$req['RequestTutor']['id'];
		
			$res2 = mysqli_query($con, "SELECT * FROM reqtutor_chats where req_tutor_id=$reqtutor_id and reply_type='teacher' group by reply_from");
		
							while ($roww = mysqli_fetch_array($res2))  
{                           $tutor_id=$roww['reply_from'];
								 ?>
							
    <a href="<?php echo $this->Html->url('/Users/rtchat?id='.$reqtutor_id.'&tid='.$tutor_id); ?>" style="height:30px;width:30px;">
               <span id="group">
                 <button type="button" class="btn btn-primary">
                  <i class="fas fa-sms"></i></a>
              <?php } ?>   
              
</td>
<td class="text-center">	<?php $fileName	=$req['RequestTutor']['document']; ?>
			<b><?php if($fileName ==''){echo "NA";}else{ echo $this->html->link('Download Assignment','/requesttutor/'.$fileName);}?></b>
		
</td>
</tr>
<?php $sno++;}?>
	<?php }else{?>
	
                    <tr>
						<td class="center" colspan="6">No List Found</td>
					</tr>
                    <?php } ?>
</tbody>
</table>
</div>
</div>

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
<?php   echo $this->form->create('User', array('action' => 'profilepic','id'=>"formAboutMe","enctype"=>"multipart/form-data"));?>
           <div class="hours-info">
<div class="row form-row hours-cont">
<div class="col-12 col-md-10">
<div class="row form-row">
<div class="col-12 col-md-6">
<div class="form-group">
<label>Profile Pic</label>
<input type="file" id="photo" name="photo">
<input type="hidden" id="userid" name="userid" value="<?php echo $userid; ?>">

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
<?php   echo $this->form->create('User', array('action' => 'addResume','id'=>"formMyResume","enctype"=>"multipart/form-data"));?>
           <div class="hours-info">
<div class="row form-row hours-cont">
<div class="col-12 col-md-10">
<div class="row form-row">
<div class="col-12 col-md-6">
<div class="form-group">
<label>Profile Pic</label>
<input type="file" id="resume" name="resume">
<input type="hidden" id="userid" name="userid" value="<?php echo $userid; ?>">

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

<script type="text/javascript"> 
      $(document).ready(function()
      {  
         $("#question").click(function() {
         $("#question_box").style.display="block";
         });  
       });      
   </script>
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