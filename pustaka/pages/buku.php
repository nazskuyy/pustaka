<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['cari'])) {
    $cari = $_GET['cari'];
    $data = mysqli_query($conn, "SELECT * FROM books 
        WHERE judul LIKE '%$cari%' 
        OR penulis LIKE '%$cari%'");
} else {
    $data = mysqli_query($conn, "SELECT * FROM books");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- ICON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mt-4">

<h4 class="mb-4">
    <i class="fa-solid fa-book me-2 text-primary"></i>
    Data Buku
</h4>

<div class="row g-3 mb-4">

<!-- TAMBAH -->
<div class="col-md-6">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h6 class="mb-3 text-muted">
                <i class="fa-solid fa-plus me-1"></i> Tambah Buku
            </h6>

            <form id="formTambah">
                <input type="text" name="judul" class="form-control mb-2" placeholder="Judul" required>
                <input type="text" name="penulis" class="form-control mb-2" placeholder="Penulis" required>
                <input type="number" name="stok" class="form-control mb-3" placeholder="Stok" required>
                <button class="btn btn-primary w-100">
                    <i class="fa-solid fa-plus me-1"></i> Tambah
                </button>
            </form>
        </div>
    </div>
</div>

<!-- SEARCH -->
<div class="col-md-6">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h6 class="mb-3 text-muted">
                <i class="fa-solid fa-magnifying-glass me-1"></i> Cari Buku
            </h6>

            <form method="GET" class="d-flex gap-2">
                <input type="text" name="cari" class="form-control">
                <button class="btn btn-outline-primary">
                    <i class="fa-solid fa-search"></i>
                </button>
            </form>
        </div>
    </div>
</div>

</div>

<div class="card border-0 shadow-sm">
<div class="card-body">

<table class="table align-middle">
<thead class="table-light">
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody id="tableBody">
<?php $no=1; while($row = mysqli_fetch_assoc($data)) { ?>
<tr id="row-<?= $row['id'] ?>">
    <td><?= $no++ ?></td>
    <td><strong><?= $row['judul'] ?></strong></td>
    <td><?= $row['penulis'] ?></td>
    <td>
        <span class="badge <?= $row['stok'] > 0 ? 'bg-success' : 'bg-danger' ?>">
            <?= $row['stok'] > 0 ? $row['stok'] : 'Habis' ?>
        </span>
    </td>
    <td>
        <a href="editBuku.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning">
            <i class="fa-solid fa-pen"></i>
        </a>

        <button class="btn btn-sm btn-outline-danger btn-hapus" data-id="<?= $row['id'] ?>">
            <i class="fa-solid fa-trash"></i>
        </button>
    </td>
</tr>
<?php } ?>
</tbody>

</table>

</div>
</div>

<a href="dashboard.php" class="btn btn-primary mt-4">
    <i class="fa-solid fa-arrow-left"></i> Kembali
</a>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// TAMBAH BUKU (NO RELOAD)
document.getElementById('formTambah').addEventListener('submit', function(e){
    e.preventDefault();

    const formData = new FormData(this);

    Swal.fire({
        title: 'Tambah buku?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya'
    }).then((result) => {
        if(result.isConfirmed){

            fetch('../process/tambahBuku.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.text())
            .then(() => {

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Buku ditambahkan',
                    timer: 1200,
                    showConfirmButton: false
                });

                setTimeout(() => location.reload(), 1200);
            });

        }
    });
});

// HAPUS BUKU (NO RELOAD)
document.querySelectorAll('.btn-hapus').forEach(btn => {
    btn.addEventListener('click', function(){

        const id = this.dataset.id;

        Swal.fire({
            title: 'Hapus buku?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Hapus'
        }).then((result) => {
            if(result.isConfirmed){

                fetch('../process/hapusBuku.php?id=' + id)
                .then(() => {

                    Swal.fire({
                        icon: 'success',
                        title: 'Terhapus',
                        timer: 1200,
                        showConfirmButton: false
                    });

                    // hapus row langsung
                    document.getElementById('row-' + id).remove();
                });

            }
        });

    });
});
</script>

</body>
</html>