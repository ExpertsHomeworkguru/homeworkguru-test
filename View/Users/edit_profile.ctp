<div class="box bgwhttrans shd p3 brdot brdrd3px  fl ml4">
        <div class="w100p bggry">
        
        <div class="title ff2 bg_tlt">Edit Information
        
            <!-- title close-->
          </div>
   	  <?php   echo $this->form->create('User', array('action' => 'editProfile','enctype'=>"multipart/form-data"));?>

          <div class="frmbx" id="formbx">
            <div class="fl mr1 w550">
              <div class="fmb fl">
                <label class="mb1 fl">Email/username(*mandatory) </label>
                <div class="cb"></div>
           <?php   echo $this->form->text('User.email',array('class'=>'inptbx w250 fl','value'=>$user['User']['email'] ,'onfocus'=>"javascript:if(this.value=='Email'){this.value=''};" ,'onblur'=>"javascript:if(this.value==''){this.value='Email'};"));?>

              </div>
              <div class="fmb fl ml4">
                <label class="mb1 fl">Password(*mandatory)</label>
                <div class="cb"></div>
                <?php  echo $this->form->password('User.password',array('class'=>'inptbx w250 fl','value'=>$user['User']['password'],'readonly'=>'readonly'));?>
              </div>
             
			 <?php  echo $this->form->hidden('User.id',array('class'=>'inptbx w250 fl','value'=>$user['User']['id']));?>
              <div class="fmb fl ">
                <label class="mb1 fl">confirm password </label>
                <div class="cb"></div>
                <?php echo $this->form->password('User.confirmpassword',array('class'=>'inptbx w250 fl','value'=>$user['User']['confirmpassword'],'readonly'=>'readonly'));?>
              </div>
              <div class="fmb fl ml4">
                <label class="mb1 fl">First name </label>
                <div class="cb"></div>
                <?php   echo $this->form->text('User.fname',array('class'=>'inptbx w250 fl','value'=>$user['User']['fname'] ,'onfocus'=>"javascript:if(this.value=='Fname'){this.value=''};" ,'onblur'=>"javascript:if(this.value==''){this.value='Fname'};"));?>
              </div>
              <div class="fmb fl">
                <label class="mb1 fl">middle name </label>
                <div class="cb"></div>
                <?php   echo $this->form->text('User.mname',array('class'=>'inptbx w250 fl','value'=>$user['User']['mname'] ,'onfocus'=>"javascript:if(this.value=='Mname'){this.value=''};" ,'onblur'=>"javascript:if(this.value==''){this.value='Mname'};"));?>
              </div>
              <div class="fmb fl ml4">
                <label class="mb1 fl">Last name</label>
                <div class="cb"></div>
                <?php   echo $this->form->text('User.lname',array('class'=>'inptbx w250 fl','value'=>$user['User']['lname'] ,'onfocus'=>"javascript:if(this.value=='Lname'){this.value=''};" ,'onblur'=>"javascript:if(this.value==''){this.value='Lname'};"));?>
              </div>
              <div class="fmb fl">
                <label class="mb1 fl">Phone number(10 digits) </label>
                <div class="cb"></div>
               <?php   echo $this->form->text('User.phone',array('class'=>'inptbx w250 fl','value'=>$user['User']['phone'] ,'onfocus'=>"javascript:if(this.value=='Phone'){this.value=''};" ,'onblur'=>"javascript:if(this.value==''){this.value='Phone'};"));?>
              </div>
              <div class="fmb fr mt4">
				<?php   echo $this->form->submit('Join',array('class'=>'btn p2','id'=>'submit'));?>
              </div>
              <!--<div class="fl">
                <div class="p2px mr1 fl">
                  <?php  # echo $this->form->checkbox('User.agree',array('value'=>'phone'));?>
                </div>
                <div class="fl">I agree to the terms & condition and I m 13 year old </div>
                <div class="cb"></div>
              </div>-->
              <div class="cb"></div>
            </div>
            <div class="cb"></div>
          </div>
		  <?php   echo $this->form->end();?>
          <div class="cb"></div>
        </div>
        <div class="cb"></div>
      </div>
<div class="box bgblutrans shd p3 brdot brdrd3px w250 fr mr4 mt60">
        <div class="w100p fl bgwht ">
          <div class="title2 ff2 bggry2 fc_56">User Login
            <!-- title close-->
          </div>
          <!-- box start close-->
		   <?php      echo $this->form->create('User', array('action' => 'login'));?>
          <div class="frmbx">
            <div class="fl">
              <div class="fmb fl">
                 <?php   echo $this->form->text('User.email',array('class'=>'inptbx fl' ,'value'=>'Email' ,'onfocus'=>"javascript:if(this.value=='Email'){this.value=''};" ,'onblur'=>"javascript:if(this.value==''){this.value='Email'};"));?>
<!--                <div class="udarw"><a></a></div>-->
              </div>
              <div class="cb"></div>
              <div class="fmb fl">
                <?php   echo $this->form->password('User.password',array('class'=>"inptbx iconbx fl" ,'value'=>'Password' ,'onfocus'=>"javascript:if(this.value=='Password'){this.value=''};" ,'onblur'=>"javascript:if(this.value==''){this.value='Password'};"));?>
               <!-- <div class="udarw"><a></a></div>-->
              </div>
              <div class="cb"></div>
              <div class="fmb fl">
               <?php   echo $this->form->submit('Login',array('class'=>'btn p2'));?>
			  <font color="#FF0000"> <?php echo $this->Session->flash(); ?></font>
              </div>
            </div>
            <div class="cb"></div>
          </div>
		  <?php   echo $this->form->end();?>
          <div class="cb"></div>
        </div>
        <div class="cb"></div>
      </div>
<script>
 $('#submit').click(function(){
	var file	=	$('#SubjectFile').val();
	if(file	==""){
		alert("Please browse a file to upload.");
		$('#SubjectFile').focus();
		return false;
	}
	return true;
});
 </script>
