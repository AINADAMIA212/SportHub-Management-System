<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* TOTAL BOOKING */

$total_sql = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM bookings
     WHERE user_id='$user_id'"
);

$total = mysqli_fetch_assoc($total_sql)['total'];


/* UPCOMING */

$today = date("Y-m-d");

$upcoming_sql = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM bookings
     WHERE user_id='$user_id'
     AND status!='cancelled'"
);

$upcoming =
mysqli_fetch_assoc($upcoming_sql)['total'];


/* HOURS */

$hours_sql = mysqli_query(
    $conn,
    "SELECT SUM(duration) AS total
    FROM bookings
    WHERE user_id='$user_id'
    AND status!='cancelled'"
);

$hours =
mysqli_fetch_assoc($hours_sql)['total'];

if($hours=="")
{
    $hours=0;
}


/* REWARD */

$reward = $total * 10;
?>

<!DOCTYPE html>
<html>

<head>

    <title>Customer Dashboard</title>

    <link rel="stylesheet"
          href="customer_dashboard.css">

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

        <li class="active">
            <a href="customer_dashboard.php">
                <i class="fa-solid fa-house"></i>
                Dashboard
            </a>
        </li>

        <li>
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

    <!-- TOP -->

    <div class="topbar">

        <div class="profile">

            <i class="fa-solid fa-circle-user"></i>

            <?php
            echo $_SESSION['fullname'];
            ?>

        </div>

    </div>


    <!-- WELCOME -->

    <div class="welcome">

        <div class="welcome-text">

            <h1>

                Welcome Back,

                <span>

                    <?php
                    echo $_SESSION['fullname'];
                    ?>

                </span>

                👋

            </h1>

            <p>

                Ready to play?
                Book your favorite sports facility.

            </p>

        </div>

        <div class="welcome-image">

            <img
            src="images/banner.png">

        </div>

    </div>


    <!-- STATISTICS -->

    <div class="cards">

        <div class="card purple">

            <i class="fa-solid fa-calendar-days"></i>

            <h2>
                <?php echo $total; ?>
            </h2>

            <p>
                Total Booking
            </p>

        </div>


        <div class="card green">

            <i class="fa-regular fa-clock"></i>

            <h2>
                <?php echo $upcoming; ?>
            </h2>

            <p>
                Upcoming Booking
            </p>

        </div>


        <div class="card blue">

            <i class="fa-solid fa-stopwatch"></i>

            <h2>
                <?php echo $hours; ?>
            </h2>

            <p>
                Hours Played
            </p>

        </div>


        <div class="card orange">

            <i class="fa-solid fa-star"></i>

            <h2>
                <?php echo $reward; ?>
            </h2>

            <p>
                Reward Points
            </p>

        </div>

    </div>


    <!-- CONTENT -->

    <div class="content">

        <!-- MY BOOKING -->

    <div class="booking">

        <h2>
            My Booking
        </h2>

<?php

$booking = mysqli_query(
    $conn,
    "SELECT b.*,f.facility_name
     FROM bookings b
     JOIN facilities f
     ON b.facility_id=f.facility_id
     WHERE b.user_id='$user_id'
     ORDER BY b.booking_id DESC
     LIMIT 1"
);

if(mysqli_num_rows($booking)>0)
{
    $row = mysqli_fetch_assoc($booking);

    $image = "images/badminton.jpg";

    if($row['facility_name']=="Futsal Court")
    {
        $image = "images/futsal.jpg";
    }
    elseif($row['facility_name']=="Basketball Court")
    {
        $image = "images/basketball.jpg";
    }
    elseif($row['facility_name']=="Pickleball Court")
    {
        $image = "images/pickleball.jpg";
    }
?>

        <div class="booking-card">

    <div class="booking-left">
        <img
        src="<?php echo $image; ?>"
        class="booking-img">
    </div>

    <div class="booking-right">

        <h3>
            <?php echo $row['facility_name']; ?>
        </h3>

        <div class="booking-detail">

            <p>
                <i class="fa-solid fa-calendar-days"></i>
                <?php echo $row['booking_date']; ?>
            </p>

            <p>
                <i class="fa-solid fa-clock"></i>
                <?php echo $row['booking_time']; ?>
            </p>

            <p>
                <i class="fa-solid fa-users"></i>
                <?php echo $row['players']; ?>
                Players
            </p>

            <p>
                <i class="fa-solid fa-hourglass"></i>
                <?php echo $row['duration']; ?>
                Hour(s)
            </p>

            <p>
                <i class="fa-solid fa-money-bill"></i>
                RM <?php echo $row['total_price']; ?>
            </p>

            <p>
                <i class="fa-solid fa-credit-card"></i>
                <?php echo $row['payment_method']; ?>
            </p>

        </div>

        <div class="status
<?php
if($row['status']=="confirmed")
{
    echo " confirmed";
}
elseif($row['status']=="cancelled")
{
    echo " cancelled";
}
elseif($row['status']=="completed")
{
    echo " completed";
}
?>">

<?php
if($row['status']=="confirmed")
{
    echo "✓ Confirmed";
}
elseif($row['status']=="cancelled")
{
    echo "✖ Cancelled";
}
elseif($row['status']=="completed")
{
    echo "★ Completed";
}
?>

</div>

        <div class="booking-button">
            <a href="my_booking.php" class="view-btn">
                View Details
            </a>
        </div>

    </div>

</div>

<?php
}
else
{
?>

        <div class="empty">

            <i class="fa-regular fa-clipboard"></i>

            <h3>
                No Booking Available
            </h3>

            <p>
                You have not made any bookings yet.
            </p>

            <button
            onclick="window.location='view_facilities.php'">

                Book Now

            </button>

        </div>

<?php
}
?>

    </div>


    <!-- QUICK ACTION -->

    <div class="action">

        <h2>
            Quick Actions
        </h2>

        <div class="action-card blue-card">

            <i class="fa-solid fa-calendar-plus"></i>

            <div>

                <h3>
                    Book Facility
                </h3>

                <p>
                    Book your favorite sports facility
                </p>

            </div>

        </div>

        <div class="action-card green-card">

            <i class="fa-solid fa-futbol"></i>

            <div>

                <h3>
                    View Facilities
                </h3>

                <p>
                    Explore facilities
                </p>

            </div>

        </div>

        <div class="action-card purple-card">

            <i class="fa-solid fa-bookmark"></i>

            <div>

                <h3>
                    My Booking
                </h3>

                <p>
                    View and manage bookings
                </p>

            </div>

        </div>

    </div>

</div>

</div>

</body>
</html>