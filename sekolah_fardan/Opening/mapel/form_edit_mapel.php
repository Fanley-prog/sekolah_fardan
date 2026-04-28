<?php
require_once("../../koneksi.php");

$kode_mapel = $_GET['kode_mapel'];
$data = mysqli_query($koneksi, "SELECT * FROM mapel WHERE kode_mapel='$kode_mapel'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mapel</title>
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
    <form action="update_mapel.php" method="post">
        <center><h2>Edit Data Mapel</h2></center>
        <br>
        <table border="0">
            <tr>
                <td>Kode Mapel</td>
                <td>
                    <input type="text" value="<?php echo $d['kode_mapel']; ?>" disabled>
                    <input type="hidden" name="kode_mapel" value="<?php echo $d['kode_mapel']; ?>">
                </td>
            </tr>
            <tr>
                <td>Nama Mapel</td>
                <td><input type="text" name="nama_mapel" value="<?php echo $d['nama_mapel']; ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Update" name="update"></td>
            </tr>
            <tr>
                <td><a href="../lihat/lihat_mapel.php">Back</a></td>
            </tr>
        </table>
    </form>
</body>
</html>