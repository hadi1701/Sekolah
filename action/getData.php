<?php
require_once __DIR__ . '/../module/dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try{
       // Pastikan method GET
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {

            // Ambil parameter NoReg dari URL, misal: getRegis.php?noReg=R001
            if (!isset($_GET['noReg']) || empty($_GET['noReg'])) {
                echo json_encode(['status' => 'error', 'message' => 'Parameter noReg tidak ditemukan']);
                exit;
            }

            $noReg = $_GET['noReg'];

            // Query ke database
            $stmt = db()->prepare("SELECT * FROM registrasi WHERE NoReg = :noReg");
            $stmt->bindParam(':noReg', $noReg);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result) {
                echo json_encode(['status' => 'success', 'data' => $result]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Metode request tidak diizinkan']);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}