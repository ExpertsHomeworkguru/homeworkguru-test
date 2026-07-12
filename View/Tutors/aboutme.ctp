<?php 
$qualification	=	array('2'=>'Under Graduate','3'=>'Graduate','4'=>'Post Graduate','6'=>'Doctrate');
$expArray = array();
for($exp = 0;$exp <=60;$exp++){
    $expDisplay = $exp;
    if($exp<10){
        $expDisplay = "0".$exp;
    }
    $expArray[$exp]=$expDisplay;
}	
$tutorImage = isset($this->data["Tutor"]["tutorImage"])?$this->data["Tutor"]["tutorImage"] : "" ;
$instituteImage = isset($this->data["Tutor"]["instituteImage"])?$this->data["Tutor"]["instituteImage"] : "" ;
$instituteAward = isset($this->data["Tutor"]["instituteAward"])?$this->data["Tutor"]["instituteAward"] : "" ;
$resume = isset($this->data["Tutor"]["file"])?$this->data["Tutor"]["file"] : "" ;
?>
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
            <h2 class="heading-24">About <?php echo ($account_type==2) ? 'Institute' : 'Me';?></h2>            
             
            <?php   echo $this->form->create('Tutor', array('onsubmit'=>'return validateAboutme();','action' => 'aboutme','id'=>"formAboutMe","enctype"=>"multipart/form-data"));?>
           
            <div class="form-group">
               <label for="tutorImage" class="form-control" id="labelTutorImage">
                  <?php  if($account_type==2) {echo ($tutorImage === "") ? "Select Your Logo" : "Change Your Logo";}else{echo ($tutorImage === "") ? "Select Your Image" : "Change Your Image";}?>
              </label>
               <?php 
            if($tutorImage){
               echo $this->form->input("id",array("type"=>"hidden"));
               echo $this->Html->image('images/tutorImage/'.$this->data["Tutor"]["tutorImage"], array('width' => '100px','alt'=>'aswq')); 
            }            
            ?>
               <?php
                     echo $this->form->input("tutorImage",array("accept"=>"image/*","id"=>"tutorImage","label"=>false,"style"=>"display:none;","placeholder"=>"Image","class"=>"form-control","type"=>"file"));
                  ?>
                  <div class="errorspan"></div>
               </div>
               <!--<div class="form-group">
               <label for="tutorResume" class="form-control" id="labelTutorResume">
                  <?php  echo ($resume === "") ? "Attach Your Resume" : "Update Your Resume : <span class='spanSmall' >".$resume."</span>";?>
              </label>               
                  <?php
                     echo $this->form->input("tutorResume",array("id"=>"tutorResume","label"=>false,
                     "style"=>"display:none;","placeholder"=>"Image","class"=>"form-control","type"=>"file"));
                  ?>
                  <div class="errorspan"></div>
               </div>-->

              <div class="form-group">
                <?php
                echo $this->form->input("description", array(
                    "id" => "description",
                    "maxlength" => "1000",
                    "placeholder" => "About Me",
                    "label" => false,
                    "class" => "form-control",
                    "type" => "textarea",
                    "required" => true // Adding required attribute
                ));
                ?>
            </div>
                <?php 
                //$account_type = 1;
                if($account_type==2) {
                ?>

                    <!-- ================= Institute Profile Section ================= -->
                    
                    <h3 class="mt-4">Institute Details</h3>
                    
                    <div class="form-group">
                        <?php
                        
                        echo $this->form->input(
                            'institute_year_of_incorporation',
                            [
                                'label' => false,
                                'empty' => 'Year of Incorporation',
                                'class' => 'form-control',
                                'type' => 'select',
                                'options' => array_combine(
                                                range(date('Y'), 1947),
                                                range(date('Y'), 1947)
                                            )
                            ]
                        );
                        ?>
                    </div>
                    
                    <div class="form-group">
                        <?php
                        echo $this->form->input('institute_total_years_operation', [
                            'placeholder' => 'Total Years of Operation',
                            'label' => false,
                            'class' => 'form-control'
                        ]);
                        ?>
                    </div>
                    
                    <div class="form-group">
                        <?php
                        echo $this->form->input('institute_total_branches', [
                            'placeholder' => 'Total Number of Branches',
                            'label' => false,
                            'class' => 'form-control'
                        ]);
                        ?>
                    </div>
                    
                    <div class="form-group">
                        <?php
                        echo $this->form->input('institute_business_type', [
                            'empty' => 'Type of Business',
                            'options' => [
                                'sole' => 'Sole Proprietorship',
                                'pvt_ltd' => 'Private Limited',
                                'public' => 'Public',
                                'llc' => 'LLC'
                            ],
                            'label' => false,
                            'class' => 'form-control',
                            'type' => 'select'
                        ]);
                        ?>
                    </div>
                    
                    <hr>
                    
                    <h3 class="mt-4">Social Media Links</h3>
                    
                    <div class="form-group">
                        <?php echo $this->form->input('institute_instagram', ['placeholder'=>'Instagram URL','label'=>false,'class'=>'form-control']); ?>
                    </div>
                    
                    <div class="form-group">
                        <?php echo $this->form->input('institute_linkedin', ['placeholder'=>'LinkedIn URL','label'=>false,'class'=>'form-control']); ?>
                    </div>
                    
                    <div class="form-group">
                        <?php echo $this->form->input('institute_twitter', ['placeholder'=>'Twitter URL','label'=>false,'class'=>'form-control']); ?>
                    </div>
                    
                    <div class="form-group">
                        <?php echo $this->form->input('institute_facebook', ['placeholder'=>'Facebook URL','label'=>false,'class'=>'form-control']); ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="instituteImage" class="form-control" id="labelinstituteImage">
                            <?php  echo ($instituteImage === "") ? "Select Your Institute Picture" : "Change Your Institute Picture";?>
                        </label>
                       <?php 
                            if($instituteImage){
                               echo $this->form->input("id",array("type"=>"hidden"));
                               echo $this->Html->image('images/instituteImage/'.$this->data["Tutor"]["instituteImage"], array('width' => '100px','alt'=>'aswq')); 
                            }            
                       
                            echo $this->form->input("instituteImage",array("accept"=>"image/*","id"=>"instituteImage","label"=>false,"style"=>"display:none;","placeholder"=>"Image","class"=>"form-control","type"=>"file"));
                          ?>
                          <div class="errorspan"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="instituteAward" class="form-control" id="labelinstituteAward">
                            <?php  echo ($instituteAward === "") ? "Select Your Institute Certification" : "Change Your Institute Certification";?>
                        </label>
                       <?php 
                            if($instituteAward){
                               echo $this->form->input("id",array("type"=>"hidden"));
                               echo $this->Html->image('images/instituteImage/'.$this->data["Tutor"]["instituteAward"], array('width' => '100px','alt'=>'aswq')); 
                            }            
                       
                            echo $this->form->input("instituteAward",array("accept"=>"image/*","id"=>"instituteAward","label"=>false,"style"=>"display:none;","placeholder"=>"Image","class"=>"form-control","type"=>"file"));
                          ?>
                          <div class="errorspan"></div>
                    </div>


                <?php
                    } else {
                ?>
                   <div class="form-group">
                   <?php
                         echo $this->form->input("qualification",array('empty' => 'Highest Qualification',"options"=>$qualification,"id"=>"qualification","placeholder"=>"Highest Qualification","label"=>false,"class"=>"form-control","type"=>"select"));
                    ?>
                    <span class="errorspan"></span>
                   </div>
                    <div class="form-group">
                        <select id="passing-year" class="passing-year form-control" name="passing_year">
                            <option value="">Select passing year</option>                            
                            <?php
                            for ($i = '1947'; $i <= date('Y') ; $i++) { ?>
                                <option value="<?= $i; ?>" <?= ($i == $this->data["Tutor"]['passing_year'])?"selected":"";?>><?= $i; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                   <div class="form-group">
                   <?php
                   $display= "none";
                   if(!empty($course)){
                      $display= "block";
                   }
                   echo $this->form->input("course",array('empty' => 'Course',"options"=>$course,"id"=>"course","placeholder"=>"Couse Name","label"=>false,"class"=>"form-control","type"=>"select"));
                   ?>
                    <span class="errorspan"></span>
                   </div>
    			    <div class="form-group">
                         <?php
                         echo $this->form->input("country_education",array("id"=>"country_education","empty"=>"Select Country of Education","label"=>false,"required"=>true,"class"=>"form-control","type"=>"select","options"=>$country_array,'onchange'=>'getUniversity(this.value)'));
                         ?>
                   </div>
    			     <div class="form-group">
                  
    				  <?php
                         echo $this->form->input("university",array("id"=>"university","empty"=>"Select University","label"=>false,"class"=>"form-control","type"=>"select","options"=>$institute_array,"required"=>true));
                         ?>
                   </div>
                   <div class="form-group">
                      <?php
                         echo $this->form->input("academicExp",array('empty' => 'Total Academic Experience (In Years)',"options"=>$expArray,"id"=>"academic_experience","placeholder"=>"Total Academic Experience","label"=>false,"class"=>"form-control","type"=>"select"));
                      ?>
                       <span class="spanSmall">Total Academic Experience (In Years)</span>
                      
                   </div>
                   <div class="form-group">
                      <?php
                         echo $this->form->input("industryExp",array('empty' => 'Total Industry Experience (In Years)',"options"=>$expArray,"id"=>"industry_experience","placeholder"=>"Total Industry Experience","label"=>false,"class"=>"form-control","type"=>"select"));
                    ?>
                    <span class="spanSmall">Total Industry Experience (In Years)</span>
                   </div>
                   <div class="form-group">
                         <?php
                         echo $this->form->input("jobprofile",array("id"=>"job_profile","maxlength"=>"50","placeholder"=>"Current Job Profile","label"=>false,"class"=>"form-control","type"=>"text"));
                         ?>
                   </div>
               
               <?php }?>
               <div class="form-group">
               <div class="row">
                   <input type="submit" value="Next" class="btn btn-primary btn-block" id="submitMyProfile" style="display:inline-block;">
                   <a  href="/tutors/myAccount" class="btn btn-danger btn-block" style="display:inline-block;">Previous</a>

                  
               </div>      
               </div>               
            </form>
         </div>
      </div>
      <!-- /col -->
   </div>
   <!-- /row --> 
</div>
<script>
function getUniversity(aid){
if(aid!=''){
	 $.ajax({ type: 'POST',
	    //dataType: "json",
	 url: "<?= $this->Html->url('/tutors/getUniversity/');?>"+aid, 
	// data: formData, 
	 success: function(data,textStatus,xhr)
	 { 
	
		$("#university").html(data);
		
	 	
	 },
	  error: function(xhr,textStatus,error)
	  { 
	  alert(textStatus);
	   } 
	});	
}
}

$(document).ready(function() {
      jQuery('#country_education').select2({
        tags: "true",
        placeholder: "Select Country of Education",
        allowClear: true, 
    });
      jQuery('#university').select2({
        tags: "true",
        placeholder: "Select University",
        allowClear: true, 
    });
      jQuery('#course').select2({
        tags: "true",
        placeholder: "Select Course",
        allowClear: true, 
    });
});

$(document).ready(function() {
    $('#description').on('input', function() {
        var words = this.value.match(/\S+/g).length;
        if (words < 50) {
            this.setCustomValidity('Description must be at least 50 words.');
        } else {
            this.setCustomValidity('');
        }
    });
});
    
</script>