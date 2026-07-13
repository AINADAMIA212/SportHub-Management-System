<?php
session_start();
include("config/db.php");

$id = $_GET['id'];

if(isset($_POST['update']))
{
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    $duration = $_POST['duration'];
    $players = $_POST['players'];
    $status = $_POST['status'];

    mysqli_query(
        $conn,
        "UPDATE bookings
         SET
         booking_date='$booking_date',
         booking_time='$booking_time',
         duration='$duration',
         players='$players',
         status='$status'
         WHERE booking_id='$id'"
    );

    echo "
    <script>
    alert('Booking updated successfully');
    window.location='admin_booking.php';
    </script>";
}

$query =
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

$row =
mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>
Edit Booking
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
    font-size:40px;
    color:#081c3d;
}

.profile{
    font-size:20px;
    font-weight:600;
}

.card{
    background:white;
    padding:40px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.card h2{
    color:#081c3d;
    margin-bottom:30px;
}

.form-group{
    margin-bottom:25px;
}

.form-group label{
    display:block;
    margin-bottom:10px;
    font-weight:600;
}

.form-group input,
.form-group select{
    width:100%;
    padding:15px;
    border:1px solid #ddd;
    border-radius:10px;
    font-size:16px;
}

.buttons{
    margin-top:30px;
    display:flex;
    gap:15px;
}

.update{
    background:#2563eb;
    color:white;
    border:none;
    padding:15px 30px;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
}

.back{
    background:#6b7280;
    color:white;
    text-decoration:none;
    padding:15px 30px;
    border-radius:10px;
}

.info{
    background:#eef4ff;
    padding:20px;
    border-radius:15px;
    margin-bottom:30px;
}

.info p{
    margin:8px 0;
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
            Edit Booking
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

            <p>
                <b>Customer :</b>
                <?php echo $row['fullname']; ?>
            </p>

            <p>
                <b>Facility :</b>
                <?php echo $row['facility_name']; ?>
            </p>

        </div>

        <form method="POST">

            <div class="form-group">

                <label>
                    Booking Date
                </label>

                <input
                type="date"
                name="booking_date"
                value="<?php echo $row['booking_date']; ?>"
                required>

            </div>

            <div class="form-group">

                <label>
                    Booking Time
                </label>

                <input
                type="text"
                name="booking_time"
                value="<?php echo $row['booking_time']; ?>"
                required>

            </div>

            <div class="form-group">

                <label>
                    Duration
                </label>

                <input
                type="number"
                name="duration"
                value="<?php echo $row['duration']; ?>"
                required>

            </div>

            <div class="form-group">

                <label>
                    Players
                </label>

                <input
                type="number"
                name="players"
                value="<?php echo $row['players']; ?>"
                required>

            </div>

            <div class="form-group">

                <label>
                    Status
                </label>

                <select name="status">

                    <option value="confirmed"
                    <?php
                    if($row['status']=="confirmed")
                    echo "selected";
                    ?>>
                    Confirmed
                    </option>

                    <option value="completed"
                    <?php
                    if($row['status']=="completed")
                    echo "selected";
                    ?>>
                    Completed
                    </option>

                    <option value="cancelled"
                    <?php
                    if($row['status']=="cancelled")
                    echo "selected";
                    ?>>
                    Cancelled
                    </option>

                </select>

            </div>

            <div class="buttons">

                <button
                type="submit"
                name="update"
                class="update">

                    Update Booking

                </button>

                <a
                href="admin_booking.php"
                class="back">

                    Back

                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>