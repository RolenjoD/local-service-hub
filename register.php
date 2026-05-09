<?php
// Include database connection
include('db.php');

// Initialize message variable
$message = "";

// Handle form submission
if($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form values safely
    $name = $conn->real_escape_string($_POST['name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $location = $conn->real_escape_string($_POST['location']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // encrypt password
    $category_id = intval($_POST['category_id']); // selected main category
    $service_description = $conn->real_escape_string($_POST['service_description']); // provider typed specification
    $role = "Service Provider"; // hardcoded role

    // Handle profile photo upload
    $profile_photo = ""; // default empty
    if(isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] == 0) {
        $target_dir = "uploads/";
        if(!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        $profile_name = time() . "_" . basename($_FILES['profile_photo']['name']);
        $profile_photo = $target_dir . $profile_name;
        $file_type = strtolower(pathinfo($profile_photo, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];
        if(in_array($file_type, $allowed)){
            move_uploaded_file($_FILES['profile_photo']['tmp_name'], $profile_photo);
        }else{
            $profile_photo = "";
        }
    }

    // Insert user into database
    $sql = "INSERT INTO users (name, phone, location, password, category_id, service_description, role, profile_photo)
            VALUES ('$name', '$phone', '$location', '$password', '$category_id', '$service_description', '$role', '$profile_photo')";

    if($conn->query($sql) === TRUE) {
        $message = "Registration successful!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Service Provider Registration</title>
</head>
<body>

<h2>Service Provider Registration Form</h2>

<?php
if(!empty($message)) {
    echo "<p>$message</p>";
}
?>

<form method="POST" action="" enctype="multipart/form-data">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Phone:</label><br>
    <input type="text" name="phone" required><br><br>

    <label>Location:</label><br>
    <input type="text" name="location" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Service Category:</label><br>
    <select name="category_id" required>
        <option value="">--Select Category--</option>
        <?php
        $result = $conn->query("SELECT * FROM categories");
        while($row = $result->fetch_assoc()) {
            echo "<option value='".$row['category_id']."'>".$row['category_name']."</option>";
        }
        ?>
    </select><br><br>

    <label>Service Description:</label><br>
    <input type="text" name="service_description" placeholder="E.g., Phone repair, Wiring..." required><br><br>

    <label>Profile Photo (optional):</label><br>
    <input type="file" name="profile_photo" accept="image/*"><br><br>

    <input type="submit" value="Register">
</form>

