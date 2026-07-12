<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
   <link rel="canonical" href="<?php if($pageId =='About Us'){?>http://www.homeworkguru.com/pages/About+Us<?php }else{?>http://www.homeworkguru.com/<?php }?>" />
<meta name="language" content="English" />
<meta name="author" content="Homework Guru" />
<meta name="Revisit-After" content="1 Days" />
<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
<meta name="rating" content="General" />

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
.backimg{
    z-index: 999;
    left: 421px;
    top: 42px;
    max-width: 422px !important;
    position: relative;
    background-color:#fff;
}
</style>

<title><?php  echo $title_for_layout;?></title>
<?php
	echo $this->Html->charset();
	echo $this->Html->meta('favicon.ioc');
	echo $this->Html->meta('keywords',$keywords_for_layout);
	echo $this->Html->meta('description',$meta_description);		
	
?>
  <head>
    <link href="<?php echo $this->Html->url('/'); ?>requestassets/css.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>requestassets/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

	<style>
      html, body {
      min-height: 100%;
      }
      body, div, form, input, select, textarea, label { 
      padding: 0;
      margin: 0;
      outline: none;
      font-family: Roboto, Arial, sans-serif;
      font-size: 14px;
      color: #666;
      line-height: 22px;
      }
      h1 {
      position: absolute;
      margin:0;
      font-size: 60px;
      color: #fff;
      z-index: 2;
      line-height: 83px;
      top:30px;
      }
      legend {
      padding: 10px;      
      font-family: Roboto, Arial, sans-serif;
      font-size: 18px;
      color: #fff;
      background-color: #1c87c9;
      }
      textarea {
      width: calc(100% - 12px);
      padding: 5px;
      }
      .testbox {
      display: flex;
      justify-content: center;
      align-items: center;
      height: inherit;
      padding: 20px;
      }
      form {
      width: 100%;
      padding: 20px;
      border-radius: 6px;
      background: #fff;
      box-shadow: 0 0 8px #006622; 
      }
      .banner {
      position: relative;
    height: 250px;
    background-image: url(https://www.homeworkguru.com/assets/img/stay-turn.png);
    background-size: contain;
    display: flex;
    background-repeat: no-repeat;
    justify-content: center;
    align-items: center;
    text-align: center;
      }
      .banner::after {
      content: "";
      background-color: #5754f6; 
      position: absolute;
      width: 100%;
      height: 100%;
      background-image: url(https://www.homeworkguru.com/assets/img/stay-turn.png);
    background-size: contain;
    display: flex;
    background-repeat: no-repeat;
      }
      input, select, textarea {
      margin-bottom: 10px;
      border: 1px solid #ccc;
      border-radius: 3px;
      }
      input {
      width: calc(100% - 10px);
      padding: 5px;
      }
      input[type="date"] {
      padding: 4px 5px;
      }
      textarea {
      width: calc(100% - 12px);
      padding: 5px;
      }
      .item:hover p, .item:hover i, .question:hover p, .question label:hover, input:hover::placeholder {
      color:  #006622;
      }
      .checkbox input[type=checkbox] {
      display:inline-block;
      height:15px;
      width:15px;
      margin-right:5px;
      vertical-align:text-top;
      }
      .item input:hover, .item select:hover, .item textarea:hover {
      border: 1px solid transparent;
      box-shadow: 0 0 3px 0  #006622;
      color: #006622;
      }
      .item {
      position: relative;
      margin: 10px 0;
      }
      .item span {
      color: red;
      }
      .week {
      display:flex;
      justfiy-content:space-between;
      }
      .colums {
      display:flex;
      justify-content:space-between;
      flex-direction:row;
      flex-wrap:wrap;
      }
      .colums div {
      width:48%;
      }
	   .colums1 div {
      width:28%;
      }
      input[type=radio], input[type=checkbox]  {
      display: none;
      }
      label.radio {
      position: relative;
      display: inline-block;
      margin: 5px 20px 15px 0;
      cursor: pointer;
      }
      .question span {
      margin-left: 30px;
      }
      .question-answer label {
      display: block;
      }
      label.radio:before {
      content: "";
      position: absolute;
      left: 0;
      width: 17px;
      height: 17px;
      border-radius: 50%;
      border: 2px solid #ccc;
      }
      input[type=radio]:checked + label:before, label.radio:hover:before {
      border: 2px solid  #006622;
      }
      label.radio:after {
      content: "";
      position: absolute;
      top: 6px;
      left: 5px;
      width: 8px;
      height: 4px;
      border: 3px solid  #006622;
      border-top: none;
      border-right: none;
      transform: rotate(-45deg);
      opacity: 0;
      }
      input[type=radio]:checked + label:after {
      opacity: 1;
      }
      .flax {
      display:flex;
      justify-content:space-around;
      }
      .btn-block {
      margin-top: 10px;
      text-align: center;
      }
      button {
      width: 150px;
      padding: 10px;
      border: none;
      border-radius: 5px; 
      background:  #1c87c9;
      font-size: 16px;
      color: #fff;
      cursor: pointer;
      }
      button:hover {
      background:  #0692e8;
      }
      @media (min-width: 568px) {
      .name-item, .city-item {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      }
      .name-item input, .name-item div {
      width: calc(50% - 20px);
      }
      .name-item div input {
      width:97%;}
      .name-item div label {
      display:block;
      padding-bottom:5px;
      }
      }
    </style>
	
  </head>
  <body>
  <?php  $langs = array("English","Mandarin Chinese","Japanese","Hindi","Turkish","Korean","German","Polish","Ukrainian","Malay","Greek","Kaizak","Zulu","Rundi","Czech","French","Spanish","Portuguese","Bengali","Marathi","Telugu","Tamil","Gujarati","Urdu","Kannada","Odia","Malayalam","Punjabi","Sanskrit","Sinhalese");
?>
    <div class="testbox">
     <form enctype="multipart/form-data" method="post" accept-charset="utf-8">
      <div class="banner">
        <h1>Request A Tutor Form</h1>
        <img class='backimg' src='https://www.homeworkguru.com/assets/img/home.png'>
      </div>
      <br/>
      <fieldset>
        <legend>Form</legend>
        <div class="colums">
          <div class="item">
            <label for="fname">Select Subject or stream<span>*</span></label>
             <?php echo $this->Form->select('RequestTutor.subject', $subjectAndStream1, array(
    'empty' => 'Subject or Stream', 
    'class' => 'form-control js-example-basic-single',
	'required' =>true
	)
); ?>
          </div>
          <div class="item">
            <label for="lname">Select Grade<span>*</span></label>
               <?php echo $this->Form->select('RequestTutor.grade', $grades, array(
    'empty' => 'Select Grade', 
    'class' => 'form-control',
	'required' =>true
	)
); ?>
          </div>
          <div class="item">
            <label for="address">Select Country<span></span></label>
            <?php echo $this->Form->select('RequestTutor.country', $country_array, array(
    'empty' => 'Select Country', 
    'class' => 'form-control',
    'onchange'=>'getCity(this.value)'
    )
); ?>
          </div>
		  <div class="item">
            <label for="address">Select City<span></span></label>
             <?php echo $this->Form->select('RequestTutor.city', $city_array, array(
    'empty' => 'Select City', 
    'id' => 'citydata',
    'class' => 'form-control')
); ?>
          </div>
         
      </fieldset>
      <br/>
      <fieldset>
      <legend>Job Details</legend>
      <div class="colums">
	  <div class="item">
      <label for="amount">Job Title<span>*</span></label>
      <input id="title" type="text"   name="data[RequestTutor][job_title]"  required>
      </div>
	  <div class="item">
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
      <div class="item">
      <label for="donation">Job Description<span>*</span></label>
      <textarea id="donation" rows="3" name="data[RequestTutor][job_description]" required></textarea>
      </div>
	   <div class="colums">
	 
	  <div class="item">
      <label for="amount">No. of Experts Needed<span>*</span></label>
      <input id="amount" type="number"   name="data[RequestTutor][no_of_expert]" required>
      </div>
	  <div class="item">
      <label for="amount">Select Job/Employment Type<span>*</span></label>
      <select  name="data[RequestTutor][job_type]" >
                            <option value="full time">Full Time</option>                            
                            <option value="part time">Part Time</option>                            
                            <option value="contractual">Contractual</option>                            
                          
                        </select>
      </div>
	  <div class="item">
      <label for="amount">Deadline</label>
      <input id="amount" type="date"   name="data[RequestTutor][deadline]" />
      </div>
	  <div class="item">
      <label for="amount">Select Language of Communication<span>*</span></label>
       <select id="language" class="delivery-language form-control js-example-basic-single1" name="language[]" multiple="true" required>
                            <option value="">Select Language</option>                            
                            <?php
                            foreach ($langs as $lang) { ?>
                                <option value="<?= $lang; ?>" <?= (in_array($lang, $language))?"selected":"";?>><?= $lang; ?></option>
                            <?php } ?>
                        </select>
      </div>
	  <div class="item">
      <label for="amount">Upload File(if any)</label>
      <input id="amount" type="file"   name="data[RequestTutor][document]" />
      </div>
      </div>
      </fieldset>
	  </br>
	  <fieldset>
      <legend>Enter Budget Details</legend>
      <div class="colums">
	   <div class="item">
      <label for="amount">Select Currency<span>*</span></label>
      <select name="data[RequestTutor][currency]" id="currency" class="form-control-half" required>
                            <option value="">Select Currency</option>
                            <option value="USD" >USD $</option>
                            <option value="CAD">CAD $</option>
                            <option value="Pound">Pound £</option>
                            <option value="Euro">Euro €</option>
                            <option value="INR">INR ₹</option>
                        </select>
      </div>
	  <div class="item">
      <label for="amount">Enter Amount<span>*</span></label>
      <input id="amount" type="text"   name="data[RequestTutor][amount]" required>
      </div>
	  <div class="item">
      <label for="amount">Select Price Type<span>*</span></label>
		 <select name="data[RequestTutor][price_type]" id="currency" class="form-control-half" required>
                            <option value="">Select Price Type</option>
                            <option value="per hour" >Per Hour</option>
                            <option value="per word">Per Word</option>
                            <option value="per session">Per Session</option>
                     
                        </select>
      </div>
	  </div>
	  </fieldset>
      <div class="btn-block">
      <button type="order" href="/">Submit</button>
      </div>
    </form>
    </div>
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

</script>



		<script>
$(document).ready(function() {
 
	 
   $('.js-example-basic-single').select2();
   $('.js-example-basic-single1').select2();
});
</script>
  </body>
</html>   

                          