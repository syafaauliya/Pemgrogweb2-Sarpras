<?php

session_start();

require_once __DIR__ . '/config/database.php';


// =====================================================
// CEK REQUEST
// =====================================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: index.html');
    exit;
}


// =====================================================
// AMBIL INPUT
// =====================================================

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';


// =====================================================
// VALIDASI INPUT
// =====================================================

if ($username === '' || $password === '') {

    header('Location: index.html?error=kosong');
    exit;
}


try {

    // =================================================
    // KONEKSI DATABASE
    // =================================================

    $conn = Database::getConnection();


    // =================================================
    // QUERY USER
    // =================================================

    $sql = "
        SELECT
            id,
            username,
            password,
            nama,
            jabatan,
            role
        FROM users
        WHERE username = ?
        LIMIT 1
    ";


    $stmt = $conn->prepare($sql);


    if (!$stmt) {

        throw new Exception(
            'Gagal menyiapkan query login.'
        );
    }


    // =================================================
    // BIND USERNAME
    // =================================================

    $stmt->bind_param(
        's',
        $username
    );


    $stmt->execute();


    // =================================================
    // AMBIL DATA USER
    // =================================================

    $result = $stmt->get_result();

    $user = $result->fetch_assoc();


    // =================================================
    // CEK USERNAME & PASSWORD
    // =================================================

    if (
        !$user ||
        !password_verify(
            $password,
            $user['password']
        )
    ) {

        header(
            'Location: index.html?error=login'
        );

        exit;
    }


    // =================================================
    // REGENERATE SESSION
    // =================================================

    session_regenerate_id(true);


    // =================================================
    // SIMPAN DATA USER
    // =================================================

    $_SESSION['user_id'] =
        (int) $user['id'];

    $_SESSION['username'] =
        $user['username'];

    $_SESSION['nama'] =
        $user['nama'];

    $_SESSION['jabatan'] =
        $user['jabatan'];

    $_SESSION['role'] =
        $user['role'];

    $_SESSION['logged_in'] = true;


    // =================================================
    // REDIRECT BERDASARKAN ROLE
    // =================================================

    if ($user['role'] === 'admin') {

        header(
            'Location: index.php?page=dashboard&success=login'
        );

        exit;
    }


    if (
        $user['role'] === 'guru' ||
        $user['role'] === 'siswa'
    ) {

        header(
            'Location: index.php?page=pengguna-dashboard&success=login'
        );

        exit;
    }


    // =================================================
    // ROLE TIDAK DIKENAL
    // =================================================

    session_unset();
    session_destroy();

    header(
        'Location: index.html?error=role'
    );

    exit;


} catch (Exception $e) {

    header(
        'Location: index.html?error=server'
    );

    exit;
}