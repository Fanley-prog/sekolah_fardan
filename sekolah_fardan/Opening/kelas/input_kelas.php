<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Kelas</title>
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
    <form action="simpan_kelas.php" method="post">
        <center><h2>Input Data Kelas</h2></center>
        <br><br>

        <table border="0">
            <tr>
                <td>Kode Kelas</td>
                <td><input type="text" name="kode_kelas" id="kode_kelas"></td>
            </tr>
            <tr>
                <td>Nama Kelas</td>
                <td><input type="text" name="nama_kelas" id="nama_kelas"></td>
            </tr>
            <tr>
                <td>Jumlah Siswa</td>
                <td><input type="number" name="jumlah_siswa" id="jumlah_siswa"></td>
            </tr>
            <tr>
                <td>NIP Guru</td>
                <td>
                    <select name="nip">
                        <?php
                        $guru = mysqli_query($koneksi, "SELECT * FROM guru");
                        while($g = mysqli_fetch_array($guru)){
                            echo "<option value='{$g['nip']}'>{$g['nip']} - {$g['nama_guru']}</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan" name="simpan"></td>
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