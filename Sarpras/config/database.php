<?php

class Database
{
    private static $connection = null;

    public static function getConnection()
    {
        if (self::$connection === null) {

            $host = '127.0.0.1';
            $user = 'root';
            $password = '';
            $database = 'sarpras';
            $port = 3306;

            mysqli_report(MYSQLI_REPORT_OFF);

            $connection = new mysqli(
                $host,
                $user,
                $password,
                $database,
                $port
            );

            if ($connection->connect_errno) {
                die(
                    'Koneksi MySQL gagal: ' .
                    htmlspecialchars($connection->connect_error)
                );
            }

            $connection->set_charset('utf8mb4');

            self::$connection = $connection;
        }

        return self::$connection;
    }
}