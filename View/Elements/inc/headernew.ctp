<?php $user_id			=	$this->Session->read('user_id');
$username				=		$this->Session->read('username');
?>

<header class="header" id="nav-transparent">
  <nav id="tkh-navigation" class="container navigation">
    <div class="nav-header"> <a class="nav-brand" href="https://homeworkguru.com">
    <?php //echo $this->Html->image("logo2.png", array('id'=>'light_logo','alt' => 'Expert')); ?>
    <?php echo $this->Html->image("logo2.png", array('id'=>'main_logo','alt' => 'Expert')); ?></a>
      <div class="nav-toggle"></div>
    </div>
    <div class="nav-menus-wrapper">
      <ul class="nav-menu align-to-right">
        <!-- <li><a href="#">Home</a> </li>
        <li> <a href="#">Company</a>
          <ul class="nav-dropdown">
            <li><a href="#">About Us</a> </li>
            <li><a href="career.php">Careers</a></li>
            <li><a href="#">Press Resources</a> </li>
            <li><a href="#">Contact Us</a></li>
          </ul>
        </li>
        <li><a href="#">Categories</a>
          <ul class="nav-dropdown">
            <li><a href="#">Development</a></li>
            <li><a href="#">Finance &amp; Accounting</a></li>
            <li><a href="#">IT &amp; Software</a></li>
            <li><a href="#">Office Productivity</a></li>
            <li><a href="#">Photography</a></li>
            <li><a href="#">Math &amp; Science</a></li>
            <li><a href="#">Languages</a></li>
            <li><a href="#">Marketing</a></li>
            <li><a href="#">Health &amp; Fitness</a></li>
          </ul>
        </li>
        <li><a href="#">Teachers</a>
          <ul class="nav-dropdown">
            <li><a href="#">Archive</a></li>
            <li><a href="#">Single Teacher</a></li>
          </ul>
        </li>
        <li><a href="#">Blogs</a> </li> -->
        <li class="header-btn">          
       
				<?php  if(!empty($userData))
				{
				?>
        
        <button type="button" class="btn btn-outline-primary mr-2"><span>Welcome <?php echo $userData['User']['fname'];?></span> </button>
		  <button type="button" class="btn btn-outline-primary mr-2"><?php echo $this->Html->link('My Account', array('controller' => 'users', 'action' => 'mydashboard?type=#question'));?>&nbsp;</button>
          <button type="button" class="btn btn-outline-primary mr-2"><?php echo $this->Html->link('Logout', array('controller' => 'users', 'action' => 'logout'));?></button>
        <?php } else{ ?>
          <button type="button" class="btn btn-outline-primary mr-2"><?php echo $this->Html->link('Login', array('controller' => 'users', 'action' => 'login'));?>&nbsp;&nbsp;</button>
          <button type="button" class="btn btn-outline-primary mr-2"><?php echo $this->Html->link('Register', array('controller' => 'users', 'action' => 'login'));?></button>
		 <!-- <a target="new" width="71" height="23" href="https://api.whatsapp.com/send?phone=919667330989&amp;text=Hi Homework Guru" class="applyinfo-btn">
			<img src="http://www.homeworkguru.com/img/whatsapp.png" class="icon" alt="" border="0" style="width:30px;height:30px"></a>-->
        <?php } ?>
        </li>
      </ul>
    </div>
  </nav>
</header>