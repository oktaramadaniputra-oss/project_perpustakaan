<?php
require_once "config/koneksi.php";
$conn->query("CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");
$conn->query("CREATE TABLE IF NOT EXISTS buku (
 id INT AUTO_INCREMENT PRIMARY KEY,
 judul VARCHAR(150) NOT NULL,
 kategori VARCHAR(80) NOT NULL,
 penulis VARCHAR(100) NOT NULL,
 tahun_terbit YEAR NOT NULL,
 stok INT NOT NULL DEFAULT 0,
 sampul VARCHAR(255) DEFAULT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");
$cek=$conn->query("SELECT id FROM users WHERE username='admin'");
if ($cek->num_rows===0) {
    $hash=password_hash("admin123", PASSWORD_DEFAULT);
    $stmt=$conn->prepare("INSERT INTO users(username,password) VALUES('admin',?)");
    $stmt->bind_param("s",$hash); $stmt->execute();
}
echo "Setup berhasil! Database dan tabel sudah dibuat. Login: admin / admin123. Demi keamanan, hapus file setup.php setelah berhasil.";
