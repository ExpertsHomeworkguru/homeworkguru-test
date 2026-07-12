function ValidateEmail(inputText) {
    var mailformat = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
    if (inputText.match(mailformat)) {
        return true;
    } else {
        return false;
    }
}
function validateMyPassword(){
    var isError = false;
    $('#formChangepassword input').each(function() {
        var currentElement = $(this);    
        var value = currentElement.val(); 
        if(value == ""){
            isError = true;
            currentElement.addClass("errorInput");
        }        
    });
    var password   = $("#password").val();
    var repassword = $("#repassword").val();
    if(password != repassword){
        $("#repassword").addClass("errorInput");
        $("#password").addClass("errorInput");
        $("#repassword").focus();
        $("#repassword").closest(".form-group").find(".errorspan").html("Please enter Confirm password same as Password");
        isError = true;
    }
    
    if(isError){
        return false;
    } 
}
function validateLogin(){
    var isError = false;
    $('#formLogin input').each(function() {
        var currentElement = $(this);    
        var value = currentElement.val(); 
        if(value == ""){
            isError = true;
            currentElement.addClass("errorInput");
        }        
    });
    if(isError){
        return false;
    }
}
function validateMyServices(){
    var isError = false;
    $('#formMyServices input').each(function() {
        var currentElement = $(this);    
        var value = currentElement.val(); 
        var id = currentElement.attr("id"); 
        console.log("id,value:::::::",id,value);
        if(value == "" && id !== 'TutorSessionDelivery'){
            isError = true;
            currentElement.addClass("errorInput");
        // if(currentElement.attr("id") == "TutorSessionDelivery"){    
        //     console.log( $("#TutorSessionDelivery1").closest("label").html());        
        //     $("#TutorSessionDelivery1").closest(".form-control-radio").find("label").addClass("errorInputFont");
        //     $("#TutorSessionDelivery2").closest(".form-control-radio").find("label").addClass("errorInputFont");
        //     $("#TutorSessionDelivery3").closest(".form-control-radio").find("label").addClass("errorInputFont");
        //     $("#TutorSessionDelivery4").closest(".form-control-radio").find("label").addClass("errorInputFont");
        // }
        }

    });
    if(isError){
        return false;
    }
}

function validateAboutme(){
    var isError = false;
    var tutorlabel = $("#labelTutorImage").html().trim();
    console.log(tutorlabel);
    if(tutorlabel === "Select Your Image" && !fileCheck($("#tutorImage"))){
        $("#labelTutorImage").addClass("errorInput");
        $("#tutorImage").closest(".form-group").find(".errorspan").html("Only '.jpeg','.jpg', '.png', '.gif', '.bmp' formats are allowed.");
        isError = true;
    }
    var tutorRelabel = $("#labelTutorResume").html().trim();
    if(tutorRelabel === "Attach Your Resume"){
        $("#labelTutorResume").addClass("errorInput");
       // $("#tutorImage").closest(".form-group").find(".errorspan").html("Only '.jpeg','.jpg', '.png', '.gif', '.bmp' formats are allowed.");
        isError = true;
    }
    $('#formAboutMe input,select,textarea').each(function() {
        var currentElement = $(this);    
        var value = currentElement.val(); 
        console.log(currentElement.attr("id"));
        if(value == "" && currentElement.attr("id")!= 'tutorImage' &&  currentElement.attr("id")!= 'tutorResume'){
            isError = true;
            currentElement.addClass("errorInput");
        }        
    });
    if(isError){
        return false;
    }
} 
function validateMySubjects(){
    isError = false;
    $('#formMysubjects input,select,textarea').each(function() {
        var currentElement = $(this);
        var value = currentElement.val(); 
        var id = currentElement.attr("id");
        console.log("valuevalue",id,value);
        if((value == "" || value === null) && id !='grade_' && id !=undefined ){  
            console.log("ididid::",id,value,currentElement);
            //console.log("ididid",id,val);
            //console.log(val)          
            isError = true;
            currentElement.addClass("errorInput");
        }  
        if(id == "grade"){ 
            currentElement.closest(".form-group").find(".select2-selection").addClass("errorInput");
        }
    });
    const subject =  $("#subject").val();
    const isSubject = checkForSubject(subject);
    const startTimeHour =  parseInt($("#startTimeHour").val());
    const startTimeMin  =  parseInt($("#startTimeMin").val());    
    const endTimeHour   =  parseInt($("#endTimeHour").val());
    const endTimeMin    =  parseInt($("#endTimeMin").val());
    if(startTimeHour == 0 && startTimeMin == 0 && endTimeHour == 0 && endTimeMin == 0){
        isError = true;     
        $("#startTimeMin").addClass("errorInput");    
        $("#endTimeMin").addClass("errorInput");
        $("#startTimeHour").addClass("errorInput");     
        $("#endTimeHour").addClass("errorInput");
    } else if((startTimeHour === endTimeHour && startTimeMin > endTimeMin)){
        isError = true;     
        $("#startTimeMin").addClass("errorInput");    
        $("#endTimeMin").addClass("errorInput");
    } else if(startTimeHour > endTimeHour){
        isError = true;
        $("#startTimeHour").addClass("errorInput");     
        $("#endTimeHour").addClass("errorInput");
    }
    console.log("isErrorisError",isError);
    if(isError){
        return false;
    }
    
    return true;
}
function checkForSubject(subject){
    var base_url = window.location.host;
    var checkSubjectUrl = window.location.origin+"/tutors/checksubject";
    if(base_url ==="localhost"){
        checkSubjectUrl = window.location.origin+"/hw/tutors/checksubject";
    }
    $.ajax({
        url: checkSubjectUrl, 
        type:"POST",
        data : "subject="+subject,
        success: function(result){ 
        if(result == "0"){
            $("#spanSubject").html("Please select the correct subject");
            return false;
        }
      }});
}
function fileCheck(obj) {
    var fileExtension = ['jpeg', 'jpg', 'png', 'gif', 'bmp'];
    if ($.inArray($(obj).val().split('.').pop().toLowerCase(), fileExtension) == -1)
    {
        return false;
    }
    return true;
}
function validateMyAccount(){     
    var password   = $("#password").val();
    var repassword = $("#repassword").val();
    var isError    = false;
    if($("#email").val()!=="" && !ValidateEmail($("#email").val())){
        $("#email").addClass("errorInput");
        $("#email").closest(".form-group").find(".errorInputFont").html("Please enter Valid Email Address");
        //$("#email").closest(".input").find("errorInputFont").html("Please enter Valid Email Address");
        $("#email").focus();
        isError    = true;
    }else{
        $("#email").removeClass("errorInput");
        $("#email").closest(".form-group").find(".errorInputFont").html("");
    }
    
    $('#formMyAccount input').each(function() {
        var currentElement = $(this);    
        var value = currentElement.val(); 
        if(value == ""){
            isError = true;
            currentElement.addClass("errorInput");
        }        
    });
    if(password != repassword){
        $("#repassword").addClass("errorInput");
        $("#password").addClass("errorInput");
        $("#repassword").focus();
        return false;
    }
    

    if(isError){
        return false;
    }
}
function unmappedSubject(obj,subjectMappingId){ 
    if(confirm("Are you sure to delete this subject ? ")){
$.ajax({url: "unmappedSubject/"+subjectMappingId, success: function(result){ 
    $(obj).closest('tr').remove();
          }});
        }
}
$(function() {    
    $("#department").change(function(){
        var deptId = $(this).val();
        $.ajax({url: "getStream/"+deptId, success: function(result){ 
            $('#stream').html(result);
          }});
    });

    $("#stream").change(function(){
        var streamId = $(this).val();
        $.ajax({url: "getSubject/"+streamId, success: function(result){ 
            $('#subjectMap').html(result);
          }});
    });
    $("#qualification").change(function(){
        var qualificationId = $(this).val();
        if(qualificationId > 1){
            $("#course").show();
            $.ajax({url: "getCourse/"+qualificationId, success: function(result){ 
                $('#course').html(result);
              }});
        }else{
            $("#course").hide();
        }
        
    });
    $("#tutorImage").change(function() {
        $("#labelTutorImage").removeClass("errorInput");
        filename = this.files[0].name
        $("#labelTutorImage").html(filename);
        event.preventDefault();
        var base_url = window.location.host;
        var updateImage_path = window.location.origin+"/tutors/updateImage";
        if(base_url ==="localhost"){
            updateImage_path = window.location.origin+"/hw/tutors/updateImage";
        }
        $.ajax({
            url: updateImage_path,
            type: "POST",
          //  data: $("#formAboutMe").serialize(),
            data : new FormData($('#formAboutMe')[0]),
            processData: false,
            contentType: false,
            enctype: 'multipart/form-data',
            success: function(result) {            
                if (result > 0) {
                   
                }            
            },
            error: function(result) {
                $(".popup").hide();
            }
        });
    
    });

      $("#tutorResume").change(function() {
        $("#labelTutorResume").removeClass("errorInput");
        filename = this.files[0].name
        $("#labelTutorResume").html(filename);
        
       


      });


    $("#datepicker").datepicker({
        minDate: 1,
        dateFormat: 'yy-mm-dd'
    }); 
    $(".select2").click(function(){
        $(".select2-selection").removeClass("errorInput");
    });
    $("input,select,textarea,label").click(function() { 
        $(this).removeClass("errorInput");
        $(this).closest(".form-group").find(".errorspan").html("");
        $(this).closest(".form-group").find(".errorInputFont").html("");
     });
    $("#submitSchedule").click(function() {      
        var tutorId = $("#tutorId").val();
        $(".errormessage").html("");
        if ($("#datepicker").val() == "" || $("#startTimeHour").val() == "" || $("#startTimeMin").val() == "") {
            $(".errormessage").html("Please Enter All Details.");
            return false;
        }
        var regex = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;  
        var email = $("#useremail").val();
        if ($("#username").val() == "" || $("#usermobile").val() == "" || email == "") {
            $(".errormessage").html("Please Enter All Details.");
            return false;
        }
       if($("#useremail").val() && !regex.test(email)){
        $(".errormessage").html("Please Enter Valid Email.");
        $('#useremail').focus();
       return false;
       }
    
    var base_url = window.location.host;
    var shedule_path = window.location.origin+"/tutors/schedule";
    if(base_url ==="localhost"){
        shedule_path = window.location.origin+"/hw/tutors/schedule";
    }
        $.ajax({
            url: shedule_path,
            type: "POST",
            data: $("#formSchedule").serialize(),
            success: function(result) {            
                if (result > 0) {
                     $(".successmessage").html("We will get back to you shortly !!");
                     $(window).scrollTop($('.successmessage').offset().top);
                     $("#formSchedule")[0].reset();
                }            
            },
            error: function(result) {
                $(".popup").hide();
            }
        });
    });


})