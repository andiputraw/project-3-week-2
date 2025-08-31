<?= $this->extend("layout.php") ?>

<?= $this->section("content") ?>

<h1><?= $mahasiswa["nama_lengkap"] ?></h1>

<p>NIM: <?= $mahasiswa["nim"] ?></p>

<p>Jenis Kelamin: <?= $mahasiswa["jenis_kelamin"] == "L" ? "Laki-laki" : "Perempuan" ?>   </p>
<p>Tanggal Lahir: <?= $mahasiswa["tanggal_lahir"] ?>   </p>

<?= $this->endSection() ?>