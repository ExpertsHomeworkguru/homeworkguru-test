<?php  
 $d = $this->request->data["Tutor"];
 $helpType = isset($d["helpType"])?$d["helpType"]:1;
 $chargespriority = isset($d["chargespriority"])?$d["chargespriority"]:1;
 $havPenTablet = isset($d["havPenTablet"])?$d["havPenTablet"]:1;
 $sessionDelivery = isset($d["sessionDelivery"])?explode(",",$d["sessionDelivery"]):[1,3];
 //echo "<pre>";print_r($this->data["Tutor"]["helpType"]);exit;
 if($this->data["Tutor"]["helpType"] === 2){
    $dWord = "block";
    $dHour = "none";
 }else{
   $dWord = "block";
   $dHour = "none";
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
            Thank you for your Job Application with Homework Guru. We are glad to know that you would like to work with us. We will soon be contacting you for further discussions. 
         </div>
      </div>
      <!-- /col -->
   </div>
   <!-- /row --> 
</div>