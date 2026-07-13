<!DOCTYPE html>
<html>
<head>
    <title>Sport Hub Register</title>
    <link rel="stylesheet" href="register.css">
</head>

<body>

<div class="register-container">

    <div class="register-card">

        <h1>SPORT HUB</h1>

        <h2>Create Account</h2>

        <p>Join Sport Hub today!</p>

        <form action="process_register.php" method="POST">

            <!-- FULL NAME -->
            <input
                type="text"
                name="fullname"
                placeholder="Full Name"
                required>

            <!-- EMAIL -->
            <input
                type="email"
                name="email"
                placeholder="Email Address"
                required>

            <!-- PASSWORD -->
            <input
                type="password"
                name="password"
                placeholder="Password"
                required>

            <!-- CONFIRM PASSWORD -->
            <input
                type="password"
                name="confirm_password"
                placeholder="Confirm Password"
                required>

            <!-- ROLE -->
            <select
                name="role"
                id="role"
                onchange="showAdminCode()"
                required>

                <option value="customer">
                    Customer
                </option>

                <option value="admin">
                    Administrator
                </option>

            </select>

            <!-- ADMIN CODE -->
            <div id="adminDiv" style="display:none;">

                <input
                    type="text"
                    name="admin_code"
                    placeholder="Enter Admin Code">

            </div>

            <!-- BUTTON -->
            <button type="submit">
                REGISTER
            </button>

        </form>

        <p class="login-link">
            Already have an account?
            <a href="login.php">
                Login here
            </a>
        </p>

    </div>

</div>

<script>

function showAdminCode()
{
    var role =
        document.getElementById("role").value;

    var admin =
        document.getElementById("adminDiv");

    if(role == "admin")
    {
        admin.style.display = "block";
    }
    else
    {
        admin.style.display = "none";
    }
}

</script>

</body>
</html>