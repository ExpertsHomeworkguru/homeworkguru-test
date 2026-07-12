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
            <h2 class="heading-24">Change Password</h2>
             
            <?php   echo $this->form->create('Tutor', array('onsubmit'=>'return validateMyPassword();','action' => 'forgetpassword?code='.$_REQUEST['code'],'id'=>"formChangepassword","enctype"=>"multipart/form-data"));?>
                
          <!--  <div class="form-group">
               <?php
                     echo $this->form->input("oldpassword",array("id"=>"oldpassword","placeholder"=>"Old Password","label"=>false,"class"=>"form-control","type"=>"password"));
                ?>
               </div>-->
            <div class="form-group">
               <?php
                     echo $this->form->input("password",array("id"=>"password","placeholder"=>"New Password","label"=>false,"class"=>"form-control","type"=>"password"));
                ?>
               </div>
               <div class="form-group">               
               <?php
                     echo $this->form->input("repassword",array("id"=>"repassword","placeholder"=>"Confirm New Password","label"=>false,"class"=>"form-control","type"=>"password"));
                ?>
                <div class="errorspan"></div>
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
</script>