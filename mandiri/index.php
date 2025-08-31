<?php 
    include("./koneksi.php");

    $sql = "SELECT * FROM mahasiswa";

    $result = $conn->query($sql);

    $data = [];
    if($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $data[] = $row ;
        }
    }

    // var_dump($data);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Table Mahasiswa</h1>
    <a href="./create.php">Create Mahasiswa</a>
    <table style="border: 1px solid black">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>JK</th>
        <th>Tanggal Lahir:</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($data as $key => $value) {?> 
    <tr>
            <td>
                <?= $value["nim"] ?> 
            </td>
            <td>
                <?= $value["nama_lengkap"] ?>
                
            </td>
            <td>
                <?= $value["jenis_kelamin"] ?>
  
            </td>
            <td>
                <?= $value["tanggal_lahir"] ?>
            </td>
            <td>
                <a href="/detail.php?nim=<?= $value["nim"] ?>">Lihat Detail</a>
            </td>
        </tr>
        <?php } ?> 
</table>
</body>
</html>



