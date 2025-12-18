<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog GenZ</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">
    <style>
        body { background-color: #f8f9fa; }
        .post-content { line-height: 1.8; font-size: 1.1rem; }
        .post-title { font-size: 2.5rem; font-weight: bold; color: #212529; }
        .post-date { color: #6c757d; font-style: italic; margin-bottom: 10px; }
        .back-link { margin-top: 40px; }
    </style>
</head>
<body>
    <header class="p-4 bg-dark text-leght"> 
        <h1><a href="index.php" class="text-light text-decoration-none">BLOG GENZ</a></h1>
    </header>

    <div class="container mt-5">
        <?php
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

        if ($id > 0) {
            require_once("../cms/connect.php");

            // LẤY THÊM summary
            $sqlSelect = "SELECT tittle, summary, content, date, image FROM posts WHERE id = ? LIMIT 1";
            $stmt = mysqli_prepare($conn, $sqlSelect);
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) > 0) {
                $data = mysqli_fetch_assoc($result);
                ?>
                <div class="post bg-light p-5 rounded shadow">
                    <h1 class="post-title"><?php echo htmlspecialchars($data["tittle"]); ?></h1>
                    <p class="post-date"><?php echo date('d/m/Y', strtotime($data["date"])); ?></p>

                    <?php if (!empty($data['summary'])): ?>
                        <div class="mb-3">
                            <?php echo nl2br(htmlspecialchars($data['summary'])); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($data['image'])): ?>
                        <div class="text-center my-4">
                            <img src="uploads/<?php echo htmlspecialchars($data['image']); ?>"
                                 alt="<?php echo htmlspecialchars($data['tittle']); ?>"
                                 class="img-fluid rounded shadow"
                                 style="max-width: 100%; max-height: 600px; object-fit: cover;">
                        </div>
                    <?php endif; ?>

                    <div class="post-content">
                        <?php echo $data["content"]; ?> 
                    </div>
                </div>

                <div class="back-link text-center">
                    <a href="index.php" class="btn btn-secondary btn-lg">← Quay lại danh sách bài viết</a>
                </div>
                <?php
            } else {
                echo '<div class="text-center py-5"><h3>Bài viết không tồn tại hoặc đã bị xóa.</h3></div>';
            }

            mysqli_stmt_close($stmt);
            mysqli_close($conn);
        } else {
            echo '<div class="text-center py-5"><h3>Không có bài viết nào được chọn.</h3></div>';
        }
        ?>
    </div>

    <footer class="bg-dark text-light text-center p-4 mt-5">
        © 2025 Blog GenZ. 
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
            crossorigin="anonymous"></script>
</body>
</html>
