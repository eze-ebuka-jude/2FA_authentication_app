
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
    include 'spinner.php';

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
            $mail->Password = 'znciwigimqfooell';
            $mail->setFrom("ebukajudee302@gmail.com");
            $mail->addAddress($email);
            
        
            $mail->isHTML(true);
            $mail->AddEmbeddedImage("images/images.png", "logo_1");
            $mail->Subject="Security Alert";
            $mail->Body="<img alt='PHPMailer' src='cid:logo_1' height='40px' width='40px'><br>
            <h2>Phyrunez System</h2>
            <br>
            <b>Dear User,</b>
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
    <link rel="stylesheet" href="css/spinner.css" type="text/css" media="all" />
    <!--//Style-CSS -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css" />

    <script src="https://kit.fontawesome.com/af562a2a63.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.0.0/animate.min.css"/>

</head>

<body style="background-image: url('images/rivers.jpg'); background-position: center; background-size: cover; background-repeat: no-repeat; background-attachment: fixed; ">

    <!-- form section start -->
    <section class="w3l-mockup-form">
        <div class="container">
            <!-- /form -->
            <div class="workinghny-form-grid">
                <div class="main-mockup animate__animated animate__pulse" style="height: 450px !important;">
                    <div class="alert-close">
                        <span class="fa fa-close" style="line-height: 2"></span>
                    </div>
                    <div class="w3l_form align-self">
                        <div class="left_grid_info">
                        <h2 style="font-family: Poppins, sans-serif; color: white; margin-top: -30px !important; margin-bottom: 80px; text-align: left">Phyrunez</h2>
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
                <div class="welcome_msg">
                    <div class="align-center" style="margin-top: 12rem; line-height: 10px;">
                        <h2 style="font-size: 30px; font-weight: bold; color: white; width: 60%">Dear User, Privacy is not for the passive. Continue with the link below</h2>
                        <div style="margin-top: 20px">
                            <button type="submit" class="btn" style="width: 22%;">
                                <a href="verify.php" style="color: white">Get Back</a><i class="bi bi-door-open-fill" style="color: black; padding-left: 10px"></i>
                            </button>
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
            $('.welcome_msg').hide()
            $('.alert-close').on('click', function (c) {
                $('.main-mockup').fadeOut('slow', function (c) {
                    $('.main-mockup').remove();
                });

                $('.welcome_msg').fadeIn('slow', function (c) {
                    $('.welcome_msg').show()
                })
            });
        });

        $(function(){

        // Counter for dashboard stats
        // $('.counter').counterUp({
        //     delay: 10,
        //     time: 1000
        // });

        // Welcome notification
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": false,
            "progressBar": false,
            "positionClass": "toast-bottom-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        }
        toastr["success"]( "Make sure you entered the correct password to enable access!");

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