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
$id = $_GET["id"] ?? '';

$data = null;
if ($id) {
    include("../connect.php");
    $id = mysqli_real_escape_string($conn, $id);
    $sqlEdit = "SELECT * FROM posts WHERE id = '$id'";
    $resultEdit = mysqli_query($conn, $sqlEdit);
    if (mysqli_num_rows($resultEdit) > 0) {
        $data = mysqli_fetch_array($resultEdit);
    } else {
        echo "Không tìm thấy bài viết!";
    }

    // lấy categories
    $cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
    $currentCatId = $data['category_id'] ?? null;
}
?>

<div class="create-form w-100 mx-auto p-4" style="max-width:700px;">
    <form action="process.php" method="post" enctype="multipart/form-data">
        <?php if ($data): ?>

            <div class="form-field mb-4">
                <label>Chuyên mục</label>
                <select name="category_id" class="form-select">
                    <option value="">-- Chọn chuyên mục --</option>
                    <?php while ($c = mysqli_fetch_assoc($cats)): ?>
                        <option value="<?php echo $c['id']; ?>"
                            <?php echo ($currentCatId == $c['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($c['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-field mb-4">
                <label>Tiêu đề bài viết</label>
                <input type="text" class="form-control" name="tittle"
                       placeholder="Nhập tiêu đề" required
                       value="<?php echo htmlspecialchars($data['tittle']); ?>">
            </div>

            <div class="form-field mb-4">
                <label>Tóm tắt</label>
                <textarea name="summary" class="form-control" cols="30" rows="5"
                          placeholder="Nhập tóm tắt"><?php
                    echo htmlspecialchars($data['summary']);
                ?></textarea>
            </div>

            <div class="form-field mb-4">
                <label>Nội dung bài viết</label>
                <textarea name="content" id="content" class="form-control"
                          cols="30" rows="10" placeholder="Nhập nội dung bài viết"
                          required><?php echo htmlspecialchars($data['content']); ?></textarea>
            </div>
            <div class="form-group mb-3">
                <label for="image">Thay ảnh mới (tùy chọn)</label>
                <input type="file" name="image" id="image"
                       class="form-control" accept="image/*">
                <small class="text-muted">Để trống nếu không muốn thay</small>
            </div>

            <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
            <input type="hidden" name="date" value="<?php echo date("Y-m-d"); ?>">
            <input type="hidden" name="old_image"
                   value="<?php echo htmlspecialchars($data['image'] ?? ''); ?>">

            <div class="form-field mt-4">
                <button type="submit" name="update" class="btn btn-primary" value="Submit">
                    Cập nhật bài viết
                </button>
            </div>
        <?php endif; ?>
    </form>
</div>

<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('content');
</script>

<?php
include("templates/footer.php");
?>
