<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.3/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.3/dist/sweetalert2.min.js"></script>

<div class="container">
<div class="row justify-content-center">
<div class="col-xl-10">

<div class="card">
<div class="card-body">
<div class="mentor-widget">
<div class="user-info-left align-items-center">
<div class="mentor-img d-flex flex-wrap justify-content-center">
   
<div class="pro-avatar"> <div class="mentor-img">
<?php if(!empty($products['Product']['product_thumbnail'])){ 
$photo=$products['Product']['product_thumbnail'];
?>
<img src="<?php echo 'https://homeworkguru.com/img/images/productImage/'.$photo; ?>" class="img-fluid" alt="User Image" style="height:130px;width:160px;">
<?php }?>

</div></div>
<br>
<br>
<div class="rating text-center">
<i class="fas fa-star filled"></i>
<i class="fas fa-star filled"></i>
<i class="fas fa-star filled"></i>
 <i class="fas fa-star filled"></i>
<i class="fas fa-star"></i>
</div>
</div>
<?php 
    $tutorId = $products['Product']['user_id'];
    $tutorProfileUrl = "tutor-".$tutorId
?>
<div class="user-info-cont">
<h4 class="usr-name"><?php echo $products['Product']['product_title'];?></h4>
<p class="mentor-type"></p>
<div class="mentor-action">
    <p class="mentor-type social-title">Posted By : <a href="/tutors/profile/tutor-<?= $tutorId;?>"><?= $structuredData['s_data_seller_name'];?></a></p>
<!--<p class="mentor-type social-title">Contact Me</p>
<a href="javascript:void(0)" class="btn-blue">
<i class="fas fa-comments"></i>
</a>
<a href="#" class="btn-blue">
<i class="fas fa-envelope"></i>
</a>
<a href="javascript:void(0)" class="btn-blue" data-toggle="modal" data-target="#voice_call">
<i class="fas fa-phone-alt"></i>
</a>-->
</div>
</div>
</div>
<div class="user-info-right d-flex align-items-end flex-wrap">
<div class="hireme-btn text-center">
<span  id="currencyDisplay" class="hire-rate"><?php echo ucfirst($products['Product']['product_currency']);?> <?php echo $products['Product']['product_price'];?> 
<div id="error" style="color: red;"></div>
</span>


						        <!--<form id="buyNowForm" class="mt-4 pt-2 text-muted" action="<?php //echo $this->Url->build(['controller' => 'users', 'action' => 'viewproduct']); ?>" method="post">-->
						            <!--<div id="buyNowForm">-->
						             <?php  // echo $this->form->create('users', array('action' => 'viewproductpayment'));?>
						              
                                    <form class="mt-4pt-2 text-muted" action="<?php echo Router::url(array('controller'=>'tutors', 'action'=>'schedulechat'))?>" method="post">
                                        
						                <input type="hidden" id="product_id1" name="product_id" value="<?php echo $products['Product']['id']; ?>">
						                
						                 <input type="hidden" id="product_type" name="product_type" value="<?php echo $row['Product']['product_type']; ?>">
						            <input type="hidden" name="product_price" value="<?php echo $products['Product']['product_price']; ?>">
						            <input type="hidden" name="product_currency" value="<?php echo $products['Product']['product_currency']; ?>">
					                <input type="hidden" id="user_id" name="user_id" value="<?php echo $user_id; ?>">

                                    <input type="hidden" id="tutor_id" name="tutor_id" value="<?php echo $products['Product']['user_id']; ?>">
						            
						             
						                <!--<button id="BuyNowButton1" type="submit" class="btn btn-lg btn-block btn-primary btnAction">Buy Now</button>-->
						                
						                 <button id="BuyNowUser" type="submit" class="btn btn-lg btn-block btn-primary btnAction">Enroll Now</button>
						           
						        </form>
						        <!--</div>-->
</div>
</div>
</div>
</div>
</div>


<div class="card">
<div class="card-body custom-border-card pb-0">

<div class="widget about-widget custom-about mb-0">
<h4 class="widget-title">Course Title</h4>
<hr />
<p><?php echo $products['Product']['product_title'];?></p>
</div>

</div>
</div>

<div class="card">
<div class="card-body custom-border-card pb-0">
<div class="widget about-widget custom-about mb-0">
<h4 class="widget-title">Course SubTitle</h4>
<hr />
<p><?php echo $products['Product']['product_subtitle'];?></p>
</div>
</div>
</div>

<div class="card">
<div class="card-body custom-border-card pb-0">

<div class="widget about-widget custom-about mb-0">
<h4 class="widget-title">Course Description</h4>
<hr />
<p><?php echo $products['Product']['product_detail'];?></p>
</div>

</div>
</div>
<div class="card">
<div class="card-body custom-border-card pb-0">

<div class="widget education-widget mb-0">
<h4 class="widget-title">Course Details</h4>
<hr />
<div class="experience-box">
<ul class="experience-list profile-custom-list">
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Posted On</span>
<div class="row-result"><?php $date=date('d-m-Y',strtotime($products['Product']['created_at']));
echo $date;
?></div>
</div>
</div>
</li>
<!-- <li>
<div class="experience-content">
<div class="timeline-content">
<span>Product Type</span>
<div class="row-result"><?php //echo $products['Product']['product_type'];?></div>
</div>
</div>
</li> -->

<li>
<div class="experience-content">
<div class="timeline-content">
<span>Department</span>
<div class="row-result"><?php echo $department['Department']['name'];?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Stream</span>
<div class="row-result"><?php echo $stream['Stream']['name'];?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Subjects</span>
<div class="row-result"><?php echo $products['Product']['product_subject'];?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Grade</span>
<div class="row-result"><?php echo $grade['Grade']['name'];?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Language</span>
<div class="row-result"><?php echo $products['Product']['product_language'];?></div>
</div>
</div>
</li>

<li>
<div class="experience-content">
<div class="timeline-content">
<span>Course Level</span>
<div class="row-result"><?php echo $products['Product']['course_level'];?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Course Format</span>
<div class="row-result"><?php echo $products['Product']['course_format'];?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Total hours</span>
<div class="row-result"><?php echo $products['Product']['total_hours'];?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Number of classes</span>
<div class="row-result"><?php echo $products['Product']['number_of_classes'];?></div>
</div>
</div>
</li>
<li>
<div class="experience-content">
<div class="timeline-content">
<span>Start Date</span>
<div class="row-result"><?php echo date('d-m-Y', strtotime($products['Product']['start_date'])); ?></div>
</div>
</div>
</li>
<!-- <li>
<div class="experience-content">
<div class="timeline-content">
<span>End Date</span>
<div class="row-result"></div>
</div>
</div>
</li> -->

</ul>
</div>
</div>

</div>
</div>








</div>
</div>
</div>


<!-- start loginuser Modal -->
    <div id="loginModal" class="modals" style="display:none";>
      <div class="modal-contents">
        <span class="closes">&times;</span>
        <div class="logintutormodal">
          <h2>Please Log In or Sign Up</h2>
          <p class="modaltext">You need to log in or sign up to Buy Product.</p>
          <button id="loginBtn" class="modal-btn">Log In as Student</button>
          <button id="signUpBtn" class = "modal-btn">Sign Up as Student</button>
        </div>
      </div>
    </div>
    <style> 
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
    <!-- end loginuser Modal -->
<script data-cfasync="false" src="https://mentoring-html.dreamguystech.com/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="<?php echo $this->Html->url('/'); ?>assets/js/jquery-3.6.0.min.js"></script>
<script src="<?php echo $this->Html->url('/'); ?>assets/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo $this->Html->url('/'); ?>assets/js/script.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>    
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
	$(document).ready(function() {
    $("#payButton,#BuyNowButton1").click(function(e) {
        e.preventDefault();
      
        var user_id = $("#user_id").val();

        if(user_id.trim() !== ''){

     	var selectedCurrency = $('#currencyDisplay').text().trim();
 	 	var currencyCode = selectedCurrency.split(' ')[0];
 	 	var parts = selectedCurrency.split(/\s+/); 
        var amount = parts.pop();        
        if (currencyCode === '') {
            $('#error').text('Please select a currency');
            return;
        }        
        var totalAmount, options, url, postData;        
        if (this.id === "BuyNowButton1") {
            // Razorpay Button Logic
           	// var receipt_no = $("#receipt_no1").val();
            var tutor_id = $("#tutor_id").val();
            var currency_type = 'USD';
            var product_id = $("#product_id1").val();
            var getAmount = amount;
            var user_id = $("#user_id").val();
            
            totalAmount = getAmount * 100; // Amount in paise
           // totalAmount = 0.3; // Amount in paise
           
            options = {
                "key": "rzp_live_SDkY0IjREQxw7S", // your Razorpay Key Id
                "amount": totalAmount,
                "name": "Homework Guru",
                "description": "Product",
                //"image": "https://homeworkguru.com/assets/img/home.png",
                "handler": function (response) {
                    $.ajax({
                        url: '<?= $this->Html->url('/users/viewproductpayment');?>',
                        type: 'post',
                        dataType: 'json',
                        data: {
                            razorpay_payment_id: response.razorpay_payment_id,
                            totalAmount: totalAmount,
                            product_id: product_id,
                            user_id: user_id,
                            // receipt_no: receipt_no,
                             tutor_id: tutor_id,
                            currency_type: currency_type,
                        },
                        success: function (data) {
                            if (data == 1) {
                                Swal.fire({
                                    title: 'Thank You',
                                    text: 'Payment Successful!',
                                    icon: 'success'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.href = "<?= $this->Html->url('/tutors/dashboard');?>";
                                    }
                                });
                            } else {
                                Swal.fire({
                                    title: 'Sorry',
                                    text: 'Payment Failed!',
                                    icon: 'error'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.href = "<?= $this->Html->url('/tutors/dashboard');?>";
                                    }
                                });
                            }
                        }
                    });
                },
                "theme": {
                    "color": "#528FF0"
                }
            };
            var rzp1 = new Razorpay(options);
            rzp1.open();

        } else if (this.id === "BuyNowButton1") {
            // Buy Now Button Logic
            var form = $(this).closest('form');
            form.submit(); // Submit the form
        }
    } else {
            $("#loginModal").fadeIn();   
        } 
    });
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
            url: "<?= $this->Html->url('/users/setusersessionlogin/');?>", 
            data: {
              redirecturl: redirecturl
            },
            type: 'POST',    
            dataType: 'json',   
            success: function(data, textStatus, xhr) {
              if (data.success) {
                window.location.href = "https://homeworkguru.com/users/login"; 
              }
            }
           
          });
       
        });

        $("#signUpBtn").click(function() {
          window.location.href = "https://homeworkguru.com/users/signup";
        });
        
         $("#BuyNowUser").click(function(e) {
        e.preventDefault();
            var user_id = $("#user_id").val();

        if(user_id.trim() !== ''){
            var form = $(this).closest('form');
            form.submit(); // Submit the form
        }  else {
            $("#loginModal").fadeIn(); 

        }
    });
</script>