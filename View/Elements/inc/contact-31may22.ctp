<div class="headingline"  >
            <h3 class="heading-24 mb-0">Schedule a Demo</h3>
          </div>
          <form id="formSchedule" >
            <input name ="tutorId"   id ="tutorId" value="<?php echo $tutorId; ?>"      type="hidden"  />
            <input name ="startTime" id ="startTime"  value="<?php echo $startTime; ?>" type="hidden"  />
            <input name ="endTime"   id ="endTime"  value="<?php echo $endTime; ?>"     type="hidden"  />
            
            <!-- <div class="form-group">
              <input class="form-control" type="text" placeholder="Name">
              <i class="fal fa-user"></i> </div> -->

              <?php if(!$this->Session->read('email')){?>
            <div class="form-group">
              <input name ="username" id="username" class="form-control" type="text" maxlength=30 placeholder="Name">
              <i class="fal fa-user"></i> </div>
            <div class="form-group">
              <input name ="useremail" id="useremail" class="form-control" type="email" placeholder="Email">          
              <i class="fal fa-envelope"></i> </div>
            <div class="form-group">
              <input name ="usermobile" type="tel" pattern="^[0-9]{3,12}$"  id="usermobile" maxlength=12  class="form-control"   placeholder="Phone">
              <i class="fal fa-phone"></i> </div>
              <?php } ?>
              <div class="form-group">
              <input class="form-control" type="text" placeholder="Date" id="datepicker"  name ="tutiondate" >
              <i class="fal fa-calendar-alt"></i> </div>
            <div class="form-group">
            <select class="form-control customselect" name="startTimeHour" id="startTimeHour" >
               <option value="" >Hours</option>
               <?php foreach($hourArray as $hkey=>$hvalue){ ?>
               <option value=<?php echo $hkey; ?>><?php echo $hvalue; ?></option>
               <?php } ?>
            </select>
              <i class="far fa-clock"></i> </div>
              <div class="form-group"> 
            <select class="form-control customselect" name="startTimeMin" id="startTimeMin" >
               <option value="" >Minutes</option>
               <?php foreach($minArray as $mkey=>$mvalue){ ?>
               <option value=<?php echo $mkey; ?>><?php echo $mvalue; ?></option>
               <?php } ?>
            </select>
              <i class="far fa-clock"></i> </div>
            
            <!-- <div class="form-group">
              <textarea placeholder="Your message" class="form-control" rows="4"></textarea>
              <i class="ti-pencil"></i> </div> -->
              <div class="form-group">
            <div class="errormessage w100p"></div>
            </div>
              <div class="form-group">
              <input type="button" value="Contact us" class="btn btn-primary btn-block" id="submitSchedule" >
            </div>
            
            <div class="text-center"><small>No money charged in this step</small></div>
          </form>
<script>
    
</script>