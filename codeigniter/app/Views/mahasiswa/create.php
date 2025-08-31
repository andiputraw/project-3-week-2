<?= $this->extend("layout.php") ?>

<?= $this->section("content") ?>

<h1>Tambah Mahasiswa</h1>

<form action="/mahasiswa" method="post">
    <div>
        <label for="nim">nim</label>
        <input type="text" name="nim" id="nim">
    </div>
    <div>
        <label for="nama_lengkap">nama_lengkap</label>
        <input type="text" name="nama_lengkap" id="nama_lengkap">
    </div>
    <div>
        <label for="tanggal_lahir">tanggal_lahir</label>
        <input type="date" name="tanggal_lahir" id="tanggal_lahir">
    </div>
    <div>
        <label for="jenis_kelamin">Jenis Kelamin</label>
        <select name="jenis_kelamin" id="jenis_kelamin">
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select>
    </div>
    <button type="submit">Tambah Mahasiswa</button>
</form>
<?= $this->endSection() ?>