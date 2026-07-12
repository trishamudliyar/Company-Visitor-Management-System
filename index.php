<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('includes/dbconnection.php');

$msg = ""; // ✅ FIX: define variable first

if (isset($_POST['login'])) {

    $adminuser = $_POST['username'];
    $password  = $_POST['password'];

    $query = mysqli_query(
        $con,
        "SELECT ID FROM tbladmin 
         WHERE UserName='$adminuser' 
         AND Password='$password'"
    );

    if (mysqli_num_rows($query) == 1) {
        $ret = mysqli_fetch_assoc($query);
        $_SESSION['cvmsaid'] = $ret['ID'];
        header('location:dashboard.php');
        exit();
    } else {
        $msg = "Invalid Username or Password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CVMS Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- CSS -->
    <link href="css/font-face.css" rel="stylesheet">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet">
    <link href="vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet">
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet">
    <link href="vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/animsition/animsition.min.css" rel="stylesheet">
    <link href="vendor/wow/animate.css" rel="stylesheet">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet"><style>
.page-content--bge5 {
    background: linear-gradient(135deg, #e3f2fd, #ffffff);
    min-height: 100vh;
}

.login-content {
    background: #ffffff;
    border-radius: 12px;
    padding: 45px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}
</style>

</head>

<body class="animsition">
<div class="page-wrapper">
    <div class="page-content--bge5">
        <div class="container">
            <div class="login-wrap">
                <div class="login-content">

                    <!-- Heading -->
                    <div class="login-logo text-center">
                        <h2 style="color:#007bff;">
                            Company Visitor Management System<br>
                            <small>(CVMS)</small>
                        </h2>
                    </div>

                    <!-- Error Message -->
                    <?php if (!empty($msg)) { ?>
                        <p style="color:red; font-size:16px;" align="center">
                            <?php echo $msg; ?>
                        </p>
                    <?php } ?>

                    <!-- Login Form -->
                    <div class="login-form">
                        <form method="post">
                            <div class="form-group">
                                <label>User Name</label>
                                <input class="au-input au-input--full"
                                       type="text"
                                       name="username"
                                       placeholder="User Name"
                                       required>
                            </div>

                            <div class="form-group">
                                <label>Password</label>
                                <input class="au-input au-input--full"
                                       type="password"
                                       name="password"
                                       placeholder="Password"
                                       required>
                            </div>

                            <div class="login-checkbox">
                                <label>
                                    <a href="forgot-password.php">Forgotten Password?</a>
                                </label>
                            </div>

                            <button class="au-btn au-btn--block au-btn--green m-b-20"
                                    type="submit"
                                    name="login">
                                Login
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS -->
<script src="vendor/jquery-3.2.1.min.js"></script>
<script src="vendor/bootstrap-4.1/popper.min.js"></script>
<script src="vendor/bootstrap-4.1/bootstrap.min.js"></script>
<script src="vendor/animsition/animsition.min.js"></script>
<script src="vendor/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="js/main.js"></script>

</body>
</html>
