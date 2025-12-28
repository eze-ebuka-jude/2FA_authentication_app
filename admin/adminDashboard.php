<?php
session_start();
// error_reporting(0);
include '../config.php';
include '../spinner.php';
// if(strlen($_SESSION['alogin'])=="")
//     {
//     header("Location: index.php");
//     }

    if (isset($_SESSION['SESSION_EMAIL'])) {
        header("Location: welcome.php");
        die();
    }
    else{
        ?>
 
<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8" />
    <meta name="keywords" content="Admin Login" />
    <link rel = "shortcut icon" href = "../images/images.png" />

    <link href="//fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../css/style.css" type="text/css" media="all" />
    <link rel="stylesheet" href="../css/spinner.css" type="text/css" media="all" />
    <link rel="stylesheet" href="../css/dashboard.css" type="text/css" media="all" />
    <link rel="stylesheet" href="../css/bootstrap.min.css" media="screen" >
    <link rel="stylesheet" href="../css/font-awesome.min.css" media="screen" >
    <link rel="stylesheet" href="../css/animate-css/animate.min.css" media="screen" >
    <link rel="stylesheet" href="../css/lobipanel/lobipanel.min.css" media="screen" >
    <link rel="stylesheet" href="../css/toastr/toastr.min.css" media="screen" >
    <link rel="stylesheet" href="../css/icheck/skins/line/blue.css" >
    <link rel="stylesheet" href="../css/icheck/skins/line/red.css" >
    <link rel="stylesheet" href="../css/icheck/skins/line/green.css" >
    <link rel="stylesheet" href="../css/main.css" media="screen" >

    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

    <script src="../js/modernizr/modernizr.min.js"></script>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css" />

   
    
    <style>

        @media screen and (max-width: 1015px) {
            .display td {
                padding: 0.21875em 0.555em;
            }
        }

        @media screen and (max-width: 1000px) {
            .display_users {
                width: 100%;
            }
        }

        @media screen and (max-width: 768px) {
            .main-page {
                height: 100% !important;
            }
            .display_users {
                width: 100%;
            }
        }

        @media screen and (max-width: 740px) {
            .social-icons .avatar-img {
                margin-left: 250px;
                height: 200px;
                width: 200px;
            }
            .display th, td {
                padding: 0.21875em 0.355em;
            }
        }

        @media screen and (max-width: 700px) {
            .social-icons .avatar-img {
                margin-left: 200px;
                height: 200px;
                width: 200px;
            }
            .display th, td {
                padding: 0.21875em 0.155em;
                font-size: 12px;
            }
            .display td a {
                font-size: 10px;
                width: 40px;
            }
        }

        @media screen and (max-width: 600px) {
            .display th, td {
                padding: 0.21875em 0.055em;
                font-size: 10px;
                width: 20px;
            }
        }

        @media screen and (max-width: 560px) {
            .display th, td {
                padding: 0.21875em 0.055em;
                font-size: 10px;
                width: 20px;
            }
        }

        @media screen and (max-width: 540px) {
            .social-icons .avatar-img {
                margin-left: 180px;
                height: 200px;
                width: 200px;
            }
            .display th, td {
                padding: 0.21875em 0.055em;
                font-size: 10px;
                width: 20px;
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
            .display th, td {
                padding: 0.21875em 0.005em;
                font-size: 8px;
                width: 20px;
            }
            .display td #active--btn {
                font-size: 8px !important;
                border-radius: 20px;
                padding: 0.21875em 0.005em;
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
            .display th, td {
                padding: 0.21875em 0.001em;
                font-size: 6px;
                width: 10px;
            }
            .display td #active--btn {
                font-size: 6.3px !important;
                border-radius: 20px !important;
                padding: 0.21875em 0.001em;
            }
        }
    </style>

</head>

<body class="top-navbar-fixed">
    <div class="main-wrapper">
            <?php include('includes/topbar.php');?>
        <div class="content-wrapper">
            <div class="content-container">

                <?php include('includes/leftbar.php');?>

                <div class="main-page" style="background-image: url('../images/rivers.jpg'); background-position: center; background-size: cover; background-repeat: no-repeat; background-attachment: fixed; ">
                    <div class="container-fluid">
                        <div class="row page-title-div">
                            <div class="col-sm-6">
                                <h2 class="title">Dashboard</h2>

                            </div>
                            
                        </div>

                    </div>

                    <section class="section">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="color: white;">
                                    <a href='../index.php' class="dashboard-stat" style="background: black">
                                        <span class="number counter"></span>
                                        <span class="name">Login Again</span>
                                        <span class="bg-icon"><i class="fa fa-bank"></i></span>
                                    </a>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="color: white;">
                                    <a href='../change-password.php' class="dashboard-stat grid-item-2">
                                        <span class="number counter"></span>
                                        <span class="name">Change Password</span>
                                        <span class="bg-icon"><i class="fa fa-ticket"></i></span>
                                    </a>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="color: white;">
                                    <a href='../forgot-password.php' class="dashboard-stat grid-item-3">
                                        <span class="number counter"></span>
                                        <span class="name">Forgot Password</span>
                                        <span class="bg-icon"><i class="fa fa-file-text"></i></span>
                                    </a>
                                </div>

                            </div>
                            
                        </div>
                            
                    </section>

                    <section class="display_users container-fluid">
                        <div class = "panel panel-primary" style="margin-top: 30px;">
                            <div class = "panel-heading">
                                <label>REGISTERED USERS</Label>
                            </div>
                            <div class = "panel-body">
                                <button id = "show_itr" style="background-color: orange; border: orange; border-radius: 75px; padding: 10px; color: white;"><span class = "glyphicon glyphicon-plus"></span> ALL USERS</button>
                                <br />
                                <br />
                                <table id = "table" class = "display " width = "100%" cellspacing = "0">
                                    <thead id="theHead">
                                        <tr>
                                            <th>User Id</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Password</th>
                                            <th><center>Status</center></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                        $conn = new mysqli("localhost", "root", "", "complete") or die(mysqli_error());
                                        $query = $conn->query("SELECT * FROM `users` ORDER BY `id`") or die(mysqli_error());
                                        while($fetch = $query->fetch_array()){
                                        // $id = $fetch['email'];
                                        // $q = $conn->query("SELECT COUNT(*) as total FROM `complaints` where `itr_no` = '$id' && `status` = 'Pending'") or die(mysqli_error());
                                        // $f = $q->fetch_array();
                                    ?>
                                        <tr>
                                            <td><?php echo $fetch['id']?></td>
                                            <td><?php echo $fetch['name']?></td>				
                                            <td><?php echo $fetch['email']?></td>				
                                            <td><?php echo md5($fetch['password'])?></td>
                                            <!-- <td><center><a href = "complaints.php?id=<?php echo $fetch['itr_no']?>&fullname=<?php echo $fetch['fullname']?>" style="background-color: orange; font-size: 10px; border: orange; border-radius: 75px; padding: 10px; color: white;" class = "btn btn-sm">Complaints <span class = "badge" style="background-color: white; color: orange"><?php echo $f['total']?></span></a> 
                                            <a href = "edit_patient.php?id=<?php echo $fetch['itr_no']?>&fullname=<?php echo $fetch['fullname']?>" style="border-radius: 75px; padding: 10px; font-size: 10px; width: 80px;" class = "btn btn-sm btn-primary"><span class = "glyphicon glyphicon-pencil"></span> Update</a></center></td> -->
                                            <td><center><a href = "" id="active--btn" style="background-color: orange; font-size: 12px; border: orange; border-radius: 75px; padding: 10px; color: white; width: 80px" class = "btn btn-sm">Active<span class = "badge" style="background-color: white; color: orange"></span></a> 
                                            <!-- <a href = "" style="border-radius: 75px; padding: 10px; font-size: 10px; width: 80px;" class = "btn btn-sm btn-primary"><span class = "glyphicon glyphicon-pencil"></span> Update</a></center></td> -->
                                        </tr>
                                    <?php
                                        }
                                        $conn->close();
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                        
                </div>
            </div>
        </div>
    </div>    

    <!-- <section class="w3l-mockup-form">
        <div class="container">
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
        </div>
    </section> -->

    <script src="../js/jquery.min.js"></script>
    <script>
        $(document).ready(function (c) {
            $('.alert-close').on('click', function (c) {
                $('.main-mockup').fadeOut('slow', function (c) {
                    $('.main-mockup').remove();
                });
            });

            $('.nav_icon').click(function() {
                $('#wrapper').toggle('toggled')
            })
        });

        $(function(){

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
            toastr["success"]( "Welcome on Board, Phyrunez User!");

        });
    </script>

    <!-- <script src="js/jquery/jquery-2.2.4.min.js"></script> -->
    <script src="../js/jquery-ui/jquery-ui.min.js"></script>
    <script src="../js/bootstrap/bootstrap.min.js"></script>
    <script src="../js/pace/pace.min.js"></script>
    <script src="../js/lobipanel/lobipanel.min.js"></script>
    <script src="../js/iscroll/iscroll.js"></script>


    <script src="../js/prism/prism.js"></script>
    <script src="../js/waypoint/waypoints.min.js"></script>
    <script src="../js/counterUp/jquery.counterup.min.js"></script>
    <script src="../js/amcharts/amcharts.js"></script>
    <script src="../js/amcharts/serial.js"></script>
    <script src="../js/amcharts/plugins/export/export.min.js"></script>
    <link rel="stylesheet" href="../js/amcharts/plugins/export/export.css" type="text/css" media="all" />
    <script src="../js/amcharts/themes/light.js"></script>
    <script src="../js/toastr/toastr.min.js"></script>
    <script src="../js/icheck/icheck.min.js"></script>


    <!-- <script src="js/main.js"></script> -->
    <script src="../js/production-chart.js"></script>
    <script src="../js/traffic-chart.js"></script>
    <script src="../js/task-list.js"></script>

</body>

</html> 
<?php } ?> 



