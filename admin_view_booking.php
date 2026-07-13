<?php
session_start();
include("config/db.php");

if(!isset($_GET['id']))
{
    header("Location: admin_booking.php");
    exit();
}

$id = $_GET['id'];

$query = mysqli_query(
    $conn,
    "SELECT
        b.*,
        u.fullname,
        u.email,
        f.facility_name
     FROM bookings b
     JOIN users u
     ON b.user_id=u.user_id
     JOIN facilities f
     ON b.facility_id=f.facility_id
     WHERE b.booking_id='$id'"
);

$row = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>
View Booking
</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI';
}

body{
    display:flex;
    background:#f4f7fc;
}

/* SIDEBAR */

.sidebar{
    width:270px;
    height:100vh;
    background:#081c3d;
    color:white;
    position:fixed;
    padding:30px;
}

.logo{
    text-align:center;
    margin-bottom:40px;
}

.logo p{
    margin-top:10px;
    letter-spacing:3px;
}

.sidebar ul{
    list-style:none;
}

.sidebar li{
    margin:15px 0;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px;
    border-radius:15px;
    transition:0.3s;
}

.sidebar a:hover,
.active a{
    background:#2563eb;
}

.sidebar i{
    width:30px;
}

/* MAIN */

.main{
    margin-left:270px;
    width:100%;
    padding:40px;
}

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.topbar h1{
    color:#081c3d;
    font-size:40px;
}

.profile{
    font-size:20px;
    font-weight:600;
}

.card{
    background:white;
    border-radius:25px;
    padding:40px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.card h2{
    color:#081c3d;
    margin-bottom:30px;
}

.info{
    display:grid;
    grid-template-columns:200px 1fr;
    padding:18px 0;
    border-bottom:1px solid #eee;
}

.info label{
    font-weight:700;
    color:#555;
}

.info p{
    color:#111;
    font-size:17px;
}

.confirmed{
    background:#dcfce7;
    color:#15803d;
    padding:8px 18px;
    border-radius:20px;
    display:inline-block;
    font-weight:700;
}

.cancelled{
    background:#fee2e2;
    color:#dc2626;
    padding:8px 18px;
    border-radius:20px;
    display:inline-block;
    font-weight:700;
}

.completed{
    background:#dbeafe;
    color:#2563eb;
    padding:8px 18px;
    border-radius:20px;
    display:inline-block;
    font-weight:700;
}

.buttons{
    margin-top:40px;
    display:flex;
    gap:15px;
}

.edit{
    background:#2563eb;
    color:white;
    text-decoration:none;
    padding:15px 30px;
    border-radius:10px;
    font-weight:600;
}

.back{
    background:#6b7280;
    color:white;
    text-decoration:none;
    padding:15px 30px;
    border-radius:10px;
    font-weight:600;
}

.edit:hover{
    background:#1d4ed8;
}

.back:hover{
    background:#4b5563;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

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

        <li class="active">
            <a href="admin_booking.php">

                <i class="fa-solid fa-calendar-days"></i>

                Manage Bookings

            </a>
        </li>

        <li>
           <a href="admin_users.php">

                <i class="fa-solid fa-futbol"></i>

                Manage Facilities

            </a>
        </li>

        <li>
            <a href="admin_users.php">

                <i class="fa-solid fa-users"></i>

                Manage Users

            </a>
        </li>

        <li>
           <a href="admin_users.php">

                <i class="fa-solid fa-credit-card"></i>

                Payments

            </a>
        </li>

        <li>
            <a href="admin_users.php">

                <i class="fa-solid fa-chart-column"></i>

                Reports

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

    <div class="topbar">

        <h1>
            Booking Details
        </h1>

        <div class="profile">

            <?php echo $_SESSION['fullname']; ?>

        </div>

    </div>

    <div class="card">

        <h2>
            Booking Information
        </h2>

        <div class="info">
            <label>Booking ID</label>
            <p>
                #BK<?php echo str_pad($row['booking_id'],4,"0",STR_PAD_LEFT); ?>
            </p>
        </div>

        <div class="info">
            <label>Customer Name</label>
            <p><?php echo $row['fullname']; ?></p>
        </div>

        <div class="info">
            <label>Email</label>
            <p><?php echo $row['email']; ?></p>
        </div>

        <div class="info">
            <label>Facility</label>
            <p><?php echo $row['facility_name']; ?></p>
        </div>

        <div class="info">
            <label>Booking Date</label>
            <p><?php echo $row['booking_date']; ?></p>
        </div>

        <div class="info">
            <label>Booking Time</label>
            <p><?php echo $row['booking_time']; ?></p>
        </div>

        <div class="info">
            <label>Duration</label>
            <p><?php echo $row['duration']; ?> Hour(s)</p>
        </div>

        <div class="info">
            <label>Players</label>
            <p><?php echo $row['players']; ?></p>
        </div>

        <div class="info">
            <label>Payment Method</label>
            <p><?php echo $row['payment_method']; ?></p>
        </div>

        <div class="info">
            <label>Total Price</label>
            <p>RM <?php echo $row['total_price']; ?></p>
        </div>

        <div class="info">

            <label>Status</label>

            <p>

            <?php
            if($row['status']=="confirmed")
            {
                echo "<span class='confirmed'>Confirmed</span>";
            }
            elseif($row['status']=="cancelled")
            {
                echo "<span class='cancelled'>Cancelled</span>";
            }
            else
            {
                echo "<span class='completed'>Completed</span>";
            }
            ?>

            </p>

        </div>

        <div class="info">
            <label>Booked On</label>
            <p><?php echo $row['booked_at']; ?></p>
        </div>

        <div class="buttons">

            <a
            href="admin_edit_booking.php?id=<?php echo $row['booking_id']; ?>"
            class="edit">

                Edit Booking

            </a>

            <a
            href="admin_booking.php"
            class="back">

                Back

            </a>

        </div>

    </div>

</div>

</body>
</html>