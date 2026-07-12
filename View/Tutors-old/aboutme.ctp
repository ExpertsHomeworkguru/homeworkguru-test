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
            <h2 class="heading-24">About Me</h2>            
             
            <?php   echo $this->form->create('Tutor', array('onsubmit'=>'return validateAboutme();','action' => 'aboutme','id'=>"formAboutMe","enctype"=>"multipart/form-data"));?>
           
            <div class="form-group">
               <label for="tutorImage" class="form-control" id="labelTutorImage">
                  <?php  echo ($tutorImage === "") ? "Select Your Image" : "Change Your Image";?>
              </label>
               <?php 
            if($tutorImage){
               echo $this->form->input("id",array("type"=>"hidden"));
               echo $this->Html->image('images/tutorImage/'.$this->data["Tutor"]["tutorImage"], array('width' => '200px','alt'=>'aswq')); 
            }            
            ?>
               <?php
                     echo $this->form->input("tutorImage",array("accept"=>"image/*","id"=>"tutorImage","label"=>false,"style"=>"display:none;","placeholder"=>"Image","class"=>"form-control","type"=>"file"));
                  ?>
                  <div class="errorspan"></div>
               </div>
               <div class="form-group">
               <label for="tutorResume" class="form-control" id="labelTutorResume">
                  <?php  echo ($resume === "") ? "Attach Your Resume" : "Update Your Resume : <span class='spanSmall' >".$resume."</span>";?>
              </label>               
                  <?php
                     echo $this->form->input("tutorResume",array("id"=>"tutorResume","label"=>false,
                     "style"=>"display:none;","placeholder"=>"Image","class"=>"form-control","type"=>"file"));
                  ?>
                  <div class="errorspan"></div>
               </div>

               <div class="form-group">
                     <?php
                     echo $this->form->input("description",array("id"=>"description","maxlength"=>"1000","placeholder"=>"About Me","label"=>false,"class"=>"form-control","type"=>"textarea"));
                     ?>
               </div>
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
               echo $this->form->input("course",array('empty' => 'Course',"style"=>"display:$display","options"=>$course,"id"=>"course","placeholder"=>"Couse Name","label"=>false,"class"=>"form-control","type"=>"select"));
         //      echo $this->form->input("stream",array('empty' => 'My Stream',"options"=>$streams,"id"=>"stream","label"=>false,"class"=>"form-control","type"=>"select"));
               ?>
                <span class="errorspan"></span>
               </div>
               <div class="form-group">
                  <?php
                     echo $this->form->input("academicExp",array('empty' => 'Total Academic Experience (In Years)',"options"=>$expArray,"id"=>"academic_experience","placeholder"=>"Total Academic Experience","label"=>false,"class"=>"form-control","type"=>"select"));
                  ?>
                   <span class="spanSmall">Experience In Years</span>
                  
               </div>
               <div class="form-group">
                  <?php
                     echo $this->form->input("industryExp",array('empty' => 'Total Industry Experience (In Years)',"options"=>$expArray,"id"=>"industry_experience","placeholder"=>"Total Industry Experience","label"=>false,"class"=>"form-control","type"=>"select"));
                ?>
                <span class="spanSmall">Experience In Years</span>
               </div>
               <div class="form-group">
                     <?php
                     echo $this->form->input("jobprofile",array("id"=>"job_profile","maxlength"=>"50","placeholder"=>"Current Job Profile","label"=>false,"class"=>"form-control","type"=>"text"));
                     ?>
               </div>               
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