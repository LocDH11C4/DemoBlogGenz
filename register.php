<?php
session_start();
require_once "connect.php";

$errors = [];
$username = $email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if ($username === '' || $email === '' || $password === '' || $confirm === '') {
        $errors[] = "Vui lòng điền đầy đủ thông tin.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ.";
    }
    if ($password !== $confirm) {
        $errors[] = "Mật khẩu nhập lại không khớp.";
    }

    if (!$errors) {
        $sql = "SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $username, $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = "Username hoặc email đã tồn tại.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT); // chuẩn PHP [web:491]

            $sqlIns = "INSERT INTO users (username, email, password_hash, role)
                       VALUES (?, ?, ?, 'user')";
            $stmt2 = mysqli_prepare($conn, $sqlIns);
            mysqli_stmt_bind_param($stmt2, "sss", $username, $email, $hash);
            mysqli_stmt_execute($stmt2);

            // đăng nhập luôn sau khi đăng ký
            $_SESSION['user'] = [
                'id'       => mysqli_insert_id($conn),
                'username' => $username,
                'email'    => $email,
                'role'     => 'user'
            ];
            header("Location: index.php");
            exit;
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width:480px;">
    <h1 class="mb-4 text-center">Đăng ký</h1>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $e) echo "<div>".htmlspecialchars($e)."</div>"; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input name="username" class="form-control" required
                   value="<?php echo htmlspecialchars($username); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" required
                   value="<?php echo htmlspecialchars($email); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Mật khẩu</label>
            <input name="password" type="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nhập lại mật khẩu</label>
            <input name="confirm" type="password" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100">Đăng ký</button>
        <p class="mt-3 text-center">
            Đã có tài khoản? <a href="login.php">Đăng nhập</a>
        </p>
    </form>
</div>
</body>
</html>
