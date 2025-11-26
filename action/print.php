<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once 'function.php';

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}

$id = intval($_GET['id']);
$rowRegistrasi = query("SELECT * FROM registrasi WHERE NoReg = $id");

if (count($rowRegistrasi) === 0) {
    die("Data registrasi tidak ditemukan.");
}

$data = $rowRegistrasi[0];

$mpdf = new \Mpdf\Mpdf([
    'margin_top' => 20,
    'margin_bottom' => 20,
    'margin_left' => 15,
    'margin_right' => 15
]);

$html = '
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Registrasi</title>
<style>
    body {
        font-family: "DejaVu Sans", sans-serif;
        background-color: #f9f9f9;
        color: #2c3e50;
        font-size: 13px;
        line-height: 1.6;
    }

    .container {
        width: 90%;
        margin: 0 auto;
        background: #fff;
        border-radius: 10px;
        padding: 25px 30px;
        border: 1px solid #ccc;
        box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }

    .header {
        text-align: center;
        border-bottom: 2px solid #34495e;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }

    .header h1 {
        margin: 0;
        font-size: 20px;
        color: #2c3e50;
    }

    .header p {
        margin: 4px 0;
        font-size: 12px;
        color: #555;
    }

    .biodata-item {
        margin-bottom: 12px;
    }

    .label {
        display: inline-block;
        width: 150px;
        font-weight: bold;
        color: #34495e;
    }

    .value {
        display: inline-block;
        color: #2c3e50;
    }

    .signature {
        margin-top: 40px;
        text-align: right;
    }

    .signature p {
        margin: 4px 0;
    }

    .footer {
        margin-top: 40px;
        text-align: center;
        font-size: 11px;
        color: #777;
    }
</style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Data Registrasi Siswa</h1>
        <p>Lembaga Pendidikan Sekolah Badmintonians</p>
        <p>Tanggal Cetak: ' . date("d F Y") . '</p>
    </div>

    <div class="biodata">
        <div class="biodata-item"><span class="label">No. Registrasi</span>: <span class="value">' . htmlspecialchars($data["NoReg"]) . '</span></div>
        <div class="biodata-item"><span class="label">Nama Lengkap</span>: <span class="value">' . htmlspecialchars($data["Nama"]) . '</span></div>
        <div class="biodata-item"><span class="label">Jenis Kelamin</span>: <span class="value">' . htmlspecialchars($data["JK"]) . '</span></div>
        <div class="biodata-item"><span class="label">Alamat</span>: <span class="value">' . htmlspecialchars($data["Alamat"]) . '</span></div>
        <div class="biodata-item"><span class="label">Agama</span>: <span class="value">' . htmlspecialchars($data["Agama"]) . '</span></div>
        <div class="biodata-item"><span class="label">Asal Sekolah</span>: <span class="value">' . htmlspecialchars($data["AsalSekolah"]) . '</span></div>
        <div class="biodata-item"><span class="label">Jurusan</span>: <span class="value">' . htmlspecialchars($data["Jurusan"]) . '</span></div>
    </div>

    <div class="signature">
        <p>............, ' . date("d F Y") . '</p>
        <p><strong>Petugas Pendaftaran</strong></p>
        <br><br>
        <p>__________________________</p>
    </div>

    <div class="footer">
        Dicetak otomatis melalui sistem registrasi | © ' . date("Y") . ' Sekolah Badmintonians
    </div>
</div>

</body>
</html>
';

$mpdf->WriteHTML($html);
$mpdf->Output("Data_Registrasi_" . $data['Nama'] . ".pdf", "I");
