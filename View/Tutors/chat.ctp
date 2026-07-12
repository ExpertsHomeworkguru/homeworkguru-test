<?php //$con = mysqli_connect("localhost", "root","", "homework"); 
   require_once APP . 'Vendor/connection.php';
   ?>
<div class="container-fluid">
   <div class="settings-back mb-3">
      <a href="<?php echo $this->Html->url('/Tutors/dashboard?type=#demo'); ?>">
      <i class="fas fa-long-arrow-alt-left"></i> <span>Back</span>
      </a>
   </div>
   <div class="row">
      <div class="col-sm-12 mb-4">
         <div class="chat-window">
            <?php 
               $id=$_REQUEST['id'];
               
               $result1 = mysqli_query($con, "SELECT schedules.*,tutors.name,tutors.tutorImage,users.fname,users.photo  FROM schedules inner join tutors on tutors.id=schedules.tutor_id inner join users on users.id=schedules.user_id  where schedules.id=$id");
               				
               					 $row1 = mysqli_fetch_array($result1);
               
               			 ?>
            <div class="chat-cont-left">
               <form class="chat-search d-flex align-items-center">
                  <div class="avatar avatar-online me-3">
                     <?php $tutorImage=$row1['tutorImage'];
                        if($tutorImage){
                          
                           echo $this->Html->image('images/tutorImage/'.$tutorImage, array('alt'=>'User Image' ,'class'=>'avatar-img rounded-circle')); 
                        } else{           
                        ?>
                     <img src="<?php echo $this->Html->url('/'); ?>assets/img/user/sample.png" alt="User Image" class="avatar-img rounded-circle">
                     <?php } ?>
                  </div>
                  <div class="input-group">
                     <div class="input-group-prepend">
                        <?php echo $row1['name']; ?>
                     </div>
                  </div>
               </form>
               <div class="chat-header">
                  <span>Chats</span>
               </div>
               <?php $result2 = mysqli_query($con, "SELECT count(id) as count FROM demo_chats where demo_id=$id and status=0 and reply_type='student'"); $result3 = mysqli_query($con, "SELECT * FROM demo_chats where demo_id=$id and reply_type='student' order by id desc limit 1");
                  $row2 = mysqli_fetch_array($result2);
                  $row3 = mysqli_fetch_array($result3);
                  $reply_from=$row3['reply_to'];
                  $reply_to=$row3['reply_from'];
                  
                  ?>
               <div class="chat-users-list">
                  <div class="chat-scroll">
                     <a href="" class="media d-flex">
                        <div class="media-img-wrap flex-shrink-0">
                           <div class="avatar avatar-away"> 
                              <?php $userImage=$row1['photo'];
                                 if($userImage){
                                   
                                    echo $this->Html->image('userphoto/'.$userImage, array('alt'=>'User Image' ,'class'=>'avatar-img rounded-circle')); 
                                 } else{           
                                 ?>
                              <img src="<?php echo $this->Html->url('/'); ?>assets/img/user/sample.png" alt="User Image" class="avatar-img rounded-circle">
                              <?php } ?>
                           </div>
                        </div>
                        <div class="media-body flex-grow-1">
                           <div>
                              <div class="user-name"><?php echo $row1['fname']; ?></div>
                              <div class="user-last-chat">
                                 <?php echo $row3['reply']; ?>
                              </div>
                           </div>
                           <div>
                              <div class="last-chat-time block"><?php echo $this->Time->niceShort($row3['reply_date']); ?></div>
                              <div class="badge badge-success badge-pill fill-blue rounded-pill"><?php echo $row2['count']; ?></div>
                           </div>
                        </div>
                     </a>
                  </div>
               </div>
            </div>
            <div class="chat-cont-right" id="new">
               <div class="chat-header">
                  <a id="back_user_list" href="javascript:void(0)" class="back-user-list">
                  <i class="material-icons">chevron_left</i>
                  </a>
                  <div class="media d-flex">
                     <div class="media-img-wrap flex-shrink-0">
                        <div class="avatar avatar-online">
                           <?php $userImage=$row1['photo'];
                              if($userImage){
                                
                                 echo $this->Html->image('userphoto/'.$userImage, array('alt'=>'User Image' ,'class'=>'avatar-img rounded-circle')); 
                              } else{           
                              ?>
                           <img src="<?php echo $this->Html->url('/'); ?>assets/img/user/sample.png" alt="User Image" class="avatar-img rounded-circle">
                           <?php } ?>
                        </div>
                     </div>
                     <div class="media-body flex-grow-1">
                        <div class="user-name"><?php echo $row1['fname']; ?></div>
                     </div>
                  </div>
                  <div class="chat-options">
                     <!--<a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#voice_call">
                        <i class="material-icons">local_phone</i>
                        </a>
                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#video_call">
                        <i class="material-icons">videocam</i>
                        </a>-->
                     <a href="javascript:void(0)">
                     <i class="material-icons">more_vert</i>
                     </a>
                  </div>
               </div>
               <div class="chat-body" id="mynew">
                  <div class="chat-scroll" id="chating">
                     <?php $result4 = mysqli_query($con, "SELECT *  FROM demo_chats where demo_id=$id order by id asc");
                        while($row4 = mysqli_fetch_assoc($result4)) { 
                        						 ?>
                     <ul class="list-unstyled">
                        <?php if($row4['reply_type']=='teacher') { ?>
                        <li class="media sent">
                           <div class="media-body">
                              <div class="msg-box">
                                 <div>
                                    <p><?php echo $row4['reply']; ?></p>
                                    <ul class="chat-msg-info">
                                       <li>
                                          <div class="chat-time">
                                             <span><?php echo $this->Time->niceShort($row4['reply_date']); ?></span>
                                          </div>
                                       </li>
                                    </ul>
                                 </div>
                              </div>
                           </div>
                        </li>
                        <?php } else{?>
                        <li class="media received d-flex">
                           <div class="avatar flex-shrink-0">
                              <?php $userImage=$row1['photo'];
                                 if($userImage){
                                   
                                    echo $this->Html->image('userphoto/'.$userImage, array('alt'=>'User Image' ,'class'=>'avatar-img rounded-circle')); 
                                 } else{           
                                 ?>
                              <img src="<?php echo $this->Html->url('/'); ?>assets/img/user/sample.png" alt="User Image" class="avatar-img rounded-circle">
                              <?php } ?>
                           </div>
                           <div class="media-body flex-grow-1">
                              <div class="msg-box">
                                 <div>
                                    <p><?php echo $row4['reply']; ?></p>
                                    <ul class="chat-msg-info">
                                       <li>
                                          <div class="chat-time">
                                             <span><?php echo $this->Time->niceShort($row4['reply_date']); ?></span>
                                          </div>
                                       </li>
                                    </ul>
                                 </div>
                              </div>
                           </div>
                        </li>
                        <?php } ?>
                     </ul>
                     <?php } ?>
                  </div>
               </div>
               <div class="chat-footer">
                  <div class="input-group">
                     <div class="btn-file btn">
                        <!--<i class="fa fa-paperclip"></i>-->
                        <?php      echo $this->form->create('Tutor', array('action' => 'addChat','autocomplete'=>'off'));?>
                     </div>
                     <input type="hidden" name="data[Tutor][demo_id]" value="<?php echo $id; ?>">
                     <input type="hidden" name="data[Tutor][reply_from]" value="<?php echo $reply_from; ?>">
                     <input type="hidden" name="data[Tutor][reply_to]" value="<?php echo $reply_to; ?>">
                     <input type="text" class="input-msg-send form-control" placeholder="Type something" name="data[Tutor][msg]">
                     <?php   echo $this->form->submit('Send',array('class'=>'btn msg-send-btn'));?>
                     <?php   echo $this->form->end();?>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <script>
      $(document).ready(function(){
         
        	setInterval(function(){
      	    $("#mynew").load(location.href+" #mynew>*",function scroll() {
         const element = document.getElementById('chating');
         element.scrollTop = element.scrollHeight;	  
      		  
      }); 
          }, 20000);
        
      });
         // location.reload();
      	//	$("#test").load('<?php echo $this->Html->url('/Users/chat?id='.$id); ?> #new')
   </script>
</div>