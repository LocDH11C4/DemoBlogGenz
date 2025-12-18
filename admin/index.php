<?php
include("templates/header.php");

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
?>
<div class="posts-list w-100 p-5">
    <?php if (isset($_SESSION["create"])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo $_SESSION["create"]; unset($_SESSION["create"]); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION["update"])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo $_SESSION["update"]; unset($_SESSION["update"]); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION["delete"])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo $_SESSION["delete"]; unset($_SESSION["delete"]); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th style="width:10%;">Ảnh đại diện</th>
                <th style="width:12%;">Ngày đăng</th>
                <th style="width:25%;">Tiêu đề</th>
                <th style="width:30%;">Tóm tắt</th>
                <th style="width:23%; text-align:center;">Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include('../connect.php');
            $sqlSelect = "SELECT * FROM posts ORDER BY date DESC";
            $result = mysqli_query($conn, $sqlSelect);

            if (mysqli_num_rows($result) > 0):
                while ($data = mysqli_fetch_array($result)):
            ?>
                <tr>
                    <td class="text-center">
                        <?php if (!empty($data["image"])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($data["image"]); ?>"
                                 alt="Ảnh bài viết"
                                 class="rounded"
                                 style="width:120px; height:80px; object-fit:cover; border:2px solid #ddd;">
                        <?php else: ?>
                            <div style="width:120px; height:80px; background:#f0f0f0; display:flex; align-items:center; justify-content:center; border:2px dashed #ccc; border-radius:8px; color:#999; font-size:12px;">
                                Không có ảnh
                            </div>
                        <?php endif; ?>
                    </td>
                    <td><?php echo date("d/m/Y", strtotime($data["date"])); ?></td>

                    <td><strong><?php echo htmlspecialchars($data["tittle"]); ?></strong></td>
                    <td><?php echo htmlspecialchars($data["summary"]); ?></td>
                    <td class="text-center">
                        <a class="btn btn-info btn-sm" href="view.php?id=<?php echo $data["id"]; ?>" title="Xem">
                            <i class="fas fa-eye"></i> Xem
                        </a>
                        <a class="btn btn-warning btn-sm" href="edit.php?id=<?php echo $data["id"]; ?>" title="Sửa">
                            <i class="fas fa-edit"></i> Sửa
                        </a>
                        <a class="btn btn-danger btn-sm" href="delete.php?id=<?php echo $data["id"]; ?>" 
                           onclick="return confirm('Bạn có chắc muốn xóa bài viết này?');" title="Xóa">
                            <i class="fas fa-trash"></i> Xóa
                        </a>
                    </td>
                </tr>
            <?php
                endwhile;
            else:
            ?>
                <tr>
                    <td colspan="5" class="text-center py-4">Chưa có bài viết nào.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
include("templates/footer.php");
?>