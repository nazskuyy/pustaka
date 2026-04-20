<?php
include '../config/database.php';

$nis = $_GET['nis'];

$cek = mysqli_query($conn, "SELECT * FROM students WHERE nis='$nis'");

if (mysqli_num_rows($cek) > 0) {
    echo "ada";
} else {
    echo "tidak";
}