<?php
$koneksi = mysqli_connect("localhost", "root", "", "sekolah_fardan");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>