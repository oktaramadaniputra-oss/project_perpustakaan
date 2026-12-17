<?php
require_once "config/auth.php"; wajib_login(); require_once "config/functions.php";
$id=(int)($_GET["id"] ?? 0);
$stmt=$conn->prepare("SELECT sampul FROM buku WHERE id=?"); $stmt->bind_param("i",$id); $stmt->execute(); $b=$stmt->get_result()->fetch_assoc();
if (!$b) { header("Location: dashboard.php?pesan=" . urlencode("Data buku tidak ditemukan.")); exit; }
$del=$conn->prepare("DELETE FROM buku WHERE id=?"); $del->bind_param("i",$id); $del->execute();
if ($del->affected_rows > 0) hapus_sampul($b["sampul"]);
header("Location: dashboard.php?pesan=" . urlencode("Buku berhasil dihapus.")); exit;
