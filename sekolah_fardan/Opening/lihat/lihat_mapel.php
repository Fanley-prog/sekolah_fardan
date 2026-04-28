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

<h2>Data Mapel</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Kode Mapel</th>
        <th>Nama Mapel</th>
        <th>Aksi</th>
    </tr>

    <?php
    while($d = mysqli_fetch_array($data)){
    ?>
    <tr>
        <td><?php echo $d['kode_mapel']; ?></td>
        <td><?php echo $d['nama_mapel']; ?></td>
        <td>
            <a href="../mapel/form_edit_mapel.php?kode_mapel=<?php echo $d['kode_mapel']; ?>">
                <button type="button">Edit</button>
            </a>
            <a href="../mapel/hapus_mapel.php?kode_mapel=<?php echo $d['kode_mapel']; ?>"
                onclick="return confirm('Yakin mau hapus data ini?')">
                <button type="button">Delete</button>
            </a>
        </td>
    </tr>
    <?php } ?>

</table>
<a href="../opening.php" class="button-link">Click Me</a>

</body>
</html>