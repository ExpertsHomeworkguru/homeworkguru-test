
<table  width="100%" border="0" align="center" cellpadding="0" cellspacing="0" id="testid">
	<tr>

		<td align="justify"><?php echo $this->Paginator->sort('No');?></td>
		<td align="justify"><?php echo $this->Paginator->sort('Product Title');?></td>
		<td align="justify"><?php echo $this->Paginator->sort('Product Type');?></td>
		<td align="justify"><?php echo $this->Paginator->sort('Product Price');?></td>
		<td align="justify"><?php echo $this->Paginator->sort('Tutor Id');?></td>
		<td align="justify"><?php echo $this->Paginator->sort('Status')?></td>
		<td align="justify"><?php echo $this->Paginator->sort('Date');?></td>
		

	</tr>
	<tr>
	  <?php 
	   			$i=1; 
 			foreach($page as $row):
 				?>
				<?php

				 	if ($i % 2!= 0) # An odd row
	          $rowColor = "#033658";
	       	else # An even row
				    $rowColor = "#004675";				 
			  ?>

		 <tr bgcolor="<?php echo $rowColor; ?>">
            <td align="justify"><?php echo $i; ?></td>                      
           
            <td align="justify"><?php echo htmlspecialchars($row['Product']['product_title']); ?></td>


            <td align="justify"><?php echo htmlspecialchars($row['Product']['product_type']); ?></td>

            <td align="justify"><?php echo htmlspecialchars($row['Order']['product_price']); ?></td>

            <td align="justify"><?php echo htmlspecialchars($row['Order']['tutor_id']); ?></td>

            

            <?php if($row['Order']['status'] == 1){ ?>

            	<td align="justify"><?php echo 'Paid' ?></td>

            <?php } else {?>

            	<td align="justify"><?php echo 'Unpaid' ?></td>

            <?php }?>
				                    

            <td align="justify"><?php echo date('d-m-Y',strtotime($orders['Order']['created_at'])); ?></td>

        </tr>
        <?php 
        $i++; 
        endforeach; 

        ?>
    </tbody>
</table>


<div style="text-align:center">
	<?php echo $this->Paginator->prev('<< Previous'); ?>
	<?php echo $this->Paginator->numbers(); ?>
	<?php echo $this->Paginator->next('Next >>'); ?> 
</div>

<style>
.btn-primary {
    display: inline-block;
    padding: 0.5rem 1rem;
    font-size: 1rem;
    font-weight: 400;
    text-align: center;
    text-decoration: none;
    border: 1px solid transparent;
    border-radius: 0.25rem;
    color: #fff;
    background-color: #007bff;
    border-color: #007bff;
    transition: background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.btn-primary:hover {
    background-color: #0056b3;
    border-color: #004085;
}

.btn-danger {
    display: inline-block;
    padding: 0.5rem 1rem;
    font-size: 1rem;
    font-weight: 400;
    text-align: center;
    text-decoration: none;
    border: 1px solid transparent;
    border-radius: 0.25rem;
    color: #fff;
    background-color: #dc3545;
    border-color: #dc3545;
    transition: background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.btn-danger:hover {
    background-color: #c82333;
    border-color: #bd2130;
}
</style>