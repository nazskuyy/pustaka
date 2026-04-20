<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- ICON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-light d-flex align-items-center" style="height:100vh;">

<div class="container">
    <div class="card shadow-lg border-0 p-4 col-md-4 mx-auto">

        <h3 class="text-center mb-4">
            <i class="fa-solid fa-right-to-bracket me-2 text-primary"></i>
            Login
        </h3>

        <form method="POST" action="../process/login.php">

            <!-- USERNAME -->
            <div class="mb-3 input-group">
                <span class="input-group-text">
                    <i class="fa-solid fa-user"></i>
                </span>
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>

            <!-- PASSWORD -->
            <div class="mb-3 input-group">
                <span class="input-group-text">
                    <i class="fa-solid fa-lock"></i>
                </span>
                <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
                <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
                    <i class="fa-solid fa-eye" id="icon-eye"></i>
                </span>
            </div>

            <!-- LUPA PASSWORD -->
            <div class="text-end mb-3">
                <a href="#" class="small text-decoration-none" id="btnLupa">
                    Lupa Password?
                </a>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="fa-solid fa-right-to-bracket me-1"></i> Login
            </button>

        </form>

        <div class="text-center mt-3">
            <a href="register.php">Belum punya akun? Daftar</a>
        </div>

    </div>
</div>

<!-- SWEETALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

// ================= LUPA PASSWORD =================
document.getElementById('btnLupa').addEventListener('click', function(e){
    e.preventDefault();

    Swal.fire({
        title: 'Reset Password',
        html: `
            <input type="text" id="nis" class="swal2-input" placeholder="Masukkan NIS">
            <input type="password" id="newPass" class="swal2-input" placeholder="Password Baru">
        `,
        confirmButtonText: 'Reset',
        showCancelButton: true,
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#6c757d',
        preConfirm: () => {
            const nis = document.getElementById('nis').value;
            const pass = document.getElementById('newPass').value;

            if (!nis || !pass) {
                Swal.showValidationMessage('Semua field wajib diisi!');
            }

            return { nis: nis, password: pass };
        }
    }).then((result) => {
        if (result.isConfirmed) {

            fetch('../process/lupaPassword.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `nis=${result.value.nis}&password=${result.value.password}`
            })
            .then(res => res.text())
            .then(response => {

                if (response === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Password berhasil direset',
                        confirmButtonColor: '#0d6efd'
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'NIS tidak ditemukan',
                        confirmButtonColor: '#0d6efd'
                    });
                }

            });

        }
    });
});

// ================= ALERT ERROR LOGIN =================
<?php if (isset($_GET['error'])) { ?>
    <?php if ($_GET['error'] == 'username') { ?>
        Swal.fire({
            icon: 'error',
            title: 'Username tidak ditemukan',
            text: 'Periksa kembali username kamu',
            confirmButtonColor: '#0d6efd'
        });
    <?php } elseif ($_GET['error'] == 'password') { ?>
        Swal.fire({
            icon: 'error',
            title: 'Password salah',
            text: 'Pastikan password kamu benar',
            confirmButtonColor: '#0d6efd'
        });
    <?php } ?>
<?php } ?>
</script>

</body>
</html>