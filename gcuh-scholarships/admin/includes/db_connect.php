<?php
$host = 'localhost'; 
$dbname = 'gcu_scholarship_portal';
$user = 'root'; 
$password = ''; 

$conn = mysqli_connect($host, $user, $password, $dbname);

if (mysqli_connect_errno()) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8');

?>