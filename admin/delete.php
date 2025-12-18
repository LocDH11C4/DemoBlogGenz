<?php

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
$id = $_GET ["id"];
if ($id){
include("../connect.php");
$sqlDelete = " DELETE FROM posts WHERE id = $id";
if(mysqli_query($conn, $sqlDelete)) {
    session_start();
        $_SESSION   ["delete"] = "Bài viết đã được xóa thành công";
    header("location:index.php");
}else{
    die("something is not write. Data is not deleted");
}
}else{
    echo"Post not found";
}
?>