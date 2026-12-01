<?php
require_once "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses tidak valid.");
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$no_anggota = trim($_POST['no_anggota'] ?? '');
$nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
$email = trim($_POST['email'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$jenis_anggota = trim($_POST['jenis_anggota'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');

$query = "UPDATE anggota SET
            no_anggota = ?,
            nama_lengkap = ?,
            email = ?,
            no_hp = ?,
            jenis_anggota = ?,
            alamat = ?
          WHERE id = ?";

$stmt = mysqli_prepare($koneksi, $query);

if (!$stmt) {
    die("Query gagal disiapkan: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param(
    $stmt,
    "ssssssi",
    $no_anggota,
    $nama_lengkap,
    $email,
    $no_hp,
    $jenis_anggota,
    $alamat,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data.php");
    exit;
} else {
    die("Gagal memperbarui data: " . mysqli_stmt_error($stmt));
}
?>
