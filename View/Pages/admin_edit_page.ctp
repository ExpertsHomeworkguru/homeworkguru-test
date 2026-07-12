<?php echo $this->Html->script('jquery-1.9.1');?>
<?php echo $this->Html->script('tinymce/jscripts/tiny_mce/tiny_mce');?>
<?php echo $this->Html->script('editor');?>
<?php echo $this->Html->script('validation');?>
<?php echo $this->Html->script('select2.min');?>
<?php echo $this->Html->css('select2.min');?>
<?php echo $this->Html->script("ckeditor/ckeditor"); 
$qualification	=	array('2'=>'Under Graduate','3'=>'Graduate','4'=>'Post Graduate','6'=>'Doctrate');


//print_r($pageCategory);
?>
<table width="100%">
<tr>
    <td></td>
    
  </tr>
  <tr>
    <td>
<table width="100%" border="0" bgcolor="#004471" align="left">
  <tr>
    <td width="7%">&nbsp;</td>
    <td width="93%">
    <?php echo $this->form->create('Page',array('action'=>'editPage','enctype'=>'multipart/form-data'));?>
    <table width="100%" border="0" bgcolor="#004471" style="font-family:Arial, Helvetica, sans-serif; font-size:12px;">
      <tr>
        <td colspan="2" align="left" bgcolor="#004471" style="font-size:16px;font-weight:bold; padding-left:100px;">Edit Page </td>
        </tr>
      <tr>
        <td  colspan="2">
		<div style="color:#00CCFF;width:300px; font-size:12px;">
		<ul>
		<?php if(isset($errors)) foreach($errors as $error){ ?>
		
		 <?php if(!empty($error)) echo "<li>".$error."</li>";?>
		        
		<?php }?>
		</ul>
		</div></td><?php   echo $this->form->hidden('Page.id',array('class'=>'b bc h pl c mt2 w300','value'=>$page['Page']['id']));?>
      </tr>
      <tr>
        <td width="26%" bgcolor="#004471" >Page Category</td>
        <td width="74%" bgcolor="#004471"><?php echo $this->form->select('Page.category',$pageCategory,array('class'=>'b bc h pl c mt2 w300','default'=>'1','value'=>$page['Page']['category'])); ?></td>
      </tr>
      <tr>
        <td width="26%" bgcolor="#004471" >Page Name</td>
        <td width="74%" bgcolor="#004471"><?php   echo $this->form->text('Page.name',array('class'=>'b bc h pl c mt2 w300','value'=>$page['Page']['name']));?></td>
      </tr>
	  <tr>
        <td width="26%" bgcolor="#004471" >Page Url</td>
        <td width="74%" bgcolor="#004471"><?php   echo $this->form->text('Page.url',array('class'=>'b bc h pl c mt2 w300','value'=>$page['Page']['url']));?></td>
      </tr>
	  <tr>
        <td bgcolor="#004471">Page Title </td>
        <td bgcolor="#004471"><?php   echo $this->form->text('Page.title',array('class'=>'b bc h pl c mt2 w300','value'=>$page['Page']['title']));?></td>
     </tr>
      <tr>
        <td bgcolor="#004471">Page Meta Title </td>
        <td bgcolor="#004471"><?php   echo $this->form->text('Page.meta_title',array('class'=>'b bc h pl c mt2 w300','value'=>$page['Page']['meta_title']));?></td>
      </tr>
      <tr>
        <td bgcolor="#004471">Page Description </td>
        <td bgcolor="#004471"><?php   echo $this->form->text('Page.description',array('class'=>'b bc h pl c mt2 w300','value'=>$page['Page']['description']));?></td>
      </tr>
	  <tr>
        <td bgcolor="#004471">Page Meta Description </td>
        <td bgcolor="#004471"><?php   echo $this->form->text('Page.meta_description',array('class'=>'b bc h pl c mt2 w300','value'=>$page['Page']['meta_description']));?></td>
      </tr>
	 
	  <tr>
        <td bgcolor="#004471">Page Content </td>
        <td bgcolor="#004471"><?php echo $this->form->textarea('Page.content', array('cols' => '60', 'rows' => '20' ,'value'=>$page['Page']['content'],'class'=>'ckeditor'));?></td>
      </tr>
       <tr>
        <td bgcolor="#004471">Qualification</td>
        <td bgcolor="#004471">
	   
				<?= $this->form->input("qualification",array("options"=>$qualification,"label"=>false,"class"=>"subject-field","type"=>"select","onchange"=>"getCourse(this.value)", 'value'=>$page['Page']['qualification'])); ?>
				
				</td>
      </tr>
       <tr>
        <td bgcolor="#004471">Course</td>
        <td bgcolor="#004471">
	  
	   <?= $this->form->input("course",array('empty' => 'Course',"id"=>"course","options"=>$courses,"label"=>false,"class"=>"subject-field select2","type"=>"select","placeholder"=>"Couse Name",'value'=>$page['Page']['course'])); ?>
				</td>
      </tr>
	   <tr>
        <td bgcolor="#004471">Grade</td>
        <td bgcolor="#004471"><?= $this->form->input("grade_id",array("id"=>"grade","options"=>$grades,"label"=>false,"class"=>"form-control  select2","type"=>"select","multiple"=>"multiple","style"=>"height:80px;width:250px;",'value'=>$page['Page']['grade'])); ?>
		  
		  	<!--<select id="subject" class="form-control select2" name="subject[]" data-id="0" style="height:100px;width:250px;" multiple>
                                    <option value="">Grades</option>                            
                                    <?php
                                  
                                    foreach ($grad as $key1 => $mm) { 
									
									?>
									
                                        <option value="<?= $key1; ?>" <?= ($mm == $key1)?'selected':''; ?>><?= $mm; ?></option>
                                    <?php } ?>
                                </select> -->
		</td>
						
      </tr>
	    <tr>
        <td bgcolor="#004471">Department</td>
        <td bgcolor="#004471"> <select id="department" class="form-control select2" name="data[Page][department]" data-id="0" onchange="getStream1(this.value)">
                                    <option value="">My Department</option>                            
                                    <?php
                                    foreach ($departments as $key => $department) { ?>
                                        <option value="<?= $key; ?>" <?= ($page['Page']['department'] == $key)?'selected':''; ?>><?= $department; ?></option>
                                    <?php } ?>
                                </select>
								</td>
						
      </tr>
	    <tr>
        <td bgcolor="#004471">Stream</td>
        <td bgcolor="#004471"> <select id="stream" class="form-control select2" name="data[Page][stream]" data-id="0" onchange="getStreamSubject(this.value),getQuestion(this.value)">
                                    <option value="">My Courses</option>                            
                                    <?php
                                    foreach ($streams as $key1 => $stream) { ?>
                                        <option value="<?= $key1; ?>" <?= ($page['Page']['stream'] == $key1)?'selected':''; ?>><?= $stream; ?></option>
                                    <?php } ?>
                                </select>   
								</td>
						
      </tr>
	    <tr>
        <td bgcolor="#004471">Subject</td>
        <td bgcolor="#004471">
		<select id="subject" class="form-control select2" name="subject[]" data-id="0" style="height:120px;width:250px;" multiple>
                                    <option value="">My Subjects</option>       	   
                                    <?php
                                    foreach ($mys as $key1 => $my) { 
								
									?>
							
                                        <option value="<?= $my; ?>" <?= ($my == $my)?'selected':''; ?>><?= $my; ?></option>
                                    <?php } ?>
                                </select> 
		</td>
						
      </tr>
        <tr>
	
        <td bgcolor="#004471">Country</td>
        <td bgcolor="#004471"> <?php   $country=explode(",",$page['Page']['country']);
	$selected = $country;

echo $this->Form->input('countrys', array('multiple' => true, 'options' => $country_array, 'selected' => $selected,'class'=>'form-control select2','label'=>false,'type'=>'select')); ?>
								</td>
						
      </tr>
	   <tr>
        <td bgcolor="#004471">Services</td>
        <td bgcolor="#004471">
		<select id="helps" class="form-control select2" name="helps[]" data-id="0" style="height:120px;width:250px;" multiple>
                                    <option value="">Services</option>       	   
                                   
                                     <?php 
											  	foreach($service_array as $key => $css) {
												?>
												
												 <?php echo "<option value='$css'".((in_array($css,$myservice))?" SELECTED ":"").">$key</option>";
												?>
																			   <?php } ?>
                                </select> 
                              
		</td>
						
      </tr>
	   <tr>
        <td bgcolor="#004471">Keywords</td>
        <td bgcolor="#004471">
		<select id="keywords" class="form-control select2" name="keywords[]" data-id="0" style="height:120px;width:250px;" multiple>
                                    <option value="">Keywords</option>       	   
                                 
                                     <?php 
											  	foreach($keyword_array as $key => $css) {
												?>
												
												 <?php echo "<option value='$css'".((in_array($css,$mykeyword))?" SELECTED ":"").">$key</option>";
												?>
																			   <?php } ?>
                                </select> 
		</td>
						
      </tr>
	    <!--<tr>
         <td height="20">Post Questions</td>
         <td><span id="questionall"><?php echo $optionHtml; ?></span></td>
       </tr>
      <tr>
         <td>Question</td>
         <td><?php   echo $this->form->textarea('Page.question',array('class'=>'b bc h pl c mt2 w300','value'=>$page['Page']['question']));?>
       </tr>-->
       <tr>
         <td>Status</td>
         <td><?php 	$status	=	 $page['Page']['status'];
		 
		 	$options = array('1' => 'Active','0' => 'InActive');
				$attributes = array(
					'legend' => false,
					'value' => $status
				);
				echo $this->Form->radio('Page.status', $options, $attributes);
		 ?>
		</td>
       </tr>
       <tr>
        <td>&nbsp;</td>
        <td><?php echo $this->form->submit( 'Save',array('onclick'=>'return addPage();'));?></td>
      </tr>
    </table>
    <?php echo $this->form->end(); ?>
    </td>
  </tr>
</table>    </td>
  </tr>


</table>
<script type="text/javascript" > 
$(document).ready(function(){
  
 
$('.select2').select2();
});
   
	
		function getStream1(depid){
		 if(depid!=''){
		 $.ajax({ type: 'POST',
		 url: "<?= $this->Html->url('/tutors/getStream/');?>"+depid, 
		 success: function(data,textStatus,xhr)
		 { 
			$("#stream").html(data);
			
		 },
		 error: function(xhr,textStatus,error)
		  { 
		  alert(textStatus);
		  } 
		});	
		}
	}  
	
	function getStreamSubject(streamid){
		 var id = jQuery(this).attr('data-id');
		//alert(id);
		if(streamid!=''){
		 $.ajax({ type: 'POST',
		 url: "<?= $this->Html->url('/tutors/getStreamSubjectforadmin/');?>"+streamid, 
		 success: function(data,textStatus,xhr)
		 { 
		   $("#subject").html(data);
		 },
		 error: function(xhr,textStatus,error)
		 { 
		  alert(textStatus);
		 } 
		});	
		}
	} 
		function getCourse(qualid){
		 if(qualid!=''){
		 $.ajax({ type: 'POST',
		 url: "<?= $this->Html->url('/tutors/getCourse/');?>"+qualid, 
		 success: function(data,textStatus,xhr)
		 { 
			$("#course").html(data);
			
		 },
		 error: function(xhr,textStatus,error)
		  { 
		  alert(textStatus);
		  } 
		});	
		}
	}  
	
	function getQuestion(streamid){
		
		 if(streamid!=''){
		 $.ajax({ type: 'POST',
		 url: "<?= $this->Html->url('/pages/getQuestion/');?>"+streamid, 
		 success: function(data,textStatus,xhr)
		 { 
			$("#questionall").html(data);
			
		 },
		 error: function(xhr,textStatus,error)
		  { 
		  alert(textStatus);
		  } 
		});	
		}
	}  
	
</script>
  <style>
input {
  width: 100px;
}
input.calendar {
  width: 74px;
}
button.calendar {
  background: url(calendar-icon.gif);
  border: 0;
  cursor: pointer;
  float: left;
  height: 20px;
  margin-right: 6px;
  width: 20px;
}
button.calendar:hover,
button.calendar.active {
  background-position: left bottom;
} 
</style>