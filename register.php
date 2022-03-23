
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
    <!--//Style-CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css" />

    <script src="https://kit.fontawesome.com/af562a2a63.js" crossorigin="anonymous"></script>

</head>

<body style="background-image: url('images/rivers.jpg'); background-position: center; background-size: cover; background-repeat: no-repeat; background-attachment: fixed; ">

    <!-- form section start -->
    <section class="w3l-mockup-form">
        <div class="container">
            <!-- /form -->
            <div class="workinghny-form-grid" style="min-height: 300px;">
                <div class="main-mockup" style="height: 650px !important;">
                    <div class="alert-close">
                        <span class="fa fa-close"></span>
                    </div>
                    <div class="w3l_form align-self">
                        <div class="left_grid_info">
                            <h2 style="font-family: Poppins, sans-serif; color: white; margin-top: -70px; margin-bottom: 80px; text-align: left">Phyrunez</h2>
                            <img src="images/image7.svg" alt="">
                        </div>
                    </div>
                    <div class="content-wthree" style="height: 650px !important;">
                        <h2>Register Now</h2>
                        <p>Dear User, New to Phyrunez?. Kindly fill the form below to register with us today! </p>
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
