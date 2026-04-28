<?php
require_once("../../koneksi.php");

$data = mysqli_query($koneksi, "SELECT * FROM dipelajari");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Dipelajari</title>
</head>
<body>

<h2>Data Dipelajari</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID Dipelajari</th>
        <th>NIS</th>
        <th>Kode Mapel</th>
        <th>Nilai</th>
        <th>Aksi</th>
    </tr>

    <?php
    while($d = mysqli_fetch_array($data)){
    ?>
    <tr>
        <td><?php echo $d['id_dipelajari']; ?></td>
        <td><?php echo $d['nis']; ?></td>
        <td><?php echo $d['kode_mapel']; ?></td>
        <td><?php echo $d['nilai']; ?></td>
        <td>
            <a href="../dipelajari/form_edit_dipelajari.php?id_dipelajari=<?php echo $d['id_dipelajari']; ?>">
                <button type="button">Edit</button>
            </a>
            <a href="../dipelajari/hapus_dipelajari.php?id_dipelajari=<?php echo $d['id_dipelajari']; ?>"
                onclick="return confirm('Yakin mau hapus data ini?')">
                <button type="button">Delete</button>
            </a>
        </td>
    </tr>
    <?php } ?>

</table>
<a href="../opening.php" class="button-link">Back</a>

</body>
</html>