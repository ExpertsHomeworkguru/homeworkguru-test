</br></br>
</br></br>
<style>
    .header-three .header-nav {
    height: 100px;
    padding-top: 5px;
}
.header-three .header-nav.add-header-three {
    border: 0;
    height: 100px;
    padding-top: 0;
    box-shadow: 0 4px 15px rgb(0 0 0/8%);
    transition-duration: .4s;
}
@media (max-width: 767.98px){
#mobile_btn {
    top: 41px;
}
</style>
<h2 style="text-align:center;"><?php if(!empty($sub_category_name)) { echo $sub_category_name." in ";} ?><?php echo $category_name;?></h2>
<div class="container p-5">
<div class="row">
 <?php if(!empty($product_data)){?>
 <?php $i=1; foreach($product_data as $row):
 $id=$row['Product']['id'];
 $tut_id=$row['Tutor']['id'];
 $photo=$row['Product']['product_thumbnail'];
 ?>
<div class="card col-12">
<div class="card-body">
<div class="mentor-widget">
<div class="user-info-left">
<div class="mentor-img">
    <?php if(!empty($row['Product']['product_thumbnail'])){ ?>
      <img src="<?php echo $this->webroot . 'img/images/productImage/' . $row['Product']['product_thumbnail']; ?>"
            class="img-fluid"
            alt="Product Image"
            style="height:200px;width:200px;">
      <?php } else { ?>
        <span>No Image</span>
    <?php }?>
</div>
<div class="user-info-cont">

<h4 class="usr-name"><a href="<?php echo $this->Html->url('/tutor-services/'.$id); ?>"><?php echo ucfirst($row['Product']['product_title']);?></a></h4>
<p class="mentor-type">Posted By: <a href="<?php echo $this->Html->url('/tutors/profile/tutor-'.$tut_id); ?>"><?php echo !empty($row['Tutor']['institute_name']) ? $row['Tutor']['institute_name'] : ucfirst($row['Tutor']['name']);?></a></p>

<div class="mentor-details">

<p class="mentor-type">Posted On: <?php $date=date('d-m-Y',strtotime($row['Product']['created_at']));
echo $date;
?></p>
</div>
</div>
</div>
<div class="user-info-right">
<div class="user-infos">
<ul>
<li><i class="fas fa-book-open"></i> <?php echo ucfirst($row['Product']['product_subject']);?></li>

<li><i class="far fa-money-bill-alt"></i><?php echo ucfirst($row['Product']['product_currency']);?><?php echo $row['Product']['product_price'];?></li>
</ul>
</div>
<div class="mentor-booking">
<form class="mt-4pt-2 text-muted" action="<?php echo Router::url(array('controller'=>'tutors', 'action'=>'schedulechat'))?>" method="post">                         
                                    <input type="hidden" id="product_id1" name="product_id" value="<?php echo $row['Product']['id']; ?>">
                                     <input type="hidden" id="product_type" name="product_type" value="<?php echo $row['Product']['product_type']; ?>">
                                     
                                    <input type="hidden" name="product_price" value="<?php echo $row['Product']['product_price']; ?>">
                                    <input type="hidden" name="product_currency" value="<?php echo $row['Product']['product_currency']; ?>">

                                    <input type="hidden" id="user_id" name="user_id" value="<?php echo $user_id; ?>">

                                    <input type="hidden" id="tutor_id" name="tutor_id" value="<?php echo $row['Product']['user_id']; ?>">  

                                    <button id="BuyNowUser" type="submit" class="btn btn-lg btn-block btn-primary btnAction">Buy Now</button>
                                </form>


</div>
</div>
</div>
</div>
</div>
 <?php $i++; endforeach;?>
 <?php } else { ?>
                <h4 style="text-align:center;">No Products Added!</h2>
            <?php } ?>
<div style="text-align:center">
<?php echo $this->Paginator->prev('« Previous'); ?>&nbsp&nbsp&nbsp&nbsp
<?php echo $this->Paginator->numbers(); ?>&nbsp&nbsp&nbsp&nbsp
<?php echo $this->Paginator->next('Next »'); ?> 
</div>
</div>

</div>

 <!-- start loginuser Modal -->
    <div id="loginModal" class="modals" style="display:none";>
      <div class="modal-contents">
        <span class="closes">&times;</span>
        <div class="logintutormodal">
          <h2>Please Log In or Sign Up</h2>
          <p class="modaltext">You need to log in or sign up to add comment.</p>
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
    
<script src="<?php echo $this->Html->url('/'); ?>assets/js/jquery-3.6.0.min.js"></script>
<script src="<?php echo $this->Html->url('/'); ?>assets/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo $this->Html->url('/'); ?>assets/js/script.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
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
