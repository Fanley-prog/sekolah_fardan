<?php
require_once("../../koneksi.php");

$id_dipelajari = $_GET['id_dipelajari'];
$data = mysqli_query($koneksi, "SELECT * FROM dipelajari WHERE id_dipelajari='$id_dipelajari'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Dipelajari</title>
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
    <form action="update_dipelajari.php" method="post">
        <center><h2>Edit Data Dipelajari</h2></center>
        <br>
        <table border="0">
            <tr>
                <td>ID Dipelajari</td>
                <td>
                    <input type="text" value="<?php echo $d['id_dipelajari']; ?>" disabled>
                    <input type="hidden" name="id_dipelajari" value="<?php echo $d['id_dipelajari']; ?>">
                </td>
            </tr>
            <tr>
                <td>NIS</td>
                <td><input type="number" name="nis" value="<?php echo $d['nis']; ?>"></td>
            </tr>
            <tr>
            <td>Kode Mapel</td>
                <td>
                    <select name="kode_mapel">
                        <?php
                        $mapel = mysqli_query($koneksi, "SELECT * FROM mapel");
                        while($m = mysqli_fetch_array($mapel)){
                            $selected = ($m['kode_mapel'] == $d['kode_mapel']) ? 'selected' : '';
                            echo "<option value='{$m['kode_mapel']}' $selected>{$m['kode_mapel']} - {$m['nama_mapel']}</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Nilai</td>
                <td><input type="number" name="nilai" value="<?php echo $d['nilai']; ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Update" name="update"></td>
            </tr>
            <tr>
                <td><a href="../lihat/lihat_dipelajari.php">Back</a></td>
            </tr>
        </table>
    </form>
</body>
</html>