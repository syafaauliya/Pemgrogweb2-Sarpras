<?php

require_once __DIR__ . '/../../config/database.php';

class Pengguna
{
    /**
     * Ambil semua pengguna
     */
    public static function all()
    {
        $db = Database::getConnection();

        $sql = "
            SELECT
                id,
                nama,
                username,
                jabatan,
                role,
                created_at
            FROM users
            ORDER BY id DESC
        ";

        $result = $db->query($sql);

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }


    /**
     * Tambah pengguna baru
     */
    public static function create($data)
    {
        $db = Database::getConnection();

        $passwordHash = password_hash(
            $data['password'],
            PASSWORD_DEFAULT
        );

        $sql = "
            INSERT INTO users (
                nama,
                username,
                password,
                jabatan,
                role
            )
            VALUES (?, ?, ?, ?, ?)
        ";

        $stmt = $db->prepare($sql);

        if (!$stmt) {
            throw new Exception(
                'Gagal menyiapkan query pengguna.'
            );
        }

        $stmt->bind_param(
            'sssss',
            $data['nama'],
            $data['username'],
            $passwordHash,
            $data['jabatan'],
            $data['role']
        );

        if (!$stmt->execute()) {

            if ($db->errno == 1062) {
                throw new Exception(
                    'Username sudah digunakan.'
                );
            }

            throw new Exception(
                'Gagal menambahkan pengguna.'
            );
        }

        $stmt->close();

        return true;
    }
}