<?php
$servername = "localhost";
$username = "root";
$password = "";
$database ="mombasa_service_hub";

$conn = new mysqli($servername, $username, $password, $database);

if($conn->connect_error){
    die("Connection Failed: " .
    $conn->connect_error);
}
?>