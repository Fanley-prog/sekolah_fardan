<?php
require_once("../../koneksi.php");

$nip = $_GET['nip'];
$data = mysqli_query($koneksi, "SELECT * FROM guru WHERE nip='$nip'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Guru</title>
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
    <form action="update_guru.php" method="post">
        <center><h2>Edit Data Guru</h2></center>
        <br>
        <table border="0">
            <tr>
                <td>NIP</td>
                <td>
                    <!-- NIP dijadikan hidden, tidak bisa diubah -->
                    <input type="text" value="<?php echo $d['nip']; ?>" disabled>
                    <input type="hidden" name="nip" value="<?php echo $d['nip']; ?>">
                </td>
            </tr>
            <tr>
                <td>Nama Guru</td>
                <td><input type="text" name="nama_guru" value="<?php echo $d['nama_guru']; ?>"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat" value="<?php echo $d['alamat']; ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Update" name="update"></td>
            </tr>
            <tr>
                <td><a href="show_guru.php">Back</a></td>
            </tr>
        </table>
    </form>
</body>
</html>