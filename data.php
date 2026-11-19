<?php
require_once "koneksi.php";

$versi_server = mysqli_get_server_info($koneksi);


$sql = "SELECT * FROM anggota";
$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
</head>
<body>
    <table>
        <tr>
            <th>ID</th>
            <th>No_Anggota</th>
            <th>NAMA_LENGKAP</th>
            <th>EMAIL</th>
            <th>NOMOR Handphone</th>
            <th>Janis Anggota</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($baris["no_anggota"]); ?></td>
            <td><?php echo htmlspecialchars($baris["nama_lengkap"]); ?></td>
            <td><?php echo htmlspecialchars($baris["email"]); ?></td>
             <td><?php echo htmlspecialchars($baris["no_hp"]); ?></td>
              <td><?php echo htmlspecialchars($baris["jenis_anggota"]); ?></td>
               <td><?php echo htmlspecialchars($baris["alamat"]); ?></td>
            <td>
                <a href="detail.php?id=<?php echo (int)$baris["id"]; ?>">Detail</a>
                <form class="inline" method="post"
                onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                <input type="hidden" name="id" value="<?php echo (int)$baris["id"]; ?>">
                <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>
   <p><a href="form.php">Tambah Data Mahasiswa</a></p>
</body>
</html>