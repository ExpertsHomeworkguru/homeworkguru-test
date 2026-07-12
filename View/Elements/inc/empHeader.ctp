
<?php $emp_id			=	$this->Session->read('emp_id');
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
       
        <li class="header-btn">          
       
				<?php  if(!empty($empData))
				{
				?>
        
        <button type="button" class="btn btn-outline-primary mr-2"><span>Welcome <?php echo $empData['Employee']['fname'];?></span> </button>
		  <button type="button" class="btn btn-outline-primary mr-2"><?php echo $this->Html->link('My Account', array('controller' => 'employees', 'action' => 'mydashboard'));?>&nbsp;</button>
          <button type="button" class="btn btn-outline-primary mr-2"><?php echo $this->Html->link('Logout', array('controller' => 'employees', 'action' => 'logout'));?></button>
        <?php } else{ ?>
          <button type="button" class="btn btn-outline-primary mr-2"><?php echo $this->Html->link('Login', array('controller' => 'employees', 'action' => 'login'));?>&nbsp;&nbsp;</button>
          <button type="button" class="btn btn-outline-primary mr-2"><?php echo $this->Html->link('Signup', array('controller' => 'employees', 'action' => 'signup'));?></button>
        <?php } ?>
        </li>
      </ul>
    </div>
  </nav>
</header>