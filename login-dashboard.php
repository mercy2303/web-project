<?php
session_start();

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
</head>
<body>

<h2>Welcome 👋</h2>

<p>
  Hello <strong><?php echo $_SESSION['user_name']; ?></strong><br>
  Email: <?php echo $_SESSION['user_email']; ?>
</p>

<a href="logout.php">Logout</a>

</body>
</html>
