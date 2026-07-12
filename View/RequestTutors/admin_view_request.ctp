<div></div>

<table  width="100%" border="0" align="center" cellpadding="0" cellspacing="0" id="testid">
 <thead>
            <tr>
                <td><?php echo $this->Paginator->sort('Slno');?></td>
				 <td><?php echo $this->Paginator->sort('Student Name');?></td>
                <td><?php echo $this->Paginator->sort('Subject');?></td>
                <td><?php echo $this->Paginator->sort('Grade');?></td>
                <td><?php echo $this->Paginator->sort('Job Title');?></td>
                <td><?php echo $this->Paginator->sort('Description');?></td>
                <td><?php echo $this->Paginator->sort('Country');?></td>
				<td><?php echo $this->Paginator->sort('City');?></td>
				<td><?php echo $this->Paginator->sort('Created');?></td>
				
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
       	<td align="justify"><?php echo ucfirst($row['User']['fname']);?> <?php echo ucfirst($row['User']['lname']);?></td>
        <td align="justify"><?php echo ucfirst($row['RequestTutor']['subject']);?></td>
        <td align="justify"><?php echo ucfirst($row['Grade']['name']); ?></td>
        <td align="justify"><?php echo ucfirst($row['RequestTutor']['job_title']);?></td>
		<td align="justify"><?php echo $row['RequestTutor']['job_description'];?></td>
		<td align="justify"><?php echo $row['Country']['country_name'];?></td>
		<td align="justify"><?php echo $row['City']['city'];?></td>
        <td align="justify"><?php echo date('d-m-Y',strtotime($row['RequestTutor']['createdAt'])); ?></td>
      
       <?php echo '</tr>';?>
	  
	     <?php $i++; endforeach;?>
  </tr>
</table><div style="text-align:center">
<?php echo $this->Paginator->prev('« Previous'); ?>
<?php echo $this->Paginator->numbers(); ?>
<?php echo $this->Paginator->next('Next »'); ?> 
</div>