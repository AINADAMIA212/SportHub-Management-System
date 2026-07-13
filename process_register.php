<?php

include("config/db.php");

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];
$role = $_POST['role'];

$admin_code = "";

if(isset($_POST['admin_code']))
{
    $admin_code = $_POST['admin_code'];
}

if($password != $confirm_password)
{
    echo "<script>
            alert('Password does not match!');
            window.history.back();
          </script>";
    exit();
}

if($role == "admin")
{
    if($admin_code != "SPORTHUBADMIN")
    {
        echo "<script>
                alert('Invalid Admin Code!');
                window.history.back();
              </script>";
        exit();
    }
}

$check =
mysqli_query(
    $conn,
    "SELECT * FROM users
     WHERE email='$email'"
);

if(mysqli_num_rows($check) > 0)
{
    echo "<script>
            alert('Email already exists!');
            window.history.back();
          </script>";
    exit();
}

$hashed_password =
password_hash(
    $password,
    PASSWORD_DEFAULT
);

$sql =
"INSERT INTO users
(fullname,email,password,role)
VALUES
('$fullname',
 '$email',
 '$hashed_password',
 '$role')";

if(mysqli_query($conn,$sql))
{
    echo "<script>
            alert('Registration Successful!');
            window.location='login.php';
          </script>";
}
else
{
    echo "<script>
            alert('Registration Failed!');
            window.history.back();
          </script>";
}

?>