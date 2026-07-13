<?php
session_start();
include("config/db.php");

if(!isset($_GET['id']))
{
    header("Location:admin_facilities.php");
    exit();
}

$id=$_GET['id'];

mysqli_query(
    $conn,
    "DELETE FROM facilities
     WHERE facility_id='$id'"
);

header(
    "Location:admin_facilities.php"
);
exit();
?>