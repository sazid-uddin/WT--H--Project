<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
	header('Location: login.php');
	exit();
}
?>

<!DOCTYPE html>
<html>

<head>
	<title>Dashboard</title>
</head>

<body>
	<h2>Welcome to Dashboard</h2>

	<p>Hello, <?php echo $_SESSION['username']; ?>!</p>
	<p>Login Time: <?php echo $_SESSION['login_time']; ?></p>

	<a href="logout.php">Logout</a>

	<h3>Session Information:</h3>
	<pre><?php print_r($_SESSION); ?></pre>
</body>

</html>