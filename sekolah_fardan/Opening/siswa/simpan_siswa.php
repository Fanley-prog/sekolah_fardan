<?php
require_once("../../koneksi.php");
$nis=$_POST['nis'];
$nama=$_POST['nama'];
$alamat=$_POST['alamat'];
$kode_kelas=$_POST['kode_kelas'];
if(isset($_POST['simpan'])){
        $sqls = "INSERT INTO siswa (nis, nama, alamat, kode_kelas) 
        VALUES ('$nis', '$nama', '$alamat','$kode_kelas')";    
    $simpan=mysqli_query($koneksi,$sqls);
    $hasil=mysqli_affected_rows($koneksi);
    if($hasil>0){
        echo "<script>alert('Data Berhasil Disimpan')</script>";
    }else{
        echo "<script>alert('Data Gagal Disimpan')</script>";
    }
}
?>
<meta http-equiv="refresh" content="1;url=input_siswa.php">
