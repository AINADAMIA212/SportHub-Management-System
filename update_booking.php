<?php
session_start();

include("config/db.php");

if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $booking_id =
    $_POST['booking_id'];

    $booking_date =
    $_POST['booking_date'];

    $booking_time =
    $_POST['booking_time'];

    $duration =
    $_POST['duration'];

    $players =
    $_POST['players'];

    $special_request =
    $_POST['special_request'];

    $sql =
    "UPDATE bookings
    SET
    booking_date='$booking_date',
    booking_time='$booking_time',
    duration='$duration',
    players='$players',
    special_request='$special_request'
    WHERE booking_id='$booking_id'";

    if(mysqli_query($conn,$sql))
    {
        echo "
        <script>
        alert('Booking updated successfully!');
        window.location='my_booking.php';
        </script>
        ";
    }
    else
    {
        echo "
        <script>
        alert('Failed to update booking!');
        window.history.back();
        </script>
        ";
    }
}
?>