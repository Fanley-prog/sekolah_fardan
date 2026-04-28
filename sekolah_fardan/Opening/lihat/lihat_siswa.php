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
        <th>Nama Siswa</th>
        <th>Alamat</th>
        <th>Kode Kelas</th>
        <th>Aksi</th>
    </tr>

    <?php
    while($d = mysqli_fetch_array($data)){
    ?>
    <tr>
        <td><?php echo $d['nis']; ?></td>
        <td><?php echo $d['nama']; ?></td>
        <td><?php echo $d['alamat']; ?></td>
        <td><?php echo $d['kode_kelas']; ?></td>
        <td>
            <a href="../siswa/form_edit_siswa.php?nis=<?php echo $d['nis']; ?>">
                <button type="button">Edit</button>
            </a>
            <a href="../siswa/hapus_siswa.php?nis=<?php echo $d['nis']; ?>"
                onclick="return confirm('Yakin mau hapus data ini?')">
                <button type="button">Delete</button>
            </a>
        </td>
    </tr>
    <?php } ?>

</table>
<a href="../opening.php">Back</a>

</body>
</html>