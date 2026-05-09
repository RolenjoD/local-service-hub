<?php
session_start();
include('db.php');

// If not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user data
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
</head>
<body>

<h2>Welcome, <?php echo $user['name']; ?> 👋</h2>

<p><strong>Service:</strong> <?php echo $user['service_description']; ?></p>
<p><strong>Phone:</strong> <?php echo $user['phone']; ?></p>
<p><strong>Location:</strong> <?php echo $user['location']; ?></p>

<br>

<a href="edit_profile.php">
    <button>Edit Profile</button>
</a>

<a href="logout.php">
    <button>Logout</button>
</a>

</body>
</html>