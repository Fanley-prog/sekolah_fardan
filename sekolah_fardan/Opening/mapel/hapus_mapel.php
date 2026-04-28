<?php
require_once("../../koneksi.php");

$kode_mapel = $_GET['kode_mapel'];

$query = "DELETE FROM mapel WHERE kode_mapel='$kode_mapel'";
$hasil = mysqli_query($koneksi, $query);

if ($hasil) {
    echo "<script>
        alert('Data berhasil dihapus!');
        window.location.href='../lihat/lihat_mapel.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal hapus data!');
        window.location.href='../lihat/lihat_mapel.php';
    </script>";
}
?>