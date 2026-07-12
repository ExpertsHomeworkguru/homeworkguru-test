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
                <h2 class="heading-24">Add Service Sub Category</h2>
            <?php
                echo $this->form->create('User', ['action' => 'addSubCategories', "enctype" => "multipart/form-data"]); ?>
                                   
                <div class="form-group inner-section">
                    <?= $this->form->textarea("User.sub_category", [
                        "id" => "sub_category",
                        "placeholder" => "Enter service sub category",
                        "label" => false,
                        "class" => "subject-field",
                        "type" => "text"
                    ]); ?>
                    <span class="errorspan" id="spanSubject"></span>
                </div> 

                <div class="form-group inner-section">
                    <?= $this->Form->select(
                        "User.category_id", // Change from "sub_category" to "User.sub_category"
                        $helpsArray, // Dynamic options from database
                        [
                            "id" => "category_id",
                            "label" => false,
                            "class" => "subject-field",
                            "empty" => "Select a Category"
                        ]
                    ); ?>
                </div>

                <div class="form-group inner-section"></div>

                <div class="form-group inner-section">
                    <div class="row">
                        <input type="submit" value="Add Sub Category" class="add-subject-btn" id="submitMyProfile">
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

<div id='kk'>
<?php
    if(isset($subCategories) && !empty($subCategories)){ ?>
        <div class="streamsSubject">
            <table>
                <tr>
                    <th>Services Sub category</th>
                    <th>Services category</th>
                    <th>Action</td>
                </tr>
            <?php
                $uniqueSubject = [];
                foreach($subCategories as $subCategory){
                  ?>
                        <tr>
                          
                            <td><label class="streamName" ><?php echo $subCategory['service_subcategory']['subcategory_name']; ?></label></td>

                            <td><label class="streamName" ><?php echo $subCategory['helps']['help_name']; ?></label></td>
                          
                            <td><span class="deleteSubject"><button class="subject-delete-btn" onclick="unmappedSubCategory(this,<?php echo $subCategory['service_subcategory']['id']; ?>)">Delete</button></span> </td>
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