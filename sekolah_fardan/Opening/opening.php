<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {
  font-family: "Lato", sans-serif;
  background-image: url("img/blackhole2.png");
  background-repeat: no-repeat;
  background-attachment: fixed;
  background-size: 100% 100%;
}

.inputdata {
  margin-left: 30 px;
  color: white;
}

.topper {
  margin-left: 30 px;
  color: white;
  padding: 100px;
}

.sidenav {
  height: 100%;
  width: 0;
  position: fixed;
  z-index: 1;
  top: 0;
  left: 0;
  background-color: #111;
  overflow-x: hidden;
  transition: 0.5s;
  padding-top: 60px;
}

.sidenav a {
  padding: 8px 8px 8px 32px;
  text-decoration: none;
  font-size: 25px;
  color: #818181;
  display: block;
  transition: 0.3s;
}

.sidenav a:hover {
  color: #f1f1f1;
}

.sidenav .closebtn {
  position: absolute;
  top: 0;
  right: 25px;
  font-size: 36px;
  margin-left: 50px;
}

@media screen and (max-height: 450px) {
  .sidenav {padding-top: 15px;}
  .sidenav a {font-size: 18px;}
}
</style>
</head>
<body>

<div id="mySidenav" class="sidenav">
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
  <div class="inputdata"><h1>INPUT DATA</h1></div>
  <a href="guru/input_guru.php">Guru</a>
  <a href="siswa/input_siswa.php">Siswa</a>
  <a href="mapel/input_mapel.php">Mata Pelajaran</a>
  <a href="kelas/input_kelas.php">Kelas</a>
  <a href="dipelajari/input_dipelajari.php">Dipelajari</a>

  <div class="inputdata"><h1>LIHAT DATA</h1></div>
    <a href="lihat/lihat_guru.php">Guru</a>
    <a href="lihat/lihat_siswa.php">Siswa</a>
    <a href="lihat/lihat_mapel.php">Mata Pelajaran</a>
    <a href="lihat/lihat_kelas.php">Kelas</a>
    <a href="lihat/lihat_dipelajari.php">Dipelajari</a>

</div>

<div class="topper">
    <h2>Input Data</h2>
    <p>Operasi Sekolah Fardan</p>
    <span style="font-size:30px;cursor:pointer" onclick="openNav()">&#9776; Open</span>
</div>

<script>
function openNav() {
  document.getElementById("mySidenav").style.width = "250px";
}

function closeNav() {
  document.getElementById("mySidenav").style.width = "0";
}
</script>
   
</body>
</html> 
