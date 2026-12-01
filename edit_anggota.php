<?php
require_once "koneksi.php";

$id = $_GET['id'];

$query = "SELECT * FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$data = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pendaftaran Anggota Perpustakaan</title>
<style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    h1 { color: #1f3864; }
    label { display: block; margin-top: 12px; font-weight: bold; }
    input[type="text"], select, textarea { width: 320px; padding: 6px; }
    button { margin-top: 16px; padding: 8px 20px; }
    .sukses { background: #e6f4ea; border-left: 5px solid #2e7d32; padding: 10px; width: 320px; }
</style>
</head>

<body>
<h1>Pendaftaran Anggota Perpustakaan</h1>
<from action="proses_anggota.php" methode="POST">

<?php if ($status === "sukses") { ?>
    <p class="sukses">Data anggota berhasil disimpan.</p>
<?php } ?>
 <a href="data.php">Lihat Data anggota </a>

<form action="proses_anggota.php" method="post">
    <label for="no_anggota">Nomor Anggota</label>
    <input type="text" id="no_anggota" name="no_anggota">

    <label for="nama_lengkap">Nama Lengkap</label>
    <input type="text" id="nama_lengkap" name="nama_lengkap">

    <label for="email">Email</label>
    <input type="text" id="email" name="email">

    <label>Nomor HP</label><br>
    <input type="text" id="no_hp" name="no_hp">
           value="<?= htmlspecialchars($data['no_hp']); ?>"
           maxlength="15" required>

    <label for="jenis_anggota">Jenis Anggota</label>
    <select id="jenis_anggota" name="jenis_anggota">
        <option value="">-- Pilih Jenis Anggota --</option>

        <option value="Mahasiswa"
        <?= $data['jenis_anggota'] == "Mahasiswa" ? "selected" : ""; ?>>
        Mahasiswa

        <option value="Dosen">Dosen</option>
       <?= $data['jenis_anggota'] == "Dosen" ? "selected" : ""; ?>>
        Dosen
    </select>

    <label for="alamat">Alamat</label>
    <textarea id="alamat" name="alamat" rows="4"></textarea>

    <button type="submit">Simpan</button>
</form>
</body>
</html> 
