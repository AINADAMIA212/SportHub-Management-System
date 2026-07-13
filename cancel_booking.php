<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$booking_id = $_GET['id'];

$sql =
mysqli_query(
$conn,
"SELECT
b.*,
f.facility_name
FROM bookings b
JOIN facilities f
ON b.facility_id=f.facility_id
WHERE booking_id='$booking_id'"
);

$row =
mysqli_fetch_assoc($sql);
?>

<!DOCTYPE html>
<html>

<head>

    <title>Cancel Booking</title>

    <link rel="stylesheet"
          href="cancel_booking.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="container">

    <div class="card">

        <div class="icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>

        <h1>
            Cancel Booking?
        </h1>

        <p>
            Are you sure you want to cancel this booking?
        </p>

        <div class="info">

            <h3>
                <?php echo $row['facility_name']; ?>
            </h3>

            <p>
                Date :
                <?php echo $row['booking_date']; ?>
            </p>

            <p>
                Time :
                <?php echo $row['booking_time']; ?>
            </p>

        </div>

        <div class="buttons">

            <a
            href="my_booking.php"
            class="keep">

                Keep Booking

            </a>

            <a
            href="process_cancel.php?id=<?php echo $row['booking_id']; ?>"
            class="cancel">

                Yes, Cancel

            </a>

        </div>

    </div>

</div>

</body>
</html>