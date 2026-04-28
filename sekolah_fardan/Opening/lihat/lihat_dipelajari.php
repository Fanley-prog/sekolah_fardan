<?php
require_once("../../koneksi.php");

$data = mysqli_query($koneksi, "
    SELECT 
        dipelajari.id_dipelajari,
        siswa.nis,
        siswa.nama,
        mapel.nama_mapel,
        dipelajari.nilai
    FROM dipelajari
    JOIN siswa ON dipelajari.nis = siswa.nis
    JOIN mapel ON dipelajari.kode_mapel = mapel.kode_mapel
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Nilai Siswa</title>
</head>
<body>

<h2>Data Nilai Siswa</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>ID Dipelajari</th>
        <th>NIS</th>
        <th>Nama Siswa</th>
        <th>Mata Pelajaran</th>
        <th>Nilai</th>
    </tr>

    <?php
    $no = 1;
    while($d = mysqli_fetch_array($data)){
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $d['id_dipelajari']; ?></td>
        <td><?php echo $d['nis']; ?></td>
        <td><?php echo $d['nama']; ?></td>
        <td><?php echo $d['nama_mapel']; ?></td>
        <td><?php echo $d['nilai']; ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>