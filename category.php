<?php
include('db.php');

// Get category id safely
$category_id = intval($_GET['id']);

// Get category details
$cat_sql = "SELECT * FROM categories WHERE category_id = $category_id";
$cat_result = $conn->query($cat_sql);
$cat = $cat_result->fetch_assoc();

// Get providers under this category
$sql = "SELECT * FROM users WHERE category_id = $category_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Category Services</title>
</head>

<body>

<h1 style="text-align:center;">
Services under: <?php echo $cat['category_name']; ?>
</h1>

<h3 style="text-align:center; color:#555;">
<?php echo $cat['category_description']; ?>
</h3>

<div style="width:80%; margin:auto; margin-top:20px;">

<?php
if($result && $result->num_rows > 0){

    while($row = $result->fetch_assoc()){

        // Handle profile image (default fallback)
        $img = !empty($row['profile_photo']) ? $row['profile_photo'] : 'uploads/default.jpeg';

        echo '<div style="
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:12px;
            border-bottom:1px solid #ccc;
        ">';

        // LEFT SIDE (image + details)
        echo '<div style="display:flex; align-items:center;">';

        echo '<img src="'.$img.'" 
              style="width:50px; height:50px; object-fit:cover; border-radius:50%; margin-right:10px;">';

        echo '<div>';
        echo '<strong>'.$row['name'].'</strong><br>';
        echo '<span style="font-size:13px; color:#555;">'.$row['service_description'].'</span>';
        echo '</div>';

        echo '</div>';

        // RIGHT SIDE (profile button)
        echo '<div>';

        echo '<a href="provider.php?id='.$row['id'].'">
                <button style="
                    padding:6px 12px;
                    background:#007bff;
                    color:white;
                    border:none;
                    border-radius:5px;
                    cursor:pointer;">
                    Profile
                </button>
              </a>';

        echo '</div>';

        echo '</div>';
    }

}else{
    echo "<p style='text-align:center;'>No providers found in this category.</p>";
}
?>

</div>

<br><br>

<!-- Back Button -->
<div style="text-align:center;">
    <a href="index.php">
        <button style="
            padding:8px 15px;
            background:#333;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;">
            ⬅ Back to Home
        </button>
    </a>
</div>

</body>
</html>