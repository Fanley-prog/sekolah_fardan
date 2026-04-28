<?php
require_once("../../koneksi.php");

$data = mysqli_query($koneksi, "SELECT * FROM siswa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
</head>
<body>

<h2>Data Siswa</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>NIS</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Kode Kelas</th>
    </tr>

    <?php
    while($d = mysqli_fetch_array($data)){
    ?>
    <tr>
        <td><?php echo $d['nis']; ?></td>
        <td><?php echo $d['nama']; ?></td>
        <td><?php echo $d['alamat']; ?></td>
        <td><?php echo $d['kode_kelas']; ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>