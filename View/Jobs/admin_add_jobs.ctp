<?php echo $this->Html->script('jquery-1.9.1');?>
<?php echo $this->Html->script('tinymce/jscripts/tiny_mce/tiny_mce');?>
<?php echo $this->Html->script('editor');?>
<?php echo $this->Html->script('select2.min');?>
<?php echo $this->Html->css('select2.min');?>
<?php echo $this->Html->script('validation');
echo $this->Html->script("ckeditor/ckeditor"); 
$qualification	=	array('2'=>'Under Graduate','3'=>'Graduate','4'=>'Post Graduate','6'=>'Doctrate');
$job_level	=	array('Fresher'=>'Fresher','Experienced'=>'Experienced');
$job_type	=	array('FULL_TIME'=>'FULL_TIME','PART_TIME'=>'PART_TIME', 'CONTRACTOR'=>'CONTRACTOR', 'TEMPORARY'=>'TEMPORARY', 'INTERN'=>'INTERN', 'VOLUNTEER'=>'VOLUNTEER', 'PER_DIEM'=>'PER_DIEM', 'OTHER'=>'OTHER');
$exp_yrs	=	array();
for($i=0;$i<25;$i++){
  $exp_yrs[$i] = $i;
}


$perks_benefits	=	array('Certificate'=>'Certificate','Flexible work hours'=>'Flexible work hours','Informal dress code'=>'Informal dress code','5 days a week'=>'5 days a week','Work From Home'=>'Work From Home','EPF/PF'=>'EPF/PF');
$emp_type	=	array('Permanent'=>'Permanent','Contractual'=>'Contractual');
$base_salary_unit = array('HOUR'=>'HOUR','DAY'=>'DAY','WEEK'=>'WEEK','MONTH'=>'MONTH','YEAR'=>'YEAR');
$job_category = array(
    'Teacher' => 'Teacher',
    'Professor' => 'Professor',
    'Principal' => 'Principal',
    'Vice Principal' => 'Vice Principal',
    'Lecturer' => 'Lecturer',
    'School Administrator' => 'School Administrator',
    'Office Assistant' => 'Office Assistant',
    'Receptionist' => 'Receptionist',
    'Admissions Coordinator' => 'Admissions Coordinator',
    'HR Manager' => 'HR Manager',
    'Finance Accounts Officer' => 'Finance Accounts Officer',
    'Facilities Manager' => 'Facilities Manager',
    'Janitor' => 'Janitor',
    'Custodian' => 'Custodian',
    'Security Guard' => 'Security Guard',
    'Transport Coordinator' => 'Transport Coordinator',
    'IT Support Technician' => 'IT Support Technician',
    'Librarian' => 'Librarian',
    'Lab Assistant' => 'Lab Assistant',
    'School Counselor' => 'School Counselor',
    'Special Education Aide' => 'Special Education Aide',
    'Nurse' => 'Nurse',
    'Medical Assistant' => 'Medical Assistant',
    'Career Guidance Counselor' => 'Career Guidance Counselor',
    'Social Worker' => 'Social Worker',
    'Sports Coach' => 'Sports Coach',
    'Arts Music Coordinator' => 'Arts Music Coordinator',
    'Event Planner' => 'Event Planner',
    'Club Coordinator' => 'Club Coordinator'
);

?>

<style>
    .subject-field{
        height: 40px;
        padding: 0 10px !important;
        border-radius: 5px;
        color: grey;
        width: 30%;
    }
    .inner-section{
        margin: 10px 0;
    }
    .add-subject-btn{
        padding: 10px;
    }
    #subjectMap button{
        padding: 5px;
    }
</style>
<table width="100%">
<tr>
    <td><?php # echo $this->Session->flash();?></td>
    
  </tr>
  <tr>
    <td>
<table width="100%" border="0" bgcolor="#004471" align="left">
  <tr>
    <td width="7%">&nbsp;</td>
    <td width="93%">
    <?php echo $this->form->create('Job',array('action'=>'addJobs','enctype'=>'multipart/form-data'));?>
    <table width="100%" border="0" bgcolor="#004471" style="font-family:Arial, Helvetica, sans-serif; font-size:12px;">
      <tr>
        <td colspan="2" align="left" bgcolor="#004471" style="font-size:16px;font-weight:bold; padding-left:100px;">Add Job</td>
        </tr>
      <tr>
        <td  colspan="2">
		<div style="color:#00CCFF;width:300px; font-size:12px;">
		<ul>
		<?php if(isset($errors)) foreach($errors as $error){ ?>
		
		 <?php if(!empty($error)) echo "<li>".$error."</li>";?>
		        
		<?php }?>
		</ul>
		</div></td>
      </tr>
       <tr>
        <td colspan="2" align="center" bgcolor="#004471" style="font-size:16px;font-weight:bold; padding-left:100px;">Job Category</td>
        </tr>
      <tr>
        <td width="26%" bgcolor="#004471" >Select Job Level</td>
        <td width="74%" bgcolor="#004471"><?php echo $this->form->select('Job.job_level',$job_level,array('class' => 'subject-field', 'empty' => 'Select Job Level')); ?></td>
      </tr>
       <tr>
        <td width="26%" bgcolor="#004471" >Select Country</td>
        <td width="74%" bgcolor="#004471"><?php echo $this->Form->select('Job.country_id', $country, array(
							    'empty' => 'Select Country', 
							    'class' => 'subject-field select2',
							        'required' =>true,
							    'onchange'=>'getCity(this.value)'
							    )
								); 
							?></td>
      </tr>
       <tr>
        <td width="26%" bgcolor="#004471" >Select State</td>
        <td width="74%" bgcolor="#004471"><?php echo $this->Form->select('Job.state', $city_array, array(
						    'empty' => 'Select State', 
						    'id' => 'citydata',
						        'required' =>true,
						    'class' => 'subject-field select2',
						    'onchange'=>'getCityProvince(this.value)')
						); ?></td>
      </tr>
       <tr>
        <td width="26%" bgcolor="#004471" >Select City/Province</td>
        <td width="74%" bgcolor="#004471"><?php echo $this->Form->select('Job.city', $tutorcity_array, array(
							    'empty' => 'Select City', 
							    'id' => 'tutorcity',
						        'required' =>true,
							    'class' => 'subject-field select2','onchange'=>'getLocality(this.value)'
							    )
							); ?></td>
      </tr>
       <tr>
        <td width="26%" bgcolor="#004471" >Select Locality</td>
        <td width="74%" bgcolor="#004471"><?php echo $this->form->select('Job.locality',$locality,array('empty' => 'Select Locality', 'id' => 'locality', 'required' =>true,
							    'class' => 'subject-field select2')); ?></td>
      </tr>
      
      <tr>
        <td bgcolor="#004471">Postal Code </td>
        <td bgcolor="#004471"><?php   echo $this->form->text('Job.postal_code',array('class'=>'subject-field','value'=>''));?></td>
      </tr>
      
      <tr>
        <td width="26%" bgcolor="#004471" >Organisation Name</td>
        <td width="74%" bgcolor="#004471"><?php   echo $this->form->text('Job.organisation',array('class'=>'subject-field','value'=>''));?></td>
      </tr>
       <tr>
        <td width="26%" bgcolor="#004471" >Organisation Logo</td>
        <td width="74%" bgcolor="#004471"> <?php   echo $this->form->file('Job.logo',array('class'=>'b bc h pl c mt2 w300'));?></td>
      </tr>
	  <tr>
        <td width="26%" bgcolor="#004471" >Organisation About</td>
        <td width="74%" bgcolor="#004471"><?php   echo $this->form->textarea('Job.org_about',array('class'=>'subject-field','value'=>''));?></td>
      </tr>
	  <tr>
        <td bgcolor="#004471">Organisation Website</td>
        <td bgcolor="#004471"><?php   echo $this->form->text('Job.org_website',array('class'=>'subject-field','value'=>''));?></td>
     </tr>
      
      <tr>
        <td colspan="2" align="center" bgcolor="#004471" style="font-size:16px;font-weight:bold; padding-left:100px;">Job Details</td>
        </tr>
      <tr>
        <td bgcolor="#004471">Job Title </td>
        <td bgcolor="#004471"><?php   echo $this->form->text('Job.job_title',array('class'=>'subject-field','value'=>''));?></td>
      </tr>
	  <tr>
        <td bgcolor="#004471">Job Type </td>
        <td width="74%" bgcolor="#004471"><?php echo $this->form->select('Job.job_type',$job_type,array('class'=>'subject-field', 'empty' => 'Select Job Type', )); ?></td>
      </tr>
	   <tr>
        <td bgcolor="#004471">Job Category </td>
        <td width="74%" bgcolor="#004471"><?php echo $this->form->select('Job.job_category',$job_category,array('class'=>'subject-field', 'empty' => 'Select Job Category', )); ?></td>
      </tr>
	  <tr>
        <td bgcolor="#004471">Job Description </td>
        <td bgcolor="#004471"><?php echo $this->form->textarea('Job.job_description', array('cols' => '60', 'rows' => '20','class'=>'ckeditor'));?></td>
      </tr>
	   <tr>
        <td bgcolor="#004471">Experience Range</td>
        <td bgcolor="#004471">
	 <?php echo $this->form->select('Job.experience_yrs',$exp_yrs,array('class'=>'subject-field', 'empty' => 'Select Experience')); ?>
		
				
				</td>
      </tr>
        <tr>
        <td bgcolor="#004471">Apply By(Deadline Date) </td>
  <td bgcolor="#004471"><?php   echo $this->form->date('Job.deadline',array('class'=>'subject-field','value'=>''));?></td>      </tr>
        <tr>
        <td bgcolor="#004471">No. of Vacancy </td>
  <td bgcolor="#004471"><?php   echo $this->form->number('Job.no_of_vacancy',array('class'=>'subject-field','value'=>''));?></td>      </tr>
    <tr>
        <td bgcolor="#004471">Employment Type</td>
        <td bgcolor="#004471">
	   <?php echo $this->form->select('Job.employment_type',$emp_type,array('class'=>'subject-field', 'empty' => 'Select Employment Type')); ?>
		
				</td>
      </tr>
	 <tr>
        <td bgcolor="#004471">Qualification</td>
        <td bgcolor="#004471">
	 
				<?= $this->form->input("qualification",array("options"=>$qualification,"label"=>false,"class"=>"subject-field","type"=>"select","onchange"=>"getCourse(this.value)")); ?>
				
				</td>
      </tr>
	   <tr>
        <td bgcolor="#004471">Course</td>
        <td bgcolor="#004471">
	   <?= $this->form->input("course",array('empty' => 'Course',"id"=>"course","options"=>$course,"label"=>false,"class"=>"subject-field","type"=>"select","placeholder"=>"Couse Name",)); ?>
				</td>
      </tr>
	    <tr>
        <td bgcolor="#004471">Department</td>
        <td bgcolor="#004471"> <select id="department" class="subject-field select2" name="data[Job][department]" data-id="0" onchange="getStream1(this.value)">
                                    <option value="">My Department</option>                            
                                    <?php
                                    foreach ($departments as $key => $department) { ?>
                                        <option value="<?= $key; ?>"><?= $department; ?></option>
                                    <?php } ?>
                                </select>
								</td>
						
      </tr>
	    <tr>
        <td bgcolor="#004471">Stream</td>
        <td bgcolor="#004471"> <select id="stream" class="subject-field select2" name="data[Job][stream]" data-id="0" onchange="getStreamSubject(this.value)">
                                    <option value="">My Courses</option>                            
                                    <?php
                                    foreach ($streams as $key1 => $stream) { ?>
                                        <option value="<?= $key1; ?>"><?= $stream; ?></option>
                                    <?php } ?>
                                </select>   
								</td>
						
      </tr>
	    <tr>
        <td bgcolor="#004471">Subject</td>
        <td bgcolor="#004471">
		<!--<select id="subject" class="form-subject-field select2" name="subject[]" data-id="0" style="height:100px;width:250px;" multiple>
                                    <option value="">My Subjects</option>                            
                                    <?php
                                    foreach ($subjects as $key1 => $subject) { ?>
                                        <option value="<?= $key1; ?>"><?= $subject; ?></option>
                                    <?php } ?>
                                </select> -->
                                <div id="subject"></div>
		</td>
						
      </tr>
        <tr>
        <td bgcolor="#004471">Select Language</td>
        <td bgcolor="#004471">
	 <select id="language" class="subject-field" name="language[]" multiple="true" style="height:100px;width:250px;" required>
                                                            <option value="English" >English</option>
                                                            <option value="Mandarin Chinese" >Mandarin Chinese</option>
                                                            <option value="Japanese" >Japanese</option>
                                                            <option value="Hindi" >Hindi</option>
                                                            <option value="Turkish" >Turkish</option>
                                                            <option value="Korean" >Korean</option>
                                                            <option value="German" >German</option>
                                                            <option value="Polish" >Polish</option>
                                                            <option value="Ukrainian" >Ukrainian</option>
                                                            <option value="Malay" >Malay</option>
                                                            <option value="Greek" >Greek</option>
                                                            <option value="Kaizak" >Kaizak</option>
                                                            <option value="Zulu" >Zulu</option>
                                                            <option value="Rundi" >Rundi</option>
                                                            <option value="Czech" >Czech</option>
                                                            <option value="French" >French</option>
                                                            <option value="Spanish" >Spanish</option>
                                                            <option value="Portuguese" >Portuguese</option>
                                                            <option value="Bengali" >Bengali</option>
                                                            <option value="Marathi" >Marathi</option>
                                                            <option value="Telugu" >Telugu</option>
                                                            <option value="Tamil" >Tamil</option>
                                                            <option value="Gujarati" >Gujarati</option>
                                                            <option value="Urdu" >Urdu</option>
                                                            <option value="Kannada" >Kannada</option>
                                                            <option value="Odia" >Odia</option>
                                                            <option value="Malayalam" >Malayalam</option>
                                                            <option value="Punjabi" >Punjabi</option>
                                                            <option value="Sanskrit" >Sanskrit</option>
                                                            <option value="Sinhalese" >Sinhalese</option>
                                                    </select>
		</td>
						
      </tr>
       <tr>
        <td colspan="2" align="center" bgcolor="#004471" style="font-size:16px;font-weight:bold; padding-left:100px;">Budget</td>
        </tr>
           <tr>
        <td bgcolor="#004471">Base Salary Unit</td>
        <td bgcolor="#004471">
	<?php echo $this->form->select('Job.base_salary_unit',$base_salary_unit,array('class' => 'subject-field', 'empty' => 'Select Base Salary Unit')); ?>
		</td>
						
      </tr>
       <tr>
        <td bgcolor="#004471">Select Currency</td>
        <td bgcolor="#004471">
	  <select name="data[Job][currency]" id="currency" class="subject-field" required>
                            <option value="">Select Currency</option>
                            <option value="USD" >USD $</option>
                            <option value="CAD">CAD $</option>
                            <option value="Pound">Pound £</option>
                            <option value="Euro">Euro €</option>
                            <option value="INR">INR ₹</option>
                        </select>
				</td>
      </tr>
         <tr>
        <td bgcolor="#004471">Enter Minimum CTC Amount</td>
        <td bgcolor="#004471">
	 <?php  echo $this->form->text('Job.amount',array('class'=>'subject-field','value'=>'', 'type' => 'number'));?>
				</td>
      </tr>
      
      <tr>
        <td bgcolor="#004471">Enter Maximum CTC Amount</td>
        <td bgcolor="#004471">
	 <?php  echo $this->form->text('Job.max_amount',array('class'=>'subject-field','value'=>'', 'type' => 'number', 'min' => '0'));?>
				</td>
      </tr>
      
        <tr>
        <td bgcolor="#004471">Perks and Benefits</td>
        <td bgcolor="#004471">
	<?php echo $this->form->select('Job.perks_benefits',$perks_benefits,array('class'=>'subject-field','multiple'=>'multiple','style'=>'height:100px;width:250px;')); ?>
		</td>
						
      </tr>
      
      
      
	 
	  
       <tr>
         <td height="20">Status</td>
         <td><?php $options = array('1' => ' Active','0' => ' InActive');
					$attributes = array(
					'legend' => false,
					'value' => true);
				echo $this->form->radio('Job.status',$options, $attributes);
		 ?></td>
       </tr>
       <tr>
        <td height="20">&nbsp;</td>
        <td><?php echo $this->form->submit( 'Save',array('onclick'=>'return addJobs();'));?></td>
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
	

 function getCity(aid){
  
if(aid!=''){
     $.ajax({ type: 'POST',
        //dataType: "json",
     url: "<?= $this->Html->url('/tutors/getCity/');?>"+aid, 
    // data: formData, 
     success: function(data,textStatus,xhr)
     { 
    
        $("#citydata").html(data);
        
        
     },
      error: function(xhr,textStatus,error)
      { 
      alert(textStatus);
       } 
    }); 
}
} 

function getCityProvince(aid){
   if(aid!=''){
   
       $.ajax({ type: 'POST',
         
       url: "<?= $this->Html->url('/users/getCityProvince/');?>"+aid, 
    
       success: function(data,textStatus,xhr)
       { 
    
         $("#tutorcity").html(data);                 
       },
        error: function(xhr,textStatus,error)
        { 
        alert(textStatus);
         } 
      });   
   }
}	
function getLocality(aid){
   if(aid!=''){
   
       $.ajax({ type: 'POST',
         
       url: "<?= $this->Html->url('/users/getLocality/');?>"+aid, 
    
       success: function(data,textStatus,xhr)
       { 
    
         $("#locality").html(data);                 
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

    $('#locality').change(function () {
        var pincode = $(this).find(':selected').data('pincode');
        $('#JobPostalCode').val(pincode || '');
    });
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