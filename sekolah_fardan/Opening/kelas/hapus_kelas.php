<?php
require_once("../../koneksi.php");

$kode_kelas = $_GET['kode_kelas'];

$query = "DELETE FROM kelas WHERE kode_kelas='$kode_kelas'";
$hasil = mysqli_query($koneksi, $query);

if ($hasil) {
    echo "<script>
        alert('Data berhasil dihapus!');
        window.location.href='../lihat/lihat_kelas.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal hapus data!');
        window.location.href='../lihat/lihat_kelas.php';
    </script>";
}
?>