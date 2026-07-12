<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Forgot Password - HomeworkGuru</title>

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

                    <h4 class="text-center mb-4">Forgot Password</h4>

                    <?php if (!empty($err_msg)) : ?>
                        <div class ="alert alert-danger"><?php echo $err_msg; ?></div>
                    <?php endif; ?>
                    <?php if (!empty($suss_msg)) : ?>
                        <div class ="alert alert-success"><?php echo $suss_msg; ?></div>
                    <?php endif; ?>

                    <!-- Form -->
                    <?php 
                        echo $this->Form->create('User', array(
                            'url' => array('admin' => true, 'controller' => 'users', 'action' => 'forgot_password', $token)
                        )); 
                    ?>

                    <div class="form-group">
                        <?php 
                            echo $this->Form->input('email', [
                                'label' => 'Email',
                                'class' => 'form-control',
                                'placeholder' => 'Enter your email',
                                'required' => true,
                                'label' => false
                            ]);
                        ?>
                    </div>

                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-primary btn-block">Send Reset Link</button>
                    </div>

                    <?php echo $this->Form->end(); ?>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
