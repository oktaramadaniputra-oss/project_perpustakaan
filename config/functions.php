<?php
function status_buku(int $stok): string {
    return $stok > 0 ? "Tersedia" : "Dipinjam";
}

function upload_sampul(string $field = "sampul"): ?string {
    if (!isset($_FILES[$field]) || $_FILES[$field]["error"] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$field];
    if ($file["error"] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("Upload gagal. Periksa kembali file yang dipilih.");
    }
    if ($file["size"] > 2 * 1024 * 1024) {
        throw new RuntimeException("Ukuran sampul maksimal 2 MB.");
    }

    $info = getimagesize($file["tmp_name"]);
    if ($info === false) {
        throw new RuntimeException("File harus berupa gambar JPG atau PNG.");
    }

    $mime = $info["mime"] ?? "";
    $allowed = ["image/jpeg" => "jpg", "image/png" => "png"];
    if (!isset($allowed[$mime])) {
        throw new RuntimeException("Format sampul hanya boleh JPG atau PNG.");
    }

    $folder = dirname(__DIR__) . "/uploads";
    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $nama = bin2hex(random_bytes(16)) . "." . $allowed[$mime];
    if (!move_uploaded_file($file["tmp_name"], $folder . "/" . $nama)) {
        throw new RuntimeException("Gagal menyimpan file sampul.");
    }
    return $nama;
}

function hapus_sampul(?string $nama): void {
    if (!$nama) return;
    $path = dirname(__DIR__) . "/uploads/" . basename($nama);
    if (is_file($path)) unlink($path);
}
