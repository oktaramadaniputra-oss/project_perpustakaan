<?php
require_once "config/auth.php";
wajib_login();
require_once "config/functions.php";
$result = $conn->query("SELECT * FROM buku ORDER BY id DESC");
$pesan = $_GET["pesan"] ?? "";
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Perpustakaan</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><nav class="navbar navbar-dark bg-primary"><div class="container">
<span class="navbar-brand">Mini Digital Library</span><div class="text-white">Halo, <?= e($_SESSION["username"]) ?> · <a class="text-white" href="logout.php">Logout</a></div>
</div></nav><main class="container py-4">
<div class="d-flex justify-content-between align-items-center mb-3"><div><h3>Data Buku</h3><p class="text-secondary mb-0">Kelola koleksi perpustakaan digital.</p></div><a class="btn btn-success" href="tambah_buku.php">+ Tambah Buku</a></div>
<?php if ($pesan): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-striped align-middle mb-0">
<thead class="table-primary"><tr><th>No</th><th>Sampul</th><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Tahun</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php if ($result->num_rows === 0): ?><tr><td colspan="9" class="text-center py-4">Belum ada data buku.</td></tr><?php else: $no=1; while($b=$result->fetch_assoc()): ?>
<tr><td><?= $no++ ?></td><td><?php if ($b["sampul"]): ?><img src="uploads/<?= e($b["sampul"]) ?>" width="55" height="70" style="object-fit:cover"><?php else: ?>-<?php endif; ?></td>
<td><?= e($b["judul"]) ?></td><td><?= e($b["kategori"]) ?></td><td><?= e($b["penulis"]) ?></td><td><?= e($b["tahun_terbit"]) ?></td><td><?= (int)$b["stok"] ?></td>
<td><span class="badge <?= $b["stok"] > 0 ? "bg-success" : "bg-secondary" ?>"><?= status_buku((int)$b["stok"]) ?></span></td>
<td class="text-nowrap"><a class="btn btn-sm btn-warning" href="edit_buku.php?id=<?= (int)$b["id"] ?>">Edit</a>
<a class="btn btn-sm btn-danger" href="hapus_buku.php?id=<?= (int)$b["id"] ?>" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a></td></tr>
<?php endwhile; endif; ?></tbody></table></div></div></main></body></html>
