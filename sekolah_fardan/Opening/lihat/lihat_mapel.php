<?php
require_once("../../koneksi.php");

$data = mysqli_query($koneksi, "SELECT * FROM mapel");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mapel</title>
</head>
<body>

<h2>Data Mata Pelajaran</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Kode Mapel</th>
        <th>Nama Mapel</th>
    </tr>

    <?php
    $no = 1;
    while($d = mysqli_fetch_array($data)){
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $d['kode_mapel']; ?></td>
        <td><?php echo $d['nama_mapel']; ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>