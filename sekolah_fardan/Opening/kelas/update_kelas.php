<?php
require_once("../../koneksi.php");

$kode_kelas   = $_POST['kode_kelas'];
$nama_kelas   = $_POST['nama_kelas'];
$jumlah_siswa = $_POST['jumlah_siswa'];
$nip          = $_POST['nip'];

$query = "UPDATE kelas SET nama_kelas='$nama_kelas', jumlah_siswa='$jumlah_siswa', nip='$nip' WHERE kode_kelas='$kode_kelas'";
$hasil = mysqli_query($koneksi, $query);

if ($hasil) {
    echo "<script>
        alert('Data berhasil diupdate!');
        window.location.href='../lihat/lihat_kelas.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal update data!');
        window.location.href='../lihat/lihat_kelas.php';
    </script>";
}
?>