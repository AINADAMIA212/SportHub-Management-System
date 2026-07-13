<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$fullname = mysqli_real_escape_string(
    $conn,
    $_POST['fullname']
);

$email = mysqli_real_escape_string(
    $conn,
    $_POST['email']
);

/* UPDATE DATABASE */

$sql =
"UPDATE users
SET
    fullname='$fullname',
    email='$email'
WHERE
    user_id='$user_id'";

if(mysqli_query($conn,$sql))
{
    /* UPDATE SESSION */

    $_SESSION['fullname'] = $fullname;
    $_SESSION['email'] = $email;

    header(
        "Location: profile.php?success=Profile updated successfully"
    );
}
else
{
    header(
        "Location: profile.php?error=Failed to update profile"
    );
}
?>