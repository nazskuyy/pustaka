<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM books WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- ICON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mt-5">

<div class="row justify-content-center">
<div class="col-md-6">

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="mb-4 text-center">
                <i class="fa-solid fa-pen-to-square me-2"></i> Edit Buku
            </h5>

            <form id="formUpdate">

                <input type="hidden" name="id" value="<?= $row['id'] ?>">

                <!-- JUDUL -->
                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fa-solid fa-book"></i>
                        </span>
                        <input type="text" name="judul" class="form-control" 
                               value="<?= $row['judul'] ?>" required>
                    </div>
                </div>

                <!-- PENULIS -->
                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fa-solid fa-user-pen"></i>
                        </span>
                        <input type="text" name="penulis" class="form-control" 
                               value="<?= $row['penulis'] ?>" required>
                    </div>
                </div>

                <!-- STOK -->
                <div class="mb-4">
                    <label class="form-label">Stok</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </span>
                        <input type="number" name="stok" class="form-control" 
                               value="<?= $row['stok'] ?>" required>
                    </div>
                </div>

                <!-- BUTTON -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Update
                    </button>
                    <a href="buku.php" class="btn btn-outline-secondary w-100">
                        <i class="fa-solid fa-arrow-left me-1"></i> Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
</div>

</div>

<!-- SWEETALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById('formUpdate').addEventListener('submit', function(e){
    e.preventDefault();

    const formData = new FormData(this);

    Swal.fire({
        title: 'Update data?',
        text: 'Perubahan akan disimpan',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, update',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if(result.isConfirmed){

            fetch('../process/updateBuku.php', {
                method: 'POST',
                body: formData
            }).then(() => {

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Data buku berhasil diperbarui',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location = 'buku.php';
                });

            });

        }
    });
});
</script>

</body>
</html>