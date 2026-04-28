<?php
require_once("../../koneksi.php");
$kode_kelas = $_POST['kode_kelas'];
$nama_kelas = $_POST['nama_kelas'];
$jumlah_siswa = $_POST['jumlah_siswa'];
$nip = $_POST['nip'];
if(isset($_POST['simpan'])){
    $sqls = "INSERT INTO kelas (kode_kelas, nama_kelas, jumlah_siswa, nip)
             VALUES ('$kode_kelas', '$nama_kelas', '$jumlah_siswa', '$nip')";

    $simpan = mysqli_query($koneksi, $sqls);
    $hasil = mysqli_affected_rows($koneksi);

    if($hasil > 0){
        echo "<script>alert('Data Berhasil Disimpan')</script>";
    } else {
        echo "<script>alert('Data Gagal Disimpan')</script>";
    }
}
?>
<meta http-equiv="refresh" content="1;url=input_kelas.php">