<?php
session_start();
include("config/db.php");

if(!isset($_GET['id']))
{
    header("Location:admin_booking.php");
    exit();
}

$id=$_GET['id'];

$query=
mysqli_query(
    $conn,
    "SELECT
    b.*,
    u.fullname,
    f.facility_name
    FROM bookings b
    JOIN users u
    ON b.user_id=u.user_id
    JOIN facilities f
    ON b.facility_id=f.facility_id
    WHERE b.booking_id='$id'"
);

$row=
mysqli_fetch_assoc($query);

if(isset($_POST['cancel']))
{
    mysqli_query(
        $conn,
        "UPDATE bookings
        SET status='cancelled'
        WHERE booking_id='$id'"
    );

    echo "
    <script>
    alert('Booking cancelled successfully.');
    window.location='admin_booking.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>
Cancel Booking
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
    background:linear-gradient(180deg,#081c3d,#0d2758);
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
    letter-spacing:2px;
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
    width:calc(100% - 270px);
    padding:40px;
}

.topbar{
    display:flex;
    justify-content:space-between;
    margin-bottom:30px;
}

.topbar h1{
    font-size:40px;
    color:#081c3d;
}

.profile{
    font-size:20px;
    font-weight:600;
}

.card{
    background:white;
    border-radius:20px;
    padding:40px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.warning{
    background:#fee2e2;
    color:#dc2626;
    padding:20px;
    border-radius:15px;
    margin-bottom:30px;
    font-size:18px;
}

.info{
    margin:20px 0;
}

.info p{
    margin:10px 0;
    font-size:17px;
}

.buttons{
    margin-top:30px;
    display:flex;
    gap:15px;
}

.cancel-btn{
    background:#ef4444;
    color:white;
    border:none;
    padding:15px 30px;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
    font-weight:600;
}

.back-btn{
    background:#6b7280;
    color:white;
    text-decoration:none;
    padding:15px 30px;
    border-radius:10px;
    font-weight:600;
}

.cancel-btn:hover{
    background:#dc2626;
}

.back-btn:hover{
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
            Cancel Booking
        </h1>

        <div class="profile">

            <?php echo $_SESSION['fullname']; ?>

        </div>

    </div>

    <div class="card">

        <div class="warning">

            ⚠ Are you sure you want to cancel this booking?

        </div>

        <div class="info">

            <p>
                <b>Booking ID:</b>
                #BK<?php echo str_pad($row['booking_id'],4,"0",STR_PAD_LEFT); ?>
            </p>

            <p>
                <b>Customer:</b>
                <?php echo $row['fullname']; ?>
            </p>

            <p>
                <b>Facility:</b>
                <?php echo $row['facility_name']; ?>
            </p>

            <p>
                <b>Date:</b>
                <?php echo $row['booking_date']; ?>
            </p>

            <p>
                <b>Time:</b>
                <?php echo $row['booking_time']; ?>
            </p>

        </div>

        <form method="POST">

            <div class="buttons">

                <button
                type="submit"
                name="cancel"
                class="cancel-btn">

                    Cancel Booking

                </button>

                <a
                href="admin_booking.php"
                class="back-btn">

                    Back

                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>