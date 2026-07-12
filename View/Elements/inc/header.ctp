<?php
$tutorProfile = [];
if($this->Session->read('User')){ 
  $tutorProfile = $this->Session->read('User');
}
?>
<link rel="stylesheet" href="<?php echo $this->Html->url('/'); ?>assets/css/style.css">
<header class="header" id="nav-transparent">
  <nav id="tkh-navigation" class="container navigation">
    <div class="nav-header"> <a class="nav-brand" href="https://homeworkguru.com">
    <?php echo $this->Html->image("logo2.png", array('id'=>'light_logo','alt' => 'Expert')); ?>
    <?php echo $this->Html->image("logo2.png", array('id'=>'main_logo','alt' => 'Expert')); ?></a>
      <div class="nav-toggle"></div>
    </div>
    <div class="nav-menus-wrapper">
      <ul class="nav-menu align-to-right">
      
        
        <li class="header-btn">          
        <?php 
        if(!empty($tutorProfile)){          
          ?>
        
        <button type="button" class="btn btn-outline-primary mr-2"><span>Welcome <?php echo $tutorProfile["Tutor"]["name"]; ?></span> </button>
         <button type="button" class="btn btn-outline-primary mr-2"><?php echo $this->Html->link('Logout', array('controller' => 'tutors', 'action' => 'logout'));?></button>-->
        <?php }?>
        </li>
      </ul>
      <?php
          $currentPath = $_SERVER['REQUEST_URI'];
          if (strpos($currentPath, '/tutors/online/') !== false) {
          
          ?>
            <ul class="main-nav nav-container justify-content-end">
              <li class="has-submenu">
                <a href="#" style="font-size: 16px">Tutor Job <i class="fas fa-chevron-down"></i></a>
                <ul class="submenu">
                    <li><a href="<?php echo $this->Html->url('/tutors/login'); ?>">Login</a></li>
                    <li><a href="<?php echo $this->Html->url('/tutors/myAccount'); ?>">Sign Up</a></li>
                     <li><a href="<?php echo $this->Html->url('/tutor-jobs'); ?>">All Tutor Jobs</a></li>                   
                </ul>
              </li>
           
                <li class="nav-item">
                  <a class="nav-link header-login desktop-menus" href="/homeworkguru/users/login">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link header-login desktop-menus" href="/homeworkguru/users/signup" >Sign up</a>
                </li>       
              </ul>
         <?php  }
        ?>
          
    </div>
  </nav>

</header>
<style type="text/css">
  .desktop-menus{
    background: #ffc107 ; color: #fff !important;display: inline !important;border-radius: 5px;
  }
  .main-nav.nav-container > li > a.desktop-menus{
     padding: 5px 10px !important;
  }  
  @media only screen and (max-width: 991px){
    .desktop-menus{
      background: transparent !important;
    }
    .main-nav.nav-container > li {
      padding: 15px 20px!important;
    }
    .main-nav.nav-container > li > a{
      color: #000 !important;
    }
  }
</style>