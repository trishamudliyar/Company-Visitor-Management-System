<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

/* FIXED SESSION CHECK */
if (strlen($_SESSION['cvmsaid'])==0) {
    header('location:logout.php');
    exit();
}

/* GET ID SAFELY */
$eid = intval($_GET['editid']);

/* FETCH DATA */
$query = mysqli_query($con,"SELECT * FROM tblvisitor WHERE ID='$eid'");
$row = mysqli_fetch_array($query);

/* UPDATE */
if(isset($_POST['update'])){

    $fullname   = $_POST['fullname'];
    $mobile     = $_POST['mobile'];
    $email      = $_POST['email'];
    $address    = $_POST['address'];
    $whomtomeet = $_POST['whomtomeet'];
    $department = $_POST['department'];
    $reasontomeet     = $_POST['ReasontoMeet'];

    $sql=mysqli_query($con,"UPDATE tblvisitor SET
        FullName='$fullname',
        MobileNumber='$mobile',
        Email='$email',
        Address='$address',
        WhomtoMeet='$whomtomeet',
        Department='$department',
        ReasontoMeet='$reasontomeet'
        WHERE ID='$eid'");

    if($sql){
        echo "<script>alert('Visitor updated successfully');</script>";
        echo "<script>window.location.href='manage-newvisitors.php'</script>";
    }else{
        echo "<script>alert('Update failed');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Visitor</title>
<link href="vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f2f2f2">

<div class="container mt-5">
<div class="card p-4 shadow">

<h3 class="mb-4">Edit Visitor</h3>

<form method="post">

<label>Full Name</label>
<input type="text" name="fullname" class="form-control"
value="<?php echo $row['FullName']; ?>" required><br>

<label>Email</label>
<input type="email" name="email" class="form-control"
value="<?php echo $row['Email']; ?>" required><br>

<label>Phone Number</label>
<input type="text" name="mobile" class="form-control"
value="<?php echo $row['MobileNumber']; ?>" required><br>

<label>Address</label>
<input type="text" name="address" class="form-control"
value="<?php echo $row['Address']; ?>" required><br>

<label>Whom To Meet</label>
<input type="text" name="whomtomeet" class="form-control"
value="<?php echo $row['WhomtoMeet']; ?>" required><br>

<label>Department</label>
<input type="text" name="department" class="form-control"
value="<?php echo $row['Department']; ?>" required><br>

<label>Reason To Meet</label>
<input type="text" name="Reason" class="form-control"
value="<?php echo $row['ReasontoMeet']; ?>" required><br>

<button type="submit" name="update" class="btn btn-primary">
Update Visitor
</button>

<a href="manage-newvisitors.php" class="btn btn-secondary">
Cancel
</a>

</form>

</div>
</div>
</body>
</html>
