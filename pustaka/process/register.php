<?php
include '../config/database.php';

$username = $_POST['username'];
$password = $_POST['password'];
$nama = $_POST['nama'];
$nis = $_POST['nis'];
$kelas = $_POST['kelas'];
$role = "siswa";

// simpan ke students dulu
mysqli_query($conn, "INSERT INTO students (nama, nis, kelas)
VALUES ('$nama', '$nis', '$kelas')");

$student_id = mysqli_insert_id($conn);

// simpan ke users
mysqli_query($conn, "INSERT INTO users (username, password, role, student_id)
VALUES ('$username', '$password', '$role', '$student_id')");

header("Location: ../pages/login.php");