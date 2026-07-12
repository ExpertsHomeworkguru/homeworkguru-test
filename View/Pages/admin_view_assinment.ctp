<div></div>
<?php $con = mysqli_connect("localhost","homewzzm_testfordb","yWK%8Dtgf=ov", "homewzzm_testDBS"); ?> 
<table  width="100%" border="0" align="center" cellpadding="0" cellspacing="0" id="testid">
 <thead>
            <tr>
                <td><?php echo $this->Paginator->sort('Slno');?></td>
				 <td><?php echo $this->Paginator->sort('username');?></td>
                <td><?php echo $this->Paginator->sort('topics');?></td>
                <td><?php echo $this->Paginator->sort('grade');?></td>
                <td><?php echo $this->Paginator->sort('Deadline Due Date');?></td>
                <td><?php echo $this->Paginator->sort('Due Time');?></td>
                <td><?php echo $this->Paginator->sort('title');?></td>
				<td><?php echo $this->Paginator->sort('Email');?></td>
				<td><?php echo $this->Paginator->sort('Country');?></td>
				<td><?php echo $this->Paginator->sort('Customer Id');?></td>
				<td><?php echo $this->Paginator->sort('Date');?></td>
				<td><?php echo 'Download';?></td>
                
                <td><?php echo __('Status');?></td>
				<td><?php echo __('Delete');?></td>
            </tr>
        </thead>


 <tr>
   <?php $i=1; foreach($page as $row):?>
		 <?php  if ($i % 2!= 0) # An odd row
              $rowColor = "#033658";
               else # An even row
               $rowColor = "#004675"; ?>
	    <?php echo '<tr bgcolor="' . $rowColor . '">';?>
   
        <td align="justify" ><?php echo $i; ?></td>
       	<td align="justify"><?php echo ucfirst($row['User']['fname'])."&nbsp;".ucfirst($row['User']['lname']);?></td>
        <td align="justify"><?php echo ucfirst($row['Subject']['topics']);?></td>
		<td align="justify"><?php $grade_id= $row['Subject']['grade']; 
		$result2 = mysqli_query($con, "SELECT * FROM grades where id=$grade_id");
								
								 $row2 = mysqli_fetch_array($result2);
								echo  $row2['name'];
								 ?>
		</td>
        <td align="justify"><?php echo date('d-m-Y',strtotime($row['Subject']['date'])); ?></td>
        <td align="justify"><?php echo $row['Subject']['newtime']; ?></td>
		<td align="justify"><?php echo $row['Subject']['title']; ?></td>
		<td align="justify"><?php echo $row['User']['email']; ?></td>
		<td align="justify"><?php $country_id= $row['User']['country']; 
		$result = mysqli_query($con, "SELECT * FROM countries where country_id='$country_id'");
								
								 $roww2 = mysqli_fetch_array($result);
								echo  $roww2['country_name'];
								 ?></td>
		<td align="justify"><?php echo $row['User']['id']; ?></td>
		<td align="justify"><?php echo date('d-m-Y H:i:s',strtotime($row['Subject']['created'])); ?></td>
		<td align="justify"><?php echo $this->html->link('Download Assignment','/admin/pages/downloadAssignment/'.$row['Subject']['id'],array('title'=>'Download Assignment'));?></td>
		 <td align="justify"><?php if($row['Subject']['status'] == 1){?>
			<div id="post">
			</div>
			<?php echo $this->html->link('Active','/admin/pages/enablePage/'.$row['Subject']['id'].'/0',array('title'=>'Active'));
			$options = array('url' => 'enable/'.$row['Subject']['id'].'/0', 'update' => 'content');
 			 }else {
			?>
			<div id="post">
			</div>
			<?php  echo $this->html->link('InActive','/admin/pages/enablePage/'.$row['Subject']['id'].'/1');
			$options = array('url' => 'enable/'.$row['Subject']['id'].'/1', 'update' => 'content',array('title'=>'InActive'));
 			}?>
		</td>
		<td align="center"><?php echo $this->html->link('Delete','/admin/pages/deleteAssignment/'.$row['Subject']['id']); ?></td>
       <?php echo '</tr>';?>
	  
	     <?php $i++; endforeach;?>
  </tr>
</table><div style="text-align:center">
<?php echo $this->Paginator->prev('� Previous'); ?>
<?php echo $this->Paginator->numbers(); ?>
<?php echo $this->Paginator->next('Next �'); ?> 
</div>