<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = mysqli_query(
    $conn,
    "SELECT * FROM users
     WHERE user_id='$user_id'"
);

$user = mysqli_fetch_assoc($sql);
?>

<!DOCTYPE html>
<html>

<head>

    <title>My Profile</title>

    <link rel="stylesheet"
          href="profile.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<!-- TOP -->

<div class="top">

    <a href="customer_dashboard.php"
       class="back-btn">

        <i class="fa-solid fa-arrow-left"></i>

        Back

    </a>

    <div class="user-box">

        <i class="fa-solid fa-circle-user"></i>

        <div>

            <h3>
                <?php echo $user['fullname']; ?>
            </h3>

            <p>
                Customer
            </p>

        </div>

    </div>

</div>


<!-- TITLE -->

<div class="title">

    <h1>
        My Profile
    </h1>

    <p>
        Dashboard > Profile
    </p>

</div>

<?php
if(isset($_GET['success']))
{
?>
    <div class="success">
        <?php echo $_GET['success']; ?>
    </div>
<?php
}

if(isset($_GET['error']))
{
?>
    <div class="error">
        <?php echo $_GET['error']; ?>
    </div>
<?php
}
?>


<!-- PROFILE -->

<div class="profile-grid">

    <!-- LEFT CARD -->

    <div class="profile-card">

        <div class="avatar">

            <i class="fa-solid fa-circle-user"></i>

        </div>

        <h2>
            <?php echo $user['fullname']; ?>
        </h2>

        <div class="role">

            Customer

        </div>

        <hr>

        <div class="info">

            <div class="info-icon">

                <i class="fa-solid fa-envelope"></i>

            </div>

            <div class="info-text">

                <h4>
                    Email Address
                </h4>

                <p>
                    <?php echo $user['email']; ?>
                </p>

            </div>

        </div>

        <div class="info">

            <div class="info-icon">

                <i class="fa-solid fa-id-card"></i>

            </div>

            <div class="info-text">

                <h4>
                    User ID
                </h4>

                <p>
                    #USR
                    <?php echo $user['user_id']; ?>
                </p>

            </div>

        </div>

        <div class="info">

            <div class="info-icon"
                 style="background:#dcfce7;">

                <i class="fa-solid fa-circle-check"
                   style="color:#16a34a;">
                </i>

            </div>

            <div class="info-text">

                <h4>
                    Account Status
                </h4>

                <p class="active">

                    Active Account

                </p>

            </div>

        </div>

    </div>


    <!-- RIGHT -->

    <div class="right">

        <!-- EDIT PROFILE -->

        <div class="edit-card">

            <h2>
                Edit Profile
            </h2>

            <p class="subtitle">

                Update your personal information

            </p>

            <form
            action="update_profile.php"
            method="POST">

                <div class="input-box">

                    <label>

                        Full Name

                    </label>

                    <input
                    type="text"
                    name="fullname"
                    value="<?php echo $user['fullname']; ?>"
                    required>

                </div>

                <div class="input-box">

                    <label>

                        Email Address

                    </label>

                    <input
                    type="email"
                    name="email"
                    value="<?php echo $user['email']; ?>"
                    required>

                </div>

                <button
type="submit"
class="save-btn">

    <i class="fa-solid fa-floppy-disk"></i>

    Save Changes

</button>

            </form>

        </div>


        <!-- SECURITY -->

        <div class="security">

            <div class="security-icon">

                <i class="fa-solid fa-shield-halved"></i>

            </div>

            <div>

                <h2>

                    Keep Your Account Secure

                </h2>

                <p>

                    Change your password regularly and never share your account credentials.

                </p>

                <a href="change_password.php"
                   class="password-btn">

                    <i class="fa-solid fa-lock"></i>

                    Change Password

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>