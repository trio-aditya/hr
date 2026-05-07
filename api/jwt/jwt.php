<?php

function generateToken($email)
{
    $header = base64_encode(json_encode([
        'typ' => 'JWT',
        'alg' => 'HS256'
    ]));

    $payload = base64_encode(json_encode([
        'email' => $email,
        'exp' => time() + 60
    ]));

    $signature = base64_encode(
        hash_hmac(
            'sha256',
            $header . "." . $payload,
            'SECRET_KEY',
            true
        )
    );

    return $header . "." . $payload . "." . $signature;
}

function validateToken($token)
{
    $tokenParts = explode('.', $token);

    if (count($tokenParts) != 3) {
        return false;
    }

    $payload = json_decode(
        base64_decode($tokenParts[1]),
        true
    );

    if ($payload['exp'] < time()) {
        return false;
    }

    return true;
}
