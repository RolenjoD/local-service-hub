<?php
include('db.php');

$sql = "SELECT u.id, u.name, u.phone, u.service_description, u.profile_photo, c.category_name
FROM users u 
JOIN categories c ON u.category_id = c.category_id
WHERE u.role = 'Service Provider'
LIMIT 5";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Mombasa Service Hub</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header>
            <h1>🌇MOMBASA SERVICE HUB⚙️</h1>
            <p>Find Trusted Services Near You</p>
           <div style="text-align:center; margin:20px 0;">
    <a href="register.php">
        <button style="padding:10px 20px; 
                       background:purple; 
                       color:white; 
                       border:none; 
                       border-radius:5px; 
                       font-size:16px; 
                       cursor:pointer;">
            Register Your Service®️
        </button>
    </a>
</div>
        </header>
         
        <div style="texta-align:center; margin:10px">
            <a href="login.php">
                <button>Login</button>
            </a>
        </div>
         <section class="search">
            <form action="search.php" method="GET" target="_blank">
                <input type="text" name="q" placeholder="Search...">
                <button type="submit">🔍search🔎</button>
            </form>    
        </section>
        <h2 style="text-align:center; margin-top:30px;">📜Service categories</h2>
        <div style="display:flex; flex-wrap:wrap; justify-content:center; margin-top:20px;">
            <?php
            $cat_result = $conn->query("SELECT * FROM categories");
            while($cat =$cat_result->fetch_assoc()){
                echo '<div style="
                width: 20%;
                margin: 10px;
                padding: 15px;
                border-radius: 10px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.5);
                text-align: center;">
                <h3>'.$cat['category_name'].'</h3>
                <p style="font-size:14px; color:#555;">'.$cat['category_description'].'</p><a href="category.php?id='
                .$cat['category_id'].'"><button style="
                padding:5px 10px;
                background:#007bff;
                color:white;
                border:none;
                border-radius:5px;
                cursor:pointer;
                margin-top:10px;">View</button></a>
                </div>';
            }
            ?>
        </div>
        <h2>Popular Services🛠️🔥</h2>
        <div class="services">
            <?php
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    echo '<div class="card">';
                    $img = !empty($row['profile_photo']) ? $row['profile_photo'] : 'uploads/default.jpeg';
                    echo '<img src="'.$img.'"style="width: 150px; height:150px; object-fit:cover; border-radius:10px;">';
                    
                    echo '<h3>'.$row['name'].'</h3>';
                    echo '<p><strong>Category:</strong> '. $row['category_name'].'</p>';
                    echo '<p><strong>Service:</strong> '. $row['service_description'].'</p>';
                    echo '<p><strong>Phone:</strong> <a href="tel:'.$row['phone'].'">'.$row['phone'].'</a></p>';
                    echo '<a href="provider.php?id=' . $row['id'].'" target="_blank"><button>👀View👁️</button></a>';
                    echo '</div>';
                }
            } else{
                echo '<p>No Service Provider Yet.</p>';
            }
            ?>
        </div>

        <script src="script.js"></script>
    <footer style="background-color:purple; color:white; padding: 20px 0; text-align:center">
        <p>@copy: 2026 Mombasa Service Hub | all rights reserved</p>
        <a href="about.php" style="color:white; text-decoraton:none; margin:0 10px;">ABOUT HUB</a>
    </footer>
    </body>
</html>