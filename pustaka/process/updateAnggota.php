<?php
include '../config/database.php';

$id = $_POST['id'];
$student_id = $_POST['student_id'];
$username = $_POST['username'];
$password = $_POST['password'];
$nama = $_POST['nama'];
$nis = $_POST['nis'];
$kelas = $_POST['kelas'];

// update users
if (!empty($password)) {
    mysqli_query($conn, "UPDATE users SET 
        username='$username',
        password='$password'
    WHERE id='$id'");
} else {
    mysqli_query($conn, "UPDATE users SET 
        username='$username'
    WHERE id='$id'");
}

// update students
mysqli_query($conn, "UPDATE students SET 
    nama='$nama',
    nis='$nis',
    kelas='$kelas'
WHERE id='$student_id'");

header("Location: ../pages/anggota.php");