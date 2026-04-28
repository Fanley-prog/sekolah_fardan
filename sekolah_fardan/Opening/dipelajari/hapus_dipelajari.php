<?php
require_once("../../koneksi.php");

$id_dipelajari = $_GET['id_dipelajari'];

$query = "DELETE FROM dipelajari WHERE id_dipelajari='$id_dipelajari'";
$hasil = mysqli_query($koneksi, $query);

if ($hasil) {
    echo "<script>
        alert('Data berhasil dihapus!');
        window.location.href='../lihat/lihat_dipelajari.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal hapus data!');
        window.location.href='../lihat/lihat_dipelajari.php';
    </script>";
}
?>