<?php

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'hr';

$connection = mysqli_connect(
    $host,
    $user,
    $pass,
    $db
);

// Jika koneksi gagal
if (!$connection) {
    die('Koneksi gagal!');
}
