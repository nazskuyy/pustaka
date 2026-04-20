<!DOCTYPE html>
<html>
<head>
  <title>Register Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- ICON -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-light d-flex align-items-center" style="min-height:100vh;">

<div class="container">
  <div class="card shadow-lg border-0 p-4 col-md-5 mx-auto">

    <h4 class="mb-4 text-center">
      <i class="fa-solid fa-user-plus me-2 text-primary"></i>
      Registrasi Siswa
    </h4>

    <form method="POST" action="../process/register.php" id="formRegister">

      <!-- USERNAME -->
      <div class="mb-3">
        <div class="input-group">
          <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
          <input type="text" id="username" name="username" class="form-control" placeholder="Username" required>
        </div>
        <small id="usernameMsg" class="text-danger"></small>
      </div>

      <!-- PASSWORD -->
      <div class="mb-3">
        <div class="input-group">
          <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
          <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
          <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
            <i class="fa-solid fa-eye" id="icon-eye"></i>
          </span>
        </div>
        <small id="passwordMsg" class="text-danger"></small>
      </div>

      <!-- NAMA -->
      <div class="mb-3 input-group">
        <span class="input-group-text"><i class="fa-solid fa-id-card"></i></span>
        <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
      </div>

      <!-- NIS -->
      <div class="mb-3">
        <div class="input-group">
          <span class="input-group-text"><i class="fa-solid fa-hashtag"></i></span>
          <input type="text" id="nis" name="nis" class="form-control" placeholder="NIS">
        </div>
        <small id="nisMsg" class="text-danger"></small>
      </div>

      <!-- KELAS -->
      <div class="mb-3 input-group">
        <span class="input-group-text"><i class="fa-solid fa-school"></i></span>
        <input type="text" name="kelas" class="form-control" placeholder="Kelas">
      </div>

      <button type="submit" class="btn btn-primary w-100">
        <i class="fa-solid fa-user-plus me-1"></i> Daftar
      </button>

    </form>

    <div class="text-center mt-3">
      <a href="login.php">Sudah punya akun? Login</a>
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

// ELEMENT
const username = document.getElementById('username');
const password = document.getElementById('password');
const nis = document.getElementById('nis');
const form = document.getElementById('formRegister');

const usernameMsg = document.getElementById('usernameMsg');
const passwordMsg = document.getElementById('passwordMsg');
const nisMsg = document.getElementById('nisMsg');

// VALIDASI USERNAME
username.addEventListener('keyup', function() {
    const value = this.value;

    if (value.length < 4) {
        usernameMsg.innerText = "Minimal 4 karakter";
        return;
    }

    fetch('../process/cekUsername.php?username=' + value)
    .then(res => res.text())
    .then(data => {
        usernameMsg.innerText = (data == 'ada') ? "Username sudah digunakan" : "";
    });
});

// VALIDASI PASSWORD
password.addEventListener('keyup', function() {
    passwordMsg.innerText = (this.value.length < 6) 
        ? "Minimal 6 karakter" 
        : "";
});

// VALIDASI NIS
nis.addEventListener('keyup', function() {
    const value = this.value;

    if (!/^[0-9]*$/.test(value)) {
        nisMsg.innerText = "Harus angka";
        return;
    }

    if (value.length > 0 && value.length < 5) {
        nisMsg.innerText = "Minimal 5 digit";
        return;
    }

    if (value.length >= 5) {
        fetch('../process/cekNIS.php?nis=' + value)
        .then(res => res.text())
        .then(data => {
            nisMsg.innerText = (data == 'ada') ? "NIS sudah digunakan" : "";
        });
    } else {
        nisMsg.innerText = "";
    }
});

// VALIDASI SUBMIT
form.addEventListener('submit', function(e) {

    if (
        username.value.length < 4 ||
        password.value.length < 6 ||
        usernameMsg.innerText != "" ||
        nisMsg.innerText != ""
    ) {
        e.preventDefault();

        Swal.fire({
            icon: 'error',
            title: 'Data belum valid',
            text: 'Periksa kembali input kamu',
            confirmButtonColor: '#0d6efd'
        });
        return;
    }

    // SUCCESS POPUP (UX LEBIH HALUS)
    e.preventDefault();

    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Akun berhasil dibuat',
        timer: 1500,
        showConfirmButton: false
    }).then(() => {
        form.submit();
    });

});
</script>

</body>
</html>