<?php
session_start();
include("../cms/connect.php");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog GenZ</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { 
            background-color: #f8f9fa; 
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }
        .hover-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .hover-card:hover {
            background: linear-gradient(135deg, #f8f9ff, #e8f0ff) !important;
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.12) !important;
        }
        .hover-card h3:hover {
            color: #0d6efd !important;
        }
    </style>
</head>
<body>
<!-- HEADER -->
<header class="p-4 bg-dark d-flex align-items-center shadow-lg">
    <div class="container">
        <div class="d-flex align-items-center w-100">
            <h1 class="mb-0 me-4">
                <a href="index.php" class="text-light text-decoration-none fs-2 fw-bold">BLOG GENZ</a>
            </h1>
            <div class="ms-auto d-flex align-items-center gap-2">
                <!-- SEARCH -->
                <form class="d-flex" method="GET">
                    <input type="text" name="search" class="form-control me-2" 
                           placeholder="Tìm bài viết..." 
                           value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                    <button type="submit" class="btn btn-outline-info">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
                
                <!-- USER BUTTONS -->
                <?php if (isset($_SESSION['user'])): ?>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <a href="admin/index.php" class="btn btn-outline-light px-3">
                            <i class="fas fa-cog me-1"></i>Quản lý
                        </a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn btn-light px-3">
                        <?= htmlspecialchars($_SESSION['user']['username']) ?>
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-light px-3">
                        <i class="fas fa-sign-in-alt me-1"></i>Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>
<?php
// CATEGORIES
$catsRes = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
$categories = [];
while ($c = mysqli_fetch_assoc($catsRes)) {
    $categories[] = $c;
}
$currentCat = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
?>
<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
    <div class="container"> 
        </ul>
        <ul class="nav nav-pills py-2 flex-nowrap overflow-auto">
            <li class="nav-item">
                <a class="nav-link <?php echo $currentCat === 0 ? 'active' : ''; ?>"
                   href="index.php">Tất cả</a>
            </li>
            <?php foreach ($categories as $cat): ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentCat == $cat['id']) ? 'active' : ''; ?>"
                       href="index.php?cat=<?php echo $cat['id']; ?>">
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</nav>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-9">
            <div class="post-list">
                <?php
                $search = isset($_GET['search']) && !empty($_GET['search']) ? $_GET['search'] : '';

                if ($search != '') {
                    $sqlSelect = "SELECT p.*, c.name AS cat_name
                                  FROM posts p
                                  LEFT JOIN categories c ON p.category_id = c.id
                                  WHERE p.tittle LIKE '%$search%' 
                                     OR p.summary LIKE '%$search%' 
                                     OR p.content LIKE '%$search%'
                                  ORDER BY p.date DESC";
                } elseif ($currentCat === 0) {
                    $sqlSelect = "SELECT p.*, c.name AS cat_name
                                  FROM posts p
                                  LEFT JOIN categories c ON p.category_id = c.id
                                  ORDER BY p.date DESC";
                } else {
                    $sqlSelect = "SELECT p.*, c.name AS cat_name
                                  FROM posts p
                                  LEFT JOIN categories c ON p.category_id = c.id
                                  WHERE p.category_id = $currentCat
                                  ORDER BY p.date DESC";
                }
                $result = mysqli_query($conn, $sqlSelect);
                
                if (mysqli_num_rows($result) > 0):
                    while ($data = mysqli_fetch_assoc($result)): 
                ?>
                <a href="view.php?id=<?= (int)$data['id'] ?>" class="text-decoration-none">
                <div class="row post-item align-items-center mb-4 p-3 bg-white rounded shadow-sm hover-card">
                    <div class="col-md-2 text-center">
                        <?php if (!empty($data['image'])): ?>
                            <img src="uploads/<?= htmlspecialchars($data['image']) ?>" 
                                 alt="<?= htmlspecialchars($data['tittle']) ?>" 
                                 class="img-thumbnail post-thumb rounded shadow-sm w-100"
                                 style="height: 120px; object-fit: cover;">
                        <?php else: ?>
                            <div class="bg-light rounded shadow-sm d-flex align-items-center justify-content-center" 
                                 style="width: 100%; height: 120px;">
                                <i class="fas fa-image text-muted" style="font-size: 2rem;"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-2 text-center">
                        <div class="post-date small">
                            <?= date('d/m/Y', strtotime($data['date'])) ?>
                            <?php if (!empty($data['cat_name'])): ?>
                                <br><span class="badge bg-primary mt-1"><?= htmlspecialchars($data['cat_name']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-8 ps-md-4">
                        <h3 class="post-title mb-2 fw-bold lh-1_2 fs-5">
                            <?= htmlspecialchars($data['tittle']) ?>
                        </h3>
                        <p class="text-muted mb-0 lh-sm" style="font-size: 0.95rem;">
                            <?= nl2br(htmlspecialchars(mb_substr($data['summary'] ?: $data['content'], 0, 180))) ?>
                        </p>
                    </div>  
                </div>
                </a>
                <?php endwhile;
                else:
                    echo '<div class="text-center py-5"><h4 class="text-muted">Chưa có bài viết nào.</h4></div>';
                endif;
                ?>
            </div>
        </div>
        
        <div class="col-lg-3">
            <div class="position-sticky" style="top: 20px;">
                <!-- BÀI HOT -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-primary text-white fw-bold">
                        <i class="fas fa-fire me-2"></i>Bài viết hot
                    </div>
                    
                </div>
                
<!-- FOOTER -->
<footer class="bg-dark text-light py-4 mt-5 text-center">
    <div class="container">
        <p class="mb-2 opacity-75">2025 Blog GenZ </p>
        <p></p>
        <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
        <?php endif; ?>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
