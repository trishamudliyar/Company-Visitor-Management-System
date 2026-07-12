<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/dbconnection.php');

if (strlen($_SESSION['cvmsaid'])==0) {
  header('location:logout.php');
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<link href="css/font-face.css" rel="stylesheet">
<link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet">
<link href="vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet">
<link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet">
<link href="vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet">
<link href="css/theme.css" rel="stylesheet">

<style>

/* ===== STAT CARDS ===== */
.visitor-card{
    background: linear-gradient(135deg, #8e88c1, #e1e4f1);
    border-radius:18px;
    padding:25px;
    box-shadow:0 12px 28px rgba(0,0,0,0.15);
    transition:0.3s;
}

.visitor-card:hover{
    transform:translateY(-6px);
}

.visitor-text h2{
    margin:0;
    font-size:38px;
    font-weight:700;
    color:#000;
}

.visitor-text span{
    font-size:14px;
    font-weight:500;
    color:#000;
}

.visitor-icon{
    width:60px;
    height:60px;
    border-radius:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    background: linear-gradient(135deg,#4e29a4,#2acac7);
    color:#fff;
    font-size:22px;
}

/* ===== SUMMARY BOX STYLE ===== */
.summary-box{
    background:#ffffff;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    transition:0.3s;
}

.summary-box:hover{
    transform:translateY(-5px);
}

.summary-box h3{
    font-size:36px;
    font-weight:700;
    margin-bottom:10px;
}

.summary-box p{
    font-size:14px;
    color:#6c757d;
}

</style>
</head>

<body class="animsition">
<div class="page-wrapper">

<?php include_once('includes/sidebar.php'); ?>

<div class="page-container">
<?php include_once('includes/header.php'); ?>

<div class="main-content">
<div class="section__content section__content--p30">
<div class="container-fluid">
<div class="row">

<?php
// Today Visitors In
$q_in = mysqli_query($con,"
    SELECT ID FROM tblvisitor 
    WHERE DATE(EnterDate)=CURDATE()
");
$today_in = mysqli_num_rows($q_in);

// Today Visitors Out
$q_out = mysqli_query($con,"
    SELECT ID FROM tblvisitor 
    WHERE DATE(OutTime)=CURDATE()
");
$today_out = mysqli_num_rows($q_out);

// Currently Inside
$q_current = mysqli_query($con,"
    SELECT ID FROM tblvisitor 
    WHERE OutTime IS NULL OR OutTime=''
");
$current_inside = mysqli_num_rows($q_current);

// Monthly Visitors
$q_month = mysqli_query($con,"
    SELECT ID FROM tblvisitor 
    WHERE MONTH(EnterDate)=MONTH(CURDATE()) 
    AND YEAR(EnterDate)=YEAR(CURDATE())
");
$monthly = mysqli_num_rows($q_month);

// Total Visitors
$q_total = mysqli_query($con,"SELECT ID FROM tblvisitor");
$total = mysqli_num_rows($q_total);
?>

<!-- ================= TODAY ACTIVITY ================= -->

<div class="col-12">
<h3 class="mb-4">Current Activity</h3>
</div>

<div class="col-xl-4 col-md-6 mb-4">
<div class="visitor-card d-flex justify-content-between align-items-center">
<div class="visitor-text">
<h2><?php echo $today_in; ?></h2>
<span>Visitors In</span>
</div>
<div class="visitor-icon">
<i class="zmdi zmdi-sign-in"></i>
</div>
</div>
</div>

<div class="col-xl-4 col-md-6 mb-4">
<div class="visitor-card d-flex justify-content-between align-items-center">
<div class="visitor-text">
<h2><?php echo $today_out; ?></h2>
<span>Visitors Out</span>
</div>
<div class="visitor-icon">
<i class="zmdi zmdi-power"></i>
</div>
</div>
</div>

<div class="col-xl-4 col-md-6 mb-4">
<div class="visitor-card d-flex justify-content-between align-items-center">
<div class="visitor-text">
<h2><?php echo $current_inside; ?></h2>
<span>Currently Inside</span>
</div>
<div class="visitor-icon">
<i class="zmdi zmdi-accounts-alt"></i>
</div>
</div>
</div>

<!-- ================= SUMMARY SECTION ================= -->

<div class="col-12 mt-5">
<h3 class="mb-4">Overall Summary</h3>
</div>

<div class="col-md-6 mb-4">
<div class="summary-box text-center p-4">
<h3><?php echo $monthly; ?></h3>
<p>This Month Visitors</p>
</div>
</div>

<div class="col-md-6 mb-4">
<div class="summary-box text-center p-4">
<h3><?php echo $total; ?></h3>
<p>Total Visitors</p>
</div>
</div>

</div>
</div>
</div>
</div>

<?php include_once('includes/footer.php'); ?>

</div>
</div>

<script src="vendor/jquery-3.2.1.min.js"></script>
<script src="vendor/bootstrap-4.1/bootstrap.min.js"></script>
<script src="js/main.js"></script>

</body>
</html>
<?php } ?>
