<?php
include("templates/header.php");

?>

<div class="post w-100 bg-light p-5" style="max-width: 900px; margin: 0 auto;">
    <?php
    $id = $_GET["id"] ?? '';

    if ($id && is_numeric($id)) {
        include("../connect.php");

        $id = (int)$id;
        $sqlSelectPost = "SELECT * FROM posts WHERE id = $id";
        $result = mysqli_query($conn, $sqlSelectPost);

        if (mysqli_num_rows($result) > 0) {
            $data = mysqli_fetch_assoc($result);
            ?>

            <h1 class="mb-4"><?php echo htmlspecialchars($data['tittle']); ?></h1>

            <p class="text-muted mb-4">
                <small>
                    <i class="far fa-calendar-alt"></i>
                    Ngày đăng: <?php echo date("d/m/Y", strtotime($data['date'])); ?>
                </small>
            </p>

            <?php if (!empty($data['summary'])): ?>
                <div class="alert alert-info p-4 mb-5 rounded">
                    <?php echo nl2br(htmlspecialchars($data['summary'])); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($data['image'])): ?>
                <div class="text-center my-5">
                    <img src="../uploads/<?php echo htmlspecialchars($data['image']); ?>"
                         alt="<?php echo htmlspecialchars($data['tittle']); ?>"
                         class="img-fluid rounded shadow"
                         style="max-width:100%; height:auto; max-height:600px; object-fit:cover; border-radius:12px;">
                </div>
            <?php endif; ?>

            <div class="content mt-5" style="font-size:18px; line-height:1.8;">
                <?php echo $data['content']; ?>
            </div>

            <div class="mt-5 text-center">
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Quay lại danh sách bài viết
                </a>
            </div>

            <?php
        } else {
            echo '<div class="alert alert-warning">Bài viết không tồn tại hoặc đã bị xóa.</div>';
        }
    } else {
        echo '<div class="alert alert-danger">ID bài viết không hợp lệ.</div>';
    }
    ?>
</div>

<?php
include("templates/footer.php");
?>
