<?php $user_id			=	$this->Session->read('user_id');
$username				=		$this->Session->read('username');
#pr($this->Session->read());
?>
<div id="tray" class="box">

		<p class="box3">

			<!-- Switcher -->
			<span class="f-left" id="switcher">
				<a href="#" rel="1col" class="styleswitch ico-col1" title="Display one column"></a>
				<a href="#" rel="2col" class="styleswitch ico-col2" title="Display two columns"></a>
			</span>

			<strong>HomeWorkGuru Admin Pannel</strong>

		</p>

		<div class="fr topmenu"><span> <ul>
				<?php  if($user_id)
				{
				?>
			<li style="color:#FFFFFF">Welcome <?php echo $username;?>
				<?php 
					echo $this->Html->link('Logout', array('controller' => 'users', 'action' => 'logout'));
				?>
			</li>&nbsp;
			<?php 	}else{ ?>
			
			<li><?php echo $this->Html->link('Join', array('controller' => 'users', 'action' => 'login'));?></li>
			
			<?php }?>
			
        </ul></span></div>

	</div> <!--  /tray -->

	<hr class="noscreen" />

	<!-- Menu -->
	<div id="menu" class="box2">

		<ul class="f-right">
			<li><a href="http://www.homeworkguru.com/" target="_blank"><span style=" color:#fff"><strong>Visit Site &raquo;</strong></span></a></li>
		</ul>


	</div>