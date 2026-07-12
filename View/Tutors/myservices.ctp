<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCzgKheZU3K3p1009nu6shlvaO4-qwivSA&libraries=places"></script>
<script>
      function initialize() {
        var autocomplete = new google.maps.places.Autocomplete(document.getElementById('job_location'));

        autocomplete.addListener('place_changed', function() {
          var place = autocomplete.getPlace();
          
        });
      }
</script>

<?php  

    //get the experttype and subtype of tutor
        $tutor_id = $this->request->data["Tutor"]["id"];
        $status = $this->request->data["Tutor"]["status"];
        $result2 = mysqli_query($con, "SELECT expert_type FROM tutors where id=$tutor_id");
        $row2 = mysqli_fetch_array($result2);
        $experttype= $row2['expert_type'];
                 
        $result2 = mysqli_query($con, "SELECT expert_subtype FROM tutors where id=$tutor_id");
        $row2 = mysqli_fetch_array($result2);
        $expertsubtype= $row2['expert_subtype'];
    //end of experttype and subtype
        
    $d                  = $this->request->data["Tutor"];
    $helpType           = isset($d["helpType"])?$d["helpType"]:1;
    $chargespriority    = isset($d["chargespriority"])?$d["chargespriority"]:1;
    $havPenTablet       = isset($d["havPenTablet"])?$d["havPenTablet"]:1;
    $sessionDelivery    = isset($d["sessionDelivery"])?explode(",",$d["sessionDelivery"]):[1,3];
    $technologyExperience    = explode(",",$d["technologyExperience"]);
    $toolsAvailable    = explode(",",$d["toolsAvailable"]);
    $writingType    = explode(",",$d["writingType"]);
    $whiteboardExperience    = $d["whiteboardExperience"];
    $distance_travel = $d["distance_travel"];
     $job_location = $d["job_location"];
     
    // if($this->data["Tutor"]["helpType"] == 2){
    if($experttype == "academic"){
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
                 
                <?php   echo $this->form->create('Tutor', array('action' => 'myservices','id'=>"formMyServices","enctype"=>"multipart/form-data"));?>
				    <div class='section-title-small'><h5>Select Currency</h5></div>
                <div class="form-group">
                    <div class="input select">
                         <select name="currency" id="countrySelect" class="form-control-half">
                            <option value="">Select Currency</option>
                            <option value="USD" <?= ($this->data["Tutor"]['selectCurrency']== 'USD')?'selected':''; ?>>USD $</option>
                            <option value="CAD" <?= ($this->data["Tutor"]['selectCurrency']== 'CAD')?'selected':''; ?>>CAD $</option>
                            <option value="Pound" <?= ($this->data["Tutor"]['selectCurrency']== 'Pound')?'selected':''; ?>>Pound £</option>
                            <option value="Euro" <?= ($this->data["Tutor"]['selectCurrency']== 'Euro')?'selected':''; ?>>Euro €</option>
                            <option value="INR" <?= ($this->data["Tutor"]['selectCurrency']== 'INR')?'selected':''; ?>>INR ₹</option>
                        </select>
                    </div>              
                </div>
		</br>		
		</br>		
               <div class="form-group">
                        <div class='section-title-small'><h5  >Primary Service</h5></div>         
                           <?php $Experttype = $expert_type['Tutor']['expert_type'];
                          $Expertsubtype = $expert_subtype['Tutor']['expert_subtype']; 
                          if (isset($Experttype) && isset($Expertsubtype)) {
                            ?>
                             <div class="form-row">
                          <div class="form-group col-md-6">
                                <?php
                                echo $this->form->input("expert_type",array("id"=>"expert_type",'placeholder' => 'Expert type',"label"=>false,"class"=>"form-control","required"=>true,"type"=>"select","options"=> [''=>'Select expert type','tutor' => 'Tutor', 'trainer' => 'Trainer', 'academic' => 'Academic Writer', 'counselors' => 'Counselors', 'teacher' => 'Teacher', 'professor' => 'Professor', 'academic assistant' => 'Academic Assistant', 'data entry analyst' => 'Data Entry Analyst', 'institute' => 'Institute' ],"value" => $Experttype));
                                ?>
                          </div>

                          <div class="form-group col-md-6">
                                <?php
                                echo $this->form->input("expert_subtype",array("id"=>"expert_subtype",'placeholder' => 'Tutor category',"label"=>false,"class"=>"form-control","required"=>true,"type"=>"select","options"=>
                                    [],"value"=>$Expertsubtype));
                                ?>
                          </div>
                       </div>
                       <?php
                        } else {
                            ?>
                            <div class="form-row">
                          <div class="form-group col-md-6">
                                <?php
                                echo $this->form->input("expert_type", array("id"=>"expert_type",'placeholder' => 'Expert type',"label"=>false,"class"=>"form-control","required"=>true,"type"=>"select","options"=> [''=>'Select expert type','tutor' => 'Tutor', 'trainer' => 'Trainer', 'academic' => 'Academic Writer', 'counselors' => 'Counselors', 'teacher' => 'Teacher', 'professor' => 'Professor', 'academic assistant' => 'Academic Assistant', 'data entry analyst' => 'Data Entry Analyst' ]));
                                ?>
                          </div>

                          <div class="form-group col-md-6">
                                <?php
                                echo $this->form->input("expert_subtype",array("id"=>"expert_subtype",'placeholder' => 'Tutor category',"label"=>false,"class"=>"form-control","required"=>true,"type"=>"select","options"=>
                                    []));
                                ?>
                          </div>
                               </div>
                       <?php
                        }
                    ?>
                     <span class="errorspan"></span>
                    </div>         
            
                <div class='section-title-small'><h5>My Charges</h5></div>
                <div class="form-group">
                <?php 
                    echo $this->form->input("chargesPerHour",array("id"=>"charges","Placeholder"=>"Charges Per hour","label"=>false,"class"=>"form-control-half chargesPerHour","type"=>"text","style"=>'display:'.$dHour));
                    echo $this->form->input("chargesPerWord",array("id"=>"charges","Placeholder"=>"Charges Per Word","label"=>false,"class"=>"form-control-half chargesPerWord","type"=>"text","style"=>'display:'.$dWord));
                 ?>                      
                </div>
				
				 <br/><br/><br/>
				 
				 <?php if($status!=2) { ?>
				 <div id="online" >
                <div class='section-title-small'><h5  >Session Delivered Through</h5></div>
                <div class="form-group multi-input-group">
                    <?php
                    $options = array(1 => 'Skype', 'Zoom', 'Google Hangout','Email');
                    $selected = $sessionDelivery;
                    echo $this->form->input('sessionDelivery', array('label'=>false,'multiple' => 'checkbox', 'options' => $options,'class'=>"form-control-radio" ,'selected' => $selected)); ?>                      
                </div>
				</br>
				<div class='section-title-small'><h5  >Online Whiteboard Experience</h5></div>
                <div class="form-group multi-radio-group">
                    <div class="form-control-half-nb"><input  class ="form-control-radio" type="radio" name="whiteboardExperience" value= "1"  <?php if($whiteboardExperience == 1){ ?>checked<?php } ?>/>Yes</div>
                    <div class ="form-control-half-nb"><input class ="form-control-radio" type="radio" name="whiteboardExperience" value= "2"  <?php if($whiteboardExperience == 2){ ?>checked<?php } ?>/>No</div>                     
                </div>
                </div>
				 <div id="writing" style="display:none;" >
                <div class='section-title-small'><h5  >Writing Type</h5></div>
                <div class="form-group">
                    <?php
                    $options3 = array(1 => 'Thesis', 'Research Paper', 'Dissertation','Essay');
                    echo $this->form->input('writingType', array('label'=>false,'multiple' => 'checkbox', 'options' => $options3,'class'=>"form-control-radio" ,'selected' => $writingType)); ?>                      
                </div>
				</br>
				
                </div>
                <div id="tutoring" style="display:none;" >
                  <div class='section-title-small'><h5>Select Distance You can Travel </h5></div>
                  <div class="form-group">
                    <?php
                    $options = array('5 KM' => '5 KM', '10 KM' => '10 KM', '15 KM' => '15 KM', '20 KM' => '20 KM', '50 KM' => '50 KM');
                   
                     echo $this->form->input("distance_travel",array("label"=>false,"class"=>"form-control-half","type"=>"select","options"=>$options,'selected' => $distance_travel));
                     ?>                    
                </div>
				</br>
				</br>
				
                </div>
				</br>

				
				 <div class='section-title-small'><h5  >Technology Experience</h5></div>
                <div class="form-group multi-input-group">
                    <?php
                    $options1 = array(1 => 'Microsoft Word', 'Microsoft Excel', 'Microsoft Powerpoint');
                    $selected = $sessionDelivery;
                    echo $this->form->input('technologyExperience', array('label'=>false,'multiple' => 'checkbox', 'options' => $options1,'class'=>"form-control-radio" ,'selected' => $technologyExperience)); ?>                      
                </div>
				
                <div class="form-group"></div>
                <br/><br/>
                <div class="form-group full-checkbox">
                    <div class='section-title-small'><h5  >Tools Available</h5></div>         
                    <?php
                    $options2 = array(1 => 'Do you have a pen tablet?', 'Do you have headphones with a microphone?', 'Do you have a good internet connection?');
                    echo $this->form->input('toolsAvailable', array('label'=>false,'multiple' => 'checkbox', 'options' => $options2,'class'=>"" ,'selected' => $toolsAvailable)); ?>      
                </div>
                <br/><br/>
                <?php } ?>

                    <h2 class="heading-24">Select Localities</h2>
                
                    <div class="form-group">
                        <?php
                        // DB se saved value: "A,B,C"
                        $tutor_locality = !empty($this->data['Tutor']['tutor_locality'])
                            ? explode(',', $this->data['Tutor']['tutor_locality'])
                            : [];
                        ?>
                
                        <select
                            id="tutor_locality"
                            class="delivery-language form-control"
                            name="data[Tutor][tutor_locality][]"
                            multiple="multiple"
                            required
                        >
                            <?php foreach ($localitiesArr as $locality) { ?>
                                <option value="<?php echo h($locality); ?>" <?php echo in_array($locality, $tutor_locality) ? 'selected' : ''; ?>>
                                    <?php echo h($locality); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    
                    <h2 class="heading-24">Select Boards</h2>
                
                    <div class="form-group">
                        <?php
                        // DB se saved value: "A,B,C"
                        $board_ids = !empty($this->data['Tutor']['board_ids'])
                            ? explode(',', $this->data['Tutor']['board_ids'])
                            : [];
                        ?>
                
                        <select
                            id="board_ids"
                            class="delivery-language form-control"
                            name="data[Tutor][board_ids][]"
                            multiple="multiple"
                            required
                        >
                            <?php foreach ($boardsArr as $bd=>$board) { ?>
                                <option value="<?php echo h($bd); ?>" <?php echo in_array($bd, $board_ids) ? 'selected' : ''; ?>>
                                    <?php echo h($board); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>


                
                <div class="form-group">
                    <div class="row">
                        <input type="submit" value="Next" class="btn btn-primary btn-block" id="submitMyProfile" style="display:inline-block;">
                         <a  href="/tutors/mysubjects" class="btn btn-danger btn-block" style="display:inline-block;">Previous</a>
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
// $(document).ready(function() {
//     var selValue = $('input[name=helpType]:checked').val(); 
// 	if(selValue == 1){
// 	document.getElementById('online').style.display="block";
// 	document.getElementById('writing').style.display="none";
// 	document.getElementById('tutoring').style.display="none";
// 	}
// 	else if(selValue == 1){
// 	document.getElementById('online').style.display="none";
// 	document.getElementById('writing').style.display="block";
// 	document.getElementById('tutoring').style.display="none";

// 	}
// 	else{
// 	document.getElementById('online').style.display="none";
// 	document.getElementById('writing').style.display="none";
// 	document.getElementById('tutoring').style.display="block";

// 	}
// }); 


function getData(){
	document.getElementById('online').style.display="block";
	document.getElementById('writing').style.display="none";
	document.getElementById('tutoring').style.display="none";

}
function getData1(){
	document.getElementById('online').style.display="none";
	document.getElementById('writing').style.display="block";
	document.getElementById('tutoring').style.display="none";

}
function getData2(){
	document.getElementById('online').style.display="none";
	document.getElementById('writing').style.display="none";
	document.getElementById('tutoring').style.display="block";

}

//onChange function to select ExpertType
    $(document).ready(function () {
        $('#expert_type').on('change', function () {
            var selectedUserRole = $(this).val();
            updateAvailabilityOptions(selectedUserRole);

            var selValue = selectedUserRole;  
            if(selValue == 'tutor'){
                document.getElementById('online').style.display="block";
                document.getElementById('writing').style.display="none";
                document.getElementById('tutoring').style.display="none";
                showChargesPerHour();
            }
            if(selValue == 'academic'){
                document.getElementById('online').style.display="none";
                document.getElementById('writing').style.display="block";
                document.getElementById('tutoring').style.display="none"; 
                showChargesPerWord();      
            }
            if(selValue == 'trainer' || selValue == 'counselors'){
                document.getElementById('online').style.display="none";
                document.getElementById('writing').style.display="none";
                document.getElementById('tutoring').style.display="none";
                showChargesPerHour();
            }  
             
        });

        $('#expert_subtype').on('change', function () {
            var selectedsubUserRole = $(this).val();
            var Value = selectedsubUserRole;
            if(Value == 'home'){               
                document.getElementById('online').style.display="block";
                document.getElementById('writing').style.display="none";
                document.getElementById('tutoring').style.display="block";                
            }                            
        });
        
        // Initial update based on the default value (if any)
        updateAvailabilityOptions($('#expert_type').val());

        // Form submission validation
        $('#formMyServices').submit(function (event) {
            var expertType = $('#expert_type').val();
            var expertSubtype = $('#expert_subtype').val();

            // Check if either field is empty
            if (!expertType || !expertSubtype) {
                event.preventDefault(); // Prevent form submission
                alert('Please select both expert type and subtype.');
                return false;
            }
        });
        
        jQuery('#tutor_locality').select2({
            tags: "true",
            placeholder: "Select Localities",
            allowClear: true, 
        });
        
        jQuery('#board_ids').select2({
            tags: "true",
            placeholder: "Select Boards",
            allowClear: true, 
        });
    });

    function updateAvailabilityOptions(selectedUserRole) {
        // Reset options
        $('#expert_subtype').html('');

        // Define options based on the selected user role
        var availabilityOptions = getAvailabilityOptions(selectedUserRole);

        // Populate options
        $.each(availabilityOptions, function (key, value) {
            $('#expert_subtype').append($('<option>', {
                value: key,
                text: value
            }));
        });
    }

    function getAvailabilityOptions(selectedUserRole) {
        // Define options based on the selected user role
        switch (selectedUserRole) {
             case '':
                return {
                    '':'Select expert subtype'
                };
            case 'tutor':
                return {
                    'online': 'Online',
                    'home': 'Home'
                };
            case 'trainer':
                return {
                    'personal': 'Personal',
                    'corporate': 'Corporate'
                };
            case 'academic':
                return {
                    'writer': 'Writer',
                    'editor': 'Editor',
                    'proofreader': 'Proofreader'
                };
            case 'counselors':
                return {
                    'counselor': 'Counselor',
                    'mentor': 'Mentor'
                };
            case 'teacher':
                return {
                    'school': 'School'
                };
             case 'professor':
                return {
                    'college': 'College'
                };
              case 'academic assistant':
                return {
                    'university': 'University'
                };
              case 'institute':
                return {
                    'online': 'Online',
                    'classroom': 'Classroom',
                };
            default:
                return {};
        }
    }
    
      document.addEventListener('DOMContentLoaded', function() {
        // Get the select element
        var countrySelect = document.getElementById('countrySelect');
        
        // Function to dynamically change the selected option based on country_id
        function updateSelectedOption(countryId) {
          countrySelect.value = countryId.toString();
        }

        // Assuming country_id is already available as a variable
        var countryId = <?php echo $country_id ?>; // You can change this value as needed

        // Update the selected option based on country_id
        updateSelectedOption(countryId);

        if ($('#countrySelect').val() === null) {
            $('#countrySelect').val('1'); // Default to USD if no specific option matches
        }
    });
</script>