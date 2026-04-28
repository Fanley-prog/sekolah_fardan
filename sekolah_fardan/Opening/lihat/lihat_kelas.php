<?php
require_once("../../koneksi.php");

// Ambil data kelas + nama guru
$data = mysqli_query($koneksi, "
    SELECT kelas.kode_kelas, kelas.nama_kelas, kelas.jumlah_siswa, guru.nama_guru
    FROM kelas
    JOIN guru ON kelas.nip = guru.nip
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kelas</title>
</head>
<body>

<h2>Data Kelas</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Kode Kelas</th>
        <th>Nama Kelas</th>
        <th>Jumlah Siswa</th>
        <th>Wali Kelas</th>
    </tr>

    <?php
    $no = 1;
    while($d = mysqli_fetch_array($data)){
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $d['kode_kelas']; ?></td>
        <td><?php echo $d['nama_kelas']; ?></td>
        <td><?php echo $d['jumlah_siswa']; ?></td>
        <td><?php echo $d['nama_guru']; ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>