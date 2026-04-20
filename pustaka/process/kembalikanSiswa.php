<?php
session_start();
include '../config/database.php';

$id = $_GET['id'];

// ambil data
$data = mysqli_query($conn, "SELECT * FROM loans WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

$book_id = $row['book_id'];
$today = date('Y-m-d');

// hitung denda
$denda = 0;
if ($today > $row['tanggal_kembali']) {
    $selisih = (strtotime($today) - strtotime($row['tanggal_kembali'])) / (60*60*24);
    $denda = $selisih * 1000;
}

// tambah stok
mysqli_query($conn, "UPDATE books SET stok = stok + 1 WHERE id='$book_id'");

// update loan
mysqli_query($conn, "UPDATE loans SET 
    status='kembali',
    tanggal_dikembalikan='$today',
    denda='$denda'
WHERE id='$id'");

// balik ke halaman siswa
header("Location: ../pages/pinjamanSiswa.php");