<?php
require_once("../../koneksi.php");

$data = mysqli_query($koneksi, "SELECT * FROM guru");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Guru</title>
</head>
<body>

<h2>Data Guru</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>NIP</th>
        <th>Nama Guru</th>
        <th>Alamat</th>
    </tr>

    <?php
    while($d = mysqli_fetch_array($data)){
    ?>
    <tr>
        <td><?php echo $d['nip']; ?></td>
        <td><?php echo $d['nama_guru']; ?></td>
        <td><?php echo $d['alamat']; ?></td>
        <td>
        <a href="../guru/form_edit_guru.php?nip=<?php echo $d['nip']; ?>">
            <button type="button">Edit</button>
        </a>           
        <a href="../guru/hapus_guru.php?nip=<?php echo $d['nip']; ?>" 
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