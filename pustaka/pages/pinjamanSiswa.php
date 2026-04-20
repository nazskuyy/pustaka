<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student_id'];

$data = mysqli_query($conn, "
    SELECT loans.*, books.judul 
    FROM loans
    JOIN books ON loans.book_id = books.id
    WHERE loans.student_id='$student_id'
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pinjaman Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- ICON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mt-4">

<h4 class="mb-4">
    <i class="fa-solid fa-book-bookmark me-2 text-primary"></i>
    Pinjaman Saya
</h4>

<div class="row g-3">

<?php while($l = mysqli_fetch_assoc($data)) { ?>

<div class="col-md-6">
    <div class="card border-0 shadow-sm h-100">
        <div class="card-body">

            <h6 class="mb-2"><?= $l['judul'] ?></h6>

            <small class="text-muted d-block mb-2">
                <i class="fa-solid fa-calendar-plus me-1"></i>
                <?= $l['tanggal_pinjam'] ?><br>
                <i class="fa-solid fa-calendar-check me-1"></i>
                <?= $l['tanggal_kembali'] ?>
            </small>

            <div class="mb-2">
                <?php if ($l['status'] == 'dipinjam') { ?>
                    <span class="badge bg-warning text-dark">
                        <i class="fa-solid fa-clock me-1"></i>
                        Dipinjam
                    </span>
                <?php } else { ?>
                    <span class="badge bg-success">
                        <i class="fa-solid fa-check me-1"></i>
                        Selesai
                    </span>
                <?php } ?>
            </div>

            <div class="mb-2">
                <small class="text-muted">
                    <i class="fa-solid fa-rotate-left me-1"></i>
                    Dikembalikan:
                </small><br>
                <?= $l['tanggal_dikembalikan'] ? $l['tanggal_dikembalikan'] : '-' ?>
            </div>

            <div class="mb-3">
                <small class="text-muted">
                    <i class="fa-solid fa-money-bill-wave me-1"></i>
                    Denda:
                </small><br>
                <span class="text-danger">
                    Rp <?= isset($l['denda']) ? $l['denda'] : 0 ?>
                </span>
            </div>

            <?php if ($l['status'] == 'dipinjam') { ?>
                <button 
                   class="btn btn-sm btn-outline-primary w-100 btn-kembali"
                   data-id="<?= $l['id'] ?>">
                   
                   <i class="fa-solid fa-rotate-left me-1"></i>
                   Kembalikan
                </button>
            <?php } else { ?>
                <div class="text-center text-success">
                    <i class="fa-solid fa-circle-check me-1"></i>
                    Selesai
                </div>
            <?php } ?>

        </div>
    </div>
</div>

<?php } ?>

</div>

<a href="dashboardSiswa.php" class="btn btn-primary rounded-2 px-4 mt-4 shadow-sm">
    <i class="fa-solid fa-arrow-left me-1"></i> Kembali
</a>

</div>

<!-- SWEETALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll('.btn-kembali').forEach(button => {
    button.addEventListener('click', function() {

        const id = this.getAttribute('data-id');
        const btn = this;

        Swal.fire({
            title: 'Kembalikan buku?',
            text: 'Pastikan buku sudah dikembalikan',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0d6efd',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa-solid fa-check"></i> Ya, kembalikan',
            cancelButtonText: '<i class="fa-solid fa-xmark"></i> Batal'
        }).then((result) => {
            if (result.isConfirmed) {

                fetch('../process/kembalikanSiswa.php?id=' + id)
                .then(res => res.text())
                .then(() => {

                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Buku berhasil dikembalikan',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    });

                    // UPDATE UI TANPA RELOAD
                    const card = btn.closest('.card-body');

                    const badge = card.querySelector('.badge');
                    badge.className = 'badge bg-success';
                    badge.innerHTML = '<i class="fa-solid fa-check me-1"></i> Selesai';

                    btn.remove();

                    const selesai = document.createElement('div');
                    selesai.className = 'text-center text-success mt-2';
                    selesai.innerHTML = '<i class="fa-solid fa-circle-check me-1"></i> Selesai';

                    card.appendChild(selesai);

                });

            }
        });
    });
});
</script>

</body>
</html>