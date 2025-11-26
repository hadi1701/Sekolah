<?php
require_once __DIR__ . '/../module/dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Ambil data dari AJAX
        $noReg       = $_POST['NoReg'] ?? '';
        $nama        = $_POST['Nama'] ?? '';
        $jk          = $_POST['JK'] ?? '';
        $alamat      = $_POST['Alamat'] ?? '';
        $agama       = $_POST['Agama'] ?? '';
        $asalSekolah = $_POST['AsalSekolah'] ?? '';
        $jurusan     = $_POST['Jurusan'] ?? '';

        // Query sesuai dengan struktur tabel
        $sql = "INSERT INTO registrasi 
                (NoReg, Nama, JK, Alamat, Agama, AsalSekolah, Jurusan) 
                VALUES 
                (:noReg, :nama, :jk, :alamat, :agama, :asalSekolah, :jurusan)";

        $stmt = db()->prepare($sql);
        $stmt->execute([
            ':noReg'       => $noReg,
            ':nama'        => $nama,
            ':jk'          => $jk,
            ':alamat'      => $alamat,
            ':agama'       => $agama,
            ':asalSekolah' => $asalSekolah,
            ':jurusan'     => $jurusan
        ]);

        echo json_encode(["status" => "success"]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Akses tidak valid"]);
}
