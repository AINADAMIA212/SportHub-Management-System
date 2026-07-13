<?php
session_start();

include("config/db.php");

$booking_id =
$_GET['id'];

$sql =
"UPDATE bookings
SET status='cancelled'
WHERE booking_id='$booking_id'";

if(mysqli_query($conn,$sql))
{
    echo "
    <script>
    alert('Booking cancelled successfully!');
    window.location='my_booking.php';
    </script>
    ";
}
else
{
    echo "
    <script>
    alert('Failed to cancel booking!');
    window.history.back();
    </script>
    ";
}
?>