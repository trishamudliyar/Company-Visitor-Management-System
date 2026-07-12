<?php
include('includes/dbconnection.php');

if ($con) {
    echo "Database Connected Successfully";
} else {
    echo "Database Connection Failed";
}
?>