<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$data = json_decode(
    file_get_contents("php://input"),
    true
);

if (!$data) {
    echo json_encode([
        'message' => 'Data kosong!'
    ]);
    exit;
}

$nama = $data['nama'];
$gaji = $data['gaji'];

$query = mysqli_query(

    $connection,
    "INSERT INTO karyawan(nama, gaji) VALUES('$nama', '$gaji')"
);

if ($query) {
    echo json_encode([
        'message' => 'Data berhasil ditambahkan!'
    ]);
} else {
    echo json_encode([
        'message' => mysqli_error($connection)
    ]);
}
