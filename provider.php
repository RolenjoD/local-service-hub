<?php
include ('db.php');

$id = intval($_GET['id']);

$sql = "SELECT u.name, u.phone, u.location, u.profile_photo, u.service_description, c.category_name
FROM users u
JOIN categories c ON u.category_id = c.category_id
WHERE u.id = $id";

$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Service Provider</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h1> Service Provider Details</h1>
        <div class="card" style="justify-content:center">
            <?php
            $img = !empty($row['profile_photo']) ? $row['profile_photo'] : 'uploads/default.jpeg';
            echo '<div style="text-align:center; margin-bottom:15px;">';
            echo '<img src="'.$img.'"style="width:120px; height:120px; object-fit:cover; border-radius:50%;">';
            echo '</div>';
            ?>
            <h2><?php echo $row['name']; ?></h2>

            <p><strong>Category:</strong> <?php echo $row['category_name']; ?></p>
            <p><strong>Service:</strong><?php echo $row['service_description']; ?></p>
            <p><strong>Location</strong> <?php echo $row['location']; ?></p>
            <p><strong>Phone</strong> <?php echo $row['phone']; ?></p>

            <a href="tel:<?php echo $row['phone']; ?>">
                <button>Call Service Provider</button>
            </a>
            <br><br>
            <?php
            $phone = $row['phone'];
            if(substr($phone,0,1) == "0"){
                $phone = "254".substr($phone,1);
            }
            ?>
            <a href="https://wa.me/<?php echo $row['phone']; ?>" target="_blank"><button>Chat on WhatsApp</button></a>
            <br>
            <a href="index.php" ><button>BACK</button></a>
        </div>
        <h3>Leave a Review</h3>
            <form action="submit_review.php" method="POST">            
            <input type="hidden" name="provider_id" value="<?php echo $id; ?>">
            <input type="text" name="customer_name" placeholder="Your Name..." required>
            <select name="rating" required>
            <option value="">Rate Service</option>
            <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
            <option value="4">⭐⭐⭐⭐ Good</option>
            <option value="3">⭐⭐⭐ Average</option>
            <option value="2">⭐⭐ Poor</option>
            <option value="1">⭐ Very poor</option>
            </select>
            
            <textarea name="comment" placeholder="Write your review..." required></textarea>
            <button type="submit">Submit</button>
            </form>
        <?php
        $review_sql = "SELECT customer_name, rating, comment, created_at
        FROM reviews
        WHERE provider_id = $id
        ORDER BY created_at DESC";

        $review_result = $conn->query($review_sql);
        echo "<h3>Customer Reviews</h3>";
        echo "<div style='max-height:300px; overflow-y:auto; border:1px solid #640a0aff; padding:10px; margin-top:10px;'>";
        if($review_result && $review_result->num_rows > 0){
            $toggle = true;
            while($review = $review_result->fetch_assoc()){
                $bg = $toggle ? "#164b4bff" : #9e890fff;
                $toggle = !toggle;
                echo "<div style='background:$bg; border-bottom:1px solid #610713ff; padding:10px; margin-bottom:5px; border-radius:5px'>";
                echo "<strong>".$review['customer_name']."</strong><br>";
                echo "Rating; ";
                for($i=0; $i < $review['rating']; $i++){
                    echo "⭐";
                }
                echo "<br>";
                echo "<p>".$review['comment']."</p>";
                echo "<small style='color:purple;'>".$review['created_at']."</small>";
                echo "</div><br>";
            }
        }else{
            echo "No review yet.";
        }
        echo "</div>";
        ?>
    </body>
</html>