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
    width: calc(100% - 10px);
    padding: 8px !important;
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
         <form enctype="multipart/form-data" method="post" accept-charset="utf-8">

    <fieldset class="mb-4">
        <legend>View Course</legend>
        <div class="form-row">
            
            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                    <label for="product_title">Course Title</label>
                    <input id="producttitle" type="text" name="course_title" value="<?= $tutor_products[0]['Product']['product_title'];  ?>" readonly class="form-control">
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                    <label for="product_subtitle">Course Subtitle</label>
                    <input id="productsubtitle" type="text" name="course_subtitle" value="<?= $tutor_products[0]['Product']['product_subtitle'];  ?>" readonly class="form-control">
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                    <label for="courselevel">Course Level</label>
                   <input id="courselevel" type="text" name="course_level" value="<?= $tutor_products[0]['Product']['course_level']; ?>" readonly class="form-control">
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                    <label for="department">Department</label>
                   <input id="department" type="text" name="product_department" value="<?= $department['Department']['name']; ?>" readonly class="form-control">
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                    <label for="stream">Stream</label>
                       <input id="stream" type="text" name="product_stream" value="<?= $stream['Stream']['name']; ?>" readonly class="form-control">
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                    <label for="subject">Subject</label>
                   <input id="subject" type="text" name="product_subject" value="<?= $tutor_products[0]['Product']['product_subject']; ?>" readonly class="form-control">
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                    <label for="grade">Grade</label>
                   <input id="grade" type="text" name="product_grade" value="<?= $grade['Grade']['name']; ?>" readonly class="form-control">
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                    <label for="language">Language<small></small></label>
                    <input id="language" type="text" name="product_language" value="<?= $tutor_products[0]['Product']['product_language'];  ?>" readonly class="form-control">
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                    <label for="courseformat">Course Format</label>
                   <input id="courseformat" type="text" name="course_format" value="<?= $tutor_products[0]['Product']['course_format']; ?>" readonly class="form-control">
                </div>
            </div>

            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group">
                    <label for="product_detail">Course Detail</label>
                    <textarea name="product_detail" cols="60" rows="6" readonly class="form-control"><?= $tutor_products[0]['Product']['product_detail'];?></textarea>
                </div>
            </div>
        </div>
    </fieldset>

    <fieldset class="mb-4">
        <legend>Detail to Course / Details</legend>
        <div class="form-row">
            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                    <label for="Product_thumbnail">Upload Course Thumbnail</label>
                    <br>
                    <img id="Product_thumbnail" 
                     src="../img/images/productImage/<?= htmlspecialchars($tutor_products[0]['Product']['product_thumbnail']); ?>" 
                     alt="Product Thumbnail"
                     style="max-width: 200px; max-height: 145px; width:100%">

                </div>
                 
            </div>
            <!-- <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group text-right">
                 <?php //$downloadLink = "../files/" . htmlspecialchars($tutor_products[0]['Product']['product_file']);?>
                <a href="<?php //echo $downloadLink; ?>" class="btn btn-primary" target="_blank">
                Download/View Document
            </a>
                </div>
            </div> -->
        </div>
    </fieldset>

    <fieldset class="mb-4">
        <legend>Publishing Rights</legend>
        <div class="form-check">
            <input type="radio" id="option1" name="option" value="0" class="form-check-input" <?= $tutor_products[0]['Product']['product_rights'] == 0 ? 'checked' : ''; ?> disabled>
            <label for="option1" class="form-check-label">I hold the copyright of this course.</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" id="option2" name="option" value="1" <?= $tutor_products[0]['Product']['product_rights'] == 1 ? 'checked' : ''; ?> disabled>
            <label class="form-check-label" for="option2">This course can be sold in public domain.</label>
        </div>
    </fieldset>

    <fieldset class="mb-4">
        <legend>Duration and Schedule</legend>
        <div class="form-row">
            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
              <div class="form-group">
                  <label for="total_hours">Total hours</label>
                  <input id="total_hours" type="number" name="total_hours" value="<?= $tutor_products[0]['Product']['total_hours'];  ?>" readonly class="form-control">
              </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
              <div class="form-group">
                <label for="amount">Number of classes</label>
                <input id="number_of_classes" type="number" name="number_of_classes" value="<?= $tutor_products[0]['Product']['number_of_classes'];  ?>" readonly class="form-control">
              </div>
            </div> 
            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
              <div class="form-group">
                <label for="amount">Start Date</label>
                <input id="start_date" type="date" name="start_date" value="<?= $tutor_products[0]['Product']['start_date'];  ?>" readonly class="form-control">
              </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
              <div class="form-group">
                <label for="amount">End Date</label>
                <input id="end_date" type="date" name="end_date" value="<?= $tutor_products[0]['Product']['end_date'];  ?>" readonly class="form-control">
              </div>
            </div>
        </div>
    </fieldset>

    <fieldset class="mb-4">
        <legend>Pricing Details</legend>
        <div class="form-row">
            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                    <label for="currency">Select Currency</label>
                    <input id="currency" type="text" name="product_currency" value="<?= $tutor_products[0]['Product']['product_currency'];  ?>" readonly class="form-control">
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-group">
                    <label for="amount">Course fee</label>
                    <input id="amount" type="number" name="amount" value="<?= $tutor_products[0]['Product']['product_price']; ?>" required readonly class="form-control">
                </div>
            </div>
        </div>
    </fieldset>

    <fieldset class="mb-4">
        <legend>Terms and Conditions</legend>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="terms" name="terms" value="1" <?= $tutor_products[0]['Product']['product_termscondition'] ? 'checked' : ''; ?> required disabled>
            <label class="form-check-label" for="terms">It can take up to 72 hours for your title to be available for purchase on homeworkguru. By clicking publish below, I confirm that I agree to and am in compliance with the <a href="/Terms-Of-Service" target="_blank">Homework Guru Terms and Conditions</a> and that I have all rights necessary to make the content I am uploading available for marketing, distribution, and sale in each territory I have indicated above.</label>
        </div>
    </fieldset>
                 
</form>
          <div >          
             <a href="/tutors/dashboard#tutorproducts" class="btn btn-primary btn-block" style="display:inline-block;">Previous</a>             
          </div>

      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
  <script>
	$(document).ready(function() {   
  	$('.js-example-basic-single').select2();
	 	$('.js-example-basic-single1').select2();
    $('.subject-multi-select').select2();
  });

  $(document).ready(function() {
    $('.js-example-basic-multiple').select2();
});
</script>
  
</body>
</html>
