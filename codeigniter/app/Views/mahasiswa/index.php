<?= $this->extend("layout.php") ?>

<?= $this->section("content") ?>

<h1>List Mahasiswa</h1>

<a href="/mahasiswa/create">Tambah Mahasiswa</a>

<form action="/mahasiswa" method="get">
    <label for="keyword">Search</label>
    <input type="text" name="keyword" id="keyword" value="<?= $_GET["keyword"] ?? "" ?>" >
    <button type="submit" >Cari</button>
</form>

<table style="border: 1px solid black" >
    <tr>
        <th>NIM</th>
        <th>Nama Lengkap</th>
        <th>Jenis Kelamin</th>
        <th>Tanggal Lahir</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($mahasiswa as $mhs) : ?>
        <tr>
            <td>
                <a href="/mahasiswa/<?= $mhs["nim"] ?>"><?= $mhs["nim"] ?></a> 
            </td>
            <td>
                <?= $mhs["nama_lengkap"] ?>
            </td>
            <td>
                <?= $mhs["jenis_kelamin"] == "L" ? "Laki-laki" : "Perempuan" ?>
            </td>
            <td>
                <?= $mhs["tanggal_lahir"] ?>
            </td>
            <td>
                <a href="/mahasiswa/edit/<?= $mhs["nim"] ?>">Edit</a>
                <form action="/mahasiswa/<?= $mhs["nim"] ?>" method="post">
                    <input type="hidden" name="_method" value="DELETE" >

                    <button type="submit" >delete</button>
                </form>
                
            </td>
        </tr>
    <?php endforeach; ?>    
    </table>
<?= $this->endSection() ?>