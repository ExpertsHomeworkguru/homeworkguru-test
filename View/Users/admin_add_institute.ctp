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
                    <?php //echo $this->Session->flash(); ?>
					<?php echo $this->Flash->render(); ?>
                </div>
            </div>
			</br>
            <div class="box-detail clearfix">
                <h2 class="heading-24">Add Institutes</h2>
            <?php
                echo $this->form->create('User', array('action' => 'addInstitute','id'=>"formMysubjects","enctype"=>"multipart/form-data"));?>
                    <div class="form-group inner-section">
                        <?= $this->form->input("country_id",array('empty' => 'Select Country',"options"=>$country,"id"=>"country","label"=>false,"class"=>"subject-field select2","type"=>"select")); ?>      
                    </div>
                   
                    <div class="form-group inner-section">
                        <?= $this->form->textarea("institute",array("id"=>"institute","Placeholder"=>"Enter institute with comma","label"=>false,"class"=>"subject-field","type"=>"text")); ?>
                        <span class="errorspan" id="spanSubject"></span>             
                    </div> 
                   
                    <div class="form-group inner-section"></div>
                    <div class="form-group inner-section">
                        <div class="row">
                            <input type="submit" value="Add Institute" class="add-subject-btn" id="submitMyProfile" >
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
    if(isset($institutesMap) && !empty($institutesMap)){ ?>
        <div class="streamsSubject">
            <table>
                <tr>
                    <th>Country</th>
                    <th>Institutes</th>
                    <th>Action</td>
                </tr>
            <?php
                $uniqueSubject = [];
                //echo "<pre>";print_r($subjectsMap);exit;
                foreach($institutesMap as $institute){
                    $id= $institute['Institute']['id'];
                  ?>
                        <tr>
                          
                            <td><label class="streamName" ><?php echo $institute['countries']['country_name']; ?></label></td>
                            <td><label class="subjectName" ><?php echo $institute['Institute']['institute']; ?></label></td>
                            <td><span class="deleteSubject"><button class="subject-delete-btn" onclick="unmappedInstitute(this,<?php echo $id; ?>)">Delete</button></span> </td>
                        </tr>
                <?php 
                } ?>
            </table>
        </div>
    <?php } ?>
</div>
<div id="new">
</div>
 <script>
$(document).ready(function(){
  
 
$('.select2').select2();
});
</script>
<script type="text/javascript" > 
$("#country").change(function(){
        var country_id = $(this).val();
        $.ajax({url: "<?= $this->Html->url('/admin/Users/getInstitute/');?>"+country_id, success: function(result){

           //$('#subjectMap').html('');
           $('#subjectMap').html(result);
         }});
    });
	
    jQuery('#subject').select2({
        tags: "true",
        placeholder: "Select Subject",
        allowClear: true, 
    });
</script>