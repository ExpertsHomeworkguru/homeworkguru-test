// function myFunction(id, startTime, endTime) {
//     $("#tutorId").val(id);
//     $("#startTime").val(startTime);
//     $("#endTime").val(endTime);
//     $(".successmessage").removeClass("box-detail");
//     $(".successmessage").html("");
//     if($("#buyHourId").html() == "Buy Hours"){
//         $("#contactFormMain").show(1000);
//         //$("#contactFormMain").focus();
//         //$.scrollTo($('#contactFormMain'), 1000);
//         $('html, body').animate({
//             scrollTop: $("#contactFormMain").offset().top
//         }, 1000);
//         $("#buyHourId").html("Cancel");
        
//     }else{
//         $("#contactFormMain").hide(1000);
//         $("#buyHourId").html("Buy Hours")
//     }      
// }

$(function() {
    //$("#contactFormMain").hide(); 
    $(document).on('click', '#buyHourId', function () {        
          
        
    });
    $("#datepicker").datepicker({
        minDate: 1,
        dateFormat: 'yy-mm-dd'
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