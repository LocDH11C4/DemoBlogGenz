<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
    
}

?>
<!DOCTYPE html>
<html lang="vi ">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head> 
<body>
    <div class="dashboard d-flex justify-content-between">
    <div class="sidebar bg-dark vh-100">
        <h1 class="bg-primary p-4">
            <a href="./index.php" class="text-light text-decoration-none">Dashboard</a>
        </h1>

        <div class="menu p-3 d-flex flex-column gap-2">
            <a href="index.php" class="btn btn-outline-light w-100">
                Danh sách Bài viết
            </a>
            <a href="create.php" class="btn btn-outline-light w-100">
                Thêm bài viết mới
            </a>
            <a href="category.php" class="btn btn-outline-light w-100">
                Quản lý Category
            </a>
            
        </div>

        <div class="menu mt-5 p-3">
            <a href="logout.php" class="btn btn-info w-100">Logout</a>
        </div>
        <div class="menu mt-5 p-3">
            <a href="/index.php" class="btn btn-outline-info w-50">Trang chủ</a>
        </div>
    </div>

