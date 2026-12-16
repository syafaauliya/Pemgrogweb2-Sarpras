<?php

require_once __DIR__ . '/config/database.php';

$conn = Database::getConnection();

$username = 'syafa';
$password = '123456';
$nama = 'Syafa Auliya Putri';
$role = 'admin';

$passwordHash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$sql = "
    INSERT INTO users
    (
        username,
        password,
        nama,
        role
    )
    VALUES
    (?, ?, ?, ?)
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    'ssss',
    $username,
    $passwordHash,
    $nama,
    $role
);

$stmt->execute();

echo "User berhasil dibuat.<br>";
echo "Username: syafa<br>";
echo "Password: 123456<br>";