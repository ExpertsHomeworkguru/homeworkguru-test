
<?php
	//$qualification	=	array('1'=>'Sophomore','2'=>'Junior','3'=>'Senior','4'=>'College','5'=>'University','6'=>'Graduation','7'=>'Doctoral Program/Dphil');	
	$qualification	=	array('1'=>'Under Graduate','2'=>'Graduate','3'=>'Post Graduate','4'=>'Doctrate');	
?>
<div></div>
<table  width="100%" border="0" align="center" cellpadding="0" cellspacing="0" id="testid">
<tr>

<td align="justify"><?php echo $this->Paginator->sort('image');?></td>
<td align="justify"><?php echo $this->Paginator->sort('Personal Detail');?></td>
<td align="justify"><?php echo $this->Paginator->sort('qualification');?></td>
<td align="justify"><?php echo $this->Paginator->sort('Profile');?></td>
<td align="justify"><?php echo $this->Paginator->sort('Experience');?></td>
<td align="justify"><?php echo $this->Paginator->sort('Job Id');?></td>
<td align="justify"><?php echo $this->Paginator->sort('Location');?></td>

<td align="justify"><?php echo $this->Paginator->sort('status')?></td>

</tr>
 <tr>
   <?php 
   
    require_once APP . 'Vendor/connection.php';

   
   
        
        
        
 function sessionMap($v)
 {
	 $sessionOptions = array(1 => 'Skype', 'Zoom', 'Google Hangout','Email');
 return($sessionOptions[$v]);
 }  

   $i=1; foreach($page as $row):?>
		 <?php
		 $tGrade = ""; 
		 if($row['Tutor']['grade']!=""){
			$grade_arr = explode(",",trim($row['Tutor']['grade']));		 
			$tGradeArray = array();
			if(count($grade_arr)>0){
			   foreach($grade_arr as $grade){
				   if($grades[$grade]){
					$tGradeArray[]=$grades[$grade];
				   }
				   
				}
			}
			$tGrade = implode(", ",$tGradeArray);	
		 }
		 		 
		 $tSubjectsArr = array();
		 if(count($row['Tutorsubject'])>0){
			 foreach($row['Tutorsubject'] as $tSub){
				if($tSub["subject"] !="Enter Subject"){
					$tSubjectsArr[] = $tSub["subject"];
				}
			 }
		 }
		 $tSubjects = implode(",",$tSubjectsArr);
		 $tDegree = "";
		 if($row['Tutor']['degree'] != ""){
			$tDegree = $degree[$row['Tutor']['degree']];
		 }else if($row['Tutor']['qualification'] != ""){
			$tDegree = $qualification[$row['Tutor']['qualification']];
		 }
		 $tutorImage =  $row['Tutor']['tutorImage']?$row['Tutor']['tutorImage']:"tutorDefault.jpeg";
		 if ($i % 2!= 0) # An odd row
              $rowColor = "#033658";
               else # An even row
			   $rowColor = "#004675";
			   
			 
		$sessDeliveryStr = "";
		if($row['Tutor']['sessionDelivery']){
			$sessDelivery = $row['Tutor']['sessionDelivery'];
			$sessDeliveryArr =  explode(",",$sessDelivery);
			$sessDeliveryArr = array_map("sessionMap",$sessDeliveryArr);
			$sessDeliveryStr  = implode(",",$sessDeliveryArr);
		}
		
		
		
        $tutor_id = $row["Tutor"]["id"];
        $result2 = mysqli_query($con, "SELECT Job_Id FROM tutors where id=$tutor_id");
        $row2 = mysqli_fetch_array($result2);
        $job_id = $row2["Job_Id"];

?>

	    <?php echo '<tr bgcolor="' . $rowColor . '">';?>
		<td align="justify" ><div class="adminTutorImage"><?php echo $this->Html->image("images/tutorImage/".$tutorImage,array('class'=>'img-fluid','alt' => 'Expert')); ?></div></td>
		<td align="justify"><p>
		    
		    <?php 
		    if($row['Tutor']['institute_name']) { 
		        echo ucfirst($row['Tutor']['institute_name'])."<br> (".ucfirst($row['Tutor']['name']).")";
		    } else{
		        echo ucfirst($row['Tutor']['name']);
		    }
		    ?>
		    </p>
		<p><?php echo $row['Tutor']['email']; ?></p>
		<p><?php echo $row['Tutor']['phone']; ?></p>
	     </td>
        <td align="justify"><?php echo $tDegree; ?></td>
		<td align="justify">
		<p>	<?php if($tGrade){?>
				<span>Grade : </span>
			<?php echo $tGrade; ?>
			<?php } ?></p>
			<?php if(isset($row['Tutor']['department']) && !empty($row['Tutor']['department'])){ ?>		
		<p>
			<span>Department: </span>
			<?php echo $row['Tutor']['department']?$departments[$row['Tutor']['department']]:""; ?>
		</p>
		<?php } ?>
		<?php if(isset($row['Tutor']['stream']) && !empty($row['Tutor']['stream'])){ ?>		
		<p>
			<span>Course: </span>
			<?php echo $row['Tutor']['stream']?$streams[$row['Tutor']['stream']]:""; ?>
		</p>
		<?php } ?>
		<p>	<?php if($tSubjects){?>
				<span>Subject : </span>
			<?php echo trim($tSubjects); ?>
			<?php } ?></p>
	</td>
	<td align="justify">
	<p><span>Academic :</span><?php echo $row['Tutor']['academicExp']?$row['Tutor']['academicExp']."years":"No"; ?></p>	
	<p><span>Industry :</span><?php echo $row['Tutor']['industryExp']?$row['Tutor']['industryExp']."years":"No"; ?></p>
		</td>
		
		<td align="justify">
		    <p><?php  echo $job_id;?></p>
		    </td>
		
	<td align="justify">
	    	<p><?php echo ucfirst($row['Tutor']['tutor_city']); ?></p>	
		<p><?php echo ucfirst($row['Tutor']['location_city']); ?></p>
		
		<?php $pincode = isset($pincodeData[$row['Tutor']['id']]) ? $pincodeData[$row['Tutor']['id']] : ""; ?>
        <p><?php echo htmlspecialchars($pincode, ENT_QUOTES, 'UTF-8'); ?></p>

		</td>
        <!-- <td align="justify"><?php if($row['Tutor']['file'] ==""){ echo "No-file";}else{ echo $this->html->link('Download-Resume','/admin/pages/downloadTutor/'.$row['Tutor']['id'],array('title'=>'Download Resume'));}?></td> -->
	
		<td align="justify">
		    		<p><?php if($row['Tutor']['subscription'] =="1"){ echo "Premium";}else{ echo '';}?></p>	
		<p><?php if($row['Tutor']['file'] ==""){ echo "";}else{ echo $this->html->link('DownloadResume','/admin/pages/downloadTutor/'.$row['Tutor']['id'],array('title'=>'Download Resume'));}?></p>	
		<p><?php if($row['Tutor']['status'] == 1 || $row['Tutor']['status'] == 2){?>
			<div id="post">
			</div>
			<?php echo $this->html->link('Active','/admin/pages/enableTutor/'.$row['Tutor']['id'].'/0',array('title'=>'Active'));
			$options = array('url' => 'enable/'.$row['Tutor']['id'].'/0', 'update' => 'content');
 			 }else {
			?>
			<div id="post">
			</div>
			<?php  echo $this->html->link('InActive','/admin/pages/enableTutor/'.$row['Tutor']['id'].'/1');
			$options = array('url' => 'enable/'.$row['Tutor']['id'].'/1', 'update' => 'content',array('title'=>'InActive'));
 			}?></p>
		<p><?php echo $this->html->link('Delete','/admin/pages/deleteTutor/'.$row['Tutor']['id']); ?></p></td>
       <?php echo '</tr>';?>
	  
	     <?php $i++; endforeach;?>
  </tr>
</table>
<div style="text-align:center">
<?php echo $this->Paginator->prev('<< Previous'); ?>
<?php echo $this->Paginator->numbers(); ?>
<?php echo $this->Paginator->next('Next >>'); ?> 
</div>