<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input nilai</title>
    <style>
        form {
            border-radius: 5px;
            background-color: #ddd;
            padding: 20px;
            width: 20%;
        }
        body {
            height: 100%;       
            margin: 30;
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
    <?php require_once("../../koneksi.php"); ?>
    <form action="simpan_dipelajari.php" method="post">
        <center><h2>Input Nilai</h2></center>
        <br>
        <br>
        <table border="0">
            <tr>
                <td>ID Dipelajari</td>
                <td><input type="number" name="id_dipelajari" id="id_dipelajari"></td>
            </tr>
            <tr>
                <td>NIS</td>
                <td>
                    <select name="nis">
                        <?php
                        $siswa = mysqli_query($koneksi, "SELECT * FROM siswa");
                        while($s = mysqli_fetch_array($siswa)){
                            echo "<option value='{$s['nis']}'>{$s['nis']} - {$s['nama_siswa']}</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Kode Mapel</td>
                <td>
                    <select name="kode_mapel">
                        <?php
                        $mapel = mysqli_query($koneksi, "SELECT * FROM mapel");
                        while($m = mysqli_fetch_array($mapel)){
                            echo "<option value='{$m['kode_mapel']}'>{$m['kode_mapel']} - {$m['nama_mapel']}</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Nilai</td>
                <td><input type="number" name="nilai" id="nilai"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="simpan" name="simpan"></td>
            </tr>
            <tr>
                <td>
                    <a href="http://localhost:8080/sekolah_fardan/Opening/opening.php">Back</a>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>