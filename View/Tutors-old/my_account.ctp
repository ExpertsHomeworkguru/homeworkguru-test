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
            <h2 class="heading-24">My Account</h2>
             
            <?php   echo $this->form->create('Tutor', array('onsubmit'=>'return validateMyAccount();','action' => 'myAccount','id'=>"formMyAccount"));?>
               <div class="form-group">
                  <?php
                     echo $this->form->input("firstname",array("id"=>"firstname","placeholder"=>"First Name","label"=>false,"class"=>"form-control","type"=>"text"));
                  ?>
               </div>
               <div class="form-group">
               <?php
                     echo $this->form->input("lastname",array("id"=>"lastname","placeholder"=>"Last Name","label"=>false,"class"=>"form-control","type"=>"text"));
                ?>
               </div>
               <div class="form-group">
                  <?php
                     echo $this->form->input("phone",array("id"=>"lastname","pattern"=>"^[0-9]{3,12}$","placeholder"=>"Mobile","label"=>false,"class"=>"form-control","type"=>"tel"));
                  ?>
               </div>
               <div class="form-group">
                  <?php
                     echo $this->form->input("email",array("id"=>"email","placeholder"=>"Email","label"=>false,"class"=>"form-control","type"=>"text"));
                ?>
            <span class='errorInputFont'></span>   
            </div>
               <div class="form-group">
                     <?php
                     echo $this->form->input("country",array("id"=>"country","placeholder"=>"Country","label"=>false,"class"=>"form-control","type"=>"select","options"=>$country_array,'selected'=>'96'));
                     ?>
               </div>
               <div class="form-group">
               <?php
                     echo $this->form->input("state",array("id"=>"state","placeholder"=>"State","label"=>false,"class"=>"form-control","type"=>"text"));
                ?>
               </div>
               <div class="form-group">
               <?php
                     echo $this->form->input("city",array("id"=>"city","placeholder"=>"City","label"=>false,"class"=>"form-control","type"=>"text"));
                ?>
               </div>
               <?php 
               $tutorsData = $this->Session->read('User');
               if(!isset($tutorsData["Tutor"])){                  
                ?>
               <div class="form-group">
               <?php
                     echo $this->form->input("password",array("id"=>"password","placeholder"=>"Password","label"=>false,"class"=>"form-control","type"=>"password"));
                ?>
               </div>
               <div class="form-group">               
               <?php
                     echo $this->form->input("repassword",array("id"=>"repassword","placeholder"=>"Re-type Password","label"=>false,"class"=>"form-control","type"=>"password"));
                ?>
               </div>
               <?php  } ?>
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