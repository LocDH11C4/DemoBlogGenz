<?php
session_start();

function handleImageUpload($file, $existingImage = null, $delete = false) {
    $uploadDir    = '../uploads/';
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $maxSize      = 2 * 1024 * 1024; 
    if ($file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        if ($file['size'] > $maxSize || !in_array($file['type'], $allowedTypes)) {
            return false;
        }

        $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $newName = uniqid('img_') . '.' . $ext;
        $target  = $uploadDir . $newName;

        if (move_uploaded_file($file['tmp_name'], $target)) {
            if ($existingImage && file_exists($uploadDir . $existingImage)) {
                unlink($uploadDir . $existingImage);
            }
            return $newName;
        }

        return false;
    }

    if ($delete && $existingImage && file_exists($uploadDir . $existingImage)) {
        unlink($uploadDir . $existingImage);
        return null;
    }

    return $existingImage;
}

if (isset($_POST["create"])) {
    include("../connect.php");

    $tittle  = mysqli_real_escape_string($conn, $_POST["tittle"]);
    $summary = mysqli_real_escape_string($conn, $_POST["summary"]);
    $content = mysqli_real_escape_string($conn, $_POST["content"]);
    $date    = mysqli_real_escape_string($conn, $_POST["date"]);

    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $catValue    = $category_id ? $category_id : "NULL";

    $image = handleImageUpload($_FILES['image']);
    if ($image === false) {
        $image = null;
    }

    $sqlInsert = "
        INSERT INTO posts (date, tittle, summary, content, image, category_id)
        VALUES ('$date', '$tittle', '$summary', '$content', '$image', $catValue)
    ";

    if (mysqli_query($conn, $sqlInsert)) {
        $_SESSION["create"] = "Bài viết đã được thêm thành công!";
        header("Location: index.php");
        exit();
    } else {
        die("Lỗi thêm dữ liệu: " . mysqli_error($conn));
    }
}

if (isset($_POST["update"])) {
    include("../connect.php");

    $id      = (int)$_POST["id"];
    $tittle  = mysqli_real_escape_string($conn, $_POST["tittle"]);
    $summary = mysqli_real_escape_string($conn, $_POST["summary"]);
    $content = mysqli_real_escape_string($conn, $_POST["content"]);
    $date    = mysqli_real_escape_string($conn, $_POST["date"]);

    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $catValue    = $category_id ? $category_id : "NULL";

    $oldImage = $_POST['old_image'] ?? null;
    $delete   = isset($_POST['delete_image']);

    $image = handleImageUpload($_FILES['image'], $oldImage, $delete);
    if ($image === false) {
        $image = $oldImage;
    }

    $sqlUpdate = "
        UPDATE posts
        SET tittle  = '$tittle',
            summary = '$summary',
            content = '$content',
            image   = '$image',
            date    = '$date',
            category_id = $catValue
        WHERE id = $id
    ";

    if (mysqli_query($conn, $sqlUpdate)) {
        $_SESSION["edit"] = "Bài viết đã được chỉnh sửa thành công!";
        header("Location: index.php");
        exit();
    } else {
        die("Lỗi cập nhật dữ liệu: " . mysqli_error($conn));
    }
}
?>
