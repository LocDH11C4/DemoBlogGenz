<?php
include("../connect.php");

if (isset($_POST['create'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    mysqli_query($conn, "INSERT INTO categories (name) VALUES ('$name')");
    header("Location: category.php");
    exit;
}

if (isset($_POST['update'])) {
    $id   = (int)$_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    mysqli_query($conn, "UPDATE categories SET name = '$name' WHERE id = $id");
    header("Location: category.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM categories WHERE id = $id");
    header("Location: category.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h1 class="mb-4">Quản lý Category</h1>
    <div class="card mb-4">
        <div class="card-header">Thêm Category</div>
        <div class="card-body">
            <form method="post">
                <div class="row g-2">
                    <div class="col-md-8">
                        <input type="text" name="name" class="form-control" placeholder="Tên category" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" name="create" class="btn btn-primary w-100">Thêm</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Danh sách Category</div>
        <div class="card-body p-0">
            <table class="table mb-0 table-striped">
                <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Tên</th>
                        <th style="width: 160px;" class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <form method="post">
                            <td><?php echo $row['id']; ?></td>
                            <td>
                                <input type="text" name="name"
                                       class="form-control form-control-sm"
                                       value="<?php echo htmlspecialchars($row['name']); ?>">
                            </td>
                            <td class="text-end">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="update" class="btn btn-sm btn-success">Lưu</button>
                                <a href="category.php?delete=<?php echo $row['id']; ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Xóa category này?');">Xóa</a>
                            </td>
                        </form>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <a href="index.php" class="btn btn-outline-info mt-3">← Về trang quản trị bài viết</a>
</div>
</body>
</html>
