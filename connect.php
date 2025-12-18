<?php
$dbHost ="localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "cms";

$conn = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);
if(!$conn){
 die("Kết nối thất bại");
}
mysqli_set_charset($conn,"utf8mb4");
?>  