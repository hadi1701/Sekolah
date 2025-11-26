<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sekolah Badmintonians</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php require_once __DIR__ . '/../navbar/navbar.php' ; ?>
    <!-- Hero -->
    <section class="hero">
        <h1>Selamat Datang di Sekolah Badmintonians</h1>
        <p>Tempat Lahirnya Atlet Bulutangkis Masa Depan Indonesia!</p>
        <a href="Registrasi.php" class="btn btn-light btn-lg mt-3">
        <i class="bi bi-pencil-square"></i> Daftar Sekarang
        </a>
    </section>

    <!-- Tentang -->
    <section class="py-5 text-center">
        <div class="container">
        <h2 class="mb-4">Tentang Kami</h2>
        <p class="lead mb-5">
            Sekolah Badmintonians Berkomitmen Mencetak Generasi Emas melalui Disiplin, Sportivitas,
            dan Latihan Profesional dari Pelatih Berpengalaman.
        </p>
        <img src="../img/taufik.jpg" alt="Latihan Badminton" class="img-fluid rounded shadow" width="500">
        </div>
    </section>

    <!-- Program Unggulan -->
    <section class="bg-light py-5">
        <div class="container">
        <h2 class="text-center mb-5">Program Unggulan</h2>
        <div class="row g-4">
            <div class="col-md-4">
            <div class="card program-card shadow-sm h-100">
                <div class="card-body text-center">
                <i class="bi bi-award display-4 text-primary mb-3"></i>
                <h5 class="card-title">Pelatihan Intensif</h5>
                <p class="card-text">Program latihan 5x seminggu dengan evaluasi teknik dan stamina rutin.</p>
                </div>
            </div>
            </div>

            <div class="col-md-4">
            <div class="card program-card shadow-sm h-100">
                <div class="card-body text-center">
                <i class="bi bi-people display-4 text-primary mb-3"></i>
                <h5 class="card-title">Pelatih Profesional</h5>
                <p class="card-text">Dibimbing langsung oleh pelatih bersertifikat nasional dan mantan atlet.</p>
                </div>
            </div>
            </div>

            <div class="col-md-4">
            <div class="card program-card shadow-sm h-100">
                <div class="card-body text-center">
                <i class="bi bi-trophy display-4 text-primary mb-3"></i>
                <h5 class="card-title">Kompetisi & Beasiswa</h5>
                <p class="card-text">Kesempatan ikut turnamen dan mendapatkan beasiswa atlet berprestasi.</p>
                </div>
            </div>
            </div>
        </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>© 2025 by Abdul Hadi  | Sekolah Badmintonians</p>
    </footer>

    <!-- Script -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
