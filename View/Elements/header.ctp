<?php $user_id			=	$this->Session->read('user_id');
$username				=		$this->Session->read('username');
?>
<div id="fb-root"></div>
<div class="fr">
<a target="new" width="71" height="23" href="https://api.whatsapp.com/send?phone=919667330989&amp;text=Hi Homework Guru" class="applyinfo-btn">
			<img src="http://www.homeworkguru.com/img/whatsapp.png" class="icon" alt="" border="0" style="width:30px;height:30px"></a>
			</div>
 <div class="fr topmenu"><span>
        <ul>
				<?php  if(!empty($user_id))
				{
				?>
				<li style="color:#FFFFFF">Welcome <?php echo $username;?>&nbsp;</li>
				<li class="sep"></li>
				<li><?php $type="#question"; echo $this->Html->link('My Dashboard', array('controller' => 'users', 'action' => 'mydashboard'.$type));?>&nbsp;</li>
		  		<li class="sep"></li>
				<li><?php echo $this->Html->link('Logout', array('controller' => 'users', 'action' => 'logout'));?></li>
				
			<?php 	}else{ ?>
			<li><?php echo $this->Html->link('Login', array('controller' => 'users', 'action' => 'login'));?>&nbsp;&nbsp;</li>
			<li class="sep"></li>
			<li><?php echo $this->Html->link('Register', array('controller' => 'users', 'action' => 'signup'));?></li>
			<?php }?>
 			
        </ul>
        </span>
</div>

<div class="cb"></div>
     <div class="abtdesc">
      <div class="w100p fl"><a href="http://www.homeworkguru.com/" class="logo w100pm"><img src="http://homeworkguru.com/img/logo2.png" class="img-responsive" alt="Homework Guru" title="Homework Guru" /></a></div>
       <!-- <h1 class="mt10min">Homework Guru</h1>-->
        <h2 class="fc_56">2,00,000 questions answered , 100,000 registered experts !</h2>
      </div>