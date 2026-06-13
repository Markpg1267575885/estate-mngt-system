<?php
// db.php
$host    = 'localhost';
$db      = 'accomodation_db'; // Change this to your DB name
$user    = 'mark';               // Change this to your DB username
$pass    = 'mark';                   // Change this to your DB password
$charset = 'utf8mb4';

$dsn = "mysql:host=127.0.0.1;dbname=$db;charset=$charset;unix_socket=/data/data/com.termux/files/usr/var/run/mysqld.sock";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // FIXED: Using getCode() instead of accessing $e->code directly
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

?>
