<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$id = $_GET['id'];

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$nama = $data['nama'];
$gaji = $data['gaji'];

$query = mysqli_query(
    $connection,
    "UPDATE karyawan SET nama='$nama', gaji='$gaji' WHERE id='$id'"
);

if ($query) {
    echo json_encode([
        'message' => 'Data berhasil diupdate!'
    ]);
} else {
    echo json_encode([
        'message' => mysqli_error($connection)
    ]);
}
