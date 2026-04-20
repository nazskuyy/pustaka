<?php
session_start();
include '../config/database.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// ambil data
$students = mysqli_query($conn, "SELECT * FROM students");
$books = mysqli_query($conn, "SELECT * FROM books");
$loans = mysqli_query($conn, "
    SELECT loans.*, students.nama, books.judul 
    FROM loans 
    JOIN students ON loans.student_id = students.id
    JOIN books ON loans.book_id = books.id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mt-4">

<h4 class="mb-4">
    <i class="fa-solid fa-box-open me-2"></i> Kelola Peminjaman
</h4>

<!-- FORM -->
<div class="card border-0 shadow-sm mb-4">
<div class="card-body">

<h6 class="mb-3 text-muted">
    <i class="fa-solid fa-plus me-1"></i> Tambah Peminjaman
</h6>

<form id="formPinjam">

    <div class="row g-2 mb-3">

        <div class="col-md-6">
            <select name="student_id" class="form-select" required>
                <option value="">Pilih Siswa</option>
                <?php while($s = mysqli_fetch_assoc($students)) { ?>
                    <option value="<?= $s['id'] ?>"><?= $s['nama'] ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="col-md-6">
            <select name="book_id" class="form-select" required>
                <option value="">Pilih Buku</option>
                <?php while($b = mysqli_fetch_assoc($books)) { ?>
                    <option value="<?= $b['id'] ?>"><?= $b['judul'] ?></option>
                <?php } ?>
            </select>
        </div>

    </div>

    <div class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="date" name="tanggal_pinjam" class="form-control" required>
        </div>
        <div class="col-md-6">
            <input type="date" name="tanggal_kembali" class="form-control" required>
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100">
        <i class="fa-solid fa-book me-1"></i> Pinjam Buku
    </button>

</form>

</div>
</div>

<!-- DATA -->
<div class="card border-0 shadow-sm">
<div class="card-body">

<table class="table align-middle">
<thead class="table-light">
<tr>
    <th>No</th>
    <th>Siswa</th>
    <th>Buku</th>
    <th>Tanggal</th>
    <th>Status</th>
    <th>Denda</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody id="tableBody">
<?php $no=1; while($l = mysqli_fetch_assoc($loans)) { ?>
<tr id="row-<?= $l['id'] ?>">
    <td><?= $no++ ?></td>

    <td><?= $l['nama'] ?></td>
    <td><strong><?= $l['judul'] ?></strong></td>

    <td>
        <small class="text-muted">
            <?= $l['tanggal_pinjam'] ?><br>
            <?= $l['tanggal_kembali'] ?>
        </small>
    </td>

    <td class="status">
        <?php if ($l['status'] == 'dipinjam') { ?>
            <span class="badge bg-warning text-dark">Dipinjam</span>
        <?php } else { ?>
            <span class="badge bg-success">Selesai</span>
        <?php } ?>
    </td>

    <td>
        <span class="text-danger">
            Rp <?= isset($l['denda']) ? $l['denda'] : 0 ?>
        </span>
    </td>

    <td>
        <?php if ($l['status'] == 'dipinjam') { ?>
            <button 
               class="btn btn-sm btn-outline-success btn-kembali"
               data-id="<?= $l['id'] ?>">
               <i class="fa-solid fa-rotate-left"></i> Kembalikan
            </button>
        <?php } else { ?>
            <span class="text-success">
                <i class="fa-solid fa-check"></i>
            </span>
        <?php } ?>
    </td>

</tr>
<?php } ?>
</tbody>

</table>

</div>
</div>

<a href="dashboard.php" class="btn btn-primary rounded-1 px-4 mt-4 shadow-sm">
    <i class="fa-solid fa-arrow-left me-1"></i> Kembali
</a>

</div>

<!-- SWEETALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

// ================= TAMBAH PINJAM =================
document.getElementById('formPinjam').addEventListener('submit', function(e){
    e.preventDefault();

    const formData = new FormData(this);

    Swal.fire({
        title: 'Pinjam buku?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya',
        cancelButtonText: 'Batal'
    }).then(result => {
        if(result.isConfirmed){

            fetch('../process/pinjam.php', {
                method: 'POST',
                body: formData
            }).then(() => {

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Peminjaman ditambahkan',
                    timer: 1500,
                    showConfirmButton: false
                });

                setTimeout(() => location.reload(), 1500); // boleh reload untuk refresh data
            });
        }
    });
});


// ================= KEMBALIKAN =================
document.querySelectorAll('.btn-kembali').forEach(btn => {
    btn.addEventListener('click', function(){

        const id = this.dataset.id;
        const row = document.getElementById('row-' + id);

        Swal.fire({
            title: 'Kembalikan buku?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya',
            cancelButtonText: 'Batal'
        }).then(result => {

            if(result.isConfirmed){

                fetch('../process/kembalikan.php?id=' + id)
                .then(() => {

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Buku dikembalikan',
                        timer: 1500,
                        showConfirmButton: false
                    });

                    // UPDATE UI TANPA RELOAD
                    row.querySelector('.status').innerHTML =
                        '<span class="badge bg-success">Selesai</span>';

                    this.remove();

                    const icon = document.createElement('span');
                    icon.className = 'text-success';
                    icon.innerHTML = '<i class="fa-solid fa-check"></i>';

                    row.lastElementChild.appendChild(icon);

                });

            }

        });

    });
});

</script>

</body>
</html>