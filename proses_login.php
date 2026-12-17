<?php
session_start();
require_once "config/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php"); exit;
}
$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($user && password_verify($password, $user["password"])) {
    session_regenerate_id(true);
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];

    if (isset($_POST["remember"])) {
        setcookie("remember_username", $username, [
            "expires" => time() + (30 * 24 * 60 * 60),
            "path" => "/",
            "httponly" => true,
            "samesite" => "Lax"
        ]);
    } else {
        setcookie("remember_username", "", [
            "expires" => time() - 3600, "path" => "/", "httponly" => true, "samesite" => "Lax"
        ]);
    }
    header("Location: dashboard.php"); exit;
}
header("Location: index.php?pesan=" . urlencode("Username atau password salah.")); exit;
