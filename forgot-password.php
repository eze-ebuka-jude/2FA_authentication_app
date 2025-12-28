<!-- Code by Brave Coder - https://youtube.com/BraveCoder -->

<?php

session_start();
if (isset($_SESSION['SESSION_EMAIL'])) {
    header("Location: welcome.php");
    die();
}


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$msg = "";

include 'config.php';
include 'spinner.php';

if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $code = mysqli_real_escape_string($conn, md5(rand()));

    if (mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE email='{$email}'")) > 0) {
        $query = mysqli_query($conn, "UPDATE users SET code='{$code}' WHERE email='{$email}'");

        if($query) {
            echo "<div style='display: none;'>";

            require 'PHPMailer/includes/PHPMailer.php';
            require 'PHPMailer/includes/SMTP.php';
            require 'PHPMailer/includes/Exception.php';
        
            $mail = new PHPMailer();

            $mail->isSMTP();
            $mail->Host='smtp.gmail.com';
            $mail->Port=587;
            $mail->SMTPAuth=true;
            $mail->SMTPSecure='tls';

            // h-hotel account
            $mail->Username='ebukajudee302@gmail.com';
            $mail->Password='znciwigimqfooell';

            // send by h-hotel email
            $mail->setFrom('ebukajudee302@gmail.com');
            // get email from input
            $mail->addAddress($email);
            //$mail->addReplyTo('lamkaizhe16@gmail.com');

            // HTML body
            $mail->isHTML(true);
            $mail->AddEmbeddedImage("images/images.png", "logo_1");
            $mail->Subject="Recover your password";
            $mail->Body="<img alt='PHPMailer' src='cid:logo_1' height='40px' width='40px'><br>
            <h2>Phyrunez System</h2>
            <br>
            <b>Dear User,</b>
            <h3>We received a request to reset your password.</h3>
            <p>Kindly click the link below to reset your password</p>
            192.168.189.42/2FA-authentication-Email/change-password.php
            <br><br>
            <p>With regrads,</p>
            <b>Phyrunez</b>";

            $mail->send();
           
            echo "</div>";        
            $msg = "<div class='alert alert-info'>We've sent password reset link to your email address.</div>";
        }
    } else {
        $msg = "<div class='alert alert-danger'>$email - This email address was not found.</div>";
    }
}

?>

<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Forgot Password</title>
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
                            <img src="images/image3.svg" alt="">
                        </div>
                    </div>
                    <div class="content-wthree" style="height: 450px !important;">
                        <h2>Forgot Password</h2>
                        <p>Seems you forgot your password?, Kindly enter your Email so we can help you reset it </p>
                        <?php echo $msg; ?>
                        <form action="" method="post">
                            <div class="col-md-6 form-group row" style="display: flex;">
                                <input type="email" class="email" name="email" placeholder="Enter Your Email" required>
                                <i class="bi bi-envelope-fill" style="margin-left: -20px; margin-top: 10px; width: 20px; height: 20px;"></i>
                            </div>
                            <button name="submit" class="btn" type="submit">Send Reset Link</button>
                        </form>
                        <div class="social-icons">
                            <p>Back to! <a href="index.php">Login</a>.</p>
                        </div>
                    </div>
                </div>
                <div class="welcome_msg">
                    <div class="align-center" style="margin-top: 12rem; line-height: 10px;">
                        <h2 style="font-size: 30px; font-weight: bold; color: white; width: 60%">Dear User, Privacy is not for the passive. Continue with the link below</h2>
                        <div style="margin-top: 20px">
                            <button type="submit" class="btn" style="width: 22%;">
                                <a href="forgot-password.php" style="color: white">Get Back</a><i class="bi bi-door-open-fill" style="color: black; padding-left: 10px"></i>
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
        toastr["success"]( "We are always ready to help you recover your account!");

        });
    </script>

</body>

</html>