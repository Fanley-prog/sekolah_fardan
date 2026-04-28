<?php
require_once("../../koneksi.php");

$id_dipelajari = $_POST['id_dipelajari'];
$nis           = $_POST['nis'];
$kode_mapel    = $_POST['kode_mapel'];
$nilai         = $_POST['nilai'];

$query = "UPDATE dipelajari SET nis='$nis', kode_mapel='$kode_mapel', nilai='$nilai' WHERE id_dipelajari='$id_dipelajari'";
$hasil = mysqli_query($koneksi, $query);

if ($hasil) {
    echo "<script>
        alert('Data berhasil diupdate!');
        window.location.href='../lihat/lihat_dipelajari.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal update data!');
        window.location.href='../lihat/lihat_dipelajari.php';
    </script>";
}
?>