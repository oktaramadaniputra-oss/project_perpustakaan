<?php
session_start();
if (!empty($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}
$ingat = $_COOKIE["remember_username"] ?? "";
$pesan = $_GET["pesan"] ?? "";
?>
<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Mini Digital Library</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container min-vh-100 d-flex align-items-center justify-content-center">
<div class="card shadow-sm border-0" style="max-width:430px;width:100%">
<div class="card-body p-4">
<h3 class="text-center mb-1">Mini Digital Library</h3>
<p class="text-center text-secondary mb-4">Silakan masuk untuk mengelola buku</p>
<?php if ($pesan): ?><div class="alert alert-warning"><?= htmlspecialchars($pesan) ?></div><?php endif; ?>
<form action="proses_login.php" method="POST">
<div class="mb-3"><label class="form-label">Username</label>
<input class="form-control" name="username" required value="<?= htmlspecialchars($ingat) ?>"></div>
<div class="mb-3"><label class="form-label">Password</label>
<input class="form-control" type="password" name="password" required></div>
<div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="remember">
<label class="form-check-label" for="remember">Remember Me</label></div>
<button class="btn btn-primary w-100">Login</button>
</form>
</div></div></div></body></html>
