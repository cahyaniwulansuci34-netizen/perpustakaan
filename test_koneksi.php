<?php
require_once "koneksi.php";

$versi_server = mysqli_get_server_info($koneksi);
mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tes Koneksi Database</title>
</head>
<body> 
    <h1>Tes Koneksi Database</h1> 
    <p style="color: green;">Koneksi ke MySQL berhasil.</p> 
    <table> 
        <tr>
        <td>Host</td>
        <td>: localhost</td> 
    </tr> 
        <tr>
        <td>Database</td>
        <td>: db_perpustakaan</td>
    </tr>
        <tr>
        <td>Versi Server</td>
        <td>: <?php echo htmlspecialchars($versi_server); ?></td>
    </tr>
</table>
<a href="form_anggota.php">Buka Form Pendaftaran Anggota</a>

</body>
</html>