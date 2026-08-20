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
<style>
.error-message {
    color: red;
    font-size: 0.875em; /* Adjust as needed */
}
</style>
<?php echo $this->Html->script('editor');
echo $this->Html->script("ckeditor/ckeditor"); 
?>

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCzgKheZU3K3p1009nu6shlvaO4-qwivSA&libraries=places"></script>

</head>
<body>
    <?php  $langs = array("English","Mandarin Chinese","Japanese","Hindi","Turkish","Korean","German","Polish","Ukrainian","Malay","Greek","Kaizak","Zulu","Rundi","Czech","French","Spanish","Portuguese","Bengali","Marathi","Telugu","Tamil","Gujarati","Urdu","Kannada","Odia","Malayalam","Punjabi","Sanskrit","Sinhalese");
?>
  <div class="container">
    <div class="card">
      <div class="card-body">
        <div class="responsive-image mb-4">
          <img class="img-fluid" src="https://homeworkguru.com/app/webroot/templateasset/banner.png"
            alt="Responsive Image" style="border-radius: 4px;">
        </div>
          <!-- Radio Buttons -->


<div class="col-lg-6 col-md-6 col-sm-12 col-12">
          <div class="form-group">
            <label>
                <input type="radio" name="sell_type" class="form-control" value="product" id="sellProduct" checked> Sell Courses
            </label>
            <label>
              <input type="radio" name="sell_type"  class="form-control"  value="service" id="sellService"> Sell Services
          </label>
          </div>
        </div>

<!-- Start Create Products -->
<div id="productFields">
  <form class="form-container" enctype="multipart/form-data" method="post" accept-charset="utf-8" id="productForm">
    <input  type="hidden" name="post_type" value="product">

    <fieldset class="mb-4">
      <legend>Course Information</legend>
      <div class="form-row">
        <!-- <div class="col-lg-6 col-md-6 col-sm-12 col-12">
          <div class="form-group">
             <label for="product_type">Select Product Type</label>
          <select  name="product_type" required>
                      <option value="Sell courses">Sell courses</option>
                      <option value="Notes">Notes</option>
                      <option value="Research paper">Research paper</option>
                      <option value="Presentation">presentation</option>
                  </select>
          </div>
          </div> -->

          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="form-group">
              <label for="title">Course Title</label>
              <input id="producttitle" type="text" name="course_title"  required>
            </div>
          </div>
          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="form-group">
              <label for="subtitle">Course Subtitle</label>
              <input id="productsubtitle" type="text" name="course_subtitle"  required>
            </div>
          </div>
          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="form-group">
              <label for="course_level">Course Level</label>
              <select id="course_level" class="form-control" name="course_level" required>
                <option value="">Course Level</option>                   
                <option value="Beginner">Beginner</option>
                <option value="Intermediate">Intermediate</option>
                <option value="Advanced">Advanced</option>
              </select>
            </div>
          </div>

          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
              <div class="form-group">
              <label for="department">Select Department</label>
                <select id="department" class="form-control department-change" name="department[]" data-id="<?= $dep_key; ?>" >
                    <option value="">Select Department</option>                   
                    <?php
                    foreach ($departments as $key => $department) { ?>
                        <option value="<?= $key; ?>" <?= ($department_list['department_id'] == $key)?'selected':''; ?>><?= $department; ?></option>
                    <?php } ?>
                </select>
                </div>
          </div>
        
          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="form-group">
              <label for="stream">Select Stream</label>
              <select  class="form-control stream-change" name="stream[]"  data-id="<?= $dep_key; ?>" id="stream-<?= $dep_key; ?>">  
                  <option value="">Select Stream</option>
                    <?php
                      foreach ($department_list['stream'] as $key1 => $stream) { ?>
                        <option value="<?= $key1; ?>" <?= ($stream_list[$dep_key] == $key1)?'selected':''; ?>><?= $stream; ?>                                
                        </option>
                    <?php } ?>
              </select>
            </div>
          </div>

          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="form-group">
              <label for="subject">Select Subject</label>                     
              <select class="form-control js-example-basic-multiple1" name="subject[]" multiple="true" id="subject<?= $dep_key; ?>">
                <option></option>
                <?php foreach ($str_department[$dep_key]['subject'] as $key => $css): ?>                        
                    <option  value="<?php echo $css; ?>" <?php echo (in_array($css, $mys)) ? "selected" : ""; ?>><?= $key; ?>
                        <?php// echo $key; ?>
                    </option>
                <?php endforeach; ?>
              </select>

              
            </div>
          </div>
        
          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="form-group">
                <label for="grade">Select Grade</label>
              <?php echo $this->Form->select('grade', $grades, array(
                  'empty' => 'Select Grade', 
                  'class' => 'form-control',
                'required' =>true
                )
              ); ?>
            </div>
          </div>
          
         <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="form-group">
            <label for="language">Language of Instruction<small>( You can select multiple languages)</small></label>
      <select id="language" class="delivery-language form-control" name="language[]" multiple="true" required>
                <option></option> 
                <?php
                  foreach ($langs as $lang) { ?>
                      <option value="<?= $lang; ?>" <?= (in_array($lang, $language))?"selected":"";?>><?= $lang; ?></option>
                  <?php } ?>
                  </select>
            </div>
          </div> 

          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="form-group">
              <label for="course_format">Course Format</label>
              <?php
                echo $this->Form->select(
                    'course_format',
                    $courseFormats,
                    array(
                        'empty' => 'Select Course Format',
                        'class' => 'form-control',
                        'required' => true,
                        'id' => 'course_format'
                    )
                );
              ?>
            </div>
          </div>
          <div class="col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="form-group">
              <label for="product_detail">Course Detail</label>
              <?php echo $this->form->textarea('course_detail', array('cols' => '60', 'rows' => '6' ,'id' => 'ProductDetail'));?>
            </div>
            <div id="product_detail_error" class="error-message" style="color: red; display: none;"></div>
          </div>             
      </div>
    </fieldset>
    <fieldset class="mb-4">
      <legend>Detail to Course / Details</legend>
      <div class="form-row">
        <div class="col-lg-6 col-md-6 col-sm-12 col-12">
          <div class="form-group">
            <label for="Product_thumbnail">Upload Course Thumbnail</label>
            <input id="Product_thumbnail" type="file" name="data[Product][product_tumbnail]"  required>
          </div>
        </div>
        <!-- <div class="col-lg-6 col-md-6 col-sm-12 col-12">
          <div class="form-group">
          <label for="file">Upload File(if any)</label>
            <input id="file" type="file"   name="data[Product][product_file]" />
        </div>
        </div>        -->
      </div>
    </fieldset>
    <fieldset class="mb-4">
      <legend>Publishing Rights</legend>
      
      <div class="form-check">
         <input type="checkbox" id="option1" name="course_hold_copyright" value="1" class="form-check-input">
         <label for="option1" class="form-check-label">I hold the copyright of this course.</label>
      </div>

      <div class="form-check">
        <input class="form-check-input" type="checkbox" id="option2" name="course_public_domain" value="1">
        <label class="form-check-label" for="option2">This course can be sold in public domain.</label>
      </div>    
      </fieldset>

      <fieldset class="mb-4">
        <legend>Duration and Schedule</legend>
        <div class="form-row">
            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
              <div class="form-group">
                  <label for="total_hours">Total hours</label>
                  <input id="total_hours" type="number" name="total_hours" min="0" step="1" required>
              </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
              <div class="form-group">
                <label for="amount">Number of classes</label>
                <input id="number_of_classes" type="number" name="number_of_classes" min="1" step="1" required>
              </div>
            </div> 
            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
              <div class="form-group">
                <label for="amount">Start Date</label>
                <input id="start_date" type="date" name="start_date" required>
              </div>
            </div>
            <!-- <div class="col-lg-6 col-md-6 col-sm-12 col-12">
              <div class="form-group">
                <label for="amount">End Date</label>
                <input id="end_date" type="date" name="end_date" required>
              </div>
            </div>          -->
        </div>
      </fieldset>

      <fieldset class="mb-4">
        <legend>Pricing Details</legend>
        <div class="form-row">
            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
              <div class="form-group">
                  <label for="currency">Select Currency</label>
                   <select name="currency[]" id="currency" class="form-control-half" required>
                        <option value="">Your Currency</option>
                        <option value="INR">INR</option>
                        <option value="USD" >USD</option>
                        <option value="CAD">CAD</option>
                        <option value="GBP">GBP</option>
                        <option value="EUR">EUR</option>
                    </select>
              </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
              <div class="form-group">
                <label for="amount">Course fee</label>
                <input id="amount" type="integer" name="amount" required>
              </div>
            </div>          
        </div>
      </fieldset>
       <fieldset class="mb-4">
        <legend>Terms and Conditions</legend>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="terms" name="terms" value="1" required>
            <label class="form-check-label" for="terms">It can take up to 72 hours for your title to be available for purchase on homeworkguru.By clicking publish below, I confirm that I agree too and am in compliance with the  <a href="/Terms-Of-Service" target="_blank">Homework Guru Terms and Conditions</a> and that I have all rights necessary to make the content I am uploading available for marketing,distribution and sale in each territory I have indicated above.  </label><br>       
        </div>
      </fieldset>
    <div class="submit-btn">
      <button type="order" href="/" class="btn btn-primary btn-lg btn-block">Submit</button>               
    </div>
    <br>
    <a href="/homeworkguru/tutors/dashboard" class="btn btn-danger btn-block" style="display:inline-block;">Previous</a>           
  </form>    
</div>

<div id="serviceFields" style="display: none;">

  <form class="form-container" enctype="multipart/form-data" method="post" accept-charset="utf-8">
    <input  type="hidden" name="post_type" value="service">

    <fieldset class="mb-4">
      <legend>Create Services</legend>
      <div class="form-row">
          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
              <div class="form-group">
              <label for="department">Select Department</label>
                <select id="department" class="form-control s-department-change" name="department[]" data-id="<?= $dep_key; ?>" >
                    <option value="">Select Department</option>                   
                    <?php
                    foreach ($departments as $key => $department) { ?>
                        <option value="<?= $key; ?>" <?= ($department_list['department_id'] == $key)?'selected':''; ?>><?= $department; ?></option>
                    <?php } ?>
                </select>
                </div>
          </div>
          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="form-group">
              <label for="stream">Select Stream</label>
              <select  class="form-control s-stream-change" name="stream[]"  data-id="<?= $dep_key; ?>" id="s-stream-<?= $dep_key; ?>">  
                  <option value="">Select Stream</option>
                    <?php
                      foreach ($department_list['stream'] as $key1 => $stream) { ?>
                        <option value="<?= $key1; ?>" <?= ($stream_list[$dep_key] == $key1)?'selected':''; ?>><?= $stream; ?>                                
                        </option>
                    <?php } ?>
              </select>
            </div>
          </div>
          
          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="form-group">
              <label for="s-subject">Select Subject</label>                     
              <select class="form-control s-js-example-basic-single1" name="subject[]" multiple="multiple" id="s-subject<?= $dep_key; ?>">
                <option></option>
                <?php foreach ($str_department[$dep_key]['subject'] as $key => $css): ?>                        
                    <option  value="<?php echo $css; ?>" <?php echo (in_array($css, $mys)) ? "selected" : ""; ?>><?= $key; ?>
                        <?php// echo $key; ?>
                    </option>
                <?php endforeach; ?>
              </select>

              
            </div>
          </div>
        
          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="form-group">
                <label for="grade">Select Grade</label>
              <?php echo $this->Form->select('grade', $grades, array(
                  'empty' => 'Select Grade', 
                  'class' => 'form-control',
                'required' =>true
                )
              ); ?>
            </div>
          </div>
          
      </div>
      <div class="form-row">
        <div class="col-lg-6 col-md-6 col-sm-12 col-12">
          <div class="form-group">
            <label>Service Title</label>
            <input type="text" name="service_title" required="required">
          </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="form-group">
                <label for="s_language">Select Language<small>( You can select multiple languages)</small></label>
                <select id="s_language" class="delivery-language form-control" name="language[]" multiple="true" required>
                    <option></option>
                    <?php
                    foreach ($langs as $lang) { ?>
                        <option value="<?= $lang; ?>" <?= (in_array($lang, $language))?"selected":"";?>><?= $lang; ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
          
        <div class="col-lg-6 col-md-6 col-sm-12 col-12">
          <div class="form-group">
            <label>Upload Service Thumbnail</label>
            <input id="service_thumbnail" type="file" name="data[service_thumbnail]"  required>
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
                        "empty" => "Select a Category"
                    ]
              ); 
            ?>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 col-12">
          <div class="form-group">
            <label>Select Sub Category</label>
            <?php 
              $helpsArray1 = array(
                  '' => 'Select sub category'
              );
            ?>
            <?= 
              $this->Form->select(
                    "sub_category_id", // Change from "sub_category" to "sub_category"
                    $helpsArray1, // Dynamic options from database
                    [
                        "id" => "subCategory",
                        "label" => false,
                        "class" => "subject-field",
                        "empty" => "Select a Sub Category"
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
            <?php echo $this->form->textarea('service_description', array('cols' => '60', 'rows' => '4' ,'id' => 'serviceDescription'));?>
          </div>
        </div>              
      </div>

    </fieldset>

    <fieldset class="mb-4">
      <legend>Service Selling Rights</legend>
      <div class="form-row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="hold_the_copyrights" name="hold_the_copyrights" value="1">
            <label class="form-check-label" for="hold_the_copyrights">I hold the copyright of the service I will sell</label><br>       
          </div>
        </div>

        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="public_domain_work" name="public_domain_work" value="1">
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
            <select name="duration_of_service" id="duration_of_service" class="form-control-half" required>
                <option value="">Select Duration</option>
                <option value="1" >1 Day</option>
                <option value="2" >2 Days</option>
                <option value="3" >3 Days</option>
                <option value="4" >4 Days</option>
                <option value="5" >5 Days</option>
                <option value="6" >6 Days</option>
                <option value="7" >7 Days</option>
                <option value="8" >8 Days</option>
                <option value="9" >9 Days</option>
                <option value="10" >10 Days</option>
                <option value="11" >11 Days</option>
                <option value="12" >12 Days</option>
                <option value="13" >13 Days</option>
                <option value="14" >14 Days</option>
                <option value="15" >15 Days</option>
            </select>
            
          </div>
        </div> 
        <div class="col-lg-6 col-md-6 col-sm-12 col-12">
          <div class="form-group">
              <label for="currency">Your Currency</label>
               <select name="currency[]" id="service_currency" class="form-control-half" required>
                    <option value="">Select Currency</option>
                    <option value="INR">INR</option>
                    <option value="USD" >USD</option>
                    <option value="CAD">CAD</option>
                    <option value="GBP">GBP</option>
                    <option value="EUR">EUR</option>                           
                </select>
          </div>
        </div>
      </div>  

      <div class="form-row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="form-group">
            <label for="">Add selling price </label>
            <input type="text" name="service_price" required="required">
            
          </div>
        </div>         
      </div>         
    </fieldset>

    <fieldset class="mb-4">
        <legend>Terms and Conditions</legend>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="terms" name="terms" value="1" required>
            <label class="form-check-label" for="terms">It can take up to 72 hours for your title to be available for purchase on homeworkguru.By clicking publish below, I confirm that I agree too and am in compliance with the  <a href="/terms-and-conditions" target="_blank">Homework
Guru Terms and Conditions</a> and that I have all rights necessary to make the content I am uploading available for marketing,distribution and sale in each territory I have indicated above.  </label><br>       
        </div>
      </fieldset>

    <div class="submit-btn">
      <button type="submit"  class="btn btn-primary btn-lg btn-block">Submit</button>               
    </div>
    <br>
    <a href="/homeworkguru/tutors/dashboard" class="btn btn-danger btn-block" style="display:inline-block;">Previous</a>           
  </form>
</div>



         	
      </div>
    </div>
  </div>

  <style>
    /* Multiple Select2 */
    .select2-container--default .select2-selection--multiple .select2-search__field {
        margin-top: 0 !important;
        height: 30px;
        line-height: 25px;
        font-size: 1rem;
    }
  </style>
  <!-- Bootstrap JS -->
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
  

  <script type="text/javascript">
    jQuery('#language').select2({
        placeholder: "Select Language",
        allowClear: true, 
        width: '100%'
    });

    jQuery('#s_language').select2({
        placeholder: "Select Language",
        allowClear: true, 
        width: '100%'
    });

    jQuery('.js-example-basic-multiple1').select2({
        placeholder: "Select Subject",
        allowClear: true,
        width: '100%'
    });

    jQuery('.s-js-example-basic-single1').select2({
        placeholder: "Select Subject",
        allowClear: true,
        width: '100%'
    });
    
  </script>

  <script>

  	/*jQuery(document).on('change', '.department-change', function(){
        var id = jQuery(this).attr('data-id');
        var dept_id = jQuery(this).val();
       // alert(id);
        jQuery('#stream-'+id).html('');
        if (dept_id != '') {
            jQuery.ajax({
                url: "<?= $this->Html->url('/tutors/getStream/');?>"+dept_id, 
                success: function(result){ 
                    jQuery('#stream-'+id).html(result);
                    var htmlString = result;
                    var tempDiv = document.createElement('div');
                    tempDiv.innerHTML = htmlString;
                    var optionElement = tempDiv.querySelector('option[value]');
                    var streamid = optionElement.value;
                    jQuery('#subject'+id).html('');
                    if (streamid != '') {
                        jQuery.ajax({
                            url: "<?= $this->Html->url('/tutors/getproductStreamSubject/');?>"+streamid, 
                            success: function(result){                    
                                jQuery('#subject'+id).html(result);
                            }
                        });
                   } else {
                      jQuery('#subject' + id).html('<option value="">Select Subject</option>');
                    }
                }
            });
        }
    }); */
    /*jQuery(document).on('change', '.stream-change', function(){   
        var id = jQuery(this).attr('data-id');
        var streamid = jQuery(this).val();
        jQuery('#subject'+id).html('');
        if (streamid != '') {                  
            jQuery.ajax({
              
                url: "<?= $this->Html->url('/tutors/getproductStreamSubject/');?>"+streamid, 
                success: function(result){                    
                    jQuery('#subject'+id).html(result);
                }
            });
        } else {
                    jQuery('#subject' + id).html('<option value="">Select Subject</option>');
                    }
    });*/
    
    jQuery(document).on('change', '.department-change, .s-department-change', function(){

        var $this = jQuery(this);
        var id = $this.attr('data-id');
        var dept_id = $this.val();
    
        // Detect prefix based on class
        var isStudent = $this.hasClass('s-department-change');
        var prefix = isStudent ? 's-' : '';
    
        jQuery('#'+prefix+'stream-'+id).html('');
    
        if (dept_id != '') {
    
            jQuery.ajax({
                url: "<?= $this->Html->url('/tutors/getStream/');?>"+dept_id,
                success: function(result){
    
                    jQuery('#'+prefix+'stream-'+id).html(result);
    
                    var tempDiv = document.createElement('div');
                    tempDiv.innerHTML = result;
    
                    var optionElement = tempDiv.querySelector('option[value]');
                    var streamid = optionElement ? optionElement.value : '';
    
                    jQuery('#'+prefix+'subject'+id).html('');
    
                    if (streamid != '') {
    
                        jQuery.ajax({
                            url: "<?= $this->Html->url('/tutors/getproductStreamSubject/');?>"+streamid,
                            success: function(result){
                                jQuery('#'+prefix+'subject'+id).html(result);
                            }
                        });
    
                    } else {
                        jQuery('#'+prefix+'subject'+id)
                            .html('<option value="">Select Subject</option>');
                    }
                }
            });
        }
    });
    
    jQuery(document).on('change', '.stream-change, .s-stream-change', function(){

        var $this = jQuery(this);
        var id = $this.attr('data-id');
        var streamid = $this.val();
    
        // Detect prefix
        var isStudent = $this.hasClass('s-stream-change');
        var prefix = isStudent ? 's-' : '';
    
        jQuery('#'+prefix+'subject'+id).html('');
    
        if (streamid != '') {
    
            jQuery.ajax({
                url: "<?= $this->Html->url('/tutors/getproductStreamSubject/');?>"+streamid,
                success: function(result){
                    jQuery('#'+prefix+'subject'+id).html(result);
                }
            });
    
        } else {
    
            jQuery('#'+prefix+'subject'+id)
                .html('<option value="">Select Subject</option>');
        }
    });
 	

	$(document).ready(function() { 
      	//$('.js-example-basic-single').select2();
    	$('.js-example-basic-single').select2();
        $('.js-example-basic-multiple').select2();
        //$('.s-js-example-basic-single').select2();
        //$('.s-js-example-basic-multiple').select2();
        $('.s-js-example-basic-single').select2({
            width: '100%'
        });
        $('.s-js-example-basic-multiple').select2({
            width: '100%'
        });

        var today = new Date().toISOString().split('T')[0];
        $('#start_date').attr('min', today);
        // $('#end_date').attr('min', today);

        // $('#start_date').on('change', function () {
        //     $('#end_date').attr('min', $(this).val());
        // });
    });
    
    


$(document).ready(function() {
    $('#productForm').on('submit', function(e) {
      debugger
        var isValid = true;

        // Clear previous error messages
        $('#product_detail_error').hide().text('');

        // Get the value of the textarea
        var productDetail = $('#ProductDetail').val().trim();

        // Split the text into words and count them
        var wordCount = productDetail ? productDetail.split(/\s+/).length : 0;

        // Check if the word count is less than 100
        // if (wordCount < 250) {
        //     isValid = false;
        //     $('#product_detail_error').text('Please enter at least 250 words.').show();
        // }

        // Prevent form submission if validation fails
        if (!isValid) {
            e.preventDefault();
        }
    });
});

</script>

<!-- jQuery to Show/Hide -->
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
<script>
$(document).ready(function(){
    $("input[name='sell_type']").change(function(){
        if ($("#sellProduct").is(":checked")) { 
            $("#serviceFields").hide();
            $("#productFields").show();
        } 

        if ($("#sellService").is(":checked")) {
            $("#serviceFields").show();
            $("#productFields").hide();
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
