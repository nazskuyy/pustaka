<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// statistik
$total_buku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM books"))['total'];
$total_siswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM students"))['total'];
$total_pinjam = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM loans WHERE status='dipinjam'"))['total'];

// grafik
$grafik = mysqli_query($conn, "
    SELECT MONTH(tanggal_pinjam) as bulan, COUNT(*) as total 
    FROM loans 
    GROUP BY MONTH(tanggal_pinjam)
");

$bulan = [];
$total = [];

while($g = mysqli_fetch_assoc($grafik)){
    $bulan[] = $g['bulan'];
    $total[] = $g['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mt-4">

    <h4 class="mb-4">📊 Dashboard Admin</h4>

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <small class="text-muted">Total Buku</small>
                    <h4><?= $total_buku ?></h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <small class="text-muted">Total Siswa</small>
                    <h4><?= $total_siswa ?></h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <small class="text-muted">Sedang Dipinjam</small>
                    <h4><?= $total_pinjam ?></h4>
                </div>
            </div>
        </div>

    </div>

    <!-- GRAFIK -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h6 class="text-muted mb-3">Grafik Peminjaman</h6>
            <canvas id="chartPeminjaman" height="100"></canvas>
        </div>
    </div>

</div>

<script>
const ctx = document.getElementById('chartPeminjaman');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($bulan) ?>,
        datasets: [{
            data: <?= json_encode($total) ?>,
            borderWidth: 1
        }]
    },
    options: {
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

</body>
</html>