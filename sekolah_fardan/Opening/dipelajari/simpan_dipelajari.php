<?php
require_once("../../koneksi.php");
$id_dipelajari = $_POST['id_dipelajari'];
$nis = $_POST['nis'];
$kode_mapel = $_POST['kode_mapel'];
$nilai = $_POST['nilai'];
if(isset($_POST['simpan'])){
    $sqls="INSERT INTO dipelajari (id_dipelajari, nis, kode_mapel, nilai)
    VALUES ('$id_dipelajari','$nis','$kode_mapel','$nilai')";
    $simpan=mysqli_query($koneksi,$sqls);
    $hasil=mysqli_affected_rows($koneksi);
    if($hasil>0){
        echo "<script>alert('Data Berhasil Disimpan')</script>";
    }else{
        echo "<script>alert('Data Gagal Disimpan')</script>";
    }
}
?>
<meta http-equiv="refresh" content="1;url=input_dipelajari.php">
