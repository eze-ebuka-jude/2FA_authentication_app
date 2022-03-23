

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
            $mail->Password = 'phygo7770';
            $mail->setFrom("ebukajudee302@gmail.com");
            $mail->addAddress($email);
            
        
            $mail->isHTML(true);
            $mail->Subject="Your verify code";
            $mail->Body="<p>Dear user, </p> <h3>Your verify OTP code is $otp <br></h3>";
        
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
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Login Form</title>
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
                <div class="main-mockup">
                    <div class="alert-close">
                        <span class="fa fa-close"></span>
                    </div>
                    <div class="w3l_form align-self">
                        <div class="left_grid_info">
                            <h2 style="font-family: Poppins, sans-serif; color: white; margin-top: -70px; margin-bottom: 80px; text-align: left">Phyrunez</h2>
                            <img src="images/image.svg" alt="">
                        </div>
                    </div>
                    <div class="content-wthree">
                        <h2>Login Now</h2>
                        <p>Dear User, Welcome back to Phyrunez login system. Kindly enter your details below </p>
                        <?php echo $msg; ?>
                        <form action="" method="post">
                            <div class="col-md-6 form-group row" style="display: flex;">
                                <input type="email" class="email" name="email" placeholder="Enter Your Email" required>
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