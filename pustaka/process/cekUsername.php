<?php
include '../config/database.php';

$username = $_GET['username'];

$cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

if (mysqli_num_rows($cek) > 0) {
    echo "ada";
} else {
    echo "tidak";
}