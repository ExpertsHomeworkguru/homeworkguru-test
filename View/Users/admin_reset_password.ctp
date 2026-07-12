<h2>Reset Password</h2>

<div style="color:#FF0000"><?php echo $this->session->flash();?></div>

<?php
echo $this->Form->create('User');
echo $this->Form->input('password', ['type' => 'password']);
echo $this->Form->input('confirm_password', ['type' => 'password']);
echo $this->Form->end('Reset Password');
?>
