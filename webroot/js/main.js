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
    $('#formMyServices input:visible').each(function() {
        var currentElement = $(this);    
        var value = currentElement.val(); 
        var id = currentElement.attr("id"); 
        
        if(value == "" && id !== 'TutorSessionDelivery'){
            isError = true;
            currentElement.addClass("errorInput");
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
        //console.log("valuevalue",id,value);
        if((value == "" || value === null) && id !='grade_' && id !=undefined ){  
            //console.log("ididid::",id,value,currentElement);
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
    //console.log("isErrorisError",isError);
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
   // var password   = $("#password").val();
   // var repassword = $("#repassword").val();
    var terms=$("#UserAgree").val();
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
    // Validate pincode (alphanumeric check)
        var pincode = $("#pincode").val();
        var alphaNumericPattern = /^[A-Z0-9]+$/;
        if (pincode === "" || !alphaNumericPattern.test(pincode)) {
           
            $("#pincode").addClass("errorInput");
            $("#pincode").closest(".form-group").find("#errorInputFont").html("Pincode should be alphanumeric").show();
            if (!isError) {
                $("#pincode").focus();
            }
            isError = true;
        } else {

            $("#pincode").removeClass("errorInput");
            $("#pincode").closest(".form-group").find("#errorInputFont").hide();
        }
    $('#formMyAccount input:not(:disabled)').each(function() {
        var currentElement = $(this);    
        var value = currentElement.val(); 
        if(value == ""){
            isError = true;
            currentElement.addClass("errorInput");
        }        
    });

    
    if(terms    =="" || terms=="Terms"){
            alert("Please enter Term");
            $("#UserAgree").focus();
            return false;
        }
        if($('#UserAgree').prop('checked')==false){
            alert("Please tick privacy policy");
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
jQuery(function() {    
    jQuery("#department").change(function(){
        var deptId = jQuery(this).val();
        jQuery('#stream').html('');
        jQuery('#subjectMap').html('');
        if (deptId != '') {
            jQuery.ajax({url: "/tutors/getStream/"+deptId, 
                success: function(result){ 
                    jQuery('#stream').html('<option value="">Select Stream</option>'+result);
                }
            });
        }
    });

    $("#stream").change(function(){
        var streamId = $(this).val();
        $.ajax({url: "getSubject/"+streamId, success: function(result){ 
            $('#subjectMap').html(result);
          }});
    });
    $("#qualification").change(function(){
        var qualificationId = $(this).val();
        if(qualificationId >= 1){
            $("#course").show();
            $.ajax({url: "getCourse/"+qualificationId, success: function(result){ 
                $('#course').html(result);
              }});
        }else{
            $("#course").hide();
        }
        
    });
    /*$("#tutorImage").change(function() {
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
    
    });*/
    
    
    /*$("#tutorImage").on("change", function (e) {

        e.preventDefault();
    
        if (!this.files || !this.files[0]) {
            return;
        }
    
        $("#labelTutorImage").removeClass("errorInput");
        $("#labelTutorImage").html(this.files[0].name);
    
        var updateImage_path = window.location.origin + "/tutors/updateImage";
        if (window.location.host === "localhost") {
            updateImage_path = window.location.origin + "/hw/tutors/updateImage";
        }
    
        var formData = new FormData();
        formData.append('Tutor[tutorImage]', this.files[0]);
        
        data : new FormData($('#formAboutMe')[0]),
    
        $.ajax({
            url: updateImage_path,
            type: "POST",
            data : new FormData($('#formAboutMe')[0]),
            dataType: "json",
            processData: false,
            contentType: false,
    
            success: function (res) {
    
                if (res.status === 'success') {
    
                    // ✅ Success message
                    $("#successMsg").html(res.message).fadeIn();
    
                    // ✅ Profile image update without reload
                    if (res.image) {
                        $("#profileImage").attr(
                            "src",
                            "/img/images/tutorImage/" + res.image + "?t=" + new Date().getTime()
                        );
                    }
    
                } else {
    
                    // ❌ Error message
                    $("#errorMsg").html(res.message).fadeIn();
                    $("#labelTutorImage").addClass("errorInput");
                }
            },
    
            error: function () {
                $("#errorMsg").html("Something went wrong. Please try again.").fadeIn();
            }
        });
    });*/
    
    
    /*$("#tutorImage").on("change", function (e) {

    e.preventDefault();

    if (!this.files || !this.files[0]) return;

    var updateImage_path = window.location.origin + "/tutors/updateImage";
    if (window.location.host === "localhost") {
        updateImage_path = window.location.origin + "/hw/tutors/updateImage";
    }

    $.ajax({
        url: updateImage_path,
        type: "POST",
        data: new FormData($('#formAboutMe')[0]),
        dataType: "json",
        processData: false,
        contentType: false,

        success: function (res) {

            if (res.status === 'success') {

                // ✅ Success message
                $(".errorspan").html(
                    '<span style="color:green">' + res.message + '</span>'
                );

                // ✅ Update image src
                $("img").attr("src", res.image + '?t=' + new Date().getTime());

                // ✅ Update label text
                $("#labelTutorImage").html(file.name);

            } else {
                $(".errorspan").html(
                    '<span style="color:red">' + res.message + '</span>'
                );
            }
        },

        error: function () {
            $(".errorspan").html(
                '<span style="color:red">Something went wrong</span>'
            );
        }
    });
});*/


      /*$("#tutorResume").change(function() {
        $("#labelTutorResume").removeClass("errorInput");
        filename = this.files[0].name
        $("#labelTutorResume").html(filename);

      });*/
      
    $("#tutorImage").change(function() {
        //$("#labeltutorImage").removeClass("errorInput");
        filename = this.files[0].name;
        $("#labelTutorImage").html(filename);
    });
    
    $("#instituteImage").change(function() {
        //$("#labelinstituteImage").removeClass("errorInput");
        filename = this.files[0].name;
        $("#labelinstituteImage").html(filename);
    });
    
    $("#instituteAward").change(function() {
        //$("#labelinstituteAward").removeClass("errorInput");
        filename = this.files[0].name;
        $("#labelinstituteAward").html(filename);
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


});

function showChargesPerHour(){
    $(".chargesPerWord").hide();
    $(".chargesPerHour").show();
}

function showChargesPerWord(){
    $(".chargesPerHour").hide();
    $(".chargesPerWord").show();
}


////////////////////////////////////////////////////////////
function unmappedInstitute(obj,instituteMappingId){ 
    if(confirm("Are you sure to delete this institute ? ")){
$.ajax({url: "https://www.homeworkguru.com/admin/users/unmappedInstitute/"+instituteMappingId, success: function(result){ 
    $(obj).closest('tr').remove();
          }});
        }
}

 $("#country").change(function(){
        var countryId = $(this).val();
      //  alert(countryId);
        $.ajax({url: "getInstitute/"+countryId, success: function(result){ 
            $('#subjectMap').html(result);
          }});
    });
function unmappedCity(obj,cityMappingId){ 
    if(confirm("Are you sure to delete this city ? ")){
$.ajax({url: "https://www.homeworkguru.com/admin/users/unmappedCity/"+cityMappingId, success: function(result){ 
    $(obj).closest('tr').remove();
          }});
        }
}

function unmappedCityProvince(obj,cityMappingId){ 
    if(confirm("Are you sure to delete this city province ? ")){
$.ajax({url: "https://www.homeworkguru.com/admin/users/unmappedCityProvince/"+cityMappingId, success: function(result){ 
    $(obj).closest('tr').remove();
          }});
        }
}

function unmappedSubCategory(obj,serviceId){ 
    if(confirm("Are you sure to delete this sub category ? ")){
        $.ajax({url: "unmappedSubCategory/"+serviceId, success: function(result){ 
         $(obj).closest('tr').remove();
          }});
    }
}

function unmappedServices(obj,serviceId){ 
    if(confirm("Are you sure to delete this service ? ")){
$.ajax({url: "unmappedServices/"+serviceId, success: function(result){ 
    $(obj).closest('tr').remove();
          }});
        }
}

function unmappedKeywords(obj,keywordId){ 
    if(confirm("Are you sure to delete this keyword ? ")){
$.ajax({url: "unmappedKeywords/"+keywordId, success: function(result){ 
    $(obj).closest('tr').remove();
          }});
        }
}

 $(".subjectnew").change(function(){
        var subject = $(this).val();
       // alert(countryId);
        $.ajax({url: "getQuestion/"+subject, success: function(result){ 
            $('#questionsMap').html(result);
          }});
    });
    
function unmappedQuestion(obj,questionId){ 
    if(confirm("Are you sure to delete this Question ? ")){
$.ajax({url: "unmappedQuestion/"+questionId, success: function(result){ 
    $(obj).closest('tr').remove();
          }});
        }
}

function deleteBoard(obj,boardId){ 
    if(confirm("Are you sure to delete this board ? ")){
        $.ajax({url: "deleteBoard/"+boardId, success: function(result){ 
            $(obj).closest('tr').remove();
        }});
    }
}




/////////////////////////////////////////////////////////////