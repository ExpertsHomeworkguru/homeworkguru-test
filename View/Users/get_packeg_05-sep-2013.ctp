<form name="_xclick" action="https://www.paypal.com/cgi-bin/webscr" method="post">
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
			  
			  <h3 class="txtalgcnt pt1">1 hour charge $20</h3>
			  <div class="cb2"></div>
			         <input type="button" class="btn p2 w100 fr"  value="Update Price" style="display:none"/>
<input type="radio"  name="data[Buy][price]" value="20" onclick="setPrice(this.value);" />
			  </li>
			 
			 <li class="posrel">
			  
			  <h3 class="txtalgcnt pt1">5 Hour charge $90</h3>
			  <div class="cb2"></div>
			         <input type="button" class="btn p2 w100 fr"  value="Update Price" style="display:none"/>
<input type="radio"  name="data[Buy][price]" value="90" onclick="setPrice(this.value);"/>
			  </li>
			  
			  <li class="posrel">
			  
			  <h3 class="txtalgcnt pt1">10 Hours charge $180</h3>
			  <div class="cb2"></div>
			         <input type="button" class="btn p2 w100 fr"  style="display:none" value="Update Price"/>
<input type="radio"  name="data[Buy][price]" value="180" onclick="setPrice(this.value);"/>
			  </li>
			  
			  <li class="posrel">
			  
			  <h3 class="txtalgcnt pt1">50 Hour charge $900</h3>
			  <div class="cb2"></div>
			         <input type="button" class="btn p2 w100 fr"  style="display:none" value="Update Price"/>
<input type="radio"  name="data[Buy][price]" value="900" checked="checked" onclick="setPrice(this.value);"/>
			  </li>
			  </ul>
			       <div class="cb"></div> 
			  </div>
              	<input type="hidden" name="cmd" value="_xclick">
				<input type="hidden" name="business" value="vaibhavattree@gmail.com">
				<input type="hidden" name="currency_code" value="USD">
				<input type="hidden" name="item_name" id="item_name" value="<?php echo $subject." &nbsp;".$grade?>">
				<input type="hidden" name="amount" value="900" id="amount">
				<input type="hidden" name="return" id="return" value="http://www.homeworkgusru.com/buyNow" />
             <input type="image" src="http://www.paypalobjects.com/en_US/i/btn/btn_buynow_LG.gif" border="0"  align="right" name="submit" alt="Make payments with PayPal - it's fast, free and secure!">              <div class="cb"></div>
            </div>
            <div class="cb"></div>
          </div>
          <div class="cb"></div>
        </div>
        <div class="cb"></div>
      </div>
<?php   echo $this->form->end();?>
<script type="text/javascript">
function setPrice(price)
{	var grades	=	$("#BuyGrades option:selected").text();
	var subject	=	$("#BuySubject").val();
	var itemname	=	subject+"  "+grades;
	$("#amount").val(price);
	$("#item_name").val(itemname);
	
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
</script>


