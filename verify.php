
<?php

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    session_start();

    if (isset($_SESSION['SESSION_EMAIL'])) {
        header("Location: welcome.php");
        die();
    }

    $msg = "";

    include 'config.php';

    if (isset($_POST['submit'])) {
        $otp = $_SESSION['otp'];
        $email = $_SESSION['mail'];
        $otp_code = $_POST['otp_code'];

        if ($otp != $otp_code) {
            
            require 'PHPMailer/includes/PHPMailer.php';
            require 'PHPMailer/includes/SMTP.php';
            require 'PHPMailer/includes/Exception.php';
        
            $mail = new PHPMailer();
            
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->SMTPSecure = 'tls';
            $mail->Port = '587';
            $mail->Username = 'ebukajudee302@gmail.com';
            $mail->Password = 'phygo7770';
            $mail->setFrom("ebukajudee302@gmail.com");
            $mail->addAddress($email);
            
        
            $mail->isHTML(true);
            $mail->Subject="Security Alert";
            $mail->Body="<b>Dear User,</b>
            <h3>There has been an attempt to login to your account.</h3>
            <p>For security reasons, kindly click on the below link to reset your password</p>
            http://192.168.252.44/complete-login/change-password.php
            <br><br>
            <p>With regrads,</p>
            <b>Phyrunez</b>";
        
            $mail->send(); 
            $mail->smtpClose();

            $msg = "<div class='alert alert-danger'>Invalid OTP, please confirm your code and try again.</div>";

        } else {
            echo '</div>';
            $msg = "<div class='alert alert-info'>Verification successful, welcome to Phyrunez</div>";
            header('location: dashboard.php');
        }
    }
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Verify Login</title>
    <!-- Meta tag Keywords -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8" />
    <meta name="keywords" content="Login Form" />
    <link rel = "shortcut icon" href = "images/images.png" />
    <!-- //Meta tag Keywords -->

    <link href="//fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!--/Style-CSS -->
    <link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
    <!--//Style-CSS -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css" />

    <script src="https://kit.fontawesome.com/af562a2a63.js" crossorigin="anonymous"></script>

</head>

<body style="background-image: url('images/rivers.jpg'); background-position: center; background-size: cover; background-repeat: no-repeat; background-attachment: fixed; ">

    <!-- form section start -->
    <section class="w3l-mockup-form">
        <div class="container">
            <!-- /form -->
            <div class="workinghny-form-grid">
                <div class="main-mockup" style="height: 450px !important;">
                    <div class="alert-close">
                        <span class="fa fa-close"></span>
                    </div>
                    <div class="w3l_form align-self">
                        <div class="left_grid_info">
                            <h2 style="font-family: Poppins, sans-serif; color: white; margin-top: -70px; margin-bottom: 80px; text-align: left">Phyrunez</h2>
                            <img src="images/image4.svg" alt="">
                        </div>
                    </div>
                    <div class="content-wthree" style="height: 450px !important;">
                        <h2>Verify Your Account</h2>
                        <p>Dear User, Kindly verify your account with us using the OTP sent to your Email address </p>
                        <?php echo $msg; ?>
                        <form action="" method="post">
                            
                            <div class="col-md-6 form-group row" style="display: flex">
                                <input type="password" name="otp_code" id="password" placeholder="Enter Your OTP" style="margin-bottom: 20px;" required>
                                <!-- <i class="bi bi-person-check-fill" style="margin-left: -20px; margin-top: 10px;"></i> -->
                                <i class="bi bi-eye-slash-fill" id="togglePassword" style="margin-left: -20px; margin-top: 10px;"></i>
                            </div>
                            
                            <button name="submit" name="submit" class="btn" type="submit">Verify OTP</button>
                        </form>
                        <div class="social-icons" style="margin-top: -15px;">
                            <p>Back to! <a href="index.php">Login</a>.</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- //form -->
        </div>
    </section>
    <!-- //form section start -->

    <script src="js/jquery.min.js"></script>
    <script>
        $(document).ready(function (c) {
            $('.alert-close').on('click', function (c) {
                $('.main-mockup').fadeOut('slow', function (c) {
                    $('.main-mockup').remove();
                });
            });
        });
    </script>

</body>

</html>
<script>
    const toggle = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    toggle.addEventListener('click', function(){
        if(password.type === "password"){
            password.type = 'text';
        }else{
            password.type = 'password';
        }
        this.classList.toggle('bi-eye');
    });
</script>