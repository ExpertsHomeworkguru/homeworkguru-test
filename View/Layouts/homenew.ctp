
<!DOCTYPE html>
<?php $con = mysqli_connect("localhost","homewzzm_testfordb","yWK%8Dtgf=ov", "homewzzm_testDBS"); ?>
<html lang="zxx">
  <head>
    <meta charset="utf-8">
    <?php 
      $url = $_SERVER['REQUEST_URI']; 
       $target_path = "/qna";
      if ($url == $target_path) {   ?>
    <title>Question Wall - Click To Answer Questions</title>
    <?php }?>
    <title><?php  echo $title_for_layout;?></title>
    <?php $layoutss = str_replace(' ', '-',$title_for_layout);?>
    <!-- header start here -->
    <?php //echo $this->element('inc/headernew');?>
    <?php 
        $url = $_SERVER['REQUEST_URI'];
        /*$plusCount = substr_count($url, '+');
        if ($plusCount > 3) {
            $cleanUrl = str_replace('+', '-', $url);
            header("HTTP/1.1 301 Moved Permanently");
            header("Location: https://homeworkguru.com".$cleanUrl);
            exit();
        }*/
      $target_path = "/qna";?>
    <link rel="canonical" href="<?php if($pageId =='About Us'){?>https://homeworkguru.com/pages/About+Us<?php }elseif ($url == $target_path) {?>https://homeworkguru.com/qna<?php }else{?>https://homeworkguru.com/<?php  echo $layoutss ?><?php }?>" />
    <meta name="languages" content="English" />
    <meta name="author" content="Homework Guru" />
    <meta name="Revisit-After" content="1 Days" />
    <?php // Keep the test site out of search engines; index the live site.
    $isTestHost = (stripos(env('HTTP_HOST'), 'test.') === 0);
    ?>
    <meta name="robots" content="<?php echo $isTestHost ? 'noindex, nofollow, noarchive, nosnippet' : 'index,follow'; ?>">
    <meta name="rating" content="General" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="title" content="<?php  echo $title_for_layout;?>">
    <title><?php  echo $title_for_layout;?></title>
    <?php
      echo $this->Html->charset();
        //echo $this->Html->meta('favicon.ioc');
      //echo $this->Html->meta('keywords',$keywords_for_layout);    
        if(!empty($keywords_for_layout)){ 
        echo $this->Html->meta('keywords', $keywords_for_layout);
      }
      echo $this->Html->meta('description',$meta_description); ?>
    <?php echo $this->Html->script('jquery-1.9.1');?>
    <?php echo $this->Html->script('select2.min');?>
    <?php echo $this->Html->css('select2.min');?>
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.png">
    <link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <script>
      (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
      (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
      m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
      })(window,document,'script','//www.google-analytics.com/analytics.js','ga');
      
      ga('create', 'UA-41211344-1', 'homeworkguru.com');
      ga('send', 'pageview');
      
    </script>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-41211344-1"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      
      gtag('config', 'UA-41211344-1');
    </script>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9815685833678353"
      crossorigin="anonymous"></script>
    <style>
      .main-nav li a {
      display: '';
      font-size: 15px;
      font-weight: 500;
      color: #26292c;
      }
      .new{
      display: '';   
      }
      .imagenew {
      width:100%;
      height:200px;
      }
      .sidebar {
      height: 100%;
      width: 0;
      position: fixed;
      z-index: 1;
      top: 60px;
      left: 0;
      background-color: #111;
      overflow-x: hidden;
      transition: 0.5s;
      padding-top: 60px;
      }
      .sidebar a {
      padding: 8px 8px 8px 32px;
      text-decoration: none;
      font-size: 25px;
      color: #818181;
      display: block;
      transition: 0.3s;
      }
      .sidebar a:hover {
      color: #f1f1f1;
      }
      .sidebar .closebtn {
      position: absolute;
      top: 10;
      right: 25px;
      font-size: 36px;
      margin-left: 50px;
      }
      .questios-list ul{
      margin: 0;
      padding: 0;
      list-style: none;
      }
      /* On smaller screens, where height is less than 450px, change the style of the sidenav (less padding and a smaller font size) */
      @media screen and (max-height: 450px) {
      .sidebar {padding-top: 15px;}
      .sidebar a {font-size: 16px;}
      }
      .float{
      position:fixed;
      width:60px;
      height:60px;
      bottom:40px;
      right:40px;
      background-color:#25d366;
      color:#FFF;
      border-radius:50px;
      text-align:center;
      font-size:30px;
      box-shadow: 2px 2px 3px #999;
      z-index:100;
      }
      .my-float{
      margin-top:16px;
      }
      .qns-list{
      padding: 0;
      list-style: none;
      }
      .qns-list li{ border-bottom: 1px solid #eee;padding: 10px 15px;}
      .qns-list li:last-child{
      border: none
      }
      .qns-list li a{ padding-left:0; width: 100%;border: none;color:#0d0d0d;margin-bottom: 0;font-weight: 500;font-size: 16px}
      .qns-list li a:hover{background: transparent;color: #000;width: 100%}
      .qns-list li .qns-ans{
      font-size: 12px;
      /* padding: 0 10px 10px; */
      display: -webkit-box;
      -webkit-box-orient: vertical;
      -webkit-line-clamp: 2;
      overflow: hidden;
      text-overflow: ellipsis;
      max-height: 40px;
      margin-bottom: 5px
      }
      .qns-list .qns-status{
      display: flex;
      gap: 10px;
      /* padding-left: 10px; */
      font-size: 11px;
      color: #636363;
      font-weight: 300;
      }
      .qns-list .qns-status p{
      margin-bottom: 0
      }
      .qns-list .qns-status .subjectname {
      margin-left: 800px;
      display: flex;
      margin-bottom: 0;
      gap: 8px;
      font-size: 11px;
      color: #636363;
      font-weight: 300;
      }
      .qns-sidebar-left{
      background: #f6f6f6;
      padding: 20px;
      max-height: calc(100vh - 200px);
      height: 100%;
      position: fixed;
      max-width: 270px;
      width: 100%;
      overflow-y: auto;
      top: 160px;
      }
      .qns-sidebar-left .tag-heading{
      font-size: 15px;
      font-weight: 500;
      }
      .qns-sidebar-left ul{
      padding: 0;
      list-style: none;
      }
      .qns-sidebar-left ul li{
      width: fit-content;
      padding: 5px 10px;
      border-radius: 30px;
      background-color: transparent;
      border:1px solid #000;
      margin-bottom: 10px;
      color: #000
      }
      .qns-sidebar-left ul li.active{
      color: #fff;
      background-color: #1e88e5;
      border-color: #1e88e5;
      }
      .qns-sidebar-left .input-group-text img{width: 100%}
      .qns-sidebar-left .input-group-text{
      max-width: 35px;
      padding: 8px;
      height: 100%;
      background: #fff;
      border: none;
      }
      .qns-sidebar-lef .form-control{
      border-right: none
      }
      .edittor-wrapper .ck-content{
      min-height: 300px
      }
      .edittor-wrapper .save-btn{
      margin-top: 20px;
      color: #fff;
      background-color: #1e88e5;
      border: none;
      width: fit-content;
      padding: 5px 15px;
      border-radius: 30px;
      }
      .tutor-card-heading{
      min-height: 85px
      }
      .ans-box{
      background: #f1f1f1;
      }
      .ans-box p:last-child{
      margin-bottom: 0
      }
      .avatar {
      vertical-align: middle;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      }
      .expert-detail-content{
      margin-left: 15px
      }
      .expert-detail-content .expert-name{
      font-weight: 500;
      font-size: 16px;
      margin-bottom: 0
      } 
      .expert-detail-content .post-date{
      font-size: 12px;
      margin-bottom: 0
      }
      .expert-detail{
      display: flex;
      align-items: center;
      margin: 15px;
      }
      .qns-sidebar-left .input-group-append{
      position: absolute;
      right: 1px;
      top: 4px;
      border: none;
      }
      .breadcrumb-bar{
      position: fixed;
      width: 100%;
      z-index: 1;
      top: 70px;
      }
      .content{
      padding: 140px 0 0
      }
      .header{
      height: auto
      }
      @media only screen and (max-width: 991px){
      .qns-sidebar-left{
      position: initial;
      max-width: 100%;
      margin-bottom: 20px;
      max-height: max-content;
      height: initial;
      }
      .qns-sidebar-left ul{
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 0
      }
      .qns-sidebar-left ul li{
      margin-bottom: 0
      }
      .blog-detail-title{
      font-size: 18px
      }
      .new-comment .card-title{
      font-size: 16px
      }
      .tags li, .tags li a{
      width: 100%;
      }
      }
      .comments-section {
      text-align: center; /* Align button to center horizontally */
      margin-top: 20px; /* Add some top margin */
      }
      .add-comment-btn {
      background-color: #007bff; /* Blue background color */
      color: white; /* White text color */
      border: none; /* Remove default border */
      padding: 10px 50px; /* Padding inside the button */
      font-size: 16px; /* Font size */
      cursor: pointer; /* Cursor style */
      border-radius: 5px; /* Rounded corners */
      transition: background-color 0.3s ease; /* Smooth background color transition */
      }
      .add-comment-btn:hover {
      background-color: #0056b3; /* Darker blue on hover */
      }
      .horizontal-box {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: 10px; /* Adjust as needed */
      padding: 10px;
      background-color: #f0f0f0; /* Background color */
      border: 1px solid #ccc; /* Border */
      border-radius: 5px;
      }
      .add-comment {
      display: flex;
      align-items: center;
      }
      .comment-icon {
      font-size: 20px; /* Icon size */
      color: #555; /* Icon color */
      text-decoration: none; /* Remove underline */
      margin-right: 5px; /* Space between icon and count */
      }
      .comment-count {
      font-size: 16px; /* Count font size */
      color: #333; /* Count color */
      }
      .modals {
      display: none; 
      position: fixed; 
      z-index: 1; 
      left: 0;
      top: 0;
      width: 100%; 
      height: 100%; 
      overflow: auto; 
      background-color: rgba(0,0,0,0.4); 
      padding-top: 60px;
      }
      /* Modal content */
      .modal-contents {
      background-color: #fefefe;
      margin: 5% auto; 
      padding: 20px;
      border: 1px solid #888;
      width: 40%; 
      position: relative; /* Added to position the close button */
      }
      /* Close button */
      .closes {
      color: #aaa;
      position: absolute; /* Changed from float to absolute */
      right: 10px; /* Positioned 10px from the right */
      top: 10px; /* Positioned 10px from the top */
      font-size: 28px;
      font-weight: bold;
      }
      .closes:hover,
      .closes:focus {
      color: black;
      text-decoration: none;
      cursor: pointer;
      }
      /* Buttons */
      button {
      margin: 10px;
      padding: 10px 20px;
      font-size: 16px;
      cursor: pointer;
      color: white;
      background-color: #1879cd;
      border: 1px solid #1879cd;
      margin-left: 30px;
      }
      .comment-button {
      border-radius: 20px;
      background:#1879cd ;
      border: 1px solid #000;
      color: #fff;
      margin-left: auto;
      padding: 5px 10px;
      }
      .commentsect {
      justify-content: space-between;
      width: 100%;
      }
      @media only screen and (max-width: 991px) {
      .commentsect {
      flex-wrap: wrap;
      justify-content:center;
      }
      .comment-button {
      margin:auto;
      }
      .modal-contents {
      width: 80%;
      }
      }
    </style>
    <?php
      //$tutor_id = $this->Session->read('tutor_id');
       require_once APP . 'Vendor/connection.php';
       $url = $_SERVER['REQUEST_URI'];
      $parts = explode('/', $url);
      $last_part = end($parts);
      $question = str_replace('-', ' ', $last_part);
      
      
      $stmt = mysqli_prepare($con, "SELECT id FROM pages WHERE name = ?");
      mysqli_stmt_bind_param($stmt, "s", $question);
      mysqli_stmt_execute($stmt);
      
      // Bind the result variable
      mysqli_stmt_bind_result($stmt, $question_id);
      
      if (mysqli_stmt_fetch($stmt)) {
        // Close the previous statement
        mysqli_stmt_close($stmt);
        
      
        // Prepare the query to get the tutor IDs for the specific question
        $stmt = mysqli_prepare($con, "SELECT DISTINCT tutor_id FROM question_answers WHERE question_id = ?");
        if ($stmt === false) {
            die('Prepare failed: ' . htmlspecialchars(mysqli_error($con)));
        }
        mysqli_stmt_bind_param($stmt, "i", $question_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $tutor_id);
      
        // Initialize an array to store tutor_ids
        $tutor_ids = [];
      
        // Fetch all tutor_ids
        while (mysqli_stmt_fetch($stmt)) {
            // Store each tutor_id in the array
            $tutor_ids[] = $tutor_id;
        }
      
        // Close the statement
        mysqli_stmt_close($stmt);
      
        // Arrays to store the results
        $tutor_comments = [];
        $last_comment_date = [];
        $tutor_details = [];
      
        // Fetch the most recent comment for each tutor ID
        foreach ($tutor_ids as $tutor_id) {
            // Prepare the statement to fetch the most recent comment and created_at date
            $stmt_comments = $con->prepare("
                SELECT comment, created_at
                FROM question_answers
                WHERE tutor_id = ? AND question_id = ?
                ORDER BY created_at DESC
              
            ");
      
            if ($stmt_comments === false) {
                die('Prepare failed: ' . htmlspecialchars($con->error));
            }
            $stmt_comments->bind_param("ii", $tutor_id, $question_id);
            $stmt_comments->execute();
            $result = $stmt_comments->get_result();
      
            // Check if a comment was found and store it in the array
              if ($result->num_rows > 0) {
            $tutor_comments[$tutor_id] = [];
            while ($comment_data = $result->fetch_assoc()) {
            $tutor_comments[$tutor_id][] = [
                'comment' => $comment_data['comment'],
                'created_at' => $comment_data['created_at']
            ];
            }
                $last_comment_date[$tutor_id] = $tutor_comments[$tutor_id][0]['created_at']; // Assuming the first one is the most recent due to ORDER BY DESC
            } else {
                $tutor_comments[$tutor_id] = [];
                $last_comment_date[$tutor_id] = null;
            }
      
            $stmt_comments->close();
      
             
      
            // Fetch tutor details (name, image) from the tutor table
            $stmt_tutor_details = $con->prepare("
                SELECT name, tutorImage
                FROM tutors
                WHERE id = ?
            ");
            if ($stmt_tutor_details === false) {
                die('Prepare failed: ' . htmlspecialchars($con->error));
            }
            $stmt_tutor_details->bind_param("i", $tutor_id);
            $stmt_tutor_details->execute();
            $result_tutor = $stmt_tutor_details->get_result();
      
            if ($result_tutor->num_rows > 0) {
                $tutor_details[$tutor_id] = $result_tutor->fetch_assoc();
            } else {
                $tutor_details[$tutor_id] = null; // Handle case where no tutor details exist
            }
      
            $stmt_tutor_details->close();
        }
      
      } 
      
      $course = $pageData['Page']['course'];
      // Prepare the SQL statement
      $stmt = $con->prepare("SELECT courseName FROM courses WHERE courseId = ?");
      if ($stmt) {
        // Bind the parameters
        $stmt->bind_param("i", $course);
      
        // Execute the statement
        $stmt->execute();
      
        // Get the result
        $result = $stmt->get_result();
      
        // Fetch the row
        if ($row = $result->fetch_assoc()) {
            // Output the course name
            //echo htmlspecialchars($row['courseName']);
        } 
      
        // Close the statement
        $stmt->close();
      } 
      
      $department = $pageData['Page']['department'];
      
      // Prepare the SQL statement
      $stmt = $con->prepare("SELECT name FROM departments WHERE id = ?");
      if ($stmt) {
        // Bind the parameters
        $stmt->bind_param("i", $department);
      
        // Execute the statement
        $stmt->execute();
      
        // Get the result
        $result = $stmt->get_result();
      
        // Fetch the row
        if ($dept = $result->fetch_assoc()) {
            // Output the department name
            //echo htmlspecialchars($row['name']);
        } 
        // Close the statement
        $stmt->close();
      } 
      
      
      $stream = $pageData['Page']['stream'];
      
      // Prepare the SQL statement
      $stmt = $con->prepare("SELECT name FROM streams WHERE id = ?");
      if ($stmt) {
        
        // Bind the parameters
        $stmt->bind_param("i", $stream);
      
        // Execute the statement
        $stmt->execute();
      
        // Get the result
        $result = $stmt->get_result();
      
        // Fetch the row
        if ($row = $result->fetch_assoc()) {
            // Output the stream name
            //echo htmlspecialchars($row['name']);
        } 
      
        // Close the statement
        $stmt->close();
      } 
      
      
      $url = $_SERVER['REQUEST_URI']; 
      $target_path = "/qna";
      if ($url !== $target_path) {   
        
        $stmt = $con->prepare("SELECT COUNT(comment) as comment_count FROM question_answers WHERE question_id = ?");
        if ($stmt) {
            // Bind the parameters
            $stmt->bind_param("i", $question_id);
        
            // Execute the statement
            $stmt->execute();
        
            // Bind the result to a variable
            $stmt->bind_result($comment_count);
            
            // Fetch the result
            $stmt->fetch();
        
            // Close the statement
            $stmt->close();    
      
      
                    //   $update_stmt = $con->prepare("UPDATE questions SET comment_count = ? WHERE id = ?");
                    //     if ($update_stmt) {
                      
                    //         // Bind the parameters
                    //         $update_stmt->bind_param("ii", $comment_count, $question_id);
                            
                    //         // Execute the statement
                    //         if ($update_stmt->execute()) {
                    //             // Close the statement
                    //             $update_stmt->close();
                        
                    //           // echo "Comment count updated successfully!";
                    //         }
      
            $select_stmt = $con->prepare("SELECT * FROM questions WHERE id = ?");
                if ($select_stmt) {
                // Bind the parameter
                $select_stmt->bind_param("i", $question_id);
                
                // Execute the statement
                $select_stmt->execute();
                
                // Get the result
                $result = $select_stmt->get_result();
                
                // Fetch the row
                if ($row = $result->fetch_assoc()) {
                    // Output the question details
                    //echo "Question: " . htmlspecialchars($row['question']) . "<br>";
                    //echo "Comment Count: " . htmlspecialchars($row['comment_count']) . "<br>";
                    // You can print other fields as needed
                } 
                // Close the statement
                $select_stmt->close();
            } 
        } 
        $update_stmt = $con->prepare("UPDATE pages SET comment_count = ? WHERE id = ?");
        if ($update_stmt) {
        // Bind the parameters correctly, assuming name is a string
        $update_stmt->bind_param("is", $comment_count, $question_id);
        
        // Execute the statement
        if ($update_stmt->execute()) {
            // Close the statement
            $update_stmt->close();
      
            // Fetch the updated page details
            $select_stmt = $con->prepare("SELECT * FROM pages WHERE name = ?");
            if ($select_stmt) {
                // Bind the parameter
                $select_stmt->bind_param("s", $row['question']);
                
                // Execute the statement
                $select_stmt->execute();
                
                // Get the result
                $result = $select_stmt->get_result();
                
                // Fetch the row
                if ($page_row = $result->fetch_assoc()) {
                    // Output the page details
                    //echo "Page Name: " . htmlspecialchars($page_row['name']) . "<br>";
                   // echo "Comment Count: " . htmlspecialchars($page_row['comment_count']) . "<br>";
                    // You can print other fields as needed
                } 
                // Close the statement
                $select_stmt->close();
            } 
          }
       }
      }
      
      ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fo-awesome/4.7.0/css/font-awesome.min.css">
    <script type="application/ld+json">
      {
        "@context": "https://schema.org",
        "@type": "QAPage",
        "mainEntity": {
            "@type": "Question",
            "name": "<?php echo trim($pageData['Page']['title']); ?>",
            "text": "<?php echo $meta_description; ?>",
            "answerCount": "<?php echo $comment_count;?>",
            "dateCreated": "<?php echo date('c', strtotime($pageData['Page']['modified'])); ?>",
            "author": {
                "@type": "Person",
                "name": "<?php echo htmlspecialchars($tutor_details[$tutor_id]['name']); ?>",
                "url": "https://homeworkguru.com"
            },
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "<?php echo $meta_description; ?>",
                "dateCreated": "<?php echo date('c', strtotime($pageData['Page']['modified'])); ?>",
                "upvoteCount": 1,
                "author": {
                    "@type": "Person",
                    "name": "<?php echo htmlspecialchars($tutor_details[$tutor_id]['name']); ?>",
                    "url": "https://homeworkguru.com"
                }
            }
        }
      }
      
    </script>
  </head>
  <body>
    <div id="mySidebar" class="sidebar">
      <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">×</a>
      <?php $user_id      = $this->Session->read('user_id');
        $username       =   $this->Session->read('username');
        if(!empty($user_id)){
        ?>
      <a href="#"><span>Welcome <?php echo $username;?></span></a>
      <?php echo $this->Html->link('My Account', array('controller' => 'users', 'action' => 'mydashboard?type=#question'));?>
      <?php echo $this->Html->link('Logout', array('controller' => 'users', 'action' => 'logout'));?>
      <?php } else{?>
      <?php echo $this->Html->link('Login', array('controller' => 'users', 'action' => 'login','class'=>'new'));?>
      <?php echo $this->Html->link('Register', array('controller' => 'users', 'action' => 'signup'));?>
      <?php } ?> 
      <?php
        $user_id      = $this->Session->read('user_id');
        $username       =   $this->Session->read('username');
        if(isset($tutor_id_set) && !empty($tutor_id_set)){
        ?>
      <a href="#"><span>Welcome <?php echo $username;?></span></a>
      <?php echo $this->Html->link('My Account', array('controller' => 'users', 'action' => 'mydashboard?type=#question'));?>
      <?php echo $this->Html->link('Logout', array('controller' => 'users', 'action' => 'logout'));?>
      <?php }?> 
    </div>
    <div class="main-wrapper">
      <header class="header">
        <div class="header-fixed">
          <nav class="navbar navbar-expand-lg header-nav">
            <div class="navbar-header">
              <a id="mobile_btn" href="javascript:void(0);" onclick="openNav()">
              <span class="bar-icon">
              <span></span>
              <span></span>
              <span></span>
              </span>
              </a>
              <a href="<?php echo $this->Html->url('/'); ?>" class="navbar-brand logo">
              <?php echo $this->Html->image("logo2.png", array('id'=>'main_logo','alt' => 'Expert','class'=>'img-fluid','style'=>'width:300px;')); ?>
              </a>
            </div>
            <!--<div class="main-menu-wrapper">-->
            <!--  <div class="menu-header">-->
            <!--    <a href="#" class="menu-logo">-->
            <!--    <img src="assets/img/logo.png" class="img-fluid" alt="Logo">-->
            <!--    </a>-->
            <!--    <a id="menu_close" class="menu-close" href="javascript:void(0);">-->
            <!--    <i class="fas fa-times"></i>-->
            <!--    </a>-->
            <!--  </div>-->
            <!--</div>-->
            <ul class="nav header-navbar-rht">
              <?php 
                $user_id = $this->Session->read('user_id');
                $username = $this->Session->read('username');
                
                if (!empty($user_id)) { ?>
              <li> 
                <button type="button" class="btn btn-outline-primary mr-2">
                <span>Welcome <?php echo $username;?></span>
                </button>
              </li>
              <li> 
                <button type="button" class="btn btn-outline-primary mr-2">
                <?php echo $this->Html->link('My Account', array('controller' => 'users', 'action' => 'mydashboard?type=#question'));?>
                </button>
              </li>
              <li>  
                <button type="button" class="btn btn-outline-primary mr-2">
                <?php echo $this->Html->link('Logout', array('controller' => 'users', 'action' => 'logout'));?>
                </button>
              </li>
              <?php } else if (isset($tutor_id_set) && !empty($tutor_id_set)) { ?>
              <li> 
                <button type="button" class="btn btn-outline-primary mr-2">
                <span>Welcome <?php echo $tutor_id_name;?></span>
                </button>
              </li>
              <li> 
                <a href="tutors/dashboard" class="btn btn-outline-primary mr-2">
                <span>Dashboard</span>
                </a>
              </li>
              <li>  
                <button type="button" class="btn btn-outline-primary mr-2">
                <?php echo $this->Html->link('Logout', array('controller' => 'users', 'action' => 'logout'));?>
                </button>
              </li>
              <?php } else { ?>
              <li> 
                <button type="button" class="btn btn-outline-primary" >
                <?php echo $this->Html->link('Login', array('controller' => 'users', 'action' => 'login','class'=>'new'));?>
                </button>
              </li>
              <li>  
                <button type="button" class="btn btn-outline-primary mr-2">
                <?php echo $this->Html->link('Register', array('controller' => 'users', 'action' => 'signup'));?>
                </button>
              </li>
              <?php } ?>
            </ul>
          </nav>
        </div>
      </header>
      <?php echo $this->Session->flash(); ?>
      <div class="breadcrumb-bar">
        <div class="container-fluid">
          <div class="row align-items-center">
            <div class="col-md-12 col-12">
              <nav aria-label="breadcrumb" class="page-breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#"><?php 
                    if($pageCategory==1){
                    echo "Thesis Help";
                    }
                    else if($pageCategory==2){
                    echo "Homework Help";
                    }
                    else if($pageCategory==3){
                    echo "Online Tutoring";
                    }
                    else if($pageCategory==4){
                    echo "Exam Preparations";
                    }
                    else if($pageCategory==5){
                    echo "Admission Help";
                    }
                    else if($pageCategory==6){
                    echo "Research Paper Help";
                    }
                    ?></a></li>
                  <li class="breadcrumb-item active" aria-current="page"><?php echo $pageName; ?></li>
                  <?php 
                    $url = $_SERVER['REQUEST_URI']; 
                    
                    $target_path = "/qna";
                    if ($url == $target_path) {   
                    ?>
                  <li>Questions</li>
                  <?php }?>
                </ol>
              </nav>
            </div>
          </div>
        </div>
      </div>
      <div class="content">
        <div class="container-fluid">
          <div class="row">
            <?php 
              $url = $_SERVER['REQUEST_URI']; 
              $target_path = "/qna";
              if ($url == $target_path) {   
              ?>
            <div class="col-lg-3 col-md-12">
              <div class="qns-sidebar-left">
                <button class="btn btn-primary submit-btn" id="opensubjectmodal" type="button" data-toggle="modal" data-target="#myModal"style="width: 100%">
                Add Stream
                </button>                
                <br>
                <br>
                <ul>
                  <?php 
                    //foreach ($subject_name as $subject_names): ?>
                  <li ><a href="#"  id="subject-defaultlist" class="subject-link"><?php echo $stream_name[0]['Stream']['name']; ?></a></li>
                  <?php //endforeach; ?>                                      
                </ul>
                <ul id="subject-list" class="subject-link" style="display: none;">
                </ul>
              </div>
            </div>
            <?php }?>
            <div class="col-lg-9 col-md-12">
              <?php 
                $url = $_SERVER['REQUEST_URI']; 
                $target_path = "/qna";
                if ($url == $target_path) {    
                ?>
              <div class="blog-view" id="showsubject">
                <p class="tag-heading" id="subjectTitle" style="color: #1e88e5;font-size: 22px;font-weight: 500;margin: 0;">Stream</p>
              </div>
              <?php } ?>
              <div class="blog-view">
                <div class="blog blog-single-post p-0 border-0">
                  <?php 
                    $url = $_SERVER['REQUEST_URI']; 
                    $target_path = "/qna";
                    if ($url !== $target_path) {   
                    ?>
                  <div class="blog-content">
                    <?php echo $content_for_layout ?>
                  </div>
                  <?php }?>
                  <?php 
                    $url = $_SERVER['REQUEST_URI']; 
                    $target_path = "/qna";
                    if ($url == $target_path) {    
                    ?>
                  <div class = "blog-content">
                    <?php 
                      if (!empty($content)) {
                      ?>
                    <ul class='qns-list' id="question-list">
                      <?php
                        function limit_text($text, $limit) {
                            if (strlen($text) > $limit) {
                                $text = substr($text, 0, $limit) . '...';
                            }
                            return $text;
                        }
                        
                        // Adjust the limit as needed
                        ?>
                      <?php 
                        foreach ($content as $questionItem): 
                            $pageurl = str_replace(" ","-",rtrim(strtolower($questionItem['Page']['name'])));
                            //$url = $this->Html->url($pageurl);?> 
                      <li class="blog-view mb-2" >
                        <a href="<?php echo $pageurl; ?>"class='tag'><?php echo $questionItem['Page']['name']?></a>
                        <?php  if (!empty($questionItem['Page']['content'])){ ?>
                        <?php // Get the content from the database and strip HTML tags
                          $raw_content = $questionItem['Page']['content'];
                          $text_content = strip_tags($raw_content);
                          $limited_text = limit_text($text_content, 100); ?>
                        <p class="qns-ans"><?php echo htmlspecialchars($limited_text); ?></p>
                        <?php }else{ ?>
                        <p class="qns-ans"><?php echo $questionItem['Page']['name']?></p>
                        <?php } ?>
                        <div class='qns-status'>
                          <p><span><?php echo $questionItem['Page']['comment_count'];?></span> answers</p>
                        </div>
                      </li>
                      <?php  endforeach; 
                        ?>
                    </ul>
                    <?php 
                      } else { ?>
                    <span>No Questions Added !</span>
                    <?php   }
                      ?>
                  </div>
                  <?php }?>
                </div>
                <?php if($tutor_ids){?>
                <?php foreach ($tutor_ids as $tutor_id): ?>
                <div class="card new-comment clearfix">
                  <div class="expert-detail">
                    <?php $tutorimg = $tutor_details[$tutor_id]['tutorImage']; ?>
                    <img src="img/images/tutorImage/<?php echo htmlspecialchars($tutorimg); ?>" alt="Tutor Image" class="avatar">
                    <div class="expert-detail-content">
                      <p class='expert-name'><?php echo htmlspecialchars($tutor_details[$tutor_id]['name']); ?></p>
                      <p class='post-date'><?php echo htmlspecialchars($last_comment_date[$tutor_id]); ?></p>
                    </div>
                  </div>
                  <div class="card-body ans-box">
                    <?php if (!empty($tutor_comments[$tutor_id])): ?>
                    <?php foreach         ($tutor_comments[$tutor_id] as $comment): ?>
                    <p><?php echo strip_tags($comment['comment']); ?></p>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <p>No comments available.</p>
                    <?php endif; ?>
                  </div>
                </div>
                <?php endforeach; ?>
                <?php } ?>
                <?php 
                  $url = $_SERVER['REQUEST_URI']; 
                  $target_path = "/qna";
                  if ($url !== $target_path) {  
                  if(isset($tutor_id_set) && !empty($tutor_id_set)){
                  ?>                      
                <div class="horizontal-box">
                  <div class="add-comment">
                    &nbsp;&nbsp;<a href="#" class="comment-icon">All Comments: &nbsp;<i class="fa fa-comment"></i></a>
                    <?php if(!empty($questioncommentcount)){?>
                    <span class="comment-count"><?php echo $questioncommentcount['Page']['comment_count'];?></span>
                    <?php }else {?>
                    <span class="comment-count">0</span>
                    <?php } ?>
                  </div>
                  <button class="comment-button comment-icon">Add Comment</button>
                </div>
                <?php } ?>
                <!-- start comment section  -->
                <?php 
                  if(isset($tutor_id_set) && !empty($tutor_id_set)){
                  ?>                   
                <div class="card new-comment clearfix " id="comment-section">
                  <div class="card-header">
                    <h4 class="card-title">Comments</h4>
                  </div>
                  <div class="card-body">
                    <div class="edittor-wrapper">
                      <form id="text-form">
                        <textarea name="content" id="editor" style="
                          width: 100%;
                          min-height: 200px;
                          "></textarea>
                        <p><input type="submit" value="Comment" class="save-btn"></p>
                      </form>
                    </div>
                  </div>
                </div>
                <!-- <script src="https://cdn.ckeditor.com/ckeditor5/28.0.0/classic/ckeditor.js">
                  </script>
                  <script>
                    ClassicEditor.create(document.querySelector("#editor"));
                    document.querySelector("form").addEventListener("submit", (e) => {
                      e.preventDefault();
                      console.log(document.getElementById("editor").value);
                    });
                  </script> -->
                <?php } ?>
                <!-- end comment section  -->
                <!-- start comment section for user not login -->
                <?php 
                  if(!isset($tutor_id_set) && empty($tutor_id_set)){
                  ?> 
                <div class="horizontal-box">
                  <div class="add-comment commentsect">
                    &nbsp;&nbsp;<a href="#" class="comment-icon">All Comments: &nbsp;<i class="fa fa-comment"></i>
                    <?php if(!empty($questioncommentcount)){?>
                    <span class="comment-count"><?php echo $questioncommentcount['Page']['comment_count'];?></span>
                    <?php }
                      else {?>
                    <span class="comment-count">0</span>
                    <?php } ?>
                    </a>                        
                    <button id="addcomments" class="comment-button">Add Comment</button>
                  </div>
                </div>
                <?php } 
                  }?>
                <!-- end comment section for user not login -->
                <div class="card-body">
                  <ul class="tags">
                    <?php if(!empty($qualification=$pageData['Page']['qualification'])){ ?> 
                    <h4 class="card-title">Qualification</h4>
                    <li><a href="#" class="tag">
                      <?php
                        if($qualification==2){
                        echo "Under Graduate";
                        }else if($qualification==3){
                        echo "Graduate";
                        }else if($qualification==4){
                        echo "Post Graduate";
                        }else if($qualification==6){
                        echo "Doctrate";
                        }
                        ?></a>
                    </li>
                    <?php } ?>
                  </ul>
                  <ul class="tags">
                    <?php if(!empty($row['courseName'])){ 
                      ?> 
                    <h4 class="card-title">Course</h4>
                    <li><a href="#" class="tag"><?php 
                      echo htmlspecialchars($row['courseName']);;
                      ?></a>
                    </li>
                    <?php } ?>
                  </ul>
                  <ul class="tags">
                    <?php if(!empty($dept['name'])){ ?> 
                    <h4 class="card-title">Department</h4>
                    <li><a href="#" class="tag"><?php 
                      echo htmlspecialchars($dept['name']);
                      ?></a>
                    </li>
                    <?php } ?>
                  </ul>
                  <ul class="tags">
                    <?php if(!empty($row['name'])){ ?> 
                    <h4 class="card-title">Stream</h4>
                    <li><a href="#" class="tag"><?php 
                      echo htmlspecialchars($row['name']);
                      
                      ?></a>
                    </li>
                    <?php } ?>
                  </ul>
                  <ul class="tags">
                    <?php if(!empty($sub)){ ?> 
                    <h4 class="card-title">Subject</h4>
                    <?php  
                      foreach($sub as $subs) {                         
                        echo "<li><a href='#' class='tag'>".$subs['Pagesubject']['subject']."</a></li>";                            
                      } ?>
                    <?php } ?> 
                  </ul>
                </div>
                <!--</div> -->
                <?php 
                  $ques=$pageData['Page']['question']; 
                  if((!empty($questions)) || (!empty($ques))){ ?> 
                <div class="card new-comment clearfix">
                  <div class="card-header">
                    <h4 class="card-title">Top Questions From <?php echo $pageName; ?></h4>
                  </div>
                  <div class="card-body">
                    <ul class="tags"><?php  if(!empty($ques_add)){ 
                      foreach($ques_add as $ques) {
                        $pageAction = str_replace(" ","-",rtrim(strtolower($ques['questions']['question']))); 
                        $url=$this->Html->url('/');
                        echo "<li><a href='$pageAction' class='tag'>".$ques['questions']['question']."</a></li>";
                      }
                      }?>
                      <?php if(!empty($questions)){ ?>                 
                      <?php  
                        foreach($questions as $question) {                   
                                echo "<li><a  class='tag'>".$question['subjects']['title']."</a></li>";                     
                        } ?>
                      <?php } ?> 
                    </ul>
                  </div>
                </div>
                <?php } ?>
                <?php if(!empty($searchs)){ ?> 
                <div class="card new-comment clearfix">
                  <div class="card-header">
                    <h4 class="card-title">Top Tutors For <?php echo $pageName; ?></h4>
                  </div>
                  <?php if(!empty($searchs)){ ?>
                  <section class="section section-blogs">
                    <div class="container">
                      <div class="row blog-grid-row">
                        <?php 
                          $currency = array(
                            'USD' => 'USD $',
                            'CAD' => 'CAD $',
                            'Pound' => '&#163;',
                            'Euro' => '&#x20AC;',
                            'INR' => '<i class="fa fa-rupee-sign"></i>'
                          ); 
                          foreach($searchs as $search) {
                            $search['tutors']['charges'] = $search['tutors']['charges']?$search['tutors']['charges']:200;
                                                if($tutor['chargespriority'] == 2){
                                                    $charges =   $tutor['chargesPerWord']." Per Word";
                                                }else{
                                                    $charges =   $search['tutors']['chargesPerHour']?$search['tutors']['chargesPerHour']:$search['tutors']['charges'];
                                                    $charges .= " Per Hour";
                                                }
                                                $charges   = $charges;
                                      $tutorId = $search['tutors']['id'];
                                      $tutorProfileUrl = "tutor-".$tutorId;
                            ?>
                        <div class="col-xl-4 col-lg-4 col-md-4">
                          <a href="<?php echo Router::url(array('controller'=>'tutors', 'action'=>'profile',$tutorProfileUrl))?>" >
                            <div class="gridview card box-shadow">
                              <figure>                                    
                                <?php 
                                  $tutorImage = $search['tutors']['tutorImage']?$search['tutors']['tutorImage']:"tutorDefault.jpeg";
                                  echo $this->Html->image("images/tutorImage/".$tutorImage,array('class'=>'imagenew','alt' => 'Expert')); ?>
                              </figure>
                              <div class="card-body wrapper text-center tutor-card-heading">
                                <h4 class="card-title"><?php echo $search['tutors']['name']; ?></h4>
                                <small>
                                <?php   
                                  $course=$search['tutors']['course'];
                                  $result2 = mysqli_query($con, "SELECT courseName FROM courses where courseId=$course");
                                  $row2 = mysqli_fetch_array($result2);                                
                                  echo $row2['courseName']; ?>
                                </small>                                    
                              </div>
                              <div class="card-footer courses-content d-flex justify-content-between align-items-center bg-white"> 
                                <small class="exp"><span><i class="fa fa-briefcase"></i></span> <?php
                                  $academicExp=$search['tutors']['academicExp'];
                                  echo $academicExp.'Yrs'; ?></small> 
                                <small class="wallet"><span> <?= (!empty($search['tutors']['selectCurrency']))?$currency[$search['tutors']['selectCurrency']]:'<i class="fal fa-rupee-sign"></i>'; ?></span> <?php echo $charges; ?></small> 
                              </div>
                              <div class="card-footer courses-content d-flex justify-content-between align-items-center bg-white">
                                <small class="location"><span><i class="fa fa-map-marker"></i></span> <?php 
                                  $string = $location;  
                                  if(ctype_alpha($string)) 
                                    {
                                        echo $string;                                        
                                    }
                                  else {
                                      echo "India";
                                    }
                                  // echo $city_tutor; ?>
                                </small>
                                <small class="location">
                                  <span>
                                    <!-- <i class="fa fa-handshake"></i> -->
                                  </span>
                                  <?php echo ($search['tutors']['helpType'] == 1)?'Online Tutoring':'Academic Writing'; ?>
                                </small>
                              </div>
                            </div>
                          </a>
                        </div>
                        <?php } ?>
                      </div>
                    </div>
                  </section>
                  <?php } ?>
                </div>
                <?php } ?>
                <?php 
                  $country=$pageData['Page']['country'];      
                  if(!empty($countries)){ ?> 
                <div class="card new-comment clearfix">
                  <div class="card-header">
                    <h4 class="card-title">Top Countries For <?php echo $pageName; ?></h4>
                  </div>
                  <div class="card-body">
                    <ul class="tags"> 
                      <?php if(!empty($countries)){ ?>                 
                      <?php  
                        foreach($countries as $country) {                          
                          echo "<li><a href='#' class='tag'>".$country['countries']['country_name']."</a></li>";                            
                        } ?>
                      <?php } ?> 
                    </ul>
                  </div>
                </div>
                <?php } ?>
                <?php   
                  if(!empty($services)){ ?> 
                <div class="card new-comment clearfix">
                  <div class="card-header">
                    <h4 class="card-title">Top Services From <?php echo $pageName; ?></h4>
                  </div>
                  <div class="card-body">
                    <ul class="tags">
                      <?php if(!empty($services)){ ?>                  
                      <?php  
                        foreach($services as $service) {                          
                          echo "<li><a href='#' class='tag'>".$service['Pageservice']['services']."</a></li>";                            
                        } ?>
                      <?php } ?>
                    </ul>
                  </div>
                </div>
                <?php } ?>
                <?php   
                  if(!empty($keywords)){ ?> 
                <div class="card new-comment clearfix">
                  <div class="card-header">
                    <h4 class="card-title">Top Keywords From <?php echo $pageName; ?></h4>
                  </div>
                  <div class="card-body">
                    <ul class="tags">
                      <?php if(!empty($services)){ ?>                  
                      <?php  
                        foreach($keywords as $keyword) {                          
                          echo "<li><a href='#' class='tag'>".$keyword['Pagekeyword']['keywords']."</a></li>";                            
                        } ?>
                      <?php } ?> 
                    </ul>
                  </div>
                  <?php } ?>
                </div>
              </div>
            </div>
            <div class="col-lg-3 col-md-4 sidebar-right theiaStickySidebar">
              <?php 
                $url = $_SERVER['REQUEST_URI']; 
                $target_path = "/qna";
                if ($url !== $target_path) {    
                ?>
              <div class="card tags-widget">
                <div class="card-header">
                  <h4 class="card-title">Ask a New Question</h4>
                </div>
                <div class="card-body">
                  <?php   echo $this->form->create('User', array('action' => '/index','enctype'=>"multipart/form-data"));?>
                  <div class="form-group">
                    <label>Select Subject or Stream <span class="text-danger">*</span></label>
                    <?php   echo $this->form->input('Subject.topics',array('options'=>$subjectAndStream1,
                      'label' => false,'type' => 'select','class'=>'form-control select2','id'=>'enterSubject1','data-placeholder'=>"subject or stream",'required'=>true));?>
                  </div>
                  <div class="form-group">
                    <label>Select Grade<span class="text-danger">*</span></label>
                    <?php echo $this->Form->input('Subject.grade', array('options' => $grades,
                      'empty' => 'Select Grade','label' => false,'type' => 'select','class'=>'form-control','required'=>true
                      ));
                      ?>
                  </div>
                  <div class="form-group">
                    <label>Select Date<span class="text-danger">*</span></label>
                    <?php   echo $this->form->date('Subject.date',array('id'=>'date', 'class'=>'form-control','title'=>'Due Date', 'value'=>'', 'date-format'=>'yyyy-mm-dd','required'=>true));?>                  
                  </div>
                  <div class="form-group">
                    <label>Select Time<span class="text-danger">*</span></label>
                    <select id="Hours" class="form-control" name="data[Subject][time]" required>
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
                  </div>
                  <div class="form-group">
                    <label>Attach File</label>
                    <input type="file" name="data[Subject][file][]" value="" class="form-control" />
                  </div>
                  <div class="form-group">
                    <label>Title<span class="text-danger">*</span></label>
                    <?php   echo $this->form->text('Subject.title',array('class'=>'form-control','title'=>'Title', 'value'=>'','required'=>true));?>
                  </div>
                  <div class="form-group">
                    <label>Details</label>
                    <?php echo $this->form->textarea('Subject.details',array('class'=>'form-control','rows'=>'4','title'=>'Details','value'=>'','required'=>true));?>
                  </div>
                  <div class="submit-section">
                    <?php   echo $this->form->button('Get Answer',array('class'=>'btn btn-primary submit-btn','id'=>'submit',
                      'onclick'=>'return validateUplodForm();'));?>
                  </div>
                  <?php echo $this->form->end();?>
                </div>
              </div>
              <?php 
                } 
                ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    </br>
    </br>
    <?php echo $this->element('sql_dump'); ?>
    <!--pop up model to add subject-->
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="myModalLabel">Add Stream</h5>
          </div>
          <div class="modal-body">
            <div class="input-group mb-3">
              <?php echo $this->form->input('Subject.topics',array('options'=>$streams,
                'label' => false,'type' => 'select',
                 'class'=>'form-control select2','id'=>'enterSubject2','data-placeholder'=>"stream",
                 'required'=>true));
                ?>          
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" id="search-icon" class="btn btn-primary">Add Stream</button>
          </div>
        </div>
      </div>
    </div>
    <!-- start loginuser Modal -->
    <div id="loginModal" class="modals">
      <div class="modal-contents">
        <span class="closes">&times;</span>
        <div class="logintutormodal">
          <h2>Please Log In or Sign Up</h2>
          <p class="modaltext">You need to log in or sign up to add comment.</p>
          <button id="loginBtn" class="modal-btn">Log In as Tutor</button>
          <button id="signUpBtn" class = "modal-btn">Sign Up as Tutor</button>
        </div>
      </div>
    </div>
    <!-- end loginuser Modal -->
    <style> 
      .logintutormodal {
      display: flex;
      flex-direction: column;
      gap: 10px;
      }
      .modal-btn{
      border-radius: 20px;
      background: #fff;
      text-align: center;
      color: #000;
      padding: 5px 10px;
      max-width: 300px;
      margin: 0 auto;
      width: 100%;
      }
      .modal-btn:hover{
      background-color: #1879cd;
      color:#fff;
      }
      .modaltext {
      font-size: 14px;
      }
    </style>
    <style>
      .float{
      position:fixed;
      width:60px;
      height:60px;
      bottom:40px;
      right:40px;
      background-color:#25d366;
      color:#FFF;
      border-radius:50px;
      text-align:center;
      font-size:30px;
      box-shadow: 2px 2px 3px #999;
      z-index:100;
      }
      .my-float{
      margin-top:16px;
      }
      #floating-icons {
      position: fixed;
      top: 90%;
      right: 30px;
      transform: translateY(-50%);
      }
      .floating-icon {
      display: block;
      width: 50px;
      height: 50px;
      background-color: #25d366;
      color: #fff;
      border-radius: 50%;
      text-align: center;
      line-height: 50px;
      margin-bottom: 10px;
      transition: transform 0.3s ease-in-out;
      }
      .floating-icon1 {
      display: block;
      width: 50px;
      height: 50px;
      background-color: #6610f2;
      color: #fff;
      border-radius: 50%;
      text-align: center;
      line-height: 50px;
      margin-bottom: 35px;
      transition: transform 0.3s ease-in-out;
      }
      .floating-icon2 {
      display: block;
      width: 50px;
      height: 50px;
      background-color: #FA2962;
      color: #fff;
      border-radius: 50%;
      text-align: center;
      line-height: 50px;
      margin-bottom: 10px;
      transition: transform 0.3s ease-in-out;
      }
      .floating-icon:hover {
      transform: scale(1.2);
      }
    </style>
    <div id="floating-icons">
      <a href="https://api.whatsapp.com/send?phone=919667330989&amp;text=Hi Homework Guru" class="floating-icon" target="_blank">
      <i class="fa fa-whatsapp my-float"></i>
      </a>
      <a href="https://www.homeworkguru.com/find-experts" class="floating-icon2">
      <i class="fa fa-user-plus"></i>
      <a href="https://www.homeworkguru.com/leads" class="floating-icon1">
      <i class="fa fa-phone my-float"></i>
      </a>
      </a>
    </div>
    <script>
      function openNav() {
        document.getElementById("mySidebar").style.width = "250px";
        document.getElementById("main").style.marginLeft = "250px";
      }
      
      function closeNav() {
        document.getElementById("mySidebar").style.width = "0";
        document.getElementById("main").style.marginLeft= "0";
      }
    </script>
    <script>
      $(document).ready(function(){
        
       
      $('.select2').select2();
      });
      
    </script>
    <script data-cfasync="false" src="https://mentoring-html.dreamguystech.com/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="<?php echo $this->Html->url('/'); ?>assets/js/jquery-3.6.0.min.js"></script>
    <script src="<?php echo $this->Html->url('/'); ?>assets/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo $this->Html->url('/'); ?>assets/plugins/theia-sticky-sidebar/ResizeSensor.js"></script>
    <script src="<?php echo $this->Html->url('/'); ?>assets/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js"></script>
    <script src="<?php echo $this->Html->url('/'); ?>assets/js/script.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- jQuery script -->
    <script>
      $(document).ready(function() {
        $('#text-form').submit(function(event) {
        event.preventDefault(); // Prevent the default form submission
      
        var subject_question = "<?php echo $last_part; ?>";
        var questionss = subject_question.replace(/-/g, ' ');
      
        console.log('Question:', questionss);
      
        // Get the text from the textarea
        var textContent = $('#editor').val();
        console.log('Text content:', textContent);
      
        jQuery.ajax({
            url: "<?= $this->Html->url('/Pages/saveComment/');?>",
            method: "POST", 
            data: {
                textContent: textContent,
                questionss: questionss
            },       
      
                success: function(data,textStatus,xhr) {   
                    alert('Comment Added Successfully');
                   location.reload();
            
                },
                error: function(xhr, textStatus, error) {
                  alert('Comment Failed to Add');
                }
        });
        
          
      });
      });
      
      $('#search-icon').on('click', function() {
      // Get the selected value from input
      var selectedValue = $('#enterSubject2').val().trim();
      
      
      jQuery.ajax({
        url: "<?= $this->Html->url('/Pages/getstreamname/');?>",
        method: 'POST',
        data: {
                selectedValue: selectedValue
               
            }, 
         
          success: function(data, textStatus, xhr) { 
            
            var selectedValue = data.content;
            var alreadyExists = $('#subject-list li').filter(function() {
              return $(this).text().trim() === selectedValue;
            }).length > 0;
      
            if (alreadyExists) {
              alert('Stream already selected.');
              $('#myModal').modal('hide');
            } else {
              var listItem = `<li><a href="#" class="subject-link subject-link-latest">${selectedValue}</a></li>`;
              $('#subject-list').append(listItem);
      
              $('#subject-list').show();
              
              $(".subject-link-latest").click();
              $('#myModal').modal('hide');
            }
      
          }
         
        });
      
      if(selectedValue == ''){
         alert('Please select the subject');
          var defaultSubject = $('#subject-defaultlist.subject-link:first').text().trim();
          $('#subjectTitle').text('Stream: ' + defaultSubject);         
      } 
      
      });
      
      
      
      // Add click event handler for subject links
      $(document).on('click', '.subject-link', function(event) {
      event.stopPropagation();
        var selectedValue = $(this).text().trim();
        $('.subject-link').removeClass('active');
        $(this).addClass('active');
      
       //var selectedValue = $(this).text().trim();
        $('#subjectTitle').text('Stream: ' + selectedValue); 
      
      jQuery.ajax({
        url: "<?= $this->Html->url('/Pages/getSubjectQuestion/');?>",
        method: 'POST',
        data: {
                selectedValue: selectedValue
               
            },   
        dataType: 'json',
        success: function(data, textStatus, xhr) {         
            if (data.success) {
            
                $('#question-list').empty();
                var listItem = '';
                data.content.forEach(function(item) {
                    if (item.Page) {
                        var questionText = item.Page.name;
                        var questionContent = item.Page.content.trim();;
                        var answer_count = item.Page.comment_count;
                        questionContent = questionContent.replace(/<p>&nbsp;<\/p>/g, '');
                        // Function to strip HTML tags
                        function stripTags(html) {
                            var div = document.createElement("div");
                            div.innerHTML = html;
                            return div.textContent || div.innerText || "";
                        }
                        // Function to limit text to a certain number of characters
                        function limitText(text, limit) {
                            if (text.length > limit) {
                                return text.substring(0, limit) + '...';
                            } else {
                                return text;
                            }
                        }
                        var displayContent = "";
                        if (questionContent) {
                            var rawContent = questionContent;
                            var textContent = stripTags(rawContent);
                            displayContent = limitText(textContent, 100);
                        } else {
                            displayContent = questionText;
                        }
      
                       var url = "<?= $this->Html->url('/');?>" + questionText.replace(/ /g, "-").toLowerCase();
      
                        listItem += `
                            <li class = "blog-view mb-2">
                                <a href='${url}' class='tag'>${questionText}</a>
                                <p class='qns-ans'>${displayContent}</p>
                                <div class='qns-status'>                        
                                    <p><span>${answer_count}</span> answers</p>
                                  
                            </li>
                        `;
                       
                    }                     
                });
                
                 $('#question-list').html(listItem);
      
            } else {
               
               var listItems = `
                                <li>                       
                                <p>No Questions added for this Subject !</p>
                                </li>
                                `;
                        $('#question-list').html(listItems);
            }
        },
        error: function(xhr, textStatus, errorThrown) {
            alert('No question exist for this subject !');
        }
        });
      });
      
      $(document).on('click', '.subject-link-latest', function(event) {
      event.stopPropagation();
        var selectedValue = $(this).text().trim();
        $('.subject-link').removeClass('active');
        $(this).addClass('active');
      
       //var selectedValue = $(this).text().trim();
        $('#subjectTitle').text('Stream: ' + selectedValue); 
      
      jQuery.ajax({
        url: "<?= $this->Html->url('/Pages/getSubjectQuestion/');?>",
        method: 'POST',
        data: {
                selectedValue: selectedValue
               
            },   
        dataType: 'json',
        success: function(data, textStatus, xhr) {         
            if (data.success) {
            
                $('#question-list').empty();
                var listItem = '';
                data.content.forEach(function(item) {
                    if (item.Page) {
                        var questionText = item.Page.name;
                        var questionContent = item.Page.content.trim();;
                        var answer_count = item.Page.comment_count;
                        questionContent = questionContent.replace(/<p>&nbsp;<\/p>/g, '');
                        // Function to strip HTML tags
                        function stripTags(html) {
                            var div = document.createElement("div");
                            div.innerHTML = html;
                            return div.textContent || div.innerText || "";
                        }
                        // Function to limit text to a certain number of characters
                        function limitText(text, limit) {
                            if (text.length > limit) {
                                return text.substring(0, limit) + '...';
                            } else {
                                return text;
                            }
                        }
                        var displayContent = "";
                        if (questionContent) {
                            var rawContent = questionContent;
                            var textContent = stripTags(rawContent);
                            displayContent = limitText(textContent, 100);
                        } else {
                            displayContent = questionText;
                        }
      
                       var url = "<?= $this->Html->url('/');?>" + questionText.replace(/ /g, "-").toLowerCase();
      
                        listItem += `
                            <li class = "blog-view mb-2">
                                <a href='${url}' class='tag'>${questionText}</a>
                                <p class='qns-ans'>${displayContent}</p>
                                <div class='qns-status'>                        
                                    <p><span>${answer_count}</span> answers</p>
                                </div>  
                            </li>
                        `;
                        
                       
                    }                     
                });
                
                 $('#question-list').html(listItem);
      
            } else {
               
               var listItems = `
                                <li>                       
                                <p>No Questions added for this Subject !</p>
                                </li>
                                `;
                        $('#question-list').html(listItems);
            }
        },
        error: function(xhr, textStatus, errorThrown) {
            alert('No question exist for this subject !');
        }
        });
      });
      
      $(document).ready(function() {
      // Open modal when button is clicked
      $('#opensubjectmodal').click(function() {
      
      $('#myModal').modal('show');
      });
      
      // Close modal when "Close" button is clicked
      $('#myModal .modal-footer .btn-secondary').click(function() {
      $('#myModal').modal('hide');
      
      });
      
      
      });
      
      $(document).ready(function() {   
      var defaultSubject = $('#subject-defaultlist.subject-link:first').text().trim();
      if (defaultSubject) {
       
          $('#showsubject').show();
          $('#subjectTitle').text('Stream: ' + defaultSubject);     
      } else {      
          $('#showsubject').hide();
      }
      });
       
       
       $(document).ready(function() {
      $("#addcomments").click(function() {
      $("#loginModal").fadeIn();
      });
      
      $(".closes").click(function() {
      $("#loginModal").fadeOut();
      });
      
      $(window).click(function(event) {
      if ($(event.target).is("#loginModal")) {
        $("#loginModal").fadeOut();
      }
      });
      
      $("#loginBtn").click(function() {
        
        var redirecturl =  window.location.href;
      
       jQuery.ajax({
        url: "<?= $this->Html->url('/Pages/setsessionlogin/');?>", 
        data: {
          redirecturl: redirecturl
        },
        type: 'POST',    
        dataType: 'json',   
        success: function(data, textStatus, xhr) {
          if (data.success) {
            window.location.href = "https://homeworkguru.com/tutors/login"; 
          }
        }
       
      });
      
      });
      
      
      
      $("#signUpBtn").click(function() {
      window.location.href = "https://homeworkguru.com/tutors/myAccount";
      });
      });
      
      $(document).ready(function() {
      $('#comment-section').hide();
      
      $('.comment-icon').click(function(e) {
        e.preventDefault(); // Prevent default action of the link
        $('#comment-section').slideToggle(); // Toggle visibility of comment section
      });
      });
      
      
    </script>
  </body>
</html>
