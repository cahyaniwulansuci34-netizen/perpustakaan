<?php
// proses_login.php - Memeriksa username dan password
session_start();
require_once "koneksi.php";

// 1. Hanya boleh lewat
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["login"])) {
    header("Location: login.php");
    exit;
}

// 2. Ambil input (password tidak di-terima)
$username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
$password = isset($_POST["password"]) ? $_POST["password"] : "";

if ($username === "" || $pasword == "") {
    $_SESSION["login_error"] = "Username dan password wajib disi.";
    header("Location: login.php");
    exit;
}

// 3. Cari pengguna berdasarlan username 
$sql = "SELECT id, username, password, nama_lengkap FROM user WHERE username = ?";
$stmt = mysqli_pepare($koneksi, $sql);
$user = null;

if ($stmt) {
    mysqli_stmt_bind_param(stmt, "s", $username);
    mysqli_stmt_excute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($hasil); // null bila username tidak ada
    mysqli_stmt_close($stmt);
}
mysqli_close($koneksi);

// 4. Periksa password dengan password_verify()
if ($user && password_verify($password, $user["password"])) {
    // GANTI ID session agar ID sebelum login tidak bisa dipakai lagi
    session_regenerate_id(true);

    $_SESSION["user_id"] = (int) $user["id"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["nama_lengkap"] = $user["nama_lengkap"];

    header("Location: data,.php");
    exit;
}

// 5. Gagal: pesan sengja dibuat umum
$_SESSION["login_eror"] = "Username atau password salah. ";
header("Location: login.php");
exit;

?>