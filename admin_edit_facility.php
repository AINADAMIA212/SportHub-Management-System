<?php
session_start();
include("config/db.php");

if(!isset($_GET['id']))
{
    header("Location:admin_facilities.php");
    exit();
}

$id=$_GET['id'];

$query=
mysqli_query(
    $conn,
    "SELECT *
     FROM facilities
     WHERE facility_id='$id'"
);

$row=
mysqli_fetch_assoc(
    $query
);

if(isset($_POST['update']))
{
    $category=
    $_POST['category'];

    $price=
    $_POST['price'];

    $status=
    $_POST['status'];

    mysqli_query(
        $conn,
        "UPDATE facilities
         SET
         category='$category',
         price='$price',
         status='$status'
         WHERE facility_id='$id'"
    );

    header(
        "Location:admin_facilities.php"
    );
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

<title>
Edit Facility
</title>

<link rel="stylesheet"
href="admin_edit_facility.css">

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
                <i class="fa-solid fa-calendar"></i>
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

    <h1>
        Edit Facility
    </h1>

    <div class="card">

        <form method="POST">

            <div class="group">

                <label>
                    Facility Name
                </label>

                <input
                type="text"
                value="<?php echo $row['facility_name']; ?>"
                readonly>

            </div>


            <div class="group">

                <label>
                    Category
                </label>

                <select
                name="category">

                    <option
                    value="Indoor"
                    <?php
                    if($row['category']=="Indoor")
                    echo "selected";
                    ?>>
                    Indoor
                    </option>

                    <option
                    value="Outdoor"
                    <?php
                    if($row['category']=="Outdoor")
                    echo "selected";
                    ?>>
                    Outdoor
                    </option>

                </select>

            </div>


            <div class="group">

                <label>
                    Price
                </label>

                <input
                type="number"
                name="price"
                value="<?php echo $row['price']; ?>">

            </div>


            <div class="group">

                <label>
                    Status
                </label>

                <select
                name="status">

                    <option
                    value="Available"
                    <?php
                    if($row['status']=="Available")
                    echo "selected";
                    ?>>
                    Available
                    </option>

                    <option
                    value="Under Maintenance"
                    <?php
                    if($row['status']=="Under Maintenance")
                    echo "selected";
                    ?>>
                    Under Maintenance
                    </option>

                    <option
                    value="Full Booking"
                    <?php
                    if($row['status']=="Full Booking")
                    echo "selected";
                    ?>>
                    Full Booking
                    </option>

                    <option
                    value="Closed"
                    <?php
                    if($row['status']=="Closed")
                    echo "selected";
                    ?>>
                    Closed
                    </option>

                </select>

            </div>


            <button
            name="update">

                Update Facility

            </button>

            <a
            href="admin_facilities.php"
            class="back">

                Back

            </a>

        </form>

    </div>

</div>

</body>
</html>