<?php 
//echo "<pre>";print_r($streamId);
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
<div class="container mt-5">
    <div class="row"> 
        <div class="col-lg-8">
            <div class="contactForm  successmessage" >
                <div class='text-center' >
                    <?php echo $this->Session->flash(); ?>
                </div>
            </div>
            <div class="box-detail clearfix">
                <h2 class="heading-24">Add Questions</h2>
            <?php
                echo $this->form->create('Page', array('action' => 'addQuestion','onsubmit'=>'return validateAddSubjects();','id'=>"formMysubjects","enctype"=>"multipart/form-data"));?>
                    <div class="form-group inner-section">
                        <?= $this->form->input("dep_id",array('empty' => 'My Department',"options"=>$departments,"id"=>"department","label"=>false,"class"=>"subject-field","type"=>"select","value"=>$departmentId)); ?>      
                    </div>
                    <div class="form-group inner-section">
                        <?= $this->form->input("stream_id",array('empty' => 'My Stream',"options"=>$streams,"id"=>"stream","label"=>false,"class"=>"subject-field","type"=>"select","value"=>$streamId,"onchange"=>"getStreamSubject(this.value)")); ?>             
                    </div>
                    <div class="form-group inner-section">
                       <select id="subjectnew" class="form-control select2" name="subject" data-id="0" style="height:160px;width:300px;" ,onchange="getQuestion(this.value)">
                                    <option value="">My Subjects</option>                            
                                    <?php
                                    foreach ($subjects as $key1 => $subject) { ?>
                                        <option value="<?= $key1; ?>"><?= $subject; ?></option>
                                    <?php } ?>
                                </select>       
                    </div>  
                    <div class="form-group inner-section">
                        <?= $this->form->textarea("question",array("id"=>"questionname","Placeholder"=>"Enter Question with comma","label"=>false,"class"=>"subject-field","type"=>"textarea")); ?>
                        <span class="errorspan" id="spanSubject"></span>             
                    </div> 
                    
                    <div class="form-group inner-section"></div>
                    <div class="form-group inner-section">
                        <div class="row">
                            <input type="submit" value="Add Question" class="add-subject-btn" id="submitMyProfile" >
                        </div>      
                    </div>               
                </form>
            </div>
            </div>
        </div>
      <!-- /col -->
    </div>
   <!-- /row --> 
</div>

 <div id='questionsMap'>
<?php
    if(isset($questionsMap) && !empty($questionsMap)){ ?>
        <div class="streamsSubject">
            <table>
                <tr>
                   
                    <th>Stream</th>
                    <th>Subject</th>
                    <th>Question</th>
                    <th>Action</td>
                </tr>
            <?php
            //////////////change variable name//////////////////
                $uniqueSubject = [];
                //echo "<pre>";print_r($subjectsMap);exit;
                foreach($questionsMap as $question){
                   
                        $questionmappingId = $question['Question']['id']; ?>      
                        <tr>
                           
                            <td><label class="streamName" ><?php echo $question['streams']['name']; ?></label></td>
                            <td><label class="subjectName" ><?php echo $question['coresubjects']['name']; ?></label></td>
                             <td><label class="subjectName" ><?php echo $question['Question']['question']; ?></label></td>
                            <td><span class="deleteSubject"><button class="subject-delete-btn" onclick="unmappedQuestion(this,<?php echo $questionmappingId; ?>)">Delete</button></span> </td>
                        </tr>
                <?php 
                } ?>
            </table>
        </div>
    <?php } ?>
</div>
<script type="text/javascript" > 
    jQuery('#subjectnew').select2({
        tags: "true",
        placeholder: "Select Subject",
        allowClear: true, 
    });
    
    function getStreamSubject(streamid){
		 var id = jQuery(this).attr('data-id');
		//alert(id);
		if(streamid!=''){
		 $.ajax({ type: 'POST',
		 url: "<?= $this->Html->url('/tutors/getStreamSubjectId/');?>"+streamid, 
		 success: function(data,textStatus,xhr)
		 { 
		   $("#subjectnew").html(data);
		 },
		 error: function(xhr,textStatus,error)
		 { 
		  alert(textStatus);
		 } 
		});	
		}
	} 
	
	
   
	
$("#subjectnew").change(function(){
        var sub = $(this).val();
      
        $.ajax({url: "<?= $this->Html->url('/admin/Pages/getQuestion/');?>"+sub, success: function(result){

           //$('#subjectMap').html('');
           $('#questionsMap').html(result);
         }});
    });
	

</script>