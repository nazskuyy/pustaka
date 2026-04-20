<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student_id'];

// ambil data siswa
$siswa = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM students WHERE id='$student_id'
"));

// statistik
$total_pinjam = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM loans 
    WHERE student_id='$student_id' AND status='dipinjam'
"))['total'];

$total_semua = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM loans 
    WHERE student_id='$student_id'
"))['total'];

$denda = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT SUM(denda) as total FROM loans 
    WHERE student_id='$student_id'
"))['total'];

$denda = $denda ? $denda : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- ICON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mt-4">

    <!-- TITLE -->
    <h4 class="mb-4">
        <i class="fa-solid fa-gauge-high me-2 text-primary"></i>
        Dashboard Siswa
    </h4>

    <!-- PROFIL -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h6 class="text-muted mb-3">
                <i class="fa-solid fa-user me-1"></i> Profil
            </h6>

            <div class="d-flex justify-content-between">
                <span>
                    <i class="fa-solid fa-id-card me-1 text-secondary"></i>
                    <?= $siswa['nama'] ?>
                </span>

                <span>
                    <i class="fa-solid fa-school me-1 text-secondary"></i>
                    <?= $siswa['kelas'] ?>
                </span>
            </div>

            <small class="text-muted">
                <i class="fa-solid fa-hashtag me-1"></i>
                NIS: <?= $siswa['nis'] ?>
            </small>
        </div>
    </div>

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <small class="text-muted">
                        <i class="fa-solid fa-book-open me-1"></i>
                        Sedang Dipinjam
                    </small>
                    <h4><?= $total_pinjam ?></h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <small class="text-muted">
                        <i class="fa-solid fa-layer-group me-1"></i>
                        Total Peminjaman
                    </small>
                    <h4><?= $total_semua ?></h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <small class="text-muted">
                        <i class="fa-solid fa-money-bill-wave me-1"></i>
                        Total Denda
                    </small>
                    <h4>Rp <?= $denda ?></h4>
                </div>
            </div>
        </div>

    </div>

    <!-- NAVIGASI -->
    <div class="card shadow-sm border-0">
        <div class="card-body d-flex gap-2">

            <a href="bukuSiswa.php" class="btn btn-outline-success">
                <i class="fa-solid fa-book me-1"></i> Buku
            </a>

            <a href="pinjamanSiswa.php" class="btn btn-outline-primary">
                <i class="fa-solid fa-book-bookmark me-1"></i> Pinjaman
            </a>

        </div>
    </div>

</div>

</body>
</html>