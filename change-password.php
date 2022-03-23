<?php
     session_start();
     if (isset($_SESSION['SESSION_EMAIL'])) {
         header("Location: welcome.php");
         die();
     }

    $msg = "";

    include 'config.php';


    if (isset($_POST['submit'])) {
        $name = mysqli_real_escape_string($conn, ($_POST['name']));
        $password = mysqli_real_escape_string($conn, ($_POST['password']));
        $confirm_password = mysqli_real_escape_string($conn, ($_POST['confirm-password']));

        if ($password === $confirm_password) {
            $query = mysqli_query($conn, "UPDATE users SET password='{$password}' WHERE name='{$name}'");

            $msg = "<div class='alert alert-info'>Password changed successfully, kindly login with your new password.</div>";    
        } else {
            $msg = "<div class='alert alert-danger'>Password and Confirm Password do not match.</div>";
        }
    }

?>

<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Change Password</title>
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

    <script src="https://kit.fontawesome.com/af562a2a63.js" crossorigin="anonymous"></script>

</head>

<body style="background-image: url('images/rivers.jpg'); background-position: center; background-size: cover; background-repeat: no-repeat; background-attachment: fixed; ">

    <!-- form section start -->
    <section class="w3l-mockup-form">
        <div class="container">
            <!-- /form -->
            <div class="workinghny-form-grid">
                <div class="main-mockup" style="height: 570px !important;">
                    <div class="alert-close">
                        <span class="fa fa-close"></span>
                    </div>
                    <div class="w3l_form align-self">
                        <div class="left_grid_info">
                            <h2 style="font-family: Poppins, sans-serif; color: white; margin-top: -100px; margin-bottom: 50px; text-align: left">Phyrunez</h2>
                            <img src="images/image5.svg" alt="">
                        </div>
                    </div>
                    <div class="content-wthree" style="height: 570px !important;">
                        <h2>Change Password</h2>
                        <p>Please change your password and do not share it with anyone. </p>
                        <?php echo $msg; ?>
                        <form action="" method="post">
                            <div class="col-md-6 form-group row" style="display: flex;">
                                <input type="text" class="name" name="name" placeholder="Enter Your Name" value="<?php if (isset($_POST['submit'])) { echo $name; } ?>" required>
                                <i class="bi bi-person-plus-fill" style="margin-left: -20px; margin-top: 10px; width: 20px; height: 20px;"></i>
                            </div>
                            <input type="password" class="password" name="password" placeholder="Enter New Password" required>
                            <input type="password" class="confirm-password" name="confirm-password" placeholder="Confirm New Password" required>
                            <button name="submit" class="btn" type="submit">Change Password</button>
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