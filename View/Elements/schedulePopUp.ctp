<div class="popup"  >
   <span class="popuptext" id="myPopup">
      <div>
 
      <?php echo $this->Html->image("close.png", array('class'=>'close fr','alt' => 'close','onclick'=>"closeSchedule()")); ?>
  
      <div class="popupConfirm" id="popupConfirm" >We will get back to you shortly !!
      <input type="button" class="btn_pop" id="afterConfirm" value="Ok" />
      </div>
          <form id="formSchedule" >
         <div class="fl w100p" >
         <div class="popupSchedule">Schedule a class</div>
         
            <input name ="tutiondate" placeholder="Select a Date" type="text" id="datepicker" class="fr input_pop" />
            <input name ="tutorId"   id ="tutorId"   type="hidden"  />
            <input name ="startTime" id ="startTime"   type="hidden"  />
            <input name ="endTime"   id ="endTime"   type="hidden"  />
         </div>
         <div>
            <select class="select_pop fl" name="startTimeHour" id="startTimeHour" >
               <option value="" >Hours</option>
               <?php foreach($hourArray as $hkey=>$hvalue){ ?>
               <option value=<?php echo $hkey; ?>><?php echo $hvalue; ?></option>
               <?php } ?>
            </select>
            <select class="select_pop fl" name="startTimeMin" id="startTimeMin" >
               <option value="" >Minutes</option>
               <?php foreach($minArray as $mkey=>$mvalue){ ?>
               <option value=<?php echo $mkey; ?>><?php echo $mvalue; ?></option>
               <?php } ?>
            </select>             
            <?php if(!$this->Session->read('email')){?>
         <input name ="usermobile" placeholder="Mobile Number" type="text" id="usermobile" class="fr input_pop" maxlength=12 />
         <input name ="useremail" placeholder="EMail" type="text" id="useremail" class="fr input_pop" />
         <?php } ?>
         </div>         
         <input  type="button" value="Schedule" class="btn_pop" id="submitSchedule" />
         <div class="errormessage w100p"></div>
      </div>
</form>
   </span>
</div>
<?php
 //echo "<pre>";print_r($tutors);
?>
  
<script type="text/javascript" > 
function closeSchedule(){
    $(".popup").hide();
}
function myFunction(id, startTime, endTime) {
    $("#popupConfirm").hide();
    $("#formSchedule").show();
    $(".popup").show();
    $("#tutorId").val(id);
    $("#startTime").val(startTime);
    $("#endTime").val(endTime);
    var popup = document.getElementById("myPopup");
    popup.classList.toggle("show");
}
$("#datepicker").datepicker({
    minDate: 1,
    dateFormat: 'yy-mm-dd'
});
$("#afterConfirm").click(function(){
    $("#popupConfirm").hide();
    $("#formSchedule").show();
    $(".popup").hide();
});
$("#submitSchedule").click(function() {      
    var tutorId = $("#tutorId").val();
    if ($("#datepicker").val() == "" || $("#startTimeHour").val() == "" || $("#startTimeMin").val() == "") {
        $(".errormessage").html("Please Enter All Details.");
        return false;
    }
    var regex = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;  
    var email = $("#useremail").val();
    if ($("#usermobile").val() == "" || email == "") {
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
                $("#formSchedule").hide();
                $("#popupConfirm").show();
            }            
        },
        error: function(result) {
            $(".popup").hide();
        }
    });
});
  </script>

