<div></div>
<?php $con = mysqli_connect("localhost","homewzzm_testfordb","yWK%8Dtgf=ov", "homewzzm_testDBS"); ?> 
<table  width="100%" border="0" align="center" cellpadding="0" cellspacing="0" id="testid">
 <thead>
            <tr>
                <td><?php echo $this->Paginator->sort('Slno');?></td>
				 <td><?php echo $this->Paginator->sort('Name');?></td>
                <td><?php echo $this->Paginator->sort('Email');?></td>
                <td><?php echo $this->Paginator->sort('Subscription Plan');?></td>
                <td><?php echo $this->Paginator->sort('Receipt No');?></td>
                <td><?php echo $this->Paginator->sort('Price');?></td>
                <td><?php echo $this->Paginator->sort('Currency');?></td>
                <td><?php echo $this->Paginator->sort('Payment ID');?></td>

				<td><?php echo $this->Paginator->sort('Payment Method');?></td>
				<td><?php echo $this->Paginator->sort('Start Date');?></td>
				<td><?php echo $this->Paginator->sort('Expiry Date');?></td>


            </tr>
        </thead>


 <tr>
   <?php $i=1; foreach($pageData as $row):?>
		 <?php  if ($i % 2!= 0) # An odd row
              $rowColor = "#033658";
               else # An even row
               $rowColor = "#004675"; ?>
	    <?php echo '<tr bgcolor="' . $rowColor . '">';?>
   
        <td align="justify" ><?php echo $i; ?></td>
       	<td align="justify">
       	    <?php echo ucfirst($row['Tutor']['name']);?>
           	<?php 
    		    /*if($row['Tutor']['institute_name']) { 
    		        echo ucfirst($row['Tutor']['institute_name'])."<br> (".ucfirst($row['Tutor']['name']).")";
    		    } else{
    		        echo ucfirst($row['Tutor']['name']);
    		    }*/
    		?>
       	</td>
        <td align="justify"><?php echo $row['TutorSubscription']['email'];?></td>
        <td align="justify"><?php echo ucfirst($row['TutorSubscription']['subscription_plan']);?></td>
        <td align="justify"><?php echo $row['TutorSubscription']['receipt_no'];?></td>
		<td align="justify"><?php echo $row['TutorSubscription']['price'];?></td>
		<td align="justify"><?php echo $row['TutorSubscription']['currency_type'];?></td>
		<td align="justify"><?php echo $row['TutorSubscription']['payment_id'];?></td>
		<td align="justify"><?php echo $row['TutorSubscription']['method'];?></td>
	
        <td align="justify"><?php echo date('d-m-Y',strtotime($row['TutorSubscription']['start_date'])); ?></td>
        <td align="justify"><?php echo date('d-m-Y',strtotime($row['TutorSubscription']['expiry_date'])); ?></td>
       <?php echo '</tr>';?>
	  
	     <?php $i++; endforeach;?>
  </tr>
</table><div style="text-align:center">
<?php echo $this->Paginator->prev('« Previous'); ?>
<?php echo $this->Paginator->numbers(); ?>
<?php echo $this->Paginator->next('Next »'); ?> 
</div>