<?php
session_start();
include("config/db.php");

$search="";

if(isset($_GET['search']))
{
    $search=$_GET['search'];

    $booking=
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
         WHERE u.fullname
         LIKE '%$search%'
         ORDER BY b.booking_id DESC"
    );
}
else
{
    $booking=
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
         ORDER BY b.booking_id DESC"
    );
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>
Booking Management
</title>

<link rel="stylesheet"
href="admin_booking.css">

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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
    <a href="admin_facilities.php">
        <i class="fa-solid fa-futbol"></i>
        Manage Facilities
    </a>
</li>


        <li>

            <a href="reports.php">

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
            Booking Management
        </h1>

        <div class="profile">

            <?php
            echo $_SESSION['fullname'];
            ?>

        </div>

    </div>


    <!-- SEARCH -->

    <form
    method="GET"
    class="search">

        <input
        type="text"
        name="search"
        placeholder="Search customer name">

        <button>

            Search

        </button>

    </form>


    <!-- TABLE -->

    <div class="table-box">

        <table>

            <tr>

                <th>
                    Booking ID
                </th>

                <th>
                    Customer
                </th>

                <th>
                    Facility
                </th>

                <th>
                    Date
                </th>

                <th>
                    Time
                </th>

                <th>
                    Players
                </th>

                <th>
                    Total
                </th>

                <th>
                    Status
                </th>

                <th>
                    Action
                </th>

            </tr>

<?php
while($row=
mysqli_fetch_assoc(
$booking))
{
?>

<tr>

<td>

#BK

<?php
echo str_pad(
$row['booking_id'],
4,
"0",
STR_PAD_LEFT
);
?>

</td>

<td>
<?php
echo $row['fullname'];
?>
</td>

<td>
<?php
echo $row['facility_name'];
?>
</td>

<td>
<?php
echo $row['booking_date'];
?>
</td>

<td>
<?php
echo $row['booking_time'];
?>
</td>

<td>
<?php
echo $row['players'];
?>
</td>

<td>

RM

<?php
echo $row['total_price'];
?>

</td>

<td>

<?php
if($row['status']=="confirmed")
{
?>
<span class="confirmed">

Confirmed

</span>
<?php
}
elseif($row['status']=="cancelled")
{
?>
<span class="cancelled">

Cancelled

</span>
<?php
}
else
{
?>
<span class="completed">

Completed

</span>
<?php
}
?>

</td>

<td>

<div class="action-buttons">

    <a
    href="admin_view_booking.php?id=<?php echo $row['booking_id']; ?>"
    class="view">

        View

    </a>

    <a
    href="admin_edit_booking.php?id=<?php echo $row['booking_id']; ?>"
    class="edit">

        Edit

    </a>

    <a
    href="admin_cancel_booking.php?id=<?php echo $row['booking_id']; ?>"
    class="cancel">

        Cancel

    </a>

</div>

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