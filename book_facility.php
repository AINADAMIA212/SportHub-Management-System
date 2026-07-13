<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id']))
{
    header("Location:view_facilities.php");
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

if(mysqli_num_rows($query)==0)
{
    header("Location:view_facilities.php");
    exit();
}

$facility=
mysqli_fetch_assoc(
    $query
);

if($facility['status']!="Available")
{
    echo "
    <script>
    alert('This facility is currently unavailable.');
    window.location='view_facilities.php';
    </script>";
    exit();
}

$name=
$facility['facility_name'];

$price=
$facility['price'];

$players=
$facility['max_players'];

$image=
"images/".$facility['image'];

$facility_id=
$facility['facility_id'];
?>

<!DOCTYPE html>
<html>
<head>

<title>Book Facility</title>

<link rel="stylesheet"
href="book_facility.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="sidebar">

    <div class="logo">

        <img src="images/logo.png">

        <p>PLAY • BOOK • ENJOY</p>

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
            <a href="#">
            <i class="fa-solid fa-calendar-check"></i>
            Book Facility
            </a>
        </li>

        <li>
            <a href="my_booking.php">
            <i class="fa-solid fa-bookmark"></i>
            My Booking
            </a>
        </li>

        <li>
            <a href="#">
            <i class="fa-solid fa-user"></i>
            Profile
            </a>
        </li>

        <li>
            <a href="#">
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

<div class="main">

    <div class="header">

        <div>

            <h1>Book Sports Facility</h1>

            <p>
                Complete your booking details below
            </p>

        </div>

        <div class="profile">

            <i class="fa-regular fa-bell"></i>

            <?php
            echo $_SESSION['fullname'];
            ?>

        </div>

    </div>

<div class="container">

<div class="left">

<div class="facility-card">

    <img src="<?php echo $image; ?>">

    <div class="facility-info">

        <h2>
            <?php echo $name; ?>
        </h2>

        <div class="info">

            <span>
            RM<?php echo $price; ?>/hour
            </span>

        </div>

        <div class="players">

            Maximum Players:
            <?php echo $players; ?>

        </div>

    </div>

</div>

<form action="process_booking.php"
method="POST">

<input
type="hidden"
name="facility_id"
value="<?php echo $facility_id; ?>">

<input
type="hidden"
name="facility"
value="<?php echo $name; ?>">

<input
type="hidden"
name="price"
value="<?php echo $price; ?>">


<div class="booking">

    <h2>
        Booking Details
    </h2>

    <div class="grid">

        <div>

            <label>
                Booking Date
            </label>

            <input
            type="date"
            name="booking_date"
            required>

        </div>

        <div>

            <label>
                Booking Time
            </label>

            <select
            name="booking_time"
            required>

                <option>
                    8:00 AM
                </option>

                <option>
                    10:00 AM
                </option>

                <option>
                    2:00 PM
                </option>

                <option>
                    4:00 PM
                </option>

                <option>
                    8:00 PM
                </option>

            </select>

        </div>

        <div>

            <label>
                Duration
            </label>

            <select
            name="duration">

                <option value="1">
                    1 Hour
                </option>

                <option value="2">
                    2 Hours
                </option>

                <option value="3">
                    3 Hours
                </option>

            </select>

        </div>

        <div>

            <label>
                Number Of Players
            </label>

            <input
            type="number"
            name="players"
            min="1"
            max="<?php echo $players; ?>"
            required>

        </div>

    </div>

    <textarea
    name="request"
    placeholder="Special request"></textarea>

    <h2>
        Payment Method
    </h2>

    <div class="payment">

        <label>
            <input
            type="radio"
            name="payment"
            value="Online Banking"
            checked>

            Online Banking
        </label>

        <label>
            <input
            type="radio"
            name="payment"
            value="Credit Card">

            Credit Card
        </label>

        <label>
            <input
            type="radio"
            name="payment"
            value="E-Wallet">

            E-Wallet
        </label>

    </div>

    <button
    class="confirm">

        Confirm Booking

    </button>

</div>

</form>

</div>

<div class="right">

    <div class="summary">

        <h2>
            Booking Summary
        </h2>

        <p>
            Facility:
            <?php echo $name; ?>
        </p>

        <p>
            Price:
            RM<?php echo $price; ?>/hour
        </p>

        <p>
            Maximum:
            <?php echo $players; ?>
            Players
        </p>

    </div>

</div>

</div>

</div>

</body>
</html>