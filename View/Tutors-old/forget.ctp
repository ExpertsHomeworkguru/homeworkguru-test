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
            <h2 class="heading-24">Login</h2>
             
            <?php   echo $this->form->create('Tutor', array('action' => 'forget','id'=>"formLogin", "onsubmit"=>"return validateForget()"));?>
               <div class="form-group">
                  <?php
                     echo $this->form->input("Tutor.username",array("id"=>"username","placeholder"=>"Email/Mobile","label"=>false,"class"=>"form-control","id"=>"email_mobile","type"=>"text"));
                  ?>
               </div>
                             
               <div class="form-group">

                  
               <div class="row">

                  <input type="submit" value="next" class="btn btn-primary btn-block col-lg-4" id="submitMyProfile" >
                       
               </div>   
               <!--<a href="https://localhost/hw/tutors/index">forget password</a>   -->
              
               </div>               
            </form>
         </div>
      </div>
      <!-- /col -->
   </div>
   <!-- /row --> 
</div>
<script>
function validateForget() {
  let email_mobile = $("#email_mobile").val();
  if (email_mobile == "") {
   $("#email_mobile").addClass("errorInput");
   return false; 
  }  
}
</script>