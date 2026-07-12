
<div></div>

<table  width="100%" border="0" align="center" cellpadding="0" cellspacing="0" id="testid">
 <thead>
            <tr>
                <td align="justify"><?php echo $this->Paginator->sort('Slno');?></td>
				 <td align="justify"><?php echo $this->Paginator->sort('Candidate Name');?></td>
                <td align="justify"><?php echo $this->Paginator->sort('Email');?></td>
                <td align="justify"><?php echo $this->Paginator->sort('Phone No');?></td>
                <td align="justify"><?php echo $this->Paginator->sort('Country');?></td>
                <td align="justify"><?php echo $this->Paginator->sort('State');?></td>
                <td align="justify"><?php echo $this->Paginator->sort('Job Applied Title');?></td>
				<td align="justify"><?php echo $this->Paginator->sort('Job ID');?></td>
					<td align="justify"><?php echo $this->Paginator->sort('Resume');?></td>
				<td align="justify"><?php echo $this->Paginator->sort('Created');?></td>
				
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
       	<td align="justify"><?php echo ucfirst($row['Employee']['fname'].' '.$row['Employee']['lname']);?></td>
        <td align="justify"><?php echo ucfirst($row['Employee']['email']);?></td>
        <td align="justify"><?php echo ucfirst($row['Employee']['phone']); ?></td>
        <td align="justify"><?php echo ucfirst($row['Country']['country_name']);?></td>
		<td align="justify"><?php echo $row['City']['city'];?></td>
		<td align="justify"><?php echo $row['Job']['job_title'];?></td>
		<td align="justify"><?php echo $row['Job']['id'];?></td>
				
				<td align="justify"><?php $resume = $row['Employee']['resume'];
				if($resume != ''){
			
				 ?><a  target="_blank" href="<?php
				echo $this->Html->url('/employeeresume/'.$resume);
				?>"><i class="fa fa-eye"></i> View Resume</a>
				<?php } else {?>
				N/A
				<?php } ?>
				</td>
        <td align="justify"><?php echo date('d-m-Y',strtotime($row['Job']['createdAt'])); ?></td>
    
       <?php echo '</tr>';?>
	  
	     <?php $i++; endforeach;?>
  </tr>
</table><div style="text-align:center">
<?php echo $this->Paginator->prev('« Previous'); ?>
<?php echo $this->Paginator->numbers(); ?>
<?php echo $this->Paginator->next('Next »'); ?> 
</div>