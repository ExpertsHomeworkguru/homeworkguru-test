<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="canonical" href="<?php echo h('https://homeworkguru.com' . (!empty($seo_canonical_path) ? $seo_canonical_path : strtok($this->request->here, '?'))); ?>" />
<meta name="language" content="English" />
<meta name="author" content="Homework Guru" />
<meta name="Revisit-After" content="1 Days" />
<?php // Keep the test site out of search engines; index the live site.
$isTestHost = (stripos(env('HTTP_HOST'), 'test.') === 0);
?>
<meta name="robots" content="<?php echo $isTestHost ? 'noindex, nofollow, noarchive, nosnippet' : 'index,follow'; ?>">
<meta name="rating" content="General" />
  <title><?php  echo $title_for_layout;?></title>
<?php
	echo $this->Html->charset();
	echo $this->Html->meta('favicon.ioc');
	echo $this->Html->meta('keywords',$keywords_for_layout);
	echo $this->Html->meta('description',$meta_description);		
	
?>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <style>
    /* Body Styling */
    body {
      background: linear-gradient(to top right, #08aeea 0%, #b721ff 100%);
      background-repeat: no-repeat;
    background-attachment: fixed;
    margin: 0;
      padding: 0;
    }
    
    /* Define your styles for different screen sizes */

    /* For small screens */
    @media (max-width: 600px) {
      body {
        font-size: 14px;
      }
    }

    /* For medium screens */
    @media (min-width: 601px) and (max-width: 900px) {
      body {
        font-size: 16px;
      }
    }

    /* For large screens */
    @media (min-width: 901px) {
      body {
        font-size: 18px;
      }
    }

    /* Center the card container */
    .container {
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .card{
      display: flex;
      justify-content: center;
      align-items: center;
      margin-top: 20px;
    margin-bottom: 20px;
    }

    /* Center the submit button */
    .submit-btn {
      display: flex;
      justify-content: center;
    }

    legend {
      padding: 10px;
      font-family: Roboto, Arial, sans-serif;
      font-size: 18px;
      color: #fff;
      background-color: #1c87c9;
      display: block;
      width: auto;
      max-width: 100%;
      white-space: nowrap;
    }

    fieldset {
      display: block;
      margin-inline-start: 2px;
      margin-inline-end: 2px;
      padding-block-start: 0.35em;
      padding-inline-start: 0.75em;
      padding-inline-end: 0.75em;
      padding-block-end: 0.625em;
      min-inline-size: min-content;
      border-width: 2px;
      border-style: groove;
      border-color: rgb(192, 192, 192);
      border-image: initial;
    }
  </style>
  <style>
    input, select, textarea {
    margin-bottom: 10px;
    border: 1px solid #ccc;
    line-height: 22px;
    border-radius: 3px;
    width: calc(100% - 10px);
    padding: 8px !important;
}
.select2-container .select2-selection--single {
    box-sizing: border-box;
    cursor: pointer;
    display: block;
    height: 38px !important;
    user-select: none;
    -webkit-user-select: none;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #444;
    line-height: 34px !important;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 26px;
    position: absolute;
    top: 5px !important;
    right: 1px;
    width: 20px;
}
.request-expert-title{
    font-family: Roboto, Arial, sans-serif;
    font-weight: 700;
    font-size: 2rem;
    line-height: 1.25;
    color: #1c3d8f;
    text-align: center;
    margin: 0 0 20px;
}
@media (max-width: 576px){
    .request-expert-title{ font-size: 1.5rem; margin-bottom: 14px; }
}
.backimg{
    z-index: 999;
    left: 421px;
    top: 42px;
    max-width: 422px !important;
    position: relative;
    background-color:#fff;
}
</style>
<?php //echo $this->Html->script('editor');
echo $this->Html->script("ckeditor/ckeditor"); 
?>
<!--
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCzgKheZU3K3p1009nu6shlvaO4-qwivSA&libraries=places"></script>
<script>
      function initialize() {
        var autocomplete = new google.maps.places.Autocomplete(document.getElementById('job_location'));

        autocomplete.addListener('place_changed', function() {
          var place = autocomplete.getPlace();
          var postcode = getPostcodeFromPlace(place);
          //console.log('Postcode: ' + postcode);
		  if(postcode != null){
		  document.querySelector("#postal_code").value = postcode;
		  }else{
		document.querySelector("#postal_code").value = '';
  
		  }
        });

        function getPostcodeFromPlace(place) {
          for (var i = 0; i < place.address_components.length; i++) {
            var component = place.address_components[i];
            if (component.types.includes('postal_code')) {
              return component.short_name;
            }
          }
          return null;
        }
      }
    </script>
    
-->
</head>
<body>
    <?php  $langs = array("English","Mandarin Chinese","Japanese","Hindi","Turkish","Korean","German","Polish","Ukrainian","Malay","Greek","Kaizak","Zulu","Rundi","Czech","French","Spanish","Portuguese","Bengali","Marathi","Telugu","Tamil","Gujarati","Urdu","Kannada","Odia","Malayalam","Punjabi","Sanskrit","Sinhalese");
?>
  <div class="container">
    <div class="card">
      <div class="card-body">
        <h1 class="request-expert-title">Request a Personal Expert</h1>
        <div class="responsive-image mb-4">
          <img class="img-fluid" src="https://homeworkguru.com/app/webroot/templateasset/banner.png"
            alt="Responsive Image" style="border-radius: 4px;">
        </div>
             <form enctype="multipart/form-data" method="post" accept-charset="utf-8">

          <fieldset class="mb-4">
            <legend>Subject Detail</legend>
            <div class="form-row">
              <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                  <label for="fname">Select Subject or stream<span>*</span></label>
             <?php echo $this->Form->select('RequestTutor.subject', $subjectAndStream1, array(
    'empty' => 'Subject or Stream', 
    'class' => 'form-control js-example-basic-single',
	'required' =>true
	)
); ?>
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                  <label for="lname">Select Grade<span>*</span></label>
               <?php echo $this->Form->select('RequestTutor.grade', $grades, array(
    'empty' => 'Select Grade', 
    'class' => 'form-control',
	'required' =>true
	)
); ?>
                </div>
              </div>
              
              <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                  <label for="board">Select Board<span>*</span></label>
               <?php echo $this->Form->select('RequestTutor.board_id', $board_array, array(
    'empty' => 'Select Board', 
    'class' => 'form-control',
	'required' =>true
	)
); ?>
                </div>
              </div>
              
              <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                  <label for="address">Select Country<span>*</span></label>
            <?php echo $this->Form->select('RequestTutor.country', $country_array, array(
    'empty' => 'Select Country', 
    'class' => 'form-control',
    	'required' =>true,
    'onchange'=>'getCity(this.value)'
    )
); ?>
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                  <label for="address">Select State<span>*</span></label>
             <?php echo $this->Form->select('RequestTutor.city', $city_array, array(
    'empty' => 'Select State', 
    'id' => 'citydata',
    'required' =>true,
    'class' => 'form-control',
    'onchange'=>'getCityProvince(this.value)'
    )
); ?>
                </div>
              </div>
               <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                  <label for="address">Select City/Province<span></span></label>
             <?php echo $this->Form->select('RequestTutor.city_pro_id', $city_pro_array, array(
    'empty' => 'Select City/Province', 
    'required' =>true,
    'id' => 'cityprovincedata',
    'class' => 'form-control',
    'onchange'=>'getCityLocality(this.value)')
); ?>
                </div>
              </div>
               <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                  <label for="address">Select Job Location<span></span></label>
             <?php /*echo $this->Form->text('RequestTutor.job_location',array(
    'required' =>true,
    'id' => 'job_location',
    'class' => 'form-control',
    'onKeyUp' =>'initialize()'
    )
); */?>
 <?php 
            echo $this->form->input(
                        "RequestTutor.job_location",
                        array(
                            "type"=>"select",
                            "id"=>"job_location",
                            "empty"=>"Select Locality",
                            "label"=>false,
                            "class"=>"form-control",
                            "required"=>true,
                            "options"=>$localitydata
                        )
                    );
                        
 /*echo $this->Form->text('RequestTutor.job_location',array(
    'required' =>true,
    'id' => 'job_location',
    'class' => 'form-control',
    'placeholder' => 'Enter Location'
    )
);*/ ?>
                </div>
              </div>
               <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                  <label for="address">Postal Code<span></span></label>
             <?php echo $this->Form->text('RequestTutor.postal_code',array(
    'id' => 'postal_code',
    'class' => 'form-control')
); ?>
                </div>
              </div>
            </div>
          </fieldset>
          <fieldset class="mb-4">
            <legend>Job Details</legend>
            <div class="form-row">
              <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                  <label for="amount">Job Title<span>*</span></label>
      <input id="title" type="text"   name="data[RequestTutor][job_title]"  required>
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                  <label for="amount">Select Expert Type<span>*</span></label>
      <select  name="data[RequestTutor][expert_type]" required>
                            <option value="tutor">Tutor</option>                            
                            <option value="trainer">Trainer</option>                            
                            <option value="counselor">Counselor</option>                            
                            <option value="academic writer">Academic Writer</option>                            
                            <option value="academic mentor">Academic Mentor</option>                            
                                
                          
                        </select>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group">
                  <label for="donation">Job Description<span>*</span></label>
                  <?php echo $this->form->textarea('RequestTutor.job_description', array('cols' => '60', 'rows' => '20','class'=>'ckeditor'));?>
      <!--<textarea id="donation" rows="3" name="data[RequestTutor][job_description]" required></textarea>-->
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                  <label for="amount">No. of Experts Needed<span>*</span></label>
      <input id="amount" type="number"   name="data[RequestTutor][no_of_expert]" required>
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                  <label for="amount">Select Job/Employment Type<span>*</span></label>
      <select  name="data[RequestTutor][job_type]" >
                            <option value="FULL_TIME">Full Time</option>                            
                            <option value="PART_TIME">Part Time</option>                            
                            <option value="CONTRACTUAL">Contractual</option>                            
                          
                        </select>
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                  <label for="amount">Deadline</label>
      <input id="amount" type="date"   name="data[RequestTutor][deadline]" />
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                  <label for="amount">Select Language<small>( You can select multiple languages)</small><span>*</span></label>
       <select id="language" class="delivery-language form-control js-example-basic-single1" name="language[]" multiple="true" required>
                            <?php
                            foreach ($langs as $lang) { ?>
                                <option value="<?= $lang; ?>" <?= (in_array($lang, $language))?"selected":"";?>><?= $lang; ?></option>
                            <?php } ?>
                        </select>
                </div>
              </div>
              <!--<div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                  <label for="amount">Upload File(if any)</label>
      <input id="amount" type="file"   name="data[RequestTutor][document]" />
                </div>
              </div> -->
              <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                   <label for="amount">Select Tutor Location<span>*</span></label>
      <select  name="data[RequestTutor][tutor_location]" required>
                            <option value="online">Online</option>                            
                            <option value="home">Home</option>
                        </select>
                </div>
              </div>
            </div>
          </fieldset>
          <fieldset class="mb-4">
            <legend>Enter Your Budget</legend>
            <div class="form-row">
              <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                <div class="form-group">
                  <label for="amount">Select Currency<span>*</span></label>
      <select name="data[RequestTutor][currency]" id="currency" class="form-control-half" required>
                            <option value="">Your Currency</option>
                            <option value="USD" >USD</option>
                            <option value="CAD">CAD</option>
                            <option value="Pound">Pound</option>
                            <option value="Euro">Euro</option>
                            <option value="INR">INR</option>
                        </select>
                </div>
              </div>
              <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                <div class="form-group">
                  <label for="amount">Enter Amount<span>*</span></label>
      <input id="amount" type="text"   name="data[RequestTutor][amount]" required>
                </div>
              </div>
              <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                <div class="form-group">
                  <label for="amount">Select Price Type<span>*</span></label>
		 <select name="data[RequestTutor][price_type]" id="currency" class="form-control-half" required>
                            <option value="">Select Price Type</option>
                            <option value="HOUR" >Per Hour</option>
                            <option value="WORD">Per Word</option>
                            <option value="SESSION">Per Session</option>
                     
                        </select>
                </div>
              </div>
            </div>
          </fieldset>
          <div class="submit-btn">
            <button type="order" href="/" class="btn btn-primary btn-lg btn-block">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
  
  <script>
function getCity(aid){
if(aid!=''){
	 $.ajax({ type: 'POST',
	    //dataType: "json",
	 url: "<?= $this->Html->url('/tutors/getCity/');?>"+aid, 
	// data: formData, 
	 success: function(data,textStatus,xhr)
	 { 
	
		$("#citydata").html(data);
		
	 	
	 },
	  error: function(xhr,textStatus,error)
	  { 
	  alert(textStatus);
	   } 
	});	
}
}
function getCityProvince(aid){
if(aid!=''){
	 $.ajax({ type: 'POST',
	    //dataType: "json",
	 url: "<?= $this->Html->url('/users/getCityProvince/');?>"+aid, 
	// data: formData, 
	 success: function(data,textStatus,xhr)
	 { 
	
		$("#cityprovincedata").html(data);
		
	 	
	 },
	  error: function(xhr,textStatus,error)
	  { 
	  alert(textStatus);
	   } 
	});	
}
}
function getCitymob(aid){
if(aid!=''){
	 $.ajax({ type: 'POST',
	    //dataType: "json",
	 url: "<?= $this->Html->url('/tutors/getCity/');?>"+aid, 
	// data: formData, 
	 success: function(data,textStatus,xhr)
	 { 
	
		$("#citydata1").html(data);
		
	 	
	 },
	  error: function(xhr,textStatus,error)
	  { 
	  alert(textStatus);
	   } 
	});	
}
}


    function getCityLocality(aid){
        if(aid!=''){
        	 $.ajax({ type: 'POST',
        	    //dataType: "json",
        	 url: "<?= $this->Html->url('/users/getLocality/');?>"+aid, 
        	// data: formData, 
        	 success: function(data,textStatus,xhr)
        	 { 
        		$("#job_location").html(data);
        	 },
        	  error: function(xhr,textStatus,error)
        	  { 
        	    alert(textStatus);
        	  } 
        	});	
        }
    }

</script>



		<script>
$(document).ready(function() {
    $('.js-example-basic-single').select2();
    $('.js-example-basic-single1').select2();
   
    $('#job_location').change(function () {
        var pincode = $(this).find(':selected').data('pincode');
        $('#postal_code').val(pincode || '');
    });
    
    document.querySelector("form").addEventListener("submit", function(e) {

        var editor = CKEDITOR.instances['RequestTutorJobDescription'];
    
        // CKEditor data lo
        var content = editor.getData();
    
        // HTML remove
        var text = content.replace(/<[^>]*>/g, '').trim();
    
        // Word count
        var words = text.split(/\s+/).filter(word => word.length > 0);
    
        if(words.length < 50){
            alert("Job Description must be at least 100 words.");
    
            // KEditor focus + cursor set
            editor.focus();
            editor.focusManager.focus(true);
    
            e.preventDefault();
        }
    });

});
</script>
  
</body>
</html>
