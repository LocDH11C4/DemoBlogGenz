<?php
include("templates/header.php");
include("../connect.php");

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
?>

<div class="create-form w-100 mx-auto p-4" style="max-width:700px;">
    <form action="process.php" method="post" enctype="multipart/form-data">

        <div class="form-field mb-4">
            <label>Chuyên mục</label>
            <select name="category_id" class="form-select">
                <option value="">-- Chọn chuyên mục --</option>
                <?php while ($c = mysqli_fetch_assoc($cats)): ?>
                    <option value="<?php echo $c['id']; ?>">
                        <?php echo htmlspecialchars($c['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-field mb-4">
            <label>Tiêu đề bài viết</label>
            <input type="text" class="form-control" name="tittle"
                   placeholder="Nhập tiêu đề" required>
        </div>

        <div class="form-field mb-4">
            <label>Tóm tắt</label>
            <textarea name="summary" class="form-control" cols="30" rows="5"
                      placeholder="Nhập tóm tắt"></textarea>
        </div>

        <div class="form-field mb-4">
            <label>Nội dung bài viết</label>
            <textarea name="content" id="content" class="form-control"
                      cols="30" rows="10" placeholder="Nhập nội dung bài viết"
                      required></textarea>
        </div>

        <div class="form-field mb-4">
            <label>Ảnh (tùy chọn)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <input type="hidden" name="date" value="<?php echo date("Y-m-d"); ?>">

        <div class="form-field mt-4">
            <button type="submit" name="create" class="btn btn-primary" value="Submit">
                Thêm bài viết
            </button>
        </div>
    </form>
</div>

<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('content');
</script>
<?php
include("templates/footer.php");
?>
