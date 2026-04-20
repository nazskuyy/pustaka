<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- ICON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mt-4">

<h4 class="mb-4">
    <i class="fa-solid fa-book-open me-2 text-primary"></i>
    Daftar Buku
</h4>

<div class="row g-3">

<?php while($b = mysqli_fetch_assoc($data)) { ?>
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">

                <h6 class="mb-2"><?= $b['judul'] ?></h6>
                <small class="text-muted d-block mb-2">
                    <i class="fa-solid fa-pen me-1"></i>
                    <?= $b['penulis'] ?>
                </small>

                <?php if ($b['stok'] > 0) { ?>
                    <span class="badge bg-success mb-3 stok-text">
                        <i class="fa-solid fa-box me-1"></i>
                        Stok: <?= $b['stok'] ?>
                    </span>
                <?php } else { ?>
                    <span class="badge bg-danger mb-3">
                        <i class="fa-solid fa-circle-xmark me-1"></i>
                        Habis
                    </span>
                <?php } ?>

                <div>
                    <?php if ($b['stok'] > 0) { ?>
                        <button 
                           class="btn btn-sm btn-outline-primary w-100 btn-pinjam"
                           data-id="<?= $b['id'] ?>">
                           
                           <i class="fa-solid fa-book-bookmark me-1"></i>
                           Pinjam
                        </button>
                    <?php } else { ?>
                        <button class="btn btn-sm btn-outline-secondary w-100" disabled>
                            <i class="fa-solid fa-ban me-1"></i>
                            Tidak tersedia
                        </button>
                    <?php } ?>
                </div>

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
document.querySelectorAll('.btn-pinjam').forEach(button => {
    button.addEventListener('click', function() {

        const id = this.getAttribute('data-id');
        const btn = this;
        const card = this.closest('.card');

        Swal.fire({
            title: 'Pinjam buku?',
            text: 'Pastikan kamu ingin meminjam buku ini',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0d6efd',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa-solid fa-check"></i> Ya, pinjam',
            cancelButtonText: '<i class="fa-solid fa-xmark"></i> Batal'
        }).then((result) => {

            if (result.isConfirmed) {

                fetch('../process/pinjamSiswa.php?id=' + id)
                .then(response => response.text())
                .then(res => {

                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Buku berhasil dipinjam',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    });

                    // UPDATE UI TANPA RELOAD
                    btn.innerHTML = '<i class="fa-solid fa-check"></i> Dipinjam';
                    btn.classList.remove('btn-outline-primary');
                    btn.classList.add('btn-outline-secondary');
                    btn.disabled = true;

                    // UPDATE STOK
                    const stokBadge = card.querySelector('.stok-text');
                    if (stokBadge) {
                        let current = parseInt(stokBadge.innerText.replace('Stok: ', ''));
                        current--;

                        if (current > 0) {
                            stokBadge.innerHTML = '<i class="fa-solid fa-box me-1"></i> Stok: ' + current;
                        } else {
                            stokBadge.classList.remove('bg-success');
                            stokBadge.classList.add('bg-danger');
                            stokBadge.innerHTML = '<i class="fa-solid fa-circle-xmark me-1"></i> Habis';
                        }
                    }

                });

            }

        });
    });
});
</script>

</body>
</html>