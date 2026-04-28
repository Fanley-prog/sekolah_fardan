<?php
require_once("../../koneksi.php");
$nip=$_POST['nip'];
$nama_guru=$_POST['nama_guru'];
$alamat=$_POST['alamat'];
if(isset($_POST['simpan'])){
    $sqls="INSERT INTO guru (nip, nama_guru, alamat)
    VALUES ('$nip','$nama_guru','$alamat')";
    $simpan=mysqli_query($koneksi,$sqls);
    $hasil=mysqli_affected_rows($koneksi);
    if($hasil>0){
        echo "<script>alert('Data Berhasil Disimpan')</script>";
    }else{
        echo "<script>alert('Data Gagal Disimpan')</script>";
    }
}
?>
<meta http-equiv="refresh" content="1;url=input_guru.php">
