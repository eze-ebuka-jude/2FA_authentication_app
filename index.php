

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
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = mysqli_real_escape_string($conn, ($_POST['password']));

        $sql = "SELECT * FROM users WHERE email='{$email}' AND password='{$password}'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) === 1) {
            echo "<div style='display: none;'>";
            $row = mysqli_fetch_assoc($result);

            $otp = rand(100000,999999);
            $_SESSION['otp'] = $otp;
            $_SESSION['mail'] = $email;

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
            $mail->Subject="Your verify code";
            $mail->Body="<img alt='PHPMailer' src='cid:logo_1' height='40px' width='40px'><br>
            <h2>Phyrunez System</h2>
            <br>
            <p>Dear user, </p> <h3>Your verify OTP code is $otp <br></h3>";
            

            $mail->send();
            $mail->smtpClose();
            echo '
            <script>alert("Login successful, OTP sent to your email. kindly check your inbox for the secure code")</script>
            ';
            echo "<script>document.location.href='verify.php'</script>";

        } else {
            echo '<script>alert("Oops..., User not yet Registered, Please register email account before login")</script>';
        }
        echo "<script>document.location.href='register.php'</script>";
    }

    $email = "";
    $password = "";
 
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Login Form</title>
    <!-- Meta tag Keywords -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8" />
    <meta name="keywords" content="Login Form" />
    <link rel="shortcut icon" href="images/images.png" />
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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>

    <style>
        #myId:before {
            
        }
    </style>

</head>

<body style="background-image: url('images/rivers.jpg'); background-position: center; background-size: cover; background-repeat: no-repeat; background-attachment: fixed; ">

    <!-- form section start -->
    <section class="w3l-mockup-form">
        <div class="wow shake" data-wow-iteration="999 tooltip" id="myId">
            <button style="font-family: Poppins, sans-serif; border: white; border-radius: 50%; width: 12%; height: 55px; width: 55px; background: white; left: 25px; bottom: 15px; position: fixed">
                <a href="landingPage.html" style="color: #00c16e;">
                    <i class="fa fa-backward"></i>
                </a>
            </button>
        </div>
        <div class="container">
            <!-- /form -->
            <div class="workinghny-form-grid">
                <div class="main-mockup animate__animated animate__pulse">
                    <div class="alert-close">
                        <span class="fa fa-close" style="line-height: 2"></span>
                    </div>
                    <div class="w3l_form align-self">
                        <div class="left_grid_info">
                        <h2 style="font-family: Poppins, sans-serif; color: white; margin-top: -30px !important; margin-bottom: 80px; text-align: left">Phyrunez</h2>
                            <img src="images/image.svg" alt="" />
                        </div>
                    </div>
                    <div class="content-wthree">
                        <h2>Login Now</h2>
                        <p>Dear User, Welcome back to Phyrunez login system. Kindly enter your details below </p>
                        <?php echo $msg; ?>
                        <form action="" method="post">
                            <div class="col-md-6 form-group row" style="display: flex;">
                                <input type="email" class="email" name="email" id="email" placeholder="Enter Your Email" required>
                                <i class="bi bi-envelope-fill" style="margin-left: -20px; margin-top: 10px; width: 20px; height: 20px;"></i>
                            </div>
                            
                            <div class="col-md-6 form-group row" style="display: flex">
                                <input type="password" class="password" name="password" id="password" placeholder="Enter Your Password" style="margin-bottom: 2px;" required>
                                <i class="bi bi-eye-slash-fill" id="togglePassword" style="margin-left: -20px; margin-top: 10px;"></i>
                            </div>
                            <p><a href="forgot-password.php" style="margin-bottom: 15px; display: block; text-align: right;">Forgot Password?</a></p>
                            <button name="submit" class="btn" type="submit">Login</button>
                        </form>
                        <div class="social-icons">
                            <p>Create Account! <a href="register.php">Register</a>.</p>
                        </div>
                    </div>
                </div>
                <div class="welcome_msg">
                    <div class="align-center" style="margin-top: 12rem; line-height: 10px;">
                        <h2 style="font-size: 30px; font-weight: bold; color: white; width: 60%">Dear User, Privacy is not for the passive. Continue with the link below</h2>
                        <div style="margin-top: 20px">
                            <button type="submit" class="btn" style="width: 22%;">
                                <a href="index.php" style="color: white">Get Back</a><i class="bi bi-door-open-fill" style="color: black; padding-left: 10px"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- //form -->
        </div>
    </section>
    <!-- //form section start -->

    <script src="js/jquery/jquery-2.2.4.min.js"></script>
    <script src="js/counterUp/jquery.counterup.min.js"></script>
    <script src="js/bootstrap/bootstrap.min.js"></script>
    <script src="js/wow.min.js"></script>
    <script src="js/wow-activate.js"></script>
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
            toastr["success"]( "One time Users Authentication System!");

        });
    </script>
    <script>
        const clearForm = () => {
            document.getElementById
        }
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