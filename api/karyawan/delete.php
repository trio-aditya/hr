<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$id = $_GET['id'];

mysqli_query(
    $connection,
    "DELETE FROM karyawan WHERE id='$id'"
);

echo json_encode([
    'message' => 'Data berhasil dihapus!'
]);
