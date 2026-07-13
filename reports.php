<?php
session_start();
include("config/db.php");

$total_users=
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
FROM users
WHERE role='customer'")
);

$total_bookings=
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
FROM bookings")
);

$total_facilities=
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
FROM facilities")
);

$total_revenue=
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT IFNULL(SUM(total_price),0) total
FROM bookings
WHERE status='confirmed'")
);

$confirmed=
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
FROM bookings
WHERE status='confirmed'")
);

$cancelled=
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
FROM bookings
WHERE status='cancelled'")
);

$completed=
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
FROM bookings
WHERE status='completed'")
);

$popular=
mysqli_query(
$conn,
"SELECT
f.facility_name,
COUNT(*) total
FROM bookings b
JOIN facilities f
ON b.facility_id=f.facility_id
GROUP BY b.facility_id
ORDER BY total DESC
LIMIT 1"
);

$popular_data=
mysqli_fetch_assoc($popular);
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>
Reports Dashboard
</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI';
}

body{
    display:flex;
    background:#f4f7fc;
}

.sidebar{
    width:270px;
    height:100vh;
    background:#081c3d;
    color:white;
    position:fixed;
    padding:30px;
}

.logo{
    text-align:center;
    margin-bottom:40px;
}

.logo h2{
    font-size:45px;
}

.logo p{
    margin-top:10px;
}

.sidebar ul{
    list-style:none;
}

.sidebar li{
    margin:15px 0;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px;
    border-radius:15px;
}

.sidebar a:hover,
.active a{
    background:#2563eb;
}

.sidebar i{
    width:30px;
}

.main{
    margin-left:270px;
    width:100%;
    padding:40px;
}

.main h1{
    color:#081c3d;
    font-size:50px;
    margin-bottom:30px;
}

.cards{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    margin-bottom:30px;
}

.card{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    text-align:center;
}

.card h3{
    color:#666;
    margin-bottom:15px;
}

.card h2{
    color:#2563eb;
    font-size:40px;
}

.report-box{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#2563eb;
    color:white;
    padding:20px;
}

td{
    padding:20px;
    text-align:center;
    border-bottom:1px solid #eee;
}

</style>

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

        <li>

            <a href="admin_facilities.php">

                <i class="fa-solid fa-futbol"></i>

                Manage Facilities

            </a>
        </li>

        <li class="active">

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


<div class="main">

<h1>
Reports Dashboard
</h1>


<div class="cards">

<div class="card">

    <h3>
        Total Customers
    </h3>

    <h2>
        <?php echo $total_users['total']; ?>
    </h2>

</div>


<div class="card">

    <h3>
        Total Bookings
    </h3>

    <h2>
        <?php echo $total_bookings['total']; ?>
    </h2>

</div>


<div class="card">

    <h3>
        Total Facilities
    </h3>

    <h2>
        <?php echo $total_facilities['total']; ?>
    </h2>

</div>


<div class="card">

    <h3>
        Total Revenue
    </h3>

    <h2>
        RM<?php echo $total_revenue['total']; ?>
    </h2>

</div>

</div>


<div class="report-box">

<table>

<tr>

    <th>
        Most Popular Facility
    </th>

    <th>
        Confirmed
    </th>

    <th>
        Cancelled
    </th>

    <th>
        Completed
    </th>

</tr>

<tr>

    <td>

        <?php
        echo
        $popular_data['facility_name']
        ?? "No Data";
        ?>

    </td>

    <td>

        <?php
        echo
        $confirmed['total'];
        ?>

    </td>

    <td>

        <?php
        echo
        $cancelled['total'];
        ?>

    </td>

    <td>

        <?php
        echo
        $completed['total'];
        ?>

    </td>

</tr>

</table>

</div>

</div>

</body>
</html>
```
