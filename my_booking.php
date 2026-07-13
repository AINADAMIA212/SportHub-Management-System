<?php
session_start();

include("config/db.php");

$user_id = $_SESSION['user_id'];

/* GET BOOKINGS */

$sql = "
SELECT
    b.*,
    f.facility_name
FROM bookings b
JOIN facilities f
ON b.facility_id = f.facility_id
WHERE b.user_id='$user_id'
ORDER BY b.booking_id DESC
";

$result = mysqli_query($conn,$sql);

/* TOTAL BOOKING */

$total_booking =
mysqli_num_rows($result);

/* UPCOMING */

$today = date("Y-m-d");

$upcoming_query =
mysqli_query(
$conn,
"SELECT *
 FROM bookings
 WHERE user_id='$user_id'
 AND booking_date>='$today'
 AND status='confirmed'"
);

$upcoming =
mysqli_num_rows(
$upcoming_query
);

/* HOURS PLAYED */

$hours_query =
mysqli_query(
$conn,
"SELECT SUM(duration)
 AS total_hours
 FROM bookings
 WHERE user_id='$user_id'"
);

$hours =
mysqli_fetch_assoc(
$hours_query
);

$total_hours =
$hours['total_hours'];

if($total_hours=="")
{
    $total_hours=0;
}

/* REWARD */

$reward =
$total_booking * 10;

include("config/db.php");

$user_id = $_SESSION['user_id'];

$sql = "
SELECT
    b.*,
    f.facility_name
FROM bookings b
JOIN facilities f
ON b.facility_id = f.facility_id
WHERE b.user_id='$user_id'
ORDER BY b.booking_id DESC
";

$result = mysqli_query($conn,$sql);

$total =
mysqli_num_rows($result);

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>My Booking</title>

    <link rel="stylesheet"
          href="my_booking.css">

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

        <li>
            <a href="view_facilities.php">
                <i class="fa-solid fa-futbol"></i>
                View Facilities
            </a>
        </li>

        <li class="active">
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
                My Booking
            </h1>

            <p>
                Dashboard > My Booking
            </p>

        </div>

        <div class="profile">

            <i class="fa-regular fa-bell"></i>

            <?php echo $_SESSION['fullname']; ?>

        </div>

    </div>


    <!-- STATISTICS -->

    <div class="stats">

        <div class="card blue">

            <i class="fa-regular fa-calendar"></i>

            <div>

               <h2><?php echo $total_booking; ?></h2>
               <p>Total Booking</p>

            </div>

        </div>


        <div class="card green">

            <i class="fa-regular fa-clock"></i>

            <div>

                <h2><?php echo $upcoming; ?></h2>

                <p>Upcoming Booking</p>

            </div>

        </div>


        <div class="card purple">

            <i class="fa-solid fa-stopwatch"></i>

            <div>

                <h2><?php echo $total_hours; ?></h2>

                <p>Hours Played</p>

            </div>

        </div>


        <div class="card orange">

            <i class="fa-solid fa-gift"></i>

            <div>

                <h2><?php echo $reward; ?></h2>

                <p>Reward Points</p>

            </div>

        </div>

    </div>


    <!-- NO BOOKING -->

    <?php

mysqli_data_seek($result,0);

if($total_booking == 0)
{
?>

<div class="empty-booking">

    <i class="fa-regular fa-clipboard"></i>

    <h2>
        No Booking Available
    </h2>

    <p>
        You have not made any bookings yet.
    </p>

    <button
    onclick="window.location='view_facilities.php'">

        Browse Facilities

    </button>

</div>

<?php
}
else
{
?>

<div class="booking-title">

    <i class="fa-regular fa-calendar"></i>

    <h2>
        Your Bookings
    </h2>

</div>

<div class="booking-list">

<?php

while($row =
mysqli_fetch_assoc($result))
{

    $image = "";

    if($row['facility_name']
        == "Badminton Court")
    {
        $image =
        "images/badminton.jpg";
    }

    elseif(
        $row['facility_name']
        == "Futsal Court")
    {
        $image =
        "images/futsal.jpg";
    }

    elseif(
        $row['facility_name']
        == "Basketball Court")
    {
        $image =
        "images/basketball.jpg";
    }

    else
    {
        $image =
        "images/pickleball.jpg";
    }

?>

<div class="booking-card">

    <!-- IMAGE -->
    <div class="booking-left">

        <img
        src="<?php echo $image; ?>"
        class="booking-image">

    </div>


    <!-- DETAILS -->
    <div class="booking-center">

        <h2>
            <?php echo $row['facility_name']; ?>
        </h2>

        <div class="booking-grid">

            <div>
                <span>📅 Date</span>
                <p><?php echo $row['booking_date']; ?></p>
            </div>

            <div>
                <span>🕒 Time</span>
                <p><?php echo $row['booking_time']; ?></p>
            </div>

            <div>
                <span>👥 Players</span>
                <p><?php echo $row['players']; ?></p>
            </div>

            <div>
                <span>⏱ Duration</span>
                <p><?php echo $row['duration']; ?> Hour</p>
            </div>

            <div>
                <span>💳 Payment</span>
                <p><?php echo $row['payment_method']; ?></p>
            </div>

            <div>
                <span>💰 Total</span>
                <p>RM <?php echo $row['total_price']; ?></p>
            </div>

        </div>

    </div>

    <!-- STATUS -->
    <div class="booking-status">

        <div class="status
        <?php
        if($row['status']=="confirmed")
            echo " confirmed";
        elseif($row['status']=="cancelled")
            echo " cancelled";
        else
            echo " completed";
        ?>">
            <?php
            if($row['status']=="confirmed")
                echo "✓ Confirmed";
            elseif($row['status']=="cancelled")
                echo "✖ Cancelled";
            else
                echo "✓ Completed";
            ?>
        </div>

    </div>

    <!-- INFO -->
    <div class="booking-info-right">

        <p>Booking ID</p>

        <h4>
            #BK
            <?php
            echo str_pad(
                $row['booking_id'],
                4,
                "0",
                STR_PAD_LEFT
            );
            ?>
        </h4>

        <p>Booked On</p>

        <small>
            <?php echo $row['booked_at']; ?>
        </small>

    </div>

    <!-- BUTTON -->
    <div class="booking-action">

        <?php
        if($row['status']!="cancelled")
        {
        ?>

            <a
            href="edit_booking.php?id=<?php echo $row['booking_id']; ?>"
            class="edit-btn">
                Edit Booking
            </a>

            <a
            href="cancel_booking.php?id=<?php echo $row['booking_id']; ?>"
            class="cancel-btn">
                Cancel Booking
            </a>

        <?php
        }
        else
        {
        ?>

            <div class="cancel-message">
                This booking has been cancelled.
            </div>

        <?php
        }
        ?>

    </div>

</div>

<?php
}
?>

</div>

<?php
}
?>

    <!-- SUPPORT -->

    <div class="support">

        <div>

            <h3>
                Need Help?
            </h3>

            <p>
                If you have any questions,
                please contact our support team.
            </p>

        </div>

        <button>
            Contact Support
        </button>

    </div>

</div>

</body>
</html>