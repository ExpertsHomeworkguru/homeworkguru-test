<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reset Password - HomeworkGuru</title>

    <!-- BOOTSTRAP CSS (Use v4 or v5) -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-5">

            <!-- Logo -->
            <div class="text-center mb-4">
                <img src="/assets/img/home.png" style="max-width:418px;" alt="HomeworkGuru">
            </div>

            <!-- Card Box -->
            <div class="card shadow-sm">
                <div class="card-body">

                    <h4 class="text-center mb-4">Reset Password</h4>

                    <?php if (!empty($err_msg)) : ?>
                        <div class ="alert alert-danger"><?php echo $err_msg; ?></div>
                    <?php endif; ?>
                    <?php if (!empty($suss_msg)) : ?>
                        <div class ="alert alert-success"><?php echo $suss_msg; ?></div>
                    <?php endif; ?>

                    <!-- Form -->
                    <?php
                        echo $this->Form->create('User');
                        
                        echo $this->Form->input('token', array(
                            'type' => 'hidden',
                            'value' => $token
                        ));
                    ?>

                    <div class="form-group">
                        <?php 
                            /*echo $this->Form->input('password', [
                                'label' => 'Password',
                                'class' => 'form-control',
                                'placeholder' => 'Enter your new password',
                                'required' => true,
                                'label' => false
                            ]);*/
                            echo $this->Form->input('password', array(
                                'type'        => 'password',
                                'label'       => 'New Password',
                                'class'       => 'form-control',
                                'required'    => true,
                                'autocomplete'=> 'new-password'
                            ));
                        ?>
                    </div>
                    <div class="form-group">
                        <?php 
                            /*echo $this->Form->input('confirm_password', [
                                'label' => 'Confirm Password',
                                'class' => 'form-control',
                                'placeholder' => 'Enter your confirm password',
                                'required' => true,
                                'label' => false
                            ]);*/
                            echo $this->Form->input('confirm_password', array(
                                'type'        => 'password',
                                'label'       => 'Confirm Password',
                                'class'       => 'form-control',
                                'required'    => true,
                                'autocomplete'=> 'new-password'
                            ));
                        ?>
                    </div>

                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
                    </div>

                    <?php echo $this->Form->end(); ?>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
