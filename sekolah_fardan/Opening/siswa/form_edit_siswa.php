<?php
require_once("../../koneksi.php");

$nis = $_GET['nis'];
$data = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis='$nis'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Siswa</title>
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
    <form action="update_siswa.php" method="post">
        <center><h2>Edit Data Siswa</h2></center>
        <br>
        <table border="0">
            <tr>
                <td>NIS</td>
                <td>
                    <input type="text" value="<?php echo $d['nis']; ?>" disabled>
                    <input type="hidden" name="nis" value="<?php echo $d['nis']; ?>">
                </td>
            </tr>
            <tr>
                <td>Nama Siswa</td>
                <td><input type="text" name="nama" value="<?php echo $d['nama']; ?>"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat" value="<?php echo $d['alamat']; ?>"></td>
            </tr>
            <tr>
            <td>Kode Kelas</td>
                <td>
                    <select name="kode_kelas">
                        <?php
                        $kelas = mysqli_query($koneksi, "SELECT * FROM kelas");
                        while($k = mysqli_fetch_array($kelas)){
                            $selected = ($k['kode_kelas'] == $d['kode_kelas']) ? 'selected' : '';
                            echo "<option value='{$k['kode_kelas']}' $selected>{$k['kode_kelas']} - {$k['nama_kelas']}</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Update" name="update"></td>
            </tr>
            <tr>
                <td><a href="../lihat/lihat_siswa.php">Back</a></td>
            </tr>
        </table>
    </form>
</body>
</html>