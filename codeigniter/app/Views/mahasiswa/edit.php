<?= $this->extend("layout.php") ?>

<?= $this->section("content") ?>

<h1>Edit Mahasiswa</h1>

<form action="/mahasiswa/<?= $mahasiswa["nim"] ?>" method="post">

    <input type="hidden" name="_method" value="PUT">

    <div>
        <label for="nim"  >nim</label>
        <input type="text" name="nim" id="nim" value="<?= $mahasiswa["nim"] ?>">
    </div>
    <div>
        <label for="nama_lengkap"  >nama_lengkap</label>
        <input type="text" name="nama_lengkap" id="nama_lengkap" value="<?= $mahasiswa["nama_lengkap"]?>">
    </div>
    <div>
        <label for="tanggal_lahir"  >tanggal_lahir</label>
        <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="<?= $mahasiswa["tanggal_lahir"]?>">
    </div>
    <div>
        <label for="jenis_kelamin"  >Jenis Kelamin</label>
        <select name="jenis_kelamin" id="jenis_kelamin"  >
            <option value="L" <?= $mahasiswa["jenis_kelamin"] == "L" ? "selected" : "" ?> >Laki-laki</option>
            <option value="P" <?= $mahasiswa["jenis_kelamin"] == "P" ? "selected" : "" ?> >Perempuan</option>
        </select>
    </div>
    <button type="submit">Edit Mahasiswa</button>
</form>
<?= $this->endSection() ?>