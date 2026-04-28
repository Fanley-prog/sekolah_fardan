<?php
require_once("../../koneksi.php");

$data = mysqli_query($koneksi, "SELECT * FROM kelas");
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
        <th>Kode Kelas</th>
        <th>Nama Kelas</th>
        <th>Jumlah Siswa</th>
        <th>NIP Guru</th>
        <th>Aksi</th>
    </tr>

    <?php
    while($d = mysqli_fetch_array($data)){
    ?>
    <tr>
        <td><?php echo $d['kode_kelas']; ?></td>
        <td><?php echo $d['nama_kelas']; ?></td>
        <td><?php echo $d['jumlah_siswa']; ?></td>
        <td><?php echo $d['nip']; ?></td>
        <td>
            <a href="../kelas/form_edit_kelas.php?kode_kelas=<?php echo $d['kode_kelas']; ?>">
                <button type="button">Edit</button>
            </a>
            <a href="../kelas/hapus_kelas.php?kode_kelas=<?php echo $d['kode_kelas']; ?>"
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