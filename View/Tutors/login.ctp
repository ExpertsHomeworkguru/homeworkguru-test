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
            <h2 class="heading-24">Login As A Tutor</h2>
             
            <?php   echo $this->form->create('Tutor', array('onsubmit'=>'return validateLogin();','action' => 'login','id'=>"formLogin"));?>
               <div class="form-group">
                  <?php
                     echo $this->form->input("username",array("id"=>"username","placeholder"=>"Email","label"=>false,"class"=>"form-control","type"=>"text"));
                  ?>
               </div>
               <div class="form-group">
               <?php
                     echo $this->form->input("password",array("id"=>"password","placeholder"=>"Password","label"=>false,"class"=>"form-control","type"=>"password"));
                ?>
               </div>               
               <div class="form-group">
               <div class="row">
                  <input type="submit" value="Save and Continue" class="btn btn-primary btn-block col-lg-4" id="submitMyProfile" >
               </div>
               </br>
                Don't Have An Account? <a href="/tutors/myAccount">Register</a>
               </div>               
            
            </form>
            <div style="text-align:right" ><a href="forget">Forgot Password Help For Tutors</a></div>
         </div>
      </div>
      
      <!-- /col -->
   </div>
   <!-- /row --> 
</div>