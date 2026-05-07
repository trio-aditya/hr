<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$query = mysqli_query(
    $connection,
    "SELECT * FROM karyawan ORDER BY id DESC"
);

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode($data);
