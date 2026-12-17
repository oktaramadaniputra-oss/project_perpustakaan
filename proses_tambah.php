<?php
require_once "config/auth.php"; wajib_login(); require_once "config/functions.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: dashboard.php"); exit; }
$judul=trim($_POST["judul"] ?? ""); $kategori=trim($_POST["kategori"] ?? "");
$penulis=trim($_POST["penulis"] ?? ""); $tahun=(int)($_POST["tahun_terbit"] ?? 0); $stok=(int)($_POST["stok"] ?? -1);
if ($judul==="" || $kategori==="" || $penulis==="" || $tahun<1000 || $tahun>(int)date("Y") || $stok<0) {
    header("Location: dashboard.php?pesan=" . urlencode("Data tidak valid.")); exit;
}
$sampul=null;
try {
    $sampul=upload_sampul();
    $stmt=$conn->prepare("INSERT INTO buku (judul,kategori,penulis,tahun_terbit,stok,sampul) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("sssiis",$judul,$kategori,$penulis,$tahun,$stok,$sampul);
    $stmt->execute();
    header("Location: dashboard.php?pesan=" . urlencode("Buku berhasil ditambahkan.")); exit;
} catch (Throwable $e) {
    hapus_sampul($sampul);
    header("Location: dashboard.php?pesan=" . urlencode($e->getMessage())); exit;
}
