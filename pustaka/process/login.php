<?php
session_start();
include '../config/database.php';

$username = $_POST['username'];
$password = $_POST['password'];

// cek user
$data = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($data);

if ($user) {

    // cek password (sementara plain text)
    if ($password == $user['password']) {

        // set session
        $_SESSION['login'] = true;
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['student_id'] = $user['student_id'];

        // redirect sesuai role
        if ($user['role'] == 'admin') {
            header("Location: ../pages/dashboard.php");
        } else {
            header("Location: ../pages/dashboardSiswa.php");
        }
        exit;

    } else {
        // password salah
        header("Location: ../pages/login.php?error=password");
        exit;
    }

} else {
    // username tidak ditemukan
    header("Location: ../pages/login.php?error=username");
    exit;
}