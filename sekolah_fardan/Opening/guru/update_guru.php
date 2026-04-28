<?php
require_once("../../koneksi.php");

$nip       = $_POST['nip'];
$nama_guru = $_POST['nama_guru'];
$alamat    = $_POST['alamat'];

$query = "UPDATE guru SET nama_guru='$nama_guru', alamat='$alamat' WHERE nip='$nip'";
$hasil = mysqli_query($koneksi, $query);

if ($hasil) {
    echo "<script>
        alert('Data berhasil diupdate!');
        window.location.href='../lihat/lihat_guru.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal update data!');
        window.location.href='../lihat/lihat_guru.php';
    </script>";
}
?>