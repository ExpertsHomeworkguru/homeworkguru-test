<div></div>
<?php  // $page=$this->request->params['paging']['Page']['page'];
  ?>
<label class="col-sm-2 control-label text-right" for="form-field-1">Search</label>
												<div class="col-sm-6">
												<form id="search" method="post" autocomplete="off">
													<span class="block input-icon input-icon-right">
														<input type="text" name="search" id="stext" value="<?php echo $search; ?>" class="form-control" required>	
													</span>
													<input type="submit" name="submit" id="submit" value="Find" class="align-center btn btn-sm bg-primary  form-control" style="height:20px;width:60px;">	
												</div>
											
												</br>
<table  width="100%" border="0" align="center" cellpadding="0" cellspacing="0" id="myTable">
<tr>
<td align="justify"><?php echo $this->Paginator->sort('id');?></td>
<td align="justify"><?php echo $this->Paginator->sort('name');?></td>
<td align="justify"><?php echo $this->Paginator->sort('title');?></td>
<td align="justify">Content</td>
<td align="justify"><?php echo $this->Paginator->sort('status')?></td>
<td align="justify">Delete</td>

</tr>
 <tbody>
 <tr>
   <?php $i=1; foreach($page as $row):?>
		 <?php  if ($i % 2!= 0) # An odd row
              $rowColor = "#033658";
               else # An even row
               $rowColor = "#004675"; ?>
	    <?php echo '<tr bgcolor="' . $rowColor . '">';?>
   
        <td align="justify" ><?php echo $i; ?></td>
        <td align="justify"><?php echo $this->html->link(ucfirst($row['Page']['name']),'/admin/pages/editPage/'.$row['Page']['id'],array('title'=>'Edit')); ?></td>
        <td align="justify"><?php echo $this->html->link($row['Page']['title'],'/pages/pageDetails/'.$row['Page']['id'],array('title'=>'View Page On Site')); ?></td>
        <td align="justify"><?php echo substr($row['Page']['content'],0,100); ?></td>
        <td align="justify"><?php if($row['Page']['status'] == 1){?>
			<div id="post">
			</div>
			<?php echo $this->html->link('Active','/admin/pages/enablePage/'.$row['Page']['id'].'/0',array('title'=>'Active'));
			$options = array('url' => 'enable/'.$row['Page']['id'].'/0', 'update' => 'content');
 			 }else {
			?>
			<div id="post">
			</div>
			<?php  echo $this->html->link('InActive','/admin/pages/enablePage/'.$row['Page']['id'].'/1');
			$options = array('url' => 'enable/'.$row['Page']['id'].'/1', 'update' => 'content',array('title'=>'InActive'));
 			}?>
		</td>
		<td align="center"><?php echo $this->html->link('Delete','/admin/pages/deletePage/'.$row['Page']['id']); ?></td>
       <?php echo '</tr>';?>
	  
	     <?php $i++; endforeach;?>
  </tr></tbody>
</table>
<div style="text-align:center">
<?php echo $this->Paginator->prev('« Previous'); ?>
<?php echo $this->Paginator->numbers(); ?>
<?php echo $this->Paginator->next('Next »'); ?> 
</div>