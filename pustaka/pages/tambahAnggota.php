<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota</title>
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

<h5 class="mb-4 text-center fw-bold">
    <i class="fa-solid fa-user-plus me-2 text-primary"></i>
    Tambah Anggota
</h5>

<form method="POST" action="../process/tambahAnggota.php" id="formTambah">

    <!-- USERNAME -->
    <div class="mb-3">
        <label class="form-label">Username</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
            <input type="text" name="username" class="form-control" required>
        </div>
    </div>

    <!-- PASSWORD -->
    <div class="mb-3">
        <label class="form-label">Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
            <input type="password" id="password" name="password" class="form-control" required>
            <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
                <i class="fa-solid fa-eye" id="icon-eye"></i>
            </span>
        </div>
    </div>

    <!-- NAMA -->
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-solid fa-id-card"></i></span>
            <input type="text" name="nama" class="form-control" required>
        </div>
    </div>

    <!-- NIS -->
    <div class="mb-3">
        <label class="form-label">NIS</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-solid fa-hashtag"></i></span>
            <input type="text" name="nis" class="form-control">
        </div>
    </div>

    <!-- KELAS -->
    <div class="mb-4">
        <label class="form-label">Kelas</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-solid fa-school"></i></span>
            <input type="text" name="kelas" class="form-control">
        </div>
    </div>

    <!-- BUTTON -->
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary w-100">
            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
        </button>
        <a href="anggota.php" class="btn btn-outline-secondary w-100">
            <i class="fa-solid fa-xmark me-1"></i> Batal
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
// TOGGLE PASSWORD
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

// SWEET ALERT SUBMIT (lebih clean)
document.getElementById('formTambah').addEventListener('submit', function(e){
    e.preventDefault();

    Swal.fire({
        title: 'Simpan data?',
        text: "Anggota baru akan ditambahkan",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fa-solid fa-check"></i> Ya, simpan',
        cancelButtonText: '<i class="fa-solid fa-xmark"></i> Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            this.submit();
        }
    });
});
</script>

</body>
</html>