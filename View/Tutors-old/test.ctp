<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<?php 
    $qualification	=	array('1'=>'Under Graduate','2'=>'Graduate','3'=>'Post Graduate','4'=>'Doctrate');

    $expArray = array();
    for($exp = 0;$exp <=60;$exp++){
        $expDisplay = $exp;
        if($exp<10){
            $expDisplay = "0".$exp;
        }
        $expArray[$exp]=$expDisplay;
    }
?>
<style>
    .subject-button-section{
        text-align: right;
    }
	
	@media only screen and (max-width: 600px) {
		 .select2-selection--multiple{
			max-width:330px;
			min-width:330px;
		}
	}
				
</style>
<div class="container mt-5">
    <div class="row">
        <aside class="col-lg-4">
            <div class="box-detail contactForm" id='contactFormMain'>          
                <?php echo $this->element('inc/leftNav');?>
            </div>
        </aside>
        <div class="col-lg-8">
            <div class="contactForm  successmessage" >
                <div class='text-center' >
                    <?php echo $this->Session->flash(); ?>
                </div>
             </div>
            <div class="box-detail clearfix">
                <h2 class="heading-24">My Subjects</h2>
                <?php echo $this->form->create('Tutor', array('action' => 'mysubjects','id'=>"formMysubjects","enctype"=>"multipart/form-data"));?>
                    <div class="form-group">
					<?php $selected=count($dep);?>
					<input type="hidden" id="check_selected" value="<?php echo $selected; ?>" name="check_selected">
                    <?php
                        echo $this->form->input("grade",array('placeholder' => 'Grade',"options"=>$grades,"id"=>"grade","label"=>false,"class"=>"form-control","style"=>"padding:2px;font-weight:2px;","type"=>"select","multiple"=>true)); ?>  
                        <span class="spanSmall">You can select more than one Grade</span>
                    </div>
                    <?php
                        $stream_list = explode(',', $this->data["Tutor"]['stream_list']);
                        if (empty($selected_department[0]['department_id'])) { ?>
                            <div class="form-group">
                                                    
                                   <?php echo $this->Form->input('dept_id', array('label' => false, 'class' => 'form-control', 'empty' => 'Department', 'options'=>$department, 'onchange'=>'getStream(this.value)','value'=>$dep[0])); ?>
                             
                            </div>
                            <div class="form-group">
                                                        
                                   <?php echo $this->Form->input('stream_id', array('label' => false, 'class' => 'form-control', 'empty' => 'Stream', 'id'=>'stream', 'options'=>$stream,  'onchange'=>'getStreamSubject(this.value)','value'=>$str[0])); ?>
                                         
                            </div>
							 <div class="form-group">
                                                        
                                   <?php echo $this->Form->input('subject_id', array('id'=>'subject', 'options'=>$subject,"class"=>"form-control subjectt subjectt1","style"=>"padding:2px;font-weight:2px;","type"=>"select","multiple"=>true,'selected'=>$mys)); ?>
                                  <?php
                        //echo $this->form->input('subject_id',array('placeholder' => 'Grade',"options"=>$subject,"id"=>"subject","label"=>false,"class"=>"form-control","style"=>"padding:2px;font-weight:2px;","type"=>"select","multiple"=>true,'selected'=>$mys)); ?>  
                        <span class="spanSmall">You can select multiple subjects</span>
							    <!--<div class="task-tags">Selected: 
								   <?php  $k=0;
									while($k<(count($sub)))  
									 {?>
									<span>	
									<?php echo $sub[$k]['tutorsubjects']['subject']; ?>
									</span>	
								   <?php
									 $k++;
									   }?>
								</div>-->
                            </div>
							
							
							<span id="counter" style="display:none;"><?php 
						if($selected !=''){
								if($selected==0){
									echo 1;
								}else{
							echo $selected;
								}
							}
							else{
								echo 0;
							}
							?></span>
							<div id="myDIV1" style="display:none">
							 <div class="subject-section">
                        <div class="subject-main-section"></div>
                        <div class="subject-button-section">
							<button onclick="myFunction1(this)" type="button" data-view="1" class="btn btn-danger btn-sm"><i class="fa fa-close" style="font-size:18px;color:white;"></i></button>
							</div>
							</div>
							<br>
							 <div class="form-group">
                                                    
                                   <?php echo $this->Form->input('dept_id1', array('label' => false, 'class' => 'form-control', 'empty' => 'Department', 'options'=>$department, 'onchange'=>'getStream1(this.value)','value'=>$dep[1])); ?>
                             
                            </div>
                            <div class="form-group">
                                                        
                                   <?php echo $this->Form->input('stream_id1', array('label' => false, 'class' => 'form-control', 'empty' => 'Stream', 'id'=>'stream1', 'options'=>$stream,  'onchange'=>'getStreamSubject1(this.value)','value'=>$str[1])); ?>
                                         
                            </div>
							 <div class="form-group">
                                                        
                                   <?php echo $this->Form->input('subject_id1', array('label' => false, 'id'=>'subject1', 'options'=>$subject1,"class"=>"form-control subjectt","style"=>"padding:2px;font-weight:2px;width:650px;","type"=>"select","multiple"=>true,'selected'=>$mys1)); ?>
                                    <span class="spanSmall">You can select multiple subjects</span>
                                  <!--<div class="task-tags">Selected: 
								   <?php  $k=0;
									while($k<(count($sub1)))  
									 {?>
									<span>	
									<?php echo $sub1[$k]['tutorsubjects']['subject']; ?>
									</span>	
								   <?php
									 $k++;
									   }?>
									</div>-->       
                            </div>
                            </div>
												
							<div id="myDIV2" style="display:none">
							<div class="subject-section">
                        <div class="subject-main-section"></div>
                        <div class="subject-button-section">
							<button onclick="myFunction1(this)" type="button" data-view="2" class="btn btn-danger btn-sm"><i class="fa fa-close" style="font-size:18px;color:white;"></i></button>
							</div>
							</div>
							<br>
							 <div class="form-group">
                                                    
                                   <?php echo $this->Form->input('dept_id2', array('label' => false, 'class' => 'form-control', 'empty' => 'Department', 'options'=>$department, 'onchange'=>'getStream2(this.value)','value'=>$dep[2])); ?>
                             
                            </div>
                            <div class="form-group">
                                                        
                                   <?php echo $this->Form->input('stream_id2', array('label' => false, 'class' => 'form-control', 'empty' => 'Stream', 'id'=>'stream2', 'options'=>$stream,  'onchange'=>'getStreamSubject2(this.value)','value'=>$str[2])); ?>
                                         
                            </div>
							 <div class="form-group">
                                                        
                                  <?php echo $this->Form->input('subject_id2', array('label' => false, 'class' => 'form-control subjectt subjectt1', 'empty' => 'subject', 'id'=>'subject2', 'options'=>$subject2,'multiple'=>'multiple',"style"=>"padding:2px;font-weight:2px;width:650px;","type"=>"select",'selected'=>$mys2)); ?>
                                   <span class="spanSmall">You can select multiple subjects</span>
                                     <!--<div class="task-tags">Selected: 
								   <?php  $k=0;
									while($k<(count($sub2)))  
									 {?>
									<span>	
									<?php echo $sub2[$k]['tutorsubjects']['subject']; ?>
									</span>	
								   <?php
									 $k++;
									   }?>
									</div>-->      
                            </div>
                            </div>
							
							<div id="myDIV3" style="display:none">
						<div class="subject-section">
                        <div class="subject-main-section"></div>
                        <div class="subject-button-section">
							<button onclick="myFunction1(this)" type="button" data-view="3" class="btn btn-danger btn-sm"><i class="fa fa-close" style="font-size:18px;color:white;"></i></button>
							</div>
							</div>
							<br>							 <div class="form-group">
                                                    
                                   <?php echo $this->Form->input('dept_id3', array('label' => false, 'class' => 'form-control', 'empty' => 'Department', 'options'=>$department, 'onchange'=>'getStream3(this.value)','value'=>$dep[3])); ?>
                             
                            </div>
                            <div class="form-group">
                                                        
                                   <?php echo $this->Form->input('stream_id3', array('label' => false, 'class' => 'form-control ', 'empty' => 'Stream', 'id'=>'stream3', 'options'=>$stream,  'onchange'=>'getStreamSubject3(this.value)','value'=>$str[3])); ?>
                                         
                            </div>
							 <div class="form-group">
                                                        
                                 <?php echo $this->Form->input('subject_id3', array('label' => false, 'class' => 'form-control subjectt subjectt1', 'empty' => 'subject', 'id'=>'subject3', 'options'=>$subject3,'multiple'=>'multiple',"style"=>"padding:2px;font-weight:2px;width:650px;","type"=>"select",'selected'=>$mys3)); ?>
                                  <span class="spanSmall">You can select multiple subjects</span>
								   <!--<div class="task-tags">Selected: 
								   <?php  $k=0;
									while($k<(count($sub3)))  
									 {?>
									<span>	
									<?php echo $sub3[$k]['tutorsubjects']['subject']; ?>
									</span>	
								   <?php
									 $k++;
									   }?>
									</div>-->  
                            </div>
                            </div>
							
							<div id="myDIV4" style="display:none">
						<div class="subject-section">
                        <div class="subject-main-section"></div>
                        <div class="subject-button-section">
							<button onclick="myFunction1(this)" type="button" data-view="4" class="btn btn-danger btn-sm"><i class="fa fa-close" style="font-size:18px;color:white;"></i></button>
							</div>
							</div>
							<br>							 <div class="form-group">
                                                    
                                   <?php echo $this->Form->input('dept_id4', array('label' => false, 'class' => 'form-control', 'empty' => 'Department', 'options'=>$department, 'onchange'=>'getStream4(this.value)','value'=>$dep[4])); ?>
                             
                            </div>
                            <div class="form-group">
                                                        
                                   <?php echo $this->Form->input('stream_id4', array('label' => false, 'class' => 'form-control', 'empty' => 'Stream', 'id'=>'stream4', 'options'=>$stream,  'onchange'=>'getStreamSubject4(this.value)','value'=>$str[4])); ?>
                                         
                            </div>
							 <div class="form-group">
                                                        
                                  <?php echo $this->Form->input('subject_id4', array('label' => false, 'class' => 'form-control subjectt subjectt1', 'empty' => 'subject', 'id'=>'subject4', 'options'=>$subject4,'multiple'=>'multiple',"style"=>"padding:2px;font-weight:2px;width:650px;","type"=>"select",'selected'=>$mys4)); ?>
                                   <span class="spanSmall">You can select multiple subjects</span>
									  <!--<div class="task-tags">Selected: 
								   <?php  $k=0;
									while($k<(count($sub4)))  
									 {?>
									<span>	
									<?php echo $sub4[$k]['tutorsubjects']['subject']; ?>
									</span>	
								   <?php
									 $k++;
									   }?>
									</div>-->  
                            </div>
                            </div>
                        <?php }else{
                            foreach ($selected_department as $dep_key => $department_list) {?>
                                <div class="subject-inner-section" id="subject-section-<?= $dep_key; ?>">
                                    <div class="form-group close remove-subject" data-id="<?= $dep_key; ?>">
                                        <i class="fa fa-times-circle" aria-hidden="true"></i>
                                    </div>
                                    <div class="form-group">
                                        <select id="department" class="form-control" name="department[]">
                                            <option value="">My Department</option>                            
                                            <?php
                                            foreach ($departments as $key => $department) { ?>
                                                <option value="<?= $key; ?>" <?= ($department_list['department_id'] == $key)?'selected':''; ?>><?= $department; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <select id="stream" class="form-control" name="stream[]">
                                            <option value="">My Courses</option>                            
                                            <?php
                                            foreach ($department_list['stream'] as $key1 => $stream) { ?>
                                                <option value="<?= $key1; ?>" <?= ($stream_list[$dep_key] == $key1)?'selected':''; ?>><?= $stream; ?></option>
                                            <?php } ?>
                                        </select>            
                                    </div>
                                </div>
                            <?php }
                        }
                    ?>
                    <div class="subject-section">
                        <div class="subject-main-section"></div>
                        <div class="subject-button-section">
                            <button type="button" class="btn btn-primary" id="add-more-subject" onclick="myFunction()" type="button">
                                <i class="fa fa-plus" aria-hidden="true"></i> Add More Subjects
                            </button>
                        </div>
                    </div>
                    <h2 class="heading-24">Language OF Delivery</h2>
                    <div class="form-group">
                        <?php 
                        $langs = array("English","Mandarin Chinese","Japanese","Hindi","Turkish","Korean","German","Polish","Ukrainian","Malay","Greek","Kaizak","Zulu","Rundi","Czech","French","Spanish","Portuguese","Bengali","Marathi","Telugu","Tamil","Gujarati","Urdu","Kannada","Odia","Malayalam","Punjabi","Sanskrit","Sinhalese");
                        $language = $this->data["Tutor"]['delivery_language'];
                        $language = explode(',', $language);
                        //print_r($language);
                        ?>
                        <select id="language" class="delivery-language form-control" name="delivery_language[]" multiple="true">
                            <option value="">Select Language</option>                            
                            <?php
                            foreach ($langs as $lang) { ?>
                                <option value="<?= $lang; ?>" <?= (in_array($lang, $language))?"selected":"";?>><?= $lang; ?></option>
                            <?php } ?>
                        </select>
                    </div>  
                    <h2 class="heading-24">Available Timings </h2>
                    <div class="form-group">
                        <label >Start Time</label>
                        <?php
                        echo $this->form->input("startTimeHour",array("id"=>"startTimeHour","default"=>"Select Start Time (HH)", "label"=>false,"class"=>"form-control-half","type"=>"select","options"=>$hourArray));
                        echo $this->form->input("startTimeMin",array("id"=>"startTimeMin","default"=>"Select Start Time (MM)", "label"=>false,"class"=>"form-control-half","type"=>"select","options"=>$minArray)); ?>                      
                    </div>
                    <div class="form-group">
                        <label align="center" >End Time</label>
                        <?php
                        echo $this->form->input("endTimeHour",array("id"=>"endTimeHour","label"=>"Select End Time (HH)", "label"=>false,"class"=>"form-control-half","type"=>"select","options"=>$hourArray));
                        echo $this->form->input("endTimeMin",array("id"=>"endTimeMin","default"=>"Select End Time (MM)", "label"=>false,"class"=>"form-control-half","type"=>"select","options"=>$minArray)); ?>
                    </div>            
                    <br/><br/>
                    <div class="form-group">
                        <div class="row">
                            <input type="submit" value="Save and Continue" class="btn btn-primary btn-block col-lg-4" id="submitMyProfile" >
                        </div>      
                    </div>               
                </form>
            </div>
        </div>
      <!-- /col -->
    </div>
   <!-- /row --> 
</div>
  
<script type="text/javascript" >
    jQuery( "#subject" ).autocomplete({
        source: [<?php echo $subjects; ?>]
    });
	  jQuery( "#subject1" ).autocomplete({
        source: [<?php echo $subjects; ?>]
    });
	  jQuery( "#subject2" ).autocomplete({
        source: [<?php echo $subjects; ?>]
    });
    jQuery('#grade').select2({
        tags: "true",
        placeholder: "Select Grade",
        allowClear: true, 
    });
    jQuery('#language').select2({
        tags: "true",
        placeholder: "Select Language",
        allowClear: true, 
    });
	jQuery('#subject').select2({
        tags: "true",
        placeholder: "Select Subject",
        allowClear: true, 
    });
	jQuery('#subject1').select2({
        tags: "true",
        placeholder: "Select Subject",
        allowClear: true, 
    });
	jQuery('#subject2').select2({
        tags: "true",
        placeholder: "Select Subject",
        allowClear: true, 
    });
	jQuery('#subject3').select2({
        tags: "true",
        placeholder: "Select Subject",
        allowClear: true, 
    });
	jQuery('#subject4').select2({
        tags: "true",
        placeholder: "Select Subject",
        allowClear: true, 
    });
    jQuery(document).on('click', '#add-more-subject', function() {
        var departments = <?php echo json_encode($departments); ?>;
        var counter     = jQuery(this).attr('counter');
        var d_id        = jQuery(this).attr('data-id');
        counter         = parseInt(counter)+1;
        d_id            = parseInt(d_id)+1;
        if (counter == 4) {
            jQuery(this).prop('disabled',true);
        }
        jQuery(this).attr('counter',counter);
        jQuery(this).attr('data-id',d_id);
        var dep_options     = '<option value="">My Department</option>';
        jQuery.each( departments, function( i, val ) {
            dep_options += '<option value="'+i+'">'+val+'</option>';
        });
       /* jQuery('.subject-main-section').append('<div class="subject-inner-section" id="subject-section-'+d_id+'"><div class="form-group close remove-subject" data-id="'+d_id+'"><i class="fa fa-times-circle" aria-hidden="true"></i></div><div class="form-group"><select name="department[]" id="department-'+d_id+'" class="form-control department-change" data-id="'+d_id+'" >'+dep_options+'</select></div><div class="form-group"><select name="stream[]" id="stream-'+d_id+'" class="form-control" ></select></div></div>');*/
    });
    jQuery(document).on('change', '.department-change', function(){
        var id = jQuery(this).attr('data-id');
        var dept_id = jQuery(this).val();
        jQuery('#stream-'+id).html('');
        if (dept_id != '') {
            jQuery.ajax({
                url: "/tutors/getStream/"+dept_id, 
                success: function(result){ 
                    jQuery('#stream-'+id).html(result);
                }
            });
        }
    });
  /*  jQuery(document).on('click', '.remove-subject', function(){
        if (jQuery('.remove-subject').length > 1 ) {
            var counter = jQuery('#add-more-subject').attr('counter');
            counter     = parseInt(counter)-1;
            jQuery('#add-more-subject').attr('counter',counter);
            jQuery('#add-more-subject').prop('disabled',false);
            var id = jQuery(this).attr('data-id');
            jQuery('#subject-section-'+id).remove();
        }else{
            alert("You must have to keep one department.");
        }
    });
	*/
	function getStream(depid){
		if(depid!=''){
		 $.ajax({ type: 'POST',
		 url: "<?= $this->Html->url('/tutors/getDeptStream/');?>"+depid, 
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
	function getStream1(depid){
		 if(depid!=''){
		 $.ajax({ type: 'POST',
		 url: "<?= $this->Html->url('/tutors/getDeptStream/');?>"+depid, 
		 success: function(data,textStatus,xhr)
		 { 
			$("#stream1").html(data);
			
		 },
		 error: function(xhr,textStatus,error)
		  { 
		  alert(textStatus);
		  } 
		});	
		}
	}  
	function getStream2(depid){
		 if(depid!=''){
		 $.ajax({ type: 'POST',
		 url: "<?= $this->Html->url('/tutors/getDeptStream/');?>"+depid, 
		 success: function(data,textStatus,xhr)
		 { 
			$("#stream2").html(data);
		 },
		 error: function(xhr,textStatus,error)
		 { 
		  alert(textStatus);
		  } 
		});	
		}
	}  
	function getStream3(depid){
		if(depid!=''){
		$.ajax({ type: 'POST',
		url: "<?= $this->Html->url('/tutors/getDeptStream/');?>"+depid, 
		success: function(data,textStatus,xhr)
		{ 
		   $("#stream3").html(data);
		},
		error: function(xhr,textStatus,error)
		{ 
		  alert(textStatus);
		 } 
		});	
		}
	}  
	function getStream4(depid){
		if(depid!=''){
		$.ajax({ type: 'POST',
		url: "<?= $this->Html->url('/tutors/getDeptStream/');?>"+depid, 
		success: function(data,textStatus,xhr)
		{ 
		$("#stream4").html(data);
	
		},
	   error: function(xhr,textStatus,error)
	   { 
	    alert(textStatus);
		} 
		});	
		}
	}  
	function getStreamSubject(streamid){
		if(streamid!=''){
		 $.ajax({ type: 'POST',
		 url: "<?= $this->Html->url('/tutors/getStreamSubject/');?>"+streamid, 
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

	function getStreamSubject1(streamid){
		if(streamid!=''){
			$.ajax({ type: 'POST',
			url: "<?= $this->Html->url('/tutors/getStreamSubject/');?>"+streamid, 
			success: function(data,textStatus,xhr)
		    { 
			 $("#subject1").html(data);
			},
			error: function(xhr,textStatus,error)
			{ 
			  alert(textStatus);
			 } 
			});	
		}
	} 

	function getStreamSubject2(streamid){	
		if(streamid!=''){
		$.ajax({ type: 'POST',
		url: "<?= $this->Html->url('/tutors/getStreamSubject/');?>"+streamid, 
	    success: function(data,textStatus,xhr)
		{ 
		$("#subject2").html(data);
		 },
		error: function(xhr,textStatus,error)
		{ 
		  alert(textStatus);
	      } 
	     });	
		}
	}

	function getStreamSubject3(streamid){
		if(streamid!=''){
		$.ajax({ type: 'POST',
		url: "<?= $this->Html->url('/tutors/getStreamSubject/');?>"+streamid, 
		success: function(data,textStatus,xhr)
		{ 
		$("#subject3").html(data);
		 },
		error: function(xhr,textStatus,error)
		{ 
		 alert(textStatus);
		} 
		});	
		}
	} 
 
 
	function getStreamSubject4(streamid){
		if(streamid!=''){
		$.ajax({ type: 'POST',
		url: "<?= $this->Html->url('/tutors/getStreamSubject/');?>"+streamid, 
		success: function(data,textStatus,xhr)
		{ 
		$("#subject4").html(data);
		},
		error: function(xhr,textStatus,error)
		{ 
		alert(textStatus);
		} 
		});	
		}
	} 


/*	function myFunction() {
		var counter = document.getElementById('counter').innerHTML;
		var parsed = parseInt(counter);
		var result = parsed +1;
		document.getElementById('counter').innerHTML = result;
		rin = "myDIV"+result;
		
		var x = document.getElementById(rin);
		
		x.style.display = "block";
	  
	} 

	function myFunction1(clicked_object) {
		var id = clicked_object.getAttribute('data-view');
		var counter = document.getElementById('counter').innerHTML;
		var parsed = parseInt(counter);
		var result = parsed -1;
		rin = "myDIV"+id;
		document.getElementById('counter').innerHTML = result;
	    var x = document.getElementById(rin);
		x.style.display = "none";
	}*/
	function myFunction() {
		var counter = document.getElementById('counter').innerHTML;
		//alert(counter);
		if (counter <= 4) {
		var parsed = parseInt(counter);
		var result = parsed +1;
		
		document.getElementById('counter').innerHTML = counter;
		rin = "myDIV"+counter;
		/*if (counter == 3) {
            jQuery(this).prop('disabled',true);
			alert(counter);
        }
		else{
			 jQuery(this).prop('disabled',false);
			alert(counter);
		}*/
		var x = document.getElementById(rin);
		
		x.style.display = "block";
				document.getElementById('counter').innerHTML = result;

		}
	} 

	function myFunction1(clicked_object) {
		var id = clicked_object.getAttribute('data-view');
		var counter = document.getElementById('counter').innerHTML;
		var parsed = parseInt(counter);
		var result = parsed -1;
		rin = "myDIV"+id;
		document.getElementById('counter').innerHTML = id;
	//	alert(id);
	    var x = document.getElementById(rin);
		x.style.display = "none";
	}
	
	
	
	$(document).ready(function () {
		var check_select = document.getElementById('check_selected').value;
		if (check_select == 2) {
            rin = "myDIV"+1;
			var x = document.getElementById(rin);
			x.style.display = "block";
        }
		else if(check_select == 3) {
            rin = "myDIV"+1;
			var x = document.getElementById(rin);
			x.style.display = "block";
			rin1 = "myDIV"+2;
			var x1 = document.getElementById(rin1);
			x1.style.display = "block";
        }
		else if(check_select == 4) {
            rin = "myDIV"+1;
			var x = document.getElementById(rin);
			x.style.display = "block";
			rin1 = "myDIV"+2;
			var x1 = document.getElementById(rin1);
			x1.style.display = "block";
			rin2 = "myDIV"+3;
			var x2 = document.getElementById(rin2);
			x2.style.display = "block";
        }
		else if(check_select == 5) {
            rin = "myDIV"+1;
			var x = document.getElementById(rin);
			x.style.display = "block";
			rin1 = "myDIV"+2;
			var x1 = document.getElementById(rin1);
			x1.style.display = "block";
			rin2 = "myDIV"+3;
			var x2 = document.getElementById(rin2);
			x2.style.display = "block";
			rin3 = "myDIV"+4;
			var x3 = document.getElementById(rin3);
			x3.style.display = "block";
        }
	});
</script>
 