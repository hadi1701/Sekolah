<?php
ob_clean(); // bersihkan buffer output sebelumnya
header('Content-Type: application/json');
require_once __DIR__ . '/../module/dbconnect.php';
error_reporting(0); // (sementara) nonaktifkan warning PHP

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $noReg       = $_POST['NoReg'] ?? '';
    $nama        = $_POST['Nama'] ?? '';
    $jk          = $_POST['JK'] ?? '';
    $alamat      = $_POST['Alamat'] ?? '';
    $agama       = $_POST['Agama'] ?? '';
    $asalSekolah = $_POST['AsalSekolah'] ?? '';
    $jurusan     = $_POST['Jurusan'] ?? '';

    try {
        $pdo = db();
        $stmt = $pdo->prepare("UPDATE registrasi SET 
                Nama = :nama, 
                JK = :jk, 
                Alamat = :alamat, 
                Agama = :agama, 
                AsalSekolah = :asalSekolah, 
                Jurusan = :jurusan
                WHERE NoReg = :noReg");

        $stmt->execute([
            ':noReg'       => $noReg,
            ':nama'        => $nama,
            ':jk'          => $jk,
            ':alamat'      => $alamat,
            ':agama'       => $agama,
            ':asalSekolah' => $asalSekolah,
            ':jurusan'     => $jurusan
        ]);

        echo json_encode([
            "status" => "success",
            "message" => "Data berhasil diperbarui"
        ]);
        exit;
    } catch (PDOException $e) {
        echo json_encode([
            "status" => "error",
            "message" => $e->getMessage()
        ]);
        exit;
    }
}

// Ambil data registrasi untuk ditampilkan di form edit
$noReg = $_GET['NoReg'] ?? '';
$pdo = db();
$stmt = $pdo->prepare("SELECT * FROM registrasi WHERE NoReg = :noReg");
$stmt->execute([':noReg' => $noReg]);
$peserta = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$peserta) {
    die("Data tidak ditemukan.");
}
?>
