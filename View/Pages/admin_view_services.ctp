
<table  width="100%" border="0" align="center" cellpadding="0" cellspacing="0" id="testid">
	<tr>

		<td align="justify"><?php echo $this->Paginator->sort('No');?></td>
		<td align="justify"><?php echo $this->Paginator->sort('Image');?></td>
		<td align="justify"><?php echo $this->Paginator->sort('Product Type');?></td>
		<td align="justify"><?php echo $this->Paginator->sort('Product Title');?></td>
		<td align="justify"><?php echo $this->Paginator->sort('File');?></td>
		<td align="justify"><?php echo $this->Paginator->sort('Status')?></td>
		<td align="justify"><?php echo $this->Paginator->sort('Action');?></td>
		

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
            <td align="justify">
                <?php if (!empty($row['Product']['product_thumbnail'])): ?>
                    <img src="/img/images/productImage/<?php echo htmlspecialchars($row['Product']['product_thumbnail']); ?>" alt="Thumbnail" style="max-width: 100px; max-height: 145px; width:100%">
                <?php else: ?>
                    No Image
                <?php endif; ?>
            </td>

            <td align="justify"><?php echo htmlspecialchars($row['Product']['product_type']); ?></td>
            <td align="justify"><?php echo htmlspecialchars($row['Product']['product_title']); ?></td>
            <td align="justify">
                <?php if (!empty($row['Product']['product_file'])): ?>
                    <a href="/files/<?php echo htmlspecialchars($row['Product']['product_file']); ?>" target="_blank" class="btn-primary">Download File</a>
                <?php else: ?>
                    No File
                <?php endif; ?>
            </td>
         <!--    <td align="justify">
                <?php //echo ($row['Product']['is_deleted']) ? 'Deleted' : 'Active'; ?>
            </td> -->
            <td align="justify">
						    <?php 
						    if ($row['Product']['is_verified'] == 1) {
						        echo 'Approved';
						    } elseif ($row['Product']['is_verified'] == 2) {
						        echo 'Rejected';
						    } else {
						        echo 'Pending';
						    }
						    ?>
						</td>
            <td align="justify">
              <a href="<?php echo $this->Html->url(['action' => '../../pages/adminapproveproducts', $row['Product']['id']]); ?>"  class="btn-primary"  onclick="return confirm('Are you sure you want to approve this product?');">Approve</a>  
    					<a href="<?php echo $this->Html->url(['action' => '../../pages/adminrejectproducts', $row['Product']['id']]); ?>"    class="btn-danger"  onclick="return confirm('Are you sure you want to reject this product?');">Reject</a>
            </td>

         

            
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