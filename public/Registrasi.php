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
    <title>Registrasi</title>
    <link rel="icon" href="favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="../css/style.css">
    
<body>
    <?php require_once __DIR__ . '/../navbar/navbar.php' ; ?>
    <div class="container mt-4 mb-5">
        <div class="card p-4">
            <h1 align="center" class="px-5 mb-5">Registrasi</h1>
            <form id="formRegistrasi">
                <div class="mb-3">
                    <label class="form-label px-3">Nomor Registrasi</label>
                    <input type="text" name="NoReg" id="NoReg" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label px-3">Nama</label>
                    <input type="text" name="Nama" id="Nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label px-3">Jenis Kelamin</label> <br>
                    <input id="JK" type="radio" name="JK" value="Laki-Laki" required> Laki-Laki
                    <input id="JK" type="radio" name="JK" value="Perempuan" required> Perempuan
                </div>
                <div class="mb-3">
                    <label class="form-label px-3">Alamat</label>
                    <input type="text" name="Alamat" id="Alamat" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label px-3">Agama</label>
                    <select name="Agama" id="Agama" class="form_textbox" required>
                        <option value="">- Pilih Agama -</option>
                        <option value="Islam">Islam</option>
                        <option value="Kristen">Kristen</option>
                        <option value="Buddha">Buddha</option>
                        <option value="Hindu">Hindu</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label px-3">Asal Sekolah</label>
                    <input type="text" name="AsalSekolah" id="AsalSekolah" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label px-3">Jurusan</label>
                    <input type="text" name="Jurusan" id="Jurusan" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary" id="btn-submit">Submit</button>
            </form>
        </div>
    </div>
    
    <!-- Footer -->
    <footer>
        <p>© 2025 by Abdul Hadi  | Sekolah Badmintonians</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../module/js/setRegis.js"></script>


</body>
</html>