<?php
session_start();
include '../config/database.php';

$student_id = $_SESSION['student_id'];
$book_id = $_GET['id'];

// tanggal otomatis
$tanggal_pinjam = date('Y-m-d');
$tanggal_kembali = date('Y-m-d', strtotime('+7 days'));

// simpan
mysqli_query($conn, "INSERT INTO loans 
(student_id, book_id, tanggal_pinjam, tanggal_kembali, status) 
VALUES ('$student_id','$book_id','$tanggal_pinjam','$tanggal_kembali','dipinjam')");

// kurangi stok
mysqli_query($conn, "UPDATE books SET stok = stok - 1 WHERE id='$book_id'");

header("Location: ../pages/bukuSiswa.php");