```php id="evy6zt"
<?php
session_start();
include("config/db.php");

$search="";

if(isset($_GET['search']))
{
    $search=$_GET['search'];

    $users=
    mysqli_query(
        $conn,
        "SELECT *
         FROM users
         WHERE fullname
         LIKE '%$search%'
         ORDER BY user_id"
    );
}
else
{
    $users=
    mysqli_query(
        $conn,
        "SELECT *
         FROM users
         ORDER BY user_id"
    );
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>
Manage Users
</title>

<link rel="stylesheet"
href="admin_users.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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

                <i class="fa-solid fa-calendar"></i>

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

            <a href="admin_users.php">

                <i class="fa-solid fa-users"></i>

                Manage Users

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
            Manage Users
        </h1>

        <div class="profile">

            <?php
            echo $_SESSION['fullname'];
            ?>

        </div>

    </div>


    <form
    method="GET"
    class="search">

        <input
        type="text"
        name="search"
        placeholder="Search user">

        <button>

            Search

        </button>

    </form>


    <div class="table-box">

        <table>

            <tr>

                <th>
                    ID
                </th>

                <th>
                    Name
                </th>

                <th>
                    Email
                </th>

                <th>
                    Role
                </th>

                <th>
                    Action
                </th>

            </tr>

<?php
while(
$row=
mysqli_fetch_assoc(
$users))
{
?>

<tr>

<td>

<?php
echo $row['user_id'];
?>

</td>

<td>

<?php
echo $row['fullname'];
?>

</td>

<td>

<?php
echo $row['email'];
?>

</td>

<td>

<?php
echo $row['role'];
?>

</td>

<td>

<a
href="admin_view_user.php?id=<?php echo $row['user_id']; ?>"
class="view">

View

</a>

<?php
if(
$row['role']!="admin")
{
?>

<a
href="admin_delete_user.php?id=<?php echo $row['user_id']; ?>"
class="delete"
onclick="return confirm('Delete this user?')">

Delete

</a>

<?php
}
?>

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
```
