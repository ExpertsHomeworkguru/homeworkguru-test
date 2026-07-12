<?php  
    $d                  = $this->request->data["Tutor"];
    $helpType           = isset($d["helpType"])?$d["helpType"]:1;
    $chargespriority    = isset($d["chargespriority"])?$d["chargespriority"]:1;
    $havPenTablet       = isset($d["havPenTablet"])?$d["havPenTablet"]:1;
    $sessionDelivery    = isset($d["sessionDelivery"])?explode(",",$d["sessionDelivery"]):[1,3];

    if($this->data["Tutor"]["helpType"] == 2){
        $dWord = "block";
        $dHour = "none";
    }else{
        $dWord = "none";
        $dHour = "block";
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
                <h2 class="heading-24">My Services</h2>
                 
                <?php   echo $this->form->create('Tutor', array('onsubmit'=>'return validateMyServices();','action' => 'myservices','id'=>"formMyServices","enctype"=>"multipart/form-data"));?>
                <div class="form-group">
                    <div class='section-title-small'><h5  >Type Of Help  ?</h5></div>         
                    <div  class ="form-control-half-nb"><input onclick="showChargesPerHour()"  class ="form-control-radio" type="radio" name="helpType" value= "1"  <?php if($helpType == 1){ ?>checked<?php } ?>/>Online Tutoring</div>
                    <div  class ="form-control-half-nb" ><input onclick="showChargesPerWord()" class ="form-control-radio" type="radio" name="helpType" value= "2"  <?php if($helpType == 2){ ?>checked<?php } ?>/>Academic Writing</div>
                    <span class="errorspan"></span>
                </div>
                <br/>
                <br/>
                <div class='section-title-small'><h5>Select Currency</h5></div>
                <div class="form-group">
                    <div class="input select">
                        <select name="currency" id="currency" class="form-control-half">
                            <option value="">Select Currency</option>
                            <option value="USD" <?= ($this->data["Tutor"]['selectCurrency']== 'USD')?'selected':''; ?>>USD $</option>
                            <option value="CAD" <?= ($this->data["Tutor"]['selectCurrency']== 'CAD')?'selected':''; ?>>CAD $</option>
                            <option value="Pound" <?= ($this->data["Tutor"]['selectCurrency']== 'Pound')?'selected':''; ?>>Pound £</option>
                            <option value="Euro" <?= ($this->data["Tutor"]['selectCurrency']== 'Euro')?'selected':''; ?>>Euro €</option>
                            <option value="INR" <?= ($this->data["Tutor"]['selectCurrency']== 'INR')?'selected':''; ?>>INR ₹</option>
                        </select>
                    </div>              
                </div>
                <br/><br/><br/>
                <div class='section-title-small'><h5>My Charges</h5></div>
                <div class="form-group">
                <?php 
                    echo $this->form->input("chargesPerHour",array("id"=>"charges","Placeholder"=>"Charges Per hour","label"=>false,"class"=>"form-control-half chargesPerHour","type"=>"text","style"=>'display:'.$dHour));
                    echo $this->form->input("chargesPerWord",array("id"=>"charges","Placeholder"=>"Charges Per Word","label"=>false,"class"=>"form-control-half chargesPerWord","type"=>"text","style"=>'display:'.$dWord));
                 ?>                      
                </div>
                <br/><br/><br/>
                <div class='section-title-small'><h5  >Session Delivered Through</h5></div>
                <div class="form-group">
                    <?php
                    $options = array(1 => 'Skype', 'Zoom', 'Google Hangout','Email');
                    $selected = $sessionDelivery;
                    echo $this->form->input('sessionDelivery', array('label'=>false,'multiple' => 'checkbox', 'options' => $options,'class'=>"form-control-radio" ,'selected' => $selected)); ?>                      
                </div>
                <div class="form-group"></div>
                <br/><br/><br/><br/>
                <div class="form-group">
                    <div class='section-title-small'><h5  >Do you have a Pen Tablet  ?</h5></div>         
                    <div  class ="form-control-half-nb"><input  class ="form-control-radio" type="radio" name="havPenTablet" value= "1" <?php if($havPenTablet == 1){ ?>checked<?php } ?> />Yes</div>
                    <div  class ="form-control-half-nb" ><input class ="form-control-radio" type="radio" name="havPenTablet" value= "2" <?php if($havPenTablet == 2){ ?>checked<?php } ?> />No</div>
                    <span class="errorspan"></span>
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