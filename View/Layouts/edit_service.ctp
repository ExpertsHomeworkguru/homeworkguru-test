<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="canonical" href="<?php if($pageId =='About Us'){?>http://www.homeworkguru.com/pages/About+Us<?php }else{?>http://www.homeworkguru.com/<?php }?>" />
<meta name="language" content="English" />
<meta name="author" content="Homework Guru" />
<meta name="Revisit-After" content="1 Days" />
<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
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
    width: 100%;
    padding: 8px !important;
    box-sizing: border-box;
}
.form-container input.form-control{
	    height: 43px;
}
.form-check .form-check-input {
	width: auto;
	margin-top: 8px;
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
.backimg{
    z-index: 999;
    left: 421px;
    top: 42px;
    max-width: 422px !important;
    position: relative;
    background-color:#fff;
}
</style>
<?php echo $this->Html->script('editor');
echo $this->Html->script("ckeditor/ckeditor"); 
?>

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
</head>
<body>
    <?php  $langs = array("English","Mandarin Chinese","Japanese","Hindi","Turkish","Korean","German","Polish","Ukrainian","Malay","Greek","Kaizak","Zulu","Rundi","Czech","French","Spanish","Portuguese","Bengali","Marathi","Telugu","Tamil","Gujarati","Urdu","Kannada","Odia","Malayalam","Punjabi","Sanskrit","Sinhalese");


// $current_product_type = isset($tutor_products[0]['Product']['product_type']) ? $tutor_products[0]['Product']['product_type'] : '';

?>
  <div class="container">
    <div class="card">
      <div class="card-body">
        <div class="responsive-image mb-4">
          <img class="img-fluid" src="https://homeworkguru.com/app/webroot/templateasset/banner.png"
            alt="Responsive Image" style="border-radius: 4px;">
        </div>
         	<form class="form-container" enctype="multipart/form-data" method="post" accept-charset="utf-8">
    <input  type="hidden" name="post_type" value="service">

    <fieldset class="mb-4">
      <legend>View Service</legend>

      <div class="form-row">
        <div class="col-lg-6 col-md-6 col-sm-12 col-12">
		    <div class="form-group">
		        <label for="department">Select Department</label>
		        <select id="department" class="form-control department-change" name="department[]" data-id="<?= $dep_key; ?>">
		            <option value="">Select Department</option>
		            <?php
		            $selected_value = $tutor_products[0]['Product']['product_department']; // The value to be selected
		            foreach ($departments as $key => $department) { ?>
		                <option value="<?= $key; ?>" <?= ($selected_value == $key) ? 'selected' : ''; ?>>
		                    <?= $department; ?>
		                </option>
		            <?php } ?>
		        </select>
		        <input type="hidden" id="selected_department" value="<?php echo $selected_value; ?>"/>
		    </div>
		</div>
		
		<div class="col-lg-6 col-md-6 col-sm-12 col-12">
				    <div class="form-group">
				        <label for="stream-<?= $dep_key; ?>">Select Stream</label>
				        <select class="form-control stream-change" name="stream" data-id="<?= $dep_key; ?>" id="stream-<?= $dep_key; ?>">  
				            <option value="">Select Stream</option>
				            <?php
				            // Retrieve the selected value from $tutor_products array
				            $selected_stream = isset($tutor_products[0]['Product']['product_stream']) ? $tutor_products[0]['Product']['product_stream'] : '';
				            foreach ($department_list['stream'] as $key1 => $stream) { ?>
				                <option value="<?= $key1; ?>" <?= ($selected_stream == $key1) ? 'selected' : ''; ?>>
				                    <?= $stream; ?>
				                </option>
				            <?php } ?>
				        </select>

				        <input type="hidden" id="selected_stream" value="<?php echo $selected_stream; ?>"/>
				    </div>
				    </div>


	              	<div class="col-lg-6 col-md-6 col-sm-12 col-12">
		                <div class="form-group">
		              		<label for="subject">Select Subject</label>  				            
                        <select class="js-example-basic-multiple " name="subject[]" multiple="multiple" id="subject<?= $dep_key; ?>">
                        <option value="">Select Subject</option>
                        <?php $selected_subject = isset($tutor_products[0]['Product']['product_subject']) ? $tutor_products[0]['Product']['product_subject'] : '';?>

                        <?php foreach ($str_department[$dep_key]['subject'] as $key => $css): ?>                        
                            <option  value="<?php echo $css; ?>" <?php echo (in_array($css, $mys)) ? "selected" : ""; ?>><?= $key; ?>
                                <?php// echo $key; ?>
                            </option>
                        <?php endforeach; ?>
                        </select>
					        			<input type="hidden" id="selected_subject" value="<?php echo $selected_subject; ?>"/>
                      
			              </div>
	              	</div>
	              
	              	<div class="col-lg-6 col-md-6 col-sm-12 col-12">
		                <div class="form-group">
		                  	<label for="grade">Select Grade</label>
			               	<?php echo $this->Form->select('grade', $grades, array(
        							    'empty' => 'Select Grade', 
        							    'class' => 'form-control',
        							    'value'=> $tutor_products[0]['Product']['product_grade'],
        							  'required' =>true
        							  )
        							); ?>
		                </div>
	              	</div>
	              	
        <div class="col-lg-6 col-md-6 col-sm-12 col-12">

          <div class="form-group">
            <?php //echo "<pre>"; print_r($tutor_products[0]['Product']); //die; ?>
            <label>Service Title</label>
            <input type="text" name="service_title" required="required" value="<?= $tutor_products[0]['Product']['product_title']; ?>">
          </div>
        </div>
        
        <div class="col-lg-6 col-md-6 col-sm-12 col-12">
    		<div class="form-group">
  			<label for="language">Select Language<small>( You can select multiple languages)</small></label>
   			<select id="language" class="delivery-language form-control js-example-basic-single1" name="language[]" multiple="true" >
            	<?php
            	foreach ($langs as $lang) { ?>
                    <option value="<?= $lang; ?>" <?= (in_array($lang, $language))?"selected":"";?>><?= $lang; ?></option>
                <?php } ?>
            	</select>
    		</div>
  		</div>
  		
        <div class="col-lg-6 col-md-6 col-sm-12 col-12">
          <div class="form-group">
            <label>Service Thumbnail</label>
            <br>
            <img src="../img/images/productImage/<?= $tutor_products[0]['Product']['product_thumbnail']; ?>" class="img-fluid" alt="Product Image" style="height:200px;width:200px;">
            <input id="service_thumbnail" type="file" name="data[service_thumbnail]"  >
          </div>
        </div>
      </div>

      <div class="form-row">
        <div class="col-lg-6 col-md-6 col-sm-12 col-12">
          <div class="form-group">
            <label>Select Category</label>
            <?= 
              $this->Form->select(
                    "category_id", // Change from "sub_category" to "sub_category"
                    $helpsArray, // Dynamic options from database
                    [
                        "id" => "categoryId",
                        "label" => false,
                        "class" => "subject-field",
                        "empty" => "Select a Category",
                        "default" => $tutor_products[0]['Product']['category_id'], 
                        "disabled" => false // Makes the select box read-onl
                    ]
              ); 
            ?>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 col-12">
          <div class="form-group">
            <label>Select Sub Category</label>
            <?= 
              $this->Form->select(
                    "sub_category_id", // Change from "sub_category" to "sub_category"
                    $subCategories, // Dynamic options from database
                    [
                        "id" => "subCategory",
                        "label" => false,
                        "class" => "subject-field",
                        "empty" => "Select a Sub Category",
                        "default" => $tutor_products[0]['Product']['sub_category_id'],
                    ]
              ); 
            ?>
          </div>
        </div>       
      </div>



      <div class="form-row">
        <div class="col-lg-12 col-md-6 col-sm-12 col-12">
          <div class="form-group">
            <label>Service Description</label>
            <?php echo $this->form->textarea(
                      'service_description', 
                      array(
                        'cols' => '60', 
                        'rows' => '4' ,
                        'id' => 'serviceDescription',
                        'value' => $tutor_products[0]['Product']['product_detail'],
                        "disabled" => false
                      )
                    );?>
          </div>
        </div>              
      </div>

      
      
            
      
      
        
    </fieldset>

    <fieldset class="mb-4">
      <legend>Service Selling Rights</legend>
      <div class="form-row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="hold_the_copyrights" name="hold_the_copyrights" value="1" <?= $tutor_products[0]['Product']['product_rights'] == 1 ? 'checked' : ''; ?> >
            <label class="form-check-label" for="hold_the_copyrights">I hold the copyright of the service I will sell</label><br>       
          </div>
        </div>

        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="public_domain_work" name="public_domain_work" value="1" <?= $tutor_products[0]['Product']['public_domain_work'] == 1 ? 'checked' : ''; ?> >
            <label class="form-check-label" for="public_domain_work">This will be a public domain work </label><br>       
          </div>
          
        </div>              
      </div>
    </fieldset>

    <fieldset class="mb-4">
      <div class="form-row">
        <div class="col-lg-6 col-md-6 col-sm-12 col-12">
          <div class="form-group">
            <label for="">Add Duration of service</label>
            <select name="duration_of_service" id="duration_of_service" class="form-control-half" required >
                <option value="">Select Duration</option>
                <option value="1" <?= $tutor_products[0]['Product']['duration_of_service'] == 1 ? 'selected' : ''; ?>>1 Day</option>
                <option value="2" <?= $tutor_products[0]['Product']['duration_of_service'] == 2 ? 'selected' : ''; ?>>2 Days</option>
                <option value="3" <?= $tutor_products[0]['Product']['duration_of_service'] == 3 ? 'selected' : ''; ?>>3 Days</option>
                <option value="4" <?= $tutor_products[0]['Product']['duration_of_service'] == 4 ? 'selected' : ''; ?>>4 Days</option>
                <option value="5" <?= $tutor_products[0]['Product']['duration_of_service'] == 5 ? 'selected' : ''; ?>>5 Days</option>
                <option value="6" <?= $tutor_products[0]['Product']['duration_of_service'] == 6 ? 'selected' : ''; ?>>6 Days</option>
                <option value="7" <?= $tutor_products[0]['Product']['duration_of_service'] == 7 ? 'selected' : ''; ?>>7 Days</option>
                <option value="8" <?= $tutor_products[0]['Product']['duration_of_service'] == 8 ? 'selected' : ''; ?>>8 Days</option>
                <option value="9" <?= $tutor_products[0]['Product']['duration_of_service'] == 9 ? 'selected' : ''; ?>>9 Days</option>
                <option value="10" <?= $tutor_products[0]['Product']['duration_of_service'] == 10 ? 'selected' : ''; ?>>10 Days</option>
                <option value="11" <?= $tutor_products[0]['Product']['duration_of_service'] == 11 ? 'selected' : ''; ?>>11 Days</option>
                <option value="12" <?= $tutor_products[0]['Product']['duration_of_service'] == 12 ? 'selected' : ''; ?>>12 Days</option>
                <option value="13" <?= $tutor_products[0]['Product']['duration_of_service'] == 13 ? 'selected' : ''; ?>>13 Days</option>
                <option value="14" <?= $tutor_products[0]['Product']['duration_of_service'] == 14 ? 'selected' : ''; ?>>14 Days</option>
                <option value="15" <?= $tutor_products[0]['Product']['duration_of_service'] == 15 ? 'selected' : ''; ?>>15 Days</option>
            </select>
            
          </div>
        </div> 
        <div class="col-lg-6 col-md-6 col-sm-12 col-12">
          <div class="form-group">
              <label for="currency">Your Currency</label>

               <select name="currency[]" id="service_currency" class="form-control-half" required>
                    <option value="">Select Currency</option>
                    <option value="USD" <?= $tutor_products[0]['Product']['product_currency'] == 'USD' ? 'selected' : ''; ?>>USD</option>
                    <option value="CAD" <?= $tutor_products[0]['Product']['product_currency'] == 'CAD' ? 'selected' : ''; ?>>CAD</option>
                    <option value="GBP" <?= $tutor_products[0]['Product']['product_currency'] == 'GBP' ? 'selected' : ''; ?>>Pound</option>
                    <option value="EUR" <?= $tutor_products[0]['Product']['product_currency'] == 'EUR' ? 'selected' : ''; ?>>Euro</option>
                    <option value="INR" <?= $tutor_products[0]['Product']['product_currency'] == 'INR' ? 'selected' : ''; ?>>INR</option>                            
                </select>
          </div>
        </div>
      </div>  

      <div class="form-row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="form-group">
            <label for="">Add selling price </label>
            <input type="text" name="service_price" required="required" value="<?= $tutor_products[0]['Product']['product_price']; ?>">
            
          </div>
        </div>         
      </div>         
    </fieldset>

    <fieldset class="mb-4">
        <legend>Terms and Conditions</legend>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="terms" name="terms" value="1" required <?= $tutor_products[0]['Product']['product_termscondition'] == 1 ? 'checked' : ''; ?> >
            <label class="form-check-label" for="terms">It can take up to 72 hours for your title to be available for purchase on homeworkguru.By clicking publish below, I confirm that I agree too and am in compliance with the  <a href="/Terms-Of-Service" target="_blank">Homework
Guru Terms and Conditions</a> and that I have all rights necessary to make the content I am uploading available for marketing,distribution and sale in each territory I have indicated above.  </label><br>       
        </div>
      </fieldset>

    <div class="submit-btn">
      <button type="submit"  class="btn btn-primary btn-lg btn-block">Submit</button>               
    </div>
               
  </form>
  <br>
  <a href="/tutors/dashboard#tutorproducts" class="btn btn-primary btn-block" style="display:inline-block;">Previous</a>
      </div>

    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
  <script>
		jQuery(document).on('change', '.department-change', function(){
	      var id = $(this).attr('data-id');	     
	      var dept_id = jQuery(this).val();
	      
	      var selected_stream = $("#selected_stream").val();
	      jQuery('#stream-'+id).html('');
		      if (dept_id != '') {
		          jQuery.ajax({
		              url: "<?= $this->Html->url('/tutors/getStream/');?>"+dept_id+"/"+selected_stream, 
		              success: function(result){ 
		                  jQuery('#stream-'+id).html(result);
		                  var htmlString = result;
		                  var tempDiv = document.createElement('div');
		                  tempDiv.innerHTML = htmlString;
		                  var optionElement = tempDiv.querySelector('option[value]');
		                  var streamid = selected_stream;
		                  jQuery('#subject'+id).html('');
		                  if (streamid != '') {
		                      jQuery.ajax({
		                          url: "<?= $this->Html->url('/tutors/getproductStreamSubject/');?>"+streamid, 
		                            success: function(result){  

		                              jQuery('#subject'+id).html(result);
		                              var selected_subjects = $("#selected_subject").val()			   
								   								var subjectArray = selected_subjects.split(',');
							    								$('#subject').val(subjectArray).trigger('change');
				                            }
				                        });
				                   } else {
				                      jQuery('#subject' + id).html('<option value="">Select Subject</option>');
				                    }
		              }
		          });
		      }
	  });

	 	jQuery(document).on('change', '.stream-change', function() {
	 
	    var id = jQuery(this).attr('data-id');
	        var streamid = jQuery(this).val();

	    var selected_subjects = $("#selected_subject").val(); // comma-separated

	    jQuery('#subject' + id).html('');

	    if (streamid != '') {
	        jQuery.ajax({
	            url: "<?= $this->Html->url('/tutors/getproductStreamSubject/');?>"+streamid+"/default",
	            dataType: 'json',
	            success: function(result) {
	                var options = '<option value="">Select Subject</option>';
	                $.each(result, function(index, subject) {
	                    options += '<option value="' + subject.name + '" ' + subject.selected + '>' + subject.name + '</option>';
	                });

	                jQuery('#subject' + id).html(options);

	            	//jQuery('#subject' + id).html(result);
	                var selected_subjects = $("#selected_subject").val();
	                var subjectArray = selected_subjects.split(',');			

				    			$('#subject' + id).val(subjectArray).trigger('change');
	            }
	        });
	    } else {
	        jQuery('#subject' + id).html('<option value="">Select Subject</option>');
	    }
		});

		$(document).ready(function() {   
	  	$('.js-example-basic-single').select2();
		 	$('.js-example-basic-single1').select2();
	    $('.subject-multi-select').select2();
	  });

	  $(document).ready(function() {
	    $('.js-example-basic-multiple').select2();    
		});

	  function setDefaultOption() {
	  	//console.log('hddfsd');
	  var department = $("#selected_department").val();

	  var defaultOption = department; 
	  
	  $('#department').val(defaultOption).trigger('change'); 
		}

	  // Call setDefaultOption on page load
	  $(document).ready(function() {
	    setDefaultOption();
	  });

		$(document).ready(function() {
	  // Cache the file input and image preview elements
	  var $fileInput = $('#Product_thumbnail');
	  var $imagePreview = $('#image_preview_img');

	  // Function to update the image preview
	  function updateImagePreview() {
	      if ($fileInput[0].files.length > 0) {
	          var file = $fileInput[0].files[0];
	          var reader = new FileReader();

	          // Define the onload function to update the image preview
	          reader.onload = function(e) {
	              $imagePreview.attr('src', e.target.result);
	          };

	          // Read the selected file as a data URL
	          reader.readAsDataURL(file);
	      } else {
	          // If no file is selected, show the existing image
	          $imagePreview.attr('src', '<?php echo '../img/images/productImage/' . $tutor_products[0]['Product']['product_thumbnail']; ?>');

			


	      }
	  }

	  // Attach the change event handler to the file input
	  $fileInput.on('change', function() {
	      updateImagePreview();
	  });

	  // Initial call to set the display with the current image
	  updateImagePreview();
		});

	  $(document).ready(function() {
	          // Cache the file input and file name display elements
	          var $fileInput = $('#upload_file');
	          var $fileNameDisplay = $('#upload_file_name');

	          // Function to update file name display
	          function updateFileName() {
	              if ($fileInput[0].files.length > 0) {
	                  // Display the name of the selected file
	                  $fileNameDisplay.text($fileInput[0].files[0].name);
	              } else {
	                  // Reset the display if no file is selected
	                  $fileNameDisplay.text('<?php echo htmlspecialchars($tutor_products[0]['Product']['product_file']); ?>');
	              }
	          }

	          // Attach the change event handler to the file input
	          $fileInput.on('change', function() {
	              updateFileName();
	          });

	          // Initial call to set the display with the current file name
	          updateFileName();
	  });

		$(document).ready(function() {   
		    var selectedValue = '<?php echo $tutor_products[0]['Product']['product_type'];?>';  
		    $('#product_type').val(selectedValue);
		    $('#product_type').trigger('change');
		});

		$(document).ready(function() {   
		    var selectedcurrency = '<?php echo $tutor_products[0]['Product']['product_currency'];?>';  
		    
		    $('#currency').val(selectedcurrency);
		    $('#currency').trigger('change');
		});

		$(document).ready(function() {
		    var selectedlanguage = '<?php echo $tutor_products[0]['Product']['product_language'];?>'; 
		    var languageArray = selectedlanguage.split(',');	
		    $('#language').val(languageArray).trigger('change');  
		});

		$(document).ready(function() {
    $('form').on('submit', function(e) {
      debugger
        var isValid = true;

        // Clear previous error messages
        $('#product_detail_error').hide().text('');

        // Get the value of the textarea
        var productDetail = $('#ProductDetail').val().trim();

        // Split the text into words and count them
        var wordCount = productDetail ? productDetail.split(/\s+/).length : 0;

        // Check if the word count is less than 100
        if (wordCount < 100) {
            isValid = false;
            $('#product_detail_error').text('Please enter at least 100 words.').show();
        }

        // Prevent form submission if validation fails
        if (!isValid) {
            e.preventDefault();
        }
    });
});
		
//Render Subcategory
$(document).ready(function(){
    $("#categoryId").change(function(){
      var categoryId = $(this).val();
      if (categoryId) {

        jQuery.ajax({
            url: "<?= $this->Html->url('/users/fetchSubCategories/');?>"+categoryId, 
            success: function(result){ 
              //console.log(result);                   
              jQuery('#subCategory').html(result);
            }
        });
      
      }
    });
});

	</script>
  
</body>
</html>
