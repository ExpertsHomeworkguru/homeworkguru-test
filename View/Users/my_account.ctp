<?php  ?>

<?php 
$con = mysqli_connect("localhost","homewzzm_testfordb","yWK%8Dtgf=ov", "homewzzm_testDBS"); ?>

<div class="box bgwhttrans shd p3 brdot brdrd3px mrgauto ml4 w784">
        <div class="w100p bggry"> 
          
          <!--  <div class="title ff2 bg_tlt">User Registration Form
        

          </div>--> 
          
          <!-- box start close-->
          <div class="frmbx pl0imp" id="formbx"> 
            
            <!-- left-->
            <div class="fl">
             <!-- <div class="userpic  fl">
                <div class="imgbx brdot"><img src="img/sam.jpg"/></div>
              </div>
              <div class="cb2"></div>-->
              <ul class="usertab">
                <!--<li class="usericon"><?php echo ucfirst($user['User']['fname']);?>&nbsp; <?php echo ucfirst($user['User']['lname']);?></li>
                <li class="emailicon"><?php echo $user['User']['email'];?></li>
                <li class="mobileicon"><?php echo $user['User']['phone'];?></li>
              <li class="editicon"><?php echo $this->html->link('Edit','/users/editProfile/'.$user['User']['id'],array('title'=>'Edit'));?></li>-->
			  
			  
				<li>Username</li>
                <li class="data"><div class="">Mr./Ms.</div><?php echo ucfirst($user['User']['fname']);?></li>
				<li>Phone Number</li>
				<li class="data"><div class="phngry"></div><?php echo $user['User']['phone'];?></li>
				<!-- <li>Edit Profile</li>
              <li class="data"> <div class="editicon"></div> <?php //echo $this->html->link('Edit Profile','/users/editProfile/'.$user['User']['id'],array('title'=>'Edit Profile'));?> </li>
			  -->
			  
			  
			  </ul>
			  
			  
			  
			  
			  
              <div class="cb2"></div>
             
            </div>
            <!-- left close-->
            
            <div class="fl ml3 w580 bgwht brdrd1">
              <div class="p1">
                <ul class="tbbx fl" id="test">
                 <?php if(!empty($_REQUEST['type'])){
					$type=$_REQUEST['type'];
					if($type=='question'){?>
					<li class="active" id="emailClick">Email Based</li>
                  <li id="onlineClick">Online Tutoring  </li>
				  <li id="thesisClick">Services </li>
				<?php	} 
				elseif($type=='schedule'){?>
					<li id="emailClick">Email Based</li>
                  <li class="active" id="onlineClick">Online Tutoring  </li>
				  <li id="thesisClick">Services </li>
				<?php }
				elseif($type=='thesis'){ ?>
				<li id="emailClick">Email Based</li>
                  <li  id="onlineClick">Online Tutoring  </li>
				  <li class="active" id="thesisClick">Services </li>
			<?php
					} 
				}
				else{
			?>
               <li class="active" id="emailClick">Email Based</li>
                  <li  id="onlineClick">Online Tutoring  </li>
				  <li  id="thesisClick">Services </li>
				<?php } ?>
                </ul>
                <div class="cb2"></div>
                
                <!-- box 1-->
                <div class="brdrd3px  brdot">
                  <div class="cb"></div>
                  <div class="p1"><div id="email" class="ovfx">
                	<table border="1" cellspacing="0" cellpadding="0" class="imagetable bgwht">
  <tr>
    
    <th>Topic</th>
    <th>Grade</th>
    <th class="ddate">Due Date</th>
	<th>Due Time</th>
	<th>Posted On</th>
	<!--<th>Attachment</th>-->
	<th>Files Attached</th>
  </tr>
  <?php	$i=1;   $grade	=	array('1'=>'Sophomore','2'=>'Junior','3'=>'Senior','4'=>'College','5'=>'University','6'=>'Graduation','7'=>'Doctoral Program/Dphil');
	if(!empty($subjects)){
		foreach($subjects as $subject){?>
		
			<tr <?php if ($i%2){?> class="alt"<?php } ?>>
			<td><?php echo $subject['Subject']['topics'];?></td>
			
			<td><?php 
			$grade_id=$subject['Subject']['grade'];
			$result2 = mysqli_query($con, "SELECT * FROM grades where id=$grade_id");
								
								 $row2 = mysqli_fetch_array($result2);
								echo  $row2['name'];
								 ?>
			
			</td>
			<td class="ddate"><div><?php echo date("d-M-Y",strtotime($subject['Subject']['date']));?> <div></td>
			<td><?php echo $subject['Subject']['newtime'];?></td>
			<td><div><?php echo date("d-M-Y H:i:s",strtotime($subject['Subject']['created']));?></div></td>
			<!--<td><strong><?php #echo str_replace("#","&nbsp | &nbsp ",$subject['Subject']['file']);?></strong></td>-->
			<td align="justify">
			<?php $fileName	=explode("#",$subject['Subject']['file']);	 for($j=0;$j<count($fileName);$j++){?>
			<b><?php if($fileName[$j] ==''){echo "NA";}else{ echo $this->html->link('Download Assignment','/users/downloadAssignment/'.$subject['Subject']['id'].'/'.$fileName[$j],array('title'=>'Download Assignment ('.$fileName[$j].')'));}?></b>
			<?php }?>
			</td>
			</tr>
	<?php $i++;}?>
	<?php }else{?>
	
	<tr><td colspan="6" align="center">
	<b>No Question Posted</b>
	<?php }?></td>
  </tr>
  
</table>
<?php //echo $this->Paginator->prev('<< Previous '); ?>
<?php //echo $this->Paginator->numbers(); ?> <!--|-->
<?php //echo $this->Paginator->next('  Next >>'); ?> 
</div>
<div id="online" style="display:none">

<table width="100%" border="1" cellspacing="0" cellpadding="0" class="imagetable bgwht">
  <tr>
    <th>SNO</th>
    <th>Tutor Contacted</th>
   	<th>Topic</th>
	<th>Grade</th>
	<th>Demo Date</th>
	<th>Demo Time</th>
	<th>Message</th>
  </tr>
  <?php $i=1; $grades	=	array('1'=>'Sophomore','2'=>'Junior','3'=>'Senior','4'=>'College','5'=>'University','6'=>'Graduation','7'=>'Doctoral Program/Dphil');
  		$plans	=	array('10.00'=>'1 Hour Plan','20.00'=>'5 Hour Plan','30.00'=>'10 Hour Plan','40.00'=>'50 Hour Plan');
	if(!empty($schedule)){
		foreach($schedule as $trans){?>
			<tr <?php if ($i%2){?> class="alt"<?php } ?>>
			<td><?php echo $i;?></td>
			<td><?php echo $trans['tutors']['name'];?></td>
			<td><?php echo $trans['Schedule']['topic'];?></td>
			<td><?php echo $trans['grades']['name'];?></td>
			<td><?php echo date('d-m-Y',strtotime($trans['Schedule']['tutiondate']));?></td>
			<td><?php echo $trans['Schedule']['time'];?></td>
			<td><?php echo $trans['Schedule']['message'];?></td>
			
			</td>
			</tr>
	<?php $i++;}?>
	
	<?php }else{?>
	
	<tr><td colspan="6" align="center">
	<b>No Tutoring Package Purchased</b>
	<?php }?></td>
  </tr>
</table><div id="online">
<?php if(!count($transaction)>9){?>
<?php //echo $this->Paginator->prev('< Previous'); ?>
<?php //echo $this->Paginator->numbers(); ?>
<?php //echo $this->Paginator->next('Next >'); ?> 
<?php }?></div></div>
<div id="thesis" class="ovfx" style="display:none">
<table border="1" cellspacing="0" cellpadding="0" class="imagetable bgwht">
  <tr>
    
    <th>Subject</th>
    <th>Help Details</th>
    <th class="ddate">Due Date</th>
	<th>Type of help</th>
	<th>Posted On</th>
	<th>Files Attached</th>
  </tr>
  <?php	$i=1;   
  $course_type	=	array('1'=>'Class I - X','2'=>'Class XI - XII','3'=>'Bachelors','4'=>'Masters','5'=>'Post Graduate Diploma','6'=>'PhD');
	
  if(!empty($thesiss)){
		foreach($thesiss as $thesis){?>
			<tr <?php if ($i%2){?> class="alt"<?php } ?>>
			<td><?php echo $thesis['Thesis']['topics'];?></td>
			<td>
			<span><b>Grade : </b><?php 
			$grade_id=$thesis['Thesis']['grade'];
			
			$result3 = mysqli_query($con, "SELECT * FROM grades where id=$grade_id");
								
								 $row3 = mysqli_fetch_array($result3);
								echo  $row3['name'];
								 ?></span>
			<div><span><b>Title :</b> </span><?php echo $thesis['Thesis']['title'];?></div>
			
			</td>
			<td class="ddate"><div><?php echo date("d-M-Y",strtotime($thesis['Thesis']['date']));?> <?php echo $thesis['Thesis']['time'];?><div></td>
			
			<td><div><?php echo $typesOfHelp[$thesis['Thesis']['TypesOfHelp']];?>
			<td><?php echo date("d-M-Y",strtotime($thesis['Thesis']['created']));?></td></div></td>
			<td align="justify">
			<?php $fileName	=explode("#",$thesis['Thesis']['file']);	 for($j=0;$j<count($fileName);$j++){?>
			<b><?php if($fileName[$j] ==''){echo "NA";}else{ echo $this->html->link('Download Assignment','/users/downloadAssignment/'.$thesis['Thesis']['id'].'/'.$fileName[$j],array('title'=>'Download Assignment ('.$fileName[$j].')'));}?></b>
			<?php }?>
			</td>
			</tr>
	<?php $i++;}?>
	<?php }else{?>
	
	<tr><td colspan="6" align="center">
	<b>No Question Posted</b>
	<?php }?></td>
  </tr>
  
</table>
<?php //echo $this->Paginator->prev('<< Previous '); ?>
<?php //echo $this->Paginator->numbers(); ?> <!--|-->
<?php //echo $this->Paginator->next('  Next >>'); ?> 
</div>
</div>
</div>
				  </div>
                </div>
                <div class="cb3"></div>
                <!-- box 1-->
                <div class="cb"></div>
              </div>
              <div class="cb"></div>
            </div>
            <div class="cb"></div>
          </div>
          <div class="cb"></div>
        </div>
        <div class="cb"></div>
      </div>
<script type="text/javascript">
$(document).ready(function(){
		     var select=$("#test li.active").attr('id');
			//alert(select);
			if(select =='onlineClick'){
			$("#emailClick").removeClass('active');
			$("#thesisClick").removeClass('active');
			$("#online").show("slow").siblings().hide("slow");
			}
			else if(select =='emailClick'){
			 $("#thesisClick").removeClass('active');
			  $("#onlineClick").removeClass('active');
			  $("#email").show("slow").siblings().hide("slow");	
			}
			else if(select =='thesisClick'){
			$("#onlineClick").removeClass('active');
			  $("#emailClick").removeClass('active');
			  $("#thesis").show("slow").siblings().hide("slow");	
			}
		    $("#onlineClick").click(function () {
		      $("#onlineClick").addClass('active');
			  $("#emailClick").removeClass('active');
			  $("#thesisClick").removeClass('active');
			 $("#online").show("slow").siblings().hide("slow");
		    });
			
			 $("#emailClick").click(function () {
		      $("#emailClick").addClass('active');
			  $("#thesisClick").removeClass('active');
			  $("#onlineClick").removeClass('active');
			  $("#email").show("slow").siblings().hide("slow");
		    });
			$("#thesisClick").click(function () {
		      $("#thesisClick").addClass('active');
			  $("#onlineClick").removeClass('active');
			  $("#emailClick").removeClass('active');
			  $("#thesis").show("slow").siblings().hide("slow");
		    });
		
		  });
</script>