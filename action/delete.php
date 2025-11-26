<?php
require_once __DIR__ . '/../module/dbconnect.php';
$pdo = db();

header('Content-Type: application/json');

if (isset($_POST['NoReg'])) {
    $noReg = $_POST['NoReg'];

    try {
        $stmt = $pdo->prepare("DELETE FROM registrasi WHERE NoReg = :noReg");
        $stmt->execute([':noReg' => $noReg]);
        echo json_encode(['status' => 'success']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'NoReg tidak dikirim']);
}
