<?php

require_once  'function.php';
$keyword = $_GET['keyword'];
$query = "SELECT * FROM registrasi 
          WHERE Nama LIKE '%$keyword%' 
          OR AsalSekolah LIKE '%$keyword%'";
$rowRegistrasi = query($query);

?>
<h1 align="center" class="px-5 mb-5">Daftar Peserta Registrasi</h1>
<table class="table table-strip table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jenis Kelamin</th>
            <th>Alamat</th>
            <th>Agama</th>
            <th>Asal Sekolah</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rowRegistrasi as $key) : ?>
            <tr>
                <td><?= $key['NoReg']?></td>
                <td><?= $key['Nama']?></td>
                <td><?= $key['JK']?></td>
                <td><?= $key['Alamat']?></td>
                <td><?= $key['Agama']?></td>
                <td><?= $key['AsalSekolah']?></td>
                <td><?= $key['Jurusan']?></td>
                <td>
                    <button class="btn btn-primary btn-update" data-noreg="<?= $key['NoReg'] ?>">✏️</button>
                    <button class="btn btn-danger btn-delete" data-noreg="<?= $key['NoReg'] ?>">🗑</button>
                    <button class="btn btn-warning btn-cetak" data-noreg="<?= $key['NoReg'] ?>"><a href="../action/print.php?id=<?= $key['NoReg'] ?>" target="_blank">🖨</a></button>
                </td>
            </tr>
        <?php endforeach; ?>   
    </tbody>
</table>
