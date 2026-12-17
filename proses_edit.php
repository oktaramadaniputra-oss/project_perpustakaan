<?php
require_once "config/auth.php"; wajib_login(); require_once "config/functions.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: dashboard.php"); exit; }
$id=(int)($_POST["id"] ?? 0); $judul=trim($_POST["judul"] ?? ""); $kategori=trim($_POST["kategori"] ?? "");
$penulis=trim($_POST["penulis"] ?? ""); $tahun=(int)($_POST["tahun_terbit"] ?? 0); $stok=(int)($_POST["stok"] ?? -1);
$stmt=$conn->prepare("SELECT sampul FROM buku WHERE id=?"); $stmt->bind_param("i",$id); $stmt->execute(); $lama=$stmt->get_result()->fetch_assoc();
if (!$lama || $judul==="" || $kategori==="" || $penulis==="" || $tahun<1000 || $tahun>(int)date("Y") || $stok<0) {
    header("Location: dashboard.php?pesan=" . urlencode("Data tidak ditemukan atau tidak valid.")); exit;
}
$baru=null;
try {
    $baru=upload_sampul();
    if ($baru) {
        $up=$conn->prepare("UPDATE buku SET judul=?,kategori=?,penulis=?,tahun_terbit=?,stok=?,sampul=? WHERE id=?");
        $up->bind_param("sssiisi",$judul,$kategori,$penulis,$tahun,$stok,$baru,$id);
    } else {
        $up=$conn->prepare("UPDATE buku SET judul=?,kategori=?,penulis=?,tahun_terbit=?,stok=? WHERE id=?");
        $up->bind_param("sssiii",$judul,$kategori,$penulis,$tahun,$stok,$id);
    }
    $up->execute();
    if ($baru) hapus_sampul($lama["sampul"]);
    header("Location: dashboard.php?pesan=" . urlencode("Data buku berhasil diperbarui.")); exit;
} catch (Throwable $e) {
    hapus_sampul($baru);
    header("Location: dashboard.php?pesan=" . urlencode($e->getMessage())); exit;
}
