<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$facility=
mysqli_query(
    $conn,
    "SELECT *
     FROM facilities
     ORDER BY facility_id"
);
?>

<!DOCTYPE html>
<html>

<head>

    <title>
        View Facilities
    </title>

    <link rel="stylesheet"
      href="view_facilities.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">

        <img src="images/logo.png">

        <p>
            PLAY • BOOK • ENJOY
        </p>

    </div>

    <ul>

        <li>
            <a href="customer_dashboard.php">

                <i class="fa-solid fa-house"></i>

                Dashboard

            </a>
        </li>

        <li class="active">

            <a href="view_facilities.php">

                <i class="fa-solid fa-futbol"></i>

                View Facilities

            </a>

        </li>

        <li>

            <a href="my_booking.php">

                <i class="fa-solid fa-bookmark"></i>

                My Booking

            </a>

        </li>

        <li>

            <a href="profile.php">

                <i class="fa-solid fa-user"></i>

                Profile

            </a>

        </li>

        <li>

            <a href="change_password.php">

                <i class="fa-solid fa-lock"></i>

                Change Password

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


<!-- MAIN -->

<div class="main">

    <div class="top">

        <div>

            <h1>
                Sports Facilities
            </h1>

            <p>
                Find and book your favorite sports facilities
            </p>

        </div>

    <!-- TOP -->

    <div class="topbar">

        <div class="profile">

            <i class="fa-solid fa-circle-user"></i>

            <?php
            echo $_SESSION['fullname'];
            ?>

        </div>

    </div>

    </div>


    <!-- SEARCH -->

    <div class="search">

        <i class="fa-solid fa-magnifying-glass"></i>

        <input
            type="text"
            placeholder="Search facilities...">

        <button>
            Filter
        </button>

    </div>


    <!-- FACILITIES -->

    <div class="facilities">

<?php
while(
$row=
mysqli_fetch_assoc(
$facility))
{
?>

        <div class="facility-card">

            <img
            src="images/<?php echo $row['image']; ?>">

            <div class="content">

                <h2>

                    <?php
                    echo
                    $row['facility_name'];
                    ?>

                </h2>

                <p>

                    ✓

                    <?php
                    echo
                    $row['category'];
                    ?>

                    Facility

                </p>

                <p>

                    ✓ Maximum

                    <?php
                    echo
                    $row['max_players'];
                    ?>

                    Players

                </p>

                <p>

                    Status :

<?php
if(
$row['status']=="Available")
{
?>

<span class="available">

Available

</span>

<?php
}
elseif(
$row['status']=="Under Maintenance")
{
?>

<span class="maintenance">

Under Maintenance

</span>

<?php
}
elseif(
$row['status']=="Full Booking")
{
?>

<span class="full">

Full Booking

</span>

<?php
}
else
{
?>

<span class="closed">

Closed

</span>

<?php
}
?>

                </p>

                <h3>

                    RM

                    <?php
                    echo
                    $row['price'];
                    ?>

                    <span>
                        / hour
                    </span>

                </h3>

<?php
if(
$row['status']=="Available")
{
?>

<a
href="book_facility.php?id=<?php echo $row['facility_id']; ?>"
class="book-btn">

    Book Now

</a>

<?php
}
elseif(
$row['status']=="Under Maintenance")
{
?>

<button
class="maintenance-btn"
disabled>

    Under Maintenance

</button>

<?php
}
elseif(
$row['status']=="Full Booking")
{
?>

<button
class="full-btn"
disabled>

    Full Booking

</button>

<?php
}
else
{
?>

<button
class="closed-btn"
disabled>

    Closed

</button>

<?php
}
?>

            </div>

        </div>

<?php
}
?>

    </div>


    <!-- BOTTOM -->

    <div class="bottom">

        <div>

            <i class="fa-solid fa-shield"></i>

            <h3>
                Safe & Secure
            </h3>

        </div>

        <div>

            <i class="fa-regular fa-clock"></i>

            <h3>
                Easy Booking
            </h3>

        </div>

        <div>

            <i class="fa-solid fa-headset"></i>

            <h3>
                24/7 Support
            </h3>

        </div>

        <div>

            <i class="fa-regular fa-star"></i>

            <h3>
                Best Facilities
            </h3>

        </div>

    </div>

</div>

</body>
</html>
