<?php

header('Content-Type: application/json');

include '../jwt/jwt.php';

$data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'];
$password = $data['password'];

if (
    $email == 'admin@gmail.com' &&
    $password == 'pass123'
) {

    $token = generateToken($email);

    echo json_encode([
        'success' => true,
        'token' => $token
    ]);
} else {

    echo json_encode([
        'success' => false,
        'message' => 'Login gagal!'
    ]);
}
