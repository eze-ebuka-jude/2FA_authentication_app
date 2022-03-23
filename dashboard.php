

<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Dashboard</title>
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
    
    <style>

        @media screen and (max-width: 740px) {
            .social-icons .avatar-img {
                margin-left: 250px;
                height: 200px;
                width: 200px;
            }
        }
        @media screen and (max-width: 700px) {
            .social-icons .avatar-img {
                margin-left: 200px;
                height: 200px;
                width: 200px;
            }
        }

        @media screen and (max-width: 540px) {
            .social-icons .avatar-img {
                margin-left: 180px;
                height: 200px;
                width: 200px;
            }
        }

        @media screen and (max-width: 520px) {
            .social-icons .avatar-img {
                margin-left: 160px;
                height: 200px;
                width: 200px;
            }
        }

        @media screen and (max-width: 500px) {
            .social-icons .avatar-img {
                margin-left: 140px;
                height: 200px;
                width: 200px;
            }
        }

        @media screen and (max-width: 463px) {
            .social-icons .avatar-img {
                margin-left: 130px;
                height: 200px;
                width: 200px;
            }
        }

        @media screen and (max-width: 450px) {
            .social-icons .avatar-img {
                margin-left: 130px;
                height: 200px;
                width: 200px;
            }
        }
    </style>

</head>

<body style="background-image: url('images/rivers.jpg'); background-position: center; background-size: cover; background-repeat: no-repeat; background-attachment: fixed; ">

    <!-- form section start -->
    <section class="w3l-mockup-form">
        <div class="container">
            <!-- /form -->
            <div class="workinghny-form-grid">
                <div class="main-mockup" style="height: 500px !important;">
                    <div class="alert-close">
                        <span class="fa fa-close"></span>
                    </div>
                    <div class="w3l_form align-self">
                        <div class="left_grid_info">
                            <h2 style="font-family: Poppins, sans-serif; color: white; margin-top: -70px; margin-bottom: 80px; text-align: left">Phyrunez</h2>
                            <img src="images/image2.svg" alt="">
                        </div>
                    </div>
                    <div class="content-wthree" style="height: 500px !important;">
                        <h2>Dashboard</h2>
                        <div class="social-icons">
                        <div class="align self avatar-img"><img src="images/user.jpg" alt="Avatar" style="width: 200px; margin: auto; text-align: center;"></div>
                            <p>kindly click the link below to logout.</p><br>
                            <button class="btn btn-success" type="button"><a href="index.php" style="color: white;">Logout</a></button>
                        </div>

                        <marquee behavior="" direction="left" style="margin-top: 50px; width: 100%; font-size: 30px;">WELCOME TO PHYRUNEZ, WE ARE HAPPY TO HAVE YOU ON BOARD!</marquee>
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
