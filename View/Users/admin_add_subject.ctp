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
                <h2 class="heading-24">Add Subjects</h2>
            <?php
                echo $this->form->create('User', array('action' => 'addSubject','onsubmit'=>'return validateAddSubjects();','id'=>"formMysubjects","enctype"=>"multipart/form-data"));?>
                    <div class="form-group inner-section">
                        <?= $this->form->input("department",array('empty' => 'My Department',"options"=>$departments,"id"=>"department","label"=>false,"class"=>"subject-field","type"=>"select","value"=>$departmentId)); ?>      
                    </div>
                    <div class="form-group inner-section">
                        <?= $this->form->input("stream",array('empty' => 'My Stream',"options"=>$streams,"id"=>"stream","label"=>false,"class"=>"subject-field","type"=>"select","value"=>$streamId)); ?>             
                    </div>
                    <div class="form-group inner-section">
                        <?= $this->form->input("subjectname",array("id"=>"subjectname","Placeholder"=>"Enter Subject","label"=>false,"class"=>"subject-field","type"=>"text")); ?>
                        <span class="errorspan" id="spanSubject"></span>             
                    </div> 
                    <div class="form-group inner-section">
                        <?= $this->form->input("subject",array("id"=>"subject","options"=>$subjects,"label"=>false,"class"=>"subject-field","type"=>"select","multiple"=>"multiple")); ?>
                        <span class="errorspan" id="spanSubject"></span>             
                    </div>  
                    <div class="form-group inner-section"></div>
                    <div class="form-group inner-section">
                        <div class="row">
                            <input type="submit" value="Add Subject" class="add-subject-btn" id="submitMyProfile" >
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

<div id='subjectMap'>
<?php
    if(isset($subjectsMap) && !empty($subjectsMap)){ ?>
        <div class="streamsSubject">
            <table>
                <tr>
                    <th>Department</th>
                    <th>Stream</th>
                    <th>Subject</th>
                    <th>Action</td>
                </tr>
            <?php
                $uniqueSubject = [];
                //echo "<pre>";print_r($subjectsMap);exit;
                foreach($subjectsMap as $subject){
                    if(!in_array($subject['coresubjects']['id'],$uniqueSubject)){
                        array_push($uniqueSubject,$subject['coresubjects']['id']);  
                        $subjectmappingId = $subject['Stream_subject_mapping']['id']; ?>      
                        <tr>
                            <td><label class="deptName" ><?php echo $deptName; ?></label></td>
                            <td><label class="streamName" ><?php echo $subject['streams']['name']; ?></label></td>
                            <td><label class="subjectName" ><?php echo $subject['coresubjects']['name']; ?></label></td>
                            <td><span class="deleteSubject"><button class="subject-delete-btn" onclick="unmappedSubject(this,<?php echo $subjectmappingId; ?>)">Delete</button></span> </td>
                        </tr>
                <?php }
                } ?>
            </table>
        </div>
    <?php } ?>
</div>
 
<script type="text/javascript" > 
    jQuery('#subject').select2({
        tags: "true",
        placeholder: "Select Subject",
        allowClear: true, 
    });
</script>