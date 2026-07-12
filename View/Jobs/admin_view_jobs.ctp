<div></div>

<table  width="100%" border="0" align="center" cellpadding="0" cellspacing="0" id="testid">
 <thead>
            <tr>
                <td align="justify"><?php echo $this->Paginator->sort('Slno');?></td>
				 <td align="justify"><?php echo $this->Paginator->sort('Organisation Name');?></td>
                <td align="justify"><?php echo $this->Paginator->sort('Job Title');?></td>
                <td align="justify"><?php echo $this->Paginator->sort('Department');?></td>
                <td align="justify"><?php echo $this->Paginator->sort('Job Level');?></td>
                <td align="justify"><?php echo $this->Paginator->sort('Job Type');?></td>
                <td align="justify"><?php echo $this->Paginator->sort('Country');?></td>
				<td align="justify"><?php echo $this->Paginator->sort('City');?></td>
				<td align="justify"><?php echo $this->Paginator->sort('Created');?></td>
					<td align="justify">Delete</td>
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
       	<td align="justify"><?php echo ucfirst($row['Job']['organisation']);?></td>
        <td align="justify"><?php echo ucfirst($row['Job']['job_title']);?></td>
        <td align="justify"><?php echo ucfirst($row['Department']['name']); ?></td>
        <td align="justify"><?php echo ucfirst($row['Job']['job_level']);?></td>
		<td align="justify"><?php echo $row['Job']['job_type'];?></td>
		<td align="justify"><?php echo $row['Country']['country_name'];?></td>
		<td align="justify"><?php echo $row['City']['province'];?></td>
        <td align="justify"><?php echo date('d-m-Y',strtotime($row['Job']['createdAt'])); ?></td>
      <td align="justify"><?php echo $this->html->link('Delete','/admin/Jobs/deleteJob/'.$row['Job']['id']); ?></td>
       <?php echo '</tr>';?>
	  
	     <?php $i++; endforeach;?>
  </tr>
</table><div style="text-align:center">
<?php echo $this->Paginator->prev('« Previous'); ?>
<?php echo $this->Paginator->numbers(); ?>
<?php echo $this->Paginator->next('Next »'); ?> 
</div>