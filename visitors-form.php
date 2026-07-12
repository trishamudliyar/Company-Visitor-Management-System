<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/dbconnection.php');

if (strlen($_SESSION['cvmsaid']) == 0) {
    header('location:logout.php');
    exit();
}

if (isset($_POST['submit'])) {

    $email = $_POST['email'];
    $mobile = $_POST['mobilenumber'];

    // 🔎 Check if visitor already exists (by Email OR Mobile)
    $check = $con->prepare("SELECT ID FROM tblvisitor WHERE Email=? OR MobileNumber=?");
    $check->bind_param("ss", $email, $mobile);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $_SESSION['error'] = "Visitor already exists!";
        $check->close();
        header("Location: visitors-form.php");
        exit();
    }
    $check->close();

    // ✅ Insert new visitor
    $stmt = $con->prepare(
        "INSERT INTO tblvisitor 
        (FullName, Email, MobileNumber, Address, WhomtoMeet, Department, ReasontoMeet)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssssss",
        $_POST['fullname'],
        $email,
        $mobile,
        $_POST['address'],
        $_POST['whomtomeet'],
        $_POST['department'],
        $_POST['reasontomeet']
    );

    if ($stmt->execute()) {
        $_SESSION['success'] = "Visitor added successfully";
    } else {
        $_SESSION['error'] = "Something went wrong. Please try again.";
    }

    $stmt->close();
    header("Location: visitors-form.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet">
<meta charset="UTF-8">
<title>New Visitor | CVMS</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet">
<link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet">
<link href="css/theme.css" rel="stylesheet">

<style>
    /* Fix icon visibility */
.zmdi, .fa {
    font-size: 18px;
    color: #0b0b0c !important;
}

body { background:#f2f2f2; color:#333; }
.card { border-radius:12px; border:1px solid #744343; box-shadow:0 6px 16px rgba(0,0,0,.08); }
.card-header { background:#f8f8f8; font-weight:600; }
label i { color:#4a4a4a; margin-right:6px; }

.btn-primary {
    background:#4a4a4a;
    border-color:#4a4a4a;
}
.btn-primary:hover {
    background:#2f2f2f;
    border-color:#2f2f2f;
}
</style>
</head>

<body class="animsition">
<div class="page-wrapper">

        <?php include_once('includes/sidebar.php'); ?>
        <!-- END HEADER MOBILE-->

        <!-- MENU SIDEBAR-->
        
        <!-- END MENU SIDEBAR-->

        <!-- PAGE CONTAINER-->
        <div class="page-container">
            <!-- HEADER DESKTOP-->
            <?php include_once('includes/header.php'); ?>
            <!-- HEADER DESKTOP-->

            <!-- MAIN CONTENT-->
            <div class="main-content">
                <div class="section__content section__content--p30">
                     <div class="container-fluid">

<?php
if (isset($_SESSION['success'])) {
    echo "<div class='alert alert-success'>{$_SESSION['success']}</div>";
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    echo "<div class='alert alert-danger'>{$_SESSION['error']}</div>";
    unset($_SESSION['error']);
}
?>

<div class="card">
    <div class="card-header">
        <i class="fa fa-user-plus"></i> <strong>Add</strong> New Visitor
    </div>
    <div class="card-body">
        <form method="post">
            <div class="form-group">
                <label><i class="fa fa-user"></i> Full Name</label>
                <input type="text" name="fullname" class="form-control" required>
            </div>

            <div class="form-group">
                <label><i class="fa fa-envelope"></i> Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="form-group">
                <label><i class="fa fa-phone"></i> Phone Number</label>
                <input type="text" name="mobilenumber" maxlength="10" class="form-control" required>
            </div>

            <div class="form-group">
                <label><i class="fa fa-map-marker"></i> Address</label>
                <textarea name="address" class="form-control" required></textarea>
            </div>

            <div class="form-group">
                <label><i class="fa fa-user-circle"></i> Whom To Meet</label>
                <input type="text" name="whomtomeet" class="form-control" required>
            </div>

            <div class="form-group">
                <label><i class="fa fa-building"></i> Department</label>
                <select name="department" class="form-control" required>
                    <option value="">Select Department</option>
                    <?php
                    $ret=mysqli_query($con,"SELECT departmentName FROM tbldepartments");
                    while($row=mysqli_fetch_array($ret)){
                        echo "<option>{$row['departmentName']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label><i class="fa fa-comment"></i> Reason To Meet</label>
                <input type="text" name="reasontomeet" class="form-control" required>
            </div>

             <div class="card-footer">
                                        <p style="text-align: center;"><button type="submit" name="submit" id="submit" class="btn btn-primary btn-sm">Submit
                                        </button></p>
                                        
                                    </div>
        </form>
    </div>
</div>

</div>
</div>

<?php include_once('includes/footer.php'); ?>
</div>
</div>
  </div>
        </div>
   </div>
    </div>
  <!-- Jquery JS-->
<script src="vendor/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap JS-->
<script src="vendor/bootstrap-4.1/bootstrap.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
