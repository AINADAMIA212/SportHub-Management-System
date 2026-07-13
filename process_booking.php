```php
<?php

session_start();
include("config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$facility_id = $_POST['facility_id'];
$facility = $_POST['facility'];
$price = $_POST['price'];

$booking_date = $_POST['booking_date'];
$booking_time = $_POST['booking_time'];

$duration = $_POST['duration'];
$players = $_POST['players'];

$special_request = $_POST['request'];
$payment_method = $_POST['payment'];

$total_price = $price * $duration;


/* CHECK FACILITY STATUS */

$check =
mysqli_query(
    $conn,
    "SELECT status
     FROM facilities
     WHERE facility_id='$facility_id'"
);

$data =
mysqli_fetch_assoc($check);

if($data['status'] != "Available")
{
    echo "
    <script>
        alert('This facility is currently unavailable.');
        window.location='view_facilities.php';
    </script>";
    exit();
}


/* INSERT BOOKING */

$sql = "
INSERT INTO bookings
(
    user_id,
    facility_id,
    booking_date,
    booking_time,
    duration,
    players,
    special_request,
    payment_method,
    total_price,
    status
)
VALUES
(
    '$user_id',
    '$facility_id',
    '$booking_date',
    '$booking_time',
    '$duration',
    '$players',
    '$special_request',
    '$payment_method',
    '$total_price',
    'confirmed'
)
";

if(mysqli_query($conn,$sql))
{
    echo "
    <script>
        alert('Booking Successful!');
        window.location='my_booking.php';
    </script>
    ";
}
else
{
    echo mysqli_error($conn);
}

?>
```
