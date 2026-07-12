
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
                <h2 class="heading-24">Edit Locality</h2>
            <?php
                echo $this->form->create('User', array('action' => 'updateLocality',"enctype"=>"multipart/form-data","method"=>"post"));?>
               
              <?= $this->form->input('id', array('type' => 'hidden', 'value' => htmlspecialchars($locality[0]['Locality']['id']))); ?>
              
                     <div class="form-group inner-section">
                        <?= $this->form->textarea("locality",array("id"=>"locality","Placeholder"=>"Enter Locality","label"=>false,"class"=>"subject-field","type"=>"text",  "value" => htmlspecialchars($locality[0]['Locality']['locality']))); ?>
                        <span class="errorspan" id="spanSubject"></span>             
                    </div> 
                    
                    <div class="form-group inner-section">
                        <?php   echo $this->form->input('pincode',array("id"=>"pincode","Placeholder"=>"Enter Pincode","required"=>true,"label"=>false,"class"=>"subject-field","type"=>"text",  "value" => $locality[0]['Locality']['pincode'] )); ?>
                    </div>
                    
                    <div class="form-group inner-section">
                        <?php   echo $this->form->input('latitude',array("id"=>"latitude","Placeholder"=>"Enter Latitude","label"=>false,"class"=>"subject-field","type"=>"text",  "value" => $locality[0]['Locality']['latitude'] )); ?>
                    </div>
                    
                    <div class="form-group inner-section">
                        <?php   echo $this->form->input('longitude',array("id"=>"longitude","Placeholder"=>"Enter Longitude","label"=>false,"class"=>"subject-field","type"=>"text",  "value" => $locality[0]['Locality']['longitude'] )); ?>
                    </div>
                    
                    
                    
                    <div class="form-group inner-section"></div>
                    
                    
                    <div class="form-group inner-section"></div>
                    <div class="form-group inner-section">
                        <div class="row">
                            <input type="submit" value="Update" class="add-subject-btn">
                        </div>
                        <br>
                        <div class="row">
                            <a href="/admin/users/addLocality" class="add-subject-btn">Back</a>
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

<style>
.add-subject-btn {
    display: inline-block; /* Makes the link behave like a block element */
    padding: 10px 15px;   /* Adds padding for button-like appearance */
    background-color: #007bff; /* Bootstrap primary color */
    color: white;          /* Text color */
    text-decoration: none;  /* Removes underline */
    border-radius: 5px;    /* Rounded corners */
}

.add-subject-btn:hover {
    background-color: #0056b3; /* Darker shade on hover */
}
</style>

 <script>


   
$(document).ready(function(){
 
    $('.select2').select2();
});

 

    
   
      
  

</script> 


