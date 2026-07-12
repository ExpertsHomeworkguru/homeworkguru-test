<?php
   require_once APP . 'Vendor/connection.php';
   
   $thesis_id = $_REQUEST['id'];
   $student_id = $this->Session->read('Auth.User.id');
   ?>
<div class="container-fluid">
    <div class="settings-back mb-3">
      <a href="<?php echo $this->Html->url('/Users/mydashboard?type=#thesis'); ?>">
      <i class="fas fa-long-arrow-alt-left"></i> <span>Back</span>
      </a>
   </div>
   <div class="row">
      <div class="col-sm-12">
         <div class="chat-window">
            <!-- ================= LEFT PANEL (Tutor List) ================= -->
            <div class="chat-cont-left">
               <form class="chat-search d-flex align-items-center">
                  <div class="avatar avatar-online me-3">
                     <?php 
                        $id=$_REQUEST['id'];
                        $tutor_id=$_REQUEST['tid'];
                        $result1 = mysqli_query($con, "SELECT theses.*,users.fname,users.photo,users.id as student_id  FROM theses inner join users on users.id=theses.user_id  where theses.id=$id");
                        $row1 = mysqli_fetch_array($result1);
                        //echo "<pre>";print_r($row1['student_id']);die;
                        $userImage=$row1['photo'];
                        if($userImage){
                          
                           echo $this->Html->image('userphoto/'.$userImage, array('alt'=>'User Image' ,'class'=>'avatar-img rounded-circle')); 
                        } else{           
                        ?>
                                <img src="<?php echo $this->Html->url('/'); ?>assets/img/user/sample.png" alt="User Image" class="avatar-img rounded-circle">
                     <?php } ?>
                  </div>
                  <div class="input-group">
                     <div class="input-group-prepend">
                        <?php echo $row1['fname']; ?>
                     </div>
                  </div>
               </form>
               <div class="chat-header">
                  <span>Chats</span>
               </div>
               <div class="chat-users-list">
                  <div class="chat-scroll">
                     <?php
                        $tutorList = mysqli_query($con,"
                            SELECT 
                                t.id AS tutor_id,
                                t.name,
                                t.tutorImage,
                                ec.reply AS last_msg,
                                ec.reply_date,
                                (
                                    SELECT COUNT(*) 
                                    FROM editing_chats ec2 
                                    WHERE ec2.reply_from = t.id 
                                      AND ec2.theses_id = $id
                                      AND ec2.status = 0 
                                      AND ec2.reply_type = 'teacher'
                                ) AS unread
                            FROM tutors t
                            JOIN editing_chats ec 
                                ON ec.reply_from = t.id
                            JOIN (
                                SELECT reply_from, MAX(id) AS last_chat_id
                                FROM editing_chats
                                WHERE theses_id = $id
                                GROUP BY reply_from
                            ) last_chat 
                                ON last_chat.last_chat_id = ec.id
                            WHERE ec.theses_id = $id
                            ORDER BY ec.reply_date DESC
                        ");
                        
                        $firstTutor = null;
                        
                        while($row = mysqli_fetch_assoc($tutorList)){
                           if(!$firstTutor){ $firstTutor = $row['tutor_id']; }
                        ?>
                     <a href="javascript:void(0)"
                        class="media d-flex open-chat"
                        data-tutor-id="<?= $row['tutor_id']; ?>">
                        <div class="media-img-wrap flex-shrink-0">
                           <div class="avatar avatar-away">
                              <?php if($row['tutorImage']){
                                    echo $this->Html->image('images/tutorImage/'.$row['tutorImage'], array('alt'=>'User Image' ,'class'=>'avatar-img rounded-circle')); 
                              } else { ?>
                                    <img src="<?= $this->Html->url('/assets/img/user/sample.png'); ?>" class="avatar-img rounded-circle">
                              <?php } ?>
                           </div>
                        </div>
                        <div class="media-body flex-grow-1">
                            <div>
                                <div class="user-name"><?= h($row['name']); ?></div>
                                <div class="user-last-chat"><?= h($row['last_msg']); ?></div>
                            </div>
                        </div>
                        <div class="text-end">
                            <div>
                                <div class="last-chat-time block"><?= $this->Time->niceShort($row['reply_date']); ?></div>
                               <?php //if($row['unread'] > 0){ ?>
                               <div class="badge badge-success badge-pill fill-blue rounded-pill"><?= $row['unread']; ?></div>
                               <?php //} ?>
                            </div>
                           
                        </div>
                     </a>
                     <?php } ?>
                  </div>
               </div>
            </div>
            <!-- ================= RIGHT PANEL (Chat Box) ================= -->
            <div class="chat-cont-right">
               <div class="chat-header">
                  <div class="media d-flex">
                     <div class="media-img-wrap flex-shrink-0">
                        <div class="avatar avatar-online">
                           <img src="/assets/img/user/sample.png" alt="User Image" class="avatar-img rounded-circle" id = "chatTutorImage">
                        </div>
                     </div>
                     <div class="media-body flex-grow-1">
                        <div class="user-name" id="chatTutorName"></div>
                     </div>
                  </div>
               </div>
               <div class="chat-body">
                  <div class="chat-scroll" id="chating"></div>
               </div>
               <div class="chat-footer">
                  <form id="sendForm">
                     <input type="hidden" id="chat_id" value="<?= $thesis_id; ?>" name="data[User][theses_id]">
                     <input type="hidden" name="data[User][reply_from]" value="<?php echo $row1['student_id'] ?>">
                     <input type="hidden" id="current_tutor" name="data[User][reply_to]">
                     <div class="input-group">
                        <input type="text" id="msg" class="form-control" placeholder="Type something" name="data[User][msg]">
                        <button type="submit" class="btn btn-primary">Send</button>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- ================= JAVASCRIPT ================= -->
<script>
   function scrollBottom(){
      let el = document.getElementById('chating');
      el.scrollTop = el.scrollHeight;
   }
   
   function loadChat(tutorId){
      $('#current_tutor').val(tutorId);
   
      $.ajax({
         url: "<?= $this->Html->url('/Users/fetchChat'); ?>",
         type: "POST",
         data: {
            thesis_id: $('#chat_id').val(),
            tutor_id: tutorId
         },
         success: function(res){
            let data = JSON.parse(res);
            let html = '';
            
            $('#chatTutorName').text(data.tutor.name);
            $('#chatTutorImage').attr('src', '/img/images/tutorImage/' + data.tutor.image);
            
            
            data.chats.forEach(row => {
               if(row.reply_type === 'student'){
                  html += `
                  <div class="list-unstyled">
                      <div class="media sent">
                         <div class="media-body">
                            <div class="msg-box">
                                <div>
                                    <p>${row.reply}</p>
                                    <ul class="chat-msg-info">
                                       <li>
                                          <div class="chat-time">
                                             <span>${niceShort(row.reply_date)}</span>
                                          </div>
                                       </li>
                                    </ul>
                                </div>
                            </div>
                         </div>
                     </div>
                  </div>`;
               } else {
                  html += `
                  <div class="list-unstyled">
                      <div class="media received d-flex">
                         <div class="media-body flex-grow-1">
                            <div class="msg-box">
                                <div>
                                    <p>${row.reply}</p>
                                    <ul class="chat-msg-info">
                                       <li>
                                          <div class="chat-time">
                                             <span>${niceShort(row.reply_date)}</span>
                                          </div>
                                       </li>
                                    </ul>
                                </div>
                            </div>
                         </div>
                      </div>
                  </div>`;
               }
            });
            
            $('#chating').html(html);
            scrollBottom();
         }
      });
   }
   
   $(document).ready(function(){
   
      // Default latest tutor open
      let firstTutor = "<?= $firstTutor; ?>";

      if(firstTutor){
         loadChat(firstTutor);
      }
   
      // Click tutor
      $('.open-chat').on('click', function(){
         let tutorId = $(this).data('tutor-id');
         loadChat(tutorId);
      });
   
      // Send message
      $('#sendForm').on('submit', function(e){
         e.preventDefault();

         $.ajax({
            url: "<?= $this->Html->url('/Users/addEChat'); ?>",
            method: "POST",
            data: $('#sendForm').serialize(), 
            dataType: 'html',
            success: function (res) {
                console.log('success', res);
                $('#msg').val('');
                loadChat($('#current_tutor').val());
            },
            error: function (xhr) {
                console.log('error', xhr.responseText);
            }
        });
      });
      
      
   
      // Auto fetch every 3 sec
      setInterval(function(){
         let tutorId = $('#current_tutor').val();
         if(tutorId){
            loadChat(tutorId);
         }
      }, 3000);
   
   });
   
   function niceShort(dateStr) {

        if (!dateStr) return '';
    
        const now = new Date();
        const date = new Date(dateStr.replace(' ', 'T')); // MySQL → JS
        const diff = now - date; // difference in ms
    
        const oneDay = 24 * 60 * 60 * 1000;
    
        const optionsTime = { hour: '2-digit', minute: '2-digit' };
        const optionsFull = { day: '2-digit', month: 'short', year: 'numeric', ...optionsTime };
    
        const diffDays = Math.floor(diff / oneDay);
    
        // Today
        if (diffDays === 0 && now.getDate() === date.getDate()) {
            return 'Today, ' + date.toLocaleTimeString('en-US', optionsTime);
        }
    
        // Yesterday
        const yesterday = new Date(now);
        yesterday.setDate(now.getDate() - 1);
        if (
            diffDays <= 1 &&
            date.getDate() === yesterday.getDate() &&
            date.getMonth() === yesterday.getMonth() &&
            date.getFullYear() === yesterday.getFullYear()
        ) {
            return 'Yesterday, ' + date.toLocaleTimeString('en-US', optionsTime);
        }
    
        // Within last 7 days
        if (diffDays < 7) {
            const daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            return daysOfWeek[date.getDay()] + ', ' + date.toLocaleTimeString('en-US', optionsTime);
        }
    
        // Within this year
        if (date.getFullYear() === now.getFullYear()) {
            return date.toLocaleDateString('en-US', { day: '2-digit', month: 'short' }) + ', ' + date.toLocaleTimeString('en-US', optionsTime);
        }
    
        // Older years
        return date.toLocaleDateString('en-US', optionsFull);
    }

</script>