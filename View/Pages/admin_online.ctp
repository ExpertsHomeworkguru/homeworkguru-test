<?php
 App::import('Vendor', 'connection'); 

	//$qualification	=	array('1'=>'Sophomore','2'=>'Junior','3'=>'Senior','4'=>'College','5'=>'University','6'=>'Graduation','7'=>'Doctoral Program/Dphil');	
	$qualification	=	array('1'=>'Under Graduate','2'=>'Graduate','3'=>'Post Graduate','4'=>'Doctrate');	
?>
   <?php echo $this->element('inc/searchformadmin',array('totalCount' => $totalCount,'grade'=>$grade,
    'subject'=>$subject,'subjectAndStream'=>$subjectAndStream));?>
<div></div>
<table  width="100%" border="0" align="center" cellpadding="0" cellspacing="0" id="testid">
<tr>

<td align="justify"><?php echo $this->Paginator->sort('image');?></td>
<td align="justify"><?php echo $this->Paginator->sort('Personal Detail');?></td>
<td align="justify"><?php echo $this->Paginator->sort('qualification');?></td>
<td align="justify"><?php echo $this->Paginator->sort('Profile');?></td>
<td align="justify"><?php echo $this->Paginator->sort('Experience');?></td>

<td align="justify"><?php echo $this->Paginator->sort('Services');?></td>
<td align="justify"><?php echo $this->Paginator->sort('status')?></td>

</tr>
 <tr>
   <?php 
 function sessionMap($v)
 {
	 $sessionOptions = array(1 => 'Skype', 'Zoom', 'Google Hangout','Email');
 return($sessionOptions[$v]);
 }  
   $i=1; foreach($tutors as $row):
 
   ?>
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
		

?>
	    <?php echo '<tr bgcolor="' . $rowColor . '">';?>
		<td align="justify" ><div class="adminTutorImage"><?php echo $this->Html->image("images/tutorImage/".$tutorImage,array('class'=>'img-fluid','alt' => 'Expert')); ?></div></td>
		<td align="justify"><p><?php echo ucfirst($row['Tutor']['name']); ?></p>
		<p><?php echo	$row['Tutor']['email']; ?></p>
		<p><?php echo   $row['Tutor']['phone']; ?></p>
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
		<p>	<?php if($row['Tutorsubject']['subject']){?>
				<span>Subject : </span>
			<?php echo trim($row['Tutorsubject']['subject']); ?>
			<?php }
			else{ ?>
			<span>Subject : </span>
			<?php 
			$con = mysqli_connect("localhost","homewzzm_testfordb","yWK%8Dtgf=ov", "homewzzm_testDBS");
			$result = mysqli_query($con, "SELECT subject FROM tutorsubjects WHERE tutor_id=".$row['Tutor']['id']);
			 ?>
			<?php $k=0; $mys=array(); while($row = mysqli_fetch_assoc($result)) {
			
						array_push($mys,$row['subject']);
						   
							 $k++;				
			 }
			$subjects=implode(',',$mys);
			 ?> 
		<?php 	
				echo $subjects;
			}
			

			?></p>
	</td>
	<td align="justify">
	<p><span>Academic :</span><?php echo $row['Tutor']['academicExp']?$row['Tutor']['academicExp']."years":"No"; ?></p>	
	<p><span>Industry :</span><?php echo $row['Tutor']['industryExp']?$row['Tutor']['industryExp']."years":"No"; ?></p>
		</td>
		
	<!--<td align="justify">-->
	<!--	<p><?php// echo ucfirst($row['Tutor']['city']); ?></p>	-->
	<!--	<p><?php //echo ucfirst($row['Tutor']['state']); ?></p>-->
	<!--	<p><?php //echo $country_array[$row['Tutor']['country']]; ?></p>-->
	<!--	</td>-->
        <!-- <td align="justify"><?php if($row['Tutor']['file'] ==""){ echo "No-file";}else{ echo $this->html->link('Download-Resume','/admin/pages/downloadTutor/'.$row['Tutor']['id'],array('title'=>'Download Resume'));}?></td> -->
		<td align="justify">
	<p><span>Type  :</span><?php 
	if(isset($row['Tutor']['helpType']) && !empty($row['Tutor']['helpType'])){
		if($row['Tutor']['helpType'] == 1){
			echo "Online";
		}else if($row['Tutor']['helpType'] == 2){
			echo "Academic";
		}else{
			echo "Nil";
		}
	}else{
		echo "Nil";
	}
	 ?></p>	
	<p><span>Have Pen/Tablet :</span><?php echo ($row['Tutor']['havPenTablet'] == 1)?"Yes":"No"; ?></p>
	<p><span>SessionDelivery:</span><?php echo ($sessDeliveryStr!="")?$sessDeliveryStr:"Nil"; ?></p>
		</td>	
		
		<td align="justify">
		<p><?php if($row['Tutor']['file'] ==""){ echo "";}else{ echo $this->html->link('DownloadResume','/admin/pages/downloadTutor/'.$row['Tutor']['id'],array('title'=>'Download Resume'));}?></p>	
		<p><?php if($row['Tutor']['status'] == 1){?>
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