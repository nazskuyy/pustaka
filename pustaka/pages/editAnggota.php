<?php
session_start();
include '../config/database.php';

// cek admin
if ($_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

// ambil data user + student
$data = mysqli_query($conn, "
    SELECT users.*, students.nama, students.nis, students.kelas
    FROM users
    JOIN students ON users.student_id = students.id
    WHERE users.id='$id'
");

$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ICON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- SWEETALERT -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">
<div class="col-md-6">

<div class="card border-0 shadow-sm">
<div class="card-body">

<h5 class="mb-4 text-center">
    <i class="fa-solid fa-user-pen me-2"></i> Edit Anggota
</h5>

<form id="formEdit">

    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <input type="hidden" name="student_id" value="<?= $row['student_id'] ?>">

    <!-- USERNAME -->
    <div class="mb-3">
        <label class="form-label">Username</label>
        <div class="input-group">
            <span class="input-group-text">
                <i class="fa-solid fa-user"></i>
            </span>
            <input type="text" name="username" class="form-control" 
                   value="<?= $row['username'] ?>" required>
        </div>
    </div>

    <!-- PASSWORD -->
    <div class="mb-3">
        <label class="form-label">Password (opsional)</label>
        <div class="input-group">
            <span class="input-group-text">
                <i class="fa-solid fa-lock"></i>
            </span>
            <input type="password" id="password" name="password" class="form-control">
            <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
                <i class="fa-solid fa-eye" id="icon-eye"></i>
            </span>
        </div>
        <small class="text-muted">Kosongkan jika tidak diubah</small>
    </div>

    <!-- NAMA -->
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <div class="input-group">
            <span class="input-group-text">
                <i class="fa-solid fa-id-card"></i>
            </span>
            <input type="text" name="nama" class="form-control" 
                   value="<?= $row['nama'] ?>" required>
        </div>
    </div>

    <!-- NIS -->
    <div class="mb-3">
        <label class="form-label">NIS</label>
        <div class="input-group">
            <span class="input-group-text">
                <i class="fa-solid fa-hashtag"></i>
            </span>
            <input type="text" name="nis" class="form-control" 
                   value="<?= $row['nis'] ?>">
        </div>
    </div>

    <!-- KELAS -->
    <div class="mb-4">
        <label class="form-label">Kelas</label>
        <div class="input-group">
            <span class="input-group-text">
                <i class="fa-solid fa-school"></i>
            </span>
            <input type="text" name="kelas" class="form-control" 
                   value="<?= $row['kelas'] ?>">
        </div>
    </div>

    <!-- BUTTON -->
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary w-100">
            <i class="fa-solid fa-floppy-disk me-1"></i> Update
        </button>
        <a href="anggota.php" class="btn btn-outline-secondary w-100">
            <i class="fa-solid fa-arrow-left me-1"></i> Batal
        </a>
    </div>

</form>

</div>
</div>

</div>
</div>

</div>

<!-- SCRIPT -->
<script>
function togglePassword() {
    const password = document.getElementById('password');
    const icon = document.getElementById('icon-eye');

    if (password.type === "password") {
        password.type = "text";
        icon.classList.replace("fa-eye", "fa-eye-slash");
    } else {
        password.type = "password";
        icon.classList.replace("fa-eye-slash", "fa-eye");
    }
}

// SUBMIT AJAX + SWEETALERT
document.getElementById('formEdit').addEventListener('submit', function(e){
    e.preventDefault();

    const formData = new FormData(this);

    Swal.fire({
        title: 'Simpan perubahan?',
        text: "Data anggota akan diperbarui",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, update',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {

            fetch('../process/updateAnggota.php', {
                method: 'POST',
                body: formData
            }).then(() => {

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Data anggota diperbarui',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location = 'anggota.php';
                });

            });

        }
    });
});
</script>

</body>
</html>