<?php $con = mysqli_connect("localhost","homewzzm_testfordb","yWK%8Dtgf=ov", "homewzzm_testDBS"); ?>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.3/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.3/dist/sweetalert2.min.js"></script>

<?php $status = $this->Session->read('requesttutor_status');?>
<?php 
   $successmsg=$_GET['msg'];
   if(isset($successmsg)){
   if ($successmsg==1){ ?>
<script>
   Swal.fire({
                title: 'Thank You',
                text: 'Payment Successfull!',
                icon: 'success',
            }).then((result) => {
                                if (result.isConfirmed) {
                                  window.location.href = "<?= $this->Html->url('/tutors/dashboard#currentsub');?>";
                                }
                              });
</script>
<?php }else{?>
<script>
   Swal.fire({
                title: 'Sorry',
                text: 'Payment Failed!',
                icon: 'error',
            }).then((result) => {
                                if (result.isConfirmed) {
                                  window.location.href = "<?= $this->Html->url('/tutors/dashboard');?>";
                                }
                              });
</script>
<?php } }?>
<?php
   $successmsg=$_GET['msg'];
   if(isset($successmsg)){
   if ($successmsg=='success'){ ?>
<script>
   Swal.fire({
                title: 'Course',
                text: 'Course Updated!',
                icon: 'success',
            }).then((result) => {
                                if (result.isConfirmed) {
                                    
                                  window.location.href = "<?= $this->Html->url('/tutors/dashboard#tutorproducts');?>";
                                  
                                }
                              });
</script>
<?php } }?>
<?php 
   $successmsg=$_GET['msg'];
   if(isset($successmsg)){
   if ($successmsg=='delete'){ ?>
<script>
   Swal.fire({
                title: 'Course',
                text: 'Course Deleted!',
                icon: 'error',
            }).then((result) => {
                                if (result.isConfirmed) {
                                  window.location.href = "<?= $this->Html->url('/tutors/dashboard#tutorproducts');?>";
                                }
                              });
</script>
<?php }
   }
   ?>
<?php $successmsg=$_GET['msg'];
   if(isset($successmsg)){
   if ($successmsg=='5'){ ?>
<script>
   Swal.fire({
                title: 'Job',
                text: 'Job Applied!',
                icon: 'success',
            }).then((result) => {
                                if (result.isConfirmed) {
                                  window.location.href = "<?= $this->Html->url('/tutors/dashboard#applyJob');?>";
                                  
                                }
                              });
</script>
<?php } }?>
      <!-- <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
      <link rel="shortcut icon" type="image/x-icon" href="<?php echo $this->Html->url('/'); ?>assets/img/favicon.png">
      <link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/css/bootstrap.min.css">
      <link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/plugins/fontawesome/css/fontawesome.min.css">
      <link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/plugins/fontawesome/css/all.min.css">
      <link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/css/style.css"> -->
      <style>
         h1 {
            color:green;
         }
         
         .badge {
             position: relative;
             top: -20px;
             left: -25px;
             border: 1px solid black;
             border-radius: 50%;
         }
         button {
            margin:5px;
         }
         .fa-question-circle {
            color: red;
         }
         .select2-container {
    width: 100% !important;
}

.select2-container--default .select2-selection--single {
    height: 38px;
    border: 1px solid #ced4da;
    border-radius: 4px;
    background: #fff;
    transition: all .2s ease;
}

.select2-container--default .select2-selection--single:hover {
    border-color: #0d6efd;
}

.select2-container--default.select2-container--focus .select2-selection--single {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.15rem rgba(13,110,253,.20);
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 36px;
    padding-left: 15px;
    padding-right: 40px;
    color: #495057;
    font-size: 15px;
}

.select2-container--default .select2-selection--single .select2-selection__placeholder {
    color: #6c757d;
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 20px;
    right: 8px;
}

.select2-container--default .select2-selection--single .select2-selection__arrow b {
    margin-top: 6px;
}

.select2-container--default.select2-container--open .select2-selection--single {
    border-color: #0d6efd;
}

.select2-dropdown {
    border: 1px solid #ced4da;
    border-radius: 4px;
    overflow: hidden;
}

.select2-search--dropdown {
    padding: 10px;
}

.select2-search--dropdown .select2-search__field {
    height: 38px;
    border: 1px solid #ced4da;
    border-radius: 4px;
    padding: 8px 12px;
}

.select2-results__option {
    padding: 10px 15px;
    font-size: 15px;
}

.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background: #0d6efd;
    color: #fff;
}

.select2-container--default .select2-results__option[aria-selected=true] {
    background: #e9f3ff;
    color: #0d6efd;
}
         @media (max-width: 767.98px){
            .jobs-table-ui .pagination{display: flex;}
         }
      </style>
   </head>
   <body>
      <div class="main-wrapper">
         <div class="breadcrumb-bar">
            <div class="container-fluid">
               <div class="row align-items-center">
                  <div class="col-md-12 col-12">
                     <nav aria-label="breadcrumb" class="page-breadcrumb">
                     </nav>
                     <h2 class="breadcrumb-title">My Dashboard</h2>
                  </div>
               </div>
            </div>
         </div>
         <div class="content">
            <div class="container-fluid">
               <div class="row">
                  <div class="col-md-5 col-lg-4 col-xl-3 theiaStickySidebar">
                     <div class="profile-sidebar">
                        <div class="user-widget">
                           <div>
                              <div class="pro-avatar">
                                 <?php $tutorImage=$tutors['Tutor']['tutorImage'];
                                    if($tutorImage){
                                      
                                       echo $this->Html->image('images/tutorImage/'.$tutorImage, array('width' => '100px','height' => '100px','alt'=>'aswq','style'=>'border-radius:35px;')); 
                                    }            
                                    ?>
                              </div>
                           </div>
                           <div class="pro-detail-card">
                              <div class="rating">
                                 <a href="myAccount" class="btn btn-sm btn-success ">Edit Profile</a>
                                 <a href="profile/tutor-<?php echo $tutors['Tutor']['id']?>" class="btn btn-sm btn-primary" target="_blank">Public URL</a>
                                 <!--<i class="fas fa-star filled"></i>
                                    <i class="fas fa-star filled"></i>
                                    <i class="fas fa-star filled"></i>
                                    <i class="fas fa-star filled"></i>
                                    <i class="fas fa-star"></i>-->
                              </div>
                              <div class="user-info-cont">
                                 <h3 class="usr-name">
                                    <?php 
                                       if($tutors['Tutor']['status']==2) {
                                           echo $tutors['Tutor']['institute_name']. "<br> (".$tutors['Tutor']['name'].")";
                                       } else {
                                           echo $tutors['Tutor']['name'];
                                       }
                                       //echo ($tutors['Tutor']['status']==2) ? $tutors['Tutor']['institute_name'] : $tutors['Tutor']['name']; ?>
                                 </h3>
                                 <?php $tutor_verification =  $tutors['Tutor']['verification_token']; ?>
                                 <!-- code added to show email verify -->
                                 <div class="email" style="display: flex; align-items: center; justify-content: center;">
                                    <span class="email-address"><?php echo $tutors['Tutor']['email']; ?> &nbsp; </span>
                                    <?php if ($tutor_verification === 'verified'): ?>
                                    <span class="verification-icon" id="sendEmailToTutor"><i class="fas fa-check-circle" style="color: green;"></i></span>
                                    <?php else: ?>
                                    <span class="verification-icon" id="sendEmailToTutor"><i class="fas fa-exclamation-triangle" style="color: red;"></i></span>
                                    <?php endif; ?>
                                 </div>
                                 <!-- end -->

                                 <p class="mentor-type">
                                 <?php 
                                    $country=$tutors['Tutor']['country'];
                                    $state=$tutors['Tutor']['state'];
                                    $city=$tutors['Tutor']['city'];
                                    
                                    $result1 = mysqli_query($con, "SELECT country_name  FROM countries where country_id=$country");
                                    $result2 = mysqli_query($con, "SELECT city FROM cities where id=$state");
                                    $result3 = mysqli_query($con, "SELECT province FROM city_provinces where id=$city");
                                                   
                               $row1 = mysqli_fetch_array($result1);
                               $row2 = mysqli_fetch_array($result2);
                               $row3 = mysqli_fetch_array($result3);
                               echo $row3['province'].', '.$row2['city'].', '.$row1['country_name'];
                            ?>
                            </p>
                                 <p class="mentor-type"><?php echo $tutors['Institute']['institute']; ?></p>
                              </div>
                           </div>
                           <span id="group1">
                           <a href="#notify" class="btn btn-success">
                           <i class="fas fa-bell"></i>
                           </a>
                           <?php 
                              $tutorProfile = $this->Session->read('User');
                              $t_id=$tutorProfile['Tutor']['id'];
                                $rs1 = mysqli_query($con, "SELECT count(id) as count FROM demo_chats where reply_to=$t_id and status=0 and reply_type='student'"); 
                                $rw1 = mysqli_fetch_array($rs1);
                                if(!empty($rw1)){
                                    $count1=$rw1['count'];
                                }else {
                                    $count1=0;
                                }
                                
                                $rs2 = mysqli_query($con, "SELECT count(id) as count FROM editing_chats where reply_to=$t_id and status=0 and reply_type='student'"); 
                                $rw2 = mysqli_fetch_array($rs2);
                                if(!empty($rw2)){
                                    $count2=$rw2['count'];
                                }else {
                                    $count2=0;
                                }
                                
                                $rs3 = mysqli_query($con, "SELECT count(id) as count FROM question_chats where reply_to=$t_id and status=0 and reply_type='student'"); 
                                $rw3 = mysqli_fetch_array($rs3);
                                if(!empty($rw3)){
                                    $count3=$rw3['count'];
                                }else {
                                    $count3=0;
                                }
                                
                                $rs4 = mysqli_query($con, "SELECT count(id) as count FROM reqtutor_chats where reply_to=$t_id and status=0 and reply_type='student'"); 
                                $rw4 = mysqli_fetch_array($rs4);
                                if(!empty($rw4)){
                                    $count4=$rw4['count'];
                                }else {
                                    $count4=0;
                                }
                                 $count = $count1 + $count2 + $count3 + $count4;
                                 if($count>0){
                            ?>
                                    <span class="badge badge-light" style="color:red;font-size:15px;"><b><?php echo $count; ?></b></span>
                           <?php } ?>
                           </span>
                        </div>
                        <!--<div class="progress-bar-custom">
                           <h6>Complete your profiles ></h6>
                           <div class="pro-progress">
                           <div class="tooltip-toggle" tabindex="0"></div>
                           <div class="tooltip">80%</div>
                           </div>
                           </div>-->
                        </br>
                        <div class="custom-sidebar-nav">
                           <ul>
                              <li><a href="#currentsub"><i class="fas fa-wallet"></i>Current Subscription <span></span></a></li>
                              <?php $tutorProfile = $this->Session->read('User');
                                 $t_id=$tutorProfile['Tutor']['id'];
                                 $searchsubscription = mysqli_query($con, "SELECT *  FROM tutor_subscriptions where tutor_id=$t_id");
                                             $today = date('Y-m-d');
                                                    $subscription_record = mysqli_fetch_array($searchsubscription); 
                                                    if(!empty($subscription_record)){
                                                    
                                                if($today <= ($subscription_record['expiry_date'])){
                                                    
                                                    ?>
                              <li><a href="#tutorproducts"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Sell Courses and Services <span></span></a></li>
                              <li><a href="#applyJob"><i class="fas fa-eye"></i>Freelance Tutor Jobs <span></span></a></li>
                              <li><a href="#academicJobs"><i class="fas fa-eye"></i>Formal Academic Jobs <span></span></a></li>
                              <li><a href="#demo"><i class="fas fa-hourglass-start"></i> Tutoring Request <span></span></a></li>
                              <li><a href="#question"><i class="fas fa-eye"></i>Active Question <span></span></a></li>
                              <li><a href="<?php echo $this->Html->url('/qna'); ?>"><i class="fa fa-question-circle" aria-hidden="true"></i>Answer Question <span></span></a></li>
                              <li><a href="#editing"><i class="fas fa-eye"></i>Active Editing Requests <span></span></a></li>
                              <li><a href="#tutororders"><i class="fa fa-clipboard-list"  aria-hidden="true"></i>My Orders <span></span></a></li>
                              <!--<li><a href="#leads"><i class="fas fa-eye"></i>Active Leads <span></span></a></li>-->
                              <?php }else{?>
                              <li><a href="#tutorproducts"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Sell Courses and Services <span></span></a></li>
                              <li><a href="#applyJob"><i class="fas fa-eye"></i>Freelance Tutor Jobs <span></span></a></li>
                              <li><a href="#academicJobs"><i class="fas fa-eye"></i>Formal Academic Jobs <span></span></a></li>
                              <li><a href="#subs"><i class="fas fa-hourglass-start"></i> Tutoring Request <span></span></a></li>
                              <li><a href="#subs"><i class="fas fa-eye"></i>Active Question <span></span></a></li>
                              <li><a href="<?php echo $this->Html->url('/qna'); ?>"><i class="fa fa-question-circle" aria-hidden="true"></i>Answer Question <span></span></a></li>
                             <li><a href="#subs1"><i class="fas fa-eye"></i>Active Editing Requests <span></span></a></li>
                              <!--<li><a href="#subs1"><i class="fas fa-eye"></i>Active Leads <span></span></a></li>-->
                              <?php } }else { ?>
                              <li><a href="#tutorproducts"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Sell Courses and Services <span></span></a></li>
                              <li><a href="#applyJob"><i class="fas fa-eye"></i>Freelance Tutor Jobs <span></span></a></li>
                              <li><a href="#academicJobs"><i class="fas fa-eye"></i>Formal Academic Jobs <span></span></a></li>
                              <li><a href="#subs"><i class="fas fa-hourglass-start"></i> Tutoring Request <span></span></a></li>
                              <li><a href="#subs"><i class="fas fa-eye"></i>Active Question <span></span></a></li>
                              <li><a href="<?php echo $this->Html->url('/qna'); ?>"><i class="fa fa-question-circle" aria-hidden="true"></i>Answer Question <span></span></a></li>
                              <li><a href="#subs"><i class="fas fa-eye"></i>Active Editing Requests <span></span></a></li>
                              <!--<li><a href="#subs"><i class="fas fa-eye"></i>Active Leads <span></span></a></li>-->
                              <li><a href="#tutororders"><i class="fa fa-clipboard-list"  aria-hidden="true"></i>My Orders <span></span></a></li>

                              <?php
                                 } ?>
                              <li><a id="deleteTutorButton"><i class="fas fa-trash"></i>Delete Account <span></span></a></li>
                           </ul>
                        </div>
                        </br>
                        <ul class="share-buttons">
                           <li><a class="fb-share" href="https://www.facebook.com/myhomeworkguru"><i class="fab fa-facebook-f"></i> Share</a></li>
                           <li><a class="twitter-share" href="https://twitter.com/myhomeworkguru"><i class="fab fa-twitter"></i> Tweet</a></li>
                           <li><a class="gplus-share" href="https://www.linkedin.com/company/homeworkguru"><i class="fab fa-linkedin-in"></i> Share</a></li>
                        </ul>
                     </div>
                  </div>
                  <div class="col-md-7 col-lg-8 col-xl-9">
                     <!--<span style="color:red;font-size:14px;"><b> Thank you for your Job Application with Homework Guru. We are glad to know that you would like to work with us. We will soon be contacting you for further discussions.</b></span></br></br>-->
                     <div class="row">
                        <div class="col-md-12">
                           <!--<h4 class="mb-4"></h4>-->
                           <div class="card card-table">
                              <div class="card-body" id="notify" style="display:none">
                                 <div class="table-responsive">
                                    <table class="table table-hover table-center mb-0">
                                       <thead>
                                          <tr>
                                             <th>Chat Type</th>
                                             <th>Message Count</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <tr>
                                             <td>Tutor Request Chat</td>
                                             <td><span class="pending"><?=$count1;?></span></td>
                                          </tr>
                                          <tr>
                                             <td>Question Chat</td>
                                             <td><span class="pending"><?=$count3;?></span></td>
                                          </tr>
                                          <tr>
                                             <td>Editing Chat</td>
                                             <td><span class="pending"><?=$count2;?></span></td>
                                          </tr>
                                          <tr>
                                             <td>Job Chat</td>
                                             <td><span class="pending"><?=$count4;?></span></td>
                                          </tr>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                              <div class="card-body" id="demo" style="display:none">
                                 <div class="table-responsive">
                                    <?php  if(!empty($subscription_record)){ 
                                       if($today <= ($subscription_record['expiry_date'])){                     
                                       ?>
                                    <table class="table table-hover table-center mb-0">
                                       <thead>
                                          <tr>
                                             <th>STUDENT NAME</th>
                                             <th>COUNTRY</th>
                                             <th class="text-center">SUBJECT</th>
                                             <th class="text-center">GRADE</th>
                                             <th class="text-center">DATE OF DEMO</th>
                                             <th class="text-center">MESSAGE</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php $sno=1; foreach($schedules as $schedule) : ?> 
                                          <tr>
                                             <td>
                                                <h2 class="table-avatar">
                                                   <a href="profile.html"><?=$schedule['User']['fname']; ?><span></span></a>
                                                </h2>
                                             </td>
                                             <td><?php $country_id=$schedule['User']['country']; 
                                                $result3 = mysqli_query($con, "SELECT country_name  FROM countries where country_id=$country_id");
                                                                  
                                                                         $row3 = mysqli_fetch_array($result3);
                                                                        echo $row3['country_name'];
                                                
                                                ?></td>
                                             <td class="text-center"><?=$schedule['Schedule']['topic']; ?></td>
                                             <td class="text-center">
                                                <?php    $sched_id=$schedule['Schedule']['id'];
                                                   $grade_id=$schedule['Schedule']['grade_id'];
                                                   $result4 = mysqli_query($con, "SELECT * FROM grades where id=$grade_id");
                                                                  
                                                                   $row4 = mysqli_fetch_array($result4);
                                                                  echo  $row4['name'];
                                                                   ?>
                                             </td>
                                             <td class="text-center"><span class="pending"><?=date('d-m-Y',strtotime($schedule['Schedule']['tutiondate'])); ?></span></td>
                                             <td class="text-center"><?=$schedule['Schedule']['message']; ?></td>
                                             <td class="text-center"> <a href="<?php echo $this->Html->url('/Tutors/chat?id='.$sched_id); ?>" style="height:70px;width:90px;">
                                                <span id="group">
                                                <button type="button" class="btn btn-primary">
                                                <i class="fas fa-sms"></i>
                                                </button><?php 
                                                   $result2 = mysqli_query($con, "SELECT count(id) as count FROM demo_chats where demo_id=$sched_id and status=0 and reply_type='student'"); 
                                                             $row2 = mysqli_fetch_array($result2);
                                                            $count=$row2['count'];
                                                         if($count>0){
                                                            ?>
                                                <span class="badge badge-light" style="color:red;font-size:15px;"><b><?php echo $count; ?></b></span>
                                                <?php    } ?>
                                                </span></a>
                                             </td>
                                          </tr>
                                          <?php  $sno++; endforeach; ?>
                                          <?php unset($schedule); ?>
                                          <?php if($sno==1) { ?>
                                          <tr>
                                             <td class="center" colspan="6">No List Found</td>
                                          </tr>
                                          <?php } ?>   
                                       </tbody>
                                    </table>
                                    <?php } } ?>
                                 </div>
                              </div>
                              <div class="card-body" id="question" style="display:none">
                                 <div class="table-responsive">
                                    <?php  if(!empty($subscription_record)){ 
                                       if($today <= ($subscription_record['expiry_date'])){                     
                                       ?>
                                    <table class="table table-hover table-center mb-0">
                                       <thead>
                                          <tr>
                                             <th>STUDENT NAME</th>
                                             <th>TOPIC</th>
                                             <th class="text-center">GRADE</th>
                                             <th class="text-center">DATE</th>
                                             <th class="text-center">TIME</th>
                                             <th class="text-center">FILE</th>
                                             <th class="text-center">Chat With Student</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php $sno=1; foreach($questions as $question) : ?> 
                                          <tr>
                                             <td>
                                                <h2 class="table-avatar">
                                                   <a href="profile.html"><?php $user_id=$question['subjects']['user_id'];
                                                      $result6 = mysqli_query($con, "SELECT * FROM users where id=$user_id");
                                                                     
                                                                      $row6 = mysqli_fetch_array($result6);?><?=$row6['fname']; ?><span></span></a>
                                                </h2>
                                             </td>
                                             <td class="text-center"><?=$question['subjects']['topics']; ?></td>
                                             <td class="text-center">
                                                <?php 
                                                   $grade_id=$question['subjects']['grade'];
                                                   $result4 = mysqli_query($con, "SELECT * FROM grades where id=$grade_id");
                                                                  
                                                                   $row4 = mysqli_fetch_array($result4);
                                                                  echo  $row4['name'];
                                                                   ?>
                                             </td>
                                             <td class="text-center"><span class="pending"><?=date('d-m-Y',strtotime($question['subjects']['date'])); ?></span></td>
                                             <td class="text-center"><?=$question['subjects']['newtime']; ?></td>
                                             <td class="text-center"><?php $fileName   =explode("#",$question['subjects']['file']);  for($j=0;$j<count($fileName);$j++){?>
                                                <b><?php if($fileName[$j] ==''){echo "NA";}else{ echo $this->html->link('Download Assignment','/users/downloadAssignment/'.$question['subjects']['id'].'/'.$fileName[$j],array('title'=>'Download Assignment ('.$fileName[$j].')')).'</br>';}?></b>
                                                <?php }?>
                                             </td>
                                             <td>
                                                <?php $subject_id =$question['subjects']['id']; ?>
                                                <a href="<?php echo $this->Html->url('/Tutors/qchat?id='.$subject_id); ?>" style="height:70px;width:90px;">
                                                <button type="button" class="btn btn-primary">
                                                <i class="fas fa-sms"></i>
                                                </button></a>
                                                <?php 
                                                   $r2 = mysqli_query($con, "SELECT count(id) as count FROM question_chats where reply_to=$t_id and status=0 and reply_type='student' and subject_id=$subject_id"); 
                                                             $rr2 = mysqli_fetch_array($r2);
                                                            $count22=$rr2['count'];
                                                         if($count22>0){
                                                            ?>
                                                <span class="badge badge-light" style="color:red;font-size:15px;"><b><?php echo $count22; ?></b></span>
                                                <?php    } ?>
                                             </td>
                                          </tr>
                                          <?php  $sno++; endforeach; ?>
                                          <?php unset($question); ?>
                                          <?php if($sno==1) { ?>
                                          <tr>
                                             <td class="center" colspan="6">No List Found</td>
                                          </tr>
                                          <?php } ?>   
                                       </tbody>
                                    </table>
                                    <?php  } } ?>
                                 </div>
                              </div>
                              <div class="card-body" id="editing" style="display:none">
                                 <div class="table-responsive">
                                    <?php  if(!empty($subscription_record)){ 
                                       if($today <= ($subscription_record['expiry_date'])){                     
                                       ?>
                                    <table class="table table-hover table-center mb-0">
                                       <thead>
                                          <tr>
                                             <th>STUDENT NAME</th>
                                             <th>TOPIC</th>
                                             <th class="text-center">GRADE</th>
                                             <th class="text-center">DATE</th>
                                             <th class="text-center">TIME</th>
                                             <th class="text-center">FILE</th>
                                             <th class="text-center">Chat With Student</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php $sno=1; foreach($thesess as $theses) : ?> 
                                          <tr>
                                             <td>
                                                <h2 class="table-avatar">
                                                   <a href="profile.html"><?php $user_id=$theses['theses']['user_id'];
                                                      $result6 = mysqli_query($con, "SELECT * FROM users where id=$user_id");
                                                                     
                                                                      $row6 = mysqli_fetch_array($result6);?><?=$row6['fname']; ?><span></span></a>
                                                </h2>
                                             </td>
                                             <td class="text-center"><?=$theses['theses']['topics']; ?></td>
                                             <td class="text-center">
                                                <?php 
                                                   $grade_id=$theses['theses']['grade'];
                                                   $result4 = mysqli_query($con, "SELECT * FROM grades where id=$grade_id");
                                                                  
                                                                   $row4 = mysqli_fetch_array($result4);
                                                                  echo  $row4['name'];
                                                                   ?>
                                             </td>
                                             <td class="text-center"><span class="pending"><?=date('d-m-Y',strtotime($theses['theses']['date'])); ?></span></td>
                                             <td class="text-center"><?=$theses['theses']['time']; ?></td>
                                             <td class="text-center"><?php $fileName   =explode("#",$theses['theses']['file']);   for($j=0;$j<count($fileName);$j++){?>
                                                <b><?php if($fileName[$j] ==''){echo "NA";}else{ echo $this->html->link('Download Assignment','/users/downloadAssignment/'.$theses['theses']['id'].'/'.$fileName[$j],array('title'=>'Download Assignment ('.$fileName[$j].')')).'</br>';}?></b>
                                                <?php }?>
                                             </td>
                                             <td>
                                                <?php $theses_id =$theses['theses']['id']; ?>
                                                <a href="<?php echo $this->Html->url('/Tutors/echat?id='.$theses_id); ?>" style="height:70px;width:90px;">
                                                <button type="button" class="btn btn-primary">
                                                <i class="fas fa-sms"></i>
                                                </button></a>
                                                <?php 
                                                   $r3 = mysqli_query($con, "SELECT count(id) as count FROM editing_chats where reply_to=$t_id and status=0 and reply_type='student' and theses_id=$theses_id"); 
                                                             $rr3 = mysqli_fetch_array($r3);
                                                            $count33=$rr3['count'];
                                                         if($count33>0){
                                                            ?>
                                                <span class="badge badge-light" style="color:red;font-size:15px;"><b><?php echo $count33; ?></b></span>
                                                <?php    } ?>
                                             </td>
                                          </tr>
                                          <?php  $sno++; endforeach; ?>
                                          <?php unset($question); ?>
                                          <?php if($sno==1) { ?>
                                          <tr>
                                             <td class="center" colspan="6">No List Found</td>
                                          </tr>
                                          <?php } ?>   
                                       </tbody>
                                    </table>
                                    <?php } } ?>
                                 </div>
                              </div>
                              <!--leads commented-->
                              <!--<div class="card-body" id="leads" style="display:none">
                                 <div class="table-responsive">
                                 <?php if(!empty($subscription_record)){
                                    if($today <= ($subscription_record['expiry_date'])){                     
                                    ?>
                                 <table class="table table-hover table-center mb-0">
                                 <thead>
                                 <tr>
                                 <th>STUDENT NAME</th>
                                 <th>EMAIL</th>
                                 <th class="text-center">PHONE</th>
                                 <th class="text-center">GRADE</th>
                                 <th class="text-center">TOPIC</th>
                                 <th class="text-center">DATE</th>
                                 
                                 </tr>
                                 </thead>
                                 <tbody>
                                   <?php $sno=1; foreach($leads as $lead) : ?> 
                                 <tr>
                                 <td>
                                 <h2 class="table-avatar">
                                 
                                 <a href="profile.html"><?=$lead['leads']['name']; ?><span></span></a>
                                 </h2>
                                  </td>
                                 
                                 
                                 <td class="text-center"><?=$lead['leads']['email']; ?></td>
                                 <td class="text-center"><?=$lead['leads']['mobile']; ?></td>
                                 
                                 <td class="text-center">
                                 <?php 
                                    $grade_id=$lead['leads']['grade'];
                                    $result4 = mysqli_query($con, "SELECT * FROM grades where id=$grade_id");
                                                   
                                                    $row4 = mysqli_fetch_array($result4);
                                                   echo  $row4['name'];
                                                    ?>
                                 </td>
                                 
                                 <td class="text-center"><?=$lead['leads']['subject']; ?></td>
                                 <td class="text-center"><span class="pending"><?=date('d-m-Y',strtotime($lead['leads']['createdAt'])); ?></span></td>
                                       
                                 </tr>
                                 <?php  $sno++; endforeach; ?>
                                                   <?php unset($question); ?>
                                                     <?php if($sno==1) { ?>
                                                     <tr>
                                                   <td class="center" colspan="6">No List Found</td>
                                                </tr>
                                                     <?php } ?>   
                                 </tbody>
                                 </table>
                                 <?php } } ?>
                                 </div>
                                 </div>-->

                                
                              <!--commented-->
                              <div class="card-body jobs-table-ui" id="applyJob" style="display:none">
                                 
                               <!-- <div class="row m-0 py-4 bg-light border">

<div class="col-md-5">

<select
class="form-control select2"
id="jobSubject">

<option value="">All Subjects</option>

<?php foreach($subjectList as $subject){

$name = trim($subject['request_tutors']['subject']);

?>

<option
value="<?php echo $name;?>"
<?php echo ($name==$searchSubject)?'selected="selected"':'';?>>

<?php echo $name;?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-5">

<select
class="form-control select2"
id="jobCity">

<option value="">All Cities</option>

<?php

$selectedCity='';

if($searchCity!=''){

    $selectedCity=$searchCity;

    if($searchState!=''){
        $selectedCity.=', '.$searchState;
    }

}

foreach($cityList as $city){

$cityName=trim(
$city['city_provinces']['province'].', '.
$city['cities']['city']
);

?>

<option
value="<?php echo $cityName;?>"
<?php echo ($cityName==$selectedCity)?'selected="selected"':'';?>>

<?php echo $cityName;?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-2">

<button
class="btn btn-primary btn-block m-0"
id="searchJob">

Search

</button>

</div>

</div> -->

                              <div class="table-responsive">
                                    
                                    <table class="table table-hover table-center mb-0">
                                       <thead>
                                          <tr>
                                             <th class="text-center">SUBJECT</th>
                                             <th class="text-center">TITLE(click to view job)</th>
                                             <th class="text-center">GRADE</th>
                                             <th class="text-center">BUDGET</th>
                                             <th class="text-center">CITY</th>
                                             <th class="text-center">ACTION</th>
                                          </tr>
                                       </thead>
                                       <tbody>

                                       
                                          <?php  
                                          $sno=1; foreach($request_tutors as $request_tutor) :
                                             $id= $request_tutor['request_tutors']['id'];
                                             
                                             $AppliedJob = mysqli_query($con, "SELECT count(id) as count FROM applied_job where request_tutor_id=$id and tutor_id=$t_id"); 
                                             $isAppliedRow = mysqli_fetch_array($AppliedJob);
                                             $isJobApplied = $isAppliedRow['count'];
                                           
                                             ?> 
                                          <tr>
                                             <td class="text-center"><?=$request_tutor['request_tutors']['subject']; ?></td>
                                             <td class="text-center">
                                                <a href="<?php echo $this->Html->url('/tutor-jobs/'.$id); ?>">
                                                <?php $string= $request_tutor['request_tutors']['job_title'];
                                                   $string_fetch = substr($string,0,20);
                                                   echo $string_fetch.'....'; ?></a>
                                             </td>
                                             <td class="text-center">
                                                <?php 
                                                   $grade_id=$request_tutor['request_tutors']['grade'];
                                                   $result4 = mysqli_query($con, "SELECT * FROM grades where id=$grade_id");
                                                                  
                                                                   $row4 = mysqli_fetch_array($result4);
                                                                  echo  $row4['name'];
                                                                   ?>
                                             </td>
                                             <td class="text-center"><?php echo $request_tutor['request_tutors']['currency'].$request_tutor['request_tutors']['amount'];  ?></td>
                                             <td class="text-center"><?php 
                                                $city_id=$request_tutor['request_tutors']['city_pro_id'];
                                                $result6 = mysqli_query($con, "SELECT * FROM city_provinces where id=$city_id");
                                                               
                                                                $row6 = mysqli_fetch_array($result6);
                                                               echo  $row6['province'];
                                                                ?></td>
                                             <td class="text-center">


                                             
                                               <?php  if(!empty($subscription_record)){ 
                                      if($today <= ($subscription_record['expiry_date'])){                
                                       ?>
                                                <form class="mt-4pt-2 text-muted" action="<?php echo Router::url(array('controller'=>'tutors', 'action'=>'applyNowjob'))?>" method="post">
                                                   <input type="hidden" id="subject" name="subject" value="<?php echo $request_tutor['request_tutors']['subject']; ?>">
                                                   <input type="hidden" id="id" name="id" value="<?php echo $request_tutor['request_tutors']['id']; ?>">
                                                   <input type="hidden" name="currency" value="<?php echo $request_tutor['request_tutors']['currency'] ?>">
                                                   <input type="hidden" name="amount" value="<?php echo $request_tutor['request_tutors']['amount']; ?>">
                                                   <input type="hidden" id="title" name="title" value="<?php echo $request_tutor['request_tutors']['job_title']; ?>">
                                                   <input type="hidden"  name="status" value="<?php echo $request_tutor['request_tutors']['status']; ?>">
                                                   <input type="hidden"  name="tutor_id" value="<?php echo $tutors['Tutor']['id']; ?>">
                                                   <input type="hidden"  name="email" value="<?php echo $tutors['Tutor']['email']; ?>">
                                                   <!-- <button id="BuyNowButton1" type="submit" class="btn btn-lg btn-block btn-primary btnAction">Buy Now</button> -->
                                     <?php }}   ?>
                                              
                                              <?php
                                                      $buttonText = 'Apply Now';
                                                      $buttonClass = 'blue-btn-radius';
                                                      $buttonType = 'submit';
                                                      $buttonDisabled = '';
                                                      
                                                      // if ($request_tutor['request_tutors']['status'] == 'applied') {
                                                      if ($isJobApplied > 0) {
                                                          $buttonText = 'Applied';
                                                          $buttonClass = 'green-btn-radius';
                                                          $buttonType = 'button'; // Change to 'button' to prevent form submission
                                                          $buttonDisabled = 'disabled'; // Add the disabled attribute
                                                      }
                                                      ?>

                                                      <?php  if(!empty($subscription_record)){ 
                                      if($today <= ($subscription_record['expiry_date'])){                
                                       ?>
                                                   <button id="applyJobButton" type="<?php echo $buttonType; ?>" class="<?php echo $buttonClass; ?>" <?php echo $buttonDisabled; ?>>
                                                   <?php echo $buttonText; ?>
                                                   </button>

                                          <?php }
                                                          
                                                          else{
                                                              
                                                            ?>
                                             <a href="<?php echo $this->Html->url('/tutors/buy-subscription'); ?>" class="btn btn-warning btn-sm text-dark">
                                                Get Subscription to Apply
                                             </a>
                                           <?php   
                                                          }
                                                      }
                                          
                                          else { ?>
                                             <a href="<?php echo $this->Html->url('/tutors/buy-subscription'); ?>" class="btn btn-warning btn-sm text-dark">
                                                Get Subscription to Apply
                                             </a>
                                           <?php  } ?>
                                            <?php  if(!empty($subscription_record)){ 
                                      if($today <= ($subscription_record['expiry_date'])){                
                                       ?>     </form> <?php } } ?>
                                          </tr>
                                          <?php  $sno++; endforeach; ?>
                                          <?php unset($question); ?>
                                          <?php if($sno==1) { ?>
                                          <tr>
                                             <td class="center" colspan="6">No List Found</td>
                                          </tr>
                                          <?php } ?>   
                                       </tbody>
                                    </table>
                                    <!-- Pagination Controls -->
                                    <div class="pagination">

<?php

$queryParams = array(
    'subject' => $searchSubject,
    'city' => (!empty($searchCity))
        ? $searchCity . (!empty($searchState) ? ', ' . $searchState : '')
        : ''
);

?>

<?php if ($current_page > 1) {

    $previousUrl = $this->Html->url(array(
        'action' => 'dashboard',
        '?' => array_merge($queryParams, array(
            'page' => $current_page - 1
        ))
    )) . '#applyJob';

?>

<a href="<?php echo $previousUrl; ?>">« Previous</a>

<?php } ?>


<?php for ($i = 1; $i <= $total_pages; $i++) {

    $pageUrl = $this->Html->url(array(
        'action' => 'dashboard',
        '?' => array_merge($queryParams, array(
            'page' => $i
        ))
    )) . '#applyJob';

?>

<a href="<?php echo $pageUrl; ?>"
   class="<?php echo ($i == $current_page) ? 'active' : ''; ?>">

    <?php echo $i; ?>

</a>

<?php } ?>


<?php if ($current_page < $total_pages) {

    $nextUrl = $this->Html->url(array(
        'action' => 'dashboard',
        '?' => array_merge($queryParams, array(
            'page' => $current_page + 1
        ))
    )) . '#applyJob';

?>

<a href="<?php echo $nextUrl; ?>">Next »</a>

<?php } ?>

</div>
                                    <?php  ?>
                                 </div>
                              </div>
                              <style>
                                    .blue-btn-radius{
                                        background-color: #1e88e5;
                                        border-radius: 0px;
                                        color: #fff;
                                        padding: 5px 20px;
                                        font-size: 14px;
                                        display: inline-block;
                                    }
                                    .green-btn-radius {
                                        background-color: green;   /* Green background color */
                                        color: white;              /* White text color */
                                        border: none;              /* No border */
                                        border-radius: 5px;        /* Rounded corners */
                                        padding: 10px 20px;        /* Padding */
                                        cursor: pointer;           /* Pointer cursor on hover */
                                    }
                                    .green-btn-radius:disabled {
                                        background-color: lightgreen; /* Lighter green for disabled state */
                                        cursor: not-allowed;          /* Change cursor for disabled state */
                                    }
                                    .pagination {
                                        margin-top: 20px;
                                        text-align: center;
                                    }
                                    .pagination a {
                                        margin: 0 5px;
                                        padding: 10px;
                                        text-decoration: none;
                                        color: #007bff;
                                        border: 1px solid #007bff;
                                        border-radius: 5px;
                                    }
                                    .pagination a.active {
                                        background-color: #007bff;
                                        color: white;
                                        border: 1px solid #007bff;
                                    }
                                    .pagination .prev, .pagination .next {
                                        font-weight: bold;
                                    }
                              </style>
                              <div class="card-body" id="currentsub" style="display:none">
                                 <div class="table-responsive">
                                    <?php if(!empty($subscription_record)){ ?>
                                    <table class="table table-hover table-center mb-0">
                                       <thead>
                                          <tr>
                                             <th>SUBSCRIPTION ACTIVE</th>
                                             <th>PRICE</th>
                                             <th class="text-center">DATE OF SUBSCRIPTION</th>
                                             <th class="text-center">SUBSCRIPTION EXPIRY DATE</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php  if(!empty($subscription_record)){ ?>
                                          <tr>
                                             <td><span class="pending"><?php echo $subscription_record['subscription_plan'];?></span></td>
                                             <td class="text-center"><?php    
                                                if($subscription_record['currency_type'] == 'INR'){
                                                    $currency_type ="₹";
                                                }else if(($subscription_record['currency_type'] == 'USD') || ($subscription_record['currency_type'] == 'CAD')){
                                                    $currency_type ="$";
                                                }else{
                                                    $currency_type ="€";
                                                }
                                                echo $currency_type.$subscription_record['price'];
                                                
                                                ?></td>
                                             <td class="text-center"><span class="btn-lg btn-primary"><?=date('d-m-Y',strtotime($subscription_record['start_date'])); ?></span></td>
                                             <td class="text-center"><span class="btn-lg btn-danger"><?=date('d-m-Y',strtotime($subscription_record['expiry_date'])); ?></span></td>
                                          </tr>
                                          <tr>
                                             <td  class="center" colspan="6" style="font-size="14">
                                                <h5><b>Benefits</b></h5>
                                                <b>-></b> Premium Tick Icon
                                             </td>
                                          </tr>
                                          <tr>
                                             <td  class="center" colspan="6" ><b>-></b> Receive Direct Messages From Students</td>
                                          </tr>
                                          <tr>
                                             <td  class="center" colspan="6"><b>-></b> Bid and Answer Unlimited Questions without paying any commission</td>
                                          </tr>
                                          <tr>
                                             <td  class="center" colspan="6"><b>-></b> Unlimited Online Tutoring Leads With Direct Contact Detail of the student</td>
                                          </tr>
                                          <tr>
                                             <td  class="center" colspan="6"><b>-></b> Direct Leads From Homework Guru Editing Service </td
                                          </tr>
                                          <tr>
                                             <td  class="center" colspan="6"><b>-></b> Apply to Formal School and College Jobs</td>
                                          </tr>
                                          <tr>
                                             <td  class="center" colspan="6"><b>-></b> Apply to unlimited Jobs</td>
                                          </tr>
                                          <tr>
                                             <td  class="center" colspan="6"><b>-></b> Direct Access to Leads From Homework Guru Leads With Phone Number and Email Address</td>
                                          </tr>
                                          <tr>
                                             <td  class="center" colspan="6"><b>-></b> Top Placement in the search result</td>
                                          </tr>
                                          <?php }else{ ?>
                                          <tr>
                                             <td class="center" colspan="6">No List Found</td>
                                          </tr>
                                          <?php } ?>
                                       </tbody>
                                    </table>
                                    <?php }
                                    else{
                                       $searchbasicsub = mysqli_query($con, "SELECT *  FROM tutor_basics where tutor_id=$t_id");
                                       $basic_record = mysqli_fetch_array($searchbasicsub);
                                       if(!empty($basic_record)){
                                       ?>
                                        <table class="table table-hover table-center mb-0">
                                           <div class="box-shadow">
                                              <p>
                                                 Homework Guru
                                                 <br />
                                                 Purchase a subscription GOLD plan to unlock exclusive benefits.
                                              </p>
                                              <p>
                                                 <a href="<?php echo $this->Html->url('/tutors/buy-subscription'); ?>" class="btn btn-warning btn-sm">Click Here To Buy Subscription</a>
                                              </p>
                                           </div>
                                           <thead>
                                              <tr>
                                                 <th>SUBSCRIPTION ACTIVE</th>
                                                 <th>PRICE</th>
                                                 <th class="text-center">DATE OF SUBSCRIPTION</th>
                                                 <th class="text-center">SUBSCRIPTION EXPIRY DATE</th>
                                              </tr>
                                           </thead>
                                           <tbody>
                                              <tr>
                                                 <td><span class="pending">Basic</span></td>
                                                 <td class="text-center">Free</td>
                                                 <td class="text-center"><span class="btn-lg btn-primary"><?php echo date('d-m-Y',strtotime($basic_record['date'])); ?></span></td>
                                                 <td class="text-center"><span class="btn-lg btn-danger">NA</span></td>
                                              </tr>
                                           </tbody>
                                        </table>
                                    <?php }
                                    else {
                                       ?>
                                   <div class="box-shadow text-center p-5">
                                              
                                            <h1 class="text-white">Welcome to Homework Guru</h1>
                                                 
                                                 <p><span class="text-danger border border-dotted bg-white">You don't have any subscription</span>
                                                <br> Purchase a subscription GOLD plan to unlock exclusive benefits.
                                              </p>
                                              <p>
                                                 <a href="/tutors/buy-subscription" class="btn btn-warning btn-sm">Click Here To Buy Subscription</a>
                                              </p>
                                           </div>
                                      <?php  } } ?>
                                 </div>
                              </div>
                              <style>
                                 .row.mb-4 {
                                    margin-bottom: 1.5rem; /* Adjust spacing as needed */
                                 }
                                 /* Align the Add Product button to the right */
                                 .pull-right {
                                    float: right;
                                 }
                                 .action-buttons {
                                     display: flex;
                                     justify-content: space-around; /* Distribute space between buttons */
                                     align-items: center; /* Align items vertically center */
                                 }
                              </style>
                              <!-- table view for tutor products start  -->
                              <div class="card-body" id="tutorproducts" style="display:none">
                                 <div class="container-fluid">
                                    <div class="row mt-4">
                                       <div class="col-md-6">
                                          <h3 class="mb-4">Sell Courses and Services</h3>
                                       </div>
                                       <div class="col-md-6">
                                          <a href="../sell-products" class="btn btn-sm btn-success  pull-right text-lg">Sell Courses and Services </a>
                                       </div>
                                    </div>
                                 </div>
                                 <hr>
                                 <div class="table-responsive">
                                    <?php if(!empty($tutor_products)){ ?>
                                    <table class="table table-hover table-center mb-0">
                                       <thead>
                                          <tr>
                                             <th class="text-center">COURSE IMAGE</th>
                                             <th>COURSE TITLE</th>
                                             <th class="text-center">POST TYPE</th>
                                             <th class="text-center">ACTION</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php  if(!empty($tutor_products)){ 
                                             foreach ($tutor_products as $product) { ?>
                                          <tr>
                                             <!-- <td><span class="pending"></span></td> -->
                                             <td class="text-center">
                                                <?php if (!empty($product['Product']['product_thumbnail'])) { ?>
                                                <img src="<?php echo $this->webroot . 'img/images/productImage/' . $product['Product']['product_thumbnail']; ?>"
                                                   alt="Course Image"
                                                   style="max-width:100px;max-height:100px;width:100%;">
                                                <?php } else { ?>
                                                <span>No image</span>
                                                <?php } ?>
                                             </td>
                                             <td>
                                                <span  style="font-size: 1.2rem;">
                                                <?php echo $product['Product']['product_title']; ?>
                                                </span>
                                             </td>
                                             <td class="text-center">
                                                <span  style="font-size: 1.2rem;">
                                                <?php 
                                                   //echo $product['Product']['post_type'];
                                                     if ($product['Product']['post_type'] == 'product') 
                                                     {
                                                      //  echo $product['Product']['product_type']; 
                                                      echo "Product";
                                                     } else {
                                                       echo "Service";
                                                     }
                                                     ?>
                                                </span>
                                             </td>
                                             <?php 
                                                if ($product['Product']['post_type'] == 'product') 
                                                {
                                                  $type = 'products';
                                                } else {
                                                  $type = 'services';
                                                }
                                                ?>
                                             <td colspan="6" class="action-buttons">
                                                <a href="../view-<?php echo $type; ?>/<?php echo $product['Product']['id']; ?>" class="btn btn-primary">
                                                <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="../edit-<?php echo $type; ?>/<?php echo $product['Product']['id']; ?>"  class="btn btn-warning">
                                                <i class="fas fa-pencil-alt" aria-hidden="true"></i>
                                                </a>
                                                <a href="../delete-<?php echo $type; ?>/<?php echo $product['Product']['id']; ?>" class="btn btn-danger">
                                                <i class="fas fa-trash"></i>
                                                </a>
                                             </td>
                                          </tr>
                                          <?php } }else{ ?>
                                          <tr>
                                             <td class="center" colspan="6">No Product Found</td>
                                          </tr>
                                          <?php }
                                             ?>
                                       </tbody>
                                    </table>
                                    <?php }?>
                                 </div>
                              </div>
                              <!-- table view for tutor orders start  -->
                              <div class="card-body" id="tutororders" style="display:none">
                                 <div class="container-fluid">
                                    <div class="row mt-4">
                                       <div class="col-md-6">
                                          <h3 class="mb-4">My Orders</h3>
                                       </div>
                                    </div>
                                 </div>
                                 <hr>
                                 <div class="table-responsive">
                                    <?php if(!empty($tutor_orders)){ ?>
                                    <table class="table table-hover table-center mb-0">
                                       <thead>
                                          <tr>
                                             <th class="text-center">PRODUCT NAME</th>
                                             <th class="text-center">PRODUCT TYPE</th>
                                             <th class="text-center">PRODUCT PRICE</th>
                                             <th class="text-center">DATE</th>
                                             <th class="text-center">STATUS</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php  if(!empty($tutor_orders)){ 
                                             foreach ($tutor_orders as $orders) { ?>
                                          <tr>
                                             <!-- <td><span class="pending"></span></td> -->
                                             <td class="text-center"><span  style="font-size: 1.2rem;"><?php echo $orders['Product']['product_title']; ?></span></td>
                                             <td class="text-center"><span  style="font-size: 1.2rem;"><?php echo $orders['Product']['product_type']; ?></span></td>
                                             <td class="text-center"><span  style="font-size: 1.2rem;"><?php echo $orders['Order']['product_price']; ?></span></td>
                                             <td class="text-center"><span  style="font-size: 1.2rem;"><?php echo  date('d-m-Y',strtotime($orders['Order']['created_at'])); ?></span></td>
                                             <?php if($orders['Order']['status'] == 1){ ?>
                                             <td class="text-center"><span  style="font-size: 1.2rem;"><?php echo 'Paid' ?></span></td>
                                             <?php } else {?>
                                             <td class="text-center"><span  style="font-size: 1.2rem;"><?php echo 'UnPaid' ?></span></td>
                                             <?php }?>
                                          </tr>
                                          <?php } }else{ ?>
                                          <tr>
                                             <td class="center" colspan="6">No Orders</td>
                                          </tr>
                                          <?php }
                                             ?>
                                       </tbody>
                                    </table>
                                    <?php }?>
                                 </div>
                              </div>
                              <!-- table view for tutor orders end -->
                              <!--  academic job list -->
                              <div class="card-body"  id="academicJobs" style="display:none">
                              
                              <div class="row m-0 py-4 bg-light border">

    <div class="col-md-5">

        <select
            id="academicCategory"
            class="form-control select2"
            data-placeholder="Search Job Category">

            <option value=""></option>

            <?php foreach($academicCategoryList as $category){

                $name = trim($category['jobs']['job_category']);

            ?>

            <option
                value="<?php echo $name;?>"
                <?php echo ($academicCategory==$name)?'selected="selected"':'';?>>

                <?php echo $name;?>

            </option>

            <?php } ?>

        </select>

    </div>

    <div class="col-md-5">

        <select
            id="academicCity"
            class="form-control select2"
            data-placeholder="Search City">

            <option value=""></option>

           <?php foreach($academicCityList as $city){

    $cityId = $city['cp']['id'];

    $cityName = trim($city['cp']['city']);

    $stateName = trim($city['c']['state']);

    $display = $cityName.', '.$stateName;

?>

<option
value="<?php echo $cityId;?>"
<?php echo ($academicCity==$cityId)?'selected':'';?>>

<?php echo $display;?>

</option>

<?php } ?>

        </select>

    </div>

    <div class="col-md-2">

        <button
            type="button"
            id="academicSearch"
            class="btn btn-primary btn-block">

            Search

        </button>

    </div>

</div>
                              <div class="table-responsive">
                                    <table class="table table-hover table-center mb-0">
                                       <thead>
                                          <tr>
                                             <th class="text-center">Job Title</th>
                                             <th class="text-center">Job TYPE</th>
                                             <th class="text-center">Employment Type</th>
                                             <th class="text-center">AMOUNT</th>
                                             <th class="text-center">APPLIED ON</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php $sno=1;
                                             if(!empty($academic_jobs)){
                                             foreach($academic_jobs as $job){
                                             $image=$job['Job']['logo'];
                                             $job_id=$job['Job']['id'];
                                             ?>
                                          <tr>
                                             <td>
                                                <h2 class="table-avatar">
                                                   <?php if(!empty($image)){?>
                                                   <a href="#" class="avatar avatar-sm me-2"><img class="avatar-img rounded-circle" src="<?php echo $this->Html->url('/jobs/'.$image); ?>" alt="User Image"></a>
                                                   <?php }else{ ?>
                                                   <a href="#" class="avatar avatar-sm me-2"><img class="avatar-img rounded-circle" src="<?php echo $this->Html->url('/'); ?>img/placeholder.png" alt="User Image"></a>
                                                   <?php    
                                                      }?>
                                                   <a href="<?php echo $this->Html->url('/academic-jobs/'.$job_id); ?>"><?php echo $job['Job']['job_title'];?><span><span class="__cf_email__" ></span></span></a>
                                                </h2>
                                             </td>
                                             <td class="text-center"><?php echo $job['Job']['job_type'];?></td>
                                             <td class="text-center"><?php echo $job['Job']['employment_type'];?></td>
                                             <td class="text-center"><?php echo $job['Job']['currency'].' '.$job['Job']['amount'];?>
                                             <td class="text-center">
                                                <?php if($job['applied_tutor_job']['applied_at'] != ''){ ?>
                                                <?php echo date('d-m-Y',strtotime($job['applied_tutor_job']['applied_at']));?> <i class="fas fa-check" style="color: green; background: #caedf0; border-radius: 50%; padding: 10px; font-weight: bold;"></i>
                                                <?php } else { ?>





                                                 <?php  if(!empty($subscription_record)){ 
                                      if($today <= ($subscription_record['expiry_date'])){                
                                       ?>
                                                   <a href="<?php echo $this->Html->url('/academic-jobs/'.$job_id); ?>" class="btn btn-info btn-sm" style="color:black;">Apply</a>
                                               <?php }
                                                     
                                                    else{
                                                              
                                                            ?>
                                             <a href="<?php echo $this->Html->url('/tutors/buy-subscription'); ?>" class="btn btn-warning btn-sm text-dark">
                                                Get Subscription to Apply
                                             </a>
                                           <?php   
                                                          }  
                                                     
                                                 }
                                          
                                          else { ?>
                                             <a href="<?php echo $this->Html->url('/tutors/buy-subscription'); ?>" class="btn btn-warning btn-sm text-dark">
                                                Get Subscription to Apply
                                             </a>
                                           <?php  } ?>

                                                <?php } ?>
                                             </td>
                                             </td>
                                          </tr>
                                          <?php $sno++; } 
                                             }
                                             
                                             else{ ?>
                                          <tr>
                                             <td class="center" colspan="6">No Jobs Applied</td>
                                          </tr>
                                          <?php }
                                             ?>
                                       </tbody>
                                    </table>

                                    <?php

$this->Paginator->options(array(

    'url' => array(

        '?' => array(

            'academic_category' => $academicCategory,
            'academic_city'     => $academicCity,

            // Keep Apply Job filters too
            'subject' => $searchSubject,

            'city' => (!empty($searchCity))
                ? $searchCity . (!empty($searchState) ? ', '.$searchState : '')
                : ''

        ),

        '#' => 'academicJobs'

    )

));

?>
                                    <div class="pagination">

<?php

echo $this->Paginator->prev('« Prev');

echo $this->Paginator->numbers();

echo $this->Paginator->next('Next »');

?>

</div>
                                 </div>
                              </div>
                              <!-- academic job list end  -->
                              <style>
                                 .box-shadow {
                                 font-family: Times New Roman, sans-serif;
                                 background-color: #2ecc71;
                                 color: white;
                                 padding: 10px;
                                 border-radius: 4px;
                                 box-shadow: 2px 2px 20px 23px #7fecad;
                                 font-size: 24px;
                                 }
                              </style>
                              <div class="card-body" id="subs" style="display:none">
                                 <div class="table-responsive">
                                    </br>
                                    <div class="box-shadow">
                                       <p>
                                          Homework Guru
                                          <br />
                                          Purchase a subscription plan to unlock exclusive benefits.
                                       </p>
                                       <p>
                                          <a href="<?php echo $this->Html->url('/tutors/buy-subscription'); ?>" class="btn btn-warning btn-sm">Click Here To Buy Subscription</a>
                                       </p>
                                    </div>
                                    </br>
                                    <table class="table table-hover table-center mb-0" style=" filter: blur(2px);">
                                       <thead>
                                          <tr>
                                             <th>STUDENT NAME</th>
                                             <th>TOPIC</th>
                                             <th class="text-center">GRADE</th>
                                             <th class="text-center">DATE</th>
                                             <th class="text-center">TIME</th>
                                             <th class="text-center">FILE</th>
                                             <th class="text-center">Chat With Student</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <tr>
                                             <td>
                                                <h2 class="table-avatar">
                                                   <a href="profile.html">Sumit<span></span></a>
                                                </h2>
                                             </td>
                                             <td class="text-center">Airthmetic</td>
                                             <td class="text-center">
                                                X11
                                             </td>
                                             <td class="text-center"><span class="pending">23-09-2023</span></td>
                                             <td class="text-center">6:00</td>
                                             <td class="text-center">Doc</td>
                                             <td>
                                                <a href="#" style="height:70px;width:90px;">
                                                <button type="button" class="btn btn-primary">
                                                <i class="fas fa-sms"></i>
                                                </button></a>
                                                <span class="badge badge-light" style="color:red;font-size:15px;"><b>3</b></span>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <h2 class="table-avatar">
                                                   <a href="profile.html">Amit<span></span></a>
                                                </h2>
                                             </td>
                                             <td class="text-center">Mathematics</td>
                                             <td class="text-center">
                                                X11
                                             </td>
                                             <td class="text-center"><span class="pending">24-09-2023</span></td>
                                             <td class="text-center">6:00</td>
                                             <td class="text-center">Doc</td>
                                             <td>
                                                <a href="#" style="height:70px;width:90px;">
                                                <button type="button" class="btn btn-primary">
                                                <i class="fas fa-sms"></i>
                                                </button></a>
                                                <span class="badge badge-light" style="color:red;font-size:15px;"><b>2</b></span>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <h2 class="table-avatar">
                                                   <a href="profile.html">Ritika Singh<span></span></a>
                                                </h2>
                                             </td>
                                             <td class="text-center">Operating System</td>
                                             <td class="text-center">
                                                Graduate
                                             </td>
                                             <td class="text-center"><span class="pending">30-09-2023</span></td>
                                             <td class="text-center">4:00</td>
                                             <td class="text-center">Doc</td>
                                             <td>
                                                <a href="#" style="height:70px;width:90px;">
                                                <button type="button" class="btn btn-primary">
                                                <i class="fas fa-sms"></i>
                                                </button></a>
                                                <span class="badge badge-light" style="color:red;font-size:15px;"><b>7</b></span>
                                             </td>
                                          </tr>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                              <div class="card-body" id="subs1" style="display:none">
                                 <div class="table-responsive">
                                    </br>
                                    <div class="box-shadow">
                                       <p>
                                          Homework Guru
                                          <br />
                                          Your Old subscription has expired... Purchase a subscription plan again to unlock exclusive benefits.
                                       </p>
                                    </div>
                                    </br>
                                    <table class="table table-hover table-center mb-0" style=" filter: blur(2px);">
                                       <thead>
                                          <tr>
                                             <th>STUDENT NAME</th>
                                             <th>TOPIC</th>
                                             <th class="text-center">GRADE</th>
                                             <th class="text-center">DATE</th>
                                             <th class="text-center">TIME</th>
                                             <th class="text-center">FILE</th>
                                             <th class="text-center">Chat With Student</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <tr>
                                             <td>
                                                <h2 class="table-avatar">
                                                   <a href="profile.html">Sumit<span></span></a>
                                                </h2>
                                             </td>
                                             <td class="text-center">Airthmetic</td>
                                             <td class="text-center">
                                                X11
                                             </td>
                                             <td class="text-center"><span class="pending">23-09-2023</span></td>
                                             <td class="text-center">6:00</td>
                                             <td class="text-center">Doc</td>
                                             <td>
                                                <a href="#" style="height:70px;width:90px;">
                                                <button type="button" class="btn btn-primary">
                                                <i class="fas fa-sms"></i>
                                                </button></a>
                                                <span class="badge badge-light" style="color:red;font-size:15px;"><b>3</b></span>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <h2 class="table-avatar">
                                                   <a href="profile.html">Amit<span></span></a>
                                                </h2>
                                             </td>
                                             <td class="text-center">Mathematics</td>
                                             <td class="text-center">
                                                X11
                                             </td>
                                             <td class="text-center"><span class="pending">24-09-2023</span></td>
                                             <td class="text-center">6:00</td>
                                             <td class="text-center">Doc</td>
                                             <td>
                                                <a href="#" style="height:70px;width:90px;">
                                                <button type="button" class="btn btn-primary">
                                                <i class="fas fa-sms"></i>
                                                </button></a>
                                                <span class="badge badge-light" style="color:red;font-size:15px;"><b>2</b></span>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <h2 class="table-avatar">
                                                   <a href="profile.html">Ritika Singh<span></span></a>
                                                </h2>
                                             </td>
                                             <td class="text-center">Operating System</td>
                                             <td class="text-center">
                                                Graduate
                                             </td>
                                             <td class="text-center"><span class="pending">30-09-2023</span></td>
                                             <td class="text-center">4:00</td>
                                             <td class="text-center">Doc</td>
                                             <td>
                                                <a href="#" style="height:70px;width:90px;">
                                                <button type="button" class="btn btn-primary">
                                                <i class="fas fa-sms"></i>
                                                </button></a>
                                                <span class="badge badge-light" style="color:red;font-size:15px;"><b>7</b></span>
                                             </td>
                                          </tr>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <style>
         .card-body:target{
         display:block !important;
         }
         /* Modal container */
         .modal {
         display: none;
         position: fixed;
         z-index: 1;
         left: 0;
         top: 0;
         width: 100%;
         height: 100%;
         background-color: rgba(0, 0, 0, 0.4); /* Semi-transparent background */
         overflow: auto;
         }
         /* Modal content */
         .modal-content {
         background-color: #fefefe;
         margin: 15% auto; /* 15% from the top and centered horizontally */
         padding: 20px;
         border: 1px solid #888;
         width: 40%; /* Adjust width as needed */
         }
         /* Close button */
         .close {
         color: #aaa;
         float: right;
         font-size: 28px;
         font-weight: bold;
         }
         .close:hover,
         .close:focus {
         color: black;
         text-decoration: none;
         cursor: pointer;
         }
         .confirm-modal .close{
         margin-left: auto;
         }
         .confirm-modal .input-password{
         border: 1px solid #212121;
         padding: 10px;
         border-radius: 5px;
         margin: 10px 0;
         }
         .confirm-modal .confirm-btn{
         width: fit-content;
         margin: 0 auto;
         padding: 5px 10px;
         border: navajowhite;
         background: green;
         color: #fff;
         }
      </style>
      <!-- pop up model -->
      <div id="passwordModal" class="modal">
         <div class="modal-content confirm-modal">
            <span class="close">&times;</span>
            <input type="password" id="password" placeholder="Enter your password" class="input-password">
            <button id="confirmDelete" class="confirm-btn">Confirm</button>
         </div>
      </div>
      <!-- end -->
      <script data-cfasync="false" src="https://mentoring-html.dreamguystech.com/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
      <!-- <script src="<?php echo $this->Html->url('/'); ?>assets/js/jquery-3.6.0.min.js"></script> -->
      <script src="<?php echo $this->Html->url('/'); ?>assets/js/bootstrap.bundle.min.js"></script>
      <script src="<?php echo $this->Html->url('/'); ?>assets/plugins/theia-sticky-sidebar/ResizeSensor.js"></script>
      <script src="<?php echo $this->Html->url('/'); ?>assets/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js"></script>
      <script src="<?php echo $this->Html->url('/'); ?>assets/js/script.js"></script>
      
      <script>

document.addEventListener("DOMContentLoaded", function () {
    const hash = window.location.hash;

    if (!hash) return;

    document.querySelectorAll('a[href="' + hash + '"]').forEach(function (el) {
        el.classList.add('active', 'enabled-tab');
    });
});

      </script>

      <script>
$(document).ready(function () {

    $('.select2').select2({

        width: '100%',

        allowClear: true,

        placeholder: function () {
            return $(this).data('placeholder');
        }

    });

});
      </script>
      <script>
         $(document).ready(function(){
            
            setInterval(function(){
                $("#group1").load(location.href+" #group1>*"); 
             }, 20000);
           
         });
         
         
            
      </script>
      <script>
         $(document).ready(function() {
           $('#deleteTutorButton').click(function() {
           $('#passwordModal').show();
         });
         
            // Hide modal when close button or outside modal is clicked
            $('.close, .modal').click(function() {
              $('#passwordModal').hide();
            });
         
            // Prevent modal from closing when modal content is clicked
            $('.modal-content').click(function(event){
              event.stopPropagation(); // Prevent event bubbling
            });
         
             $('#confirmDelete').click(function() {
                 var password = $('#password').val();
                 var data = "";
                 $.ajax({
                     url: "<?= $this->Html->url('/tutors/deleteTutor/');?>", 
                     type: 'POST',
                     data: { password: password },
                     dataType: 'json',
                   success: function(data) {
                       if (data.success) {
                           // If success is true, show success message
                           alert(data.message);
                           window.location.href = "<?= $this->Html->url('/');?>";
                       }else{
                           // If success is false, show error message
                           alert(data.message);
                       }
                   },
                   error: function(xhr, status, error) {
                       // Handle error
                       alert(data.message);
                   }
                 });
             });
         });
         
         $(document).ready(function() {
             $('#sendEmailToTutor').click(function() {
               var data = "";
               debugger
                 $.ajax({
                     type: 'POST',        
                     url: "<?= $this->Html->url('/tutors/sendEmailToTutor/');?>", 
                  dataType: 'json',
                   success: function(data) {
                       if (data.success) {
                           
                           // If success is true, show success message
                          alert(data.message);
                       }else{
                           // If success is false, show error message
                           alert(data.message);
                       }
                   },
                   error: function(xhr, status, error) {
                       // Handle error
                       alert(data.message);
                   }
                  
                 });
             });
         });
      
         
$("#searchJob").click(function(){

var q=[];

if($("#jobSubject").val()!=""){
q.push("subject="+encodeURIComponent($("#jobSubject").val()));
}

if($("#jobCity").val()!=""){
q.push("city="+encodeURIComponent($("#jobCity").val()));
}

window.location="/tutors/dashboard?"+q.join("&")+"#applyJob";

});

$("#academicSearch").click(function () {

    var q = [];

    var category = $("#academicCategory").val();
    var city = $("#academicCity").val();

    if (category !== "") {
        q.push("academic_category=" + encodeURIComponent(category));
    }

    if (city !== "") {
        q.push("academic_city=" + encodeURIComponent(city));
    }

    window.location =
        "<?php echo $this->Html->url('/tutors/dashboard'); ?>?" +
        q.join("&") +
        "#academicJobs";

});
</script>