<?php
session_start();
include("config/db.php");

$search="";

if(isset($_GET['search']))
{
    $search=$_GET['search'];

    $facility=
    mysqli_query(
        $conn,
        "SELECT *
        FROM facilities
        WHERE facility_name
        LIKE '%$search%'
        ORDER BY facility_id"
    );
}
else
{
    $facility=
    mysqli_query(
        $conn,
        "SELECT *
        FROM facilities
        ORDER BY facility_id"
    );
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>
Manage Facilities
</title>

<link rel="stylesheet"
href="admin_facilities.css">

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

    <li>
        <a href="admin_booking.php">
            <i class="fa-solid fa-calendar-days"></i>
            Manage Bookings
        </a>
    </li>

    <li class="active">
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
            Manage Facilities
        </h1>

        <div class="profile">

            <?php
            echo $_SESSION['fullname'];
            ?>

        </div>

    </div>

    <!-- SEARCH -->

    <div class="toolbar">

        <form method="GET">

            <input
            type="text"
            name="search"
            placeholder="Search facility">

            <button>
                Search
            </button>

        </form>

        <a
        href="admin_add_facility.php"
        class="add">

            + Add Facility

        </a>

    </div>

    <!-- TABLE -->

    <div class="table-box">

        <table>

            <tr>

                <th>
                    ID
                </th>

                <th>
                    Facility
                </th>

                <th>
                    Category
                </th>

                <th>
                    Price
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
$facility))
{
?>

<tr>

<td>

<?php
echo $row['facility_id'];
?>

</td>

<td>

<?php
echo $row['facility_name'];
?>

</td>

<td>

<?php
echo $row['category'];
?>

</td>

<td>

RM

<?php
echo $row['price'];
?>

</td>

<td>

<?php
if($row['status']=="Available")
{
?>
<span class="available">
Available
</span>
<?php
}

elseif($row['status']=="Under Maintenance")
{
?>
<span class="maintenance">
Under Maintenance
</span>
<?php
}

elseif($row['status']=="Full Booking")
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

</td>

<td class="action">

<a
href="admin_edit_facility.php?id=<?php echo $row['facility_id']; ?>"
class="edit">

Edit

</a>

<a
href="admin_delete_facility.php?id=<?php echo $row['facility_id']; ?>"
class="delete"
onclick="return confirm('Are you sure to delete this facility?')">

Delete

</a>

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