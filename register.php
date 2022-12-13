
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
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = mysqli_real_escape_string($conn, ($_POST['password']));
        $confirm_password = mysqli_real_escape_string($conn, ($_POST['confirm-password']));
        $code = mysqli_real_escape_string($conn, md5(rand()));

        if (mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE email='{$email}'")) > 0) {
            $msg = "<div class='alert alert-danger'>{$email} - This email address has already exists.</div>";
        } else {
            if ($password === $confirm_password) {
                $sql = "INSERT INTO users (name, email, password, code) VALUES ('{$name}', '{$email}', '{$password}', '{$code}')";
                $result = mysqli_query($conn, $sql);

                $msg = "<div class='alert alert-success'>Successfully Registered, You can now login to the system using the login link below</div>";
            } else {
                $msg = "<div class='alert alert-danger'>Password and Confirm Password do not match</div>";
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Registration Form</title>
    <!-- Meta tag Keywords -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8" />
    <meta name="keywords" content="Register Form" />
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
            <div class="workinghny-form-grid" style="min-height: 300px;">
                <div class="main-mockup animate__animated animate__pulse" style="height: 580px !important;">
                    <div class="alert-close">
                        <span class="fa fa-close" style="line-height: 2"></span>
                    </div>
                    <div class="w3l_form align-self">
                        <div class="left_grid_info">
                            <h2 style="font-family: Poppins, sans-serif; color: white; margin-top: -30px !important; margin-bottom: 80px; text-align: left">Phyrunez</h2>
                            <img src="images/image7.svg" alt="" />
                        </div>
                    </div>
                    <div class="content-wthree" style="height: 580px !important;">
                        <h2>Register Now</h2>
                        <!-- <p>Dear User, New to Phyrunez?. Kindly fill the form below to register with us today! </p> -->
                        <?php echo $msg; ?>
                        <form action="" method="post">
                            <div class="col-md-6 form-group row" style="display: flex;">
                                <input type="text" class="name" name="name" placeholder="Enter Your Name" value="<?php if (isset($_POST['submit'])) { echo $name; } ?>" required>
                                <i class="bi bi-person-plus-fill" style="margin-left: -20px; margin-top: 10px; width: 20px; height: 20px;"></i>
                            </div>

                            <div class="col-md-6 form-group row" style="display: flex">
                                <input type="email" class="email" name="email" placeholder="Enter Your Email" value="<?php if (isset($_POST['submit'])) { echo $email; } ?>" required>
                                <i class="bi bi-envelope-fill" style="margin-left: -20px; margin-top: 10px; width: 20px; height: 20px;"></i>
                            </div>
                            
                            <input type="password" class="password" name="password" id="password" placeholder="Enter Your Password" required>
                            <input type="password" class="confirm-password" name="confirm-password" id="confirm-password" placeholder="Enter Your Confirm Password" required>
                            <button name="submit" class="btn" type="submit">Register</button>
                        </form>
                        <div class="social-icons">
                            <p style="margin-top: -20px !important;">Have an account! <a href="index.php">Login</a>.</p>
                        </div>
                    </div>
                </div>
                <div class="welcome_msg">
                    <div class="align-center" style="margin-top: 12rem; line-height: 10px;">
                        <h2 style="font-size: 30px; font-weight: bold; color: white; width: 60%">Dear User, Privacy is not for the passive. Continue with the link below</h2>
                        <div style="margin-top: 20px">
                            <button type="submit" class="btn" style="width: 22%;">
                                <a href="register.php" style="color: white">Get Back</a><i class="bi bi-door-open-fill" style="color: black; padding-left: 10px"></i>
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
        toastr["success"]( "Dear User, New to Phyrunez?. Kindly fill the form below to register with us today!");

        });
    </script>

</body>

</html>
