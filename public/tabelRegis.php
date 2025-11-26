<?php
if(!isset($_SESSION)){
    session_start();
}

require_once __DIR__ . '/../module/dbconnect.php';

$stmt = db()->prepare('SELECT * FROM registrasi');
$stmt -> execute();
$rowRegistrasi = $stmt->fetchAll(db()::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Registrasi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php require_once __DIR__ . '/../navbar/navbar.php' ; ?>
    
    <div class="container mt-4" id="container">
        <div class="row p-6">
            <h1 align="center" class="px-5 mb-5">Daftar Peserta Registrasi</h1>

            <div class="text-end mb-3">
                <a href="Registrasi.php" class="btn btn-primary">New</a>
            </div>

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
        </div>
    </div>

        <!-- Footer -->
        <footer>
            <p>© 2025 by Abdul Hadi  | Sekolah Badmintonians</p>
        </footer>
        
        <!-- Modal Update -->
        <div class="modal fade" id="modalUpdate" tabindex="-1" aria-labelledby="modalUpdateLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalUpdateLabel">Edit Data Registrasi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formUpdate"> 
                        <div class="mb-3">
                            <label for="updateNoReg" class="form-label">No Registrasi</label>
                            <input type="text" class="form-control" id="NoReg" name="NoReg" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="updateNama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="Nama" name="Nama">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin</label><br>
                            <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="JK" id="updateJKL" value="Laki-laki">
                            <label class="form-check-label" for="JKL">Laki-laki</label>
                            </div>
                            <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="JK" id="updateJKP" value="Perempuan">
                            <label class="form-check-label" for="JKP">Perempuan</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="updateAlamat" class="form-label">Alamat</label>
                            <input type="text" class="form-control" id="Alamat" name="Alamat">
                        </div>
                        <div class="mb-3">
                            <label for="updateAgama" class="form-label">Agama</label>
                            <input type="text" class="form-control" id="Agama" name="Agama">
                        </div>
                        <div class="mb-3">
                            <label for="updateAsalSekolah" class="form-label">Asal Sekolah</label>
                            <input type="text" class="form-control" id="AsalSekolah" name="AsalSekolah">
                        </div>
                        <div class="mb-3">
                            <label for="updateJurusan" class="form-label">Jurusan</label>
                            <input type="text" class="form-control" id="Jurusan" name="Jurusan">
                        </div>
                        <div class="mt-4 d-flex justify-content-end gap-3">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" id="btn-save-update" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../module/js/setRegis.js"></script>

</body>
</html>