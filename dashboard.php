<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
}

echo "<h1>Welcome "
      .$_SESSION['fullname']
      ."</h1>";

echo "<h2>Role: "
      .$_SESSION['role']
      ."</h2>";

echo "<a href='logout.php'>
      Logout
      </a>";
?>