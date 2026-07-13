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

    <title>Edit Booking</title>

    <link rel="stylesheet"
          href="edit_booking.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="container">

    <div class="card">

        <h1>
            Edit Booking
        </h1>

        <form
        action="update_booking.php"
        method="POST">

            <input
            type="hidden"
            name="booking_id"
            value="<?php echo $row['booking_id']; ?>">

            <label>
                Facility
            </label>

            <input
            type="text"
            value="<?php echo $row['facility_name']; ?>"
            readonly>

            <label>
                Booking Date
            </label>

            <input
            type="date"
            name="booking_date"
            value="<?php echo $row['booking_date']; ?>">

            <label>
                Booking Time
            </label>

            <input
            type="text"
            name="booking_time"
            value="<?php echo $row['booking_time']; ?>">

            <label>
                Duration (Hour)
            </label>

            <input
            type="number"
            name="duration"
            value="<?php echo $row['duration']; ?>">

            <label>
                Number of Players
            </label>

            <input
            type="number"
            name="players"
            value="<?php echo $row['players']; ?>">

            <label>
                Special Request
            </label>

            <textarea
            name="special_request"><?php echo $row['special_request']; ?></textarea>

            <div class="buttons">

                <button
                type="submit"
                class="save">

                    Save Changes

                </button>

                <a
                href="my_booking.php"
                class="cancel">

                    Cancel

                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>