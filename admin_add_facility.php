<?php
session_start();
include("config/db.php");

$facilities = [

"Badminton Court"=>[
    "category"=>"Indoor",
    "price"=>20,
    "image"=>"badminton.jpg",
    "players"=>4
],

"Futsal Court"=>[
    "category"=>"Indoor",
    "price"=>80,
    "image"=>"futsal.jpg",
    "players"=>14
],

"Basketball Court"=>[
    "category"=>"Indoor",
    "price"=>50,
    "image"=>"basketball.jpg",
    "players"=>10
],

"Pickleball Court"=>[
    "category"=>"Indoor",
    "price"=>30,
    "image"=>"pickleball.jpg",
    "players"=>4
],

"Swimming Pool"=>[
    "category"=>"Outdoor",
    "price"=>15,
    "image"=>"swimming.jpg",
    "players"=>20
],

"Table Tennis"=>[
    "category"=>"Indoor",
    "price"=>10,
    "image"=>"pingpong.jpg",
    "players"=>2
],

"E-Sports Arena"=>[
    "category"=>"Indoor",
    "price"=>25,
    "image"=>"esports.jpg",
    "players"=>5
]

];

if(isset($_POST['add']))
{
    $facility=$_POST['facility'];
    $status=$_POST['status'];

    $category=$facilities[$facility]['category'];
    $price=$facilities[$facility]['price'];
    $image=$facilities[$facility]['image'];
    $players=$facilities[$facility]['players'];

    $check=
    mysqli_query(
        $conn,
        "SELECT *
         FROM facilities
         WHERE facility_name='$facility'"
    );

    if(mysqli_num_rows($check)>0)
    {
        echo "
        <script>
        alert('Facility already exists');
        </script>";
    }
    else
    {
        mysqli_query(
            $conn,
            "INSERT INTO facilities
            (
                facility_name,
                category,
                price,
                image,
                max_players,
                status
            )
            VALUES
            (
                '$facility',
                '$category',
                '$price',
                '$image',
                '$players',
                '$status'
            )"
        );

        echo "
        <script>
        alert('Facility added successfully');
        window.location='admin_facilities.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>
Add Facility
</title>

<link rel="stylesheet"
href="admin_add_facility.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="sidebar">

    <div class="logo">
        <h2>SPORT HUB</h2>
        <p>ADMIN PANEL</p>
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
            <a href="logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </a>
        </li>

    </ul>

</div>


<div class="main">

    <div class="topbar">

        <h1>
            Add Facility
        </h1>

        <div class="profile">

            <?php
            echo $_SESSION['fullname'];
            ?>

        </div>

    </div>


    <div class="card">

        <form method="POST">

            <div class="form-group">

                <label>
                    Select Facility
                </label>

                <select
                name="facility"
                required>

                    <option value="">
                        Select Facility
                    </option>

<?php
foreach($facilities as $name=>$value)
{
?>

<option
value="<?php echo $name; ?>">

<?php
echo $name;
?>

</option>

<?php
}
?>

                </select>

            </div>


            <div class="facility-list">

                <h3>
                    Available Facilities
                </h3>

                <ul>

                    <li>
                        Badminton Court — RM20
                    </li>

                    <li>
                        Futsal Court — RM80
                    </li>

                    <li>
                        Basketball Court — RM50
                    </li>

                    <li>
                        Pickleball Court — RM30
                    </li>

                    <li>
                        Swimming Pool — RM15
                    </li>

                    <li>
                        Table Tennis — RM10
                    </li>

                    <li>
                        E-Sports Arena — RM25
                    </li>

                </ul>

            </div>


            <div class="form-group">

                <label>
                    Status
                </label>

                <select
                name="status">

                    <option>
                        Available
                    </option>

                    <option>
                        Under Maintenance
                    </option>

                    <option>
                        Full Booking
                    </option>

                    <option>
                        Closed
                    </option>

                </select>

            </div>


            <div class="buttons">

                <button
                type="submit"
                name="add"
                class="add-btn">

                    Add Facility

                </button>

                <a
                href="admin_facilities.php"
                class="back-btn">

                    Back

                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>