<?php //$con = mysqli_connect("localhost", "root","", "homework"); 
require_once APP . 'Vendor/connection.php';

?>
<div></div>
<table  width="100%" border="0" align="center" cellpadding="0" cellspacing="0" id="testid">
 <thead>
            <tr>
                <td><?php echo $this->Paginator->sort('Slno');?></td>
				 <td><?php echo $this->Paginator->sort('username');?></td>
                <td><?php echo $this->Paginator->sort('topics');?></td>
                <td><?php echo $this->Paginator->sort('grade');?></td>
                <td><?php echo $this->Paginator->sort('date');?></td>
                <td><?php echo $this->Paginator->sort('title');?></td>
                <td><?php echo $this->Paginator->sort('Course');?></td>
                <td><?php echo $this->Paginator->sort('help');?></td>
				<td><?php echo $this->Paginator->sort('email');?></td>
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
        <td align="justify"><?php echo ucfirst($row['Thesis']['topics']);?></td>
		<td align="justify"><?php 
			$grade_id=$row['Thesis']['grade'];
			
			$result3 = mysqli_query($con, "SELECT * FROM grades where id=$grade_id");
								
								 $row3 = mysqli_fetch_array($result3);
								echo  $row3['name'];
								 ?></td>
        <td align="justify"><?php echo $row['Thesis']['date']; ?></td>
		<td align="justify"><?php echo $row['Thesis']['title']; ?></td>
        <td align="justify"><?php echo $courseData[$row['Thesis']['course']]; ?></td>
		<td align="justify"><?php echo $typesOfHelp[$row['Thesis']['TypesOfHelp']]; ?></td>
        <td align="justify"><?php echo @$row['User']['email']; ?></td>
		<td align="justify"><?php echo $this->html->link('Download Assignment','/users/downloadAssignment/'.$thesis['Thesis']['id'].'/'.$row['Thesis']['file'],array('title'=>'Download Assignment ('.$row['Thesis']['file'].')')); ?></td>
		 <td align="justify"><?php if($row['Thesis']['status'] == 1){?>
			<div id="post">
			</div>
			<?php echo $this->html->link('Active','/admin/pages/enablePage/'.$row['Thesis']['id'].'/0',array('title'=>'Active'));
			$options = array('url' => 'enable/'.$row['Thesis']['id'].'/0', 'update' => 'content');
 			 }else {
			?>
			<div id="post">
			</div>
			<?php  echo $this->html->link('InActive','/admin/pages/enablePage/'.$row['Thesis']['id'].'/1');
			$options = array('url' => 'enable/'.$row['Thesis']['id'].'/1', 'update' => 'content',array('title'=>'InActive'));
 			}?>
		</td>
		<td align="center"><?php echo $this->html->link('Delete','/admin/pages/deleteAssignment/'.$row['Thesis']['id']); ?></td>
       <?php echo '</tr>';?>
	  
	     <?php $i++; endforeach;?>
  </tr>
</table><div style="text-align:center">
<?php echo $this->Paginator->prev('< Previous'); ?>
<?php echo $this->Paginator->numbers(); ?>
<?php echo $this->Paginator->next('Next >'); ?> 
</div>