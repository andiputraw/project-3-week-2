<?
// var_dump($_POST);
    if (!empty($_POST) ){
        include_once("./koneksi.php");
        $nim = $_POST["nim"];
        $name = $_POST["name"];
        $jk = $_POST["jk"];
        $tgl_lahir = $_POST["tgl_lahir"];
        
        $sql = "INSERT INTO mahasiswa(nim, nama_lengkap, jenis_kelamin, tanggal_lahir) VALUE ('$nim', '$name', '$jk', '$tgl_lahir')";

        echo $sql;
        
        if($conn->query($sql) === TRUE) {
            header("Location: /", true, 301);
            exit();
        }

    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        .flex-col {
            display: flex;
            flex-direction: column;
            gap: 0.125rem;
        }

        .flex {
            display: flex;
        }
    </style>
</head>
<body>
    <form method="post" >
        <div class="flex-col" >
            <div>
                <label for="nim">NIM</label>
                <input type="text" name="nim" id="nim" >
            </div>
            <div>
                <label for="">Nama Lengkap</label>
                <input type="text" name="name" id="name" >
            </div>
            <div>
                <label for="jk">Laki Laki</label>
                <input type="radio" name="jk" id="jk" value="L" >
                <label for="jk">Perempuan</label>
                <input type="radio" name="jk" id="jk" value="P" >
            </div>
            <div>
                <label for="tgl_lahir">Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" id="tgl_lahir" >
            </div>
        </div>
        <button type="submit" >Submit</button>
    </form>
</body>
</html>