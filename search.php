<?php
include ('db.php');

$search = isset($_GET['q']) ? $_GET['q'] : '';

if(empty($search)){
    echo "Type something";
    exit();
}

$sql = "SELECT u.id, u.name, u.phone, u.location, u.service_description, c.category_name
FROM users u
JOIN categories c ON u.category_id = c.category_id
WHERE u.service_description LIKE CONCAT('%', ?, '%')
OR u.name LIKE CONCAT('%', ?, '%')
OR c.category_name LIKE CONCAT('%', ?, '%')";

$stmt = $conn->prepare($sql);
if(!$stmt){
    die("prepare failed:". $conn->error);
}
$stmt->bind_param("sss", $search, $search, $search);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Search Result</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h1>Search Results for "<?php echo htmlspecialchars($search); ?>"</h1>
        <div class="services">
            <?php
            if($result && $result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    $phone = $row['phone'];
                    if(substr($phone,0,1) == "0"){
                        $phone = '254'.substr($phone,1);
                    }
                    echo '<div class="card">';
                    echo '<h3>'.$row['name'].'</h3>';
                    echo '<p><strong>Service:</strong>'.$row['service_description'].'</p>';
                    echo '<p><strong>Location:</strong>'.$row['location'].'</p>';

                    echo '<a href="provider.php?id='.$row['id'].'"><button>View Profile</button></a><br>';
                    echo '<a href="tel:'.$row['phone'].'"><button>Call</button></a><br>';
                    echo '<a href="https://wa.me/'.$phone.'" target="_blank"><button>WhatsApp</button></a>';
                    echo '</div>';
                }
            } else{
                echo "<p>No Service Found.</p>";
            }
            ?>
        </div>
    </body>
</html>