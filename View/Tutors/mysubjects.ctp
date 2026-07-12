<?php 
    $qualification  =   array('1'=>'Under Graduate','2'=>'Graduate','3'=>'Post Graduate','4'=>'Doctrate');

    $expArray = array();
    for($exp = 0;$exp <=60;$exp++){
        $expDisplay = $exp;
        if($exp<10){
            $expDisplay = "0".$exp;
        }
        $expArray[$exp]=$expDisplay;
    }
?>
<style>
    .subject-button-section{
        text-align: right;
    }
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
                <h2 class="heading-24">My Subjects</h2>
                <?php echo $this->form->create('Tutor', array('action' => 'mysubjects','id'=>"formMysubjects","enctype"=>"multipart/form-data"));?>
                    <div class="form-group">
                    <?php
                        echo $this->form->input("grade",array('placeholder' => 'Grade',"options"=>$grades,"id"=>"grade","label"=>false,"class"=>"form-control","style"=>"padding:2px;font-weight:2px;","type"=>"select","multiple"=>true)); ?>  
                        <span class="spanSmall">Select Grades You Can Help With</span>
                    </div>
                    <?php
                        $stream_list = explode(',', $this->data["Tutor"]['stream_list']);
                        $mys1 = explode(',', $mys1);
                       
                        
                            foreach ($selected_department as $dep_key => $department_list) {?>
                                <div class="subject-inner-section" id="subject-section-<?= $dep_key; ?>">
                                    <div class="form-group close remove-subject" data-id="<?= $dep_key; ?>">
                                        <i class="fa fa-times-circle" aria-hidden="true"></i>
                                    </div>
                                    <div class="form-group">
                                        <select id="department" class="form-control department-change" name="department[]" data-id="<?= $dep_key; ?>" >
                                            <option value="">My Department</option>                            
                                            <?php
                                            foreach ($departments as $key => $department) { ?>
                                                <option value="<?= $key; ?>" <?= ($department_list['department_id'] == $key)?'selected':''; ?>><?= $department; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <select  class="form-control stream-change" name="stream[]"  data-id="<?= $dep_key; ?>" id="stream-<?= $dep_key; ?>">
                                            <option value="">My Courses</option>                            
                                            <?php
                                            foreach ($department_list['stream'] as $key1 => $stream) { ?>
                                                <option value="<?= $key1; ?>" <?= ($stream_list[$dep_key] == $key1)?'selected':''; ?>><?= $stream; ?></option>
                                            <?php } ?>
                                        </select>            
                                    </div>
                                
                             <div class="form-group" id="subject<?= $dep_key; ?>">
                                        <?php foreach($str_department[$dep_key]['subject'] as $key => $css) { ?>
                                            <label>

                                                <input type="checkbox" name="subject[]" value="<?php echo $css; ?>" <?php echo (in_array($css, $mys)) ? " checked" : ""; ?>>
                                                <span style= "padding: 0 10px"><?php echo $key; ?></span>
                                            </label><br>
                                        <?php } ?>
                                        <!--<span class="spanSmall">Select Subjects You Can Help With</span>-->
                                    </div>
                                    
                                </div>
                               
                                 <?php }?> 
                                 
                                <div class="subject-section mb-3">
                                    <div class="subject-main-section"></div>
                                    <div class="subject-button-section">
                                        <button type="button" class="btn btn-primary" id="add-more-subject" counter="<?= isset($dep_key)?$dep_key:'0'; ?>" data-id="<?= isset($dep_key)?$dep_key:'0'; ?>">
                                            <i class="fa fa-plus" aria-hidden="true"></i> Add More Subjects
                                        </button>
                                    </div>
                                </div>
                                 
                                <div class="selected-values-container" style="display: none;">
                                    <div class="form-control" id="selectedValues" style="height: auto;"></div>
                                </div>
                            </br>
                    
                    <h2 class="heading-24">Language OF Delivery</h2>
                    <div class="form-group">
                        <?php 
                        $langs = array("English","Mandarin Chinese","Japanese","Hindi","Turkish","Korean","German","Polish","Ukrainian","Malay","Greek","Kaizak","Zulu","Rundi","Czech","French","Spanish","Portuguese","Bengali","Marathi","Telugu","Tamil","Gujarati","Urdu","Kannada","Odia","Malayalam","Punjabi","Sanskrit","Sinhalese");
                        $language = $this->data["Tutor"]['delivery_language'];
                        $language = explode(',', $language);
                        //print_r($language);
                        ?>
                        <select id="language" class="delivery-language form-control" name="delivery_language[]" multiple="true">
                            <option value="">Select Language</option>                            
                            <?php
                            foreach ($langs as $lang) { ?>
                                <option value="<?= $lang; ?>" <?= (in_array($lang, $language))?"selected":"";?>><?= $lang; ?></option>
                            <?php } ?>
                        </select>
                    </div>  
                    <h2 class="heading-24">Available Timings </h2>
                    <div class="form-group">
                        <label >Start Time</label>
                        <?php
                        echo $this->form->input("startTimeHour",array("id"=>"startTimeHour","default"=>"Select Start Time (HH)", "label"=>false,"class"=>"form-control-half","type"=>"select","options"=>$hourArray));
                        echo $this->form->input("startTimeMin",array("id"=>"startTimeMin","default"=>"Select Start Time (MM)", "label"=>false,"class"=>"form-control-half","type"=>"select","options"=>$minArray)); ?>                      
                    </div>
                    <div class="form-group">
                        <label align="center" >End Time</label>
                        <?php
                        echo $this->form->input("endTimeHour",array("id"=>"endTimeHour","label"=>"Select End Time (HH)", "label"=>false,"class"=>"form-control-half","type"=>"select","options"=>$hourArray));
                        echo $this->form->input("endTimeMin",array("id"=>"endTimeMin","default"=>"Select End Time (MM)", "label"=>false,"class"=>"form-control-half","type"=>"select","options"=>$minArray)); ?>
                    </div>            
                    <br/><br/>
                    <div class="form-group">
                        <div class="row">
                            <input type="submit" value="Next" class="btn btn-primary btn-block" id="submitMyProfile" style="display:inline-block;">
                             <a  href="/tutors/aboutme" class="btn btn-danger btn-block" style="display:inline-block;">Previous</a>

                        </div>      
                    </div>               
                </form>
            </div>
        </div>
      <!-- /col -->
    </div>
   <!-- /row --> 
</div>

<script type="text/javascript" >
    jQuery( "#subject" ).autocomplete({
        source: [<?php echo $subjects; ?>]
    });

    jQuery('#grade').select2({
        tags: "true",
        placeholder: "Select Grade",
        allowClear: true, 
    });
    jQuery('#subject').select2({
        tags: "true",
        placeholder: "Select Topics",
        allowClear: true, 
    });
//   jQuery('#subject0').select2({
//         tags: "true",
//         placeholder: "Select Topics",
//         allowClear: true, 
//     });
    //  jQuery('#subject1').select2({
    //     tags: "true",
    //     placeholder: "Select Topics",
    //     allowClear: true, 
    // });
    //  jQuery('#subject2').select2({
    //     tags: "true",
    //     placeholder: "Select Topics",
    //     allowClear: true, 
    // });
    //  jQuery('#subject3').select2({
    //     tags: "true",
    //     placeholder: "Select Topics",
    //     allowClear: true, 
    // });
    //  jQuery('#subject4').select2({
    //     tags: "true",
    //     placeholder: "Select Topics",
    //     allowClear: true, 
    // });
    jQuery('#language').select2({
        tags: "true",
        placeholder: "Select Language",
        allowClear: true, 
    });
    function selectRefresh(){
    $('.select22').select2({
        tags:true,
        placeholder: "Select an Option",
        allowClear: true,
        width:'100%'
    });
}
    jQuery(document).on('click', '#add-more-subject', function() {
        var departments = <?php echo json_encode($departments); ?>;
        var counter     = jQuery(this).attr('counter');
        var d_id        = jQuery(this).attr('data-id');
        counter         = parseInt(counter)+1;
        d_id            = parseInt(d_id)+1;
        if (counter == 4) {
            jQuery(this).prop('disabled',true);
        }
        jQuery(this).attr('counter',counter);
        jQuery(this).attr('data-id',d_id);
        var dep_options     = '<option value="">My Department</option>';
        jQuery.each( departments, function( i, val ) {
            dep_options += '<option value="'+i+'">'+val+'</option>';
        });
        jQuery('.subject-main-section').append('<div class="subject-inner-section" id="subject-section-'+d_id+'"><div class="form-group close remove-subject" data-id="'+d_id+'"><i class="fa fa-times-circle" aria-hidden="true"></i></div><div class="form-group"><select name="department[]" id="department-'+d_id+'" class="form-control department-change" data-id="'+d_id+'" >'+dep_options+'</select></div><div class="form-group"><select name="stream[]" id="stream-'+d_id+'" class="form-control stream-change"  data-id="'+d_id+'" ></select></div><div class="form-group ><input type="checkbox" name="subject[]" id="subject'+d_id+'" style="padding: 0 10px"></div></div>');
         //selectRefresh();
    });
    
    jQuery(document).on('change', '.department-change', function(){
        var id = jQuery(this).attr('data-id');
        var dept_id = jQuery(this).val();
       // alert(id);
        jQuery('#stream-'+id).html('');
        if (dept_id != '') {
            jQuery.ajax({
                url: "<?= $this->Html->url('/tutors/getStream/');?>"+dept_id, 
                success: function(result){ 
                    //on select department change
                    jQuery('#stream-'+id).html(result);
                    var htmlString = result;
                    var tempDiv = document.createElement('div');
                    tempDiv.innerHTML = htmlString;
                    var optionElement = tempDiv.querySelector('option[value]');
                    var streamid = optionElement.value;
                    jQuery('#subject'+id).html('');
                    if (streamid != '') {
                        jQuery.ajax({
                            url: "<?= $this->Html->url('/tutors/getStreamSubject/');?>"+streamid, 
                            success: function(result){                    
                                jQuery('#subject'+id).html(result);
                            }
                        });
                    }
                    //end
                }
            });
        }
    });
     jQuery(document).on('change', '.stream-change', function(){
        var id = jQuery(this).attr('data-id');
        //alert(id);
        var streamid = jQuery(this).val();
        jQuery('#subject'+id).html('');
        if (streamid != '') {
            jQuery.ajax({
                url: "<?= $this->Html->url('/tutors/getStreamSubject/');?>"+streamid, 
                success: function(result){                    
                    jQuery('#subject'+id).html(result);
                }
            });
        }
    });
    jQuery(document).on('click', '.remove-subject', function(){
        if (jQuery('.remove-subject').length > 1 ) {
            var counter = jQuery('#add-more-subject').attr('counter');
            counter     = parseInt(counter)-1;
            jQuery('#add-more-subject').attr('counter',counter);
            jQuery('#add-more-subject').prop('disabled',false);
            var id = jQuery(this).attr('data-id');
            jQuery('#subject-section-'+id).remove();
        }else{
            alert("You must have to keep one department.");
        }
    });
    
    function getStream1(depid){
         if(depid!=''){
         $.ajax({ type: 'POST',
         url: "<?= $this->Html->url('/tutors/getStream/');?>"+depid, 
         success: function(data,textStatus,xhr)
         { 
            $("#stream").html(data);
            
         },
         error: function(xhr,textStatus,error)
          { 
          alert(textStatus);
          } 
        }); 
        }
    }  
    function getStreamSubject(streamid){
         var id = jQuery(this).attr('data-id');
        //alert(id);
        if(streamid!=''){
         $.ajax({ type: 'POST',
         url: "<?= $this->Html->url('/tutors/getStreamSubject/');?>"+streamid, 
         success: function(data,textStatus,xhr)
         { 
           $("#subject").html(data);
         },
         error: function(xhr,textStatus,error)
         { 
          alert(textStatus);
         } 
        }); 
        }
    } 
    
    $(document).ready(function() {
    // Function to update selected values
    function updateSelectedValues() {
        var selectedValues = [];
        var selectedCheckboxes = [];

        // Iterate over all checkboxes with the name "subject[]"
        $('input[name="subject[]"]').each(function() {
            if ($(this).is(':checked')) {
                selectedValues.push($(this).val());
                selectedCheckboxes.push($(this).val());
            }
        });

        var selectedValuesDiv = $('#selectedValues');
        // Clear existing content
        selectedValuesDiv.empty();

        // Add selected values if any
        if (selectedValues.length > 0) {
            selectedValues.forEach(function(value) {
                var box = $('<div class="selected-value-box" data-value="' + value + '">' + value + '<span class="close">&times;</span></div>');
                selectedValuesDiv.append(box);
            });
            // Show the container
            $('.selected-values-container').show();
        } else {
            // If no selected values, hide the container
            $('.selected-values-container').hide();
        }

        // Update checkbox states
        $('input[name="subject[]"]').each(function() {
            var checkboxValue = $(this).val();
            if (selectedCheckboxes.indexOf(checkboxValue) === -1) {
                $(this).prop('checked', false);
            } else {
                $(this).prop('checked', true);
            }
        });
    }

    // Bind change event to checkboxes using event delegation
    $(document).on('change', 'input[name="subject[]"]', function() {
        updateSelectedValues();
    });

    // Handle click event on close button using event delegation
    $(document).on('click', '.close', function() {
        // Remove the selected value box
        var valueToRemove = $(this).parent().attr('data-value');
        $(this).parent().remove();
        // Uncheck the corresponding checkbox
        $('input[name="subject[]"][value="' + valueToRemove + '"]').prop('checked', false);
        // If no more selected values, hide the container
        if ($('#selectedValues').children().length === 0) {
            $('.selected-values-container').hide();
        }
    });

    // Call the function initially
    updateSelectedValues();
});
</script>

<style>
    /* Style for close button */
    .close {
        cursor: pointer;
        float: right;
        font-size: 20px;
        font-weight: bold;
    }

    /* Style for selected value box */
    .selected-value-box {
        display: inline-block;
        margin-right: 10px;
        margin-bottom: 10px;
        padding: 5px 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        background-color: #f0f0f0;
    }
</style>
</script>
 