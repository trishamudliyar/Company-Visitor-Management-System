<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['cvmsaid'])==0) {
    header('location:logout.php');
} else {

if(isset($_GET['vid'])) {
    $vid = intval($_GET['vid']);
    mysqli_query($con,"DELETE FROM tblvisitor WHERE ID='$vid'");
    echo "<script>alert('Visitor deleted successfully');</script>";
    echo "<script>window.location.href='manage-newvisitors.php'</script>";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Visitors | CVMS</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="css/font-face.css" rel="stylesheet">
<link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet">
<link href="vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet">
<link href="css/theme.css" rel="stylesheet">

<style>
body { background:#f2f2f2; color:#333; }

.table {
    background:#fff;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 6px 16px rgba(139, 95, 95, 0.08);
}

.table thead {
    background:#eeeeee;
    font-weight:600;
}

.table-striped tbody tr:nth-child(odd) {
    background:#f9f9f9;
}

.action-icons a {
    margin-right:10px;
    color:#4a4a4a;
}
.action-icons a.delete {
    color:#a94442;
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

<div class="table-responsive">
<table class="table table-striped">
<thead>
<tr>
    <th>S.No</th>
    <th>Full Name</th>
    <th>Contact</th>
    <th>Email</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
<?php
$ret=mysqli_query($con,"select * from tblvisitor");
$cnt=1;
while($row=mysqli_fetch_array($ret)){
?>
<tr>
    <td><?php echo $cnt;?></td>
    <td><?php echo $row['FullName'];?></td>
    <td><?php echo $row['MobileNumber'];?></td>
    <td><?php echo $row['Email'];?></td>
    <td class="action-icons">
    <!-- EDIT -->
    <a href="edit-visitor.php?editid=<?php echo $row['ID'];?>" title="Edit">
        <i class="fa fa-pencil"></i>
    </a>
        <a href="manage-newvisitors.php?vid=<?php echo $row['ID'];?>"
           onclick="return confirm('Delete this visitor?');"
           class="delete">
            <i class="fa fa-trash"></i>
        </a>
    </td>
</tr>
<?php $cnt++; } ?>
</tbody>
</table>
</div>

<?php include_once('includes/footer.php'); ?>

</div>
</div>
</div>
</div>

<script src="vendor/jquery-3.2.1.min.js"></script>
<script src="vendor/bootstrap-4.1/bootstrap.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
<?php } ?>
