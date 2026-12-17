<?php
require_once "config/auth.php"; wajib_login(); require_once "config/functions.php";
$id=(int)($_GET["id"] ?? 0); $stmt=$conn->prepare("SELECT * FROM buku WHERE id=?"); $stmt->bind_param("i",$id); $stmt->execute(); $b=$stmt->get_result()->fetch_assoc();
if (!$b) { header("Location: dashboard.php?pesan=" . urlencode("Data buku tidak ditemukan.")); exit; }
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit Buku</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-4"><div class="card border-0 shadow-sm mx-auto" style="max-width:650px"><div class="card-body p-4">
<h3>Edit Buku</h3><form action="proses_edit.php" method="POST" enctype="multipart/form-data"><input type="hidden" name="id" value="<?= (int)$b["id"] ?>">
<div class="mb-3"><label class="form-label">Judul Buku</label><input class="form-control" name="judul" required maxlength="150" value="<?= e($b["judul"]) ?>"></div>
<div class="mb-3"><label class="form-label">Kategori</label><input class="form-control" name="kategori" required maxlength="80" value="<?= e($b["kategori"]) ?>"></div>
<div class="mb-3"><label class="form-label">Penulis</label><input class="form-control" name="penulis" required maxlength="100" value="<?= e($b["penulis"]) ?>"></div>
<div class="mb-3"><label class="form-label">Tahun Terbit</label><input class="form-control" type="number" name="tahun_terbit" min="1000" max="<?= date("Y") ?>" required value="<?= (int)$b["tahun_terbit"] ?>"></div>
<div class="mb-3"><label class="form-label">Stok</label><input class="form-control" type="number" name="stok" min="0" required value="<?= (int)$b["stok"] ?>"></div>
<div class="mb-3"><label class="form-label">Sampul saat ini</label><br><?php if($b["sampul"]): ?><img src="uploads/<?= e($b["sampul"]) ?>" width="80" class="mb-2"><?php else: ?>Belum ada sampul<?php endif; ?><input class="form-control mt-2" type="file" name="sampul" accept=".jpg,.jpeg,.png"><small class="text-secondary">Kosongkan jika tidak ingin mengganti sampul.</small></div>
<button class="btn btn-primary">Simpan Perubahan</button> <a class="btn btn-secondary" href="dashboard.php">Kembali</a>
</form></div></div></div></body></html>
