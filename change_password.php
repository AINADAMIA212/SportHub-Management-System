<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$message="";

if(isset($_POST['change']))
{
    $user_id=$_SESSION['user_id'];

    $current=$_POST['current_password'];
    $new=$_POST['new_password'];
    $confirm=$_POST['confirm_password'];

    $query=mysqli_query(
        $conn,
        "SELECT password
         FROM users
         WHERE user_id='$user_id'"
    );

    $row=mysqli_fetch_assoc($query);

    if(!password_verify($current,$row['password']))
{
    $message=
    "<div class='error'>
    Current password is incorrect.
    </div>";
}
    elseif($new!=$confirm)
    {
        $message="<div class='error'>
                    Confirm password does not match.
                  </div>";
    }
    elseif($current==$new)
    {
        $message="<div class='error'>
                    New password must be different.
                  </div>";
    }
    else
    {
        $new_password = password_hash(
    $new,
    PASSWORD_DEFAULT
);

mysqli_query(
    $conn,
    "UPDATE users
     SET password='$new_password'
     WHERE user_id='$user_id'"
);
$message =
"<div class='success'>
Password updated successfully.
Redirecting to dashboard...
</div>";

header("refresh:2;url=customer_dashboard.php");
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>
        Change Password
    </title>

    <link
    rel="stylesheet"
    href="change_password.css">
    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="container">

    <div class="card">

        <div class="left">

            <h1>
                Change Password
            </h1>

            <?php echo $message; ?>

            <form method="POST">

                <label>
                    Current Password
                </label>

                <input
                type="password"
                name="current_password"
                required>

                <label>
                    New Password
                </label>

                <input
                type="password"
                name="new_password"
                required>

                <label>
                    Confirm Password
                </label>

                <input
                type="password"
                name="confirm_password"
                required>

                <button
                type="submit"
                name="change">

                    Update Password

                </button>

            </form>

        </div>


        <div class="right">

            <h2>
                Password Guidelines
            </h2>

            <ul>

                <li>
                    Current password must be correct
                </li>

                <li>
                    New password cannot be empty
                </li>

                <li>
                    Confirm password must match
                </li>

                <li>
                    New password should be different
                </li>

            </ul>

        </div>

    </div>

</div>

</body>
</html>