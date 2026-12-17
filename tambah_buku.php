<?php
require_once "config/auth.php"; wajib_login(); require_once "config/functions.php";
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Tambah Buku</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-4"><div class="card border-0 shadow-sm mx-auto" style="max-width:650px"><div class="card-body p-4">
<h3>Tambah Buku</h3><form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
<div class="mb-3"><label class="form-label">Judul Buku</label><input class="form-control" name="judul" required maxlength="150"></div>
<div class="mb-3"><label class="form-label">Kategori</label><input class="form-control" name="kategori" required maxlength="80"></div>
<div class="mb-3"><label class="form-label">Penulis</label><input class="form-control" name="penulis" required maxlength="100"></div>
<div class="mb-3"><label class="form-label">Tahun Terbit</label><input class="form-control" type="number" name="tahun_terbit" min="1000" max="<?= date("Y") ?>" required></div>
<div class="mb-3"><label class="form-label">Stok</label><input class="form-control" type="number" name="stok" min="0" value="1" required></div>
<div class="mb-3"><label class="form-label">Sampul (JPG/PNG, maksimal 2 MB)</label><input class="form-control" type="file" name="sampul" accept=".jpg,.jpeg,.png"></div>
<button class="btn btn-primary">Simpan</button> <a class="btn btn-secondary" href="dashboard.php">Kembali</a>
</form></div></div></div></body></html>
