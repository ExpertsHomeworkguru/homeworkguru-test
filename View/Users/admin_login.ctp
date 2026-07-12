<div class="w">
<div class="fl w1"><?php echo $this->Html->image('logo2.png',array('alt'=>'Homeworkguru.com')); ?></div>
<div class="fr w2 r pt"></div>
<div class="clr"></div><BR>
<div style="color:#FF0000"><?php echo  $this->session->flash();?></div>
<div class="g1 p1 b bc2 mt1 f3"><BR><BR>
 <?php      echo $this->form->create('User', array('action' => 'login'));?>
<center>
<div class="w1 l">
Username<BR>
<?php   echo $this->form->text('User.email',array('class'=>'b bc h pl c mt2 w1'));?><BR><BR>
Password<BR>
<?php   echo $this->form->password('User.password',array('class'=>"b bc h pl c mt2 w1"));?><BR><BR>
<?php  echo $this->form->submit('login.gif',array('width'=>"129",'height'=>"35",'alt'=>"Login"));?>
<div style="text-align:right;"><a href="/admin/users/forgot-password">Forgot Password</a></div>
</div>
</center>
</div>
