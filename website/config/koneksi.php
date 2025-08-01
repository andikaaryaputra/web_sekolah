<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'profil_sekolah';

$conn = mysqli_connect($host, $user, $pass, $db);

if(mysqli_connect_errno()) {
    echo 'koneksi gagal';
    exit();
}