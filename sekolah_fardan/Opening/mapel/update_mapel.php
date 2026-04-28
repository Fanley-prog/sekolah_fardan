<?php
require_once("../../koneksi.php");

$kode_mapel = $_POST['kode_mapel'];
$nama_mapel = $_POST['nama_mapel'];

$query = "UPDATE mapel SET nama_mapel='$nama_mapel' WHERE kode_mapel='$kode_mapel'";
$hasil = mysqli_query($koneksi, $query);

if ($hasil) {
    echo "<script>
        alert('Data berhasil diupdate!');
        window.location.href='../lihat/lihat_mapel.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal update data!');
        window.location.href='../lihat/lihat_mapel.php';
    </script>";
}
?>