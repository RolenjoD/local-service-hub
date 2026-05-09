<?php
session_start();
include('db.php');

$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $phone = $conn->real_escape_string($_POST['phone']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE phone = '$phone'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){
            
            // Save session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Wrong password!";
        }
    } else {
        $message = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>
<body>

<h2>Login</h2>

<?php if(!empty($message)) echo "<p>$message</p>"; ?>

<form method="POST">
    <label>Phone:</label><br>
    <input type="text" name="phone" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>

</body>
</html>