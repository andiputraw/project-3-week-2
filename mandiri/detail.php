<?php

include_once("./koneksi.php");
// var_dump($_GET);
if(empty($_GET)) {
   die("Gak boleh disini >//<"); 
}

$nim = $_GET["nim"];

$sql = "SELECT * FROM mahasiswa WHERE nim = '$nim'";

$result = $conn->query($sql);

$data; 
if($result->num_rows > 0) {
    $data = $result->fetch_assoc();
}

?>

<h1><?= $data["nama_lengkap"] ?></h1>
<p> NIM: <?= $data["nim"] ?> </p>
<p> Jenis Kelamin: <?= $data["jenis_kelamin"] ?> </p>
<p> Tanggal Lahir <?= $data["tanggal_lahir"] ?> </p>