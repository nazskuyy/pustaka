<?php
session_start();
include '../config/database.php';

// cek admin
if ($_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// ambil data anggota
$data = mysqli_query($conn, "
    SELECT users.*, students.nama, students.nis, students.kelas
    FROM users
    JOIN students ON users.student_id = students.id
    WHERE users.role='siswa'
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- ICON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
        <i class="fa-solid fa-users me-2"></i> Data Anggota
    </h4>
    <a href="tambahAnggota.php" class="btn btn-primary btn-sm">
        <i class="fa-solid fa-user-plus me-1"></i> Tambah
    </a>
</div>

<div class="card border-0 shadow-sm">
<div class="card-body">

<table class="table align-middle">
<thead class="table-light">
<tr>
    <th>No</th>
    <th>Username</th>
    <th>Profil</th>
    <th>Kelas</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php $no=1; while($a = mysqli_fetch_assoc($data)) { ?>
<tr id="row-<?= $a['id'] ?>">
    <td><?= $no++ ?></td>

    <td>
        <strong>
            <i class="fa-solid fa-user me-1 text-muted"></i>
            <?= $a['username'] ?>
        </strong>
    </td>

    <td>
        <i class="fa-solid fa-id-card me-1 text-muted"></i>
        <?= $a['nama'] ?><br>
        <small class="text-muted">NIS: <?= $a['nis'] ?></small>
    </td>

    <td>
        <span class="badge bg-secondary">
            <i class="fa-solid fa-school me-1"></i>
            <?= $a['kelas'] ?>
        </span>
    </td>

    <td>
        <!-- BUTTON NYAMBUNG -->
        <div class="btn-group" role="group">
            <a href="editAnggota.php?id=<?= $a['id'] ?>" 
               class="btn btn-warning btn-sm">
               <i class="fa-solid fa-pen"></i>
            </a>

            <button 
               class="btn btn-danger btn-sm btn-hapus"
               data-id="<?= $a['id'] ?>">
               <i class="fa-solid fa-trash"></i>
            </button>
        </div>
    </td>
</tr>
<?php } ?>
</tbody>

</table>

</div>
</div>

<a href="dashboard.php" class="btn btn-primary rounded-3 px-4 mt-4 shadow-sm">
    <i class="fa-solid fa-arrow-left me-1"></i> Kembali
</a>

</div>

<!-- SWEETALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll('.btn-hapus').forEach(button => {
    button.addEventListener('click', function() {

        const id = this.getAttribute('data-id');

        Swal.fire({
            title: 'Hapus anggota?',
            text: "Data tidak bisa dikembalikan",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {

                fetch('../process/hapusAnggota.php?id=' + id)
                .then(response => response.text())
                .then(() => {

                    const row = document.getElementById('row-' + id);

                    // animasi smooth
                    row.style.transition = "0.3s";
                    row.style.opacity = "0";

                    setTimeout(() => {
                        row.remove();
                    }, 300);

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Data anggota dihapus',
                        timer: 1500,
                        showConfirmButton: false
                    });

                });

            }
        });

    });
});
</script>

</body>
</html>