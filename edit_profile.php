<?php
session_start();
include('db.php');

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$message = "";
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $conn->real_escape_string($_POST['name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $location = $conn->real_escape_string($_POST['location']);
    $service_description = $conn->real_escape_string($_POST['service_description']);
    $profile_photo = $user['profile_photo'];
    
    if(isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error']== 0){
        $target_dir = "uploads/";
        if(!is_dir($target_dir)){
            mkdir($target_dir, 0755, true);
        }
        $file_name = time() . "_" . basename($_FILES['profile_photo']['name']);
        $target_file = $target_dir . $file_name;

        if(move_uploaded_file($_FILES['profile_photo']['tmp_name'], $target_file)){
            $profile_photo = $target_file;
        }
    }

    $update_sql = "UPDATE users SET 
    name='$name',
    phone='$phone',
    location='$location',
    service_description='$service_description',
    profile_photo='$profile_photo'
    WHERE id=$user_id";

    if($conn->query($update_sql)){
        $message = "Profile Updated Successfully!";
        $result = $conn->query("SELECT * FROM users WHERE id = $user_id");
        $user = $result->fetch_assoc();
    }else{
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Edit Profil</title>
    </head>

    <body>
        <h2>Edit Profile</h2>
        <?php if(!empty($message)) echo "<p>$message</p>"; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>Name</label><br>
            <input type="text" name="name" value="<?php echo $user['name']; ?>" required><br><br>
            <label>Phone</label><br>
            <input type="text" name="phone" value="<?php echo $user['phone']; ?>" required><br><br>
            <label>Location</label><br>
            <input type="text" name="location" value="<?php echo $user['location']; ?>" required><br><br>
            <label>Service Description</label><br>
            <input type="text" name="service_description" value="<?php echo $user['service_description']; ?>" required><br><br>
            <label>Profile Photo</label><br>
            <input type="file" name="profile_photo"><br><br>

            <button type="submit">Update</button>
        </form>
        <br>
        <a href="dashboard.php">
            <button>__Back to Dashboard__</button>
        </a>    
    </body>
</html>