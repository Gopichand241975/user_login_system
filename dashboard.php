<?php
session_start();
if (!isset($_SESSION['login_name'])) {
    header("Location: signin.html");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
</head>
<body>
  <h2>Welcome, <?php echo htmlspecialchars($_SESSION['login_name']); ?> 🎉</h2>
  <a href="signout.php">Logout</a>
</body>
</html>
