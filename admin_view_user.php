```php
<?php
session_start();
include("config/db.php");

if(!isset($_GET['id']))
{
    header("Location:admin_users.php");
    exit();
}

$id=$_GET['id'];

$user=
mysqli_query(
    $conn,
    "SELECT *
     FROM users
     WHERE user_id='$id'"
);

$row=
mysqli_fetch_assoc(
    $user
);
?>

<!DOCTYPE html>
<html>

<head>

<title>
View User
</title>

<link rel="stylesheet"
href="admin_view_user.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="sidebar">

    <div class="logo">

        <h2>
            SPORT HUB
        </h2>

        <p>
            ADMIN PANEL
        </p>

    </div>

    <ul>

        <li>
            <a href="admin_dashboard.php">
                <i class="fa-solid fa-house"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="admin_booking.php">
                <i class="fa-solid fa-calendar"></i>
                Manage Bookings
            </a>
        </li>

        <li>
            <a href="admin_facilities.php">
                <i class="fa-solid fa-futbol"></i>
                Manage Facilities
            </a>
        </li>

        <li class="active">
            <a href="admin_users.php">
                <i class="fa-solid fa-users"></i>
                Manage Users
            </a>
        </li>

        <li>
            <a href="logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </a>
        </li>

    </ul>

</div>


<div class="main">

    <h1>
        User Details
    </h1>

    <div class="card">

        <div class="group">

            <label>
                User ID
            </label>

            <p>
                <?php echo $row['user_id']; ?>
            </p>

        </div>

        <div class="group">

            <label>
                Full Name
            </label>

            <p>
                <?php echo $row['fullname']; ?>
            </p>

        </div>

        <div class="group">

            <label>
                Email
            </label>

            <p>
                <?php echo $row['email']; ?>
            </p>

        </div>

        <div class="group">

            <label>
                Role
            </label>

            <p>
                <?php echo $row['role']; ?>
            </p>

        </div>

        <a
        href="admin_users.php"
        class="back">

            Back

        </a>

    </div>

</div>

</body>
</html>
```
