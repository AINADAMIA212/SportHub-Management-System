<?php

session_start();

include("config/db.php");

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users
        WHERE email = '$email'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 1)
{
    $user = mysqli_fetch_assoc($result);

    if(password_verify(
            $password,
            $user['password']))
    {
        $_SESSION['user_id']
            = $user['user_id'];

        $_SESSION['fullname']
            = $user['fullname'];

        $_SESSION['role']
            = $user['role'];

        // ADMIN
        if($user['role'] == "admin")
        {
            header(
                "Location: admin_dashboard.php"
            );
            exit();
        }

        // CUSTOMER
        else
        {
            header(
                "Location: customer_dashboard.php"
            );
            exit();
        }
    }

    else
    {
        header(
            "Location: login.php?error=Incorrect email or password"
        );
        exit();
    }
}

else
{
    header(
        "Location: login.php?error=Incorrect email or password"
    );
    exit();
}

?>