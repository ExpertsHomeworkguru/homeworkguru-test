
<div></div>
<table  width="100%" border="0" align="center" cellpadding="0" cellspacing="0" id="testid">
<tr>

<td align="justify"><?php echo $this->Paginator->sort('SNo');?></td>
<td align="justify"><?php echo $this->Paginator->sort('Student Name');?></td>
<td align="justify"><?php echo $this->Paginator->sort('Course/Topic');?></td>
<td align="justify"><?php echo $this->Paginator->sort('Grade');?></td>
<td align="justify"><?php echo $this->Paginator->sort('Tutor Contacted');?></td>
<td align="justify"><?php echo $this->Paginator->sort('Date of Demo');?></td>
<td align="justify"><?php echo $this->Paginator->sort('Time of Demo');?></td>
<td align="justify"><?php echo $this->Paginator->sort('Student Email');?></td>
<td align="justify"><?php echo $this->Paginator->sort('Message')?></td>
<td align="justify"><?php echo $this->Paginator->sort('Date of Request')?></td>

</tr>
 <tr>
   <?php 
 
   $i=1; foreach($page as $row):?>
		


	    <?php echo '<tr bgcolor="' . $rowColor . '">';?>
			<td align="justify"><p><?php echo $i; ?></p>
	     </td>
		<td align="justify"><p><?php echo ucfirst($row['User']['fname']); ?></p>
	     </td>
		 <td align="justify"><p><?php echo ucfirst($row['Schedule']['topic']); ?></p>
	     </td>
		 <td align="justify"><p><?php echo ucfirst($row['Grade']['name']); ?></p>
	     </td>
		 <td align="justify"><p><?php echo ucfirst($row['Tutor']['name']); ?>
	     </td>
		 <td align="justify"><p><?php echo date('d-m-Y',strtotime($row['Schedule']['tutiondate'])); ?>
	     </td>
		 <td align="justify"><p><?php echo ucfirst($row['Schedule']['time']); ?>
	     </td>
		 <td align="justify"><p><?php echo ucfirst($row['User']['email']); ?>
	     </td>
		 <td align="justify"><p><?php echo ucfirst($row['Schedule']['message']); ?>
	     </td>
		  <td align="justify"><p><?php echo date('d-m-Y H:i:s',strtotime($row['Schedule']['createdOn'])); ?>
	     </td>
      
       <?php echo '</tr>';?>
	  
	     <?php $i++; endforeach;?>
  </tr>
</table>
<div style="text-align:center">
<?php echo $this->Paginator->prev('<< Previous'); ?>
<?php echo $this->Paginator->numbers(); ?>
<?php echo $this->Paginator->next('Next >>'); ?> 
</div>