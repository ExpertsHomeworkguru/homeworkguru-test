<?php 
$status = isset($this->data["Tutor"]["status"])?$this->data["Tutor"]["status"] : 1 ;
//$tutor_locality = isset($this->data["Tutor"]["tutor_locality"])?$this->data["Tutor"]["tutor_locality"] : '' ;
?>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCzgKheZU3K3p1009nu6shlvaO4-qwivSA&libraries=places"></script>

<!--<script type="text/javascript" src="js/jquery.min.js"></script>-->
<script>
      function initialize() {
        var autocomplete = new google.maps.places.Autocomplete(document.getElementById('city_goog_location'));

        autocomplete.addListener('place_changed', function() {
          var place = autocomplete.getPlace();
          
        });
      }
</script>
<style>
/* Layout */
.user_type {
    display: flex !important;
    gap: 20px;
}

/* Hide default radio */
.user_type input[type="radio"] {
    display: none;
}

/* Card style */
.user_type label {
    border: 2px solid #ddd;
    border-radius: 8px;
    padding: 16px 20px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 15px;
    font-weight: 500;
    transition: all 0.3s ease;
    background: #fff;
}

/* Hover */
.user_type label:hover {
    border-color: #22c55e;
}

/* Selected */
.user_type input[type="radio"]:checked + label {
    border-color: #22c55e;
    color: #22c55e;

</style>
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
            <h2 class="heading-24">Register As An Individual/Institute</h2>
             
            <?php   echo $this->form->create('Tutor', array('onsubmit'=>'return validateMyAccount();','action' => 'myAccount','id'=>"formMyAccount"));?>
                <div class="form-group user_type">
                    <?php
                    $isEdit = !empty($this->data['Tutor']['id']);
                    echo $this->form->input('status', array(
                        'type' => 'radio',
                        'options' => array(
                            '1' => ' I am an individual',
                            '2' => ' I run an institute'
                        ),
                        'legend' => false,       // remove default legend
                        'label' => true,        // remove main label
                        'div' => false,          // no extra div
                        'class' => 'radio-inline',
                        'separator' => '', // spacing between radios
                        'default' => $status,       // default selection (optional)
                        'disabled' => $isEdit,
                    ));
                    ?>
               </div>
               
               <div class="form-group">
                  <?php
                     echo $this->form->input("institute_name",array("id"=>"institute_name","placeholder"=>"Institute Name","label"=>false,"class"=>"form-control","type"=>"text"));
                  ?>
               </div>
               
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
                     echo $this->form->input("country",array("id"=>"country","placeholder"=>"Country","label"=>false,"class"=>"form-control","required"=>true,"type"=>"select","options"=>$country_array,'onchange'=>'getCity(this.value)', "empty" => "Select Country"));
                     ?>
               </div>
                  
               <div class="form-group">
               <?php
                    // echo $this->form->input("city",array("id"=>"citydata",'class'=>'form-control', 'empty'=>'Select Sub-Area','options'=>$city));
                ?>
				  <?php
                     echo $this->form->input("state",array("id"=>"citydata","placeholder"=>"state","label"=>false,"class"=>"form-control","required"=>true,"type"=>"select","options" => $citydata,'onchange'=>'getCityProvince(this.value)'));
                     ?>
               </div>
               
                <div class="form-group">
                    <?php
                        echo $this->form->input("tutorcity",array("id"=>"cityprovincedata","placeholder"=>"city","label"=>false,"class"=>"form-control","required"=>true,"type"=>"select","options"=>$cityprovincedata,'onchange'=>'getCityLocality(this.value)'));
                    ?>
                </div>
                <div class="form-group">
                    <?php
                        //echo $this->form->input("locality_id",array("id"=>"localitydata","placeholder"=>"Locality","label"=>false,"class"=>"form-control","required"=>true,"type"=>"select","options"=>$localitydata));
                        echo $this->form->input('locality_id', [
                        'type' => 'select',
                        "placeholder"=>"Select Locality",
                        'empty' => 'Select Locality',
                        'id' => 'locality_id',
                        'options' => $options,
                        'data' => $attributes,
                        'class'=>'form-control',
                        'required'=>true,
                        'label' => false,
                    ]);
                    ?>
                </div>

                <div class="form-group">
                    <?php
                        echo $this->form->input("pincode", array(
                        "id" => "pincode",
                        "placeholder" => "Pincode",
                        "label" => false,
                        "class" => "form-control",
                        "required" => true,
                        "value" => $pincode
                    ));
                    ?>
                </div>
                <div class="form-group">
                  <?php
                     echo $this->form->input("institute_address",array("id"=>"institute_address","placeholder"=>"Institute Address","label"=>false,"class"=>"form-control","type"=>"text"));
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
             
               <?php  } ?>
               
                <div class="form-group">
                            <div class="form-check form-check-xs custom-checkbox">
                            <input type="checkbox" class="form-check-input" name="agreeCheckboxUser" id="UserAgree" checked onfocus="javascript:if(this.value=='Terms'){this.value=''};" onblur="javascript:if(this.value==''){this.value='Terms'};">
                            <label class="form-check-label" for="agree_checkbox_user">I agree to Homework Guru</label> <a tabindex="-1" href="http://www.homeworkguru.com/Privacy+Policy">Privacy Policy</a> &amp; <a tabindex="-1" href="http://www.homeworkguru.com/Terms+Of+Service"> Terms.</a>
                            </div>
                        </div>
                        
                        
               <div class="form-group">
               <div class="row">
                  <input type="submit" value="Save and Continue" class="btn btn-primary btn-block col-lg-4" id="submitMyProfile" >
                 
               </div>
                <?php  if(!isset($tutorsData["Tutor"])){                  
                ?>
               </br>
                Already Registered, please login as a tutor <a href="/tutors/login">Login</a>
                <?php } ?>
               </div>               
            </form>
         </div>
      </div>
      <!-- /col -->
   </div>
   <!-- /row --> 
</div>
<script>
    function getCity(aid, selectedState = null){
        if(aid!=''){
        	 $.ajax({ type: 'POST',
        	    //dataType: "json",
        	 url: "<?= $this->Html->url('/tutors/getCity/');?>"+aid, 
        	// data: formData, 
        	 success: function(data,textStatus,xhr)
        	 { 
        	
        		$("#citydata").html(data);
        		if(selectedState){
                  $("#citydata").val(selectedState);
                }
        		
        	 	
        	 },
        	  error: function(xhr,textStatus,error)
        	  { 
        	  alert(textStatus);
        	   } 
        	});	
        }
    }
    
    function getCityProvince(aid, selectedCity = null){
        if(aid!=''){
        	 $.ajax({ type: 'POST',
        	    //dataType: "json",
        	 url: "<?= $this->Html->url('/users/getCityProvince/');?>"+aid, 
        	// data: formData, 
        	 success: function(data,textStatus,xhr)
        	 { 
        	
        		$("#cityprovincedata").html(data);
        		if(selectedCity){
                  $("#cityprovincedata").val(selectedCity);
                }
        	 	
        	 },
        	  error: function(xhr,textStatus,error)
        	  { 
        	  alert(textStatus);
        	   } 
        	});	
        }
    }
    
    function getCityLocality(aid, selectedLocality = null){
        if(aid!=''){
        	 $.ajax({ type: 'POST',
        	    //dataType: "json",
        	 url: "<?= $this->Html->url('/users/getLocality/');?>"+aid, 
        	// data: formData, 
        	 success: function(data,textStatus,xhr)
        	 { 
        	
        		$("#locality_id").html(data);
        		if(selectedLocality){
                  $("#locality_id").val(selectedLocality);
                }
        	 	
        	 },
        	  error: function(xhr,textStatus,error)
        	  { 
        	  alert(textStatus);
        	   } 
        	});	
        }
    }


    $(document).ready(function () {
        var countryId = <?= json_encode($countryid); ?>;
        var stateId   = <?= json_encode($stateid); ?>;
        var cityId    = <?= json_encode($selectedcityid); ?>;
        var localityId  = <?= json_encode($this->data["Tutor"]["locality_id"]); ?>;
        // Country
        $("#country").val(countryId);

        // Load states → then select
        getCity(countryId, stateId);
    
        // Load cities → then select
        getCityProvince(stateId, cityId);
        
        getCityLocality(cityId,localityId);
    });
    
    
    function toggleInstituteSelect(status) {
        if (status == 2) {
            $('#institute_name, #institute_address')
                .show()
                .prop('disabled', false);
            // placeholder change
            $('#firstname').attr('placeholder', 'Institute\'s Owner First Name');
            $('#lastname').attr('placeholder', 'Institute\'s Owner Last Name');
        } else {
            $('#institute_name, #institute_address')
                .hide()
                .prop('disabled', true)
                .val(''); // optional: reset value
            // placeholder change
            $('#firstname').attr('placeholder', 'First Name');
            $('#lastname').attr('placeholder', 'Last Name');
            
        }
    }

    $(document).ready(function () {
        // Initial load (edit page / refresh)
        var selectedStatus = $('input[name="data[Tutor][status]"]:checked').val();
        toggleInstituteSelect(selectedStatus);
    
        // On change
        $('input[name="data[Tutor][status]"]').on('change', function () {
            toggleInstituteSelect($(this).val());
        });
        
        $('#locality_id').change(function () {
            var pincode = $(this).find(':selected').data('pincode');
            $('#pincode').val(pincode || '');
        });
    });

</script>