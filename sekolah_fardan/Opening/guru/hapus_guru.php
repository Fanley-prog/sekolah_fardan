<?php
require_once("../../koneksi.php");

$nip = $_GET['nip'];

$query = "DELETE FROM guru WHERE nip='$nip'";
$hasil = mysqli_query($koneksi, $query);

if ($hasil) {
    echo "<script>
        alert('Data berhasil dihapus!');
        window.location.href='../lihat/lihat_guru.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal hapus data!');
        window.location.href='../lihat/lihat_guru.php';
    </script>";
}
?>  