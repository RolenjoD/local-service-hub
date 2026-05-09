<?php
include('db.php');

$provider_id = intval($_POST['provider_id']);
$customer_name =$conn->real_escape_string($_POST['customer_name']);
$rating = intval($_POST['rating']);
$comment = $conn->real_escape_string($_POST['comment']);

$sql = "INSERT INTO reviews (provider_id, customer_name, rating, comment)
VALUES ('$provider_id', '$customer_name', '$rating', '$comment')";
if($conn->query($sql) === TRUE){
    echo "Review submitted successfully!";
} else{
    echo "Error: ".$conn->error;
}
?>