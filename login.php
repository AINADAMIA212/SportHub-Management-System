<!DOCTYPE html>
<html>
<head>
    <title>Sport Hub Login</title>
    <link rel="stylesheet" href="css/login.css">

</head>

<body>

<div class="login-container">

    <div class="login-card">

        <h1>SPORT HUB</h1>

        <h2>Welcome Back!</h2>

        <p>Login to your account</p>

      <?php
if(isset($_GET['error']))
{
    echo "<div class='error'>" .
         htmlspecialchars($_GET['error']) .
         "</div>";
}
?>

        <form action="process_login.php" method="POST">

            <input
                type="email"
                name="email"
                placeholder="Enter your email"
                required>

            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required>

            <button type="submit">
                LOGIN
            </button>

        </form>

        <p class="register">
            Don't have an account?
            <a href="register.php">
                Register here
            </a>
        </p>

    </div>

</div>

</body>
</html>