<?php
include '../config/database.php';

$nis = $_POST['nis'];
$password = md5($_POST['password']); // atau password_hash kalau mau lebih aman

// cari siswa berdasarkan NIS
$cek = mysqli_query($conn, "SELECT * FROM students WHERE nis='$nis'");

if(mysqli_num_rows($cek) > 0){

    $siswa = mysqli_fetch_assoc($cek);
    $student_id = $siswa['id'];

    // update password user
    mysqli_query($conn, "UPDATE users 
        SET password='$password' 
        WHERE student_id='$student_id'");

    echo "success";

}else{
    echo "gagal";
}