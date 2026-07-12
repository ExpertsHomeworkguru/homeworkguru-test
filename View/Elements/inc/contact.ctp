<div class="headingline"  >
            <h3 class="heading-24 mb-0">Schedule a Demo</h3>
          </div>
          <!--<form id="formSchedule" >-->
		  				 <?php echo $this->Form->Create('Tutor', array('url'=>'schedule', 'type'=>'file')); ?>

            <input name ="tutorId"   id ="tutorId" value="<?php echo $tutorId; ?>"      type="hidden"  />
            <input name ="startTime" id ="startTime"  value="<?php echo $startTime; ?>" type="hidden"  />
            <input name ="endTime"   id ="endTime"  value="<?php echo $endTime; ?>"     type="hidden"  />
            <input name ="type"   id ="type"  value="<?php echo $type; ?>"     type="hidden"  />
            <input name ="topic"   id ="topic"  value="<?php echo $topic; ?>"     type="hidden"  />
            <input name ="grade_id"   id ="grade_id"  value="<?php echo $grade_id; ?>"     type="hidden"  />
            
            <!-- <div class="form-group">
              <input class="form-control" type="text" placeholder="Name">
              <i class="fal fa-user"></i> </div> -->

              <?php if(!$this->Session->read('email')){?>
         
              <?php } ?>
              <div class="form-group">
              <input class="form-control" type="text" placeholder="Date" id="datepicker"  name ="tutiondate" >
              <i class="fal fa-calendar-alt"></i> </div>
           <!-- <div class="form-group">
            <select class="form-control customselect" name="startTimeHour" id="startTimeHour" >
               <option value="" >Hours</option>
               <?php foreach($hourArray as $hkey=>$hvalue){ ?>
               <option value=<?php echo $hkey; ?>><?php echo $hvalue; ?></option>
               <?php } ?>
            </select>
              <i class="far fa-clock"></i> </div>-->
              <div class="form-group"> 
         <select class="form-control customselect" name="time" id="startTimeMin" >
             
                 <option value="" selected="selected">Time</option>
                  <option value="0 am">0 am</option>
                  <option value="1 am">1 am</option>
                  <option value="2 am">2 am</option>
                  <option value="3 am">3 am</option>
                  <option value="4 am">4 am</option>
                  <option value="5 am">5 am</option>
                  <option value="6 am">6 am</option>
                  <option value="7 am">7 am</option>
                  <option value="8 am">8 am</option>
                  <option value="9 am">9 am</option>
                  <option value="10 am">10 am</option>
                  <option value="11 am">11 am</option>
                  <option value="12 pm">12 pm</option>
                  <option value="1 pm">1 pm</option>
                  <option value="2 pm">2 pm</option>
                  <option value="3 pm">3 pm</option>
                  <option value="4 pm">4 pm</option>
                  <option value="5 pm">5 pm</option>
                  <option value="6 pm">6 pm</option>
                  <option value="7 pm">7 pm</option>
                  <option value="8 pm">8 pm</option>
                  <option value="9 pm">9 pm</option>
                  <option value="10 pm">10 pm</option>
                  <option value="11 pm">11 pm</option>
            </select>
			 
              <i class="far fa-clock"></i> </div>
             <div class="form-group">
              <textarea name ="message" id="message" class="form-control" type="textarea" placeholder="Message"></textarea>
             </div>
            <!-- <div class="form-group">
              <textarea placeholder="Your message" class="form-control" rows="4"></textarea>
              <i class="ti-pencil"></i> </div> -->
              <div class="form-group">
            <div class="errormessage w100p"></div>
            </div>
              <div class="form-group">
			
              <input type="submit" value="Schedule Now" class="btn btn-primary btn-block" >
            </div>
            
            <div class="text-center"><small>No money charged in this step</small></div>
          </form>
<script>
    
</script>