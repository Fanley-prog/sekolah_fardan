<?php
require_once("../../koneksi.php");

$nis        = $_POST['nis'];
$nama = $_POST['nama'];
$alamat     = $_POST['alamat'];
$kode_kelas = $_POST['kode_kelas'];

$query = "UPDATE siswa SET nama='$nama', alamat='$alamat', kode_kelas='$kode_kelas' WHERE nis='$nis'";
$hasil = mysqli_query($koneksi, $query);

if ($hasil) {
    echo "<script>
        alert('Data berhasil diupdate!');
        window.location.href='../lihat/lihat_siswa.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal update data!');
        window.location.href='../lihat/lihat_siswa.php';
    </script>";
}
?>