<?php
require_once("../../koneksi.php");

$kode_kelas = $_GET['kode_kelas'];
$data = mysqli_query($koneksi, "SELECT * FROM kelas WHERE kode_kelas='$kode_kelas'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Kelas</title>
    <style>
        form {
            border-radius: 5px;
            background-color: #ddd;
            padding: 20px;
            width: 20%;
        }
        body {
            height: 100%;
            margin: 30px;
            padding: 0;
            font-family: "Lexend", sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
    </style>
</head>
<body>
    <form action="update_kelas.php" method="post">
        <center><h2>Edit Data Kelas</h2></center>
        <br>
        <table border="0">
            <tr>
                <td>Kode Kelas</td>
                <td>
                    <input type="text" value="<?php echo $d['kode_kelas']; ?>" disabled>
                    <input type="hidden" name="kode_kelas" value="<?php echo $d['kode_kelas']; ?>">
                </td>
            </tr>
            <tr>
                <td>Nama Kelas</td>
                <td><input type="text" name="nama_kelas" value="<?php echo $d['nama_kelas']; ?>"></td>
            </tr>
            <tr>
                <td>Jumlah Siswa</td>
                <td><input type="number" name="jumlah_siswa" value="<?php echo $d['jumlah_siswa']; ?>"></td>
            </tr>
            <tr>
                <td>NIP Guru</td>
                <td><input type="number" name="nip" value="<?php echo $d['nip']; ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Update" name="update"></td>
            </tr>
            <tr>
                <td><a href="../lihat/lihat_kelas.php">Back</a></td>
            </tr>
        </table>
    </form>
</body>
</html>