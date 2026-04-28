<?php
require_once("../../koneksi.php");

$nis = $_GET['nis'];

$query = "DELETE FROM siswa WHERE nis='$nis'";
$hasil = mysqli_query($koneksi, $query);

if ($hasil) {
    echo "<script>
        alert('Data berhasil dihapus!');
        window.location.href='../lihat/lihat_siswa.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal hapus data!');
        window.location.href='../lihat/lihat_siswa.php';
    </script>";
}
?>