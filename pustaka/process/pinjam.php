<?php
include '../config/database.php';

$student_id = $_POST['student_id'];
$book_id = $_POST['book_id'];
$tanggal_pinjam = $_POST['tanggal_pinjam'];
$tanggal_kembali = $_POST['tanggal_kembali'];

// kurangi stok
mysqli_query($conn, "UPDATE books SET stok = stok - 1 WHERE id='$book_id'");

// simpan data
mysqli_query($conn, "INSERT INTO loans 
(student_id, book_id, tanggal_pinjam, tanggal_kembali, status)
VALUES 
('$student_id', '$book_id', '$tanggal_pinjam', '$tanggal_kembali', 'dipinjam')");

header("Location: ../pages/peminjaman.php");