<?php
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">

    <!-- LOGO -->
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="#">
      <span class="bg-primary d-flex align-items-center justify-content-center rounded-3"
            style="width:36px; height:36px;">
        <i class="fa-solid fa-book"></i>
      </span>
      <span>Pustaka</span>
    </a>

    <!-- MENU -->
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">

        <?php if ($_SESSION['role'] == 'admin') { ?>
          <li class="nav-item">
            <a class="nav-link" href="dashboard.php">
              <i class="fa-solid fa-chart-line me-1"></i> Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="buku.php">
              <i class="fa-solid fa-book-open me-1"></i> Buku
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="peminjaman.php">
              <i class="fa-solid fa-box-archive me-1"></i> Peminjaman
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="anggota.php">
              <i class="fa-solid fa-users me-1"></i> Anggota
            </a>
          </li>
        <?php } ?>

        <?php if ($_SESSION['role'] == 'siswa') { ?>
          <li class="nav-item">
            <a class="nav-link" href="dashboardSiswa.php">
              <i class="fa-solid fa-chart-line me-1"></i> Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="pinjamanSiswa.php">
              <i class="fa-solid fa-book-bookmark me-1"></i> Pinjaman
            </a>
          </li>
        <?php } ?>

      </ul>

      <!-- USER -->
      <span class="text-white me-3 d-flex align-items-center">
        <i class="fa-solid fa-user me-2"></i> <?= $_SESSION['username'] ?>
      </span>

      <!-- LOGOUT -->
      <a href="#" class="btn btn-danger btn-sm btn-logout">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
      </a>

    </div>

  </div>
</nav>

<div class="container mt-4">

<!-- SWEETALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelector('.btn-logout').addEventListener('click', function(e) {
    e.preventDefault();

    Swal.fire({
        title: 'Logout?',
        text: "Kamu akan keluar dari akun",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, logout',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Logout berhasil 👋',
                icon: 'success',
                timer: 1200,
                showConfirmButton: false
            }).then(() => {
                window.location = '../logout.php';
            });
        }
    });
});
</script>