<form name="_xclick" action="https://www.paypal.com/cgi-bin/webscr" method="post" onclick="return clickPrice();">
		 <?php  $grades	=	array('1'=>'Sophomore','2'=>'Junior','3'=>'Senior','4'=>'College','5'=>'University','6'=>'Graduation','7'=>'Doctoral Program/Dphil');?>
<div class="box bgwhttrans shd p3 brdot brdrd3px mrgauto ml4 w784">
        <div class="w100p bggry">
        
        <div class="title ff2 bg_tlt">List of packages for <?php echo $subject; ?>&nbsp; Grade <?php echo $grade;?>&#13;
        
            <!-- title close-->
          </div>
        
          <!-- box start close-->
          <div class="frmbx" id="formbx">
            <div class="fl mr1 w100p">

			  <div class="cb2"></div>

      <div class="fl w100p">
             
			    <div class="fmb fl pl6">
                <div class="input select">
<?php 	echo $this->Form->input('Buy.grades', array(    'options' => array( $grades),'selected'=>$grade,
												 'empty' => 'Select Grade','label' => false,'type' => 'select','class'=>'inptbx  fl inptbx2'
												));?></div>				
              </div>
              
              
              
              <div class="fmb fl ml4">
                <div class="input select"><?php   echo $this->form->text('Buy.subject',array('class'=>'inptbx  fl inptbx2','title'=>'Suggest Subject', 'value'=>$subject));?>
</div>				<div class="udarw1"></div>
              </div>
			 
			 
              </div>
              <div class="cb2"></div>
              
			  <div class="w100p fl">
			  
			  <ul class="plan">
			  
			  <li class="posrel">
			  
			  <h3 class="txtalgcnt pt1">1 Hour charge $20</h3>
			  <div class="cb2"></div>
				<input type="radio"  name="data[Buy][price]" value="20"  style="display:none" disabled="disabled" />
				<span id="msg_20" class="pick">Pick for</span>
			  	<span class="chkbutton" onclick="setPrice(20);" id="chkbutton_20">$ 20</span>
			  </li>
			 
			 <li class="posrel">
			  
			  <h3 class="txtalgcnt pt1">5 Hour charge $90</h3>
			  <div class="cb2"></div>
			  		<span id="msg_90" class="pick">Pick for</span>
			        <span class="chkbutton" onclick="setPrice(90);" id="chkbutton_90">$ 90</span>
					<input type="radio"  name="data[Buy][price]" value="90" onclick="setPrice(this.value);" disabled="disabled" style="display:none"/>
			  </li>
			  
			  <li class="posrel">
			  
			  <h3 class="txtalgcnt pt1">10 Hours charge $180</h3>
			  <div class="cb2"></div>
			  	<span id="msg_180" class="pick">Pick for</span>
			    <span class="chkbutton" onclick="setPrice(180);" id="chkbutton_180">$ 180</span>     
				<input type="radio"  name="data[Buy][price]" value="180" onclick="setPrice(this.value);" disabled="disabled" style="display:none"/>
			  </li>
			  
			  <li class="posrel">
			  
			  <h3 class="txtalgcnt pt1">50 Hour charge $900</h3>
			  <div class="cb2"></div>
			  	<span id="msg_900" class="pick">Pick for</span>
			    <span class="chkbutton" onclick="setPrice(900);" id="chkbutton_900">$ 900</span>     
				<input type="radio"  name="data[Buy][price]" value="900" checked="checked" disabled="disabled" onclick="setPrice(this.value);" style="display:none"/>
			  </li>
			  </ul>
			       <div class="cb"></div> 
			  </div>
              	<input type="hidden" name="cmd" value="_xclick">
				<input type="hidden" name="business" value="vaibhavattree@gmail.com">
				<input type="hidden" name="currency_code" value="USD">
				<input type="hidden" name="item_name" id="item_name" value="<?php echo $subject." &nbsp;".$grade?>">
				<input type="hidden" name="amount" value="" id="amount">
				<input type="hidden" name="return" id="return" value="http://www.homeworkgusru.com/buyNow" />
             <input type="image" src="http://www.paypalobjects.com/en_US/i/btn/btn_buynow_LG.gif" border="0"  align="right" name="submit" alt="Make payments with PayPal - it's fast, free and secure!">              <div class="cb"></div>
            </div>
            <div class="cb"></div>
          </div>
          <div class="cb"></div>
        </div>
        <div class="cb"></div>
      </div>
	      <input type="hidden" id="radio-previous" name="radio-previous" />

<?php   echo $this->form->end();?>
<script type="text/javascript">
    var clicks = new Array();
    clicks[0] = '' //default
 
function setPrice(price)
{	var grades	=	$("#BuyGrades option:selected").text();
	var subject	=	$("#BuySubject").val();
	var itemname	=	subject+"  "+grades;
	$("#chkbutton_"+price).css('color','red');
	clicks.push(price) 
       $('#radio-previous').val(clicks[clicks.length-2])
       var previous	=	$('#radio-previous').val();
	   var current	=	price;
	
	$("#amount").val(price);
	$("#item_name").val(itemname);
	if(price)
		$("#msg_"+price).text('Picked for');
	if(previous)
		$("#msg_"+previous).text('Pick for');
	if(price){
		$.ajax({
						type: "POST",
						url: "userTransaction",
						data: { price: price, subject: subject,grades: $("#BuyGrades option:selected").val() }
						}).done(function( msg ) {
						//alert( "Data Saved: " + msg );
		});
	}
}

function clickPrice(){
	var price	=	$("#amount").val();
	if(price=="")
	{
		alert("Please choose packeg.");
		return false;
	}
	return true;
	
}
</script>


