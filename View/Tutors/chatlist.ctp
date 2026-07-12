<?php $con = mysqli_connect("localhost","homewzzm_testfordb","yWK%8Dtgf=ov", "homewzzm_testDBS"); ?>
<style>
* { box-sizing: border-box}
body{
  font-family: 'Asap', sans-serif;
}
.phoneswrapper{
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: center;
  padding: 20px;
}

.phone_head {
    display: flex;
    flex-direction: row;
    justify-content: space-between; 
     align-items: center;
    height: 45px;
}
.phone_head .title{
  font-size: 24px;
  font-weight: 500;
  color: #34394F;
}
.icon_bubble.msg {
    width: 30px;
    height: 30px;
    background: linear-gradient( 90deg, #d13eea, #53d9ea);
    border-radius: 50%;
}

.divider {
    height: 1px;
    width: 111%;
    background: linear-gradient( 90deg, #d13eea, #53d9ea);
    margin-bottom: 12px;
}
.grad_pb{ background: linear-gradient( 90deg, #d13eea, #53d9ea);
  color: white; 
  }
img.chat_avatar {
    width: 45px;
  height: 45px;
    border-radius: 7px;
  margin-right: 8px;
}
img.chat_avatar {
    width: 45px;
   box-shadow: 1px 6px 18px rgba(31, 37, 72, 0.45);
    border-radius: 7px;
}

.chat {
    display: flex;
    justify-content: space-between;
    padding: 15px 0px;
    border-bottom: 1px solid #d3d3d35e;
}

.contact_name {font-weight: 500;

  color: #34394F;
     font-size: 15px;
    margin-bottom: 2px;}

.contact_msg {
   
     font-size: 11px;
    color: #a5a5a5;
    font-weight: lighter;
}
.chat_info {width: 50%;}

.chat_date {
    font-size: 12px;
    color: #5a5a5a;
  margin-bottom: 2px;
}

.chat_new{
  padding: 2px 5px;
  font-size: 11px;
  border-radius: 2px;
}
.chat_status {
    width: 25%;
    display: flex;
    flex-direction: column;
    align-items: center; 
}


.footer_divider {
    height: 5px;
    width: 45%;
    border-radius: 10px;
  
     margin-top: 35px;
}
.new1{
    padding:8px;
    margin:5px;
}
</style>
<?php
$tutorProfile = $this->Session->read('User');
$t_id=$tutorProfile['Tutor']['id'];
$chat_type=$_REQUEST['chat_type'];
if($chat_type=='demo_chats'){
$chat_id='demo_id';
}
else if($chat_type=='editing_chats'){
    $chat_id='theses_id';
}else if($chat_type=='question_chats'){
    $chat_id='subject_id';
}else if($chat_type=='reqtutor_chats'){
    $chat_id='req_tutor_id';

}
		?>
 <div class="new1">
    <div class="phone_head">
      <div class="title"> My Chats </div>
      <div class="icon_bubble msg"> </div>
    </div>
    <div class="divider"> </div>
    <div class="phone_body">
<?php
$result = mysqli_query($con, "SELECT $chat_type.*,users.fname,users.photo FROM $chat_type inner join users on users.id=$chat_type.reply_from where $chat_type.reply_to=$t_id  and $chat_type.reply_type='student' group by $chat_type.$chat_id,$chat_type.reply_from"); 
     while ($roww = mysqli_fetch_array($result))  {
         
     ?>
       <div class="chat">
           <?php $userImage=$roww['photo'];
            if($userImage){
      echo $this->Html->image('userphoto/'.$userImage, array('alt'=>'User Image' ,'class'=>'chat_avatar'));  
            } else{           
            ?>
<img src="<?php echo $this->Html->url('/'); ?>assets/img/user/sample.png" alt="User Image" class="chat_avatar">
			<?php } ?>
         
         <div class="chat_info">
           <div class="contact_name"><?php echo $roww['fname']; ?></div>
           <div class="contact_msg">Are you planning to play anything tonight?  </div>
         </div>
         <div class="chat_status">
           <div class="chat_date">9:20 PM</div>
          <?php
          $chat_ids=$roww[$chat_id];
          $rs1 = mysqli_query($con, "SELECT count(id) as count FROM $chat_type where  $chat_type.reply_to=$t_id  and status=0 and reply_type='student' and $chat_id=$chat_ids"); 
								 $rw1 = mysqli_fetch_array($rs1);
								 if(!empty($rw1)){
								if($rw1['count']>0){
								$count1=$rw1['count'];
								echo            '<div class="chat_new grad_pb"> New '.$count1.'</div>';
								}
								 }
								 ?>
         </div>
      </div>
 <?php } ?>     
      <!--<div class="chat">
         <img class="chat_avatar" src="https://randomuser.me/api/portraits/men/11.jpg">
         <div class="chat_info">
           <div class="contact_name">Adriano Canofre </div>
           <div class="contact_msg">Dude can you help me with my motorcycle?</div>
         </div>
         <div class="chat_status">
           <div class="chat_date">8:12 PM</div>
           <div class="chat_new grad_pb"> New </div>
         </div>
      </div>
      
      <div class="chat">
         <img class="chat_avatar" src="https://randomuser.me/api/portraits/men/32.jpg">
         <div class="chat_info">
           <div class="contact_name">Patric Venturini </div>
           <div class="contact_msg">Are you planning to play anything tonight?  </div>
         </div>
         <div class="chat_status">
           <div class="chat_date">Yesterday</div>
           <div class="chat_new grad_pb"> New </div>
         </div>
      </div> 
      <div class="chat">
         <img class="chat_avatar" src="https://randomuser.me/api/portraits/men/11.jpg">
         <div class="chat_info">
           <div class="contact_name">Adriano Canofre </div>
           <div class="contact_msg">Dude can you help me with my motorcycle?</div>
         </div>
         <div class="chat_status">
           <div class="chat_date">Yesterday</div>
            
         </div>
      </div>
      
      <div class="chat">
         <img class="chat_avatar" src="https://randomuser.me/api/portraits/men/32.jpg">
         <div class="chat_info">
           <div class="contact_name">Patric Venturini </div>
           <div class="contact_msg">Are you planning to play anything tonight?  </div>
         </div>
         <div class="chat_status">
           <div class="chat_date">Yesterday</div>
            
         </div>
      </div>
      <div class="chat">
         <img class="chat_avatar" src="https://randomuser.me/api/portraits/men/11.jpg">
         <div class="chat_info">
           <div class="contact_name">Patric Venturini </div>
           <div class="contact_msg">Are you planning to play anything tonight?  </div>
         </div>
         <div class="chat_status">
           <div class="chat_date">Yesterday</div>
            
         </div>
      </div>
      
      <div class="chat">
         <img class="chat_avatar" src="https://randomuser.me/api/portraits/men/32.jpg">
         <div class="chat_info">
           <div class="contact_name">Patric Venturini </div>
           <div class="contact_msg">Are you planning to play anything tonight?  </div>
         </div>
         <div class="chat_status">
           <div class="chat_date">Yesterday</div>
            
         </div>
      </div>
        <div class="chat">
         <img class="chat_avatar" src="https://randomuser.me/api/portraits/men/32.jpg">
         <div class="chat_info">
           <div class="contact_name">Patric Venturini </div>
           <div class="contact_msg">Are you planning to play anything tonight?  </div>
         </div>
         <div class="chat_status">
           <div class="chat_date">Yesterday</div>
            
         </div>
      </div>
        <div class="chat">
         <img class="chat_avatar" src="https://randomuser.me/api/portraits/men/32.jpg">
         <div class="chat_info">
           <div class="contact_name">Patric Venturini </div>
           <div class="contact_msg">Are you planning to play anything tonight?  </div>
         </div>
         <div class="chat_status">
           <div class="chat_date">Yesterday</div>
            
         </div>
      </div>
        <div class="chat">
         <img class="chat_avatar" src="https://randomuser.me/api/portraits/men/32.jpg">
         <div class="chat_info">
           <div class="contact_name">Patric Venturini </div>
           <div class="contact_msg">Are you planning to play anything tonight?  </div>
         </div>
         <div class="chat_status">
           <div class="chat_date">Yesterday</div>
            
         </div>
      </div>
        <div class="chat">
         <img class="chat_avatar" src="https://randomuser.me/api/portraits/men/32.jpg">
         <div class="chat_info">
           <div class="contact_name">Patric Venturini </div>
           <div class="contact_msg">Are you planning to play anything tonight?  </div>
         </div>
         <div class="chat_status">
           <div class="chat_date">Yesterday</div>
            
         </div>
      </div>
    </div>--> <!-- phonebody -->
    
    <div class="phone_footer">
            <div class="divider"> </div>
    </div>
 </div>
  