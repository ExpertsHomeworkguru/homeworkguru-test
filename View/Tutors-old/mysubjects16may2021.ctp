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
             
            <?php   echo $this->form->create('Tutor', array('onsubmit'=>'return validateMySubjects();','action' => 'mysubjects','id'=>"formMysubjects","enctype"=>"multipart/form-data"));?>
                
 
               <div class="form-group">
               <?php
                     echo $this->form->input("department",array('empty' => 'My Department',"options"=>$departments,"id"=>"department","label"=>false,"class"=>"form-control","type"=>"select"));
                ?>             
               </div>
               <div class="form-group">
               <?php
                     echo $this->form->input("stream",array('empty' => 'My Courses',"options"=>$streams,"id"=>"stream","label"=>false,"class"=>"form-control","type"=>"select"));
                ?>             
               </div>
               <div class="form-group">
               <?php
                     echo $this->form->input("grade",array('placeholder' => 'Grade',"options"=>$grades,"id"=>"grade","label"=>false,"class"=>"form-control","style"=>"padding:2px;font-weight:2px;","type"=>"select","multiple"=>true));
                ?>             
               <span class="spanSmall">You can select more than one Grade</span>
               </div> 
               
               <div class="form-group">
               <?php
                     echo $this->form->input("subject",array("id"=>"subject","Placeholder"=>"Select Subject","label"=>false,"class"=>"form-control","type"=>"text"));

                ?>
                <span class="spanSmall">You can select more than one Subject</span>
                <span class="errorspan" id="spanSubject"></span>             
               </div>  
               <div class="form-group">  </div>  
               <h2 class="heading-24">Available Timings </h2>
               <div class="form-group">
                  <label >Start Time</label>
               <?php
                     echo $this->form->input("startTimeHour",array("id"=>"startTimeHour","default"=>"Select Start Time (HH)",
                     "label"=>false,"class"=>"form-control-half","type"=>"select","options"=>$hourArray));
                ?>
                <?php
                     echo $this->form->input("startTimeMin",array("id"=>"startTimeMin","default"=>"Select Start Time (MM)",
                     "label"=>false,"class"=>"form-control-half","type"=>"select","options"=>$minArray));
                ?>                      
            </div>
            
            <div class="form-group">
            <label align="center" >End Time</label>
               <?php
                     echo $this->form->input("endTimeHour",array("id"=>"endTimeHour","label"=>"Select End Time (HH)",
                     "label"=>false,"class"=>"form-control-half","type"=>"select","options"=>$hourArray));
                ?>
                <?php
                     echo $this->form->input("endTimeMin",array("id"=>"endTimeMin","default"=>"Select End Time (MM)",
                     "label"=>false,"class"=>"form-control-half","type"=>"select","options"=>$minArray));
                ?>                      
			   </div>
			     
            <div class="form-group">
               <?php
            //         echo $this->form->input("charges",array("id"=>"charges","Placeholder"=>"Charges Per hour","label"=>false,"class"=>"form-control","type"=>"text"));
                ?>             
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
$( "#subject" ).autocomplete({
    source: [<?php echo $subjects; ?>]
});

$('#grade').select2({
   tags: "true",
  placeholder: "Select Grade",
  allowClear: true, 
});

</script>
 