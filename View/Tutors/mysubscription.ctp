<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.3/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.3/dist/sweetalert2.min.js"></script>

<?php //$con = mysqli_connect("localhost", "root","", "homework"); 
require_once APP . 'Vendor/connection.php';
$tutorProfile = $this->Session->read('User');
$t_id=$tutorProfile['Tutor']['id'];
$result1 = mysqli_query($con, "SELECT *  FROM tutors  where id=$t_id");
            $row1 = mysqli_fetch_array($result1);
            $subscription=$row1['subscription'];
                $email=$row1['email'];
$result2 = mysqli_query($con, "SELECT receipts_no  FROM masters  where id=1");
            $row2 = mysqli_fetch_array($result2);
            $receipt_no=$row2['receipts_no'];
$result3 = mysqli_query($con, "SELECT subscription_plan, expiry_date, currency_type  FROM tutor_subscriptions  where tutor_id=$t_id");
            $row3 = mysqli_fetch_array($result3);
            //echo "<pre>";print_r($row3);die;
            if(!empty($row3)){
            $pur_plan_type=$row3['subscription_plan'];
            $subscription_expiry_date=$row3['expiry_date'];
            $currency_type = $row3['currency_type'];
        
            }
$result4 = mysqli_query($con, "SELECT *  FROM tutor_basics  where tutor_id=$t_id");
            $row4 = mysqli_fetch_array($result4);
            if(!empty($row4)){
            $basic_plan_date=$row4['date'];
        
            }
?>


<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>

    $(document).ready(function() {
    
    $("#payButton, #payButton1").click(function(e) {
        if (this.id === "payButton1") {
        var receipt_no =  $("#receipt_no1").val();
        var tutor_id =  $("#tutor_id1").val();
        var currency_type =  $("#currency_type1").val();
        var plan_type =  $("#plan_type1").val();
        var product_id =  $("#product_id1").val();
        var getAmount = 350;
        var useremail =  $("#email1").val();
      }
        
        var totalAmount = getAmount * 100;
        var options = {
                    "key": "rzp_live_SDkY0IjREQxw7S", // your Razorpay Key Id
                    "amount": totalAmount,
                    "name": "Homework Guru",
                    "description": "Subscription Plan",
                    "image": "https://homeworkguru.com/assets/img/home.png",
                    "handler": function (response){
                    $.ajax({
                            url: '<?= $this->Html->url('/tutors/buy-subscription/');?>',
                            type: 'post',
                            dataType: 'json',
                            data: {
                                    razorpay_payment_id: response.razorpay_payment_id , totalAmount : totalAmount ,product_id : product_id ,useremail : useremail,receipt_no : receipt_no,tutor_id : tutor_id, currency_type : currency_type,plan_type : plan_type,
                                  }, 
                            success: function (data) 
                            {
                                if(data==1){
                                    Swal.fire({
                                    title: 'Thank You',
                                    text: 'Payment Successfull!',
                                    icon: 'success'
                                }).then((result) => {
                                if (result.isConfirmed) {
                                  window.location.href = "<?= $this->Html->url('/tutors/dashboard#currentsub');?>";
                                }
                              });
                                }else{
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
        e.preventDefault();
});

  $("#ajaxButton").click(function () {
        $.ajax({
          url: '/tutors/buyBasics/', // Replace with your actual URL
          type: 'GET',
          dataType: 'json',
          success: function (response) {
            // Handle the successful response here
           Swal.fire({
                                    title: 'Thank You',
                                    text: 'Basic Plan Activated!',
                                    icon: 'success'
                                }).then((result) => {
                                    console.log('result',result);
                                    debugger
                                //if (result.isConfirmed) {
                                  window.location.href = "<?= $this->Html->url('/tutors/dashboard');?>";
                                //}
                              });
          },
          error: function (xhr, status, error) {
            // Handle any errors here
            Swal.fire({
                                title: 'Sorry',
                                text: 'Failed!',
                                icon: 'error'
                                 }).then((result) => {
                                //if (result.isConfirmed) {
                                  window.location.href = "<?= $this->Html->url('/tutors/dashboard#currentsub');?>";
                                //}
                              });
          }
        });
      });
   
});

    
</script>

<!--Api Code--->
<style>
.razorpay-payment-button {
    padding: 10px;
    background-color: #5A9E6F;
    color: #fff;
    border: 0;
    height: 40px;
    width: 100px;
}

.normal-button {
    padding: 10px;
    background-color: #007bff;
    color: #fff;
    border: 0;
    height: 40px;
    width: 100px;
}
</style>
<script>
$(document).ready(function() {
   
});
 
    
    function currencyType1(type){
        var currencyVal = type;
         const example = document.getElementById("currencyval1");
        if(currencyVal == "INR"){
       document.getElementById('razorpay1').style.display = 'block'; 
        document.getElementById('paypal1').style.display = 'none';  
        example.innerHTML = '<span class="strike-through"><s> ₹500</s></span><span class="price">₹350</span>';
        }
        else{
        document.getElementById('paypal1').style.display = 'block';  
        document.getElementById('razorpay1').style.display = 'none';  
        var amountInput = document.getElementById("payamount1");
        var currency_code = document.getElementById("currency_code1");
             if(currencyVal == "USD"){
                  amountInput.value = 4.22;
                currency_code.value = 'USD';
                example.innerHTML = '<span class="strike-through"><s> $6.03</s></span><span class="price">$4.22</span>';  
             }
             if(currencyVal == "CAD"){
                  amountInput.value = 5.67;
                currency_code.value = 'CAD';
                  example.innerHTML = '<span class="strike-through"><s> $8.10</s></span><span class="price">$5.67</span>';
             }
             if(currencyVal == "AED"){
                 amountInput.value = 4.22;
                currency_code.value = 'USD';
                example.innerHTML = '<span class="strike-through"><s> $6.03</s></span><span class="price">$4.22</span>';  
             }    
        }
    }
</script>

<!--Pricing Table START HERE by RAJ--> 

<!-- New Code By Raj -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
    integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    .form-check {
        position: relative;
        display: block;
        padding-left: 0;
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
    }

    .pop-effect {
        animation: pop 2s ease-in-out infinite;
    }

    @keyframes pop {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(0.9);
        }

        100% {
            transform: scale(1);
        }
    }

    .form-check-label {
        cursor: pointer;
        transition: background-color 0.3s ease;
        /* border: 2px solid #007bff; */
        border-radius: 10px;
        background: linear-gradient(to right, #007bff, #00bfff);
        padding: 10px;
        display: block;
        text-align: center;
    }

    .form-check-label:hover {
        background: linear-gradient(to right, #00bfff, #007bff);
    }

    /* .form-check-input {
      display: none;
    } */

    .plan-content {
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
    }

    .plan-name {
        font-size: 35px;
        color: #007bff;
        font-weight: 800;
        font-family: 'Open Sans', Georgia, "Times New Roman", Times, serif, sans-serif;
        margin-bottom: 10px;
        text-align: start;
    }

    .plan-subheading {
        font-size: 20px;
        color: #000000;
        margin-bottom: 10px;
        font-weight: 500;
        text-align: start;
        margin-top: 0.5rem;
    }

    .benefits-list {
        list-style-type: none;
        padding-left: 0;
        text-align: start;
        color: #000000;
    }

    .benefits-list li {
        position: relative;
        /* padding-left: 30px; */
        margin-bottom: 8px;
    }

    /* .benefits-list li::before {
      content: "\2713";
      position: absolute;
      left: 0;
      color: #ffffff;
    } */

    .price {
        font-size: 34px;
        padding-left: 1rem;
        font-family: 'Open Sans', Georgia, "Times New Roman", Times, serif, sans-serif;
        font-weight: 800;
        color: #000000;
    }

    .strike-through {
        text-decoration: line-through;
        font-size: 14px;
        color: #000000;
        font-weight: 800;
    }

    .plan-pricing {
        text-align: start;
    }

    .plan-duration {
        font-size: 16px;
        text-align: start;
        color: #000000;
    }

    input[type=checkbox],
    input[type=radio] {
        box-sizing: border-box;
        padding: 0;
        height: 40px;
        width: 40px;
        position: absolute;
        top: -10px;
    }

    /* common */
    .ribbon {
        width: 150px;
        height: 150px;
        overflow: hidden;
        position: absolute;
    }

    .ribbon::before,
    .ribbon::after {
        position: absolute;
        z-index: -1;
        content: '';
        display: block;
        border: 5px solid #da1647;
    }

    .ribbon span {
        position: absolute;
        display: block;
        width: 225px;
        padding: 15px 0;
        background-color: #b61820;
        box-shadow: 0 5px 10px rgba(0, 0, 0, .1);
        color: #fff;
        font: 700 18px/1 'Lato', sans-serif;
        text-shadow: 0 1px 1px rgba(0, 0, 0, .2);
        text-transform: uppercase;
        text-align: center;
    }

    /* top right*/
    .ribbon-top-right {
        top: -10px;
        right: -10px;
    }

    .ribbon-top-right::before,
    .ribbon-top-right::after {
        border-top-color: transparent;
        border-right-color: transparent;
    }

    .ribbon-top-right::before {
        top: 0;
        left: 0;
    }

    .ribbon-top-right::after {
        bottom: 0;
        right: 0;
    }

    .ribbon-top-right span {
        left: -25px;
        top: 30px;
        transform: rotate(45deg);
    }
</style>
<div class="container mt-5">
    <form id="selectionForm" class="pt-4 pb-4">
        <div class="row">
            <aside class="col-lg-4">
                <div class="box-detail contactForm" id='contactFormMain'>
                    <?php echo $this->element('inc/leftNav');?>
                </div>
            </aside>
            <div class="col-lg-8">
                <section class="section testimonial-two" id="pricing">
                    <div class="container">
                        <div class="section-header h-three text-center aos aos-init" data-aos="fade-up">
                            <h2>Best Pricing Package</h2></br>
                              <h4 style="color:#525FA4; font-size:18px!important;">Homework Guru is a marketing platform and by subscribing to a paid subscription we will maximize your exposure to as many students as possible.</h4>
                              <h3 style="color:red;">
                              <?php 
                              
                                /*$today = new DateTime(); // current date
                                $expiryDate = new DateTime($subscription_expiry_date);
                                
                                // 2 months before expiry
                                $warningDate = (clone $expiryDate)->modify('-2 months');
                                
                                if ($today > $expiryDate) {
                                    echo "❌ Your subscription plan has expired.";
                                } elseif ($today >= $warningDate) {
                                    echo "⚠️ Your subscription plan is going to expire on "
                                         . $expiryDate->format('d M Y') . ". Please renew soon.";
                                }*/
                              ?>
                              
                              </h3>
                        </div>
                        <div class="row pricing-row-ui">
                            <div class="col-12 col-md-6" data-aos="fade-right" data-aos-duration="1000">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="divSelection" id="div1"
                                        value="1" checked>
                                    <label class="form-check-label btn btn-light btn-block mb-3 flick1" for="div1">
                                        <div class="plan-content" id="div1Content">
                                            <div class="ribbon ribbon-top-right"><span><i class="fa-solid fa-heart"></i>Premium</span></div>
                                            <h2 class="plan-name">Gold</h2>
                                            <p class="plan-subheading">Benefits:</p>
                                            <ul class="benefits-list">
                                                <li><i class="fa-solid fa-check" style="color: #05aa1b;"></i> Access Student Leads from Over 50 Countries
                                                </li>
                                                <li><i class="fa-solid fa-check" style="color: #05aa1b;"></i> Connect Directly with Students
                                                </li>
                                                <li><i class="fa-solid fa-check" style="color: #05aa1b;"></i> Apply to Unlimited Teaching Job Opportunities</li>
                                                 <li><i class="fa-solid fa-check" style="color: #05aa1b;"></i> Apply to formal School and College jobs</li>
                                                <li><i class="fa-solid fa-check" style="color: #05aa1b;"></i> Sell Digital Products and Services Seamlessly </li>
                                                <li>
                                                    <i class="fa-solid fa-check" style="color: #05aa1b;"></i>
                                                    Respond to Demo requests from students
                                                </li>
                                                <li>
                                                    <i class="fa-solid fa-check" style="color: #05aa1b;"></i> 
                                                    Answer Student Questions and Earn
                                                </li>
                                                <li>
                                                    <i class="fa-solid fa-check" style="color: #05aa1b;"></i> 
                                                    Set Your Own Price for Document Editing (No Commission Fees)
                                                </li>
                                                <li>
                                                    <i class="fa-solid fa-check" style="color: #05aa1b;"></i> 
                                                    Rank Higher Among Tutors with Outstanding Performance
                                                </li>
                                                <li>
                                                    <i class="fa-solid fa-check" style="color: #05aa1b;"></i> 
                                                    Get Verified to Build Credibility and Earn More
                                                </li>
                                                <li>
                                                    <i class="fa-solid fa-check" style="color: #05aa1b;"></i>
                                                    Get discovered by students around you. We will rank you using accurate latitude-longitude location data to match you with learners in your exact neighbourhood.
                                                </li>

                                            </ul>
                        
                      
                        <!--<div class="currency-select-wrapper mt-2">-->
                        <!--    <label class="form-check currency-card" for="curr-1">-->
                        <!--        <input class="form-check-input" type="radio" name="flexRadioDefault" id="curr-1">-->
                        <!--        <label class="form-check-label" for="curr-1">-->
                        <!--            ₹350-->
                        <!--        </label>-->
                        <!--    </label>-->
                        <!--    <label class="form-check currency-card" for="curr-2">-->
                        <!--        <input class="form-check-input" type="radio" name="flexRadioDefault" id="curr-2">-->
                        <!--      <label class="form-check-label" for="curr-2">-->
                        <!--        $4.22-->
                        <!--      </label>-->
                        <!--    </label>-->
                        <!--    <label class="form-check currency-card" for="curr-3">-->
                        <!--        <input class="form-check-input" type="radio" name="flexRadioDefault" id="curr-3">-->
                        <!--      <label class="form-check-label" for="curr-3">-->
                        <!--        CAD 5.67-->
                        <!--      </label>-->
                        <!--    </label>-->
                        <!--    <label class="form-check currency-card" for="curr-4">-->
                        <!--        <input class="form-check-input" type="radio" name="flexRadioDefault" id="curr-4">-->
                        <!--      <label class="form-check-label" for="curr-4">-->
                        <!--       AED (UAE) 25-->
                        <!--      </label>-->
                        <!--    </label>-->
                        <!--</div>-->
                        
                      
                        
                         <form class="mt-4 pt-2 text-muted" action="">
                            <div class="currency-select-wrapper mt-2">
                                <label class="form-check currency-card" for="curr-1">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="curr-1" value="INR" onchange="currencyType1(this.value);" <?php echo ($currency_type=='INR') ? "checked" : ""; ?>>
                                    <span class="form-check-label">₹350</span>
                                </label>
                                <label class="form-check currency-card" for="curr-2">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="curr-2" value="USD" onchange="currencyType1(this.value);" <?php echo ($currency_type=='USD') ? "checked" : ""; ?>>
                                    <span class="form-check-label">$4.22</span>
                                </label>
                                <label class="form-check currency-card" for="curr-3">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="curr-3" value="CAD" onchange="currencyType1(this.value);" <?php echo ($currency_type=='CAD') ? "checked" : ""; ?>>
                                    <span class="form-check-label">CAD 5.67</span>
                                </label>
                                <label class="form-check currency-card" for="curr-4">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="curr-4" value="AED" onchange="currencyType1(this.value);" <?php echo ($currency_type=='AED') ? "checked" : ""; ?>>
                                    <span class="form-check-label">AED (UAE) 25</span>
                                </label>
                            </div>
                        </form>
                        
                                    <!--<form class="mt-4 pt-2 text-muted" action="">-->

                                       
                                    <!--    <select class="form-select form-control" aria-label="Default select example" onchange="currencyType1(this.value);">-->
                                    <!--        <option value="INR">₹ Indian Rupee      </option>-->
                                    <!--        <option value="USD">$ US Dollar        </option>-->
                                    <!--        <option value="CAD">$ Canadian              Dollar</option>-->
                                    <!--        <option value="AED">د.إ UAE Dirham      </option>-->
                                    <!--    </select>-->
                                    <!--</form>-->
                                            
                                            <div class="plan-pricing" id="currencyval1">
                                                <span class="strike-through">₹500</span> <span
                                                    class="price">₹350</span>
                                            </div>
                                            <div class="plan-duration">One Time</div>
                                             <div class="mt-4 pt-3">

                                             <!----PAYU START----->
                                             <div id="razorpay1">
                                                <?php if((!empty($pur_plan_type)) && ($pur_plan_type == 'Gold')){ ?>
                                                      <a class="btn btn-lg btn-block btn-success"href="#" >Activated</a>
                                                <?php }else { ?>
                                                          <form action='https://secure.payu.in/_payment' method='post'>
                                                            <!--<form id="payuForm" action="https://test.payu.in/_payment" method="POST">-->
                                                            <input type="hidden" name="key" value="<?php echo $key; ?>" />
                                                            <input type="hidden" name="txnid" value="<?php echo $txnid; ?>" />
                                                            <input type="hidden" name="productinfo" value="<?php echo $productinfo; ?>" />
                                                            <input type="hidden" name="amount" value="<?php echo $amount; ?>" />
                                                            <input type="hidden" name="email" value="<?php echo $my_email; ?>" />
                                                            <input type="hidden" name="firstname" value="<?php echo $firstname; ?>" />
                                                            <input type="hidden" name="lastname" value="" />
                                                            <input type="hidden" name="surl" value="<?php echo $surl; ?>" />
                                                            <input type="hidden" name="furl" value="<?php echo $furl; ?>" />
                                                            <input type="hidden" name="phone" value="<?php echo $phone; ?>" />
                                                            <input type="hidden" name="hash" value="<?php echo $hash_value; ?>" />
                                                            <button type="submit" class="btn btn-lg btn-block btn-primary ">Activate Plan</button>
                                                      </form>
                                                <?php } ?>
                                             </div>
                                            <!----PAYU ENDS----->

                    <div id="razorpay1_OLD" style="display:none">
                        <?php   echo $this->form->create('Tutor', array('action' => 'mysubscription'));?>
                        <!-- Any extra fields to be submitted with the form but not sent to Razorpay -->
                        <input type="hidden" name="receipt_no1" value="<?php echo $receipt_no; ?>" id="receipt_no1">
                        <input type="hidden" name="tutor_id1" value="<?php echo $t_id; ?>" id="tutor_id1">
                        <input type="hidden" name="email1" value="<?php echo $email; ?>" id="email1">
                        <input type="hidden" name="amount1" value="350" id="amount1">
                        <input type="hidden" name="currency_type1" value="<?php echo "INR"; ?>" id="currency_type1">
                        <input type="hidden" name="plan_type1" value="Gold"  id="plan_type1">
                        <input type="hidden" name="product_id1" value="HG2" id="product_id1" >
                        <?php    if((!empty($pur_plan_type)) && ($pur_plan_type == 'Gold')){ ?>
                        <a  class="btn btn-lg btn-block btn-success"href="#" >Activated</a>
                        <?php }else { ?>
                        <button id="payButton1" class="btn btn-lg btn-block btn-primary btnAction">Activate Plan</button>
                        <?php } ?>
                    </form>
                    
                    </div>
                    
                    
                     <div id="paypal1" style="display:none;">
                    
                  <?php
  $paypalUrl='https://www.sandbox.paypal.com/cgi-bin/webscr';
  $paypalId='sb-cun9227299561@business.example.com';
?>
                    <?php
                        //$paypalUrl = 'https://www.paypal.com/cgi-bin/webscr'; // Live PayPal URL
                        //$paypalId = 'support@homeworkguru.com'; // Your PayPal business email
                        //$merchantId = 'HFJ97SFHGGEFY'; // Your Merchant ID
                    ?>
                                    <form action="<?php echo $paypalUrl; ?>" method="post" name="frmPayPal1">

                    <div class="panel price panel-red">
                            <input type="hidden" name="business" value="<?php echo $paypalId; ?>">
                            <input type="hidden" name="receipt_no" value="<?php echo $receipt_no; ?>" id="receipt_no">
                            <input type="hidden" name="tutor_id" value="<?php echo $t_id; ?>" id="tutor_id">
                            <input type="hidden" name="email" value="<?php echo $email; ?>" id="email">
                            <input type="hidden" name="cmd" value="_xclick">
                            <input type="hidden" name="amount"  id="payamount1">
                            <input type="hidden" name="item_name"  value="Gold">
                            <input type="hidden" name="currency_code"  id="currency_code1">
                            <input type="hidden" name="item_number" value="HG2" id="item_no" >
                            <input type="hidden" name="cancel_return" value="https://homeworkguru.com/tutors/mysubscription">
                            <input type="hidden" name="return" value="https://homeworkguru.com/tutors/mysubscription">  
                            
                    
                        <div class="panel-footer">
                            <?php    if((!empty($pur_plan_type)) && ($pur_plan_type == 'Gold')){ ?>
                                <a  class="btn btn-lg btn-block btn-success"href="#" >Activated</a>
                            <?php }else { ?>
                                <button class="btn btn-lg btn-block btn-danger" href="#">Activate Plan</button>
                            <?php } ?>
                        </div>
                    </div>
                </form>
                        
                    </div>
                    </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            <div class="col-12 col-md-6" data-aos="fade-left" data-aos-duration="1000">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="divSelection" id="div2"
                                        value="2">
                                    <label class="form-check-label btn btn-light btn-block mb-3 flick2" for="div2">
                                        <div class="plan-content" id="div2Content">
                                            <h2 class="plan-name">Basic</h2>
                                            <p class="plan-subheading">Benefits:</p>
                                            <ul class="benefits-list">
                                               <li><i class="fa-solid fa-xmark" style="color: #e50f3f;"></i> Respond to Student Enquiries
                                                </li>
                                                <li><i class="fa-solid fa-xmark" style="color: #e50f3f;"></i> Demo Requests from Students
                                                </li>
                                                <li><i class="fa-solid fa-xmark" style="color: #e50f3f;"></i> Rank Higher Among Other Tutors</li>
                                                <li><i class="fa-solid fa-xmark" style="color: #e50f3f;"></i> Become a Top Tutor Partner and Earn More</li>
                                        
                                            </ul>
                                            <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br>
                                            <select class="form-select form-control" id="currencyVal"
                                                aria-label="Default select example"
                                                onchange="currencyType(this.value);" style="visibility:hidden;" disabled>
                                                <option value="INR">₹ Indian Rupee</option>
                                                <option value="USD">$ US Dollar</option>
                                                <option value="CAD">$ Canadian Dollar</option>
                                                <option value="UAE">د.إ UAE Dirham</option>
                                            </select>
                                            <div class="plan-pricing">
                                                <span class="strike-through">$0</span> <span
                                                    class="price">Free</span>
                                            </div>
                                            <div class="plan-duration">Always</div>
                                                <div class="mt-4 pt-3">
                                                    <?php if(empty($pur_plan_type)) { ?>
                                                        <?php if((!empty($basic_plan_date))){ ?>
                                                            <a  class="btn btn-lg btn-block btn-success"href="dashboard" >Activated</a>
                                                        <?php }else { ?>
                                                        <!--<button class="btn btn-lg btn-block btn-primary" id="ajaxButton">Activate Plan</button>-->
                                                            <a class="btn btn-lg btn-block btn-primary" id="ajaxButton" style="color:#fff">Activate Plan</a>
                                                        <?php }?>
                                                    <?php }?>
                                                </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!--<button type="button" class="btn btn-primary btn-block" onclick="submitSelection()">Submit</button>-->
            </div>
        </div>
    </form>
</div>
<!-- New Code By Raj -->

<style>
        .pricing-box {
            /* -webkit-box-shadow: 0px 5px 30px -10px rgba(0, 0, 0, 0.1);
      box-shadow: 0px 5px 30px -10px rgba(0, 0, 0, 0.1); */
            padding: 35px 50px;
            border-radius: 20px;
            position: relative;
            margin: 20px;
            border: 2px solid black;
            transition: transform 0.3s ease;
            background-color: white;
        }

        .pricing-box:hover {
            /* Your styles for .pricing-box when hovered */
            transform: scale(1.02);
            /* Scale the div up by 10% */
            /* You can add more styles like changing text color, adding shadows, etc. */
        }

        

        .pricing-box .plan {
            font-size: 34px;
        }

        .pricing-badge {
            position: absolute;
            top: 0;
            z-index: 999;
            right: 0;
            width: 100%;
            display: block;
            font-size: 15px;
            padding: 0;
            overflow: hidden;
            height: 100px;
        }

        .pricing-badge .badge {
            float: right;
            -webkit-transform: rotate(45deg);
            transform: rotate(45deg);
            right: -67px;
            top: 17px;
            position: relative;
            text-align: center;
            width: 200px;
            font-size: 13px;
            margin: 0;
            padding: 7px 10px;
            font-weight: 500;
            color: #ffffff;
            background: #fb7179;
        }

        .mb-2,
        .my-2 {
            margin-bottom: .5rem !important;
        }

        p {
            line-height: 1.7;
        }

        .plan-name {
            font-size: 35px !important;
        }

        .plan-banefits {
            font-size: 20px;
            font-weight: 500;
        }
        /* Custom styles for the carousel controls */
.carousel-control-prev, .carousel-control-next {
  background-color: white; /* White background */
  border: none; /* Remove border */
  border-radius: 50%; /* Make it a circle */
  width: 40px; /* Adjust the size as needed */
  height: 40px; /* Adjust the size as needed */
  line-height: 40px; /* Center the icon vertically */
  color: black; /* Black icon color */
  border-radius: 25px;
  position: absolute; /* Position the buttons absolutely */
  top: 50%; /* Center vertically */
  transform: translateY(-50%); /* Center vertically */
}

/* Custom styles for the carousel control icons */
.carousel-control-prev-icon, .carousel-control-next-icon {
  background-color: black; /* Black background for the icon */
  color: white; /* White icon color */
  border-radius: 25px;
}
    </style>
    
<!--Pricing Table END HERE by RAJ-->    





<!--CheckOut START HERE by RAJ-->


    

<style>
        /*.paypage {*/
        /*    background-color: #e6ebf4*/
        /*}*/

        .paypage .card {
            border: none;
            border-radius: 8px;
            box-shadow: 5px 6px 6px 2px #e9ecef
        }

        .paypage .heading {
            font-size: 23px;
            font-weight: 00
        }

        .paypage .text {
            font-size: 16px;
            font-weight: 500;
            color: #b1b6bd
        }

        .paypage .pricing {
            border: 2px solid #304FFE;
            background-color: #f2f5ff
        }

        .paypage .business {
            font-size: 20px;
            font-weight: 500
        }

        .paypage .plan {
            color: #aba4a4
        }

        .paypage .dollar {
            font-size: 16px;
            color: #6b6b6f
        }

        .paypage .amount {
            font-size: 35px;
            font-weight: 500
        }

        .paypage .year {
            font-size: 15px;
            color: #6b6b6f;
            margin-top: 8px
        }

        .paypage .detail {
            font-size: 22px;
            font-weight: 500
        }

        .paypage .cvv {
            height: 44px;
            width: 73px;
            border: 2px solid #eee
        }

        .paypage .cvv:focus {
            box-shadow: none;
            border: 2px solid #304FFE
        }

        .paypage .email-text {
            height: 55px;
            border: 2px solid #eee
        }

        .paypage .email-text:focus {
            box-shadow: none;
            border: 2px solid #304FFE
        }

        .paypage .payment-button {
            height: 70px;
            font-size: 20px
        }

        .paypage .ml-4 {
            margin-left: 10px;
        }
    </style>

<!--CheckOut END HERE by RAJ-->

    
    
    
    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

