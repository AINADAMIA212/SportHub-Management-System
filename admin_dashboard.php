<?php
session_start();
include("config/db.php");

$total_user =
mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) total FROM users
 WHERE role='customer'")
)['total'];

$total_booking =
mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) total FROM bookings")
)['total'];

$total_revenue =
mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT SUM(total_price) total
 FROM bookings
 WHERE status='confirmed'")
)['total'];

if($total_revenue=="")
{
    $total_revenue=0;
}
?>

<!DOCTYPE html>
<html>

<head>

<title>
Admin Dashboard
</title>

<link rel="stylesheet"
href="admin_dashboard.css">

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

        <li class="active">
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

        <li>

            <a href="admin_reports.php">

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


<div class="main">

    <div class="topbar">

        <h1>
            Welcome Admin 👋
        </h1>

        <div class="profile">
            <?php
            echo $_SESSION['fullname'];
            ?>
        </div>

    </div>


    <div class="cards">

        <div class="card">

            <i class="fa-solid fa-users"></i>

            <h2>
                <?php
                echo $total_user;
                ?>
            </h2>

            <p>
                Total Customer
            </p>

        </div>

        <div class="card">

            <i class="fa-solid fa-calendar"></i>

            <h2>
                <?php
                echo $total_booking;
                ?>
            </h2>

            <p>
                Total Booking
            </p>

        </div>

        <div class="card">

            <i class="fa-solid fa-money-bill"></i>

            <h2>
                RM
                <?php
                echo $total_revenue;
                ?>
            </h2>

            <p>
                Revenue
            </p>

        </div>

    </div>


    <div class="table-box">

        <h2>
            Recent Booking
        </h2>

        <table>

            <tr>
                <th>Customer</th>
                <th>Facility</th>
                <th>Date</th>
                <th>Status</th>
            </tr>

<?php

$recent =
mysqli_query(
$conn,
"SELECT
u.fullname,
f.facility_name,
b.booking_date,
b.status
FROM bookings b
JOIN users u
ON b.user_id=u.user_id
JOIN facilities f
ON b.facility_id=f.facility_id
ORDER BY b.booking_id DESC
LIMIT 5"
);

while($row=mysqli_fetch_assoc($recent))
{
?>

<tr>

    <td>
        <?php echo $row['fullname']; ?>
    </td>

    <td>
        <?php echo $row['facility_name']; ?>
    </td>

    <td>
        <?php echo $row['booking_date']; ?>
    </td>

    <td>
        <?php echo ucfirst($row['status']); ?>
    </td>

</tr>

<?php
}
?>

        </table>

    </div>

</div>

</body>
</html>