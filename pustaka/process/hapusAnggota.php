<?php
include '../config/database.php';

$id = $_GET['id'];

// ambil student_id dulu
$data = mysqli_query($conn, "SELECT student_id FROM users WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

$student_id = $row['student_id'];

// hapus user
mysqli_query($conn, "DELETE FROM users WHERE id='$id'");

// hapus student
mysqli_query($conn, "DELETE FROM students WHERE id='$student_id'");

header("Location: ../pages/anggota.php");