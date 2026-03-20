<?php
namespace App\Database;

use mysqli;

class Database {
    public static function getConnection()
    {
        $host = 'localhost';
        $user = 'root';
        $password = '';
        $database = 'user-list-app';

        $conn = new mysqli($host, $user, $password, $database);

        if ($conn->connect_error) {
            die("MySQL connection failed: " . $conn->connect_error);
        }

        return $conn;
    }
}
