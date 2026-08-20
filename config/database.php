<?php
/**
 * Returns a PDO connection to the MySQL database.
 * Update the credentials below if your XAMPP MySQL setup differs
 * from the default (root / no password).
 */

function getDbConnection(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $host    = 'localhost';
        $port    = '3307'; // XAMPP MySQL is running on 3307 on this machine, not the default 3306
        $dbname  = 'nsa_employee_management_system';
        $user    = 'root';
        $pass    = '';
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            die('Database connection failed: ' . $e->getMessage());
        }
    }

    return $pdo;
}
